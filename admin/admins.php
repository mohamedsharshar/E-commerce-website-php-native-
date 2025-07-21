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

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_admin'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = $_POST['role'];
        $is_active = (int)$_POST['is_active'];
        if ($password !== $confirm_password) {
            $error = 'كلمتا المرور غير متطابقتين.';
        } elseif (empty($name) || empty($email) || empty($password)) {
            $error = 'جميع الحقول مطلوبة.';
        } else {
            $email = mysqli_real_escape_string($conn, $email);
            $check = mysqli_query($conn, "SELECT id FROM admins WHERE email='$email'");
            if (mysqli_num_rows($check) > 0) {
                $error = 'البريد الإلكتروني مستخدم بالفعل.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = mysqli_prepare($conn, "INSERT INTO admins (name, email, password, role, is_active) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'ssssi', $name, $email, $hash, $role, $is_active);
                if (mysqli_stmt_execute($stmt)) {
                    $success = 'تمت إضافة الأدمن بنجاح.';
                } else {
                    $error = 'حدث خطأ أثناء الإضافة.';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    // تعديل أدمن
    if (isset($_POST['edit_admin'])) {
        if ($current_admin_role !== 'superadmin') {
            $error = 'غير مصرح لك بالتعديل.';
        } else {
            $admin_id = (int)$_POST['admin_id'];
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $role = $_POST['role'];
            $is_active = (int)$_POST['is_active'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            if (empty($name) || empty($email)) {
                $error = 'جميع الحقول مطلوبة.';
            } elseif (!empty($password) && $password !== $confirm_password) {
                $error = 'كلمتا المرور غير متطابقتين.';
            } else {
                $email = mysqli_real_escape_string($conn, $email);
                $update = "UPDATE admins SET name='$name', email='$email', role='$role', is_active=$is_active WHERE id=$admin_id";
                if (!empty($password)) {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $update = "UPDATE admins SET name='$name', email='$email', role='$role', is_active=$is_active, password='$hash' WHERE id=$admin_id";
                }
                if (mysqli_query($conn, $update)) {
                    $success = 'تم تعديل بيانات الأدمن بنجاح.';
                } else {
                    $error = 'حدث خطأ أثناء التعديل.';
                }
            }
        }
    }
    // حذف أدمن
    if (isset($_POST['delete_admin'])) {
        if ($current_admin_role !== 'superadmin') {
            $error = 'غير مصرح لك بالحذف.';
        } else {
            $admin_id = (int)$_POST['admin_id'];
            if ($admin_id == $current_admin_id) {
                $error = 'لا يمكنك حذف نفسك.';
            } else {
                $del = mysqli_query($conn, "DELETE FROM admins WHERE id=$admin_id");
                if ($del) {
                    $success = 'تم حذف الأدمن بنجاح.';
                } else {
                    $error = 'حدث خطأ أثناء الحذف.';
                }
            }
        }
    }
    // عرض الرسائل
    if ($success) $_SESSION['success'] = $success;
    if ($error) $_SESSION['error'] = $error;
    header('Location: admins.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الأدمنز</title>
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
        /* Dark mode styles */
        body.dark-mode, body.dark-mode * {
            color: #fff !important;
        }
        body.dark-mode input, body.dark-mode textarea, body.dark-mode select {
            background: #222 !important;
            color: #fff !important;
        }
        body.dark-mode ::placeholder {
            color: #fff !important;
            opacity: 1 !important;
        }
        .container { margin: auto; width: 1200px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; direction: rtl; background-color: var(--card-bg); box-shadow: var(--shadow); border-radius: 8px; overflow: hidden; table-layout: fixed; }
        th, td { padding: 12px 16px; border-bottom: 1px solid var(--border-color); text-align: center; color: var(--text-primary); font-size: 15px; vertical-align: middle; word-break: break-word; }
        th { background-color: var(--primary-color); color: #fff; font-weight: 600; text-transform: uppercase; text-align: center !important; }
        tbody tr:nth-child(even) { background-color: var(--main-bg); }
        tbody tr:hover { background-color: rgb(178 188 197 / 0.2); color: #fff; cursor: pointer; transition: 0.2s ease-in-out; }
        h1 { color: var(--primary-color); text-align: center; margin-top: 30px; font-size: 28px; }
    </style>
</head>
<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<div class="content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5>إدارة الأدمنز</h5>
                <small>
                    <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; الأدمنز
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
                    <form method="POST" action="" class="row g-3">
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
                    <form method="POST" action="" class="row g-3">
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
                    <form method="POST" action="" style="display: inline;">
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
    <h1>الأدمنز</h1>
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
                $query = "SELECT * FROM admins ORDER BY id DESC";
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
function openEditModal(id, name, email, role, is_active) {
    document.getElementById('edit_admin_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_is_active').value = is_active;
    document.getElementById('edit_password').value = '';
    document.getElementById('edit_confirm_password').value = '';
}
function openDeleteModal(id, name, email) {
    document.getElementById('delete_admin_id').value = id;
    document.getElementById('delete_admin_name').textContent = name;
    document.getElementById('delete_admin_email').textContent = email;
}
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    if (password !== confirmPassword) {
        this.style.borderColor = 'var(--error-color)';
    } else {
        this.style.borderColor = 'var(--success-color)';
    }
});
document.getElementById('edit_confirm_password').addEventListener('input', function() {
    const password = document.getElementById('edit_password').value;
    const confirmPassword = this.value;
    if (password && confirmPassword && password !== confirmPassword) {
        this.style.borderColor = 'var(--error-color)';
    } else if (password && confirmPassword && password === confirmPassword) {
        this.style.borderColor = 'var(--success-color)';
    } else {
        this.style.borderColor = 'var(--border-color)';
    }
});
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
<?php include './includes/footer.php'; ?>
</body>
</html>