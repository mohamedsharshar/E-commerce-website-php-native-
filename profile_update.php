<?php
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_name('user_session');
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include the config file
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Sanitize and validate input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $birthdate = $_POST['birthdate'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $nationality = trim($_POST['nationality'] ?? '');
    
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors[] = 'الاسم الكامل مطلوب';
    } elseif (strlen($name) < 2) {
        $errors[] = 'الاسم يجب أن يكون أكثر من حرفين';
    } elseif (strlen($name) > 100) {
        $errors[] = 'الاسم طويل جداً';
    }
    
    if (empty($email)) {
        $errors[] = 'البريد الإلكتروني مطلوب';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صحيح';
    }
    
    if (!empty($phone)) {
        $phone_pattern = '/^(\+20|20|0)?(10|11|12|15)[0-9]{8}$/';
        if (!preg_match($phone_pattern, $phone)) {
            $errors[] = 'رقم الهاتف المصري غير صحيح';
        }
    }
    
    if (!empty($birthdate)) {
        $birth_timestamp = strtotime($birthdate);
        if (!$birth_timestamp || $birth_timestamp > time()) {
            $errors[] = 'تاريخ الميلاد غير صحيح';
        }
    }
    
    // Check if email already exists for another user
    if (empty($errors)) {
        $query = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = 'البريد الإلكتروني مستخدم بالفعل';
        }
    }
    
    // Handle avatar upload
    $avatar_filename = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/avatars/';
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_info = pathinfo($_FILES['avatar']['name']);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower($file_info['extension']);
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $errors[] = 'نوع الملف غير مدعوم. يرجى اختيار صورة JPG أو PNG أو GIF';
        } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'حجم الملف كبير جداً. الحد الأقصى 2MB';
        } else {
            // Generate unique filename
            $avatar_filename = $user_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $avatar_filename;
            
            if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                $errors[] = 'فشل في رفع الصورة';
                $avatar_filename = null;
            }
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['profile_error'] = implode('<br>', $errors);
        header('Location: profile.php');
        exit();
    }
    
    // Update user data
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $phone = mysqli_real_escape_string($conn, $phone);
    
    $sql = "UPDATE users SET name = '$name', email = '$email', phone = '$phone'";
    
    if ($avatar_filename) {
        $avatar_filename = mysqli_real_escape_string($conn, $avatar_filename);
        $sql .= ", avatar = '$avatar_filename'";
    }
    
    $sql .= ", updated_at = NOW() WHERE id = $user_id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['profile_success'] = 'تم تحديث الملف الشخصي بنجاح';
        header('Location: profile.php');
        exit();
    } else {
        $_SESSION['profile_error'] = 'خطأ في تحديث البيانات، حاول مرة أخرى';
        header('Location: profile.php');
        exit();
    }
} else {
    header('Location: profile.php');
    exit();
}
?>