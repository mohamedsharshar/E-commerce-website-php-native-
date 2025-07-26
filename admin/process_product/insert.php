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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $category_id = intval($_POST['category_id']);
    $brand_id = !empty($_POST['brand_id']) ? intval($_POST['brand_id']) : 'NULL';
    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = 'prod_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/products/' . $image_name);
    }

    // إدخال البيانات
    $sql = "INSERT INTO products (name, description, price, quantity, images, category_id, brand_id) 
            VALUES ('$name', '$description', $price, $quantity, '$image_name', $category_id, $brand_id)";
    if (mysqli_query($conn, $sql)) {
        $msg = "<div class='alert alert-success'>تم إضافة المنتج بنجاح!</div>";
        header("Location:../products.php");
        echo $msg;

        exit;
    } else {
        $msg = "<div class='alert alert-danger'>خطأ في الإضافة: " . mysqli_error($conn) . "</div>";
    }
}
?>
