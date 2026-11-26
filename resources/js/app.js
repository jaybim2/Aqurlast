document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
        const targetId = button.getAttribute('data-menu-toggle');
        const menu = targetId ? document.getElementById(targetId) : null;

        if (!menu) {
            return;
        }

        button.addEventListener('click', () => {
            const isHidden = menu.classList.toggle('hidden');
            button.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    });
});
