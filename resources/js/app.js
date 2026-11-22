document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-gallery-swatch], [data-gallery-image]');
    if (trigger instanceof HTMLElement) {
        const frame = document.querySelector('[data-gallery-frame]');
        if (frame instanceof HTMLElement) {
            if (trigger.dataset.galleryImage) {
                frame.setAttribute('src', trigger.dataset.galleryImage);
            } else {
                frame.style.backgroundColor = trigger.dataset.gallerySwatch ?? '#e7e5e4';
            }
        }
    }
});

const panelForTrigger = (button) => {
    const id = button.getAttribute('aria-controls');
    return id ? document.getElementById(id) : null;
};

const closeDropdowns = (exceptPanel = null) => {
    document.querySelectorAll('[data-nav-dropdown-trigger]').forEach((button) => {
        const panel = panelForTrigger(button);
        if (panel === exceptPanel) {
            return;
        }
        button.setAttribute('aria-expanded', 'false');
        if (panel instanceof HTMLElement) {
            panel.hidden = true;
        }
    });
};

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-nav-dropdown-trigger]');

    if (trigger instanceof HTMLElement) {
        const panel = panelForTrigger(trigger);
        const willOpen = trigger.getAttribute('aria-expanded') !== 'true';
        closeDropdowns(willOpen && panel instanceof HTMLElement ? panel : null);
        trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (panel instanceof HTMLElement) {
            panel.hidden = ! willOpen;
        }
        return;
    }

    if (! event.target.closest('[data-nav-dropdown-panel]')) {
        closeDropdowns();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeDropdowns();
    }
});

const activateMegaTab = (tab) => {
    if (! (tab instanceof HTMLElement)) {
        return;
    }
    const menu = tab.closest('[data-mega-menu]');
    if (! (menu instanceof HTMLElement)) {
        return;
    }
    const targetId = tab.dataset.megaTarget;
    menu.querySelectorAll('[data-mega-tab]').forEach((item) => {
        item.setAttribute('aria-selected', item === tab ? 'true' : 'false');
    });
    menu.querySelectorAll('[data-mega-panel]').forEach((panel) => {
        panel.hidden = panel.id !== targetId;
    });
};

document.addEventListener('pointerover', (event) => {
    const tab = event.target.closest('[data-mega-tab]');
    if (tab instanceof HTMLElement) {
        activateMegaTab(tab);
    }
});

document.addEventListener('focusin', (event) => {
    const tab = event.target.closest('[data-mega-tab]');
    if (tab instanceof HTMLElement) {
        activateMegaTab(tab);
    }
});
