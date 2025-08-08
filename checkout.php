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

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$user_id = intval($_SESSION['user_id']);

// جلب بيانات المستخدم من قاعدة البيانات
$user_res = mysqli_query($conn, "SELECT name, email, phone FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_res);
$customer_name = $user['name'];
$email = $user['email'];
$phone = $user['phone'] ?? '';

// جلب بيانات السلة من قاعدة البيانات
$cart_query = "
    SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.images
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
";

$cart_stmt = $conn->prepare($cart_query);
$cart = [];

if ($cart_stmt) {
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $cart_result = $cart_stmt->get_result();
    
    while ($item = $cart_result->fetch_assoc()) {
        $cart[] = $item;
    }
    $cart_stmt->close();
}

// التحقق من أن السلة ليست فارغة
if (empty($cart)) {
    header('Location: cart.php');
    exit();
}

// حساب الإجمالي الأصلي
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$coupon_code = '';
$coupon_error = '';
$coupon_success = '';
$discount_value = 0;
$discount_type = '';
$coupon_id = null;
$final_total = $total;

if (isset($_POST['apply_coupon'])) {
    $coupon_code = trim($_POST['coupon_code']);
    $today = date('Y-m-d');
    $sql = "SELECT * FROM coupons WHERE code='$coupon_code' AND status=1 AND (expiry_date IS NULL OR expiry_date >= '$today') AND (max_uses IS NULL OR uses < max_uses) LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($res)) {
        $coupon_id = $row['id'];
        // تحقق من الاستخدام السابق
        $check = mysqli_query($conn, "SELECT id FROM coupon_user WHERE coupon_id=$coupon_id AND user_id=$user_id");
        if (mysqli_num_rows($check) > 0) {
            $coupon_error = "لقد استخدمت هذا الكوبون من قبل!";
            $final_total = $total;
        } else {
            $discount_type = $row['discount_type'];
            $discount_value = $row['discount_value'];
            if ($discount_type === 'percentage') {
                $discount = ($total * $discount_value) / 100;
            } else {
                $discount = $discount_value;
            }
            if ($discount > $total) $discount = $total;
            $final_total = $total - $discount;
            $coupon_success = "تم تطبيق الكوبون بنجاح!";
        }
    } else {
        $coupon_error = "الكوبون غير صالح أو انتهى أو تم استخدامه بالكامل.";
        $final_total = $total;
    }
} elseif (isset($_POST['pay_now'])) {
    $coupon_code = trim($_POST['coupon_code']);
    $today = date('Y-m-d');
    $sql = "SELECT * FROM coupons WHERE code='$coupon_code' AND status=1 AND (expiry_date IS NULL OR expiry_date >= '$today') AND (max_uses IS NULL OR uses < max_uses) LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($res)) {
        $coupon_id = $row['id'];
        // تحقق من الاستخدام السابق
        $check = mysqli_query($conn, "SELECT id FROM coupon_user WHERE coupon_id=$coupon_id AND user_id=$user_id");
        if (mysqli_num_rows($check) > 0) {
            $final_total = $total;
            $coupon_error = "لقد استخدمت هذا الكوبون من قبل!";
        } else {
            $discount_type = $row['discount_type'];
            $discount_value = $row['discount_value'];
            if ($discount_type === 'percentage') {
                $discount = ($total * $discount_value) / 100;
            } else {
                $discount = $discount_value;
            }
            if ($discount > $total) $discount = $total;
            $final_total = $total - $discount;
            // زيادة عدد الاستخدامات
            mysqli_query($conn, "UPDATE coupons SET uses = uses + 1 WHERE id=$coupon_id");
            // تسجيل الاستخدام في جدول coupon_user
            mysqli_query($conn, "INSERT INTO coupon_user (coupon_id, user_id) VALUES ($coupon_id, $user_id)");
        }
    } else {
        $final_total = $total;
    }
    // ========== Paymob Integration ==========
    $api_key = "ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TVRBMU5UZzJOaXdpYm1GdFpTSTZJbWx1YVhScFlXd2lmUS5LVXFra2FmdTBrWU5VRDhWTFJVZ2s2TWlLNWp6QzU4bWxhcnFtdmcwd2xKTnp5Y3dCeXg2UU44NjJGZWtUZWlIczk4TWRDUE5GNVpGZ1hVY3Z0SG5jZw==";
    $integration_id = 5166408;
    $iframe_id = 934868;
    $amount_cents = intval($final_total * 100);
    // [1] Token
    $auth_response = file_get_contents('https://accept.paymob.com/api/auth/tokens', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json",
            'content' => json_encode(['api_key' => $api_key])
        ]
    ]));
    $auth = json_decode($auth_response, true);
    $token = $auth['token'];
    // [2] Order
    $items = [];
    foreach ($cart as $item) {
        $items[] = [
            "name" => $item['name'],
            "amount_cents" => intval($item['price'] * 100),
            "quantity" => $item['quantity']
        ];
    }
    $order_data = [
        "auth_token" => $token,
        "delivery_needed" => false,
        "amount_cents" => $amount_cents,
        "currency" => "EGP",
        "items" => $items
    ];
    $order_response = file_get_contents('https://accept.paymob.com/api/ecommerce/orders', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json",
            'content' => json_encode($order_data)
        ]
    ]));
    $order = json_decode($order_response, true);
    $order_id = $order['id'];
    // [3] Payment Key
    $billing_data = [
        "apartment" => "803",
        "email" => $email,
        "floor" => "5",
        "first_name" => $customer_name,
        "street" => "Fake Street",
        "building" => "1234",
        "phone_number" => $phone,
        "shipping_method" => "PKG",
        "postal_code" => "11311",
        "city" => "Cairo",
        "country" => "EG",
        "last_name" => "SharShar",
        "state" => "Cairo"
    ];
    $payment_key_data = [
        "auth_token" => $token,
        "amount_cents" => $amount_cents,
        "expiration" => 3600,
        "order_id" => $order_id,
        "billing_data" => $billing_data,
        "currency" => "EGP",
        "integration_id" => $integration_id
    ];
    $payment_key_response = file_get_contents('https://accept.paymob.com/api/acceptance/payment_keys', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json",
            'content' => json_encode($payment_key_data)
        ]
    ]));
    $payment = json_decode($payment_key_response, true);
    $payment_token = $payment['token'];
    // [4] Redirect
    $redirect_url = "https://accept.paymob.com/api/acceptance/iframes/$iframe_id?payment_token=$payment_token";
    header("Location: $redirect_url");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الدفع - باي زون</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/toast.css">
    <style>
        body { 
            background: #f6f7fb; 
            font-family: 'Cairo', sans-serif;
        }
        .checkout-card { 
            max-width: 600px; 
            margin: 40px auto; 
            border-radius: 16px; 
            box-shadow: 0 4px 24px rgba(44,62,80,0.08); 
            background: #fff; 
            padding: 32px; 
        }
        .order-summary { 
            background: #f8fafc; 
            border-radius: 12px; 
            padding: 18px 20px; 
            margin-bottom: 18px; 
        }
        .order-summary h5 { 
            color: #1DD1A1; 
            font-weight: 700; 
        }
        .order-summary .row { 
            margin-bottom: 8px; 
        }
        .coupon-form { 
            margin-bottom: 18px; 
        }
        .final-total { 
            font-size: 1.3rem; 
            font-weight: bold; 
            color: #3B82F6; 
        }
        .cart-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 60px;
            height: 60px;
            margin-left: 15px;
            border-radius: 8px;
            overflow: hidden;
        }
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .item-details {
            flex: 1;
        }
        .item-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .item-price {
            color: #666;
            font-size: 0.9rem;
        }
        .item-quantity {
            color: #999;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
<div class="checkout-card">
    <h4 class="mb-4 text-center">
        <i class="fas fa-credit-card"></i>
        ملخص الطلب
    </h4>
    <div class="order-summary">
        <?php foreach($cart as $item): ?>
            <div class="cart-item">
                <div class="item-image">
                    <?php if ($item['images']): ?>
                        <img src="./admin/uploads/products/<?php echo htmlspecialchars($item['images']); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <?php else: ?>
                        <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-image" style="color:#ccc;"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="item-details">
                    <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                    <div class="item-price"><?= number_format($item['price'], 2) ?> ج.م</div>
                    <div class="item-quantity">الكمية: <?= $item['quantity'] ?></div>
                </div>
                <div class="item-total">
                    <strong><?= number_format($item['price'] * $item['quantity'], 2) ?> ج.م</strong>
                </div>
            </div>
        <?php endforeach; ?>
        <hr>
        <div class="row">
            <div class="col-7">الإجمالي</div>
            <div class="col-5 text-end"><?= number_format($total, 2) ?> ج.م</div>
        </div>
        <?php if($discount_value > 0): ?>
        <div class="row">
            <div class="col-7 text-success">الخصم (<?= $discount_type === 'percentage' ? $discount_value.'%' : number_format($discount_value,2).' ج.م' ?>)</div>
            <div class="col-5 text-end text-success">-<?= number_format($total - $final_total, 2) ?> ج.م</div>
        </div>
        <?php endif; ?>
        <div class="row mt-2">
            <div class="col-7 final-total">المجموع بعد الخصم</div>
            <div class="col-5 text-end final-total"><?= number_format($final_total, 2) ?> ج.م</div>
        </div>
    </div>
    <form method="post" class="coupon-form d-flex gap-2">
        <input type="text" name="coupon_code" class="form-control" placeholder="ادخل كود الكوبون" value="<?= htmlspecialchars($coupon_code) ?>">
        <button type="submit" name="apply_coupon" class="btn btn-outline-primary">تطبيق</button>
    </form>
    <?php if($coupon_error): ?><div class="alert alert-danger py-2"> <?= $coupon_error ?> </div><?php endif; ?>
    <?php if($coupon_success): ?><div class="alert alert-success py-2"> <?= $coupon_success ?> </div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="coupon_code" value="<?= htmlspecialchars($coupon_code) ?>">
        <button type="submit" name="pay_now" class="btn btn-success w-100 mt-3" style="font-size:1.1rem;">
            <i class="fas fa-credit-card"></i>
            الدفع الآن
        </button>
    </form>
</div>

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
