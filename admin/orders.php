<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// معالجة تعديل حالة الطلب (status فقط)
if (isset($_POST['update']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']); // القيم بالعربي فقط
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


// معالجة AJAX لتحديث حالة الطلب
if (isset($_POST['ajax_update']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']); // القيم بالعربي فقط
    $update = mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
    if ($update) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث حالة الطلب بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء تحديث حالة الطلب']);
    }
    exit();
}

// معالجة AJAX لحذف الطلب
if (isset($_POST['ajax_delete']) && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    $delete = mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id");
    if ($delete) {
        echo json_encode(['success' => true, 'message' => 'تم حذف الطلب بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء حذف الطلب']);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: none;
            display: none;
        }

        .alert-success {
            background: var(--success-color);
            color: white;
        }

        .alert-danger {
            background: var(--error-color);
            color: white;
        }

        .loading {
            opacity: 0.5;
            pointer-events: none;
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

            <!-- Alert Messages -->
            <div id="alertContainer"></div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="display: block;">
                    <i class="fa fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="display: block;">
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
                            <th>رقم الطلب</th>
                            <th>اسم العميل</th>
                            <th>المنتجات</th>
                            <th>عدد المنتجات</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>تاريخ الطلب</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($order = mysqli_fetch_assoc($result)) {
                                // جلب المنتجات الخاصة بالطلب
                                $order_items = [];
                                $items_res = mysqli_query($conn, "SELECT oi.*, p.name AS product_name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . (int)$order['id']);
                                while ($item = mysqli_fetch_assoc($items_res)) {
                                    $order_items[] = $item;
                                }
                                echo '<tr data-order-id="' . $order['id'] . '">';
                                echo '<td>' . (int)$order['id'] . '</td>';
                                echo '<td>' . htmlspecialchars($order['customer_name'] ?? '-') . '</td>';
                                // المنتجات (قائمة)
                                echo '<td>';
                                if (count($order_items) > 0) {
                                    foreach ($order_items as $item) {
                                        echo htmlspecialchars($item['product_name']) . ' (' . (int)$item['quantity'] . ' × ' . number_format($item['price'], 2) . 'ج)<br>';
                                    }
                                } else {
                                    echo '-';
                                }
                                echo '</td>';
                                echo '<td>' . (int)$order['quantity'] . '</td>';
                                // الإجمالي
                                echo '<td>' . number_format($order['total'], 2) . 'ج</td>';
                                echo '<td class="order-status">' . htmlspecialchars($order['status']) . '</td>';
                                echo '<td>' . htmlspecialchars($order['order_date']) . '</td>';
                                echo '<td>' .
                                    '<div style="display:flex; justify-content:center;">' .
                                    '<button type="button" class="edit-order-btn" data-order-id="' . $order['id'] . '" data-status="' . htmlspecialchars($order['status']) . '" title="تعديل الحالة" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                    '<button type="button" class="delete-order-btn" data-order-id="' . $order['id'] . '" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                                    '</div>' .
                                    '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="7">لا يوجد طلبات</td></tr>';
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
                    <form id="editOrderForm">
                        <input type="hidden" id="edit_order_id" name="order_id">
                        <div class="form-group mb-3">
                            <label for="edit_status" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                <i class="fa fa-info-circle me-2"></i>حالة الطلب
                            </label>
                            <select id="edit_status" name="status" class="form-control" style="width:100%;padding:12px 16px;border:2px solid var(--border-color);border-radius:8px;font-size:14px;">
                                <option value="جديد">جديد</option>
                                <option value="قيد المعالجة">قيد المعالجة</option>
                                <option value="تم الشحن">تم الشحن</option>
                                <option value="تم التسليم">تم التسليم</option>
                                <option value="ملغي">ملغي</option>
                            </select>

                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" id="saveOrderBtn" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">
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
                    <input type="hidden" id="delete_order_id" name="order_id">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;">
                        <i class="fa fa-times me-2"></i>إلغاء
                    </button>
                    <button type="button" id="confirmDeleteBtn" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);">
                        <i class="fa fa-trash me-2"></i>حذف الطلب
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // فتح modal تعديل الطلب
            $('.edit-order-btn').click(function() {
                var orderId = $(this).data('order-id');
                var status = $(this).data('status');

                $('#edit_order_id').val(orderId);
                $('#edit_status').val(status);
                $('#editOrderModal').modal('show');
            });

            // فتح modal حذف الطلب
            $('.delete-order-btn').click(function() {
                var orderId = $(this).data('order-id');
                $('#delete_order_id').val(orderId);
                $('#deleteOrderModal').modal('show');
            });

            // معالجة تحديث حالة الطلب
            $('#editOrderForm').submit(function(e) {
                e.preventDefault();

                var orderId = $('#edit_order_id').val();
                var status = $('#edit_status').val();

                $('#saveOrderBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>جاري الحفظ...');

                $.ajax({
                    url: 'orders.php',
                    type: 'POST',
                    data: {
                        ajax_update: true,
                        order_id: orderId,
                        status: status
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // تحديث الحالة في الجدول
                            $('tr[data-order-id="' + orderId + '"] .order-status').text(status);

                            // إغلاق modal
                            $('#editOrderModal').modal('hide');

                            // عرض رسالة نجاح
                            showAlert('success', response.message);
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function() {
                        showAlert('danger', 'حدث خطأ في الاتصال');
                    },
                    complete: function() {
                        $('#saveOrderBtn').prop('disabled', false).html('<i class="fa fa-save me-2"></i>حفظ التعديلات');
                    }
                });
            });

            // معالجة حذف الطلب
            $('#confirmDeleteBtn').click(function() {
                var orderId = $('#delete_order_id').val();

                $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>جاري الحذف...');

                $.ajax({
                    url: 'orders.php',
                    type: 'POST',
                    data: {
                        ajax_delete: true,
                        order_id: orderId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // حذف الصف من الجدول
                            $('tr[data-order-id="' + orderId + '"]').fadeOut(300, function() {
                                $(this).remove();
                            });

                            // إغلاق modal
                            $('#deleteOrderModal').modal('hide');

                            // عرض رسالة نجاح
                            showAlert('success', response.message);
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function() {
                        showAlert('danger', 'حدث خطأ في الاتصال');
                    },
                    complete: function() {
                        $('#confirmDeleteBtn').prop('disabled', false).html('<i class="fa fa-trash me-2"></i>حذف الطلب');
                    }
                });
            });

            // دالة عرض الرسائل
            function showAlert(type, message) {
                var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

                var alertHtml = '<div class="alert ' + alertClass + '" style="display: block;">' +
                    '<i class="fa ' + icon + ' me-2"></i>' + message +
                    '</div>';

                $('#alertContainer').html(alertHtml);

                // إخفاء الرسالة بعد 5 ثواني
                setTimeout(function() {
                    $('#alertContainer .alert').fadeOut(300);
                }, 5000);
            }
        });
    </script>

    <script>
$(document).ready(function(){
    function applyTableDark(){
        $('table').css({
            'background':'#23272f',
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('th').css({
            'background':'#1DD1A1',
            'color':'#fff',
            'border-color':'#444'
        });
        $('td').css({
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('tbody tr:nth-child(even)').css('background','#23272f');
        $('tbody tr:hover').css('background','#333');
    }
    function removeTableDark(){
        $('table').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('th').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('td').css({
            'color':'',
            'border-color':''
        });
        $('tbody tr:nth-child(even)').css('background','');
        $('tbody tr:hover').css('background','');
    }
    if(localStorage.getItem('darkmode')==='on') applyTableDark();
    window.enableDark = (function(orig){
        return function(){ orig && orig(); applyTableDark(); };
    })(window.enableDark);
    window.disableDark = (function(orig){
        return function(){ orig && orig(); removeTableDark(); };
    })(window.disableDark);
});
</script>

    <?php include './includes/footer.php'; ?>
</body>

</html>