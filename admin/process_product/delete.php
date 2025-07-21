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
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
require_once '../../config.php';
require_once '../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) && isset($_POST['product_id'])) {
    $id = intval($_POST['product_id']);

    // جلب اسم الصورة من قاعدة البيانات علشان نحذفها كمان من السيرفر
    $q = mysqli_query($conn, "SELECT images FROM products WHERE id = $id");
    if ($q && $row = mysqli_fetch_assoc($q)) {
        $image = $row['images'];
        $image_path = 'uploads/products/' . $image;
        if (!empty($image) && file_exists($image_path)) {
            @unlink($image_path); // حذف الصورة من السيرفر
        }
    }

    // تنفيذ الحذف من قاعدة البيانات
    $delete = mysqli_query($conn, "DELETE FROM products WHERE id = $id");

    if ($delete) {
        $_SESSION['success'] = 'تم حذف المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'فشل في حذف المنتج: ' . mysqli_error($conn);
    }

    header('Location: ../products.php');
    exit();
}

?>