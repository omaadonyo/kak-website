<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $siteName = \App\Models\SiteSetting::get('site_name', 'Kak Technical Services'); @endphp
    <title>@yield('title', $siteName) - {{ $siteName }}</title>
    <meta name="description" content="@yield('meta_description', \App\Models\SiteSetting::get('site_description', 'Professional handyman services in Kampala, Uganda. Plumbing, Electricals, Carpentry, Civil Works, Painting, Tiling, Roofing & Landscaping.'))">
    <meta name="keywords" content="@yield('meta_keywords', 'handyman, Kampala, plumbing, electrical, carpentry, construction, Uganda, home repairs, civil works, painting, tiling, roofing, landscaping')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    @php $ogImgId = \App\Models\SiteSetting::get('og_image_id'); $ogImg = $ogImgId ? \App\Models\Media::find($ogImgId)?->url : asset('storage/media/hero-home.jpg'); @endphp
    <meta property="og:title" content="@yield('og_title', $siteName)" />
    <meta property="og:description" content="@yield('og_description', \App\Models\SiteSetting::get('site_description', 'Professional handyman services in Kampala.'))" />
    <meta property="og:image" content="@yield('og_image', $ogImg)" />
    <meta property="og:url" content="@yield('canonical', url()->current())" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:site_name" content="{{ $siteName }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('og_title', $siteName)" />
    <meta name="twitter:description" content="@yield('og_description', \App\Models\SiteSetting::get('site_description'))" />
    <meta name="twitter:image" content="@yield('og_image', $ogImg)" />
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @php $font = \App\Models\SiteSetting::get('font_family', 'Inter'); @endphp
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($font) }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-white dark:bg-navy-950 text-navy-900 dark:text-white/90 font-sans antialiased">

    <x-public-nav />

    <main>
        @yield('content')
    </main>

    <x-public-footer />

    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            const html = document.documentElement;
            if (stored === 'light' || (!stored && !window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                html.classList.remove('dark');
            } else {
                html.classList.add('dark');
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
