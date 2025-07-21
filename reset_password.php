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

require_once 'config.php';
$token = $_GET['token'] ?? '';
$valid = false;
if ($token) {
    $stmt = $conn->prepare('SELECT user_id, expires_at FROM reset_tokens WHERE token = ? LIMIT 1');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    if ($row && strtotime($row['expires_at']) > time()) {
        $valid = true;
    }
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
        .reset-card form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .reset-card input[type="password"] {
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            color: var(--text-primary);
            background: #f9f9f9;
            transition: border 0.2s;
        }
        .reset-card input:focus {
            border-color: var(--border-focus);
            outline: none;
        }
        .reset-card button {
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
        .reset-card button:hover {
            background: var(--secondary-color);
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
    <div class="reset-card">
        <h2>إعادة تعيين كلمة المرور</h2>
        <?php if ($valid): ?>
            <form action="reset_password_process.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <input type="password" name="password" placeholder="كلمة المرور الجديدة" required>
                <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
                <button type="submit">تعيين كلمة المرور</button>
            </form>
        <?php else: ?>
            <div class="error">الرابط غير صالح أو منتهي الصلاحية.</div>
        <?php endif; ?>
    </div>
</body>
</html> 