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
<main class="main-content">
    <section class="section" data-aos="fade-up">
        <div class="section-header">
            <div>
                <h2 class="section-title">
                    <i class="fas fa-fire"></i>
                    العروض الخاصة
                </h2>
                <p class="section-subtitle">اكتشف أحدث العروض والخصومات المتوفرة في متجرنا</p>
            </div>
        </div>
        <div class="products-grid">
            <?php foreach ($deals as $deal): ?>
            <div class="product-card" data-product-id="<?php echo $deal['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                <div class="product-image-container">
                    <?php if ($deal['images']): ?>
                        <img src="./admin/uploads/products/<?php echo htmlspecialchars($deal['images']); ?>" alt="<?php echo htmlspecialchars($deal['name']); ?>" class="product-image">
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--bg-secondary);">
                            <i class="fas fa-image" style="font-size: 3rem; color: var(--text-muted);"></i>
                        </div>
                    <?php endif; ?>
                    <div class="product-badge">عرض خاص</div>
                    <div class="product-overlay">
                        <button class="overlay-btn" title="عرض سريع">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="overlay-btn" title="أضف للمفضلة" onclick="toggleWishlist(<?php echo $deal['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="overlay-btn" title="أضف للمقارنة" onclick="toggleComparison(<?php echo $deal['id']; ?>)">
                            <i class="fas fa-balance-scale"></i>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($deal['name']); ?></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <span class="rating-text">(<?php echo rand(50, 300); ?> تقييم)</span>
                    </div>
                    <div class="product-price">
                        <span class="current-price"><?php echo number_format($deal['price'], 2); ?> ريال</span>
                        <span class="original-price"><?php echo number_format($deal['price'] * 1.4, 2); ?> ريال</span>
                        <span class="discount-badge">خصم</span>
                    </div>
                    <button class="add-to-cart-btn" onclick="addToCart(<?php echo $deal['id']; ?>)">
                        <i class="fas fa-cart-plus"></i>
                        <span>أضف للسلة</span>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php
require_once 'includes/footer.php';
?>
