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
    // Sanitize and validate input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);

    // Store form data for repopulation
    $_SESSION['form_data'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ];

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors[] = 'الاسم الكامل مطلوب';
    } elseif (strlen($name) < 2) {
        $errors[] = 'الاسم يجب أن يكون أكثر من حرفين';
    } elseif (strlen($name) > 100) {
        $errors[] = 'الاسم طويل جداً';
    }

    if (empty($email)) {
        $errors[] = 'البريد الإلكتروني مطلوب';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صحيح';
    }

    if (!empty($phone)) {
        // Basic phone validation for Egyptian numbers
        $phone_pattern = '/^(\+20|0)?(10|11|12|15)[0-9]{8}$/';
        if (!preg_match($phone_pattern, $phone)) {
            $errors[] = 'رقم الهاتف المصري غير صحيح';
        }
    }

    if (empty($password)) {
        $errors[] = 'كلمة المرور مطلوبة';
    } elseif (strlen($password) < 8) {
        $errors[] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $errors[] = 'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'كلمات المرور غير متطابقة';
    }

    if (!$terms) {
        $errors[] = 'يجب الموافقة على الشروط والأحكام';
    }

    // Check if email already exists
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'البريد الإلكتروني مستخدم بالفعل';
            }
        } catch (PDOException $e) {
            $errors[] = 'خطأ في التحقق من البيانات';
        }
    }

    if (!empty($errors)) {
        $_SESSION['register_error'] = implode('<br>', $errors);
        header('Location: register.php');
        exit();
    }

    // Hash password and insert user
    try {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $verification_token = bin2hex(random_bytes(32));

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, password, verification_token, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([$name, $email, $phone, $hashed_password, $verification_token]);

        // Send verification email (you would implement this)
        // sendVerificationEmail($email, $verification_token);

        unset($_SESSION['form_data']);
        $_SESSION['register_success'] = 'تم إنشاء الحساب بنجاح! تحقق من بريدك الإلكتروني لتفعيل الحساب';
        header('Location: login.php');
        exit();
    } catch (PDOException $e) {
        $_SESSION['register_error'] = 'خطأ في إنشاء الحساب، حاول مرة أخرى';
        header('Location: register.php');
        exit();
    }
} else {
    header('Location: register.php');
    exit();
}

function sendVerificationEmail($email, $token)
{
    // Implement email sending logic here
    // You can use PHPMailer or similar library
    $verification_link = "http://yoursite.com/verify.php?token=" . $token;

    // Email content
    $subject = "تفعيل حساب منصة التعلم";
    $message = "
    <html>
    <head>
        <title>تفعيل الحساب</title>
        <style>
            body { font-family: 'Cairo', Arial, sans-serif; direction: rtl; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: #f9f9f9; }
            .button { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>مرحباً بك في منصة التعلم</h1>
            </div>
            <div class='content'>
                <p>شكراً لك على التسجيل في منصتنا!</p>
                <p>لتفعيل حسابك، يرجى النقر على الرابط التالي:</p>
                <p><a href='$verification_link' class='button'>تفعيل الحساب</a></p>
                <p>إذا لم تقم بإنشاء هذا الحساب، يرجى تجاهل هذا البريد.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: noreply@yoursite.com' . "\r\n";

    return mail($email, $subject, $message, $headers);
}
