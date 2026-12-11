export function initBlog(root) {
    const input = root.querySelector('[data-blog-search]');
    const cards = [...root.querySelectorAll('[data-blog-card]')];
    const empty = root.querySelector('[data-blog-empty]');
    const links = [...root.querySelectorAll('[data-blog-category]')];
    let category = '';

    const apply = () => {
        const query = (input?.value || '').trim().toLowerCase();
        let shown = 0;

        cards.forEach((card) => {
            const categories = (card.dataset.category || '').split(',');
            const title = (card.dataset.title || '').toLowerCase();
            const matchesCategory = category === '' || categories.includes(category);
            const matchesQuery = query === '' || title.includes(query);
            const visible = matchesCategory && matchesQuery;

            card.hidden = !visible;

            if (visible) {
                shown += 1;
            }
        });

        if (empty) {
            empty.hidden = shown !== 0;
        }
    };

    links.forEach((link) => {
        link.addEventListener('click', () => {
            if (link.classList.contains('is-active')) {
                return;
            }

            links.forEach((item) => item.classList.remove('is-active'));
            link.classList.add('is-active');
            category = link.dataset.blogCategory || '';
            apply();
        });
    });

    input?.addEventListener('input', () => {
        if (input.value === '') {
            apply();
        }
    });

    root.querySelector('[data-blog-search-form]')?.addEventListener('submit', (event) => {
        event.preventDefault();
        apply();
    });
}

export function initPost(root) {
    root.querySelectorAll('[data-copy-link]').forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                button.classList.add('is-copied');
            } catch {
                button.classList.remove('is-copied');
            }
        });
    });

    const links = [...root.querySelectorAll('.post-toc a')];
    const headings = [...root.querySelectorAll('.post-body h2')];

    if (!links.length || !headings.length) {
        return;
    }

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const setActive = (index) => {
        links.forEach((link) => link.classList.remove('is-active'));

        if (links[index]) {
            links[index].classList.add('is-active');
        }
    };

    const findActive = () => {
        for (let index = headings.length - 1; index >= 0; index -= 1) {
            if (headings[index].getBoundingClientRect().top <= 120) {
                setActive(index);
                return;
            }
        }
    };

    links.forEach((link, index) => {
        link.addEventListener('click', (event) => {
            const heading = headings[index];

            if (!heading) {
                return;
            }

            event.preventDefault();
            heading.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
            setActive(index);
        });
    });

    window.addEventListener('scroll', () => {
        requestAnimationFrame(findActive);
    }, { passive: true });

    findActive();
}
