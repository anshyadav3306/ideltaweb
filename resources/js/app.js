import Alpine from 'alpinejs';
import { subjectCatalogue } from './subject-catalogue.js';
import { subjectSearch } from './subject-search.js';
import { supportWidget } from './support-widget.js';
import { initActionFeedback } from './action-feedback.js';

window.subjectCatalogue = subjectCatalogue;
window.subjectSearch = subjectSearch;
window.Alpine = Alpine;
Alpine.data('supportWidget', supportWidget);
Alpine.start();
initActionFeedback();

function initPasswordVisibility() {
    document.querySelectorAll('input[type="password"]').forEach((input, index) => {
        if (input.dataset.visibilityControl === 'ready') return;
        input.dataset.visibilityControl = 'ready';

        const wrapper = document.createElement('div');
        wrapper.className = 'relative';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.append(input);
        input.style.paddingRight = '4.5rem';

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'absolute inset-y-0 right-0 flex min-h-11 items-center rounded-r-xl px-3 text-sm font-semibold text-brand-700 hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600';
        button.textContent = 'Show';
        button.setAttribute('aria-label', 'Show password');
        button.setAttribute('aria-pressed', 'false');
        if (!input.id) input.id = `password-field-${index + 1}`;
        button.setAttribute('aria-controls', input.id);
        button.addEventListener('click', () => {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Hide' : 'Show';
            button.setAttribute('aria-label', `${visible ? 'Hide' : 'Show'} password`);
            button.setAttribute('aria-pressed', String(visible));
        });
        wrapper.append(button);
    });
}

initPasswordVisibility();
document.addEventListener('livewire:navigated', initPasswordVisibility);

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
let motionObserver;
const visibleScenes = new Set();

function updateFloatingMotion() {
    visibleScenes.forEach((scene) => {
        scene.classList.toggle('motion-active', !document.hidden && !reducedMotion.matches);
    });
}

function initMotion() {
    motionObserver?.disconnect();
    visibleScenes.clear();
    document.documentElement.classList.remove('js');
    document.querySelectorAll('.motion-pending, .motion-active').forEach((item) => {
        item.classList.remove('motion-pending', 'motion-active');
    });

    if (reducedMotion.matches || !('IntersectionObserver' in window)) return;

    motionObserver = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            if (target.hasAttribute('data-float-scene')) {
                if (isIntersecting) visibleScenes.add(target);
                else {
                    visibleScenes.delete(target);
                    target.classList.remove('motion-active');
                }
            } else if (isIntersecting) {
                target.classList.remove('motion-pending');
                motionObserver.unobserve(target);
            }
        });
        updateFloatingMotion();
    });

    document.querySelectorAll('[data-motion-reveal]').forEach((item) => {
        if (item.getBoundingClientRect().top > window.innerHeight) {
            item.classList.add('motion-pending');
            motionObserver.observe(item);
        }
    });
    document.querySelectorAll('[data-float-scene]').forEach((scene) => motionObserver.observe(scene));
    document.documentElement.classList.add('js');
}

initMotion();
document.addEventListener('visibilitychange', updateFloatingMotion);
document.addEventListener('livewire:navigated', initMotion);
reducedMotion.addEventListener('change', initMotion);

// Close native disclosure menus when a user clicks anywhere outside them.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details[open]').forEach((details) => {
        if (!details.contains(event.target)) details.open = false;
    });
});

// Load the 3D scene only on desktop homepages. The SVG remains the fallback.
const desktopHero = window.matchMedia('(min-width: 1024px) and (hover: hover) and (pointer: fine)');
let disposeHero = () => {};
let heroLoadVersion = 0;

function stopHeroScene() {
    heroLoadVersion++;
    disposeHero();
    disposeHero = () => {};
}

async function initHeroScene() {
    stopHeroScene();
    const hero = document.querySelector('[data-hero-canvas]')?.closest('[data-float-scene]');
    if (!hero || !desktopHero.matches || reducedMotion.matches) return;

    const version = heroLoadVersion;
    try {
        const { mountHeroScene } = await import('./hero-scene.js');
        if (version !== heroLoadVersion || !hero.isConnected) return;
        disposeHero = mountHeroScene(hero);
    } catch {
        // Keep the SVG scene visible if the module or WebGL cannot start.
    }
}

initHeroScene();
desktopHero.addEventListener('change', initHeroScene);
reducedMotion.addEventListener('change', initHeroScene);
document.addEventListener('livewire:navigating', stopHeroScene);
document.addEventListener('livewire:navigated', initHeroScene);
