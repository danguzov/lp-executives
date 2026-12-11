import { showTestimonial } from './testimonials';

export function initIndustries(root) {
    const testimonials = document.getElementById('testimonials');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.querySelectorAll('[data-industry-story]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (!showTestimonial(link.dataset.industryStory)) {
                return;
            }

            event.preventDefault();
            testimonials?.scrollIntoView({
                behavior: reduceMotion ? 'auto' : 'smooth',
                block: 'start',
            });
        });
    });
}
