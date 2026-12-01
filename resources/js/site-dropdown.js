const desktopHover = window.matchMedia('(min-width: 64rem) and (hover: hover)');

for (const menu of document.querySelectorAll('[data-site-dropdown]')) {
    const button = menu.querySelector('[data-site-dropdown-toggle]');
    const panel = menu.querySelector('[data-site-dropdown-panel]');

    function setOpen(open) {
        panel.hidden = !open;
        button.setAttribute('aria-expanded', String(open));
    }

    button.addEventListener('click', () => setOpen(panel.hidden));
    if (!menu.hasAttribute('data-click-only')) {
        menu.addEventListener('pointerenter', (event) => {
            if (desktopHover.matches && event.pointerType === 'mouse') setOpen(true);
        });
        menu.addEventListener('pointerleave', (event) => {
            if (desktopHover.matches && event.pointerType === 'mouse' && !panel.contains(document.activeElement)) {
                setOpen(false);
            }
        });
    }
    menu.addEventListener('focusout', (event) => {
        if (!menu.contains(event.relatedTarget)) setOpen(false);
    });
    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            button.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target)) setOpen(false);
    });
}
