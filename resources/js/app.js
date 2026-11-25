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
        document.querySelectorAll('details:has([data-mobile-nav])').forEach((details) => {
            details.removeAttribute('open');
        });
    }
});

document.addEventListener('click', (event) => {
    const nav = event.target.closest('[data-mobile-nav]');
    if (! (nav instanceof HTMLElement)) {
        return;
    }

    event.stopPropagation();

    const open = event.target.closest('[data-mobile-panel-open]');
    const back = event.target.closest('[data-mobile-panel-back]');

    if (open instanceof HTMLElement) {
        event.preventDefault();
        const target = open.dataset.mobilePanelOpen;
        nav.querySelectorAll('[data-mobile-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.mobilePanel !== target;
        });
        return;
    }

    if (back instanceof HTMLElement) {
        event.preventDefault();
        const target = back.dataset.mobilePanelBack;
        nav.querySelectorAll('[data-mobile-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.mobilePanel !== target;
        });
    }
});

document.querySelectorAll('details:has([data-mobile-nav])').forEach((details) => {
    details.addEventListener('toggle', () => {
        if (details.open) {
            return;
        }
        const nav = details.querySelector('[data-mobile-nav]');
        nav?.querySelectorAll('[data-mobile-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.mobilePanel !== 'root';
        });
    });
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
