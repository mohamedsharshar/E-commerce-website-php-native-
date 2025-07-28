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
