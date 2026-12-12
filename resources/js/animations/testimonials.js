const DRAG_THRESHOLD = 8;
const SNAP_THRESHOLD = 48;
const STORY_MS = 800;
const ACTIVE_LOGO_SCALE = 2.05;
const IDLE_LOGO_SCALE = 0.72;
const SIDE_CARD_SCALE = 0.75;

let showByName = () => false;

export function showTestimonial(name) {
    return showByName(name);
}

export function initTestimonials(root) {
    const cards = [...root.querySelectorAll('[data-card]')];
    const logos = [...root.querySelectorAll('[data-logo]')];
    const cardTrack = root.querySelector('[data-card-track]');
    const logoTrack = root.querySelector('[data-logo-track]');
    const cardScroller = root.querySelector('[data-card-scroller]');
    const logoScroller = root.querySelector('[data-logo-scroller]');
    const counter = root.querySelector('[data-counter]');
    const dots = [...root.querySelectorAll('[data-dot]')];

    if (!cards.length || !cardTrack || !logoTrack || !cardScroller || !logoScroller) {
        return;
    }

    let index = 0;
    let dragTarget = null;
    let dragOffset = 0;
    let dragged = false;
    const lastDelta = new WeakMap();

    const count = cards.length;

    const wrap = (value) => (value + count) % count;

    const signed = (from, to) => {
        let delta = to - from;

        if (delta > count / 2) {
            delta -= count;
        }

        if (delta < -count / 2) {
            delta += count;
        }

        return delta;
    };

    const write = (el, prop, value) => {
        if (el.style[prop] !== value) {
            el.style[prop] = value;
        }
    };

    const park = (el, delta) => {
        const previous = lastDelta.get(el);
        const wraps = previous !== undefined && Math.abs(delta - previous) > 1;

        lastDelta.set(el, delta);
        write(el, 'visibility', Math.abs(delta) >= count / 2 ? 'hidden' : '');

        if (!wraps) {
            return;
        }

        el.classList.add('is-instant');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                el.classList.remove('is-instant');
            });
        });
    };

    const place = () => {
        const wide = window.matchMedia('(min-width: 1024px)').matches;
        const activeWidth = cardScroller.clientWidth * (wide ? 0.7 : 0.86);
        const cardStep = (activeWidth * (1 + SIDE_CARD_SCALE)) / 2 + 32;
        const cardShift = dragTarget === 'cards' ? dragOffset : 0;

        cards.forEach((card, cardIndex) => {
            card.style.left = '0px';
            card.style.width = `${activeWidth}px`;
            card.style.transformOrigin = 'top left';
            card.classList.toggle('is-active', cardIndex === index);
        });

        const trackHeight = cards[index].offsetHeight;
        cardTrack.style.height = `${trackHeight}px`;

        cards.forEach((card, cardIndex) => {
            const active = cardIndex === index;
            const heightCap = (trackHeight * 0.82) / Math.max(card.offsetHeight, 1);
            const scale = active ? 1 : Math.min(SIDE_CARD_SCALE, heightCap);
            const visualWidth = activeWidth * scale;
            const delta = signed(index, cardIndex);
            const left = (cardScroller.clientWidth - visualWidth) / 2 + delta * cardStep + cardShift;
            const top = Math.max(0, (trackHeight - card.offsetHeight * scale) / 2);

            park(card, delta);
            write(card, 'zIndex', String(20 - Math.abs(delta)));
            write(card, 'top', `${top}px`);
            write(card, 'transform', `translateX(${left}px) scale(${scale})`);
        });

        const logoShift = dragTarget === 'logos' ? dragOffset : 0;
        const logoScale = (logo) => (logo.classList.contains('is-active') ? ACTIVE_LOGO_SCALE : IDLE_LOGO_SCALE);

        logos.forEach((logo, logoIndex) => {
            logo.style.left = '0px';
            logo.style.transformOrigin = 'top left';
            logo.classList.toggle('is-active', logoIndex === index);
        });

        const activeLogo = logos[index];
        const widestLogo = Math.max(...logos.map((logo) => logo.offsetWidth));
        const logoStep = Math.max(activeLogo.offsetWidth * ACTIVE_LOGO_SCALE, widestLogo * IDLE_LOGO_SCALE) + 80;

        logos.forEach((logo, logoIndex) => {
            const scale = logoScale(logo);
            const delta = signed(index, logoIndex);
            const left = (logoScroller.clientWidth - logo.offsetWidth * scale) / 2 + delta * logoStep + logoShift;
            const top = (logoTrack.clientHeight - logo.offsetHeight * scale) / 2;

            park(logo, delta);
            write(logo, 'zIndex', String(20 - Math.abs(delta)));
            write(logo, 'top', `${top}px`);
            write(logo, 'transform', `translateX(${left}px) scale(${scale})`);
        });

        dots.forEach((dot, dotIndex) => {
            const active = dotIndex === index;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-current', active ? 'true' : 'false');
        });

        if (counter) {
            const total = String(count).padStart(2, '0');
            const current = String(index + 1).padStart(2, '0');
            counter.textContent = `${current} / ${total}`;
        }
    };

    const go = (next) => {
        index = wrap(next);
        dragTarget = null;
        dragOffset = 0;
        place();
    };

    showByName = (name) => {
        const wanted = String(name).trim().toLowerCase();
        const target = cards.findIndex((card) => card.getAttribute('aria-label').trim().toLowerCase() === wanted);

        if (target < 0) {
            return false;
        }

        go(target);

        return true;
    };

    const bindDrag = (scroller, target) => {
        let startX = 0;
        let startY = 0;
        let pointerId = null;
        let suppressClick = false;

        const releaseClick = () => {
            window.setTimeout(() => {
                dragged = false;
                suppressClick = false;
            }, 350);
        };

        scroller.addEventListener('pointerdown', (event) => {
            if (event.button !== 0 || event.target.closest('[data-story-toggle]')) {
                return;
            }

            pointerId = event.pointerId;
            startX = event.clientX;
            startY = event.clientY;
            dragged = false;
            dragOffset = 0;
        });

        scroller.addEventListener('pointermove', (event) => {
            if (pointerId !== event.pointerId) {
                return;
            }

            const deltaX = event.clientX - startX;
            const deltaY = event.clientY - startY;

            if (!dragged) {
                const vertical = Math.abs(deltaY) > DRAG_THRESHOLD && Math.abs(deltaY) >= Math.abs(deltaX);

                if (vertical) {
                    pointerId = null;
                    dragTarget = null;
                    dragOffset = 0;
                    suppressClick = true;
                    scroller.classList.remove('is-dragging');
                    releaseClick();

                    return;
                }

                if (Math.abs(deltaX) <= DRAG_THRESHOLD) {
                    return;
                }

                dragged = true;
                dragTarget = target;
                scroller.classList.add('is-dragging');

                try {
                    scroller.setPointerCapture(event.pointerId);
                } catch {
                    // Pointer capture is only available for a real pointer.
                }
            }

            dragOffset = deltaX;
            place();
        });

        const finish = (event) => {
            if (pointerId !== event.pointerId) {
                return;
            }

            const deltaX = event.clientX - startX;
            const horizontal = dragged && event.type !== 'pointercancel';

            pointerId = null;
            scroller.classList.remove('is-dragging');

            if (horizontal && Math.abs(deltaX) >= SNAP_THRESHOLD) {
                go(index + (deltaX < 0 ? 1 : -1));
                suppressClick = true;
                releaseClick();

                return;
            }

            dragTarget = null;
            dragOffset = 0;
            place();

            if (dragged || event.type === 'pointercancel') {
                suppressClick = true;
                releaseClick();
            }
        };

        scroller.addEventListener('pointerup', finish);
        scroller.addEventListener('pointercancel', finish);
        scroller.addEventListener('click', (event) => {
            if (!suppressClick && !dragged) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
        }, true);
    };

    bindDrag(cardScroller, 'cards');
    bindDrag(logoScroller, 'logos');

    root.querySelector('[data-prev]')?.addEventListener('click', () => go(index - 1));
    root.querySelector('[data-next]')?.addEventListener('click', () => go(index + 1));

    dots.forEach((dot) => {
        dot.addEventListener('click', () => go(Number(dot.dataset.dot)));
    });

    logos.forEach((logo, logoIndex) => {
        logo.addEventListener('click', (event) => {
            if (dragged || logoIndex !== index || logo.getAttribute('href') === '#') {
                event.preventDefault();
            }

            if (!dragged && logoIndex !== index) {
                go(logoIndex);
            }
        });
    });

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let storyFrame = 0;

    const followStory = (card, open) => {
        cancelAnimationFrame(storyFrame);

        if (reducedMotion) {
            place();

            return;
        }

        const started = performance.now();
        const step = (now) => {
            if (cards[index] === card) {
                const next = card.offsetHeight;
                const current = cardTrack.getBoundingClientRect().height;

                if ((open && next >= current - 1) || (!open && next <= current + 1)) {
                    cardTrack.style.height = `${next}px`;
                }
            }

            if (now - started < STORY_MS) {
                storyFrame = requestAnimationFrame(step);
            } else {
                place();
            }
        };

        storyFrame = requestAnimationFrame(step);
    };

    root.querySelectorAll('[data-story-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const story = button.closest('[data-story]');
            const panel = story?.querySelector('.stories__story-panel');
            const card = button.closest('[data-card]');
            const icon = button.querySelector('[data-story-icon]');

            if (!panel || !card) {
                return;
            }

            const open = button.getAttribute('aria-expanded') !== 'true';
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            story.classList.toggle('is-open', open);
            panel.setAttribute('aria-hidden', open ? 'false' : 'true');

            if (icon) {
                icon.textContent = open ? '−' : '+';
            }

            followStory(card, open);
        });
    });

    place();
    window.addEventListener('resize', place);

    if (typeof ResizeObserver !== 'undefined') {
        let frame = 0;
        const observer = new ResizeObserver(() => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(place);
        });
        observer.observe(cardScroller);
        observer.observe(logoScroller);
    }
}
