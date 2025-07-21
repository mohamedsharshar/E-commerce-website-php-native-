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
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/phpmailer/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$senderEmail = 'mmshsh05@gmail.com'; 
$senderPass  = 'jwcjtatvknuepgyk';    
$senderName  = 'سوق تفاهم';

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        $_SESSION['forgot_error'] = 'يرجى إدخال البريد الإلكتروني.';
        header('Location: forgot_password.php');
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['forgot_error'] = 'البريد الإلكتروني غير صالح.';
        header('Location: forgot_password.php');
        exit;
    }
    $stmt = $conn->prepare('SELECT id, name FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user) {
        $user_id = $user['id'];
        $token = generateToken(16);
        $expires_at = date('Y-m-d H:i:s', time() + 3600); // صالح لمدة ساعة
        // حذف الرموز القديمة
        $conn->query("DELETE FROM reset_tokens WHERE user_id = $user_id");
        // إضافة الرمز الجديد
        $stmt2 = $conn->prepare('INSERT INTO reset_tokens (user_id, token, expires_at) VALUES (?, ?, ?)');
        $stmt2->bind_param('iss', $user_id, $token, $expires_at);
        $stmt2->execute();
        // إرسال البريد عبر PHPMailer
        $path = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/');
        $reset_link = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $path . "/reset_password.php?token=$token";
        $subject = "إعادة تعيين كلمة المرور";
        $message = "مرحبًا {$user['name']},<br><br>لقد طلبت إعادة تعيين كلمة المرور. اضغط على الرابط التالي لإعادة تعيين كلمة المرور الخاصة بك:<br><a href='$reset_link'>$reset_link</a><br><br>إذا لم تطلب ذلك، تجاهل هذه الرسالة.";
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $senderEmail;
            $mail->Password = $senderPass;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($senderEmail, $senderName);
            $mail->addAddress($email, $user['name']);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);
            $mail->send();
            $_SESSION['forgot_success'] = 'تم إرسال رابط استرجاع كلمة المرور إلى بريدك الإلكتروني.';
        } catch (Exception $e) {
            $_SESSION['forgot_error'] = 'حدث خطأ أثناء إرسال البريد: ' . $mail->ErrorInfo;
        }
    } else {
        $_SESSION['forgot_error'] = 'البريد الإلكتروني غير موجود.';
    }
    header('Location: forgot_password.php');
    exit;
} else {
    header('Location: forgot_password.php');
    exit;
} 