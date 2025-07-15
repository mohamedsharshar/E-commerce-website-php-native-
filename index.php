<?php
session_start();
require_once 'config.php';

$is_logged_in = isset($_SESSION['user_id']);
$name = $_SESSION['user_name'] ?? '';
$avatar_url = '';
if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT avatar, name FROM users WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($avatar, $db_name);
    $stmt->fetch();
    $stmt->close();
    $avatar_url = $avatar ? 'uploads/avatars/' . $avatar : 'https://ui-avatars.com/api/?name=' . urlencode($db_name) . '&background=1DD1A1&color=fff&size=64&rounded=true';
}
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
            position: relative;
            z-index: 10;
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
            align-items: center;
        }
        .nav-links a, .nav-links button {
            color: var(--accent-color);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.2s;
            font-family: inherit;
        }
        .nav-links a:hover, .nav-links button:hover {
            color: var(--secondary-color);
        }
        .avatar-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            position: relative;
        }
        .avatar-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-color);
            box-shadow: var(--shadow);
        }
        .dropdown {
            display: none;
            position: absolute;
            top: 60px;
            left: 0;
            background: var(--card-bg);
            box-shadow: var(--shadow-lg);
            border-radius: 10px;
            min-width: 160px;
            padding: 0.5rem 0;
            z-index: 100;
        }
        .dropdown a {
            display: block;
            padding: 0.7rem 1.2rem;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 1rem;
            transition: background 0.2s, color 0.2s;
        }
        .dropdown a:hover {
            background: var(--primary-color);
            color: #fff;
        }
        .avatar-btn.active .dropdown {
            display: block;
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
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var avatarBtn = document.querySelector('.avatar-btn');
        if (avatarBtn) {
            avatarBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                avatarBtn.classList.toggle('active');
            });
            document.addEventListener('click', function() {
                avatarBtn.classList.remove('active');
            });
        }
    });
    </script>
</head>
<body>
    <nav>
        <div class="nav-logo">سوق تفاهم</div>
        <div class="nav-links">
            <?php if (!$is_logged_in): ?>
                <a href="login.php">تسجيل الدخول</a>
                <a href="register.php">تسجيل حساب جديد</a>
            <?php else: ?>
                <button class="avatar-btn" type="button">
                    <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="Avatar" class="avatar-img">
                    <div class="dropdown">
                        <a href="profile.php">الملف الشخصي</a>
                        <a href="logout.php">تسجيل الخروج</a>
                    </div>
                </button>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container">
        <h1>مرحبًا بك<?php if ($is_logged_in) echo '، ' . htmlspecialchars($name); ?> 👋</h1>
        <p>هذه هي الصفحة الرئيسية لسوق تفاهم.<br>يمكنك تصفح المنتجات، إدارة حسابك، أو تسجيل الخروج من خلال الروابط بالأعلى.</p>
    </div>
</body>
</html>