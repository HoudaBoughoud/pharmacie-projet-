// Navigation et confirmations de l’application.
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const nav = sidebar?.querySelector('.sidebar-nav');
    if (nav) {
        nav.id = 'navigation-pharmacie';
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'menu-toggle';
        toggle.textContent = 'Menu';
        toggle.setAttribute('aria-controls', nav.id);
        toggle.setAttribute('aria-expanded', 'false');
        nav.before(toggle);
        const mobile = window.matchMedia('(max-width: 768px)');
        const updateMenu = () => {
            toggle.hidden = !mobile.matches;
            const open = toggle.getAttribute('aria-expanded') === 'true';
            nav.style.display = mobile.matches && !open ? 'none' : '';
        };
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') !== 'true';
            toggle.setAttribute('aria-expanded', String(open));
            toggle.textContent = open ? 'Fermer le menu' : 'Menu';
            updateMenu();
        });
        mobile.addEventListener('change', updateMenu);
        updateMenu();
        nav.querySelectorAll('a').forEach((link) => {
            if (link.pathname === window.location.pathname) {
                link.setAttribute('aria-current', 'page');
                link.style.backgroundColor = '#176b87';
            }
        });
    }
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
});
