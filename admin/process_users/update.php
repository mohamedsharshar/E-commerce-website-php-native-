<?php 
// Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session cookie settings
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

// Check admin session
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../../config.php';
require_once '../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    // Validate and sanitize input data
    $user_id = (int)$_POST['user_id'];
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Check if user exists
    $check_user = mysqli_query($conn, "SELECT id FROM users WHERE id = $user_id");
    if (mysqli_num_rows($check_user) == 0) {
        $_SESSION['error'] = "المستخدم غير موجود.";
        header('location:../users.php');
        exit();
    }
    
    // Check if email already exists for other users
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' AND id != $user_id");
    if (mysqli_num_rows($check_email) > 0) {
        $_SESSION['error'] = "البريد الإلكتروني مسجل مسبقاً لمستخدم آخر.";
        header('location:../users.php');
        exit();
    }
    
    // Validate password if provided
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $_SESSION['error'] = "كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
            header('location:../users.php');
            exit();
        }
        
        if ($password !== $confirm_password) {
            $_SESSION['error'] = "كلمة المرور وتأكيدها غير متطابقين.";
            header('location:../users.php');
            exit();
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $password_update = ", password = '$hashed_password'";
    } else {
        $password_update = "";
    }
    
    // Update user
    $current_time = date('Y-m-d H:i:s');
    $query = "UPDATE users SET name = '$name', email = '$email', updated_at = '$current_time'$password_update WHERE id = $user_id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم تحديث بيانات المستخدم بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء تحديث بيانات المستخدم: " . mysqli_error($conn);
    }

    header('location:../users.php');
    exit();
}
?> 