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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    // Validate and sanitize input data
    $user_id = (int)$_POST['user_id'];
    
    // Check if user exists
    $check_user = mysqli_query($conn, "SELECT id, name, email FROM users WHERE id = $user_id");
    if (mysqli_num_rows($check_user) == 0) {
        $_SESSION['error'] = "المستخدم غير موجود.";
        header('location:../users.php');
        exit();
    }
    
    $user_data = mysqli_fetch_assoc($check_user);
    
    // Prevent admin from deleting themselves
    if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == $user_id) {
        $_SESSION['error'] = "لا يمكنك حذف حسابك الخاص.";
        header('location:../users.php');
        exit();
    }
    
    // Delete user
    $query = "DELETE FROM users WHERE id = $user_id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم حذف المستخدم '" . htmlspecialchars($user_data['name']) . "' بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء حذف المستخدم: " . mysqli_error($conn);
    }

    header('location:../users.php');
    exit();
}
?> 