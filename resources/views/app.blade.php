<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $seoDefaults = [
                'title' => config('app.name', 'SkinLab Beauty').' — Toko Skincare Indonesia',
                'description' => 'SkinLab Beauty — toko skincare Indonesia: katalog perawatan kulit terkurasi, skin analysis gratis, routine pagi/malam, dan pengiriman ke seluruh Indonesia.',
                'image' => url('/images/logo.png'),
                'type' => 'website',
            ];
            $seoStatic = [
                'about' => ['title' => 'Tentang SkinLab Beauty', 'description' => 'Mengenal SkinLab Beauty: kurasi produk skincare terpercaya, skin analysis gratis, dan routine harian yang dipersonalisasi.'],
                'contact' => ['title' => 'Hubungi Kami — SkinLab Beauty', 'description' => 'Hubungi tim SkinLab Beauty untuk pertanyaan produk, pesanan, dan pengiriman.'],
                'faq' => ['title' => 'FAQ — SkinLab Beauty', 'description' => 'Jawaban atas pertanyaan umum tentang pengiriman, retur, pembayaran, dan cara kerja skin analysis SkinLab Beauty.'],
                'terms-of-service' => ['title' => 'Syarat Layanan — SkinLab Beauty', 'description' => 'Syarat dan ketentuan penggunaan layanan toko online SkinLab Beauty.'],
                'privacy-policy' => ['title' => 'Kebijakan Privasi — SkinLab Beauty', 'description' => 'Bagaimana SkinLab Beauty mengumpulkan, menggunakan, dan melindungi data pribadi pelanggan.'],
            ];
            $seoPath = trim(request()->path(), '/');
            $seoProp = isset($page['props']['seo']) && is_array($page['props']['seo']) ? $page['props']['seo'] : [];
            $seo = array_merge($seoDefaults, $seoStatic[$seoPath] ?? [], $seoProp);
            $seoCanonical = $seo['canonical'] ?? url()->current();
            $seoNoindexSegments = ['skinlab-center', 'cart', 'checkout', 'settings', 'orders', 'wishlist', 'dashboard', 'my-routine', 'notifications', 'rewards', 'promo', 'login', 'register', 'forgot-password', 'reset-password', 'email'];
            $seoIsNoindex = in_array(explode('/', $seoPath)[0] ?? '', $seoNoindexSegments, true);
            $seoOrgLd = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'SkinLab Beauty',
                'url' => url('/'),
                'logo' => url('/images/logo.png'),
            ];
            $seoSiteLd = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => 'SkinLab Beauty',
                'url' => url('/'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => url('/search?q={query}'),
                    'query-input' => 'required name=query',
                ],
            ];
        @endphp

        <meta name="description" content="{{ $seo['description'] }}">
        <meta name="robots" content="{{ $seoIsNoindex ? 'noindex, nofollow' : 'index, follow' }}">
        <link rel="canonical" href="{{ $seoCanonical }}">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
        <meta property="og:site_name" content="SkinLab Beauty">
        <meta property="og:locale" content="id_ID">
        <meta property="og:url" content="{{ $seoCanonical }}">
        <meta property="og:image" content="{{ $seo['image'] }}">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="{{ $seo['title'] }}">
        <meta name="twitter:description" content="{{ $seo['description'] }}">
        <script nonce="{{ request()->attributes->get('csp-nonce') }}" type="application/ld+json">{!! json_encode($seoOrgLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script nonce="{{ request()->attributes->get('csp-nonce') }}" type="application/ld+json">{!! json_encode($seoSiteLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @if (! empty($seo['jsonLd']))
            @foreach ((array) $seo['jsonLd'] as $seoLd)
                <script nonce="{{ request()->attributes->get('csp-nonce') }}" type="application/ld+json">{!! json_encode($seoLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
            @endforeach
        @endif

        @php
            // PERBAIKAN FINAL UNTUK NGROK & CORS:
            // Kita secara paksa menimpa asset_url di scope Blade
            $host = request()->getHost();
            
            if (\Illuminate\Support\Str::contains($host, 'ngrok-free.dev')) {
                // Force asset URL menjadi HTTPS Ngrok domain
                config(['app.asset_url' => 'https://' . $host]);
            }
            // Jika tidak Ngrok, biarkan Laravel menggunakan config APP_URL default
        @endphp

        <script nonce="{{ request()->attributes->get('csp-nonce') }}">
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';
                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        <style nonce="{{ request()->attributes->get('csp-nonce') }}">
            html {
                background-color: oklch(1 0 0);
            }
            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=instrument-serif:400,400i" rel="stylesheet" />

        @routes
        
        @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>