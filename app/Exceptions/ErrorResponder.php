<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Single place that turns an error status into a response the user can read.
 *
 * Rules:
 * - Never include exception messages unless they came from DomainException.
 * - Always expose the request id so support can correlate with the logs.
 * - JSON for API/XHR, an Inertia page for the app, plain text as last resort.
 */
final class ErrorResponder
{
    public static function render(Request $request, int $status, ?string $message = null): Response
    {
        $message ??= self::messageFor($status);
        $requestId = $request->attributes->get('request_id');

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            $payload = ['message' => $message];

            if (is_string($requestId)) {
                $payload['request_id'] = $requestId;
            }

            return response()->json($payload, $status);
        }

        if (class_exists(Inertia::class) && file_exists(public_path('build/manifest.json'))) {
            return Inertia::render('Error', [
                'status' => $status,
                'message' => $message,
                'requestId' => is_string($requestId) ? $requestId : null,
            ])->toResponse($request)->setStatusCode($status);
        }

        return response($message, $status, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public static function messageFor(int $status): string
    {
        return match ($status) {
            403 => __('errors.forbidden'),
            404, 405 => __('errors.not_found'),
            408 => __('errors.request_timeout'),
            419 => __('errors.session_expired'),
            429 => __('errors.too_many_attempts', ['seconds' => 60]),
            503 => __('errors.service_unavailable'),
            default => __('errors.server'),
        };
    }
}
