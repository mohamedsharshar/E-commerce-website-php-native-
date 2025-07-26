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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "طلب غير صالح. يرجى المحاولة مرة أخرى.";
        header('Location: ../admins.php');
        exit();
    }

    $current_admin_role = $_SESSION['admin']['role'] ?? '';
if ($current_admin_role !== 'superadmin') {
    $_SESSION['error'] = "غير مصرح لك بتغيير الحالة.";
    header('Location: ../admins.php');
    exit();
}

$admin_id = isset($_POST['admin_id']) ? (int)$_POST['admin_id'] : 0;

// Prevent toggling self
$current_admin_id = $_SESSION['admin']['id'] ?? 0;
if ($admin_id === $current_admin_id) {
    $_SESSION['error'] = "لا يمكنك تغيير حالة نفسك.";
    header('Location: ../admins.php');
    exit();
}

// Prevent admin from toggling other admins
$stmt = mysqli_prepare($conn, "SELECT role FROM admins WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if ($row = mysqli_fetch_assoc($result)) {
    $target_role = $row['role'];
    if ($current_admin_role === 'admin' && $target_role === 'admin') {
        $_SESSION['error'] = "غير مسموح للأدمن العادي إلغاء تفعيل الأدمنز العاديين.";
        mysqli_stmt_close($stmt);
        header('Location: ../admins.php');
        exit();
    }
}
mysqli_stmt_close($stmt);

    // Get current is_active status
    $stmt = mysqli_prepare($conn, "SELECT is_active FROM admins WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $current_status = (int)$row['is_active'];
        $new_status = $current_status ? 0 : 1;

        // Update status
        $update_stmt = mysqli_prepare($conn, "UPDATE admins SET is_active = ?, updated_at = ? WHERE id = ?");
        $updated_at = date('Y-m-d H:i:s');
        mysqli_stmt_bind_param($update_stmt, "isi", $new_status, $updated_at, $admin_id);
        if (mysqli_stmt_execute($update_stmt)) {
            $_SESSION['success'] = "تم تغيير حالة الأدمن بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء تغيير الحالة. يرجى المحاولة مرة أخرى.";
        }
        mysqli_stmt_close($update_stmt);
    } else {
        $_SESSION['error'] = "الأدمن غير موجود.";
    }
    mysqli_stmt_close($stmt);

    header('Location: ../admins.php');
    exit();
}

// Invalid access
$_SESSION['error'] = "طلب غير صالح.";
header('Location: ../admins.php');
exit();
?>
