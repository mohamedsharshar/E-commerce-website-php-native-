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

// معالجة إضافة الكوبون
if (isset($_POST['add_coupon'])) {
    $code = $_POST['code'];
    $discount_type = $_POST['discount_type'];
    $discount_value = floatval($_POST['discount_value']);
    $max_uses = (!empty($_POST['max_uses'])) ? intval($_POST['max_uses']) : null;
    $expiry_date = $_POST['expiry_date'];
    $status = isset($_POST['status']) ? 1 : 0;

    // استخدام prepared statement
    $stmt = $conn->prepare("INSERT INTO coupons (code, discount_type, discount_value, max_uses, expiry_date, status) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        $_SESSION['error'] = "تحضير الاستعلام فشل: " . $conn->error;
        header("Location: ../coupons.php");
        exit();
    }

    $stmt->bind_param("ssdssi", $code, $discount_type, $discount_value, $max_uses, $expiry_date, $status);

    try {
        $stmt->execute();
        $_SESSION['success'] = "تمت إضافة الكوبون بنجاح.";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) { // Duplicate entry error code
            $_SESSION['error'] = "كود الكوبون موجود بالفعل.";
        } else {
            $_SESSION['error'] = "فشل في الإضافة: " . $e->getMessage();
        }
    }

    $stmt->close();
    $conn->close();

    header("Location: ../coupons.php");
    exit();
} else {
    $_SESSION['error'] = "تم الوصول إلى الصفحة بشكل غير صحيح.";
    header("Location: ../coupons.php");
    exit();
}
