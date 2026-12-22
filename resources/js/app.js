const navigationToggle = document.querySelector('[data-navigation-toggle]');
const primaryNavigation = document.getElementById('primary-navigation');

if (navigationToggle && primaryNavigation) {
    const openIcon = navigationToggle.querySelector('[data-menu-icon-open]');
    const closeIcon = navigationToggle.querySelector('[data-menu-icon-close]');

    const setNavigationOpen = (isOpen) => {
        primaryNavigation.classList.toggle('hidden', !isOpen);
        navigationToggle.setAttribute('aria-expanded', String(isOpen));
        navigationToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        openIcon?.classList.toggle('hidden', isOpen);
        closeIcon?.classList.toggle('hidden', !isOpen);
    };

    navigationToggle.addEventListener('click', () => {
        const isOpen = navigationToggle.getAttribute('aria-expanded') === 'true';
        setNavigationOpen(!isOpen);
    });

    primaryNavigation.addEventListener('click', (event) => {
        if (event.target instanceof Element && event.target.closest('a')) {
            setNavigationOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigationToggle.getAttribute('aria-expanded') === 'true') {
            setNavigationOpen(false);
            navigationToggle.focus();
        }
    });
}
