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
        const phone = window.matchMedia('(hover: none), (pointer: coarse)').matches;
        let videoPlayed = false;
        let playPending = false;
        let armed = phone;

        const videoInView = () => {
            if (!video) {
                return false;
            }

            const rect = video.getBoundingClientRect();

            return rect.bottom > 80 && rect.top < window.innerHeight - 80;
        };

        const showStill = () => {
            if (!video) {
                return;
            }

            const seek = () => {
                const duration = video.duration;

                if (!Number.isFinite(duration) || duration <= 0.2 || video.currentTime > 0.45) {
                    return;
                }

                try {
                    video.currentTime = Math.max(0, duration - 0.08);
                } catch {
                    // Seeking waits until the browser can read the file.
                }
            };

            if (video.readyState >= 1) {
                seek();
            } else {
                video.addEventListener('loadedmetadata', seek, { once: true });
            }
        };

        const playVideo = () => {
            if (!video || !armed || videoPlayed || playPending) {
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

                if (videoInView()) {
                    showStill();
                }
            });
        };

        const playIfVisible = () => {
            if (!videoInView()) {
                return;
            }

            armed = true;
            playVideo();
        };

        if (video && phone) {
            video.autoplay = true;
            video.muted = true;
            video.playsInline = true;
            video.setAttribute('autoplay', '');
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');

            window.addEventListener('touchstart', playIfVisible, { passive: true, capture: true });
            window.addEventListener('touchmove', playIfVisible, { passive: true, capture: true });
            window.addEventListener('touchend', playIfVisible, { passive: true, capture: true });

            if (typeof IntersectionObserver !== 'undefined') {
                const observer = new IntersectionObserver((entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) {
                        playIfVisible();
                    }
                }, { threshold: 0.2 });

                observer.observe(video);
            }

            playIfVisible();
        }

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
