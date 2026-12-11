export function initMenu(header) {
    const toggle = header.querySelector('[data-menu-toggle]');

    if (!toggle) {
        return;
    }

    const setOpen = (open) => {
        header.classList.toggle('active', open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    toggle.addEventListener('click', () => {
        setOpen(!header.classList.contains('active'));
    });

    header.querySelectorAll('a[href*="#"]').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
}
