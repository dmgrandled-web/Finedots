document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('header');
    const navbar = document.getElementById('navbar');
    const mobileButton = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');

    if (header && navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('pt-2');
                header.classList.remove('pt-4');
                navbar.classList.add('py-2', 'bg-white/95');
                navbar.classList.remove('py-3', 'bg-white/85');
            } else {
                header.classList.add('pt-4');
                header.classList.remove('pt-2');
                navbar.classList.add('py-3', 'bg-white/85');
                navbar.classList.remove('py-2', 'bg-white/95');
            }
        });
    }

    if (!mobileButton || !mobileMenu || !menuIcon) {
        return;
    }

    let isMenuOpen = false;
    const toggleMenu = () => {
        isMenuOpen = !isMenuOpen;
        if (isMenuOpen) {
            mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
            menuIcon.classList.replace('ph-list', 'ph-x');
            document.body.style.overflow = 'hidden';
        } else {
            mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            menuIcon.classList.replace('ph-x', 'ph-list');
            document.body.style.overflow = 'auto';
        }
    };

    mobileButton.addEventListener('click', toggleMenu);
    document.querySelectorAll('.mobile-link').forEach((link) => {
        link.addEventListener('click', toggleMenu);
    });

    window.toggleMobileAccordion = (menuId, button) => {
        const menu = document.getElementById(menuId);
        const icon = button.querySelector('i');
        if (!menu || !icon) {
            return;
        }

        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
            icon.classList.add('rotate-180');
        } else {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
            icon.classList.remove('rotate-180');
        }
    };
});
