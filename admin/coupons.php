<?php
session_name('admin_session');
session_start();
include '../config.php';

// دالة لجلب المستخدمين الذين استخدموا الكوبون
function getCouponUsers($coupon_id, $conn)
{
    $users = [];
    $res = mysqli_query($conn, "SELECT u.name, u.email FROM coupon_user cu JOIN users u ON cu.user_id = u.id WHERE cu.coupon_id = $coupon_id");
    while ($row = mysqli_fetch_assoc($res)) {
        $users[] = $row;
    }
    return $users;
}

// إذا كان المستخدم العادي هو من سجل الدخول
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
    $today = date('Y-m-d');
    // جلب الكوبونات المتاحة للمستخدم الحالي فقط
    $coupons = mysqli_query($conn, "
SELECT c.*
FROM coupons c
WHERE c.status = 1
AND (c.expiry_date IS NULL OR c.expiry_date >= '$today')
AND (c.max_uses IS NULL OR c.uses < c.max_uses)
AND NOT EXISTS (
    SELECT 1 FROM coupon_user cu
    WHERE cu.coupon_id = c.id AND cu.user_id = $user_id
)
ORDER BY c.id DESC
");
} else {
    // الأدمن أو إذا لم يكن هناك مستخدم عادي، اعرض كل الكوبونات
    $coupons = mysqli_query($conn, "SELECT * FROM coupons ORDER BY id DESC");
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الكوبونات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./css/coupons.css">

    <style>
        body {
            background-color: var(--main-bg);
            color: var(--text-primary);
        }

        .alert-success {
            background: var(--success-color);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: none;
        }

        th {
            background-color: #3B82F6 !important;
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            border: none;
        }
        body.dark-mode .search input::placeholder {
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="container">
            <h1 class="text-center mb-4" style="color: var(--accent-color);">الكوبونات</h1>
             <div class="search d-flex justify-content-between align-items-center mb-3 gap-2 ">
                <form method="get" action="" class="d-flex w-100 gap-2" style="flex-wrap:nowrap;">
                    <div class="input-group position-relative" style="flex:1;">
                        <input type="search" name="search" id="searchInput" class="form-control" placeholder="ابحث عن كوبونات مختلفه" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right:2.5rem;">
                    </div>
                    <button class="btn btn-primary" type="submit">ابحث</button>
                </form>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5>إدارة الكوبونات</h5>
                    <small>
                        <a href="dashboard.php">لوحة التحكم</a> &gt; الكوبونات
                    </small>
                </div>
                <div class='main_process'>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCouponModal"><i class="fa fa-plus me-2"></i>إضافة كوبون</button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllCouponsModal"><i class="fa fa-trash me-2"></i>مسح كل الكوبونات</button>
                </div>
            </div>
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>

            <div class="users-table">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الكود</th>
                            <th>نوع الخصم</th>
                            <th>قيمة الخصم</th>
                            <th>الحد الأقصى</th>
                            <th>عدد الاستخدامات</th>
                            <th>تاريخ الانتهاء</th>
                            <th>الحالة</th>
                            <th>المستخدمون الذين استخدموا الكوبون</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $index = 1;
                        while ($row = mysqli_fetch_assoc($coupons)) {
                            $is_expired = strtotime($row['expiry_date']) < time();
                            $is_used_up = $row['max_uses'] && $row['uses'] >= $row['max_uses'];

                            echo '<tr>';
                            echo '<td>' . $index++ . '</td>';
                            echo '<td>' . htmlspecialchars($row['code']) . '</td>';
                            echo '<td>' . ($row['discount_type'] === 'percentage' ? 'نسبة مئوية' : 'مبلغ ثابت') . '</td>';
                            echo '<td>' . $row['discount_value'] . ($row['discount_type'] === 'percentage' ? ' %' : ' ج.م') . '</td>';
                            echo '<td>' . ($row['max_uses'] ? $row['max_uses'] : '-') . '</td>';
                            echo '<td>' . $row['uses'] . '</td>';
                            echo '<td>' . $row['expiry_date'];
                            if ($is_expired) {
                                echo ' <span class="badge bg-danger">منتهي</span>';
                            }
                            echo '</td>';
                            echo '<td>' . ($row['status'] ? 'فعال' : 'غير فعال') . '</td>';

                            // عرض المستخدمين الذين استخدموا الكوبون
                            $users = getCouponUsers($row['id'], $conn);
                            echo '<td>';
                            if (count($users)) {
                                foreach ($users as $user) {
                                    echo htmlspecialchars($user['name']) . ' (' . htmlspecialchars($user['email']) . ')<br>';
                                }
                            } else {
                                echo 'لم يُستخدم بعد';
                            }
                            echo '</td>';

                            echo '<td>';
                            // زر التفعيل / التعطيل
                            if (!$is_expired) {
                                echo '<form method="POST" action="./process_coupons/toggle_status.php" style="display:inline;">';
                                echo '<input type="hidden" name="coupon_id" value="' . $row['id'] . '">';
                                echo '<i class="fa ' . ($row['status'] ? 'fa-toggle-on text-danger' : 'fa-toggle-off text-success') . '" style="margin-left:5px; cursor:pointer;" title="' . ($row['status'] ? 'تعطيل' : 'تفعيل') . '" onclick="this.parentNode.submit();"></i>';
                                echo '</form>';
                            } else {
                                echo '<span class="badge bg-secondary">غير قابل للتفعيل</span>';
                            }
                            // زر التجديد (يظهر فقط إذا الكوبون منتهي)
if ($is_expired) {
    echo '<button type="button" data-bs-toggle="modal" data-bs-target="#renewCouponModal" onclick="setRenewData({id: ' . $row['id'] . ', code: \'' . addslashes(htmlspecialchars($row['code'], ENT_QUOTES)) . '\'})" title="تجديد" style="background:transparent;border:none;cursor:pointer;color:#F59E0B;margin:0 2px;"><i class="fa fa-redo"></i></button>';
}

                            // زر التعديل
                            echo '<button type="button" data-bs-toggle="modal" data-bs-target="#editCouponModal" onclick="openEditCouponModal(' .
                                $row['id'] . ', ' .
                                "'" . addslashes(htmlspecialchars($row['code'], ENT_QUOTES)) . "', '" .
                                $row['discount_type'] . "', " .
                                $row['discount_value'] . ', ' .
                                ($row['max_uses'] ? $row['max_uses'] : 'null') . ', ' .
                                $row['uses'] . ', ' .
                                "'" . $row['expiry_date'] . "', " .
                                $row['status'] .
                                ')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>';

                            // زر الحذف
                            echo '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteCouponModal" onclick="openDeleteCouponModal(' .
                                $row['id'] . ', ' .
                                "'" . addslashes(htmlspecialchars($row['code'], ENT_QUOTES)) . "'" .
                                ')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>';



                            echo '</td>';
                            echo '</tr>';
                        }

                        if ($index === 1) {
                            echo '<tr><td colspan="10">لا يوجد كوبونات</td></tr>';
                        }
                        ?>
                    </tbody>


                </table>
            </div>
        </div>
    </div>
    <!-- Add Coupon Modal -->
    <div class="modal fade" id="addCouponModal" tabindex="-1" aria-labelledby="addCouponModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="addCouponModalLabel" style="font-weight: 600;">
                        <i class="fa fa-ticket-alt me-2"></i>إضافة كوبون جديد
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="./process_coupons/insert.php" class="row g-3">
                        <input type="hidden" name="add_coupon" value="1">
                        <div class="col-md-4">
                            <label class="form-label">كود الكوبون</label>
                            <input type="text" name="code" class="form-control" required placeholder="مثال: SAVE20 أو DISCOUNT50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">نوع الخصم</label>
                            <select name="discount_type" class="form-select" required>
                                <option value="">-- اختر النوع --</option>
                                <option value="percentage">نسبة مئوية %</option>
                                <option value="fixed">مبلغ ثابت</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">قيمة الخصم</label>
                            <input type="number" name="discount_value" class="form-control" required min="0.01" step="0.01" placeholder="مثال: 20 أو 50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الحد الأقصى للاستخدامات</label>
                            <input type="number" name="max_uses" class="form-control" min="1" placeholder="اختياري">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">تاريخ الانتهاء</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="status" id="add_status" checked>
                                <label class="form-check-label" for="add_status">فعال</label>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" name="add_coupon" class="btn btn-success">إضافة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Coupon Modal -->
    <div class="modal fade" id="editCouponModal" tabindex="-1" aria-labelledby="editCouponModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editCouponModalLabel" style="font-weight: 600;">
                        <i class="fa fa-edit me-2"></i>تعديل بيانات الكوبون
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="./process_coupons/update.php" class="row g-3">
                        <input type="hidden" id="edit_coupon_id" name="id">
                        <div class="col-md-4">
                            <label class="form-label">كود الكوبون</label>
                            <input type="text" name="code" id="edit_code" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">نوع الخصم</label>
                            <select name="discount_type" id="edit_discount_type" class="form-control" required>
                                <option value="percentage">نسبة مئوية %</option>
                                <option value="fixed">مبلغ ثابت</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">قيمة الخصم</label>
                            <input type="number" name="discount_value" id="edit_discount_value" class="form-control" required min="1" step="0.01">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الحد الأقصى للاستخدامات</label>
                            <input type="number" name="max_uses" id="edit_max_uses" class="form-control" min="1" placeholder="اختياري">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">تاريخ الانتهاء</label>
                            <input type="date" name="expiry_date" id="edit_expiry_date" class="form-control" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="status" id="edit_status">
                                <label class="form-check-label" for="edit_status">فعال</label>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" name="edit_coupon" class="btn btn-success">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Coupon Modal -->
    <div class="modal fade" id="deleteCouponModal" tabindex="-1" aria-labelledby="deleteCouponModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="deleteCouponModalLabel" style="font-weight: 600;">
                        <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px; text-align: center;">
                    <div style="margin-bottom: 20px;">
                        <i class="fa fa-ticket-alt" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                    </div>
                    <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا الكوبون؟</h6>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">
                        سيتم حذف الكوبون: <strong id="delete_coupon_code" style="color: var(--text-primary);"></strong>
                    </p>
                    <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                        <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                    </p>
                </div>
                <div class="modal-footer d-flex justify-content-center gap-2" style="border-top: none; padding: 20px 30px 30px;">
                    <form method="POST" action="./process_coupons/delete.php" style="display: inline;">
                        <input type="hidden" id="delete_coupon_id" name="id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-2"></i>إلغاء
                        </button>
                        <button type="submit" name="delete_coupon" class="btn btn-danger">
                            <i class="fa fa-trash me-2"></i>حذف الكوبون
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete All Coupons Modal -->
    <div class="modal fade" id="deleteAllCouponsModal" tabindex="-1" aria-labelledby="deleteAllCouponsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="deleteAllCouponsModalLabel" style="font-weight: 600;">
                        <i class="fa fa-exclamation-circle me-2"></i>تأكيد حذف جميع الكوبونات
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body text-center" style="padding: 30px;">
                    <i class="fa fa-trash-alt" style="font-size: 48px; color: var(--error-color); margin-bottom: 20px;"></i>
                    <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد أنك تريد حذف <span class="fw-bold text-danger">جميع الكوبونات؟</span></h6>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">هذا الإجراء لا يمكن التراجع عنه وسيؤدي إلى حذف جميع الكوبونات من قاعدة البيانات.</p>
                    <form method="POST" action="./process_coupons/deleteall.php">
                        <input type="hidden" name="delete_all_coupons" value="1">
                        <button type="submit" name="delete_all_coupons" class="btn btn-danger me-2">
                            <i class="fa fa-trash me-1"></i> نعم، احذف الكل
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i> إلغاء
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
<!-- Renew Coupon Modal -->
<div class="modal fade" id="renewCouponModal" tabindex="-1" aria-labelledby="renewCouponModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 12px; border: none;">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="renewCouponModalLabel">
          <i class="fa fa-redo me-2"></i>تجديد الكوبون
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <form method="POST" action="./process_coupons/renew.php">
        <input type="hidden" name="renew_coupon" value="1">
        <div class="modal-body">
          <input type="hidden" name="id" id="renew_coupon_id">
          <p>سيتم تجديد الكوبون: <strong id="renew_coupon_code" class="text-primary"></strong></p>
          <div class="mb-3">
            <label class="form-label">تاريخ الانتهاء الجديد</label>
            <input type="date" name="new_expiry_date" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer justify-content-end">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" name="renew_coupon" class="btn btn-warning">تجديد الآن</button>
        </div>
      </form>
    </div>
  </div>
</div>

    <script>
        function openEditCouponModal(id, code, discount_type, discount_value, max_uses, uses, expiry_date, status) {
            document.getElementById('edit_coupon_id').value = id;
            document.getElementById('edit_code').value = code;
            document.getElementById('edit_discount_type').value = discount_type;
            document.getElementById('edit_discount_value').value = discount_value;
            document.getElementById('edit_max_uses').value = max_uses !== null ? max_uses : '';
            document.getElementById('edit_expiry_date').value = expiry_date;
            document.getElementById('edit_status').checked = status == 1;
        }

        function openDeleteCouponModal(id, code) {
            document.getElementById('delete_coupon_id').value = id;
            document.getElementById('delete_coupon_code').textContent = code;
        }
          function setRenewData(data) {
    document.getElementById('renew_coupon_id').value = data.id;
    document.getElementById('renew_coupon_code').innerText = data.code;
  }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>

</html>