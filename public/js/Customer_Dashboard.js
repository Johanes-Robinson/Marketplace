document.addEventListener('DOMContentLoaded', () => {
    const notifButton = document.getElementById('notif-btn');
    const notifDropdown = document.getElementById('notif-dropdown');
    const notifContainer = document.getElementById('notif-container');
    const searchContainer = document.getElementById('search-container');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    if (notifButton && notifDropdown && notifContainer) {
        notifButton.addEventListener('click', () => {
            notifDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (event) => {
            if (!notifContainer.contains(event.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    if (searchInput && searchResults) {
        let searchTimer;

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const query = searchInput.value.trim();

            if (query.length < 2) {
                searchResults.classList.add('hidden');
                searchResults.innerHTML = '';
                return;
            }

            searchTimer = setTimeout(async () => {
                const response = await fetch(`/customer/search-suggestions?q=${encodeURIComponent(query)}`, {
                    headers: { Accept: 'application/json' },
                });
                const suggestions = await response.json();

                searchResults.innerHTML = suggestions.length
                    ? suggestions.map((item) => `
                        <a href="/customer/products/${item.ProductID}" class="block px-4 py-3 hover:bg-gray-50">
                            <span class="block text-gray-800">${item.Productname}</span>
                            <span class="text-[10px] text-gray-400 uppercase">${item.ProductCategory || 'Produk'}</span>
                        </a>
                    `).join('')
                    : '<div class="px-4 py-3 text-gray-400">Produk tidak ditemukan</div>';

                searchResults.classList.remove('hidden');
            }, 200);
        });

        document.addEventListener('click', (event) => {
            if (!searchContainer?.contains(event.target)) {
                searchResults.classList.add('hidden');
            }
        });
    }
});
