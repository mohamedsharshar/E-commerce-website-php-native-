/**
 * Enhanced Brands Functionality
 * Interactive filtering, search, and animations
 */

class BrandsManager {
    constructor() {
        this.brands = [];
        this.filteredBrands = [];
        this.currentPage = 1;
        this.itemsPerPage = 12;
        this.init();
    }

    init() {
        this.loadBrands();
        this.setupEventListeners();
        this.setupAnimations();
        this.setupLazyLoading();
    }

    loadBrands() {
        const brandCards = document.querySelectorAll('.brand-card');
        this.brands = Array.from(brandCards).map(card => ({
            element: card,
            name: card.querySelector('.brand-name').textContent.trim(),
            id: card.dataset.id || Math.random().toString(36).substr(2, 9),
            category: card.dataset.category || 'general',
            popularity: parseInt(card.dataset.popularity || '0')
        }));
        
        this.filteredBrands = [...this.brands];
        this.renderBrands();
    }

    setupEventListeners() {
        const searchInput = document.getElementById('brand-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.filterBrands(e.target.value);
            });
        }

        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.applyFilter(e.target.dataset.filter);
            });
        });
    }

    setupAnimations() {
        const counters = document.querySelectorAll('.stat-number');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                }
            });
        });
        counters.forEach(counter => observer.observe(counter));
    }

    setupLazyLoading() {
        const images = document.querySelectorAll('.brand-image');
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });
        images.forEach(img => imageObserver.observe(img));
    }

    filterBrands(searchTerm) {
        const term = searchTerm.toLowerCase();
        this.filteredBrands = this.brands.filter(brand => 
            brand.name.toLowerCase().includes(term)
        );
        this.currentPage = 1;
        this.renderBrands();
    }

    applyFilter(filterType) {
        switch(filterType) {
            case 'all':
                this.filteredBrands = [...this.brands];
                break;
            case 'popular':
                this.filteredBrands = [...this.brands].sort((a, b) => b.popularity - a.popularity);
                break;
            case 'alphabetical':
                this.filteredBrands = [...this.brands].sort((a, b) => a.name.localeCompare(b.name));
                break;
            default:
                this.filteredBrands = this.brands.filter(brand => brand.category === filterType);
        }
        this.currentPage = 1;
        this.renderBrands();
    }

    renderBrands() {
        const container = document.querySelector('.brands-grid');
        if (!container) return;

        const startIndex = (this.currentPage - 1) * this.itemsPerPage;
        const pageBrands = this.filteredBrands.slice(startIndex, startIndex + this.itemsPerPage);

        container.innerHTML = '';
        pageBrands.forEach(brand => {
            const brandElement = this.createBrandElement(brand);
            container.appendChild(brandElement);
        });
    }

    createBrandElement(brand) {
        const div = document.createElement('div');
        div.className = 'brand-card';
        div.innerHTML = `
            <div class="brand-image-container">
                <img src="${brand.element.querySelector('.brand-image').src}" 
                     alt="${brand.name}" 
                     class="brand-image"
                     loading="lazy">
            </div>
            <div class="brand-content">
                <h3 class="brand-name">${brand.name}</h3>
                <div class="brand-stats">
                    <span class="stat-item">
                        <i class="fas fa-box"></i>
                        <span>${Math.floor(Math.random() * 100 + 50)} منتج</span>
                    </span>
                </div>
            </div>
        `;
        return div;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const brandsManager = new BrandsManager();
    
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
    
    // Add loading animation
    const images = document.querySelectorAll('.brand-image');
    images.forEach(img => {
        img.addEventListener('load', () => img.classList.add('loaded'));
    });
});
