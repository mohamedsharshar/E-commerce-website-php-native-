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

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$name = trim($_POST['name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$nationality = trim($_POST['nationality'] ?? '');
$birthdate = trim($_POST['birthdate'] ?? '');
if ($birthdate === '') {
    $birthdate = null;
}
$gender = trim($_POST['gender'] ?? '');
$errors = [];
$avatar_filename = null;

// التحقق من البيانات
if (empty($name) || empty($email)) {
    $errors[] = 'يرجى ملء جميع الحقول الإلزامية.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'البريد الإلكتروني غير صالح.';
}
// تحقق من عدم وجود بريد آخر بنفس الإيميل
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
$stmt->bind_param('si', $email, $user_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $errors[] = 'البريد الإلكتروني مستخدم بالفعل.';
}
$stmt->close();

// معالجة رفع الصورة إذا تم رفعها
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $file_type = $_FILES['avatar']['type'];
    $file_size = $_FILES['avatar']['size'];
    if (!in_array($file_type, $allowed_types)) {
        $errors[] = 'نوع الصورة غير مدعوم. فقط jpg, png, gif.';
    }
    if ($file_size > 2 * 1024 * 1024) { // 2MB
        $errors[] = 'حجم الصورة يجب أن يكون أقل من 2 ميجابايت.';
    }
    if (empty($errors)) {
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $avatar_filename = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
        $upload_dir = 'uploads/avatars/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $dest = $upload_dir . $avatar_filename;
        move_uploaded_file($_FILES['avatar']['tmp_name'], $dest);
        // حذف الصورة القديمة إذا كانت موجودة
        $stmt = $conn->prepare('SELECT avatar FROM users WHERE id = ?');
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $stmt->bind_result($old_avatar);
        $stmt->fetch();
        $stmt->close();
        if ($old_avatar && file_exists($upload_dir . $old_avatar)) {
            unlink($upload_dir . $old_avatar);
        }
    }
}

if (empty($errors)) {
    // تحديث البيانات
    if ($avatar_filename) {
        $stmt = $conn->prepare('UPDATE users SET name = ?, last_name = ?, email = ?, phone = ?, nationality = ?, birthdate = ?, gender = ?, avatar = ? WHERE id = ?');
        $stmt->bind_param('ssssssssi', $name, $last_name, $email, $phone, $nationality, $birthdate, $gender, $avatar_filename, $user_id);
        $_SESSION['user_avatar'] = $avatar_filename;
    } else {
        $stmt = $conn->prepare('UPDATE users SET name = ?, last_name = ?, email = ?, phone = ?, nationality = ?, birthdate = ?, gender = ? WHERE id = ?');
        $stmt->bind_param('sssssssi', $name, $last_name, $email, $phone, $nationality, $birthdate, $gender, $user_id);
    }
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['profile_success'] = 'تم تحديث البيانات بنجاح!';
    } else {
        $errors[] = 'حدث خطأ أثناء تحديث البيانات.';
    }
    $stmt->close();
}
if (!empty($errors)) {
    $_SESSION['profile_error'] = implode('<br>', $errors);
}
header('Location: profile.php');
exit; 