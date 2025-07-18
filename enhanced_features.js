// Enhanced E-commerce Features
class EcommerceEnhancer {
    constructor() {
        this.cart = JSON.parse(localStorage.getItem('cart')) || [];
        this.wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        this.init();
    }

    init() {
        this.updateCartBadge();
        this.setupSearchAutocomplete();
        this.setupProductQuickView();
        this.setupImageZoom();
        this.setupProductComparison();
        this.setupRecentlyViewed();
        this.setupLazyLoading();
        this.setupInfiniteScroll();
        this.setupFilterSidebar();
    }

    // Cart Management
    addToCart(productId, quantity = 1) {
        const existingItem = this.cart.find(item => item.id === productId);
        
        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            this.cart.push({
                id: productId,
                quantity: quantity,
                addedAt: new Date().toISOString()
            });
        }
        
        this.saveCart();
        this.updateCartBadge();
        this.showCartNotification(productId);
        this.trackEvent('add_to_cart', { product_id: productId, quantity });
    }

    removeFromCart(productId) {
        this.cart = this.cart.filter(item => item.id !== productId);
        this.saveCart();
        this.updateCartBadge();
    }

    updateCartQuantity(productId, quantity) {
        const item = this.cart.find(item => item.id === productId);
        if (item) {
            item.quantity = quantity;
            if (quantity <= 0) {
                this.removeFromCart(productId);
            } else {
                this.saveCart();
            }
        }
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
    }

    updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
            badge.textContent = totalItems;
            badge.style.display = totalItems > 0 ? 'flex' : 'none';
        }
    }

    showCartNotification(productId) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-check-circle"></i>
                <span>تم إضافة المنتج إلى السلة بنجاح!</span>
                <button class="view-cart-btn" onclick="window.location.href='cart.php'">عرض السلة</button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => notification.classList.add('show'), 100);
        
        // Hide notification after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Wishlist Management
    toggleWishlist(productId) {
        const index = this.wishlist.indexOf(productId);
        
        if (index > -1) {
            this.wishlist.splice(index, 1);
            this.updateWishlistButton(productId, false);
        } else {
            this.wishlist.push(productId);
            this.updateWishlistButton(productId, true);
        }
        
        localStorage.setItem('wishlist', JSON.stringify(this.wishlist));
        this.trackEvent('toggle_wishlist', { product_id: productId });
    }

    updateWishlistButton(productId, isInWishlist) {
        const buttons = document.querySelectorAll(`[data-product-id="${productId}"] .wishlist-btn`);
        buttons.forEach(btn => {
            btn.classList.toggle('active', isInWishlist);
            btn.innerHTML = isInWishlist ? '<i class="fas fa-heart"></i>' : '<i class="far fa-heart"></i>';
        });
    }

    // Search Autocomplete
    setupSearchAutocomplete() {
        const searchInput = document.querySelector('.search-input');
        if (!searchInput) return;

        let searchTimeout;
        const autocompleteContainer = document.createElement('div');
        autocompleteContainer.className = 'search-autocomplete';
        searchInput.parentNode.appendChild(autocompleteContainer);

        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length < 2) {
                autocompleteContainer.style.display = 'none';
                return;
            }

            searchTimeout = setTimeout(() => {
                this.fetchSearchSuggestions(query, autocompleteContainer);
            }, 300);
        });

        // Hide autocomplete when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !autocompleteContainer.contains(e.target)) {
                autocompleteContainer.style.display = 'none';
            }
        });
    }

    async fetchSearchSuggestions(query, container) {
        try {
            // Simulate API call - replace with actual endpoint
            const suggestions = [
                'آيفون 15 برو',
                'سامسونج جالاكسي',
                'لابتوب ديل',
                'سماعات بلوتوث',
                'شاحن لاسلكي'
            ].filter(item => item.includes(query));

            this.displaySearchSuggestions(suggestions, container, query);
        } catch (error) {
            console.error('Error fetching search suggestions:', error);
        }
    }

    displaySearchSuggestions(suggestions, container, query) {
        if (suggestions.length === 0) {
            container.style.display = 'none';
            return;
        }

        container.innerHTML = suggestions.map(suggestion => `
            <div class="suggestion-item" onclick="this.selectSuggestion('${suggestion}')">
                <i class="fas fa-search"></i>
                <span>${suggestion.replace(new RegExp(query, 'gi'), `<strong>$&</strong>`)}</span>
            </div>
        `).join('');

        container.style.display = 'block';
    }

    selectSuggestion(suggestion) {
        const searchInput = document.querySelector('.search-input');
        searchInput.value = suggestion;
        document.querySelector('.search-autocomplete').style.display = 'none';
        this.performSearch(suggestion);
    }

    performSearch(query) {
        window.location.href = `search.php?q=${encodeURIComponent(query)}`;
    }

    // Product Quick View
    setupProductQuickView() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('.quick-view-btn')) {
                e.preventDefault();
                const productId = e.target.closest('[data-product-id]').dataset.productId;
                this.showQuickView(productId);
            }
        });
    }

    async showQuickView(productId) {
        try {
            // Create modal
            const modal = document.createElement('div');
            modal.className = 'quick-view-modal';
            modal.innerHTML = `
                <div class="modal-overlay" onclick="this.closeQuickView()"></div>
                <div class="modal-content">
                    <button class="modal-close" onclick="this.closeQuickView()">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="quick-view-loading">
                        <div class="loading-spinner"></div>
                        <p>جاري تحميل تفاصيل المنتج...</p>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            document.body.style.overflow = 'hidden';
            
            // Simulate API call to fetch product details
            setTimeout(() => {
                this.renderQuickViewContent(modal, productId);
            }, 1000);
            
        } catch (error) {
            console.error('Error showing quick view:', error);
        }
    }

    renderQuickViewContent(modal, productId) {
        const content = modal.querySelector('.modal-content');
        content.innerHTML = `
            <button class="modal-close" onclick="ecommerce.closeQuickView()">
                <i class="fas fa-times"></i>
            </button>
            <div class="quick-view-content">
                <div class="product-images">
                    <div class="main-image">
                        <img src="https://via.placeholder.com/400x400" alt="Product Image">
                    </div>
                    <div class="thumbnail-images">
                        <img src="https://via.placeholder.com/80x80" alt="Thumbnail">
                        <img src="https://via.placeholder.com/80x80" alt="Thumbnail">
                        <img src="https://via.placeholder.com/80x80" alt="Thumbnail">
                    </div>
                </div>
                <div class="product-details">
                    <h2>اسم المنتج ${productId}</h2>
                    <div class="product-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <span>(127 تقييم)</span>
                    </div>
                    <div class="product-price">
                        <span class="current-price">299.99 ريال</span>
                        <span class="old-price">399.99 ريال</span>
                        <span class="discount">25% خصم</span>
                    </div>
                    <div class="product-description">
                        <p>وصف مفصل للمنتج يتضمن جميع المواصفات والمميزات الهامة...</p>
                    </div>
                    <div class="product-options">
                        <div class="option-group">
                            <label>اللون:</label>
                            <div class="color-options">
                                <span class="color-option active" style="background: #000"></span>
                                <span class="color-option" style="background: #fff"></span>
                                <span class="color-option" style="background: #ff0000"></span>
                            </div>
                        </div>
                        <div class="option-group">
                            <label>الحجم:</label>
                            <select class="size-select">
                                <option>صغير</option>
                                <option>متوسط</option>
                                <option>كبير</option>
                            </select>
                        </div>
                    </div>
                    <div class="quantity-selector">
                        <label>الكمية:</label>
                        <div class="quantity-controls">
                            <button onclick="this.decreaseQuantity()">-</button>
                            <input type="number" value="1" min="1" max="10">
                            <button onclick="this.increaseQuantity()">+</button>
                        </div>
                    </div>
                    <div class="product-actions">
                        <button class="add-to-cart-btn" onclick="ecommerce.addToCart(${productId})">
                            <i class="fas fa-cart-plus"></i>
                            أضف للسلة
                        </button>
                        <button class="wishlist-btn" onclick="ecommerce.toggleWishlist(${productId})">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="share-btn" onclick="ecommerce.shareProduct(${productId})">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    closeQuickView() {
        const modal = document.querySelector('.quick-view-modal');
        if (modal) {
            modal.remove();
            document.body.style.overflow = '';
        }
    }

    // Image Zoom
    setupImageZoom() {
        document.addEventListener('mouseover', (e) => {
            if (e.target.closest('.product-image img')) {
                this.enableImageZoom(e.target);
            }
        });
    }

    enableImageZoom(img) {
        const container = img.closest('.product-image');
        if (container.querySelector('.zoom-lens')) return;

        const lens = document.createElement('div');
        lens.className = 'zoom-lens';
        container.appendChild(lens);

        const result = document.createElement('div');
        result.className = 'zoom-result';
        container.appendChild(result);

        const cx = result.offsetWidth / lens.offsetWidth;
        const cy = result.offsetHeight / lens.offsetHeight;

        result.style.backgroundImage = `url('${img.src}')`;
        result.style.backgroundSize = `${img.width * cx}px ${img.height * cy}px`;

        lens.addEventListener('mousemove', (e) => {
            const pos = this.getCursorPos(e, img);
            let x = pos.x - (lens.offsetWidth / 2);
            let y = pos.y - (lens.offsetHeight / 2);

            if (x > img.width - lens.offsetWidth) x = img.width - lens.offsetWidth;
            if (x < 0) x = 0;
            if (y > img.height - lens.offsetHeight) y = img.height - lens.offsetHeight;
            if (y < 0) y = 0;

            lens.style.left = x + 'px';
            lens.style.top = y + 'px';
            result.style.backgroundPosition = `-${x * cx}px -${y * cy}px`;
        });

        img.addEventListener('mouseleave', () => {
            lens.remove();
            result.remove();
        });
    }

    getCursorPos(e, img) {
        const rect = img.getBoundingClientRect();
        return {
            x: e.clientX - rect.left,
            y: e.clientY - rect.top
        };
    }

    // Product Comparison
    setupProductComparison() {
        this.comparison = JSON.parse(localStorage.getItem('comparison')) || [];
        this.updateComparisonBadge();

        document.addEventListener('click', (e) => {
            if (e.target.closest('.compare-btn')) {
                e.preventDefault();
                const productId = e.target.closest('[data-product-id]').dataset.productId;
                this.toggleComparison(productId);
            }
        });
    }

    toggleComparison(productId) {
        const index = this.comparison.indexOf(productId);
        
        if (index > -1) {
            this.comparison.splice(index, 1);
        } else {
            if (this.comparison.length >= 4) {
                alert('يمكنك مقارنة 4 منتجات كحد أقصى');
                return;
            }
            this.comparison.push(productId);
        }
        
        localStorage.setItem('comparison', JSON.stringify(this.comparison));
        this.updateComparisonBadge();
        this.updateCompareButtons(productId);
    }

    updateComparisonBadge() {
        const badge = document.querySelector('.comparison-badge');
        if (badge) {
            badge.textContent = this.comparison.length;
            badge.style.display = this.comparison.length > 0 ? 'block' : 'none';
        }
    }

    updateCompareButtons(productId) {
        const buttons = document.querySelectorAll(`[data-product-id="${productId}"] .compare-btn`);
        const isInComparison = this.comparison.includes(productId);
        
        buttons.forEach(btn => {
            btn.classList.toggle('active', isInComparison);
            btn.innerHTML = isInComparison ? 
                '<i class="fas fa-balance-scale"></i> إزالة من المقارنة' : 
                '<i class="far fa-balance-scale"></i> أضف للمقارنة';
        });
    }

    // Recently Viewed Products
    setupRecentlyViewed() {
        this.recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed')) || [];
        
        // Track product views
        const productId = this.getProductIdFromUrl();
        if (productId) {
            this.addToRecentlyViewed(productId);
        }
    }

    addToRecentlyViewed(productId) {
        // Remove if already exists
        this.recentlyViewed = this.recentlyViewed.filter(id => id !== productId);
        
        // Add to beginning
        this.recentlyViewed.unshift(productId);
        
        // Keep only last 10 items
        this.recentlyViewed = this.recentlyViewed.slice(0, 10);
        
        localStorage.setItem('recentlyViewed', JSON.stringify(this.recentlyViewed));
    }

    getProductIdFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('id');
    }

    // Lazy Loading
    setupLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }

    // Infinite Scroll
    setupInfiniteScroll() {
        if (!document.querySelector('.products-grid')) return;

        let loading = false;
        let page = 1;

        window.addEventListener('scroll', () => {
            if (loading) return;
            
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 1000) {
                loading = true;
                this.loadMoreProducts(++page).then(() => {
                    loading = false;
                });
            }
        });
    }

    async loadMoreProducts(page) {
        try {
            // Show loading indicator
            this.showLoadingIndicator();
            
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            // Add more products to grid
            const grid = document.querySelector('.products-grid');
            const newProducts = this.generateProductCards(6);
            grid.insertAdjacentHTML('beforeend', newProducts);
            
            this.hideLoadingIndicator();
        } catch (error) {
            console.error('Error loading more products:', error);
            this.hideLoadingIndicator();
        }
    }

    generateProductCards(count) {
        let html = '';
        for (let i = 0; i < count; i++) {
            html += `
                <div class="product-card" data-product-id="${Date.now() + i}">
                    <div class="product-image">
                        <img src="https://via.placeholder.com/250x200" alt="Product">
                        <div class="product-overlay">
                            <button class="quick-view-btn">عرض سريع</button>
                            <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                            <button class="compare-btn"><i class="far fa-balance-scale"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">منتج جديد ${i + 1}</h3>
                        <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <span class="rating-count">(${Math.floor(Math.random() * 200) + 50})</span>
                        </div>
                        <div class="product-price">
                            ${Math.floor(Math.random() * 500) + 100}.99 ريال
                        </div>
                        <button class="add-to-cart" onclick="ecommerce.addToCart(${Date.now() + i})">
                            <i class="fas fa-cart-plus"></i>
                            أضف للسلة
                        </button>
                    </div>
                </div>
            `;
        }
        return html;
    }

    showLoadingIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'loading-indicator';
        indicator.innerHTML = `
            <div class="loading-spinner"></div>
            <p>جاري تحميل المزيد من المنتجات...</p>
        `;
        document.querySelector('.products-grid').after(indicator);
    }

    hideLoadingIndicator() {
        const indicator = document.querySelector('.loading-indicator');
        if (indicator) indicator.remove();
    }

    // Filter Sidebar
    setupFilterSidebar() {
        const filterToggle = document.querySelector('.filter-toggle');
        const filterSidebar = document.querySelector('.filter-sidebar');
        
        if (filterToggle && filterSidebar) {
            filterToggle.addEventListener('click', () => {
                filterSidebar.classList.toggle('active');
            });
        }

        // Price range slider
        this.setupPriceRangeSlider();
        
        // Filter checkboxes
        this.setupFilterCheckboxes();
    }

    setupPriceRangeSlider() {
        const slider = document.querySelector('.price-range-slider');
        if (!slider) return;

        // Implementation for price range slider
        // This would typically use a library like noUiSlider
    }

    setupFilterCheckboxes() {
        const checkboxes = document.querySelectorAll('.filter-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.applyFilters();
            });
        });
    }

    applyFilters() {
        const filters = this.getActiveFilters();
        this.filterProducts(filters);
    }

    getActiveFilters() {
        const filters = {};
        
        // Get category filters
        const categoryFilters = document.querySelectorAll('.category-filter:checked');
        if (categoryFilters.length > 0) {
            filters.categories = Array.from(categoryFilters).map(cb => cb.value);
        }
        
        // Get brand filters
        const brandFilters = document.querySelectorAll('.brand-filter:checked');
        if (brandFilters.length > 0) {
            filters.brands = Array.from(brandFilters).map(cb => cb.value);
        }
        
        // Get price range
        const minPrice = document.querySelector('.min-price')?.value;
        const maxPrice = document.querySelector('.max-price')?.value;
        if (minPrice || maxPrice) {
            filters.priceRange = { min: minPrice, max: maxPrice };
        }
        
        return filters;
    }

    filterProducts(filters) {
        // This would typically make an AJAX request to filter products
        console.log('Applying filters:', filters);
        
        // Show loading state
        const grid = document.querySelector('.products-grid');
        grid.style.opacity = '0.5';
        
        // Simulate API call
        setTimeout(() => {
            grid.style.opacity = '1';
            // Update products based on filters
        }, 500);
    }

    // Analytics and Tracking
    trackEvent(eventName, data = {}) {
        // Send analytics data to your tracking service
        console.log('Tracking event:', eventName, data);
        
        // Example: Google Analytics
        if (typeof gtag !== 'undefined') {
            gtag('event', eventName, data);
        }
    }

    // Utility Methods
    formatPrice(price) {
        return new Intl.NumberFormat('ar-SA', {
            style: 'currency',
            currency: 'SAR'
        }).format(price);
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Share Product
    shareProduct(productId) {
        if (navigator.share) {
            navigator.share({
                title: 'منتج رائع من افاق ستور',
                text: 'اكتشف هذا المنتج المميز',
                url: `${window.location.origin}/product.php?id=${productId}`
            });
        } else {
            // Fallback to copy link
            const url = `${window.location.origin}/product.php?id=${productId}`;
            navigator.clipboard.writeText(url).then(() => {
                alert('تم نسخ رابط المنتج');
            });
        }
    }
}

// Initialize the ecommerce enhancer
const ecommerce = new EcommerceEnhancer();

// Additional CSS for enhanced features
const enhancedStyles = `
    /* Cart Notification */
    .cart-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        padding: 20px;
        z-index: 10000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        border-left: 4px solid var(--primary-color);
    }

    .cart-notification.show {
        transform: translateX(0);
    }

    .notification-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .notification-content i {
        color: var(--success-color);
        font-size: 20px;
    }

    .view-cart-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }

    /* Search Autocomplete */
    .search-autocomplete {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid var(--border-color);
        border-top: none;
        border-radius: 0 0 8px 8px;
        box-shadow: var(--shadow);
        z-index: 1000;
        display: none;
    }

    .suggestion-item {
        padding: 12px 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .suggestion-item:hover {
        background: var(--bg-light);
    }

    .suggestion-item i {
        color: var(--text-muted);
        font-size: 14px;
    }

    /* Quick View Modal */
    .quick-view-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(5px);
    }

    .modal-content {
        position: relative;
        background: white;
        border-radius: 12px;
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: var(--shadow-xl);
    }

    .modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        z-index: 1;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,0.1);
    }

    .quick-view-loading {
        padding: 60px;
        text-align: center;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid var(--border-color);
        border-top: 4px solid var(--primary-color);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    .quick-view-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        padding: 30px;
    }

    .product-images .main-image img {
        width: 100%;
        border-radius: 8px;
    }

    .thumbnail-images {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .thumbnail-images img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .thumbnail-images img:hover {
        border-color: var(--primary-color);
    }

    .product-details h2 {
        font-size: 24px;
        margin-bottom: 15px;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .product-price {
        margin-bottom: 20px;
    }

    .current-price {
        font-size: 24px;
        font-weight: 700;
        color: var(--warning-color);
    }

    .old-price {
        text-decoration: line-through;
        color: var(--text-muted);
        margin-left: 10px;
    }

    .discount {
        background: var(--warning-color);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        margin-left: 10px;
    }

    .product-options {
        margin-bottom: 20px;
    }

    .option-group {
        margin-bottom: 15px;
    }

    .option-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .color-options {
        display: flex;
        gap: 10px;
    }

    .color-option {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 2px solid var(--border-color);
        cursor: pointer;
    }

    .color-option.active {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(255,149,0,0.3);
    }

    .quantity-selector {
        margin-bottom: 20px;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
    }

    .quantity-controls button {
        width: 35px;
        height: 35px;
        border: 1px solid var(--border-color);
        background: white;
        cursor: pointer;
        border-radius: 4px;
    }

    .quantity-controls input {
        width: 60px;
        height: 35px;
        text-align: center;
        border: 1px solid var(--border-color);
        border-radius: 4px;
    }

    .product-actions {
        display: flex;
        gap: 10px;
    }

    .add-to-cart-btn {
        flex: 1;
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    .wishlist-btn, .share-btn {
        width: 50px;
        height: 50px;
        border: 1px solid var(--border-color);
        background: white;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Product Overlay */
    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    .product-overlay button {
        background: white;
        border: none;
        padding: 10px;
        border-radius: 50%;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Image Zoom */
    .zoom-lens {
        position: absolute;
        border: 1px solid #d4d4d4;
        width: 40px;
        height: 40px;
        background-color: rgba(255,255,255,0.5);
        cursor: crosshair;
    }

    .zoom-result {
        position: absolute;
        top: 0;
        right: -300px;
        width: 300px;
        height: 300px;
        border: 1px solid #d4d4d4;
        background-color: white;
        background-repeat: no-repeat;
        z-index: 1000;
    }

    /* Loading Indicator */
    .loading-indicator {
        text-align: center;
        padding: 40px;
        color: var(--text-secondary);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .quick-view-content {
            grid-template-columns: 1fr;
            padding: 20px;
        }
        
        .cart-notification {
            right: 10px;
            left: 10px;
            transform: translateY(-100px);
        }
        
        .cart-notification.show {
            transform: translateY(0);
        }
    }
`;

// Inject enhanced styles
const styleSheet = document.createElement('style');
styleSheet.textContent = enhancedStyles;
document.head.appendChild(styleSheet);

