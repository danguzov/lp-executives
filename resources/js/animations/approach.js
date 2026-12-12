export function initApproach(root) {
    const cards = [...root.querySelectorAll('[data-approach-card]')];

    if (!cards.length || window.matchMedia('(hover: hover)').matches) {
        return;
    }

    cards.forEach((card) => {
        card.addEventListener('click', () => {
            const open = card.classList.contains('is-active');

            cards.forEach((item) => item.classList.remove('is-active'));

            if (!open) {
                card.classList.add('is-active');
            }
        });
    });
}
