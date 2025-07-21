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
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($token) || empty($password) || empty($confirm_password)) {
        $msg = 'يرجى ملء جميع الحقول.';
    } elseif ($password !== $confirm_password) {
        $msg = 'كلمتا المرور غير متطابقتين.';
    } elseif (strlen($password) < 6) {
        $msg = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
    } else {
        $stmt = $conn->prepare('SELECT user_id, expires_at FROM reset_tokens WHERE token = ? LIMIT 1');
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if ($row && strtotime($row['expires_at']) > time()) {
            $user_id = $row['user_id'];
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt2 = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
            $stmt2->bind_param('si', $hashed_password, $user_id);
            if ($stmt2->execute()) {
                // حذف التوكن
                $conn->query("DELETE FROM reset_tokens WHERE user_id = $user_id");
                $msg = 'تم تعيين كلمة المرور بنجاح! يمكنك الآن تسجيل الدخول.';
                $success = true;
            } else {
                $msg = 'حدث خطأ أثناء تحديث كلمة المرور.';
            }
        } else {
            $msg = 'الرابط غير صالح أو منتهي الصلاحية.';
        }
    }
} else {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور</title>
    <style>
        :root {
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-bg: #FFFFFF;
            --text-primary: #2D3748;
            --text-secondary: #718096;
            --border-color: #E2E8F0;
            --border-focus: #1DD1A1;
            --error-color: #E53E3E;
            --success-color: #38A169;
            --warning-color: #DD6B20;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-hover: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        body {
            min-height: 100vh;
            background: var(--main-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cairo', Arial, sans-serif;
        }
        .reset-card {
            background: var(--card-bg);
            box-shadow: var(--shadow-lg);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 370px;
            text-align: center;
        }
        .reset-card h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }
        .error {
            color: var(--error-color);
            margin-bottom: 1rem;
        }
        .success {
            color: var(--success-color);
            margin-bottom: 1rem;
        }
        a {
            color: var(--accent-color);
            text-decoration: none;
        }
        a:hover {
            color: var(--secondary-color);
        }
        /* Dark mode styles */
        body.dark-mode, body.dark-mode * {
            color: #fff !important;
        }
        body.dark-mode input, body.dark-mode textarea, body.dark-mode select {
            background: #222 !important;
            color: #fff !important;
        }
        body.dark-mode ::placeholder {
            color: #fff !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <h2>إعادة تعيين كلمة المرور</h2>
        <?php if (!empty($msg)): ?>
            <div class="<?php echo !empty($success) ? 'success' : 'error'; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <a href="login.php">العودة لتسجيل الدخول</a>
        <?php endif; ?>
    </div>
</body>
</html> 