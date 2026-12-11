import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initProgress() {
    const sections = document.querySelectorAll('section.steps-progress-bar');

    if (!sections.length) {
        return;
    }

    sections.forEach((section) => {
        const progressBar = section.querySelector('.progress-bar');
        const barFill = progressBar?.querySelector('.bar-fill');
        const barBlur = progressBar?.querySelector('.bar-blur');
        const progressBarBtn = progressBar?.querySelector('.progress-bar-btn');

        if (!progressBar || !barFill || !barBlur || !progressBarBtn) {
            return;
        }

        gsap.set([barFill, barBlur], {
            height: 0,
            transformOrigin: 'top',
        });

        ScrollTrigger.create({
            trigger: section,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 1,
            onUpdate: (self) => {
                const targetHeight = self.progress * progressBar.offsetHeight;

                gsap.set([barFill, barBlur], { height: targetHeight });
                gsap.set(progressBarBtn, { y: -5 + targetHeight });
            },
        });
    });
}
