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
    header('Location: login.php');
    exit();
}

require_once '../config.php';

if (isset($_POST['update'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param('si', $status, $order_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'تم تحديث حالة الطلب بنجاح.';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء تحديث حالة الطلب: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $_SESSION['error'] = 'طلب غير صالح.';
}

header('Location: ../orders.php');
exit();
?>