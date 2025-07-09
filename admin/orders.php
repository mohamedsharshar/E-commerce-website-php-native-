<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// عمليات التعديل والحذف بناءً على POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $order_id = (int)$_POST['order_id'];

    if ($_POST['action'] === 'update_status' && isset($_POST['status'])) {
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $update = mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
        if ($update) {
            $_SESSION['success'] = 'تم تحديث حالة الطلب بنجاح';
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء تحديث حالة الطلب';
        }
    }

    if ($_POST['action'] === 'delete_order') {
        $delete = mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id");
        if ($delete) {
            $_SESSION['success'] = 'تم حذف الطلب بنجاح';
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء حذف الطلب';
        }
    }

    header('Location: orders.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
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
    <div class="users-table">
        <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5>الطلبات</h5>
        <small>
            <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; الطلبات
        </small>
    </div>
   
</div>
    <h1>الطلبات</h1>
    <?php if (isset($_SESSION['success'])): ?>
        <div style="background: #38A169; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div style="background: #E53E3E; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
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
                    echo "<tr>";
                    echo "<td>{$order['id']}</td>";
                    echo "<td>{$order['customer_name']}</td>";
                    echo "<td>{$order['product_name']}</td>";
                    echo "<td>{$order['quantity']}</td>";
                    echo "<td>{$order['price']}</td>";
                    echo "<td>{$order['status']}</td>";
                    echo "<td>{$order['order_date']}</td>";
                    echo '<td style="text-align:center;">';
                    // زر التعديل (يفتح مودال تحديث الحالة)
                    echo '<button type="button" data-bs-toggle="modal" data-bs-target="#updateStatusModal" onclick="openUpdateStatusModal(' . $order['id'] . ', \'' . htmlspecialchars($order['status'], ENT_QUOTES) . '\')" title="تحديث الحالة" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>';
                    // زر الحذف
                    echo '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteOrderModal" onclick="openDeleteOrderModal(' . $order['id'] . ', \'' . htmlspecialchars($order['customer_name'], ENT_QUOTES) . '\')" title="حذف الطلب" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>';
                    echo '</td>';
                    echo "</tr>";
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
<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
      <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
        <h5 class="modal-title" id="updateStatusModalLabel" style="font-weight: 600;">
          <i class="fa fa-edit me-2"></i>تحديث حالة الطلب
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="" style="margin:0;">
        <div class="modal-body" style="padding: 30px; text-align: center;">
          <input type="hidden" id="update_order_id" name="order_id">
          <input type="hidden" name="action" value="update_status">
          <div class="mb-3">
            <label for="update_order_status" class="form-label" style="color: var(--text-primary); font-weight: 500;">اختر الحالة الجديدة</label>
            <select name="status" id="update_order_status" class="form-select" style="font-size:15px;">
              <option value="جديد">جديد</option>
              <option value="قيد التنفيذ">قيد التنفيذ</option>
              <option value="تم الشحن">تم الشحن</option>
              <option value="مكتمل">مكتمل</option>
              <option value="ملغي">ملغي</option>
            </select>
          </div>
        </div>
        <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 8px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;">
            <i class="fa fa-times me-2"></i>إلغاء
          </button>
          <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 8px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);">
            <i class="fa fa-save me-2"></i>حفظ
          </button>
        </div>
      </form>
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
          <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
        </div>
        <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا الطلب؟</h6>
        <p style="color: var(--text-secondary); margin-bottom: 20px;">
          سيتم حذف الطلب للعميل: <strong id="delete_order_customer" style="color: var(--text-primary);"></strong>
        </p>
        <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
          <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
        </p>
      </div>
      <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
        <form method="POST" action="" style="display: inline;">
          <input type="hidden" id="delete_order_id" name="order_id">
          <input type="hidden" name="action" value="delete_order">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;">
            <i class="fa fa-times me-2"></i>إلغاء
          </button>
          <button type="submit" class="btn btn-danger" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);">
            <i class="fa fa-trash me-2"></i>حذف الطلب
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
function openUpdateStatusModal(orderId, currentStatus) {
  document.getElementById('update_order_id').value = orderId;
  var select = document.getElementById('update_order_status');
  for (var i = 0; i < select.options.length; i++) {
    if (select.options[i].value === currentStatus) {
      select.selectedIndex = i;
      break;
    }
  }
}
function openDeleteOrderModal(orderId, customerName) {
  document.getElementById('delete_order_id').value = orderId;
  document.getElementById('delete_order_customer').textContent = customerName;
}
</script>
<?php include './includes/footer.php'; ?>
</body>
</html>