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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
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
            <?php if (isset($_SESSION['success'])) : ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])) : ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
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
                                $products = htmlspecialchars($order['product_name']) . ' (x' . (int)$order['quantity'] . ')';

                                $order_date = !empty($order['order_date'])
                                    ? date('Y-m-d H:i', strtotime($order['order_date']))
                                    : 'N/A';

                                $order['status'] = !empty($order['status']) ? $order['status'] : '-';
                        ?>
                                <tr>
                                    <td><?php echo $index++; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_email'], 2); ?></td>
                                    <td><?php echo $products; ?></td>
                                    <td><?php echo number_format($order['total']); ?></td>
                                    <td><?php echo htmlspecialchars($order['status'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($order['order_date'] ?: '-'); ?></td>

                                    <td>
                                        <a href="order_view.php?id=<?php echo $order['id']; ?>" class="btn btn-info btn-sm me-2" title="عرض المنتج" style="background:transparent;border:none;cursor:pointer;color:#2563EB;margin:0 2px;"><i class="fa fa-eye"></i></a>
                                        <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $order['id']; ?>" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#F59E42;margin:0 2px;"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $order['id']; ?>" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#EF4444;margin:0 2px;"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                                
                                <!-- Edit Order Modal for each order -->
                                <div class="modal fade" id="editModal<?php echo $order['id']; ?>" tabindex="-1">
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
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <div class="form-group mb-3">
                                                        <label for="edit_status" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                                            <i class="fa fa-info-circle me-2"></i>حالة الطلب
                                                        </label>
                                                        <select id="edit_status" name="status" class="form-control" style="width:100%;padding:12px 16px;border:2px solid var(--border-color);border-radius:8px;font-size:14px;">
                                                            <option value="جديد" <?php echo ($order['status'] == 'جديد') ? 'selected' : ''; ?>>جديد</option>
                                                            <option value="قيد المعالجة" <?php echo ($order['status'] == 'قيد المعالجة') ? 'selected' : ''; ?>>قيد المعالجة</option>
                                                            <option value="تم الشحن" <?php echo ($order['status'] == 'تم الشحن') ? 'selected' : ''; ?>>تم الشحن</option>
                                                            <option value="تم التسليم" <?php echo ($order['status'] == 'تم التسليم') ? 'selected' : ''; ?>>تم التسليم</option>
                                                            <option value="ملغي" <?php echo ($order['status'] == 'ملغي') ? 'selected' : ''; ?>>ملغي</option>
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

                                <!-- Delete Modal for each order -->
                                <div class="modal fade" id="deleteModal<?php echo $order['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $order['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
                                            <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $order['id']; ?>"><i class="fa fa-trash me-2"></i>تأكيد حذف الطلب</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                            </div>
                                            <div class="modal-body text-center" style="padding: 30px;">
                                                <div style="margin-bottom: 20px;">
                                                    <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                                                </div>
                                                <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف الطلب التالي؟</h6>
                                                <p style="color: var(--text-secondary); margin-bottom: 20px;">
                                                    سيتم حذف الطلب رقم: <strong style="color: var(--text-primary);"><?php echo $order['id']; ?></strong>
                                                </p>
                                                <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                                                    <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                                                </p>
                                            </div>
                                            <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                                                <form method="POST" action="./process_orders/delete.php">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                    <button type="submit" name="delete" class="btn btn-danger">تأكيد الحذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php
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

    <script>
        $('#searchInput').on('input', function() {
            if ($(this).val() === '') {
                window.location = window.location.pathname;
            }
        });
        $('#searchInput').on('keydown', function(e) {
            if (e.key === 'Enter') {
                $(this).closest('form').submit();
            }
        });
    </script>

    <?php include './includes/footer.php'; ?>
</body>

</html>