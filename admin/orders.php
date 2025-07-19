<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// معالجة تعديل حالة الطلب
if (isset($_POST['update']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $update = mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
    if ($update) {
        $_SESSION['success'] = 'تم تحديث حالة الطلب بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء تحديث حالة الطلب';
    }
    header('Location: orders.php');
    exit();
}

// معالجة حذف الطلب
if (isset($_POST['delete']) && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    $delete = mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id");
    if ($delete) {
        $_SESSION['success'] = 'تم حذف الطلب بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف الطلب';
    }
    header('Location: orders.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات</title>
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
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .container {
            margin: auto;
            width: 1200px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            direction: rtl;
            background-color: var(--card-bg);
            box-shadow: var(--shadow);
            border-radius: 8px;
            overflow: hidden;
            table-layout: fixed;
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
            color: var(--text-primary);
            font-size: 15px;
            vertical-align: middle;
            word-break: break-word;
        }

        th {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center !important;
        }

        tbody tr:nth-child(even) {
            background-color: var(--main-bg);
        }

        tbody tr:hover {
            background-color: rgb(178 188 197 / 0.2);
            color: #fff;
            cursor: pointer;
            transition: 0.2s ease-in-out;
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-top: 30px;
            font-size: 28px;
        }
    </style>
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
                        <?php
                        $query = "SELECT * FROM orders ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($order = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . (int)$order['id'] . '</td>';
                                echo '<td>' . htmlspecialchars($order['customer_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($order['product_name']) . '</td>';
                                echo '<td>' . (int)$order['quantity'] . '</td>';
                                echo '<td>' . htmlspecialchars($order['price']) . '</td>';
                                echo '<td>' . htmlspecialchars($order['status']) . '</td>';
                                echo '<td>' . htmlspecialchars($order['order_date']) . '</td>';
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
                    <form method="POST" action="update_order.php">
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
                    <form method="POST" action="delete_order.php" style="display: inline;">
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
    </script>

    <?php include './includes/footer.php'; ?>
</body>

</html>