<?php
require_once 'includes/header.php';
?>
<h1>المقارنة</h1>
<p>هذه صفحة المقارنة حيث يمكن للمستخدمين مقارنة المنتجات المختلفة.</p>
<?php
require_once 'includes/footer.php';
?>
<?php
require_once 'includes/header.php';
// Comparison IDs from localStorage (JS) or session (PHP fallback)
$comparison = isset($_SESSION['comparison']) ? $_SESSION['comparison'] : [];
$products = [];
if (!empty($comparison)) {
    $ids = implode(',', array_map('intval', $comparison));
    $result = $conn->query("SELECT id, name, price, images, description FROM products WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<main class="main-content">
    <section class="section" data-aos="fade-up">
        <div class="section-header">
            <div>
                <h2 class="section-title">
                    <i class="fas fa-balance-scale"></i>
                    مقارنة المنتجات
                </h2>
                <p class="section-subtitle">قارن بين المنتجات التي اخترتها بسهولة</p>
            </div>
        </div>
        <div class="products-grid compare-grid">
            <?php if ($products): foreach ($products as $product): ?>
            <div class="product-card" data-product-id="<?php echo $product['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                <div class="product-image-container">
                    <?php if ($product['images']): ?>
                        <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--bg-secondary);">
                            <i class="fas fa-image" style="font-size: 3rem; color: var(--text-muted);"></i>
                        </div>
                    <?php endif; ?>
                    <div class="product-overlay">
                        <button class="overlay-btn" title="عرض سريع">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="overlay-btn" title="أضف للمفضلة" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="overlay-btn active" title="إزالة من المقارنة" onclick="toggleComparison(<?php echo $product['id']; ?>)">
                            <i class="fas fa-balance-scale"></i>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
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
                        <span class="current-price"><?php echo number_format($product['price'], 2); ?> ريال</span>
                    </div>
                    <button class="add-to-cart-btn" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-cart-plus"></i>
                        <span>أضف للسلة</span>
                    </button>
                </div>
            </div>
            <?php endforeach; else: ?>
                <div class="empty-state">
                    <i class="fas fa-balance-scale" style="font-size: 4rem; color: var(--text-muted);"></i>
                    <p>لا توجد منتجات في قائمة المقارنة بعد.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
require_once 'includes/footer.php';
?>
