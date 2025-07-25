<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// إعدادات الكوكيز للسيشن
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

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

require_once '../../config.php';
require_once '../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get all brand images
    $result = mysqli_query($conn, "SELECT image FROM brands");
    if ($result) {
        while ($brand = mysqli_fetch_assoc($result)) {
            $image = $brand['image'];
            if ($image && file_exists('../../uploads/brands/' . $image)) {
                unlink('../../uploads/brands/' . $image);
            }
        }
    }

    // Delete all brands
    $delete_all = mysqli_query($conn, "DELETE FROM brands");
    if ($delete_all) {
        $_SESSION['success'] = "تم حذف جميع الماركات بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء حذف جميع الماركات.";
    }
} else {
    $_SESSION['error'] = "طلب غير صالح.";
}

header('Location: ../brands.php');
exit();
?>
