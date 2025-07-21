<?php 
require_once '../config.php';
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
    header('location:login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    // Validate and sanitize input data
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
    $role = isset($_POST['role']) ? mysqli_real_escape_string($conn, $_POST['role']) : 'user';
    
    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $_SESSION['error'] = "البريد الإلكتروني مسجل مسبقاً.";
        header('location:users.php');
        exit();
    }
    
    // Insert user using mysqli
    $current_time = date('Y-m-d H:i:s');
    $query = "INSERT INTO users (name, email, password, is_active, created_at, updated_at) 
              VALUES ('$name', '$email', '$password', 1, '$current_time', '$current_time')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم إضافة المستخدم بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء إضافة المستخدم: " . mysqli_error($conn);
    }

    header('location:users.php');
    exit();
}
?>
