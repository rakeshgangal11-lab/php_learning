(() => {
    const searchInput = document.getElementById('moduleSearch');
    const cards = Array.from(document.querySelectorAll('.module-card'));
    const noResults = document.getElementById('noResults');

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase();
            let visibleCount = 0;
            cards.forEach(card => {
                const matches = card.dataset.search.includes(query);
                card.hidden = !matches;
                if (matches) visibleCount++;
            });
            if (noResults) noResults.hidden = visibleCount !== 0;
        });

        document.addEventListener('keydown', event => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                searchInput.focus();
            }
        });
    }

    const menuButton = document.getElementById('mobileMenuButton');
    const mobileNav = document.getElementById('mobileNav');
    if (menuButton && mobileNav) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            mobileNav.classList.toggle('open', !isOpen);
        });
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                menuButton.setAttribute('aria-expanded', 'false');
                mobileNav.classList.remove('open');
            });
        });
    }
})();
