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

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Sanitize and validate input
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_new_password = $_POST['confirm_new_password'] ?? '';
    
    $errors = [];
    
    // Validation
    if (empty($current_password)) {
        $errors[] = 'كلمة المرور الحالية مطلوبة';
    }
    
    if (empty($new_password)) {
        $errors[] = 'كلمة المرور الجديدة مطلوبة';
    } elseif (strlen($new_password) < 8) {
        $errors[] = 'كلمة المرور الجديدة يجب أن تكون 8 أحرف على الأقل';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $new_password)) {
        $errors[] = 'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص';
    }
    
    if ($new_password !== $confirm_new_password) {
        $errors[] = 'كلمات المرور الجديدة غير متطابقة';
    }
    
    // Verify current password
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            
            if (!$user || !password_verify($current_password, $user['password'])) {
                $errors[] = 'كلمة المرور الحالية غير صحيحة';
            }
        } else {
            $errors[] = 'خطأ في التحقق من كلمة المرور';
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['profile_error'] = implode('<br>', $errors);
        header('Location: profile.php#security');
        exit();
    }
    
    // Update password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $hashed_password, $user_id);
        $success = $stmt->execute();
        $stmt->close();
        
        if ($success) {
            $_SESSION['profile_success'] = 'تم تحديث كلمة المرور بنجاح';
        } else {
            $_SESSION['profile_error'] = 'خطأ في تحديث كلمة المرور، حاول مرة أخرى';
        }
    } else {
        $_SESSION['profile_error'] = 'خطأ في تحديث كلمة المرور، حاول مرة أخرى';
    }
    
    header('Location: profile.php#security');
    exit();
} else {
    header('Location: profile.php#security');
    exit();
}
?>
