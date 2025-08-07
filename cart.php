<?php
require_once 'includes/header.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Redirect to checkout if cart has items and not coming from checkout
if (!empty($_SESSION['cart']) && !isset($_GET['from']) && basename($_SERVER['HTTP_REFERER'] ?? '') !== 'checkout.php') {
    header("Location: checkout.php");
    exit();
}

// Handle update quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $productId => $quantity) {
        $quantity = intval($quantity);
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
            }
        }
    }
    header("Location: cart.php?from=cart");
    exit();
}

// Handle remove item
if (isset($_POST['remove_item'])) {
    $productId = $_POST['remove_item'];
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
    header("Location: cart.php?from=cart");
    exit();
}

// Get cart items
$cart = $_SESSION['cart'];

// Calculate totals
$subtotal = 0;
$tax = 0;
$shipping = 50; // Fixed shipping rate
$total = 0;

foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Calculate tax (14% VAT)
$tax = $subtotal * 0.14;
$total = $subtotal + $tax + $shipping;

// Store totals in session for checkout
$_SESSION['cart_totals'] = [
    'subtotal' => $subtotal,
    'tax' => $tax,
    'shipping' => $shipping,
    'total' => $total
];
?>
<?php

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



<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سلة التسوق</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/cart.css">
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
                    <td colspan="3" class="text-end">المجموع الفرعي</td>
                    <td colspan="2"><?= number_format($subtotal, 2) ?> ج.م</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">الضريبة (14%)</td>
                    <td colspan="2"><?= number_format($tax, 2) ?> ج.م</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">الشحن</td>
                    <td colspan="2"><?= number_format($shipping, 2) ?> ج.م</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end fw-bold">الإجمالي الكلي</td>
                    <td colspan="2" class="fw-bold text-success"><?= number_format($total, 2) ?> ج.م</td>
                </tr>
            </tbody>
        </table>
        <div class="d-flex justify-content-between">
            <button type="submit" name="update_cart" class="btn btn-primary">تحديث السلة</button>
            <a href="checkout.php" class="btn btn-success btn-lg">المتابعة إلى الدفع</a>
        </div>
    </form>
    <?php endif; ?>
</div>


<?php
require_once 'includes/footer.php';
?>
</body>
</html>
