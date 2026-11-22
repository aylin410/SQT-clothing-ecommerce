document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-gallery-swatch]');
    if (trigger instanceof HTMLElement) {
        const frame = document.querySelector('[data-gallery-frame]');
        if (frame instanceof HTMLElement) {
            frame.style.backgroundColor = trigger.dataset.gallerySwatch ?? '#e7e5e4';
        }
    }
});

const closeDropdowns = (except = null) => {
    document.querySelectorAll('[data-nav-dropdown]').forEach((root) => {
        if (root === except) {
            return;
        }
        const button = root.querySelector('[data-nav-dropdown-trigger]');
        const panel = root.querySelector('[data-nav-dropdown-panel]');
        if (button instanceof HTMLElement) {
            button.setAttribute('aria-expanded', 'false');
        }
        if (panel instanceof HTMLElement) {
            panel.hidden = true;
        }
    });
};

document.addEventListener('click', (event) => {
    const root = event.target.closest('[data-nav-dropdown]');
    const trigger = event.target.closest('[data-nav-dropdown-trigger]');

    if (trigger instanceof HTMLElement && root instanceof HTMLElement) {
        const panel = root.querySelector('[data-nav-dropdown-panel]');
        const willOpen = trigger.getAttribute('aria-expanded') !== 'true';
        closeDropdowns(willOpen ? root : null);
        trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (panel instanceof HTMLElement) {
            panel.hidden = ! willOpen;
        }
        return;
    }

    if (! root) {
        closeDropdowns();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeDropdowns();
    }
});
