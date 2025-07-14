<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$name = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سوق تفاهم - الصفحة الرئيسية</title>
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
            margin: 0;
            font-family: 'Cairo', Arial, sans-serif;
        }
        nav {
            background: var(--card-bg);
            box-shadow: var(--shadow);
            padding: 1rem 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-logo {
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .nav-links {
            display: flex;
            gap: 1.2rem;
        }
        .nav-links a {
            color: var(--accent-color);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: var(--secondary-color);
        }
        .container {
            max-width: 600px;
            margin: 3rem auto;
            background: var(--card-bg);
            box-shadow: var(--shadow-lg);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .container h1 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .container p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-logo">سوق تفاهم</div>
        <div class="nav-links">
            <a href="index.php">الرئيسية</a>
            <a href="profile.php">الملف الشخصي</a>
            <a href="logout.php">تسجيل الخروج</a>
        </div>
    </nav>
    <div class="container">
        <h1>مرحبًا بك، <?php echo htmlspecialchars($name); ?> 👋</h1>
        <p>هذه هي الصفحة الرئيسية لسوق تفاهم.<br>يمكنك تصفح المنتجات، إدارة حسابك، أو تسجيل الخروج من خلال الروابط بالأعلى.</p>
    </div>
</body>
</html>