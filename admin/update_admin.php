<?php 
require_once '../config.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    // Validate and sanitize input data
    $admin_id = (int)$_POST['admin_id'];
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $role = isset($_POST['role']) ? mysqli_real_escape_string($conn, $_POST['role']) : 'admin';
    
    // Check if admin exists
    $check_admin = mysqli_query($conn, "SELECT id FROM admins WHERE id = $admin_id");
    if (mysqli_num_rows($check_admin) == 0) {
        $_SESSION['error'] = "الأدمن غير موجود.";
        header('location:admins.php');
        exit();
    }
    
    // Check if email already exists for other admins
    $check_email = mysqli_query($conn, "SELECT id FROM admins WHERE email = '$email' AND id != $admin_id");
    if (mysqli_num_rows($check_email) > 0) {
        $_SESSION['error'] = "البريد الإلكتروني مسجل مسبقاً لأدمن آخر.";
        header('location:admins.php');
        exit();
    }
    
    // Validate password if provided
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $_SESSION['error'] = "كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
            header('location:admins.php');
            exit();
        }
        
        if ($password !== $confirm_password) {
            $_SESSION['error'] = "كلمة المرور وتأكيدها غير متطابقين.";
            header('location:admins.php');
            exit();
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $password_update = ", password = '$hashed_password'";
    } else {
        $password_update = "";
    }
    
    // Update admin
    $current_time = date('Y-m-d H:i:s');
    $query = "UPDATE admins SET name = '$name', email = '$email', role = '$role', updated_at = '$current_time'$password_update WHERE id = $admin_id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم تحديث بيانات الأدمن بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء تحديث بيانات الأدمن: " . mysqli_error($conn);
    }

    header('location:admins.php');
    exit();
}
?> 