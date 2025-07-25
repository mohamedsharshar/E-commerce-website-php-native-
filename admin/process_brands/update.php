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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brand_id']) && isset($_POST['name'])) {
    $brand_id = (int)$_POST['brand_id'];
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));

    // Get current brand image
    $result = mysqli_query($conn, "SELECT image FROM brands WHERE id = $brand_id");
    if ($result && mysqli_num_rows($result) > 0) {
        $brand = mysqli_fetch_assoc($result);
        $current_image = $brand['image'];

        $new_image = $current_image;

        // Handle image upload if exists
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/admin/uploads/brands/';
                if (!is_dir($upload_dir)) {
                    if (!mkdir($upload_dir, 0755, true)) {
                        $_SESSION['error'] = "فشل في إنشاء مجلد رفع الصور.";
                        header('Location: ../brands.php');
                        exit();
                    }
                }
                if (!is_writable($upload_dir)) {
                    $_SESSION['error'] = "مجلد رفع الصور غير قابل للكتابة.";
                    header('Location: ../brands.php');
                    exit();
                }
                $file_tmp = $_FILES['image']['tmp_name'];
                $file_name = basename($_FILES['image']['name']);
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (in_array($file_ext, $allowed_ext)) {
                    $new_file_name = 'brand_' . uniqid() . '.' . $file_ext;
                    $destination = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $destination)) {
                        // Delete old image file
                        if ($current_image && file_exists($upload_dir . $current_image)) {
                            unlink($upload_dir . $current_image);
                        }
                        $new_image = $new_file_name;
                    } else {
                        $upload_error = error_get_last();
                        $_SESSION['error'] = "فشل في رفع صورة الماركة. Error: " . ($upload_error ? $upload_error['message'] : 'Unknown error');
                        header('Location: ../brands.php');
                        exit();
                    }
                } else {
                    $_SESSION['error'] = "نوع ملف الصورة غير مدعوم.";
                    header('Location: ../brands.php');
                    exit();
                }
            }

        // Update brand record
        $query = "UPDATE brands SET name = '$name', image = " . ($new_image ? "'$new_image'" : "NULL") . " WHERE id = $brand_id";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "تم تحديث بيانات الماركة بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء تحديث بيانات الماركة.";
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
