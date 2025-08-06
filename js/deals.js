// Initialize AOS
AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    offset: 100
});

// DOM Elements
const productsGrid = document.getElementById('productsGrid');
const filterButtons = document.querySelectorAll('.filter-btn');
const sortMenu = document.querySelector('.sort-menu');
const sortBtn = document.querySelector('.sort-btn');
const viewButtons = document.querySelectorAll('.view-btn');
const toastContainer = document.getElementById('toastContainer');
const loadingOverlay = document.getElementById('loadingOverlay');

// State Management
let currentFilter = 'all';
let currentSort = 'newest';
let currentView = 'grid';
let products = [];
let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
let comparison = JSON.parse(localStorage.getItem('comparison')) || [];

// Filter Functions
filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        // Update active filter
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        currentFilter = btn.dataset.filter;
        filterProducts();
        
        // Add animation
        btn.style.transform = 'scale(0.95)';
        setTimeout(() => {
            btn.style.transform = '';
        }, 150);
    });
});

// Sort Functions
document.addEventListener('click', (e) => {
    if (e.target.matches('.sort-menu a')) {
        e.preventDefault();
        currentSort = e.target.dataset.sort;
        
        // Update sort button text
        const sortText = e.target.textContent;
        sortBtn.innerHTML = `<i class="fas fa-sort"></i> ${sortText} <i class="fas fa-chevron-down"></i>`;
        
        sortProducts();
        showToast('تم تغيير الترتيب', 'success');
    }
});

// View Toggle Functions
viewButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        viewButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        currentView = btn.dataset.view;
        toggleView();
    });
});

function toggleView() {
    if (currentView === 'list') {
        productsGrid.classList.add('list-view');
    } else {
        productsGrid.classList.remove('list-view');
    }
}

function filterProducts() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach((card, index) => {
        const shouldShow = currentFilter === 'all' || card.dataset.category === currentFilter;
        
        if (shouldShow) {
            card.style.display = 'block';
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-in');
        } else {
            card.style.display = 'none';
        }
    });
    
    // Update AOS animations
    AOS.refresh();
}

function sortProducts() {
    const productCards = Array.from(document.querySelectorAll('.product-card'));
    
    productCards.sort((a, b) => {
        const priceA = parseFloat(a.querySelector('.current-price').textContent.replace(/[^\d.]/g, ''));
        const priceB = parseFloat(b.querySelector('.current-price').textContent.replace(/[^\d.]/g, ''));
        
        switch (currentSort) {
            case 'price-low':
                return priceA - priceB;
            case 'price-high':
                return priceB - priceA;
            case 'newest':
                return Math.random() - 0.5; // Random for demo
            case 'popular':
                return Math.random() - 0.5; // Random for demo
            default:
                return 0;
        }
    });
    
    // Re-append sorted cards
    productCards.forEach(card => {
        productsGrid.appendChild(card);
    });
    
    // Animate cards
    productCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.05}s`;
        card.classList.add('animate-in');
    });
}

// Product Actions
function quickView(productId) {
    showLoading();
    
    // Simulate API call
    setTimeout(() => {
        hideLoading();
        showToast('عرض سريع للمنتج', 'info');
        // Here you would typically open a modal with product details
    }, 1000);
}

function toggleWishlist(productId) {
    const btn = document.querySelector(`[data-product-id="${productId}"] .wishlist-btn`);
    
    if (wishlist.includes(productId)) {
        wishlist = wishlist.filter(id => id !== productId);
        btn.classList.remove('active');
        btn.innerHTML = '<i class="far fa-heart"></i>';
        showToast('تم حذف المنتج من المفضلة', 'info');
    } else {
        wishlist.push(productId);
        btn.classList.add('active');
        btn.innerHTML = '<i class="fas fa-heart"></i>';
        showToast('تم إضافة المنتج للمفضلة', 'success');
    }
    
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    
    // Animation
    btn.style.transform = 'scale(1.2)';
    setTimeout(() => {
        btn.style.transform = '';
    }, 200);
}

function toggleComparison(productId) {
    if (comparison.includes(productId)) {
        comparison = comparison.filter(id => id !== productId);
        showToast('تم حذف المنتج من المقارنة', 'info');
    } else {
        if (comparison.length >= 3) {
            showToast('يمكنك مقارنة 3 منتجات كحد أقصى', 'error');
            return;
        }
        comparison.push(productId);
        showToast('تم إضافة المنتج للمقارنة', 'success');
    }
    
    localStorage.setItem('comparison', JSON.stringify(comparison));
}

function addToCart(productId) {
    const btn = document.querySelector(`[data-product-id="${productId}"] .add-to-cart-btn`);
    
    // Add loading state
    btn.classList.add('loading');
    btn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        btn.classList.remove('loading');
        btn.disabled = false;
        
        // Success animation
        btn.style.background = 'var(--success-gradient)';
        btn.innerHTML = '<i class="fas fa-check"></i> <span>تم الإضافة</span>';
        
        showToast('تم إضافة المنتج للسلة', 'success');
        
        // Reset button after 2 seconds
        setTimeout(() => {
            btn.style.background = '';
            btn.innerHTML = '<i class="fas fa-cart-plus"></i> <span>أضف للسلة</span>';
        }, 2000);
    }, 1500);
}

// Newsletter Subscription
function subscribeNewsletter(event) {
    event.preventDefault();
    
    const form = event.target;
    const email = form.querySelector('input[type="email"]').value;
    const button = form.querySelector('button');
    
    // Add loading state
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
    
    // Simulate API call
    setTimeout(() => {
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-paper-plane"></i> اشتراك';
        
        form.reset();
        showToast('تم الاشتراك بنجاح في النشرة الإخبارية', 'success');
    }, 2000);
}

// Utility Functions
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        info: 'info-circle',
        warning: 'exclamation-triangle'
    };
    
    const icon = icons[type] || 'info-circle';
    
    toast.innerHTML = `
        <div class="toast-content">
            <div class="toast-icon">
                <i class="fas fa-${icon}"></i>
            </div>
            <div class="toast-message">${message}</div>
            <button class="toast-close" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="toast-progress"></div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Animate toast appearance
    requestAnimationFrame(() => {
        toast.classList.add('show');
        
        // Animate progress bar
        const progressBar = toast.querySelector('.toast-progress');
        if (progressBar) {
            progressBar.style.animation = 'toastProgress 4s linear forwards';
        }
    });
    
    // Auto-hide toast
    setTimeout(() => {
        if (toast.parentNode) {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }
    }, 4000);
}

// Enhanced add to cart with better feedback
function addToCart(productId) {
    const btn = document.querySelector(`[data-product-id="${productId}"] .add-to-cart-btn`);
    const productCard = btn.closest('.product-card');
    
    // Add loading state
    btn.classList.add('loading');
    btn.disabled = true;
    
    // Create ripple effect
    const ripple = document.createElement('span');
    ripple.className = 'ripple-effect';
    btn.appendChild(ripple);
    
    // Simulate API call
    setTimeout(() => {
        btn.classList.remove('loading');
        btn.disabled = false;
        ripple.remove();
        
        // Success state
        btn.classList.add('success');
        btn.innerHTML = '<i class="fas fa-check"></i> <span>تم الإضافة</span>';
        
        // Enhanced toast notification
        showToast('تم إضافة المنتج للسلة بنجاح!', 'success');
        
        // Optional: Animate cart icon if exists
        const cartIcon = document.querySelector('.cart-icon, .header-cart-icon');
        if (cartIcon) {
            cartIcon.classList.add('cart-bounce');
            setTimeout(() => cartIcon.classList.remove('cart-bounce'), 600);
        }
        
        // Optional: Add product to cart animation
        productCard.classList.add('added-to-cart');
        setTimeout(() => productCard.classList.remove('added-to-cart'), 1000);
        
        // Reset button after 3 seconds
        setTimeout(() => {
            btn.classList.remove('success');
            btn.innerHTML = '<i class="fas fa-cart-plus"></i> <span>أضف للسلة</span>';
        }, 3000);
        
        // Optional: Play sound effect
        playCartSound();
    }, 1500);
}

// Sound effect for cart addition
function playCartSound() {
    // Create audio element for cart sound
    const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBy/TZhjMGHm7A7+OZURE');
    audio.volume = 0.3;
    audio.play().catch(() => {}); // Ignore if audio fails
}

function showLoading() {
    loadingOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function hideLoading() {
    loadingOverlay.classList.remove('active');
    document.body.style.overflow = '';
}

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

// Observe product cards
document.querySelectorAll('.product-card').forEach(card => {
    observer.observe(card);
});

// Initialize wishlist states
document.addEventListener('DOMContentLoaded', () => {
    wishlist.forEach(productId => {
        const btn = document.querySelector(`[data-product-id="${productId}"] .wishlist-btn`);
        if (btn) {
            btn.classList.add('active');
            btn.innerHTML = '<i class="fas fa-heart"></i>';
        }
    });
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        // Close any open dropdowns or modals
        document.querySelectorAll('.sort-menu').forEach(menu => {
            menu.style.opacity = '0';
            menu.style.visibility = 'hidden';
        });
    }
});

// Performance optimization - Lazy load images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Add CSS classes for animations
const style = document.createElement('style');
style.textContent = `
    .animate-in {
        animation: fadeInUp 0.6s ease forwards;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .lazy {
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .lazy.loaded {
        opacity: 1;
    }
`;
document.head.appendChild(style);

// Service Worker registration for PWA capabilities
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('SW registered: ', registration);
            })
            .catch(registrationError => {
                console.log('SW registration failed: ', registrationError);
            });
    });
}