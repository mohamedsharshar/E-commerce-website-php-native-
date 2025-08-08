<?php
require_once 'includes/header.php';

// جلب المنتجات من قاعدة البيانات
$products = [];
$stmt = $conn->prepare('SELECT id, name, price, images, description FROM products ORDER BY id DESC');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع المنتجات - باي زون</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="./css/products.css">
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/toast.css">
    <style>
        body {
            background: var(--primary-gradient);
            min-height: 100vh;
        }
    </style>
</head>

<body>
    
    <main class="main-content">
        <!-- Filter Section -->
        <section class="filter-section">
            <div class="container">
                <div class="filter-header">
                    <h1 class="page-title">
                        <i class="fas fa-box-open"></i>
                        جميع المنتجات
                    </h1>
                    <div class="filter-controls">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="ابحث عن المنتجات...">
                            <i class="fas fa-search"></i>
                        </div>
                        <select id="sortSelect" class="sort-select">
                            <option value="default">ترتيب افتراضي</option>
                            <option value="price-low">السعر: من الأقل للأعلى</option>
                            <option value="price-high">السعر: من الأعلى للأقل</option>
                            <option value="name">الاسم: أ-ي</option>
                        </select>
                        <div class="view-toggle">
                            <button class="view-btn active" data-view="grid">
                                <i class="fas fa-th"></i>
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
                    <?php foreach ($products as $index => $product): ?>
                        <div class="product-card"
                            data-product-id="<?php echo $product['id']; ?>"
                            data-aos="fade-up"
                            data-aos-delay="<?php echo ($index % 8) * 100; ?>">

                            <div class="product-image-container">
                                <?php if ($product['images']): ?>
                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                        class="product-image"
                                        loading="lazy">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="fas fa-image"></i>
                                        <span>لا توجد صورة</span>
                                    </div>
                                <?php endif; ?>

                                <div class="product-badge">جديد</div>

                                <div class="product-overlay">
                                    <button class="overlay-btn quick-view"
                                        data-product-id="<?php echo $product['id']; ?>"
                                        title="عرض سريع">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="overlay-btn wishlist-btn"
                                        data-product-id="<?php echo $product['id']; ?>"
                                        title="أضف للمفضلة">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="overlay-btn compare-btn"
                                        data-product-id="<?php echo $product['id']; ?>"
                                        title="أضف للمقارنة">
                                        <i class="fas fa-balance-scale"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="product-info">
                                <div class="product-category">إلكترونيات</div>
                                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>

                                <div class="product-rating">
                                    <div class="stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= 4 ? 'active' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="rating-text">(<?php echo rand(50, 300); ?> تقييم)</span>
                                </div>

                                <div class="product-price">
                                    <span class="current-price"><?php echo number_format($product['price'], 2); ?> ريال</span>
                                    <?php if (rand(0, 1)): ?>
                                        <span class="old-price"><?php echo number_format($product['price'] * 1.2, 2); ?> ريال</span>
                                        <span class="discount-badge">خصم 20%</span>
                                    <?php endif; ?>
                                </div>

                                <div class="product-actions">
                                    <form method="post" action="add_to_cart.php" class="d-inline">
                                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                                        <button type="submit" class="btn add-to-cart-btn">
                                            <i class="fas fa-cart-plus"></i>
                                            <span>أضف للسلة</span>
                                        </button>
                                    </form>

                                    <button class="buy-now-btn" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-bolt"></i>
                                        اشتري الآن
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Load More Button -->
                <div class="load-more-section">
                    <button class="load-more-btn">
                        <i class="fas fa-plus"></i>
                        تحميل المزيد
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Quick View Modal -->
    <div class="modal-overlay" id="quickViewModal">
        <div class="modal-content">
            <button class="modal-close">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-body">
                <!-- Modal content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="toast-container" id="toastContainer"></div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="./js/cart-toast.js"></script>
    <script>
        // تهيئة AOS
        AOS.init();
        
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