<section id="home" class="hero">
    <div class="container">

        <div class="hero-panel">

            <div class="hero-avatar">

                @if ($profilePhoto)

                    <img
                        src="{{ $profilePhoto }}"
                        alt="Foto profil Andhika Wicaksana"
                        loading="eager"
                    >

                @else

                    <span class="hero-avatar-placeholder" aria-hidden="true">
                        <i class="fa-solid fa-user"></i>
                    </span>

                @endif

            </div>

            <p class="hero-greeting">
                👋 Halo, saya
            </p>

            <h1>
                Andhika <span>Wicaksana</span>
            </h1>

            <p class="hero-description">
                Seorang developer yang sedang belajar dan
                membangun berbagai project menggunakan Laravel,
                PHP, database, dan teknologi web modern.
            </p>

            <div class="hero-actions">

                <a href="#projects" class="button">
                    <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    Lihat Project
                </a>

                <a href="#contact" class="button button--ghost">
                    <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                    Hubungi Saya
                </a>

            </div>

        </div>

        <a href="#about" class="hero-scroll">
            <span>Kenali lebih dekat</span>
            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
        </a>

    </div>
</section>
