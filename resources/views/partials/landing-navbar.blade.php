<nav class="landing-navbar {{ ($solid ?? false) ? 'landing-navbar--solid' : '' }}" id="landingNavbar" role="navigation" aria-label="Navigasi utama">
    <div class="landing-navbar__container">
        <div class="landing-navbar__left">
            <a href="{{ route('home') }}" class="landing-navbar__logo" aria-label="FlavorLand - Beranda">
                <span class="landing-navbar__logo-flavor">flavor</span>
                <span class="landing-navbar__logo-land">Land</span>
            </a>
        </div>
        <div class="landing-navbar__right">
            <a href="{{ route('home') }}#tentang-kami" class="landing-navbar__link">Tentang Kami</a>
            <a href="{{ route('home') }}#cara-memesan" class="landing-navbar__link">Cara Memesan</a>
            <a href="{{ route('customer.contact') }}" class="landing-navbar__link">Kontak</a>
            <a href="{{ route('home') }}#foodcourt-list" class="landing-navbar__link">Temukan Foodcourtmu</a>
        </div>
    </div>
</nav>

@unless($solid ?? false)
<!-- Gradient overlay behind page content (not covering text) -->
<div class="landing-gradient-overlay" id="landingGradientOverlay" aria-hidden="true"></div>
@endunless

<style>
    .landing-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        height: 72px;
        transition: background-color var(--transition-base), height var(--transition-base), box-shadow var(--transition-base);
        
        /* Default state: transparent so it blends seamlessly with the Discover banner */
        background: transparent;
    }

    .landing-navbar--scrolled {
        height: 64px;
        background: #FFFFFF;
        box-shadow: var(--shadow-sm);
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }

    /* Gradient overlay - sits behind content, not covering text */
    .landing-gradient-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 160px;
        z-index: 0;
        pointer-events: none;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.55) 20%, rgba(0, 0, 0, 0.35) 45%, rgba(0, 0, 0, 0.15) 70%, rgba(0, 0, 0, 0.05) 85%, rgba(0, 0, 0, 0) 100%);
        transition: opacity var(--transition-base), height var(--transition-base);
    }

    .landing-gradient-overlay--hidden {
        opacity: 0;
        height: 0;
    }

    .landing-navbar__container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .landing-navbar__left {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .landing-navbar__right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .landing-navbar__link {
        position: relative;
        font-size: 16px;
        font-weight: 600;
        color: #FFFFFF;
        text-decoration: none;
        transition: color var(--transition-fast);
        margin: 16px
    }

    .landing-navbar__link::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -4px;
        height: 2px;
        background: currentColor;
        transform: scaleX(0);
        transition: transform var(--transition-fast);
    }

    .landing-navbar__link:hover {
        color: #34E4EA;
    }

    .landing-navbar__link:hover::after {
        transform: scaleX(1);
    }

    .landing-navbar--scrolled .landing-navbar__link {
        color: #084C61;
    }

    .landing-navbar--scrolled .landing-navbar__link:hover {
        color: #0077A8;
    }

    .landing-navbar__logo {
        display: flex;
        align-items: center;
        font-weight: 800;
        font-size: 32px;
        letter-spacing: -0.5px;
        text-decoration: none;
        transition: transform var(--transition-fast), font-size var(--transition-base), color var(--transition-base);
        line-height: 1;
        font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        color: #FFFFFF;
    }

    .landing-navbar__logo:hover {
        transform: scale(1.02);
    }

    .landing-navbar__logo-flavor {
        color: #34E4EA;
        transition: color var(--transition-fast);
    }

    .landing-navbar__logo-land {
        color: #00B8F1;
        transition: color var(--transition-fast);
    }

    /* Scrolled state - brand colors on white background */
    .landing-navbar--scrolled .landing-navbar__logo {
        font-size: 24px;
        color: #084C61;
    }

    .landing-navbar--scrolled .landing-navbar__logo-flavor {
        color: #0EB1D2;
    }

    .landing-navbar--scrolled .landing-navbar__logo-land {
        color: #084C61;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .landing-navbar {
            height: 64px;
        }
        
        .landing-navbar__right {
            display: none;
        }
        
        .landing-navbar--scrolled {
            height: 56px;
        }

        .landing-navbar__container {
            padding: 0 16px;
        }

        .landing-navbar__logo {
            font-size: 28px;
        }

        .landing-navbar--scrolled .landing-navbar__logo {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .landing-navbar__logo {
            font-size: 26px;
        }

        .landing-navbar--scrolled .landing-navbar__logo {
            font-size: 18px;
        }
    }

    /* Solid variant for inner pages (no hero behind the navbar) */
    .landing-navbar--solid,
    .landing-navbar--solid.landing-navbar--scrolled {
        height: 64px;
        background: #FFFFFF;
        box-shadow: var(--shadow-sm);
    }

    .landing-navbar--solid .landing-navbar__link {
        color: #084C61;
    }

    .landing-navbar--solid .landing-navbar__logo {
        font-size: 24px;
        color: #084C61;
    }

    .landing-navbar--solid .landing-navbar__logo-flavor {
        color: #0EB1D2;
    }

    .landing-navbar--solid .landing-navbar__logo-land {
        color: #084C61;
    }

    @media (max-width: 768px) {
        .landing-navbar--solid,
        .landing-navbar--solid.landing-navbar--scrolled {
            height: 56px;
        }

        .landing-navbar--solid .landing-navbar__logo {
            font-size: 20px;
        }
    }
</style>

<script>
    (function() {
        'use strict';
        
        const navbar = document.getElementById('landingNavbar');
        const gradientOverlay = document.getElementById('landingGradientOverlay');
        if (!navbar || !gradientOverlay) return;

        let lastScrollY = window.scrollY;
        let ticking = false;

        function updateNavbar() {
            const scrollY = window.scrollY;
            const isScrolled = scrollY > 20;
            
            if (isScrolled) {
                navbar.classList.add('landing-navbar--scrolled');
                gradientOverlay.classList.add('landing-gradient-overlay--hidden');
            } else {
                navbar.classList.remove('landing-navbar--scrolled');
                gradientOverlay.classList.remove('landing-gradient-overlay--hidden');
            }
            
            lastScrollY = scrollY;
            ticking = false;
        }

        function onScroll() {
            if (!ticking) {
                window.requestAnimationFrame(updateNavbar);
                ticking = true;
            }
        }

        // Initial check
        updateNavbar();

        // Listen for scroll with passive listener for performance
        window.addEventListener('scroll', onScroll, { passive: true });

        // Handle resize to adjust for mobile breakpoint changes
        let resizeTicking = false;
        function onResize() {
            if (!resizeTicking) {
                window.requestAnimationFrame(() => {
                    updateNavbar();
                    resizeTicking = false;
                });
                resizeTicking = true;
            }
        }
        window.addEventListener('resize', onResize, { passive: true });

        // Cleanup function (if needed for SPA navigation)
        window.cleanupLandingNavbar = function() {
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onResize);
        };
    })();
</script>