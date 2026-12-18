import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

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
