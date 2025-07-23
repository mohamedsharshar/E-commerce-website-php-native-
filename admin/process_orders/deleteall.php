<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all_orders'])) {
    // Delete all orders from the database
    $delete_query = "DELETE FROM orders";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success'] = "تم حذف جميع الطلبات بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء حذف الطلبات: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = "طلب غير صالح.";
}

// Redirect back to orders page
header("Location: ../orders.php");
exit();
?>
