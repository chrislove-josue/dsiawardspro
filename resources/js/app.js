import './bootstrap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const header = document.querySelector('[data-site-header]');
const menuToggle = document.querySelector('#nav-toggle');

if (header) {
    const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 20);

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
}

if (menuToggle) {
    document.querySelectorAll('.site-nav a').forEach((link) => {
        link.addEventListener('click', () => {
            menuToggle.checked = false;
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            menuToggle.checked = false;
        }
    });
}

const hero = document.querySelector('[data-hero-carousel]');

if (hero) {
    const slides = Array.from(hero.querySelectorAll('.home-hero-image'));
    const indicators = Array.from(hero.querySelectorAll('[data-slide-to]'));
    let activeSlide = 0;
    let timer;

    const showSlide = (index) => {
        activeSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle('is-active', slideIndex === activeSlide);
        });

        indicators.forEach((indicator, slideIndex) => {
            const isActive = slideIndex === activeSlide;
            indicator.classList.toggle('is-active', isActive);
            indicator.setAttribute('aria-pressed', String(isActive));
        });
    };

    const stopCarousel = () => window.clearInterval(timer);
    const startCarousel = () => {
        stopCarousel();
        if (!reduceMotion && !document.hidden && slides.length > 1) {
            timer = window.setInterval(() => showSlide(activeSlide + 1), 5000);
        }
    };

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', () => {
            showSlide(Number(indicator.dataset.slideTo));
            startCarousel();
        });
    });

    hero.addEventListener('mouseenter', stopCarousel);
    hero.addEventListener('mouseleave', startCarousel);
    hero.addEventListener('focusin', stopCarousel);
    hero.addEventListener('focusout', (event) => {
        if (!hero.contains(event.relatedTarget)) {
            startCarousel();
        }
    });
    document.addEventListener('visibilitychange', startCarousel);
    startCarousel();
}

if (!reduceMotion && 'IntersectionObserver' in window) {
    const revealTargets = document.querySelectorAll([
        '.home-content > section',
        '.official-page > section',
        '.official-page > .section-heading',
        '.official-page > .public-grid',
        '.official-page > .edition-list',
        '.official-page > .contact-layout',
        '.official-page > .partner-group',
        '.home-about > div',
        '.home-benefit-grid > article',
        '.home-category-grid > article',
        '.home-laureate-grid > article',
        '.home-sponsor-grid > div',
        '.press-editorial-grid > article',
        '.press-stats > div',
        '.press-awards-grid > article',
        '.press-media-grid > article',
        '.application-steps > article',
        '.expert-benefits > article',
        '.partner-logo-grid > .partner-logo-card',
    ].join(','));

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

    revealTargets.forEach((element, index) => {
        element.classList.add('scroll-reveal');
        element.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 90}ms`);
        revealObserver.observe(element);
    });
}

const videoDialog = document.querySelector('[data-video-dialog]');
const videoPlayer = document.querySelector('[data-video-player]');

if (videoDialog && videoPlayer) {
    document.querySelector('[data-video-open]')?.addEventListener('click', () => {
        if (typeof videoDialog.showModal === 'function') {
            videoDialog.showModal();
        }
    });

    videoDialog.addEventListener('click', (event) => {
        if (event.target === videoDialog) {
            videoDialog.close();
        }
    });

    videoDialog.addEventListener('close', () => {
        videoPlayer.pause();
        videoPlayer.currentTime = 0;
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && videoDialog.open) {
            event.preventDefault();
            videoDialog.close();
        }
    }, true);

    videoDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        videoDialog.close();
    });
}

document.querySelectorAll('[data-flip-card]').forEach((card) => {
    const toggleCard = () => {
        const isFlipped = card.classList.toggle('is-flipped');
        card.setAttribute('aria-pressed', String(isFlipped));
    };

    card.addEventListener('click', toggleCard);
    card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            toggleCard();
        }
    });
});

const footerHighlight = document.querySelector('[data-footer-highlight]');

if (footerHighlight) {
    const countUp = () => {
        footerHighlight.querySelectorAll('[data-count-up]').forEach((counter) => {
            const target = Number(counter.dataset.countUp);
            if (reduceMotion) {
                counter.textContent = target.toLocaleString('fr-FR');
                return;
            }

            const start = performance.now();
            const duration = 1200;

            const update = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                counter.textContent = Math.round(target * eased).toLocaleString('fr-FR');
                if (progress < 1) {
                    window.requestAnimationFrame(update);
                }
            };

            window.requestAnimationFrame(update);
        });
    };

    const showStatistics = () => {
        footerHighlight.classList.add('show-stats');
        footerHighlight.setAttribute('aria-label', 'Chiffres des DSI Awards');
        footerHighlight.querySelector('.footer-highlight-stats').setAttribute('aria-hidden', 'false');
        footerHighlight.querySelectorAll('[data-footer-slide-to]').forEach((control) => {
            control.setAttribute('aria-pressed', String(control.dataset.footerSlideTo === 'stats'));
        });
        countUp();
    };

    const showEdition = () => {
        footerHighlight.classList.remove('show-stats');
        footerHighlight.setAttribute('aria-label', 'À propos des DSI Awards');
        footerHighlight.querySelector('.footer-highlight-stats').setAttribute('aria-hidden', 'true');
        footerHighlight.querySelectorAll('[data-footer-slide-to]').forEach((control) => {
            control.setAttribute('aria-pressed', String(control.dataset.footerSlideTo === 'edition'));
        });
    };

    let showingStatistics = false;
    let slideTimer;
    const scheduleNextSlide = (delay) => {
        window.clearTimeout(slideTimer);
        if (reduceMotion) return;
        slideTimer = window.setTimeout(() => {
            showingStatistics = !showingStatistics;
            showingStatistics ? showStatistics() : showEdition();
            scheduleNextSlide(8000);
        }, delay);
    };

    footerHighlight.querySelectorAll('[data-footer-slide-to]').forEach((control) => {
        control.addEventListener('click', () => {
            showingStatistics = control.dataset.footerSlideTo === 'stats';
            showingStatistics ? showStatistics() : showEdition();
            scheduleNextSlide(8000);
        });
    });

    showEdition();
    scheduleNextSlide(6000);
}
