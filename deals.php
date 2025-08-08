<?php
require_once 'includes/header.php';

// جلب العروض من قاعدة البيانات (مثلاً المنتجات الأقل من 100 ريال)
$deals = [];
$stmt = $conn->prepare('SELECT id, name, price, images, description FROM products WHERE price < 100 ORDER BY price ASC');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $deals[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>العروض الخاصة - متجرنا</title>
    <link rel="stylesheet" href="./css/deals.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/toast.css">
</head>
<body>
    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-badge" data-aos="fade-down">
                    <i class="fas fa-fire"></i>
                    <span>عروض محدودة</span>
                </div>
                <h1 class="hero-title" data-aos="fade-up" data-aos-delay="100">
                    العروض الخاصة
                </h1>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">
                    اكتشف أحدث العروض والخصومات المتوفرة في متجرنا واحصل على أفضل الأسعار
                </p>
                <div class="hero-stats" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo count($deals); ?></span>
                        <span class="stat-label">منتج متاح</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-number">70%</span>
                        <span class="stat-label">خصم يصل إلى</span>
                    </div>
                </div>
            </div>
            <div class="hero-background">
                <div class="hero-shape hero-shape-1"></div>
                <div class="hero-shape hero-shape-2"></div>
                <div class="hero-shape hero-shape-3"></div>
            </div>
        </section>

        <!-- Filters Section -->
        <section class="filters-section">
            <div class="container">
                <div class="filters-bar" data-aos="fade-up">
                    <div class="filters-left">
                        <button class="filter-btn active" data-filter="all">
                            <i class="fas fa-th-large"></i>
                            جميع المنتجات
                        </button>
                        <button class="filter-btn" data-filter="electronics">
                            <i class="fas fa-laptop"></i>
                            إلكترونيات
                        </button>
                        <button class="filter-btn" data-filter="fashion">
                            <i class="fas fa-tshirt"></i>
                            أزياء
                        </button>
                        <button class="filter-btn" data-filter="home">
                            <i class="fas fa-home"></i>
                            منزل
                        </button>
                    </div>
                    <div class="filters-right">
                        <div class="sort-dropdown">
                            <button class="sort-btn">
                                <i class="fas fa-sort"></i>
                                ترتيب حسب
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="sort-menu">
                                <a href="#" data-sort="price-low">السعر: من الأقل للأعلى</a>
                                <a href="#" data-sort="price-high">السعر: من الأعلى للأقل</a>
                                <a href="#" data-sort="newest">الأحدث</a>
                                <a href="#" data-sort="popular">الأكثر شعبية</a>
                            </div>
                        </div>
                        <div class="view-toggle">
                            <button class="view-btn active" data-view="grid">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button class="view-btn" data-view="list">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section class="products-section">
            <div class="container">
                <div class="products-grid" id="productsGrid">
                    <?php foreach ($deals as $index => $deal): ?>
                    <div class="product-card" 
                         data-product-id="<?php echo $deal['id']; ?>" 
                         data-aos="fade-up" 
                         data-aos-delay="<?php echo ($index % 4) * 100; ?>">
                        
                        <div class="product-image-container">
                            <?php if ($deal['images']): ?>
                                <img src="./admin/uploads/products/<?php echo htmlspecialchars($deal['images']); ?>" 
                                     alt="<?php echo htmlspecialchars($deal['name']); ?>" 
                                     class="product-image"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="product-placeholder">
                                    <i class="fas fa-image"></i>
                                    <span>لا توجد صورة</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-badges">
                                <span class="badge badge-special">عرض خاص</span>
                                <span class="badge badge-discount">
                                    <?php echo round((1 - ($deal['price'] / ($deal['price'] * 1.4))) * 100); ?>%-
                                </span>
                            </div>
                            
                            <div class="product-overlay">
                                <button class="overlay-btn" title="عرض سريع" onclick="quickView(<?php echo $deal['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="overlay-btn wishlist-btn" title="أضف للمفضلة" onclick="toggleWishlist(<?php echo $deal['id']; ?>)">
                                    <i class="far fa-heart"></i>
                                </button>
                                <button class="overlay-btn" title="أضف للمقارنة" onclick="toggleComparison(<?php echo $deal['id']; ?>)">
                                    <i class="fas fa-balance-scale"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="product-info">
                            <div class="product-category">إلكترونيات</div>
                            <h3 class="product-title"><?php echo htmlspecialchars($deal['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($deal['description'], 0, 80) . '...'); ?></p>
                            
                            <div class="product-rating">
                                <div class="stars">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= 4 ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="rating-text">(<?php echo rand(50, 300); ?> تقييم)</span>
                            </div>
                            
                            <div class="product-price">
                                <span class="current-price"><?php echo number_format($deal['price'], 2); ?> ريال</span>
                                <span class="original-price"><?php echo number_format($deal['price'] * 1.4, 2); ?> ريال</span>
                            </div>
                            
                            <form method="post" action="add_to_cart.php" class="d-inline">
                                <input type="hidden" name="product_id" value="<?php echo (int)$deal['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                                <button type="submit" class="add-to-cart-btn">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>أضف للسلة</span>
                                    <div class="btn-loader">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($deals)): ?>
                <div class="empty-state" data-aos="fade-up">
                    <div class="empty-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3>لا توجد عروض متاحة حالياً</h3>
                    <p>نعمل على إضافة عروض جديدة قريباً</p>
                    <a href="products.php" class="btn btn-primary">تصفح جميع المنتجات</a>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="newsletter-section">
            <div class="container">
                <div class="newsletter-card" data-aos="fade-up">
                    <div class="newsletter-content">
                        <div class="newsletter-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>اشترك في النشرة الإخبارية</h3>
                        <p>احصل على أحدث العروض والخصومات مباشرة في بريدك الإلكتروني</p>
                    </div>
                    <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                        <div class="form-group">
                            <input type="email" placeholder="أدخل بريدك الإلكتروني" required>
                            <button type="submit">
                                <i class="fas fa-paper-plane"></i>
                                اشتراك
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- Toast Notifications -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>جاري التحميل...</p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="./js/deals.js"></script>
    <script src="./js/cart-toast.js"></script>
    <script>
        // إظهار رسائل النجاح والخطأ
        <?php if (isset($_SESSION['cart_success'])): ?>
            showCartToast('<?php echo addslashes($_SESSION['cart_success']); ?>', 'success');
            <?php unset($_SESSION['cart_success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['cart_error'])): ?>
            showCartToast('<?php echo addslashes($_SESSION['cart_error']); ?>', 'error');
            <?php unset($_SESSION['cart_error']); ?>
        <?php endif; ?>
    </script>
</body>
</html>

<?php require_once 'includes/footer.php'; ?>