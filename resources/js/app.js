import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { createIcons, icons } from 'lucide';
import './frontend.js';
import './theme-toggle.js';

gsap.registerPlugin(ScrollTrigger);
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.lucide = { createIcons: () => createIcons({ icons }) };
Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();
