<nav class="landing-navbar" id="landingNavbar" role="navigation" aria-label="Navigasi utama">
    <div class="landing-navbar__container">
        <div class="landing-navbar__left">
            <a href="#" class="landing-navbar__logo" aria-label="FlavorLand - Beranda">
                <span class="landing-navbar__logo-flavor">flavor</span>
                <span class="landing-navbar__logo-land">Land</span>
            </a>
        </div>
        <div class="landing-navbar__right">
            <!-- Navigation links can be added here if needed -->
        </div>
    </div>
</nav>

<!-- Gradient overlay behind page content (not covering text) -->
<div class="landing-gradient-overlay" id="landingGradientOverlay" aria-hidden="true"></div>

<style>
    .landing-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        height: 72px;
        transition: background-color var(--transition-base), height var(--transition-base), box-shadow var(--transition-base);
        
        /* Default state: transparent, gradient is on separate overlay */
        background: transparent;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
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
        color: #0EB1D2;
        transition: color var(--transition-fast);
    }

    .landing-navbar__logo-land {
        color: #084C61;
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
</style>

<script>
    (function() {
        'use strict';
        
        const navbar = document.getElementById('landingNavbar');
        const gradientOverlay = document.getElementById('landingGradientOverlay');
        const pageContent = document.querySelector('.page-content');
        if (!navbar || !gradientOverlay) return;

        let lastScrollY = window.scrollY;
        let ticking = false;

        function updateNavbar() {
            const scrollY = window.scrollY;
            const isScrolled = scrollY > 20;
            const isMobile = window.innerWidth <= 768;
            
            if (isScrolled) {
                navbar.classList.add('landing-navbar--scrolled');
                gradientOverlay.classList.add('landing-gradient-overlay--hidden');
                if (pageContent) {
                    pageContent.style.paddingTop = isMobile ? '56px' : '64px';
                }
            } else {
                navbar.classList.remove('landing-navbar--scrolled');
                gradientOverlay.classList.remove('landing-gradient-overlay--hidden');
                if (pageContent) {
                    pageContent.style.paddingTop = isMobile ? '72px' : '72px';
                }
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