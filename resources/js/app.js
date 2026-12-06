import './bootstrap';
import Alpine from 'alpinejs';
import { compoundingEngine } from './financial-engine';

Alpine.data('compoundingEngine', compoundingEngine);

window.Alpine = Alpine;
Alpine.start();

