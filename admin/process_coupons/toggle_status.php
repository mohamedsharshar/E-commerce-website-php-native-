<?php


// إظهار الأخطاء للتصحيح
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// إعداد السيشن والكوكيز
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

include '../../config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coupon_id'])) {
    $coupon_id = (int)$_POST['coupon_id'];

    // جلب حالة الكوبون الحالية
    $query = "SELECT status FROM coupons WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $coupon_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($coupon = mysqli_fetch_assoc($result)) {
        $new_status = $coupon['status'] ? 0 : 1;

        // تحديث الحالة
        $update_query = "UPDATE coupons SET status = ? WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($update_stmt, "ii", $new_status, $coupon_id);
        mysqli_stmt_execute($update_stmt);

        $_SESSION['success'] = "تم تحديث حالة الكوبون بنجاح.";
    } else {
        $_SESSION['error'] = "الكوبون غير موجود.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    $_SESSION['error'] = "تم الوصول إلى الصفحة بشكل غير صحيح.";
}

// إعادة التوجيه
header("Location: ../coupons.php");
exit;
