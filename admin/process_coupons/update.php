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

// التحقق من أن الطلب جاء من نموذج POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // التحقق من وجود معرف الكوبون
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        $_SESSION['error'] = 'معرف الكوبون غير موجود.';
        header("Location: ../coupons.php");
        exit;
    }

    $id = intval($_POST['id']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $discount_type = mysqli_real_escape_string($conn, $_POST['discount_type']);
    $discount_value = floatval($_POST['discount_value']);
    $max_uses = isset($_POST['max_uses']) && $_POST['max_uses'] !== '' ? intval($_POST['max_uses']) : 'NULL';
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $status = isset($_POST['status']) ? 1 : 0;

    // إنشاء جملة SQL
    $sql = "UPDATE coupons SET 
                code = '$code',
                discount_type = '$discount_type',
                discount_value = $discount_value,
                max_uses = " . ($max_uses === 'NULL' ? 'NULL' : $max_uses) . ",
                expiry_date = '$expiry_date',
                status = $status
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'تم تعديل الكوبون بنجاح.';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء التعديل: ' . mysqli_error($conn);
    }

    header("Location: ../coupons.php");
    exit;

} else {
    // تم الوصول بطريقة غير صحيحة
    $_SESSION['error'] = 'تم الوصول للصفحة بطريقة غير صحيحة.';
    header("Location: ../coupons.php");
    exit;
}
