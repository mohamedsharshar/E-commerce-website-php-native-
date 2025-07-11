<?php
session_start();
// التحقق من أن المستخدم هو المدير
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

// استدعاء ملف الإعدادات
require_once '../config.php';

// معالجة تعديل حالة الطلب عبر AJAX
if (isset($_POST['update']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $allowed_statuses = ['جديد', 'قيد التنفيذ', 'تم الشحن', 'مكتمل', 'ملغي'];

    // التحقق من أن الحالة المرسلة هي من ضمن الحالات المسموح بها
    if (!in_array($status, $allowed_statuses, true)) {
        echo json_encode(['success' => false, 'message' => 'حالة الطلب غير صحيحة']);
        exit();
    }

    // استخدام Prepared Statements لمنع SQL Injection
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $order_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث حالة الطلب بنجاح', 'order_id' => $order_id, 'status' => $status]);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء تحديث حالة الطلب: ' . mysqli_error($conn)]);
    }
    mysqli_stmt_close($stmt);
    exit();
}

// معالجة حذف الطلب
if (isset($_POST['delete_order']) && isset($_POST['order_id'])) {
    $id = intval($_POST['order_id']);
    
    // استخدام Prepared Statements لمنع SQL Injection
    $stmt = $conn->prepare("DELETE FROM orders WHERE id=?");
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'تم حذف الطلب بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف الطلب';
    }
    $stmt->close();
    header('Location: orders.php'); // إعادة التوجيه لنفس الصفحة لتحديث الجدول
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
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
        body.dark-mode {
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: #181A1B;
            --card-bg: #23272A;
            --text-primary: #F1F5F9;
            --text-secondary: #A0AEC0;
            --border-color: #2D3748;
            --error-color: #F87171;
            --success-color: #34D399;
            --warning-color: #FBBF24;
        }
        body.dark-mode {
            background: var(--main-bg);
        }
        body.dark-mode table {
            background-color: var(--card-bg);
            color: var(--text-primary);
        }
        body.dark-mode th {
            background-color: var(--primary-color);
            color: #fff;
        }
        body.dark-mode td {
            color: var(--text-primary);
        }
        body.dark-mode tbody tr:nth-child(even) {
            background-color: #23272A;
        }
        body.dark-mode tbody tr:hover {
            background-color: #2D3748;
            color: #fff;
        }
        body.dark-mode .alert-success {
            background: var(--success-color) !important;
            color: #fff !important;
        }
        body.dark-mode .alert-danger {
            background: var(--error-color) !important;
            color: #fff !important;
        }
        body.dark-mode .modal-content {
            background: var(--card-bg) !important;
            color: var(--text-primary) !important;
        }
        body.dark-mode .product-img {
            border: 1px solid var(--border-color);
        }
        body.dark-mode input,
        body.dark-mode textarea {
            background: #23272A;
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        body.dark-mode input:focus,
        body.dark-mode textarea:focus {
            border-color: var(--primary-color);
        }
        body.dark-mode .btn,
        body.dark-mode button {
            color: #fff;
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
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5>الطلبات</h5>
                <small>
                    <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; الطلبات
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
                                echo '<td id="status-' . (int)$order['id'] . '">' . htmlspecialchars($order['status']) . '</td>';
                                echo '<td>' . htmlspecialchars($order['order_date']) . '</td>';
                                echo '<td>' .
                                '<button type="button" data-bs-toggle="modal" data-bs-target="#editOrderModal" onclick="openEditOrderModal(' . (int)$order['id'] . ', \'' . htmlspecialchars($order['status'], ENT_QUOTES) . '\')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteOrderModal" onclick="openDeleteOrderModal(' . (int)$order['id'] . ')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                                '</td>';
                            }
                        } else {
                            echo '<tr><td colspan="8">لا يوجد طلبات حالياً</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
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
                        <label for="edit_status" style="font-weight: 500; margin-bottom: 8px; display: block;">
                            <i class="fa fa-info-circle me-2"></i>حالة الطلب
                        </label>
                        <select id="edit_status" name="status" class="form-control" style="width:100%;padding:12px;border:1px solid var(--border-color);border-radius:8px;">
                            <option value="جديد">جديد</option>
                            <option value="قيد التنفيذ">قيد التنفيذ</option>
                            <option value="تم الشحن">تم الشحن</option>
                            <option value="مكتمل">مكتمل</option>
                            <option value="ملغي">ملغي</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" name="update" class="btn" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">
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
            <form method="POST" action="orders.php">
                <div class="modal-body" style="padding: 30px; text-align: center;">
                    <p>هل أنت متأكد من حذف هذا الطلب؟</p>
                    <p style="color: var(--warning-color);"><i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!</p>
                    <input type="hidden" id="delete_order_id" name="order_id">
                </div>
                <div class="modal-footer" style="justify-content: center;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="delete_order" class="btn" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);">
                        <i class="fa fa-trash me-2"></i>حذف الطلب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    <!-- Bootstrap and jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function openEditOrderModal(orderId, status ) {
        $('#edit_order_id').val(orderId);
        $('#edit_status').val(status);
    }

    function openDeleteOrderModal(orderId) {
        $('#delete_order_id').val(orderId);
    }

    // AJAX for updating order status
    $(function() {
        $('#editOrderForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var orderId = $('#edit_order_id').val();
            var status = $('#edit_status').val();
            var btn = form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...');

            $.ajax({
                url: 'orders.php', // The current file handles the request
                type: 'POST',
                data: {
                    update: 1,
                    order_id: orderId,
                    status: status
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        // Update status in the table
                        $('#status-' + res.order_id).text(res.status);
                        // Close modal (Bootstrap 5 way)
                        var modal = bootstrap.Modal.getInstance(document.getElementById('editOrderModal'));
                        if (modal) {
                            modal.hide();
                            setTimeout(function() {
                                $('#editOrderModal').removeClass('show').removeClass('fade').css('display', 'none').attr('aria-hidden', 'true');
                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open');
                                $('#editOrderForm')[0].reset();
                            }, 200);
                        }
                        // Show success message
                        showAlert('success', res.message);
                    } else {
                        showAlert('danger', res.message || 'حدث خطأ غير متوقع.');
                    }
                },
                error: function(xhr, status, error) {
                    showAlert('danger', 'فشل الاتصال بالخادم. يرجى المحاولة مرة أخرى. ' + xhr.responseText);
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fa fa-save me-2"></i>حفظ التعديلات');
                }
            });
            return false;
        });
    });

    // Function to display alerts
    function showAlert(type, message) {
        var alertClass = (type === 'success') ? 'alert-success' : 'alert-danger';
        var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
            message +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>';
        // Prepend to the main container
        $('.container').first().prepend(alertHtml);
        // Auto-dismiss after 3 seconds
        setTimeout(function() {
            $('.alert-dismissible').fadeOut(500, function() { $(this).remove(); });
        }, 3000);
    }
    </script>

    <?php include './includes/footer.php'; ?>
</body>
</html>
