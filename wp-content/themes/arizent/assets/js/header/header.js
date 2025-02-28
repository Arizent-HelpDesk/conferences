document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-nav-wrapper');

    // Mobile Menu Toggle
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('show');
        });

        // Click outside to close menu
        document.addEventListener('click', function (event) {
            if (!mobileMenu.contains(event.target) && !menuToggle.contains(event.target)) {
                mobileMenu.classList.remove('show');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const primaryItems = document.querySelectorAll('.primary-menu .menu-item');

    primaryItems.forEach(item => {
        item.addEventListener('click', (e) => {
            const secondaryMenu = document.querySelector('.secondary-nav');
            if (secondaryMenu) {
                secondaryMenu.style.display = 'flex';
                secondaryMenu.classList.add('visible');
            }
        });
    });
});
