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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all_categories'])) {

    // 1. جلب كل الصور المرتبطة بالتصنيفات
    $query = "SELECT images FROM categories";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $image = $row['images'];
            if (!empty($image)) {
                $image_path = '../uploads/categories/' . $image;
                if (file_exists($image_path)) {
                    unlink($image_path); 
                }
            }
        }
    }

    // 2. حذف كل التصنيفات من الجدول
    $delete_query = "DELETE FROM categories";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success'] = 'تم حذف جميع التصنيفات بنجاح.';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف التصنيفات: ' . mysqli_error($conn);
    }

    mysqli_close($conn);
    header('Location: ../categories.php');
    exit();
} else {
    $_SESSION['error'] = 'طلب غير صالح.';
    header('Location: ../categories.php');
    exit();
}
?>
