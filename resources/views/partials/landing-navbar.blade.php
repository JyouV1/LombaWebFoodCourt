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

<style>
    .landing-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        height: 72px;
        transition: background-color var(--transition-base), height var(--transition-base), box-shadow var(--transition-base);
        
        /* Default state: fade black gradient to transparent */
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.3) 60%, rgba(0, 0, 0, 0) 100%);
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
        font-size: 28px;
        letter-spacing: -0.5px;
        text-decoration: none;
        transition: transform var(--transition-fast), font-size var(--transition-base), text-shadow var(--transition-base);
        line-height: 1;
        /* Highlight effect */
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.15), 0 0 1px rgba(0, 0, 0, 0.1);
    }

    .landing-navbar__logo:hover {
        transform: scale(1.02);
        text-shadow: 0 4px 16px rgba(0, 0, 0, 0.2), 0 0 2px rgba(0, 0, 0, 0.15);
    }

    .landing-navbar--scrolled .landing-navbar__logo {
        font-size: 24px;
        /* Subtle highlight on scrolled state (white bg) */
        text-shadow: 0 1px 3px rgba(14, 177, 210, 0.15), 0 0 1px rgba(8, 76, 97, 0.15);
    }

    .landing-navbar--scrolled .landing-navbar__logo:hover {
        text-shadow: 0 2px 8px rgba(14, 177, 210, 0.25), 0 0 2px rgba(8, 76, 97, 0.25);
    }

    .landing-navbar__logo-flavor {
        color: #0EB1D2;
        transition: color var(--transition-fast);
    }

    .landing-navbar__logo-land {
        color: #084C61;
        transition: color var(--transition-fast);
    }

    /* Ensure logo colors remain consistent when scrolled */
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
            font-size: 24px;
        }

        .landing-navbar--scrolled .landing-navbar__logo {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .landing-navbar__logo {
            font-size: 22px;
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
        const pageContent = document.querySelector('.page-content');
        if (!navbar) return;

        let lastScrollY = window.scrollY;
        let ticking = false;

        function updateNavbar() {
            const scrollY = window.scrollY;
            const isScrolled = scrollY > 20;
            const isMobile = window.innerWidth <= 768;
            
            if (isScrolled) {
                navbar.classList.add('landing-navbar--scrolled');
                if (pageContent) {
                    pageContent.style.paddingTop = isMobile ? '56px' : '64px';
                }
            } else {
                navbar.classList.remove('landing-navbar--scrolled');
                if (pageContent) {
                    pageContent.style.paddingTop = isMobile ? '64px' : '72px';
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