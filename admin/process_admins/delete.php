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
        $_SESSION['error'] = "غير مصرح لك بالحذف.";
        header('Location: ../admins.php');
        exit();
    }

    $admin_id = isset($_POST['admin_id']) ? (int)$_POST['admin_id'] : 0;
    $current_admin_id = $_SESSION['admin']['id'] ?? 0;

    if ($admin_id === $current_admin_id) {
        $_SESSION['error'] = "لا يمكنك حذف نفسك.";
        header('Location: ../admins.php');
        exit();
    }

    $delete_stmt = mysqli_prepare($conn, "DELETE FROM admins WHERE id = ?");
    mysqli_stmt_bind_param($delete_stmt, "i", $admin_id);

    if ($delete_stmt) {
        if (mysqli_stmt_execute($delete_stmt)) {
            $_SESSION['success'] = "تم حذف الأدمن بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء حذف الأدمن. يرجى المحاولة مرة أخرى.";
        }
        mysqli_stmt_close($delete_stmt);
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
