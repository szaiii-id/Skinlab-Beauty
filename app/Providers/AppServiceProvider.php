<?php

declare(strict_types=1);

namespace App\Providers;

use App\Events\Customers\GiftSentToUser;
use App\Events\Customers\UserBanned;
use App\Events\Customers\UserRestored;
use App\Events\Membership\MembershipUpgraded;
use App\Events\Orders\AdminOrderCancelled;
use App\Events\Orders\AdminOrderStatusChanged;
use App\Events\Orders\CancellationRejectedByAdmin;
use App\Events\Orders\CancellationRequestedByCustomer;
use App\Events\Orders\OrderCancelledByCustomer;
use App\Events\Orders\OrderPaid;
use App\Events\Orders\OrderPaymentFailed;
// Models & Observers
use App\Events\Orders\ReturnRequestApprovedByAdmin;
use App\Events\Orders\ReturnRequestRejectedByAdmin;
use App\Events\Reviews\ReviewHiddenByAdmin;
use App\Events\Reviews\ReviewRepliedByAdmin;
use App\Events\Reviews\ReviewSubmitted;
use App\Events\Skin\RoutineCompleted;
use App\Events\Skin\SkinCareRecommendedToUser;
use App\Listeners\Customers\SendAccountNotifications;
use App\Listeners\Customers\SendGiftNotifications;
use App\Listeners\Membership\SendMembershipNotifications;
use App\Listeners\Orders\SendOrderNotifications;
use App\Listeners\Orders\SendReturnNotifications;
use App\Listeners\Reviews\SendReviewModerationNotifications;
use App\Listeners\Reviews\SendReviewNotifications;
use App\Listeners\Skin\SendRoutineNotifications;
use App\Listeners\Skin\SendSkinCareNotifications;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PromoBanner;
use App\Observers\BrandObserver;
use App\Observers\CategoryObserver;
use App\Observers\ProductObserver;
use App\Observers\PromoBannerObserver;
use App\Observers\VariantObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {

        $credentialPath = config('services.firebase.credentials');

        // 1. Set Path Credentials
        Config::set('firebase.credentials', $credentialPath);

        // 2. Set Driver FCM agar membaca File JSON
        Config::set('fcm.driver', 'file');

        // 3. Set Http Client (Required by Package)
        Config::set('fcm.http', [
            'server_key' => env('FCM_SERVER_KEY', ''),
            'sender_id' => env('FCM_SENDER_ID', ''),
            'server_send_url' => 'https://fcm.googleapis.com/fcm/send',
            'server_group_url' => 'https://android.googleapis.com/gcm/notification',
            'timeout' => 30.0,
        ]);
        // Trusted proxies are configured in bootstrap/app.php from the
        // TRUSTED_PROXIES env var; do not override them here.

        Event::listen(Registered::class, function ($event) {
            Log::info('Auto verification disabled', ['user_id' => $event->user->id]);
        });

        // Domain events -> notifications (services dispatch after commit).
        Event::listen(OrderPaid::class, [SendOrderNotifications::class, 'onOrderPaid']);
        Event::listen(OrderPaymentFailed::class, [SendOrderNotifications::class, 'onOrderPaymentFailed']);
        Event::listen(OrderCancelledByCustomer::class, [SendOrderNotifications::class, 'onOrderCancelledByCustomer']);
        Event::listen(CancellationRequestedByCustomer::class, [SendOrderNotifications::class, 'onCancellationRequested']);
        Event::listen(AdminOrderStatusChanged::class, [SendOrderNotifications::class, 'onAdminOrderStatusChanged']);
        Event::listen(AdminOrderCancelled::class, [SendOrderNotifications::class, 'onAdminOrderCancelled']);
        Event::listen(CancellationRejectedByAdmin::class, [SendOrderNotifications::class, 'onCancellationRejected']);
        Event::listen(ReviewSubmitted::class, [SendReviewNotifications::class, 'onReviewSubmitted']);
        Event::listen(MembershipUpgraded::class, [SendMembershipNotifications::class, 'onMembershipUpgraded']);
        Event::listen(GiftSentToUser::class, [SendGiftNotifications::class, 'onGiftSent']);
        Event::listen(RoutineCompleted::class, [SendRoutineNotifications::class, 'onRoutineCompleted']);
        Event::listen(UserBanned::class, [SendAccountNotifications::class, 'onUserBanned']);
        Event::listen(UserRestored::class, [SendAccountNotifications::class, 'onUserRestored']);
        Event::listen(ReturnRequestApprovedByAdmin::class, [SendReturnNotifications::class, 'onReturnApproved']);
        Event::listen(ReturnRequestRejectedByAdmin::class, [SendReturnNotifications::class, 'onReturnRejected']);
        Event::listen(SkinCareRecommendedToUser::class, [SendSkinCareNotifications::class, 'onSkinCareRecommended']);
        Event::listen(ReviewHiddenByAdmin::class, [SendReviewModerationNotifications::class, 'onReviewHidden']);
        Event::listen(ReviewRepliedByAdmin::class, [SendReviewModerationNotifications::class, 'onReviewReplied']);
        JsonResource::withoutWrapping();
        PromoBanner::observe(PromoBannerObserver::class);
        Product::observe(ProductObserver::class);
        ProductVariant::observe(VariantObserver::class);
        Brand::observe(BrandObserver::class);
        Category::observe(CategoryObserver::class);

        // =================================================================
        // LOGIKA OTOMATIS: LOCALHOST vs NGROK
        // =================================================================
        if (! app()->runningInConsole()) {
            $request = request();
            $host = $request->getHost();

            // Cek apakah ini Ngrok?
            $isNgrok = Str::contains($host, ['ngrok-free.dev', 'ngrok-free.app']);

            if ($isNgrok) {
                // === KONDISI 1: NGROK (HTTPS) ===

                // A. Paksa URL HTTPS
                URL::forceScheme('https');
                $this->app['request']->server->set('HTTPS', 'on');

                // B. Paksa Config URL ke Ngrok
                $ngrokUrl = 'https://'.$host;
                config([
                    'app.url' => $ngrokUrl,
                    'app.asset_url' => $ngrokUrl,
                    'filesystems.disks.public.url' => $ngrokUrl.'/storage',
                ]);

                // C. SETUP COOKIE KHUSUS NGROK (SOLUSI FCM 401)
                config([
                    'session.secure' => true,     // <--- WAJIB TRUE DI NGROK
                    'session.same_site' => 'lax',
                    'session.domain' => null,     // Biarkan browser atur domain
                ]);

                // D. Whitelist Sanctum
                $currentSanctum = config('sanctum.stateful', []);
                if (is_string($currentSanctum)) {
                    $currentSanctum = explode(',', $currentSanctum);
                }
                $currentSanctum[] = $host;
                config(['sanctum.stateful' => array_values(array_unique($currentSanctum))]);

            } elseif (in_array($host, ['localhost', '127.0.0.1', '::1'], true) || ! $request->secure()) {
                // === KONDISI 2: HTTP (biasanya localhost) ===

                // Matikan cookie aman hanya untuk HTTP. Host HTTPS produksi
                // tetap memakai nilai SESSION_SECURE_COOKIE dari env.
                config([
                    'session.secure' => false,
                ]);
            }
        }
    }
}
