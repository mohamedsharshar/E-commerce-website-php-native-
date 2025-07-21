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
include '../config.php';

$order_id = $_GET['order_id'] ?? 0;

if (!$order_id) {
    echo '<div class="alert alert-danger">رقم الطلب غير صحيح</div>';
    exit;
}

// الحصول على تفاصيل الطلب
$order_query = "SELECT o.*, u.name as customer_name, u.email, u.phone 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    echo '<div class="alert alert-danger">الطلب غير موجود</div>';
    exit;
}

// الحصول على عناصر الطلب
$items_query = "SELECT oi.*, p.name as product_name, p.image 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);
?>

<div class="order-details">
    <!-- معلومات الطلب الأساسية -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> معلومات الطلب</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>رقم الطلب:</strong></td>
                            <td>#<?= $order['id'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>تاريخ الطلب:</strong></td>
                            <td><?= $order['order_date'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>الحالة:</strong></td>
                            <td>
                                <?php
                                $status_class = '';
                                switch($order['status']) {
                                    case 'تم التسليم': $status_class = 'bg-success'; break;
                                    case 'قيد التحضير': $status_class = 'bg-warning'; break;
                                    case 'ملغي': $status_class = 'bg-danger'; break;
                                    default: $status_class = 'bg-secondary';
                                }
                                ?>
                                <span class="badge <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>الإجمالي:</strong></td>
                            <td class="text-success fw-bold"><?= number_format($order['total'], 2) ?> ج.م</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-user"></i> معلومات العميل</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>الاسم:</strong></td>
                            <td><?= htmlspecialchars($order['customer_name'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td><strong>البريد الإلكتروني:</strong></td>
                            <td><?= htmlspecialchars($order['email'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td><strong>الهاتف:</strong></td>
                            <td><?= htmlspecialchars($order['phone'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td><strong>العنوان:</strong></td>
                            <td><?= htmlspecialchars($order['address'] ?? '-') ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- عناصر الطلب -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0"><i class="fas fa-shopping-cart"></i> عناصر الطلب</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $subtotal = 0;
                        while($item = mysqli_fetch_assoc($items_result)): 
                            $item_total = $item['quantity'] * $item['price'];
                            $subtotal += $item_total;
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if($item['image']): ?>
                                    <img src="../uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                         class="me-2" style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px;">
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($item['product_name']) ?></span>
                                </div>
                            </td>
                            <td><span class="badge bg-primary"><?= $item['quantity'] ?></span></td>
                            <td><?= number_format($item['price'], 2) ?> ج.م</td>
                            <td class="text-success fw-bold"><?= number_format($item_total, 2) ?> ج.م</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <th colspan="3" class="text-end">الإجمالي الفرعي:</th>
                            <th class="text-success"><?= number_format($subtotal, 2) ?> ج.م</th>
                        </tr>
                        <tr class="table-light">
                            <th colspan="3" class="text-end">الضرائب والرسوم:</th>
                            <th class="text-info"><?= number_format($order['total'] - $subtotal, 2) ?> ج.م</th>
                        </tr>
                        <tr class="table-success">
                            <th colspan="3" class="text-end">الإجمالي النهائي:</th>
                            <th class="text-success"><?= number_format($order['total'], 2) ?> ج.م</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- ملاحظات إضافية -->
    <?php if($order['notes']): ?>
    <div class="card mt-3">
        <div class="card-header">
            <h6 class="mb-0"><i class="fas fa-sticky-note"></i> ملاحظات</h6>
        </div>
        <div class="card-body">
            <p class="mb-0"><?= htmlspecialchars($order['notes']) ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.order-details .card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border-radius: 8px;
}

.order-details .table td {
    padding: 8px 12px;
}

.order-details .badge {
    font-size: 0.85em;
}
</style>

