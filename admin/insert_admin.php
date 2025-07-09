<?php 
require_once '../config.php';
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
    $role = isset($_POST['role']) ? mysqli_real_escape_string($conn, $_POST['role']) : 'admin';
    
    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT id FROM admins WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $_SESSION['error'] = "البريد الإلكتروني مسجل مسبقاً.";
        header('location:admins.php');
        exit();
    }
    
    // Insert admin using mysqli
    $current_time = date('Y-m-d H:i:s');
    $query = "INSERT INTO admins (name, email, password, role, created_at, updated_at) 
              VALUES ('$name', '$email', '$password', '$role', '$current_time', '$current_time')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم إضافة الأدمن بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء إضافة الأدمن: " . mysqli_error($conn);
    }

    header('location:admins.php');
    exit();
}
?> 