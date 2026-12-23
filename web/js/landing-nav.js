(() => {
    'use strict';

    const toggle = document.querySelector('.nav-toggle');
    const drawer = document.getElementById('site-nav');
    if (!toggle || !drawer) {
        return;
    }

    const desktopMq = window.matchMedia('(min-width: 1025px)');
    const openLabel = 'Открыть меню';
    const closeLabel = 'Закрыть меню';

    const isOpen = () => document.body.classList.contains('nav-open');

    const setOpen = (open, restoreFocus) => {
        document.body.classList.toggle('nav-open', open);
        drawer.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? closeLabel : openLabel);
        if (open) {
            const firstLink = drawer.querySelector('a');
            if (firstLink) {
                firstLink.focus();
            }
            return;
        }
        if (restoreFocus !== false) {
            toggle.focus();
        }
    };

    const close = (restoreFocus) => {
        if (isOpen()) {
            setOpen(false, restoreFocus);
        }
    };

    toggle.addEventListener('click', () => {
        setOpen(!isOpen(), true);
    });

    drawer.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }
        if (target.closest('[data-nav-close]') || target.closest('a')) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
        }
    });

    const onViewportChange = () => {
        if (desktopMq.matches) {
            close(false);
        }
    };

    if (typeof desktopMq.addEventListener === 'function') {
        desktopMq.addEventListener('change', onViewportChange);
    } else {
        desktopMq.addListener(onViewportChange);
    }
})();
