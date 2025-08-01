<?php
require_once 'includes/header.php';
// جلب العلامات التجارية من قاعدة البيانات
$brands = [];
$res = $conn->query("SELECT id, name, image FROM brands ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
    $brands[] = $row;
}

// احصائيات من قاعدة البيانات
$brandsCount = $conn->query("SELECT COUNT(*) AS total FROM brands")->fetch_assoc()['total'];
$productsCount = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$customersCount = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];

// نسبة الرضا (مثلاً متوسط التقييم من 100)
$ratingQuery = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews"); // assuming review.rating from 1-100
$customerSatisfaction = $ratingQuery->fetch_assoc()['avg_rating'] ?? 98;
$customerSatisfaction = round($customerSatisfaction);
?>
<link rel="stylesheet" href="./css/brands.css">
<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="hero-icon">
                        <i class="fas fa-award"></i>
                    </span>
                    العلامات التجارية
                </h1>
                <p class="hero-subtitle">استعرض أشهر العلامات التجارية المتوفرة في متجرنا</p>
            </div>
        </div>
        <div class="hero-shape"></div>
    </section>

   <!-- Brand Stats Section -->
<div class="brand-stats-section" data-aos="fade-up" data-aos-delay="700">
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-icon">
                <i class="fas fa-award"></i>
            </div>
            <div class="stat-content">
                <h4 class="stat-number" data-count="<?= $brandsCount ?>">0</h4>
                <p class="stat-label">علامة تجارية</p>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-content">
                <h4 class="stat-number" data-count="<?= $productsCount ?>">0</h4>
                <p class="stat-label">منتج متوفر</p>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h4 class="stat-number" data-count="<?= $customersCount ?>">0</h4>
                <p class="stat-label">عميل راضي</p>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-content">
                <h4 class="stat-number" data-count="<?= $customerSatisfaction ?>">0</h4>
                <p class="stat-label">% رضا العملاء</p>
            </div>
        </div>
    </div>
</div>

    <!-- CTA Section -->
    <section class="cta-section" data-aos="fade-up" data-aos-delay="800">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">هل تريد إضافة علامتك التجارية؟</h2>
                <p class="cta-subtitle">انضم إلى شركائنا واعرض منتجاتك لآلاف العملاء</p>
                <a href="cta.php" class="cta-button">
                    <i class="fas fa-handshake"></i>
                    <span>كن شريكاً معنا</span>
                </a>
            </div>
        </div>
    </section>
</main>

<style>
/* Additional styles for PHP version */
.brand-placeholder {
    width: 100%;
    height: 200px;
    background: var(--primary-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}

.brand-image {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.brand-image.loaded {
    opacity: 1;
}

/* Ensure proper image loading */
.brand-image-container {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: var(--bg-secondary);
}

.brand-image-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
    transform: translateX(-100%);
    transition: transform 0.6s ease;
}

.brand-card:hover .brand-image-container::before {
    transform: translateX(100%);
}
</style>

<script>
// Additional JavaScript for PHP version
document.addEventListener('DOMContentLoaded', function() {
    // Handle image loading for dynamically loaded brand images
    const brandImages = document.querySelectorAll('.brand-image');
    brandImages.forEach(img => {
        img.addEventListener('load', function() {
            this.classList.add('loaded');
        });
        img.addEventListener('error', function() {
            // If image fails to load, show placeholder
            const placeholder = document.createElement('div');
            placeholder.className = 'brand-placeholder';
            placeholder.innerHTML = '<i class="fas fa-tag"></i>';
            this.parentNode.replaceChild(placeholder, this);
        });
        if (img.complete) {
            img.classList.add('loaded');
        }
    });

    // Add click handlers for brand cards
    const brandCards = document.querySelectorAll('.brand-card');
    brandCards.forEach(card => {
        card.addEventListener('click', function() {
            const brandName = this.querySelector('.brand-name').textContent;
            // Uncomment to redirect:
            // window.location.href = `products.php?brand=${encodeURIComponent(brandName)}`;
            console.log(`Viewing products for: ${brandName}`);
        });
    });

    // Stat counters animation
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-count');
        let current = 0;
        const increment = Math.max(1, Math.ceil(target / 100));
        function updateCount() {
            if (current < target) {
                current += increment;
                if (current > target) current = target;
                counter.innerText = current;
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        }
        updateCount();
    });
});
</script>

<?php
require_once 'includes/footer.php';
?>