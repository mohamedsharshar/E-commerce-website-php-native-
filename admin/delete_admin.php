<?php 
require_once '../config.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

// تحقق من أن الأدمن الحالي سوبر أدمن فقط
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    $_SESSION['error'] = "غير مصرح لك بحذف الأدمن. هذه العملية متاحة فقط للسوبر أدمن.";
    header('location:admins.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    // Validate and sanitize input data
    $admin_id = (int)$_POST['admin_id'];
    
    // Check if admin exists
    $check_admin = mysqli_query($conn, "SELECT id, name, email FROM admins WHERE id = $admin_id");
    if (mysqli_num_rows($check_admin) == 0) {
        $_SESSION['error'] = "الأدمن غير موجود.";
        header('location:admins.php');
        exit();
    }
    
    $admin_data = mysqli_fetch_assoc($check_admin);
    
    // Prevent admin from deleting themselves
    if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == $admin_id) {
        $_SESSION['error'] = "لا يمكنك حذف حسابك الخاص.";
        header('location:admins.php');
        exit();
    }
    
    // Delete admin
    $query = "DELETE FROM admins WHERE id = $admin_id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم حذف الأدمن '" . htmlspecialchars($admin_data['name']) . "' بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء حذف الأدمن: " . mysqli_error($conn);
    }

    header('location:admins.php');
    exit();
}
?>