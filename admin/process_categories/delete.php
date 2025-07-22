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


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        $_SESSION['error'] = 'معرف التصنيف غير صحيح.';
        header('Location: ../categories.php');
        exit();
    }

    // Get image name before deletion
    $stmt = $conn->prepare("SELECT images FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    $stmt->close();

    // Delete the category
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Delete image file if exists
        if (!empty($category['images'])) {
            $image_path = '../uploads/categories/' . $category['images'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        $_SESSION['success'] = 'تم حذف التصنيف بنجاح.';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف التصنيف: ' . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header('Location: ../categories.php');
    exit();
}
?>