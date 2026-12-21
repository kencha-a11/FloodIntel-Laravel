document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('fi-menu-toggle');
    const sidebar = document.getElementById('fi-sidebar');

    if (!toggle || !sidebar) return;

    toggle.addEventListener('click', function () {
        const isOpen = sidebar.classList.toggle('fi-sidebar-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
        if (
            window.innerWidth <= 900 &&
            sidebar.classList.contains('fi-sidebar-open') &&
            !sidebar.contains(event.target) &&
            !toggle.contains(event.target)
        ) {
            sidebar.classList.remove('fi-sidebar-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
});
