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
session_name('admin_session');
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

require_once '../config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order = null;
if ($id > 0) {
    // استعلام لجلب بيانات الطلب من جدول orders
    $sql = "SELECT * FROM orders WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المنتج</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F8FAFC; font-family: 'Cairo', sans-serif; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); padding: 32px; }
        .product-img { width: 260px; height: 260px; object-fit: cover; border-radius: 12px; border: 1px solid #eee; background: #f7f7f7; }
        .product-title { font-size: 2rem; font-weight: 700; color: #146EB4; margin-bottom: 10px; }
        .product-meta { color: #565959; font-size: 1rem; margin-bottom: 10px; }
        .product-price { font-size: 1.5rem; color: #B12704; font-weight: 700; margin-bottom: 10px; }
        .product-desc { font-size: 1.1rem; color: #232F3E; margin-bottom: 20px; line-height: 1.7; }
        .badge { font-size: 1rem; margin-left: 8px; }
        .back-btn { margin-bottom: 25px; }
        body.dark-mode {
            background: #111827 !important;
            color: #fff !important;
        }
        body.dark-mode .container {
            background: #23272f !important;
            color: #e2e8f0 !important;
            box-shadow: 0 4px 16px rgba(0,0,0,0.25) !important;
        }
        body.dark-mode .product-title {
            color: #1DD1A1 !important;
        }
        body.dark-mode .product-meta {
            color: #b5b5b5 !important;
        }
        body.dark-mode .product-price {
            color: #10B981 !important;
        }
        body.dark-mode .product-desc {
            color: #e2e8f0 !important;
        }
        body.dark-mode .badge.bg-primary {
            background: #1DD1A1 !important;
            color: #fff !important;
        }
        body.dark-mode .badge.bg-info {
            background: #8B5CF6 !important;
            color: #fff !important;
        }
        body.dark-mode .badge.bg-success {
            background: #10B981 !important;
            color: #fff !important;
        }
        body.dark-mode .btn-secondary {
            background: #374151 !important;
            color: #fff !important;
            border: none !important;
        }
        body.dark-mode .alert-danger {
            background: #2d3748 !important;
            color: #fff !important;
            border: none !important;
        }
    </style>
</head>
<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<div class="content">
    <div class="container">
        <a href="orders.php" class="btn btn-secondary back-btn">&larr; رجوع للطلبات</a>

        <?php if ($order): ?>
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="title">الطلب رقم: <?php echo $order['id']; ?></div>
                    <div class="meta">
                        <span class="badge bg-primary">العميل: <?php echo htmlspecialchars($order['user_id']); ?></span>
                        <span class="badge bg-info text-dark">الحالة: <?php echo htmlspecialchars($order['status']); ?></span>
                    </div>
                    <div class="desc"><strong>المنتج:</strong> <?php echo htmlspecialchars($order['product_name']); ?></div>
                    <div class="meta">الكمية: <?php echo intval($order['quantity']); ?></div>
                    <div class="price">السعر للوحدة: <?php echo number_format($order['price'], 2); ?> ج.م</div>
                    <div class="price">الإجمالي: <?php echo number_format($order['total'], 2); ?> ج.م</div>
                    <div class="text-muted">تاريخ الطلب: <?php echo htmlspecialchars($order['order_date']); ?></div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">الطلب غير موجود أو تم حذفه.</div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html> 