export function initFitText() {
    const nodes = [...document.querySelectorAll('.fit-to-width')];
    const fittedWidth = new WeakMap();

    if (!nodes.length) {
        return;
    }

    const fit = (el) => {
        const parent = el.parentElement;

        if (!parent) {
            return;
        }

        const max = Number(el.dataset.fitMax) || 512;
        const min = 16;
        const available = parent.clientWidth;

        if (!available) {
            return;
        }

        el.style.display = 'inline-block';
        el.style.whiteSpace = 'nowrap';

        const measure = () => {
            el.style.width = 'max-content';
            const width = el.getBoundingClientRect().width;
            el.style.width = '';

            return width;
        };

        const current = parseFloat(el.style.fontSize);

        if (fittedWidth.get(el) === available && current) {
            const textWidth = measure();
            const fits = textWidth <= available + 1;
            const atCap = current >= max - 0.5;

            if (fits && (atCap || textWidth >= available - 1)) {
                return;
            }
        }

        el.style.fontSize = `${max}px`;

        const width = measure();

        if (!width) {
            return;
        }

        const size = Math.max(min, Math.min(max, (available / width) * max));
        el.style.fontSize = `${size}px`;
        fittedWidth.set(el, available);
    };

    const fitAll = () => nodes.forEach(fit);

    fitAll();
    document.fonts?.ready.then(fitAll);

    if (typeof ResizeObserver === 'undefined') {
        window.addEventListener('resize', fitAll);
        return;
    }

    const observer = new ResizeObserver(fitAll);
    nodes.forEach((el) => observer.observe(el.parentElement));
}
