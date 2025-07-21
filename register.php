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

session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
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
        .register-card {
            background: var(--card-bg);
            box-shadow: var(--shadow-lg);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .register-card h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }
        .register-card form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .register-card input[type="text"],
        .register-card input[type="email"],
        .register-card input[type="password"] {
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            color: var(--text-primary);
            background: #f9f9f9;
            transition: border 0.2s;
        }
        .register-card input:focus {
            border-color: var(--border-focus);
            outline: none;
        }
        .register-card button {
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: background 0.2s;
        }
        .register-card button:hover {
            background: var(--secondary-color);
        }
        .register-card .links {
            margin-top: 1rem;
            display: flex;
            justify-content: space-between;
            font-size: 0.95rem;
        }
        .register-card .links a {
            color: var(--accent-color);
            text-decoration: none;
            transition: color 0.2s;
        }
        .register-card .links a:hover {
            color: var(--secondary-color);
        }
        .error {
            color: var(--error-color);
            margin-bottom: 1rem;
        }
        .success {
            color: var(--success-color);
            margin-bottom: 1rem;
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
    <div class="register-card">
        <h2>إنشاء حساب جديد</h2>
        <?php if (isset($_SESSION['register_error'])): ?>
            <div class="error"><?php echo $_SESSION['register_error']; unset($_SESSION['register_error']); ?></div>
        <?php endif; ?>
        <form action="register_process.php" method="POST">
            <input type="text" name="name" placeholder="الاسم الكامل" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
            <button type="submit">تسجيل</button>
        </form>
        <div class="links">
            <a href="login.php">تسجيل الدخول</a>
            <a href="forgot_password.php">نسيت كلمة المرور؟</a>
        </div>
    </div>
</body>
</html> 