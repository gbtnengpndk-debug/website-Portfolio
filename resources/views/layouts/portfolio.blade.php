<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Portfolio | Andhika')</title>

    <meta name="description" content="Portfolio Andhika — project, skills, dan informasi tentang saya.">

    <meta name="author" content="Andhika">

    <meta name="robots" content="index, follow">

    <meta name="theme-color" content="#e0f2fe" data-theme-color>

    {{-- Tentukan tema sebelum paint pertama agar tidak berkedip --}}
    <script>
        (function () {
            var theme = 'light';

            try {
                var stored = localStorage.getItem('portfolio-theme');

                if (stored === 'light' || stored === 'dark') {
                    theme = stored;
                } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    theme = 'dark';
                }
            } catch (error) {
                theme = 'light';
            }

            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.style.colorScheme = theme;

            var meta = document.querySelector('meta[data-theme-color]');

            if (meta) {
                meta.setAttribute('content', theme === 'dark' ? '#041a29' : '#e0f2fe');
            }
        })();
    </script>

    {{-- Open Graph --}}
    <meta property="og:type" content="website">

    <meta property="og:title" content="@yield('title', 'Portfolio | Andhika')">

    <meta property="og:description" content="Portfolio Andhika — project, skills, dan informasi tentang saya.">

    <meta property="og:url" content="{{ url('/') }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="canonical" href="{{ url('/') }}">

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

    <div class="page-backdrop" aria-hidden="true">
        <span class="orb orb--1"></span>
        <span class="orb orb--2"></span>
        <span class="orb orb--3"></span>
    </div>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ asset('js/portfolio.js') }}" defer></script>

</body>

</html>
