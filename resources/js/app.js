import './bootstrap';
import { initializeWhatsAppLinks } from './whatsapp';

document.addEventListener('DOMContentLoaded', () => {
    initializeWhatsAppLinks();

    const menuButton = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuButton && mobileMenu) {
        menuButton.addEventListener('click', () => {
            const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isExpanded));
            mobileMenu.classList.toggle('hidden', isExpanded);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    }

    document.querySelectorAll('[data-showcase]').forEach((showcase) => {
        const cards = Array.from(showcase.querySelectorAll('[data-showcase-card]'));
        const filters = Array.from(showcase.querySelectorAll('[data-filter-value]'));
        const search = showcase.querySelector('[data-content-search]');
        const emptyState = showcase.querySelector('[data-empty-state]');
        let selectedCategory = 'all';

        const applyFilters = () => {
            const query = search?.value.trim().toLocaleLowerCase('id') ?? '';

            let visibleCards = 0;
            cards.forEach((card) => {
                const categoryMatches = selectedCategory === 'all' || card.dataset.category === selectedCategory;
                const textMatches = !query || card.textContent.toLocaleLowerCase('id').includes(query);
                const isVisible = categoryMatches && textMatches;
                card.classList.toggle('is-filtered-out', !isVisible);
                visibleCards += Number(isVisible);
            });
            emptyState?.classList.toggle('hidden', visibleCards > 0);
        };

        filters.forEach((filter) => {
            filter.addEventListener('click', () => {
                selectedCategory = filter.dataset.filterValue;
                filters.forEach((button) => {
                    const isActive = button === filter;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));
                });
                applyFilters();
            });
        });

        search?.addEventListener('input', applyFilters);
    });
});
