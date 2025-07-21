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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['register_error'] = 'يرجى ملء جميع الحقول.';
        header('Location: register.php');
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = 'البريد الإلكتروني غير صالح.';
        header('Location: register.php');
        exit;
    }
    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = 'كلمتا المرور غير متطابقتين.';
        header('Location: register.php');
        exit;
    }
    if (strlen($password) < 6) {
        $_SESSION['register_error'] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
        header('Location: register.php');
        exit;
    }
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['register_error'] = 'البريد الإلكتروني مستخدم بالفعل.';
        header('Location: register.php');
        exit;
    }
    $stmt->close();
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare('INSERT INTO users (name, email, password, is_active) VALUES (?, ?, ?, 1)');
    $stmt->bind_param('sss', $name, $email, $hashed_password);
    if ($stmt->execute()) {
        $_SESSION['register_success'] = 'تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن.';
        header('Location: login.php');
        exit;
    } else {
        $_SESSION['register_error'] = 'حدث خطأ أثناء إنشاء الحساب.';
        header('Location: register.php');
        exit;
    }
} else {
    header('Location: register.php');
    exit;
} 