import { initApproach } from './animations/approach';
import { initBlog, initPost } from './animations/blog';
import { initFitText } from './animations/fit-text';
import { initIndustries } from './animations/industries';
import { initLanding } from './animations/landing';
import { initMenu } from './animations/menu';
import { initProgress } from './animations/progress';
import { initTestimonials } from './animations/testimonials';
import { initTurnstile } from './turnstile';

document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('[data-site-header]');

    if (header) {
        initMenu(header);
    }

    initLanding();
    initFitText();

    const approach = document.querySelector('[data-approach]');

    if (approach) {
        initApproach(approach);
    }
    initProgress();

    const testimonials = document.querySelector('[data-testimonials]');

    if (testimonials) {
        initTestimonials(testimonials);
    }

    const industries = document.querySelector('#industries');

    if (industries) {
        initIndustries(industries);
    }

    const blog = document.querySelector('[data-blog]');

    if (blog) {
        initBlog(blog);
    }

    const post = document.querySelector('[data-post]');

    if (post) {
        initPost(post);
    }

    initTurnstile();
});
