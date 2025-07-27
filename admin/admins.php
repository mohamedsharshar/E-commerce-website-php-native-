<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once '../config.php';

// إذا كانت الجلسة نص فقط (مثلاً الإيميل)، حاول جلب بيانات الأدمن من قاعدة البيانات
if (isset($_SESSION['admin']) && !is_array($_SESSION['admin'])) {
$admin_email = $_SESSION['admin'];
$query = "SELECT * FROM admins WHERE email = '" . mysqli_real_escape_string($conn, $admin_email) . "' LIMIT 1";
$result = mysqli_query($conn, $query);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $_SESSION['admin'] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'role' => $row['role'],
        'email' => $row['email']
    ];
} else {
    unset($_SESSION['admin']);
    header('location:login.php');
    exit();
}
}
if (!isset($_SESSION['admin']) || !is_array($_SESSION['admin']) || !isset($_SESSION['admin']['id'], $_SESSION['admin']['role'])) {
header('location:login.php');
exit();
}

$current_admin_id = $_SESSION['admin']['id'];
$current_admin_role = $_SESSION['admin']['role'];
?>
<!DOCTYPE html>
<html lang="ar">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إدارة الأدمنز</title>
<link rel="stylesheet" href="./css/admins.css">
<style>
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        border: none;
    }

  body.dark-mode .search input::placeholder {
      color: #fff;
    }
</style>
</head>

<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<div class="content">
    <div class="container">
        <h1 class="text-center mb-4" style="color: var(--primary-color);">الأدمنز</h1>
        <div class="search d-flex justify-content-between align-items-center mb-3 gap-2 ">
            <form method="get" action="" class="d-flex w-100 gap-2" style="flex-wrap:nowrap;">
                <div class="input-group position-relative" style="flex:1;">
                    <input type="search" name="search" id="searchInput" class="form-control" placeholder="ابحث عن ادمن بالاسم و البريد و الحالة و التاريخ والدور" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right:2.5rem;">
                    <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>
                    <?php endif; ?>
                </div>
                <button class="btn btn-primary" type="submit">ابحث</button>
            </form>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5>إدارة الأدمنز</h5>
                <small>
                    <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> > الأدمنز
                </small>
            </div>
            <?php if ($current_admin_role === 'superadmin'): ?>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal"
                    style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);">
                    <i class="fa fa-plus me-2"></i>إضافة أدمن جديد
                </button>
            <?php endif; ?>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                <i class="fa fa-check-circle me-2"></i>
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" style="background: var(--error-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                <i class="fa fa-exclamation-circle me-2"></i>
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
    </div>
    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="addAdminModalLabel" style="font-weight: 600;">
                        <i class="fa fa-user-plus me-2"></i>إضافة أدمن جديد
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="./process_admins/insert.php" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">اسم الأدمن</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">البريد الإلكتروني</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">كلمة المرور</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirm_password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">تأكيد كلمة المرور</label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الدور</label>
                                <select name="role" id="role" class="form-control" required>
                                    <option value="admin">أدمن</option>
                                    <option value="moderator">مودريتور</option>
                                    <option value="superadmin">سوبر أدمن</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="is_active" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الحالة</label>
                                <select name="is_active" id="is_active" class="form-control" required>
                                    <option value="1">مفعل</option>
                                    <option value="0">غير مفعل</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin-left: 10px;">إلغاء</button>
                                <button type="submit" name="add_admin" class="btn btn-success">إضافة</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Admin Modal -->
    <div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editAdminModalLabel" style="font-weight: 600;">
                        <i class="fa fa-edit me-2"></i>تعديل بيانات الأدمن
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="./process_admins/update.php" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                        <input type="hidden" id="edit_admin_id" name="admin_id">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">اسم الأدمن</label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_email" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">البريد الإلكتروني</label>
                                <input type="email" name="email" id="edit_email" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">كلمة المرور الجديدة (اختياري)</label>
                                <input type="password" name="password" id="edit_password" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_confirm_password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">تأكيد كلمة المرور</label>
                                <input type="password" name="confirm_password" id="edit_confirm_password" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_role" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الدور</label>
                                <select name="role" id="edit_role" class="form-control" required>
                                    <option value="admin">أدمن</option>
                                    <option value="moderator">مودريتور</option>
                                    <option value="superadmin">سوبر أدمن</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_is_active" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الحالة</label>
                                <select name="is_active" id="edit_is_active" class="form-control" required>
                                    <option value="1">مفعل</option>
                                    <option value="0">غير مفعل</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin-left: 10px;">إلغاء</button>
                                <button type="submit" name="edit_admin" class="btn btn-success">حفظ التعديلات</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Admin Modal -->
    <div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-labelledby="deleteAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="deleteAdminModalLabel" style="font-weight: 600;">
                        <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px; text-align: center;">
                    <div style="margin-bottom: 20px;">
                        <i class="fa fa-user-times" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                    </div>
                    <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا الأدمن؟</h6>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">
                        سيتم حذف الأدمن: <strong id="delete_admin_name" style="color: var(--text-primary);"></strong><br>
                        البريد الإلكتروني: <strong id="delete_admin_email" style="color: var(--text-primary);"></strong>
                    </p>
                    <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                        <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                    </p>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <form method="POST" action="./process_admins/delete.php" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <input type="hidden" id="delete_admin_id" name="admin_id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
                            <i class="fa fa-times me-2"></i>إلغاء
                        </button>
                        <button type="submit" name="delete_admin" class="btn btn-danger" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                            <i class="fa fa-trash me-2"></i>حذف الأدمن
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="users-table">
        <div class="container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الأدمن</th>
                        <th>البريد الإلكتروني</th>
                        <th>الدور</th>
                        <th>الحالة</th>
                        <th>تاريخ التسجيل</th>
                        <th>آخر تعديل</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $search_escaped = mysqli_real_escape_string($conn, $search);
    $query = "SELECT * FROM admins WHERE name LIKE '%$search_escaped%' OR email LIKE '%$search_escaped%' OR role LIKE '%$search_escaped%' OR (is_active = 1 AND 'مفعل' LIKE '%$search_escaped%') OR (is_active = 0 AND 'غير مفعل' LIKE '%$search_escaped%') OR created_at LIKE '%$search_escaped%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM admins ORDER BY id DESC";
}
$result = mysqli_query($conn, $query);
$index = 1;
if (mysqli_num_rows($result) > 0) {
    while ($admin = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . $index++ . '</td>';
        echo '<td>' . htmlspecialchars($admin['name']) . '</td>';
        echo '<td>' . htmlspecialchars($admin['email']) . '</td>';
        echo '<td>' . htmlspecialchars($admin['role']) . '</td>';
echo '<td>' . ($admin['is_active'] ? 'مفعل' : 'غير مفعل') . '</td>';
        echo '<td>' . htmlspecialchars($admin['created_at']) . '</td>';
        echo '<td>' . htmlspecialchars($admin['updated_at']) . '</td>';
        echo '<td>';
        // صلاحيات السوبر أدمن فقط
if ($current_admin_role === 'superadmin') {
    // لا يمكن للسوبر أدمن حذف نفسه
    if ($admin['id'] != $current_admin_id) {
        $js_name = addslashes(htmlspecialchars($admin['name'], ENT_QUOTES));
        $js_email = addslashes(htmlspecialchars($admin['email'], ENT_QUOTES));
        $js_role = addslashes($admin['role']);
        $js_is_active = (int)$admin['is_active'];
echo '<form method="POST" action="./process_admins/toggle.php" style="display:inline;">';
echo '<input type="hidden" name="csrf_token" value="' . (isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '') . '">';
echo '<input type="hidden" name="admin_id" value="' . (int)$admin['id'] . '">';
echo '<button type="submit" name="toggle_active" title="' . ($admin['is_active'] ? 'إلغاء التفعيل' : 'تفعيل') . '" style="background:transparent;border:none;cursor:pointer;color:' . ($admin['is_active'] ? '#38A169' : '#E53E3E') . ';margin:0 2px;">';
echo '<i class="fa ' . ($admin['is_active'] ? 'fa-toggle-on' : 'fa-toggle-off') . '"></i>';
echo '</button>';
echo '</form>';
        echo '<button type="button" data-bs-toggle="modal" data-bs-target="#editAdminModal" onclick="openEditModal(' . $admin['id'] . ', \'' . $js_name . '\', \'' . $js_email . '\', \'' . $js_role . '\', ' . $js_is_active . ')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>';
        echo '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteAdminModal" onclick="openDeleteModal(' . $admin['id'] . ', \'' . $js_name . '\', \'' . $js_email . '\')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>';
    } else {
        echo '<span style="color:#aaa;">---</span>';
    }
} else {
    // الأدمن العادي/المودريتور لا يمكنه تعديل أو حذف أي أدمن
    echo '<span style="color:#aaa;">---</span>';
}
        echo '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="8">لا يوجد أدمنز</td></tr>';
}
?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // تم حذف كود زر clearSearch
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

    // Populate Edit Admin Modal with selected row data
    function openEditModal(id, name, email, role, is_active) {
        document.getElementById('edit_admin_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        document.getElementById('edit_is_active').value = is_active;

        // Clear password fields
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_confirm_password').value = '';
    }

    // Populate Delete Admin Modal with selected row data
    function openDeleteModal(id, name, email) {
        document.getElementById('delete_admin_id').value = id;
        document.getElementById('delete_admin_name').textContent = name;
        document.getElementById('delete_admin_email').textContent = email;
    }
</script>
<?php include './includes/footer.php'; ?>
</body>

</html>