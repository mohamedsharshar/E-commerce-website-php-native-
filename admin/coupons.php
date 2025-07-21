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
include '../config.php';

// دالة لجلب المستخدمين الذين استخدموا الكوبون
function getCouponUsers($coupon_id, $conn) {
    $users = [];
    $res = mysqli_query($conn, "SELECT u.name, u.email FROM coupon_user cu JOIN users u ON cu.user_id = u.id WHERE cu.coupon_id = $coupon_id");
    while($row = mysqli_fetch_assoc($res)) {
        $users[] = $row;
    }
    return $users;
}
// إضافة كوبون جديد
if (isset($_POST['add_coupon'])) {
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $discount_type = mysqli_real_escape_string($conn, $_POST['discount_type']);
    $discount_value = floatval($_POST['discount_value']);
    $max_uses = !empty($_POST['max_uses']) ? intval($_POST['max_uses']) : 'NULL';
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $status = isset($_POST['status']) ? 1 : 0;
    $sql = "INSERT INTO coupons (code, discount_type, discount_value, max_uses, expiry_date, status) VALUES ('$code', '$discount_type', $discount_value, ".($max_uses === 'NULL' ? 'NULL' : $max_uses).", '$expiry_date', $status)";
    mysqli_query($conn, $sql);
    $_SESSION['success'] = 'تمت إضافة الكوبون بنجاح';
    echo "<script>location='coupons.php';</script>";
    exit();
}
// تعديل كوبون
if (isset($_POST['edit_coupon'])) {
    $id = intval($_POST['id']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $discount_type = mysqli_real_escape_string($conn, $_POST['discount_type']);
    $discount_value = floatval($_POST['discount_value']);
    $max_uses = !empty($_POST['max_uses']) ? intval($_POST['max_uses']) : 'NULL';
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $status = isset($_POST['status']) ? 1 : 0;
    $sql = "UPDATE coupons SET code='$code', discount_type='$discount_type', discount_value=$discount_value, max_uses=".($max_uses === 'NULL' ? 'NULL' : $max_uses).", expiry_date='$expiry_date', status=$status WHERE id=$id";
    mysqli_query($conn, $sql);
    $_SESSION['success'] = 'تم تعديل الكوبون بنجاح';
    echo "<script>location='coupons.php';</script>";
    exit();
}
// حذف كوبون
if (isset($_POST['delete_coupon'])) {
    $id = intval($_POST['id']);
    mysqli_query($conn, "DELETE FROM coupons WHERE id=$id");
    $_SESSION['success'] = 'تم حذف الكوبون بنجاح';
    echo "<script>location='coupons.php';</script>";
    exit();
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
<style>
    .container { margin: auto; width: 1200px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; direction: rtl; background-color: var(--card-bg); box-shadow: var(--shadow); border-radius: 8px; overflow: hidden; table-layout: fixed; }
    th, td { padding: 12px 16px; border-bottom: 1px solid var(--border-color); text-align: center; color: var(--text-primary); font-size: 15px; vertical-align: middle; word-break: break-word; }
    th { background-color: var(--primary-color); color: #fff; font-weight: 600; text-transform: uppercase; text-align: center !important; }
    tbody tr:nth-child(even) { background-color: var(--main-bg); }
    tbody tr:hover { background-color: rgb(178 188 197 / 0.2); color: #fff; cursor: pointer; transition: 0.2s ease-in-out; }
    h1 { color: var(--primary-color); text-align: center; margin-top: 30px; font-size: 28px; }
</style>
<div class="content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5>إدارة الكوبونات</h5>
                <small>
                    <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; الكوبونات
                </small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCouponModal"
                style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);">
                <i class="fa fa-plus me-2"></i>إضافة كوبون جديد
            </button>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                <i class="fa fa-check-circle me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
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
                while($row = mysqli_fetch_assoc($coupons)) {
                    echo '<tr>';
                    echo '<td>' . $index++ . '</td>';
                    echo '<td>' . htmlspecialchars($row['code']) . '</td>';
                    echo '<td>' . ($row['discount_type'] === 'percentage' ? 'نسبة مئوية' : 'مبلغ ثابت') . '</td>';
                    echo '<td>' . $row['discount_value'] . ($row['discount_type'] === 'percentage' ? ' %' : ' ج.م') . '</td>';
                    echo '<td>' . ($row['max_uses'] ? $row['max_uses'] : '-') . '</td>';
                    echo '<td>' . $row['uses'] . '</td>';
                    echo '<td>' . $row['expiry_date'] . '</td>';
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
                    echo '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteCouponModal" onclick="openDeleteCouponModal(' .
                        $row['id'] . ', ' .
                        "'" . addslashes(htmlspecialchars($row['code'], ENT_QUOTES)) . "'" .
                    ')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>';
                    echo '</td>';
                    echo '</tr>';
                }
                if ($index === 1) {
                    echo '<tr><td colspan="9">لا يوجد كوبونات</td></tr>';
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
                <form method="POST" action="" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">كود الكوبون</label>
                        <input type="text" name="code" class="form-control" required placeholder="مثال: SAVE20 أو DISCOUNT50">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">نوع الخصم</label>
                        <select name="discount_type" class="form-control" required>
                            <option value="percentage">نسبة مئوية %</option>
                            <option value="fixed">مبلغ ثابت</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">قيمة الخصم</label>
                        <input type="number" name="discount_value" class="form-control" required min="1" step="0.01" placeholder="مثال: 20 أو 50">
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
                <form method="POST" action="" class="row g-3">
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
                <form method="POST" action="" style="display: inline;">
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
</script>
<script>
$(document).ready(function(){
    function applyCustomTableDark(){
        $('.custom-table').css({
            'background':'#23272f',
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table th').css({
            'background':'#1DD1A1',
            'color':'#fff',
            'border-color':'#444'
        });
        $('.custom-table td').css({
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','#23272f');
        $('.custom-table tbody tr:hover').css('background','#333');
    }
    function removeCustomTableDark(){
        $('.custom-table').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table th').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table td').css({
            'color':'',
            'border-color':''
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','');
        $('.custom-table tbody tr:hover').css('background','');
    }
    if(localStorage.getItem('darkmode')==='on') applyCustomTableDark();
    window.enableDark = (function(orig){
        return function(){ orig && orig(); applyCustomTableDark(); };
    })(window.enableDark);
    window.disableDark = (function(orig){
        return function(){ orig && orig(); removeCustomTableDark(); };
    })(window.disableDark);
});
</script>
<?php include 'includes/footer.php'; ?>
