<?php

use App\Exceptions\DomainException;
use App\Exceptions\ErrorResponder;
use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\AssignRequestId;
use App\Http\Middleware\EnsureAdminRole;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\ThrottleSensitiveEndpoints;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Runs for every request, including unmatched routes, so error pages
        // can still show a correlation id.
        $middleware->prepend(AssignRequestId::class);

        // Only trust proxies that are declared explicitly. Trusting "*" lets a
        // client spoof its IP address and bypass rate limiting / audit logs.
        if ($trustedProxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $trustedProxies);
        }

        $middleware->validateCsrfTokens(except: [
            'api/midtrans-callback',
        ]);

        $middleware->api(prepend: [
            EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->alias([
            'role' => EnsureAdminRole::class,
        ]);

        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            ThrottleSensitiveEndpoints::class,
            AddSecurityHeaders::class,
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        // 1. REDIRECT JIKA TAMU MENCOBA MASUK HALAMAN PROTECTED
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('skinlab-center*')) {
                return route('admin.login');
            }

            return route('login');
        });

        // 2. REDIRECT JIKA ORANG YANG SUDAH LOGIN MENCOBA BUKA HALAMAN LOGIN (Fix Masalah Anda)
        $middleware->redirectUsersTo(function (Request $request) {
            // Jika yang login adalah Admin, lempar ke Dashboard Admin
            if (Auth::guard('admin')->check()) {
                return route('admin.dashboard');
            }

            // Default: Dashboard User
            return route('dashboard');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Error responses leave the middleware pipeline before the request id
        // is attached, so stamp it here for every rendered exception.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $requestId = $request->attributes->get('request_id');

            if (is_string($requestId)) {
                $response->headers->set('X-Request-Id', $requestId);
            }

            return $response;
        });

        // Business-rule failures carry a user-safe message by contract.
        $exceptions->render(function (DomainException $e, Request $request) {
            return ErrorResponder::render($request, 422, $e->getMessage());
        });

        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            return ErrorResponder::render($request, 404);
        });

        // Known HTTP statuses get human copy instead of the framework page.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $status = $e->getStatusCode();

            return in_array($status, [403, 404, 405, 408, 419, 429, 500, 503], true)
                ? ErrorResponder::render($request, $status)
                : null;
        });

        // Anything else is an unexpected failure: log the detail, show a
        // generic message with the request id. Never expose the exception.
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof DomainException
                || $e instanceof ModelNotFoundException
                || $e instanceof HttpExceptionInterface
                || $e instanceof ValidationException
                || $e instanceof AuthenticationException
                || $e instanceof AuthorizationException) {
                return null;
            }

            return ErrorResponder::render($request, 500);
        });
    })->create();
