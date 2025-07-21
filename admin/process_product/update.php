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

// معالجة تحديث المنتج من المودال
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'], $_POST['product_id'])) {
    $id = intval($_POST['product_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $brand_id = !empty($_POST['brand_id']) ? intval($_POST['brand_id']) : null;

    $image_sql = '';
    $image_name = '';

    // جلب الصورة القديمة
    $old = mysqli_query($conn, "SELECT images FROM products WHERE id = $id");
    if ($old && $old_row = mysqli_fetch_assoc($old)) {
        $image_name = $old_row['images'];
    }

    // لو تم رفع صورة جديدة
    if (!empty($_FILES['image']['name'])) {
        $dir = '../uploads/products/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = 'مسموح فقط بصيغ JPG, PNG, GIF, WEBP';
            header('Location: ../products.php');
            exit;
        }

        $new_image = 'prod_' . uniqid() . '.' . $ext;
        $target = $dir . $new_image;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $_SESSION['error'] = 'فشل رفع الصورة';
            header('Location: ../products.php');
            exit;
        }

        if (!empty($image_name) && file_exists($dir . $image_name)) {
            @unlink($dir . $image_name);
        }

        $image_name = $new_image;
        $image_sql = ", images=?";
    }

    // إنشاء الاستعلام باستخدام prepared statement
    $sql = "UPDATE products SET name=?, price=?, quantity=?, description=?, category_id=?, brand_id=? $image_sql WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        if ($image_sql) {
            mysqli_stmt_bind_param($stmt, 'sdissssi', $name, $price, $quantity, $description, $category_id, $brand_id, $image_name, $id);
        } else {
            mysqli_stmt_bind_param($stmt, 'sdisssi', $name, $price, $quantity, $description, $category_id, $brand_id, $id);
        }

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'تم تعديل المنتج بنجاح';
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء تعديل المنتج: ' . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error'] = 'فشل في تحضير الاستعلام: ' . mysqli_error($conn);
    }

    header('Location: ../products.php');
    exit();
}


?>