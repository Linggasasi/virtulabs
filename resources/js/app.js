import { initializeJakartaClocks } from './jakarta-clock';

initializeJakartaClocks();

const menuButton = document.querySelector('#mobile-menu-button');
const mobileMenu = document.querySelector('#mobile-menu');

if (menuButton instanceof HTMLButtonElement && mobileMenu instanceof HTMLElement) {
    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';

        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        mobileMenu.classList.toggle('hidden', isExpanded);
    });

    mobileMenu.addEventListener('click', (event) => {
        if (event.target instanceof HTMLAnchorElement) {
            menuButton.setAttribute('aria-expanded', 'false');
            mobileMenu.classList.add('hidden');
        }
    });
}

// Apple-style scroll reveal, progress bar & hero parallax on the landing page
const appleLanding = document.querySelector('[data-apple-scroll]');
if (appleLanding) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealItems = [...appleLanding.querySelectorAll('.vl-reveal')];

    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );
        revealItems.forEach((el) => observer.observe(el));
    }

    const header = document.querySelector('.vl-glass-header');
    const progressBar = document.querySelector('.vl-scroll-progress');
    const heroStage = appleLanding.querySelector('.vl-hero-stage');
    const heroArt = appleLanding.querySelector('.vl-hero-art-parallax');

    let ticking = false;
    const updateOnScroll = () => {
        ticking = false;
        const scrollY = window.scrollY || 0;
        const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
        const progress = Math.min(Math.max(scrollY / maxScroll, 0), 1);

        if (progressBar) {
            progressBar.style.setProperty('--vl-scroll', progress.toFixed(4));
        }
        if (header) {
            header.classList.toggle('is-scrolled', scrollY > 24);
        }

        if (!reducedMotion && heroStage) {
            const heroRatio = Math.min(scrollY / 520, 1);
            const scale = 1 - heroRatio * 0.045;
            const opacity = 1 - heroRatio * 0.28;
            const heroY = heroRatio * 18;
            heroStage.style.setProperty('--hero-scale', scale.toFixed(4));
            heroStage.style.setProperty('--hero-opacity', opacity.toFixed(3));
            heroStage.style.setProperty('--hero-y', `${heroY.toFixed(1)}px`);
            if (heroArt) {
                heroArt.style.setProperty('--art-y', `${(-heroRatio * 26).toFixed(1)}px`);
            }
        }
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateOnScroll);
            }
        },
        { passive: true }
    );
    updateOnScroll();
}
