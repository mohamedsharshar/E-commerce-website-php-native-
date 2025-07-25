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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brand_id'])) {
    $brand_id = (int)$_POST['brand_id'];

    // Get brand image filename
    $result = mysqli_query($conn, "SELECT image FROM brands WHERE id = $brand_id");
    if ($result && mysqli_num_rows($result) > 0) {
        $brand = mysqli_fetch_assoc($result);
        $image = $brand['image'];

        // Delete brand record
        $delete = mysqli_query($conn, "DELETE FROM brands WHERE id = $brand_id");
        if ($delete) {
            // Delete image file if exists
            if ($image && file_exists('../../uploads/brands/' . $image)) {
                unlink('../../uploads/brands/' . $image);
            }
            $_SESSION['success'] = "تم حذف الماركة بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء حذف الماركة.";
        }
    } else {
        $_SESSION['error'] = "الماركة غير موجودة.";
    }
} else {
    $_SESSION['error'] = "طلب غير صالح.";
}

header('Location: ../brands.php');
exit();
?>
