<?php
// Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session cookie settings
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

// Check admin session
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../../config.php';
require_once '../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "طلب غير صالح. يرجى المحاولة مرة أخرى.";
        header('Location: ../admins.php');
        exit();
    }

    $current_admin_role = $_SESSION['admin']['role'] ?? '';
    if ($current_admin_role !== 'superadmin') {
        $_SESSION['error'] = "غير مصرح لك بالتعديل.";
        header('Location: ../admins.php');
        exit();
    }

    $admin_id = isset($_POST['admin_id']) ? (int)$_POST['admin_id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $is_active = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
    $password_raw = $_POST['password'] ?? '';
    $confirm_password_raw = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (empty($name)) {
        $errors[] = "اسم الأدمن مطلوب.";
    } elseif (strlen($name) < 2) {
        $errors[] = "اسم الأدمن يجب أن يكون أكثر من حرفين.";
    } elseif (strlen($name) > 100) {
        $errors[] = "اسم الأدمن طويل جداً.";
    }

    if (empty($email)) {
        $errors[] = "البريد الإلكتروني مطلوب.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "البريد الإلكتروني غير صحيح.";
    } elseif (strlen($email) > 255) {
        $errors[] = "البريد الإلكتروني طويل جداً.";
    }

    if (!empty($password_raw)) {
        if (strlen($password_raw) < 8) {
            $errors[] = "كلمة المرور يجب أن تكون 8 أحرف على الأقل.";
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password_raw)) {
            $errors[] = "كلمة المرور يجب أن تحتوي على حرف كبير وحرف صغير ورقم على الأقل.";
        }
        if ($password_raw !== $confirm_password_raw) {
            $errors[] = "كلمتا المرور غير متطابقتين.";
        }
    }

    if (!in_array($role, ['admin', 'moderator', 'superadmin'])) {
        $errors[] = "الدور غير صالح.";
    }

    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
        header('Location: ../admins.php');
        exit();
    }

    // Escape inputs for SQL
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $role = mysqli_real_escape_string($conn, $role);

    // Check if email is used by another admin
    $check_email_stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE email = ? AND id != ?");
    mysqli_stmt_bind_param($check_email_stmt, "si", $email, $admin_id);
    mysqli_stmt_execute($check_email_stmt);
    $result = mysqli_stmt_get_result($check_email_stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['error'] = "البريد الإلكتروني مستخدم بالفعل من قبل أدمن آخر.";
        mysqli_stmt_close($check_email_stmt);
        header('Location: ../admins.php');
        exit();
    }
    mysqli_stmt_close($check_email_stmt);

    // Build update query
    if (!empty($password_raw)) {
        $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);
        $update_stmt = mysqli_prepare($conn, "UPDATE admins SET name = ?, email = ?, role = ?, is_active = ?, password = ?, updated_at = ? WHERE id = ?");
        $updated_at = date('Y-m-d H:i:s');
mysqli_stmt_bind_param($update_stmt, "sssissi", $name, $email, $role, $is_active, $password_hash, $updated_at, $admin_id);
    } else {
        $update_stmt = mysqli_prepare($conn, "UPDATE admins SET name = ?, email = ?, role = ?, is_active = ?, updated_at = ? WHERE id = ?");
        $updated_at = date('Y-m-d H:i:s');
        mysqli_stmt_bind_param($update_stmt, "sssisi", $name, $email, $role, $is_active, $updated_at, $admin_id);
    }

    if ($update_stmt) {
        if (mysqli_stmt_execute($update_stmt)) {
            $_SESSION['success'] = "تم تعديل بيانات الأدمن بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء تعديل بيانات الأدمن. يرجى المحاولة مرة أخرى.";
        }
        mysqli_stmt_close($update_stmt);
    } else {
        $_SESSION['error'] = "حدث خطأ في النظام. يرجى المحاولة مرة أخرى.";
    }

    header('Location: ../admins.php');
    exit();
}

// Invalid access
$_SESSION['error'] = "طلب غير صالح.";
header('Location: ../admins.php');
exit();
?>
