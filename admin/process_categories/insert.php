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
    header('Location: login.php');
    exit();
}
require_once '../../config.php';
require_once '../../vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = 'cat_' . uniqid() . '.' . $ext;
        $upload_path = '../../admin/uploads/categories/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
    }
    $sql = "INSERT INTO categories (name, description, images) VALUES ('$name', '$description', '$image_name')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $_SESSION['success'] = 'تمت إضافة التصنيف بنجاح!';
        header('Location: ../categories.php');
        exit();
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء إضافة التصنيف: ' . mysqli_error($conn);
        header('Location: ../categories.php');
        exit();
    }
}







