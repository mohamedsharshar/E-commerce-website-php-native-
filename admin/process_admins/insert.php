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

// Handle POST request for adding admin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "طلب غير صالح. يرجى المحاولة مرة أخرى.";
        header('Location: ../admins.php');
        exit();
    }

    // Sanitize and validate inputs
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $confirm_password_raw = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';
    $is_active = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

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

    if (empty($password_raw)) {
        $errors[] = "كلمة المرور مطلوبة.";
    } elseif (strlen($password_raw) < 8) {
        $errors[] = "كلمة المرور يجب أن تكون 8 أحرف على الأقل.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password_raw)) {
        $errors[] = "كلمة المرور يجب أن تحتوي على حرف كبير وحرف صغير ورقم على الأقل.";
    }

    if ($password_raw !== $confirm_password_raw) {
        $errors[] = "كلمتا المرور غير متطابقتين.";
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

    // Check email uniqueness in admins table
    $check_email_stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE email = ?");
    mysqli_stmt_bind_param($check_email_stmt, "s", $email);
    mysqli_stmt_execute($check_email_stmt);
    $result = mysqli_stmt_get_result($check_email_stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['error'] = "البريد الإلكتروني مسجل مسبقاً.";
        mysqli_stmt_close($check_email_stmt);
        header('Location: ../admins.php');
        exit();
    }
    mysqli_stmt_close($check_email_stmt);

    // Hash password
    $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);

    // Insert admin
    $current_time = date('Y-m-d H:i:s');
    $insert_stmt = mysqli_prepare($conn, "INSERT INTO admins (name, email, password, role, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($insert_stmt) {
        mysqli_stmt_bind_param($insert_stmt, "ssssiss", $name, $email, $password_hash, $role, $is_active, $current_time, $current_time);

        if (mysqli_stmt_execute($insert_stmt)) {
            $_SESSION['success'] = "تم إضافة الأدمن بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء إضافة الأدمن. يرجى المحاولة مرة أخرى.";
        }

        mysqli_stmt_close($insert_stmt);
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
