document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryMenu = document.querySelector('.primary-menu');

    if (menuToggle && primaryMenu) {
        menuToggle.addEventListener('click', function () {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            primaryMenu.classList.toggle('show');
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
