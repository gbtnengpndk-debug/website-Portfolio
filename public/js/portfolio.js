(function () {
    'use strict';

    /* ========================================
       PORTFOLIO INTERAKSI
       - Tema terang / gelap
       - Menu mobile (hamburger)
       - Penanda menu aktif sesuai section
    ======================================== */

    var root = document.documentElement;
    var themeToggle = document.querySelector('[data-theme-toggle]');
    var themeMeta = document.querySelector('meta[data-theme-color]');
    var systemTheme = window.matchMedia('(prefers-color-scheme: dark)');

    var readStoredTheme = function () {
        try {
            var stored = localStorage.getItem('portfolio-theme');

            return stored === 'light' || stored === 'dark' ? stored : null;
        } catch (error) {
            return null;
        }
    };

    var setTheme = function (theme, persist) {
        var isDark = theme === 'dark';

        root.setAttribute('data-theme', theme);
        root.style.colorScheme = theme;

        if (themeMeta) {
            themeMeta.setAttribute('content', isDark ? '#041a29' : '#e0f2fe');
        }

        if (themeToggle) {
            themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            themeToggle.setAttribute('title', isDark ? 'Mode terang' : 'Mode gelap');
        }

        if (persist) {
            try {
                localStorage.setItem('portfolio-theme', theme);
            } catch (error) {
                /* Penyimpanan tidak tersedia: tema tetap berlaku untuk sesi ini. */
            }
        }
    };

    setTheme(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light', false);

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark', true);
        });
    }

    var onSystemThemeChange = function (event) {
        if (readStoredTheme()) {
            return;
        }

        setTheme(event.matches ? 'dark' : 'light', false);
    };

    if (typeof systemTheme.addEventListener === 'function') {
        systemTheme.addEventListener('change', onSystemThemeChange);
    } else if (typeof systemTheme.addListener === 'function') {
        systemTheme.addListener(onSystemThemeChange);
    }

    var navbar = document.querySelector('.navbar');

    if (navbar) {
        var updateNavbar = function () {
            navbar.classList.toggle('is-scrolled', window.scrollY > 8);
        };

        updateNavbar();

        window.addEventListener('scroll', updateNavbar, { passive: true });
    }

    var toggle = document.querySelector('.navbar__toggle');
    var links = document.getElementById('navbar-links');

    if (toggle && links) {
        var setOpen = function (open) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            links.classList.toggle('is-open', open);
        };

        var isOpen = function () {
            return toggle.getAttribute('aria-expanded') === 'true';
        };

        toggle.addEventListener('click', function () {
            setOpen(!isOpen());
        });

        links.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && isOpen()) {
                setOpen(false);
                toggle.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 760 && isOpen()) {
                setOpen(false);
            }
        });
    }

    /* Skills berjalan otomatis ke kiri */

    var marquee = document.querySelector('[data-skills-marquee]');
    var track = marquee && marquee.querySelector('[data-skills-track]');
    var group = track && track.querySelector('.skills-group');

    if (marquee && track && group) {
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        var template = group.cloneNode(true);
        template.setAttribute('aria-hidden', 'true');

        var buildMarquee = function () {
            if (reduceMotion.matches) {
                return;
            }

            // Tambah salinan sampai satu putaran selalu lebih lebar dari layar.
            while (track.scrollWidth < marquee.clientWidth * 2) {
                track.appendChild(template.cloneNode(true));
            }

            var shift = group.offsetWidth;

            if (!shift) {
                return;
            }

            track.style.setProperty('--skills-shift', '-' + shift + 'px');
            track.style.animationDuration = Math.max(12, Math.round(shift / 60)) + 's';
        };

        buildMarquee();

        var resizeTimer;

        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(buildMarquee, 200);
        });
    }

    /* Menu aktif mengikuti posisi scroll */

    var sections = Array.prototype.slice.call(document.querySelectorAll('section[id]'));

    if (!links || !sections.length || !('IntersectionObserver' in window)) {
        return;
    }

    var navLinks = Array.prototype.slice.call(links.querySelectorAll('a[href^="#"]'));

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) {
                return;
            }

            navLinks.forEach(function (link) {
                link.classList.toggle(
                    'is-active',
                    link.getAttribute('href') === '#' + entry.target.id
                );
            });
        });
    }, { rootMargin: '-45% 0px -50% 0px' });

    sections.forEach(function (section) {
        observer.observe(section);
    });
})();
