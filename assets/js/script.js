const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');
const searchButton = document.querySelector('.search-toggle');
const searchPanel = document.querySelector('.header-search');
const searchInput = document.querySelector('#headerSearchInput');
const drawerOverlay = document.querySelector('#drawerOverlay');
const drawerClose = document.querySelector('.drawer-close');
const categoryToggle = document.querySelector('.drawer-category-toggle');
const categorySubmenu = document.querySelector('#categorySubmenu');
const categoryBack = document.querySelector('.drawer-subpanel-back');

const closeCategories = () => {
    if (!mainNav || !categoryToggle || !categorySubmenu) return;
    mainNav.classList.remove('has-submenu');
    categoryToggle.setAttribute('aria-expanded', 'false');
    categorySubmenu.hidden = true;
};

const closeMenu = () => {
    if (!menuButton || !mainNav) return;
    mainNav.classList.remove('is-open');
    closeCategories();
    mainNav.setAttribute('aria-hidden', 'true');
    mainNav.setAttribute('inert', '');
    if (drawerOverlay) drawerOverlay.hidden = true;
    document.body.classList.remove('drawer-open');
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Buka menu');
};

const closeSearch = () => {
    if (!searchButton || !searchPanel) return;
    searchPanel.hidden = true;
    searchButton.setAttribute('aria-expanded', 'false');
    searchButton.setAttribute('aria-label', 'Buka pencarian');
};

if (menuButton && mainNav) {
    menuButton.addEventListener('click', () => {
        const isOpen = mainNav.classList.toggle('is-open');
        mainNav.setAttribute('aria-hidden', String(!isOpen));
        if (isOpen) mainNav.removeAttribute('inert');
        else mainNav.setAttribute('inert', '');
        if (drawerOverlay) drawerOverlay.hidden = !isOpen;
        document.body.classList.toggle('drawer-open', isOpen);
        menuButton.setAttribute('aria-expanded', String(isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
        if (isOpen) closeSearch();
    });

    mainNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });
}

if (drawerClose) drawerClose.addEventListener('click', closeMenu);
if (drawerOverlay) drawerOverlay.addEventListener('click', closeMenu);
if (categoryToggle && categorySubmenu) {
    categoryToggle.addEventListener('click', () => {
        const isExpanded = categoryToggle.getAttribute('aria-expanded') === 'true';
        categoryToggle.setAttribute('aria-expanded', String(!isExpanded));
        categorySubmenu.hidden = isExpanded;
        mainNav.classList.toggle('has-submenu', !isExpanded);
    });
}
if (categoryBack) categoryBack.addEventListener('click', closeCategories);

if (searchButton && searchPanel) {
    searchButton.addEventListener('click', () => {
        const isOpen = searchPanel.hidden;
        closeMenu();
        searchPanel.hidden = !isOpen;
        searchButton.setAttribute('aria-expanded', String(isOpen));
        searchButton.setAttribute('aria-label', isOpen ? 'Tutup pencarian' : 'Buka pencarian');
        if (isOpen && searchInput) searchInput.focus();
    });
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeMenu();
        closeSearch();
    }
});
