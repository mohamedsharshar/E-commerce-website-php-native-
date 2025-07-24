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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $image_name = '';
    
    // التعامل مع رفع الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_info = pathinfo($_FILES['image']['name']);
        $ext = strtolower($file_info['extension']);
        
        // التحقق من امتداد الملف
        if (in_array($ext, $allowed_extensions)) {
            // التحقق من حجم الملف (مثلاً 5MB كحد أقصى)
            if ($_FILES['image']['size'] <= 5 * 1024 * 1024) {
                $image_name = 'brand_' . uniqid() . '.' . $ext;
                $upload_dir = '../uploads/brands/';
                
                // إنشاء المجلد إذا لم يكن موجوداً
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $upload_path = $upload_dir . $image_name;
                
                // نقل الملف المرفوع
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    // تم رفع الصورة بنجاح
                } else {
                    $_SESSION['error'] = 'حدث خطأ أثناء رفع الصورة!';
                    header('Location: ../brands.php');
                    exit();
                }
            } else {
                $_SESSION['error'] = 'حجم الصورة كبير جداً! الحد الأقصى 5MB';
                header('Location: ../brands.php');
                exit();
            }
        } else {
            $_SESSION['error'] = 'نوع الملف غير مدعوم! يُسمح فقط بـ: ' . implode(', ', $allowed_extensions);
            header('Location: ../brands.php');
            exit();
        }
    }
    
    // إدراج البيانات في قاعدة البيانات
    $sql = "INSERT INTO brands (name, image) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $name, $image_name);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'تمت إضافة الماركة بنجاح!';
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء إضافة الماركة: ' . mysqli_error($conn);
            
            // حذف الصورة المرفوعة في حالة فشل الإدراج
            if ($image_name && file_exists($upload_path)) {
                unlink($upload_path);
            }
        }
        
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error'] = 'حدث خطأ في الاستعلام: ' . mysqli_error($conn);
        
        // حذف الصورة المرفوعة في حالة فشل الاستعلام
        if ($image_name && file_exists($upload_path)) {
            unlink($upload_path);
        }
    }
    
    header('Location: ../brands.php');
    exit();
}

// إذا لم يكن الطلب POST، إعادة توجيه إلى صفحة الماركات
header('Location: ../brands.php');
exit();
?>
