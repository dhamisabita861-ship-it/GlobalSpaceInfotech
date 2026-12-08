import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    // Sticky navbar shadow on scroll
    const nav = document.querySelector('.site-nav');
    const onScroll = () => {
        if (!nav) return;
        nav.classList.toggle('scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Auto dismiss flash alerts
    document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
        window.setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        }, 5000);
    });

    // Portfolio category filter
    const filterButtons = document.querySelectorAll('[data-filter]');
    const filterItems = document.querySelectorAll('[data-category-item]');
    if (filterButtons.length && filterItems.length) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const filter = button.dataset.filter;
                filterButtons.forEach((b) => b.classList.remove('active', 'btn-primary'));
                filterButtons.forEach((b) => b.classList.add('btn-outline-primary'));
                button.classList.remove('btn-outline-primary');
                button.classList.add('active', 'btn-primary');

                filterItems.forEach((item) => {
                    const match = filter === 'all' || item.dataset.categoryItem === filter;
                    item.classList.toggle('d-none', !match);
                });
            });
        });
    }

    // Admin sidebar toggle
    const sidebar = document.querySelector('.admin-sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            sidebar?.classList.toggle('open');
            backdrop?.classList.toggle('show');
        });
    });
    backdrop?.addEventListener('click', () => {
        sidebar?.classList.remove('open');
        backdrop.classList.remove('show');
    });

    // Live image preview for upload inputs
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(input.dataset.imageInput);
            if (!preview || !input.files?.[0]) return;
            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('d-none');
        });
    });

    // Auto slug suggestion
    const slugTarget = document.querySelector('[data-slug-target]');
    const slugSource = document.querySelector('[data-slug-source]');
    if (slugTarget && slugSource) {
        slugSource.addEventListener('blur', () => {
            if (slugTarget.value.trim() !== '') return;
            slugTarget.value = slugSource.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });
    }
});
