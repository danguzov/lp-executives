export function initTurnstile() {
    const slot = document.querySelector('[data-turnstile-sitekey]');

    if (!slot) {
        return;
    }

    const script = document.createElement('script');
    script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    script.async = true;
    script.onload = () => {
        window.turnstile?.render(slot, {
            sitekey: slot.dataset.turnstileSitekey,
        });
    };
    document.head.appendChild(script);
}
