document.addEventListener('DOMContentLoaded', () => {
    
    // State Management
    const state = { search: '',
        category: '',
        min_price: min_price,
        max_price: max_price,
        sort: 'newest',
        page: 1
    };

    const slider = document.getElementById('priceSlider');
    const priceLabel = document.getElementById('priceLabel');
    const searchInput = document.getElementById('searchInput');
    const categoryInput = document.getElementById('categoryInput');
    const sortInput = document.getElementById('sortInput');
    const resetBtn = document.getElementById('resetBtn');
    const productGrid = document.getElementById('productGrid');
    const paginationContainer = document.getElementById('pagination');
    const resultsCount = document.getElementById('resultsCount');

    // Initialize noUiSlider
    noUiSlider.create(slider, {
        start: [min_price, max_price],
        connect: true,
        range: {
            'min': min_price,
            'max': max_price
        },
        step: 1,
        tooltips: false
    });

    // Fetch Data Function to load the data
    async function fetchData() {
        // Building Query String
        const params = new URLSearchParams({
            search: state.search,
            category: state.category,
            min_price: state.min_price,
            max_price: state.max_price,
            sort: state.sort,
            page: state.page
        });

        // UI Loading
        productGrid.style.opacity = '0.5';

        try {
            const response = await fetch(`api.php?${params.toString()}`);
            
            if (!response.ok) throw new Error('Network response was not ok');
            
            const result = await response.json();
            
            if (result.success) {
                renderProducts(result.data.items);
                renderPagination(result.data);
                resultsCount.innerHTML = `Found <strong>${result.data.total}</strong> products`;
                
                // Update Browser URL without reload on reset filter click
                window.history.replaceState({}, '', `?${params.toString()}`);
            } else {
                console.error(result.error);
            }
        } catch (error) {
            console.error('Error fetching data:', error);
            productGrid.innerHTML = '<div class="empty-state">Error loading products. Check console.</div>';
        } finally {
            productGrid.style.opacity = '1';
        }
    }

    // Render Products
    function renderProducts(items) {
        if (!items || items.length === 0) {
            productGrid.innerHTML = '<div class="empty-state">No products found matching criteria.</div>';
            return;
        }

        productGrid.innerHTML = items.map(item => {
            const hasDiscount = parseFloat(item.discount_percent) > 0;
            const finalPrice = item.price * (1 - (item.discount_percent / 100));
            const isStock = item.stock_qty > 0;

            return `
                <div class="card ${!isStock ? 'no-stock' : ''}">
                    <div class="card-img">
                        ${hasDiscount ? `<span class="badge">-${item.discount_percent}%</span>` : ''}
                        <img src="${item.image_url}" loading="lazy" alt="${item.name}" onerror="this.src='https://via.placeholder.com/300?text=No+Image'">
                    </div>
                    <div class="card-body">
                        <small class="category">${item.category_name}</small>
                        <h3>${item.name}</h3>
                        <div class="prices">
                            ${hasDiscount 
                                ? `<span class="old-price">$${parseFloat(item.price).toFixed(2)}</span>
                                   <span class="new-price">$${finalPrice.toFixed(2)}</span>`
                                : `<span class="new-price">$${parseFloat(item.price).toFixed(2)}</span>`
                            }
                        </div>
                        <div class="stock ${isStock ? 'green' : 'red'}">
                            ${isStock ? 'In Stock' : 'Out of Stock'}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Render Pagination
    function renderPagination(data) {
        const { page, pages } = data;
        paginationContainer.innerHTML = '';

        if (pages <= 1) return;

        let html = '';
        // Simple pagination logic
        for (let i = 1; i <= pages; i++) {
            html += `<button class="${i === parseInt(page) ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }
        paginationContainer.innerHTML = html;
    }

    // Search (Debounce logic here)
    let timeout = null;
    searchInput.addEventListener('input', (e) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            state.search = e.target.value;
            state.page = 1;
            fetchData();
        }, 500);
    });

    // Dropdowns
    categoryInput.addEventListener('change', (e) => {
        state.category = e.target.value;
        state.page = 1;
        fetchData();
    });

    sortInput.addEventListener('change', (e) => {
        state.sort = e.target.value;
        fetchData();
    });

    // Slider Events
    slider.noUiSlider.on('update', (values) => {
        priceLabel.innerHTML = `$${Math.round(values[0])} - $${Math.round(values[1])}`;
    });

    // It will only triggers after user will dropped
    slider.noUiSlider.on('change', (values) => {
        state.min_price = values[0];
        state.max_price = values[1];
        state.page = 1;
        fetchData();
    });

    // Pagination button Clicks
    paginationContainer.addEventListener('click', (e) => {
        if (e.target.tagName === 'BUTTON') {
            state.page = e.target.dataset.page;
            fetchData();
            productGrid.scrollTop = 0;
        }
    });

    // Reset Button click. reset all the filters
    resetBtn.addEventListener('click', () => {
        state.search = '';
        state.category = '';
        state.min_price = min_price;
        state.max_price = max_price;
        state.sort = 'newest';
        state.page = 1;

        searchInput.value = '';
        categoryInput.value = '';
        sortInput.value = 'newest';
        slider.noUiSlider.set([min_price, max_price]);

        fetchData();
    });

    // Initial Load
    fetchData();
});