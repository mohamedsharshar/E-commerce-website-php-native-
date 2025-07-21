<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// 1. إعدادات السيشن والاتصال
// ===================================

// إعدادات الكوكيز للسيشن لتكون أكثر أمانًا
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => isset($_SERVER['HTTPS']), // تبسيط الشرط
    'httponly' => true,
    'samesite' => 'Strict'
] );
session_name('admin_session');
session_start();

// التحقق من وجود جلسة للمدير
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

// استدعاء ملف الاتصال بقاعدة البيانات
require_once '../config.php';

// 2. معالجة الطلبات (POST requests)
// ===================================

// -- معالجة تحديث حالة الطلب --
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    if (isset($_POST['order_id'], $_POST['status'])) {
        $order_id = (int)$_POST['order_id'];
        $status = $_POST['status'];

        // استخدام الاستعلامات المعدة للحماية من حقن SQL
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        // ربط المتغيرات: 's' للسلسلة النصية (status), 'i' للعدد الصحيح (id)
        $stmt->bind_param('si', $status, $order_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'تم تحديث حالة الطلب بنجاح.';
        } else {
            // توفير رسالة خطأ أكثر تفصيلاً للمطور
            $_SESSION['error'] = 'حدث خطأ أثناء تحديث الحالة: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = 'بيانات التحديث غير كاملة.';
    }
    header('Location: orders.php');
    exit();
}

// -- معالجة حذف الطلب --
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    if (isset($_POST['order_id'])) {
        $order_id = (int)$_POST['order_id'];

        // استخدام الاستعلامات المعدة للحماية
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param('i', $order_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'تم حذف الطلب بنجاح.';
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء حذف الطلب: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = 'معرّف الطلب غير موجود.';
    }
    header('Location: orders.php');
    exit();
}

// 3. إعدادات الصفحة واسترجاع البيانات
// =======================================
$page_title = 'الطلبات';
$breadcrumb = [
    ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
    ['title' => 'الطلبات', 'url' => 'orders.php']
];

// استعلام لجلب الطلبات مع أسماء العملاء
$query = "SELECT o.*, u.name as customer_name 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          ORDER BY o.id DESC";
$result = mysqli_query($conn, $query);

// التحقق من نجاح الاستعلام
if (!$result) {
    die("خطأ في الاستعلام: " . mysqli_error($conn));
}

$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <style>
        :root {
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text-primary: #2D3748;
            --text-secondary: #718096;
            --border-color: #E2E8F0;
            --error-color: #E53E3E;
            --success-color: #38A169;
            --warning-color: #DD6B20;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: 'Cairo', sans-serif; /* يفضل استخدام خط عربي مناسب */
            background-color: var(--main-bg);
            color: var(--text-primary);
            margin: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .breadcrumb {
            color: var(--text-secondary);
        }
        .breadcrumb a {
            color: var(--primary-color);
            text-decoration: none;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: white;
            display: flex;
            align-items: center;
        }
        .alert-success { background-color: var(--success-color); }
        .alert-danger { background-color: var(--error-color); }
        .alert i { margin-left: 10px; }
        .table-responsive {
            overflow-x: auto; /* لتحسين العرض على الشاشات الصغيرة */
            background-color: var(--card-bg);
            box-shadow: var(--shadow);
            border-radius: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
            word-break: break-word;
        }
        th {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
        }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        tbody tr:hover { background-color: #4A5568; }
        .action-buttons button {
            background: transparent;
            border: none;
            cursor: pointer;
            margin: 0 4px;
            font-size: 16px;
        }
        .btn-edit { color: var(--accent-color); }
        .btn-delete { color: var(--error-color); }
        
        /* Modal Styles */
        .modal-content { border-radius: 12px; border: none; }
        .modal-header { color: white; border-bottom: none; }
        .modal-header.edit { background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); }
        .modal-header.delete { background: linear-gradient(135deg, var(--error-color), #C53030); }
        .modal-footer { border-top: none; }
    </style>
    <!-- يفضل إضافة رابط لمكتبة الأيقونات مثل Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>

    <main class="content">
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header">
                <div>
                    <h5><?php echo htmlspecialchars($page_title ); ?></h5>
                    <nav class="breadcrumb">
                        <?php foreach ($breadcrumb as $i => $item): ?>
                            <?php if ($i > 0) echo ' &gt; '; ?>
                            <?php if (!empty($item['url']) && $i < count($breadcrumb) - 1): ?>
                                <a href="<?php echo $item['url']; ?>"><?php echo htmlspecialchars($item['title']); ?></a>
                            <?php else: ?>
                                <?php echo htmlspecialchars($item['title']); ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>

            <!-- رسائل النجاح والخطأ -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- جدول الطلبات -->
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>اسم العميل</th>
                            <th>اسم المنتج</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>الحالة</th>
                            <th>تاريخ الطلب</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($orders)): ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo (int)$order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name'] ?? 'غير مسجل'); ?></td>
                                    <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                                    <td><?php echo (int)$order['quantity']; ?></td>
                                    <td><?php echo htmlspecialchars($order['price']); ?></td>
                                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                                    <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                    <td class="action-buttons">
                                        <button class="btn-edit" title="تعديل الحالة"
                                            data-bs-toggle="modal" data-bs-target="#editOrderModal"
                                            data-order-id="<?php echo (int)$order['id']; ?>"
                                            data-order-status="<?php echo htmlspecialchars($order['status']); ?>">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button class="btn-delete" title="حذف"
                                            data-bs-toggle="modal" data-bs-target="#deleteOrderModal"
                                            data-order-id="<?php echo (int)$order['id']; ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8">لا توجد طلبات لعرضها حاليًا.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Edit Order Modal -->
    <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header edit">
                    <h5 class="modal-title" id="editOrderModalLabel"><i class="fa fa-edit me-2"></i>تعديل حالة الطلب</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="orders.php">
                    <div class="modal-body">
                        <input type="hidden" id="edit_order_id" name="order_id">
                        <div class="form-group mb-3">
                            <label for="edit_status" class="form-label">حالة الطلب</label>
                            <select id="edit_status" name="status" class="form-control">
                                <option value="قيد المعالجة">قيد المعالجة</option>
                                <option value="تم الشحن">تم الشحن</option>
                                <option value="تم التسليم">تم التسليم</option>
                                <option value="ملغي">ملغي</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" name="update" class="btn btn-primary">حفظ التعديلات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Order Modal -->
    <div class="modal fade" id="deleteOrderModal" tabindex="-1" aria-labelledby="deleteOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header delete">
                    <h5 class="modal-title" id="deleteOrderModalLabel"><i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="orders.php">
                    <div class="modal-body text-center">
                        <input type="hidden" id="delete_order_id" name="order_id">
                        <p>هل أنت متأكد من رغبتك في حذف هذا الطلب؟</p>
                        <small class="text-danger">هذا الإجراء لا يمكن التراجع عنه!</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" name="delete" class="btn btn-danger">تأكيد الحذف</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include './includes/footer.php'; ?>
    
    <!-- افترض وجود Bootstrap JS هنا -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تعبئة بيانات مودال التعديل
        const editOrderModal = document.getElementById('editOrderModal' );
        editOrderModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const orderId = button.getAttribute('data-order-id');
            const orderStatus = button.getAttribute('data-order-status');
            
            const modalOrderIdInput = editOrderModal.querySelector('#edit_order_id');
            const modalStatusSelect = editOrderModal.querySelector('#edit_status');

            modalOrderIdInput.value = orderId;
            modalStatusSelect.value = orderStatus;
        });

        // تعبئة بيانات مودال الحذف
        const deleteOrderModal = document.getElementById('deleteOrderModal');
        deleteOrderModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const orderId = button.getAttribute('data-order-id');
            
            const modalOrderIdInput = deleteOrderModal.querySelector('#delete_order_id');
            modalOrderIdInput.value = orderId;
        });
    </script>
</body>
</html>
