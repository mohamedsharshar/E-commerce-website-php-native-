<?php
require_once 'config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// معالجة حذف منتج من السلة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $remove_id = intval($_POST['remove_item']);
    $delete_query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    if ($delete_stmt) {
        $delete_stmt->bind_param("ii", $remove_id, $user_id);
        if ($delete_stmt->execute()) {
            $_SESSION['cart_success'] = 'تم حذف المنتج من السلة بنجاح';
        } else {
            $_SESSION['cart_error'] = 'خطأ في حذف المنتج';
        }
        $delete_stmt->close();
    }
    header('Location: cart.php');
    exit();
}

// معالجة تحديث الكميات
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart']) && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $cart_id => $quantity) {
        $cart_id = intval($cart_id);
        $quantity = intval($quantity);
        
        if ($quantity <= 0) {
            // حذف المنتج إذا كانت الكمية صفر أو أقل
            $delete_query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
            $delete_stmt = $conn->prepare($delete_query);
            if ($delete_stmt) {
                $delete_stmt->bind_param("ii", $cart_id, $user_id);
                $delete_stmt->execute();
                $delete_stmt->close();
            }
        } else {
            // تحديث الكمية
            $update_query = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ? AND user_id = ?";
            $update_stmt = $conn->prepare($update_query);
            if ($update_stmt) {
                $update_stmt->bind_param("iii", $quantity, $cart_id, $user_id);
                $update_stmt->execute();
                $update_stmt->close();
            }
        }
    }
    $_SESSION['cart_success'] = 'تم تحديث السلة بنجاح';
    header('Location: cart.php');
    exit();
}

// جلب محتويات السلة من قاعدة البيانات
$cart_query = "
    SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.images, p.quantity as stock_quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
";

$cart_stmt = $conn->prepare($cart_query);
$cart_items = [];
$subtotal = 0;

if ($cart_stmt) {
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $cart_result = $cart_stmt->get_result();
    
    while ($item = $cart_result->fetch_assoc()) {
        $cart_items[] = $item;
        $subtotal += $item['price'] * $item['quantity'];
    }
    $cart_stmt->close();
}

$shipping = 50;
$tax = $subtotal * 0.14;
$total = $subtotal + $tax + $shipping;

$_SESSION['cart_totals'] = [
    'subtotal' => $subtotal,
    'tax' => $tax,
    'shipping' => $shipping,
    'total' => $total
];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>سلة التسوق - باي زون</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/toast.css">
    <link rel="stylesheet" href="./css/cart.css">
    <style>
       
    </style>
</head>

<body>
    <?php require_once 'includes/header.php'; ?>

    <div class="cart-container container py-4">
        <div class="cart-header">
            <h1 class="page-title">
                <i class="fas fa-shopping-cart"></i>
                سلة التسوق
            </h1>
            <p class="page-subtitle">مراجعة المنتجات المختارة</p>
        </div>

        <!-- رسائل النجاح والخطأ -->
        <?php if (isset($_SESSION['cart_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($_SESSION['cart_success']); unset($_SESSION['cart_success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['cart_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($_SESSION['cart_error']); unset($_SESSION['cart_error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>سلة التسوق فارغة</h3>
                <p>لم تقم بإضافة أي منتجات إلى السلة بعد</p>
                <a href="products.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i>
                    تسوق الآن
                </a>
            </div>
        <?php else: ?>
            <form method="post" action="cart.php" class="cart-form">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <?php if ($item['images']): ?>
                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($item['images']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="item-details">
                                <h4 class="item-name"><?php echo htmlspecialchars($item['name']); ?></h4>
                                <div class="item-price"><?php echo number_format($item['price'], 2); ?> ج.م</div>
                            </div>
                            
                            <div class="item-quantity">
                                <label>الكمية:</label>
                                <input type="number" name="quantities[<?php echo $item['cart_id']; ?>]" 
                                       value="<?php echo $item['quantity']; ?>" min="1" 
                                       max="<?php echo $item['stock_quantity']; ?>" class="form-control">
                                <small class="text-muted">المتوفر: <?php echo $item['stock_quantity']; ?></small>
                            </div>
                            
                            <div class="item-total">
                                <strong><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ج.م</strong>
                            </div>
                            
                            <div class="item-actions">
                                <button type="submit" name="remove_item" value="<?php echo $item['cart_id']; ?>" 
                                        class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                    <i class="fas fa-trash"></i>
                                    حذف
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <div class="summary-item">
                        <span>المجموع الفرعي:</span>
                        <span><?php echo number_format($subtotal, 2); ?> ج.م</span>
                    </div>
                    <div class="summary-item">
                        <span>الضريبة (14%):</span>
                        <span><?php echo number_format($tax, 2); ?> ج.م</span>
                    </div>
                    <div class="summary-item">
                        <span>الشحن:</span>
                        <span><?php echo number_format($shipping, 2); ?> ج.م</span>
                    </div>
                    <div class="summary-item total">
                        <span>الإجمالي الكلي:</span>
                        <span><?php echo number_format($total, 2); ?> ج.م</span>
                    </div>
                </div>

                <div class="cart-actions">
                    <button type="submit" name="update_cart" class="btn btn-secondary">
                        <i class="fas fa-sync-alt"></i>
                        تحديث السلة
                    </button>
                    <a href="checkout.php" class="btn btn-success btn-lg">
                        <i class="fas fa-credit-card"></i>
                        المتابعة إلى الدفع
                    </a>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <?php require_once 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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