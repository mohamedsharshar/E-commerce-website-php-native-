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
require_once '../../vendor/autoload.php';

file_put_contents(__DIR__ . '/debug.txt', "وصل للملف\n", FILE_APPEND);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    file_put_contents(__DIR__ . '/debug.txt', "وصل POST\n", FILE_APPEND);
    if (isset($_POST['delete_all_products'])) {
        file_put_contents(__DIR__ . '/debug.txt', "زر الحذف موجود\n", FILE_APPEND);
        $res = mysqli_query($conn, "SELECT images FROM products");
        $dir = '../../uploads/products/';
        $deleted = 0;
        while ($r = mysqli_fetch_assoc($res)) {
            if (!empty($r['images']) && file_exists($dir . $r['images'])) {
                if (@unlink($dir . $r['images'])) {
                    $deleted++;
                }
            }
        }
        mysqli_query($conn, "DELETE FROM products");
        $_SESSION['success'] = 'تم حذف جميع المنتجات بنجاح (تم حذف ' . $deleted . ' صورة).';
        file_put_contents(__DIR__ . '/debug.txt', "تم الحذف: $deleted صورة\n", FILE_APPEND);
        header('Location: ../products.php');
        exit();
    } else {
        file_put_contents(__DIR__ . '/debug.txt', "زر الحذف غير موجود\n", FILE_APPEND);
        header('Location: ../products.php');
        exit();
    }
} else {
    file_put_contents(__DIR__ . '/debug.txt', "ليست POST\n", FILE_APPEND);
    header('Location: ../products.php');
    exit();
}

?>