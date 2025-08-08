<?php
session_start();
require_once './config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $terms    = isset($_POST['terms']);

    $_SESSION['form_data'] = [
        'name'  => $name,
        'email' => $email,
        'phone' => $phone
    ];

    $errors = [];

    // Validation
    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'الاسم يجب أن يكون أكثر من حرفين';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صحيح';
    }
    if (!empty($phone) && !preg_match('/^(\+20|0)?(10|11|12|15)[0-9]{8}$/', $phone)) {
        $errors[] = 'رقم الهاتف المصري غير صحيح';
    }
    if (strlen($password) < 8) {
        $errors[] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
    }
    if ($password !== $confirm) {
        $errors[] = 'كلمات المرور غير متطابقة';
    }
    if (!$terms) {
        $errors[] = 'يجب الموافقة على الشروط والأحكام';
    }

    // Check email duplication
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $errors[] = 'البريد الإلكتروني مستخدم بالفعل';
        }
        $stmt->close();
    }

    // Insert if valid
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, created_at) 
                                VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $name, $email, $phone, $hashed);
        if ($stmt->execute()) {
            unset($_SESSION['form_data']);
            $_SESSION['register_success'] = 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول';
            header("Location: login.php");
            exit();
        } else {
            $errors[] = 'خطأ في إنشاء الحساب، حاول مرة أخرى';
        }
        $stmt->close();
    }

    $_SESSION['register_error'] = implode("<br>", $errors);
    header("Location: register.php");
    exit();
} else {
    header("Location: register.php");
    exit();
}
?>
