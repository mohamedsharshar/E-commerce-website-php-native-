<?php
require_once 'includes/header.php';
?>
<h1>سلة التسوق</h1>
<p>هنا يمكنك استعراض المنتجات التي أضفتها إلى سلة التسوق.</p>
<?php
require_once 'includes/footer.php';
?>
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products = [];
if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = $conn->query("SELECT id, name, price, images, description FROM products WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['qty'] = $cart[$row['id']];
        $products[] = $row;
    }
}
?>
<main class="main-content">
    <section class="section" data-aos="fade-up">
        <div class="section-header">
            <div>
                <h2 class="section-title">
                    <i class="fas fa-shopping-cart"></i>
                    سلة التسوق
                </h2>
                <p class="section-subtitle">كل المنتجات التي أضفتها للسلة في مكان واحد</p>
            </div>
        </div>
        <div class="cart-grid">
            <?php if ($products): $total = 0; foreach ($products as $product): $total += $product['price'] * $product['qty']; ?>
            <div class="cart-item" data-product-id="<?php echo $product['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                <div class="cart-item-image">
                    <?php if ($product['images']): ?>
                        <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <div style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; background: var(--bg-secondary);">
                            <i class="fas fa-image" style="font-size: 2rem; color: var(--text-muted);"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="cart-item-info">
                    <h3 class="cart-item-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="cart-item-price">
                        <span><?php echo number_format($product['price'], 2); ?> ريال</span>
                    </div>
                    <div class="cart-item-qty">
                        <button onclick="updateCartQty(<?php echo $product['id']; ?>, -1)">-</button>
                        <span><?php echo $product['qty']; ?></span>
                        <button onclick="updateCartQty(<?php echo $product['id']; ?>, 1)">+</button>
                    </div>
                    <button class="remove-from-cart-btn" onclick="removeFromCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-trash"></i> إزالة
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="cart-total">
                <span>الإجمالي:</span>
                <span><?php echo number_format($total, 2); ?> ريال</span>
                <a href="checkout.php" class="checkout-btn">إتمام الشراء <i class="fas fa-credit-card"></i></a>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--text-muted);"></i>
                    <p>لا توجد منتجات في سلة التسوق بعد.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
require_once 'includes/footer.php';
?>
<?php
// إعدادات الكوكيز للسيشن
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_name('user_session');
session_start();
include 'config.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle update quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $productId => $quantity) {
        $quantity = intval($quantity);
        if ($quantity <= 0) {
            // Remove item if quantity is zero or less
            unset($_SESSION['cart'][$productId]);
        } else {
            // Update quantity
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
            }
        }
    }
    header("Location: cart.php");
    exit();
}

// Handle remove item
if (isset($_POST['remove_item'])) {
    $productId = $_POST['remove_item'];
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
    header("Location: cart.php");
    exit();
}

// Get cart items
$cart = $_SESSION['cart'];

// Calculate total
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سلة التسوق</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f6f7fb; }
        .cart-container { max-width: 800px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 24px rgba(44,62,80,0.08); }
        table { width: 100%; }
        th, td { text-align: center; vertical-align: middle; }
        .product-name { text-align: right; }
        .quantity-input { width: 60px; }
        .empty-cart { text-align: center; padding: 40px 0; font-size: 1.2rem; color: #666; }
    </style>
</head>
<body>
<div class="cart-container">
    <h3 class="mb-4 text-center">سلة التسوق</h3>
    <?php if (empty($cart)): ?>
        <div class="empty-cart">سلة التسوق فارغة.</div>
    <?php else: ?>
    <form method="post" action="cart.php">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                    <th>حذف</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $productId => $item): ?>
                <tr>
                    <td class="product-name"><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 2) ?> ج.م</td>
                    <td>
                        <input type="number" name="quantities[<?= htmlspecialchars($productId) ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control quantity-input" />
                    </td>
                    <td><?= number_format($item['price'] * $item['quantity'], 2) ?> ج.م</td>
                    <td>
                        <button type="submit" name="remove_item" value="<?= htmlspecialchars($productId) ?>" class="btn btn-danger btn-sm">حذف</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="text-end fw-bold">الإجمالي الكلي</td>
                    <td colspan="2" class="fw-bold"><?= number_format($total, 2) ?> ج.م</td>
                </tr>
            </tbody>
        </table>
        <div class="d-flex justify-content-between">
            <button type="submit" name="update_cart" class="btn btn-primary">تحديث السلة</button>
            <a href="checkout.php" class="btn btn-success">المتابعة إلى الدفع</a>
        </div>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
