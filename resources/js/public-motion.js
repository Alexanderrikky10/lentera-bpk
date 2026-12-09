import { gsap } from 'gsap';
import { animate, inView } from 'motion';
import Lenis from 'lenis';

/**
 * Animasi halaman publik & mode pemantau.
 *
 * Hanya dimuat lewat layout publik (beranda, login, pemantau) sehingga panel
 * admin tetap minim animasi. Semua animasi dan smooth scroll dimatikan bila
 * pengguna memilih prefers-reduced-motion.
 */
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const startSmoothScroll = () => {
    const lenis = new Lenis({
        duration: 1.05,
        smoothWheel: true,
        touchMultiplier: 1.2,
    });

    const raf = (time) => {
        lenis.raf(time);
        requestAnimationFrame(raf);
    };

    requestAnimationFrame(raf);
};

const animateHero = () => {
    const hero = document.querySelector('[data-motion-hero]');

    if (!hero) {
        return;
    }

    const items = hero.querySelectorAll('[data-motion-item]');

    if (items.length === 0) {
        return;
    }

    gsap.from(items, {
        opacity: 0,
        y: 18,
        duration: 0.45,
        ease: 'power2.out',
        stagger: 0.07,
        clearProps: 'opacity,transform',
    });
};

const animateSections = () => {
    inView(
        '[data-motion-reveal]',
        (element) => {
            animate(element, { y: [16, 0] }, { duration: 0.35, ease: 'easeOut' });
        },
        { margin: '0px 0px -8% 0px' },
    );
};

if (!prefersReducedMotion) {
    document.documentElement.classList.add('motion-ready');

    startSmoothScroll();
    animateHero();
    animateSections();
}
