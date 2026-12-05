<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'Admin')
    </title>

    <meta name="theme-color" content="#e0f2fe" data-theme-color>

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

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

    <header class="admin-header">

        <div class="admin-header-inner">

            <h1 class="admin-logo">
                Admin<span>.</span>Dev
            </h1>

<nav class="admin-nav">

    <a
        href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
    >
        Dashboard
    </a>

    <a
        href="{{ route('admin.projects.index') }}"
        class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}"
    >
        Projects
    </a>

    <a
        href="{{ route('admin.skills.index') }}"
        class="{{ request()->routeIs('admin.skills.*') ? 'active' : '' }}"
    >
        Skills
    </a>

    <a
        href="{{ route('admin.profile.edit') }}"
        class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"
    >
        Profil
    </a>

    <a
        href="{{ route('admin.messages.index') }}"
        class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"
    >
        Messages
    </a>

    <a href="{{ url('/') }}" target="_blank">
        Portfolio
    </a>

    <button
        type="button"
        class="admin-theme-toggle"
        data-theme-toggle
        aria-pressed="false"
        aria-label="Aktifkan mode gelap"
        title="Mode gelap"
    >
        Tema
    </button>

    <form
        method="POST"
        action="{{ route('logout') }}"
        style="display: inline;"
    >
        @csrf

        <button type="submit" class="admin-logout">
            Logout
        </button>
    </form>

</nav>

        </div>

    </header>

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('js/portfolio.js') }}" defer></script>

</body>

</html>