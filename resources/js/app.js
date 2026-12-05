import './bootstrap';
import Alpine from 'alpinejs';
import { compoundingEngine } from './financial-engine';

Alpine.data('compoundingEngine', compoundingEngine);

document.addEventListener('click', (e) => {
    const link = e.target.closest('[data-module-link]');
    if (!link) return;
    e.preventDefault();
    window.dispatchEvent(new CustomEvent('switch-module', { detail: link.dataset.moduleLink }));
});

window.Alpine = Alpine;
Alpine.start();

