<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
    header('Location: login.php');
    exit();
}
require_once '../config.php';
require_once '../vendor/autoload.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات</title>
    <link rel="stylesheet" href="./css/orders.css">
  
</head>

<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>

    <div class="content">
        <?php
        $page_title = 'الطلبات';
        $breadcrumb = [
            ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
            ['title' => 'الطلبات', 'url' => 'orders.php']
        ];
        ?>
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5><?php echo $page_title; ?></h5>
                    <small>
                        <?php
                        foreach ($breadcrumb as $i => $item) {
                            if ($i > 0) echo ' &gt; ';
                            if (!empty($item['url']) && $i < count($breadcrumb) - 1) {
                                echo '<a href="' . $item['url'] . '" style="color: var(--primary-color); text-decoration: none;">' . $item['title'] . '</a>';
                            } else {
                                echo $item['title'];
                            }
                        }
                        ?>
                    </small>
                </div>
            </div>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
        </div>

        <h1>الطلبات</h1>
       <div class="orders-table">
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>اسم العميل</th>
                    <th>البريد الإلكتروني</th>
                    <th>المنتجات</th>
                    <th>الإجمالي</th>
                    <th>الحالة</th>
                    <th>تاريخ الطلب</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                          FROM orders o 
                          LEFT JOIN users u ON o.user_id = u.id 
                          ORDER BY o.id DESC";
                $result = mysqli_query($conn, $query);
                $index = 1;
                
                if (mysqli_num_rows($result) > 0) {
                    while ($order = mysqli_fetch_assoc($result)) {
                        // FIX: Get product name directly from orders table
                        $products = htmlspecialchars($order['product_name']) . ' (x' . (int)$order['quantity'] . ')';
                        
                        $order_date = !empty($order['order_date']) 
                                    ? date('Y-m-d H:i', strtotime($order['order_date'])) 
                                    : 'N/A';
                        
                        echo '<tr>';
                        echo '<td>' . $index++ . '</td>';
                        echo '<td>' . htmlspecialchars($order['customer_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($order['customer_email']) . '</td>';
                        echo '<td>' . $products . '</td>'; 
                        echo '<td>' . htmlspecialchars($order['total']) . '</td>';
                        echo '<td>' . htmlspecialchars($order['status']) . '</td>';
                        echo '<td>' . htmlspecialchars($order_date) . '</td>';
                        echo '<td>' .
                            '<div style="display:flex; justify-content:center;">' .
                                '<button type="button" data-bs-toggle="modal" data-bs-target="#editOrderModal" onclick="openEditOrderModal(' . $order['id'] . ', ' . json_encode($order['status']) . ')" title="تعديل الحالة" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteOrderModal" onclick="openDeleteOrderModal(' . $order['id'] . ')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                            '</div>' .
                        '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="8">لا يوجد طلبات</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
    </div>

    <!-- Edit Order Modal -->
    <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editOrderModalLabel" style="font-weight: 600;">
                        <i class="fa fa-edit me-2"></i>تعديل حالة الطلب
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="./process_orders/update.php">
                        <input type="hidden" id="edit_order_id" name="order_id">
                        <div class="form-group mb-3">
                            <label for="edit_status" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                <i class="fa fa-info-circle me-2"></i>حالة الطلب
                            </label>
                            <select id="edit_status" name="status" class="form-control" style="width:100%;padding:12px 16px;border:2px solid var(--border-color);border-radius:8px;font-size:14px;">
                                <option value="قيد المعالجة">قيد المعالجة</option>
                                <option value="تم الشحن">تم الشحن</option>
                                <option value="تم التسليم">تم التسليم</option>
                                <option value="ملغي">ملغي</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" name="update" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">
                                <i class="fa fa-save me-2"></i>حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Order Modal -->
    <div class="modal fade" id="deleteOrderModal" tabindex="-1" aria-labelledby="deleteOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="deleteOrderModalLabel" style="font-weight: 600;">
                        <i class="fa fa-exclamation-triangle me-2"></i>تأكيد حذف الطلب
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px; text-align: center;">
                    <div style="margin-bottom: 20px;">
                        <i class="fa fa-shopping-cart" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                    </div>
                    <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا الطلب؟</h6>
                    <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                        <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                    </p>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                    <form method="POST" action="./process_orders/delete.php" style="display: inline;">
                        <input type="hidden" id="delete_order_id" name="order_id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;">
                            <i class="fa fa-times me-2"></i>إلغاء
                        </button>
                        <button type="submit" name="delete" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);">
                            <i class="fa fa-trash me-2"></i>حذف الطلب
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditOrderModal(orderId, status) {
            document.getElementById('edit_order_id').value = orderId;
            document.getElementById('edit_status').value = status;
        }
        
        function openDeleteOrderModal(orderId) {
            document.getElementById('delete_order_id').value = orderId;
        }
        
        $('#searchInput').on('input', function() {
            if($(this).val() === '') {
                window.location = window.location.pathname;
            }
        });
        $('#searchInput').on('keydown', function(e) {
            if(e.key === 'Enter') {
                $(this).closest('form').submit();
            }
        });
    </script>

    <?php include './includes/footer.php'; ?>
</body>

</html>