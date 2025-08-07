// Initialize AOS (Animate On Scroll)
AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 50
});

// Global variables
let currentView = 'grid';
let products = [];
let filteredProducts = [];
let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
let comparison = JSON.parse(localStorage.getItem('comparison')) || [];

// DOM Elements
const searchInput = document.getElementById('searchInput');
const sortSelect = document.getElementById('sortSelect');
const productsGrid = document.getElementById('productsGrid');
const viewButtons = document.querySelectorAll('.view-btn');
const quickViewModal = document.getElementById('quickViewModal');
const toastContainer = document.getElementById('toastContainer');

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initializeProducts();
    setupEventListeners();
    updateWishlistUI();
    updateComparisonUI();
});

// Setup Event Listeners
function setupEventListeners() {
    // Search functionality
    searchInput.addEventListener('input', debounce(handleSearch, 300));
    
    // Sort functionality
    sortSelect.addEventListener('change', handleSort);
    
    // View toggle
    viewButtons.forEach(btn => {
        btn.addEventListener('click', () => handleViewToggle(btn.dataset.view));
    });
    
    // Product actions
    document.addEventListener('click', handleProductActions);
    
    // Modal functionality
    quickViewModal.addEventListener('click', handleModalClose);
    
    // Load more functionality
    const loadMoreBtn = document.querySelector('.load-more-btn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', handleLoadMore);
    }
}

// Initialize products data
function initializeProducts() {
    const productCards = document.querySelectorAll('.product-card');
    products = Array.from(productCards).map(card => ({
        id: card.dataset.productId,
        element: card,
        name: card.querySelector('.product-title').textContent.trim(),
        price: parseFloat(card.querySelector('.current-price').textContent.replace(/[^\d.]/g, '')),
        category: card.querySelector('.product-category').textContent.trim()
    }));
    filteredProducts = [...products];
}

// Search functionality
function handleSearch(event) {
    const query = event.target.value.toLowerCase().trim();
    
    filteredProducts = products.filter(product => 
        product.name.toLowerCase().includes(query) ||
        product.category.toLowerCase().includes(query)
    );
    
    updateProductsDisplay();
    showToast('تم البحث بنجاح', 'info');
}

// Sort functionality
function handleSort(event) {
    const sortType = event.target.value;
    
    switch (sortType) {
        case 'price-low':
            filteredProducts.sort((a, b) => a.price - b.price);
            break;
        case 'price-high':
            filteredProducts.sort((a, b) => b.price - a.price);
            break;
        case 'name':
            filteredProducts.sort((a, b) => a.name.localeCompare(b.name, 'ar'));
            break;
        default:
            filteredProducts = [...products];
    }
    
    updateProductsDisplay();
    showToast('تم ترتيب المنتجات', 'info');
}

// View toggle functionality
function handleViewToggle(view) {
    currentView = view;
    
    // Update active button
    viewButtons.forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-view="${view}"]`).classList.add('active');
    
    // Update grid class
    productsGrid.classList.toggle('list-view', view === 'list');
    
    showToast(`تم التبديل إلى عرض ${view === 'grid' ? 'الشبكة' : 'القائمة'}`, 'info');
}

// Update products display
function updateProductsDisplay() {
    // Hide all products first
    products.forEach(product => {
        product.element.style.display = 'none';
    });
    
    // Show filtered products
    filteredProducts.forEach((product, index) => {
        product.element.style.display = 'block';
        product.element.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Update results count
    updateResultsCount();
}

// Update results count
function updateResultsCount() {
    const existingCount = document.querySelector('.results-count');
    if (existingCount) existingCount.remove();
    
    const count = document.createElement('div');
    count.className = 'results-count';
    count.innerHTML = `<i class="fas fa-info-circle"></i> عرض ${filteredProducts.length} من ${products.length} منتج`;
    count.style.cssText = `
        text-align: center;
        padding: 1rem;
        color: var(--text-muted);
        font-size: 0.875rem;
        margin-bottom: 1rem;
    `;
    
    productsGrid.parentNode.insertBefore(count, productsGrid);
}

// Handle product actions
function handleProductActions(event) {
    const target = event.target.closest('button');
    if (!target) return;
    
    const productId = target.dataset.productId;
    if (!productId) return;
    
    if (target.classList.contains('add-to-cart-btn')) {
        handleAddToCart(productId, target);
    } else if (target.classList.contains('buy-now-btn')) {
        handleBuyNow(productId);
    } else if (target.classList.contains('wishlist-btn')) {
        handleWishlist(productId, target);
    } else if (target.classList.contains('compare-btn')) {
        handleComparison(productId, target);
    } else if (target.classList.contains('quick-view')) {
        handleQuickView(productId);
    }
}

// Add to cart functionality
function handleAddToCart(productId, button) {
    // Add loading state
    button.classList.add('loading');
    
    // Simulate API call
    setTimeout(() => {
        button.classList.remove('loading');
        
        // Add to cart logic here
        addToCart(productId);
        
        // Success feedback
        showToast('تم إضافة المنتج للسلة بنجاح', 'success');
        
        // Button animation
        button.style.transform = 'scale(0.95)';
        setTimeout(() => {
            button.style.transform = '';
        }, 150);
        
    }, 1000);
}

// Buy now functionality
function handleBuyNow(productId) {
    showToast('جاري التوجيه لصفحة الدفع...', 'info');
    
    // Simulate redirect
    setTimeout(() => {
        // Redirect to checkout page
        window.location.href = `checkout.php?product=${productId}`;
    }, 1500);
}

// Wishlist functionality
function handleWishlist(productId, button) {
    const icon = button.querySelector('i');
    const isInWishlist = wishlist.includes(productId);
    
    if (isInWishlist) {
        wishlist = wishlist.filter(id => id !== productId);
        icon.className = 'far fa-heart';
        showToast('تم إزالة المنتج من المفضلة', 'info');
    } else {
        wishlist.push(productId);
        icon.className = 'fas fa-heart';
        showToast('تم إضافة المنتج للمفضلة', 'success');
    }
    
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateWishlistUI();
    
    // Animation
    button.style.transform = 'scale(1.2)';
    setTimeout(() => {
        button.style.transform = '';
    }, 200);
}

// Comparison functionality
function handleComparison(productId, button) {
    const isInComparison = comparison.includes(productId);
    
    if (isInComparison) {
        comparison = comparison.filter(id => id !== productId);
        button.classList.remove('active');
        showToast('تم إزالة المنتج من المقارنة', 'info');
    } else {
        if (comparison.length >= 4) {
            showToast('يمكن مقارنة 4 منتجات فقط كحد أقصى', 'error');
            return;
        }
        comparison.push(productId);
        button.classList.add('active');
        showToast('تم إضافة المنتج للمقارنة', 'success');
    }
    
    localStorage.setItem('comparison', JSON.stringify(comparison));
    updateComparisonUI();
}

// Quick view functionality
function handleQuickView(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    // Create modal content
    const modalContent = `
        <div class="quick-view-content" style="padding: 2rem; max-width: 800px;">
            <div style="display: flex; gap: 2rem; align-items: start;">
                <div class="quick-view-image" style="flex: 1;">
                    ${product.element.querySelector('.product-image-container').innerHTML}
                </div>
                <div class="quick-view-info" style="flex: 1;">
                    <div class="product-category" style="color: var(--primary-color); font-weight: 600; margin-bottom: 0.5rem;">
                        ${product.element.querySelector('.product-category').textContent}
                    </div>
                    <h2 style="font-size: 1.75rem; margin-bottom: 1rem; color: var(--text-primary);">
                        ${product.name}
                    </h2>
                    <div class="product-rating" style="margin-bottom: 1rem;">
                        ${product.element.querySelector('.product-rating').innerHTML}
                    </div>
                    <div class="product-price" style="margin-bottom: 2rem;">
                        ${product.element.querySelector('.product-price').innerHTML}
                    </div>
                    <div class="product-description" style="color: var(--text-muted); margin-bottom: 2rem; line-height: 1.6;">
                        ${product.element.querySelector('.product-description').textContent}
                    </div>
                    <div class="product-actions">
                        ${product.element.querySelector('.product-actions').innerHTML}
                    </div>
                </div>
            </div>
        </div>
    `;
    
    quickViewModal.querySelector('.modal-body').innerHTML = modalContent;
    quickViewModal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Modal close functionality
function handleModalClose(event) {
    if (event.target === quickViewModal || event.target.classList.contains('modal-close')) {
        quickViewModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Load more functionality
function handleLoadMore() {
    showToast('جاري تحميل المزيد من المنتجات...', 'info');
    
    // Simulate loading more products
    setTimeout(() => {
        showToast('تم تحميل المزيد من المنتجات', 'success');
    }, 2000);
}

// Update wishlist UI
function updateWishlistUI() {
    wishlist.forEach(productId => {
        const button = document.querySelector(`[data-product-id="${productId}"].wishlist-btn`);
        if (button) {
            button.querySelector('i').className = 'fas fa-heart';
        }
    });
}

// Update comparison UI
function updateComparisonUI() {
    comparison.forEach(productId => {
        const button = document.querySelector(`[data-product-id="${productId}"].compare-btn`);
        if (button) {
            button.classList.add('active');
        }
    });
}

// Add to cart function (to be integrated with backend)
function addToCart(productId) {
    // Implementation for adding to cart
    console.log('Adding product to cart:', productId);
    
    // Update cart counter if exists
    const cartCounter = document.querySelector('.cart-counter');
    if (cartCounter) {
        cartCounter.textContent = parseInt(cartCounter.textContent || 0) + 1;
    }
}

// Toast notification system
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        info: 'fas fa-info-circle',
        warning: 'fas fa-exclamation-triangle'
    };
    
    toast.innerHTML = `
        <i class="${icon[type]}"></i>
        <span>${message}</span>
    `;
    
    toastContainer.appendChild(toast);
    
    // Show toast
    setTimeout(() => toast.classList.add('show'), 100);
    
    // Hide and remove toast
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 4000);
}

// Debounce function for search
function debounce(func, wait) {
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

// Lazy loading for images
function setupLazyLoading() {
    const images = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
}

// Initialize lazy loading
setupLazyLoading();

// Keyboard navigation support
document.addEventListener('keydown', function(event) {
    // Close modal with Escape key
    if (event.key === 'Escape' && quickViewModal.classList.contains('active')) {
        quickViewModal.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    // Focus search with Ctrl+K
    if (event.ctrlKey && event.key === 'k') {
        event.preventDefault();
        searchInput.focus();
    }
});

// Performance monitoring
if ('PerformanceObserver' in window) {
    const observer = new PerformanceObserver((list) => {
        list.getEntries().forEach((entry) => {
            if (entry.entryType === 'measure') {
                console.log(`${entry.name}: ${entry.duration}ms`);
            }
        });
    });
    observer.observe({ entryTypes: ['measure'] });
}

// Export functions for global use
window.ProductsPage = {
    addToCart: handleAddToCart,
    toggleWishlist: handleWishlist,
    toggleComparison: handleComparison,
    quickView: handleQuickView,
    showToast: showToast
};
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".add-to-cart-btn").forEach(button => {
        button.addEventListener("click", async (e) => {
            const productId = button.getAttribute("data-product-id");

            // إظهار لودر صغير
            button.classList.add("loading");

            try {
                const res = await fetch("add_to_cart.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: `product_id=${productId}`
                });

                const data = await res.json();
                if (data.success) {
                    showToast(data.message, "success");

                    // تحديث عداد السلة في الهيدر
                    updateCartCount(data.total_items);

                    // تحديث سلة التسوق إذا المستخدم في صفحة cart.php
                    if (window.location.pathname.includes("cart.php")) {
                        location.reload(); // نعمل reload عشان نعرض المنتج الجديد
                    }

                } else {
                    showToast(data.error, "error");
                }

            } catch (err) {
                console.error(err);
                showToast("حدث خطأ أثناء إضافة المنتج", "error");
            } finally {
                button.classList.remove("loading");
            }
        });
    });
});

// دالة لتحديث عدد المنتجات في السلة (لو فيه عداد في الهيدر)
function updateCartCount(count) {
    const cartCount = document.getElementById("cart-count");
    if (cartCount) {
        cartCount.textContent = count;
    }
}

// دالة إظهار التنبيه (تقدر تخصص التصميم براحتك)
function showToast(message, type = "success") {
    const toastContainer = document.getElementById("toastContainer");
    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    toast.innerText = message;
    toastContainer.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}


