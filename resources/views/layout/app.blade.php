<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($seo = $seoOverride ?? \App\Models\SeoSetting::where('page', request()->route()?->getName())->first())
    <title>{{ $seo?->meta_title ?: trim($__env->yieldContent('title', config('app.name'))) }}</title>
    @if($seoDescription = \App\Support\RichText::text($seo?->meta_description))
        <meta name="description" content="{{ $seoDescription }}">
    @endif
    @if(data_get($seo, 'focus_keyword'))
        <meta name="keywords" content="{{ data_get($seo, 'focus_keyword') }}">
    @endif
    <link rel="canonical" href="https://albahubbusiness.com{{ request()->getPathInfo() }}" />
    <meta name="google-site-verification" content="NgBKvLBNJMtX3t3ej9pyykmeORIx8CJVmfiQbjky_6g" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5ZSR38MW"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    @include('layout.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
    @stack('styles')
</head>
<body>
    @include('layout.loader')

    @include('layout.header')

    <main>
        @yield('content')

        @include('layout.faq')
    </main>

    @include('layout.footer')

    @include('layout.quick-contact')

    <script src="{{ asset('assets/js/cf-select.js') }}?v={{ @filemtime(public_path('assets/js/cf-select.js')) }}"></script>
    <script>
        // Links, buttons, images, icons and videos can't be dragged (no ghost box with the link name/URL following the cursor).
        document.addEventListener('dragstart', function (e) {
            if (e.target && e.target.closest && e.target.closest('a, img, svg, button, video, picture')) e.preventDefault();
        });
    </script>
    <script>
        // Media protection: no right-click / long-press "Save image" menu on images, videos and picture-style banners.
        document.addEventListener('contextmenu', function (e) {
            if (e.target && e.target.closest && e.target.closest('img, video, picture, svg, canvas, [style*="background-image"], .hero-slide, .insights-banner, .about-banner, .contact-banner')) e.preventDefault();
        });
        document.querySelectorAll('video').forEach(function (v) { v.setAttribute('controlsList', 'nodownload'); v.setAttribute('disablePictureInPicture', ''); });
    </script>
    <script>
        // Header: hides while scrolling down, slides back in while scrolling up; always shown at the top of the page.
        (function () {
            var header = document.querySelector('.site-header'), toggle = document.getElementById('navToggle');
            if (!header) return;
            var last = window.pageYOffset, ticking = false;
            function update() {
                ticking = false;
                var y = Math.max(0, window.pageYOffset), d = y - last;
                if (y <= 10) { header.classList.remove('is-hidden', 'is-stuck'); last = y; return; }
                if (Math.abs(d) < 6) return;
                var navOpen = toggle && toggle.getAttribute('aria-expanded') === 'true';
                if (d > 0 && !navOpen) header.classList.add('is-hidden');
                else if (d < 0) { header.classList.remove('is-hidden'); header.classList.add('is-stuck'); }
                last = y;
            }
            window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
        })();
    </script>
    @stack('scripts')
</body>
</html>