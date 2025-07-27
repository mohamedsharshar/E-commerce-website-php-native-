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

// التحقق من الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        $_SESSION['error'] = 'معرف الكوبون غير موجود.';
        header("Location: ../coupons.php");
        exit;
    }

    $id = intval($_POST['id']);

    $query = "DELETE FROM coupons WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'تم حذف الكوبون بنجاح.';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف الكوبون: ' . mysqli_error($conn);
    }

    header("Location: ../coupons.php");
    exit;
} else {
    $_SESSION['error'] = 'تم الوصول للصفحة بطريقة غير صحيحة.';
    header("Location: ../coupons.php");
    exit;
}
