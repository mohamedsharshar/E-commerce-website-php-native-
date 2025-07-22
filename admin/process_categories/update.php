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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($id) || empty($name) || empty($description)) {
        $_SESSION['error'] = 'جميع الحقول مطلوبة.';
        header('Location: ../categories.php');
        exit();
    }

    // Get current image name
    $stmt = $conn->prepare("SELECT images FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    $stmt->close();

    $imageName = $category['images'];

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed)) {
            $newImageName = uniqid('cat_', true) . '.' . $file_ext;
            $uploadPath = '../uploads/categories/' . $newImageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Delete old image if exists
                $oldPath = '../uploads/categories/' . $imageName;
                if (!empty($imageName) && file_exists($oldPath)) {
                    unlink($oldPath);
                }
                $imageName = $newImageName;
            } else {
                $_SESSION['error'] = 'فشل رفع الصورة الجديدة.';
                header('Location: ../categories.php');
                exit();
            }
        } else {
            $_SESSION['error'] = 'امتداد الصورة غير مدعوم. الامتدادات المسموحة: jpg, jpeg, png, webp.';
            header('Location: ../categories.php');
            exit();
        }
    }

    // Update the category
    $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, images = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $description, $imageName, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'تم تعديل التصنيف بنجاح.';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء التعديل: ' . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header('Location: ../categories.php');
    exit();
}
