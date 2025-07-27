<?php
// إعدادات الأمان للجلسة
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

require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all_coupons'])) {
    $deleteQuery = "DELETE FROM coupons";
    if (mysqli_query($conn, $deleteQuery)) {
        $_SESSION['success'] = "تم حذف جميع الكوبونات بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء حذف الكوبونات: " . mysqli_error($conn);
    }

    header("Location: ../coupons.php");
    exit;
} else {
    $_SESSION['error'] = "تم الوصول للصفحة بطريقة غير صحيحة.";
    header("Location: ../coupons.php");
    exit;
}
