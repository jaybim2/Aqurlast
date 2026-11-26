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

    const fadeTargets = document.querySelectorAll('[data-scroll-fade]');
    if (fadeTargets.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('scroll-fade-pending');
                        entry.target.classList.add('scroll-fade-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1 }
        );

        fadeTargets.forEach((el) => {
            el.classList.add('scroll-fade-pending');
            observer.observe(el);
        });
    }
});
