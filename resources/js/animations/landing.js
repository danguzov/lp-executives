import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initLanding() {
    const sections = document.querySelectorAll('section.landing');

    if (!sections.length) {
        return;
    }

    const players = [];

    sections.forEach((section) => {
        const video = section.querySelector('.play-on-viewport-enter');
        let videoPlayed = false;
        let playPending = false;
        let armed = false;

        const playVideo = () => {
            if (!video || !video.currentSrc || !armed || videoPlayed || playPending) {
                return;
            }

            if (!video.paused) {
                videoPlayed = true;

                return;
            }

            video.muted = true;
            video.playsInline = true;

            const attempt = video.play();

            if (!attempt || typeof attempt.then !== 'function') {
                videoPlayed = true;

                return;
            }

            playPending = true;
            attempt.then(() => {
                videoPlayed = true;
                playPending = false;
            }).catch(() => {
                playPending = false;
            });
        };

        players.push({
            section,
            arm() {
                armed = true;
                playVideo();
            },
        });
    });

    const start = () => {
        players.forEach(({ section, arm }) => {
            const svgPaths = section.querySelectorAll('.animate-path path');

            svgPaths.forEach((path) => {
                const length = path.getTotalLength();
                gsap.set(path, {
                    strokeDasharray: length,
                    strokeDashoffset: length,
                });
            });

            ScrollTrigger.create({
                trigger: section,
                start: 'top 80%',
                end: 'bottom 20%',
                onEnter: () => {
                    gsap.to(svgPaths, {
                        strokeDashoffset: 0,
                        duration: 2,
                        stagger: 0.2,
                        ease: 'power2.out',
                    });

                    arm();
                },
            });

            const mobileMarkerTop = section.querySelector('svg.landing-marker-top path');
            const mobileMarker = section.querySelector('svg.landing-marker path');

            if (mobileMarkerTop && mobileMarker) {
                [mobileMarkerTop, mobileMarker].forEach((path) => {
                    const length = path.getTotalLength();
                    gsap.set(path, {
                        strokeDasharray: length,
                        strokeDashoffset: length,
                    });
                });

                ScrollTrigger.create({
                    trigger: section,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 1,
                    onUpdate: (self) => {
                        const progress = self.progress * 2;
                        const topLength = mobileMarkerTop.getTotalLength();
                        const bottomLength = mobileMarker.getTotalLength();

                        if (progress <= 1) {
                            gsap.set(mobileMarkerTop, {
                                strokeDashoffset: Math.max(0, topLength - (topLength * progress)),
                            });
                            gsap.set(mobileMarker, {
                                strokeDashoffset: bottomLength,
                            });
                        }

                        if (progress > 1) {
                            gsap.set(mobileMarkerTop, { strokeDashoffset: 0 });
                            gsap.set(mobileMarker, {
                                strokeDashoffset: Math.max(0, bottomLength - (bottomLength * (progress - 1))),
                            });
                        }
                    },
                });
            }

            const contentOne = section.querySelector('.wysiwyg-content-wrapper-one .wysiwyg-content');
            const contentTwo = section.querySelector('.wysiwyg-content-wrapper-two .wysiwyg-content');
            const iconOne = section.querySelector('.icon-one');
            const iconTwo = section.querySelector('.icon-two');

            ScrollTrigger.create({
                trigger: section,
                start: 'top 80%',
                end: 'bottom 20%',
                onEnter: () => {
                    gsap.to([contentOne, iconOne], {
                        y: 0,
                        opacity: 1,
                        duration: 2,
                        ease: 'power2.out',
                    });

                    gsap.to([contentTwo, iconTwo], {
                        y: 0,
                        opacity: 1,
                        duration: 2,
                        delay: 0.2,
                        ease: 'power2.out',
                    });
                },
            });
        });
    };

    if (document.readyState === 'complete') {
        start();
    } else {
        window.addEventListener('load', start);
    }
}
