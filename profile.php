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
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'config.php';
$user_id = $_SESSION['user_id'];
// جلب بيانات المستخدم من قاعدة البيانات
$stmt = $conn->prepare('SELECT name, last_name, email, avatar, phone, nationality, birthdate, gender FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($name, $last_name, $email, $avatar, $phone, $nationality, $birthdate, $gender);
$stmt->fetch();
$stmt->close();
$avatar_url = $avatar ? 'uploads/avatars/' . $avatar : 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=1DD1A1&color=fff&size=128&rounded=true';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي</title>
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
            background: #f6f8fa;
            font-family: 'Cairo', Arial, sans-serif;
            margin: 0;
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
        .profile-layout {
            display: flex;
            gap: 2rem;
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 1rem;
        }
        .sidebar {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
            min-width: 220px;
            max-width: 250px;
            padding: 2rem 1.2rem 1.2rem 1.2rem;
            height: fit-content;
        }
        .sidebar .avatar-big {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem auto;
            display: block;
            border: 3px solid var(--primary-color);
            box-shadow: var(--shadow);
        }
        .sidebar .user-email {
            color: var(--text-secondary);
            font-size: 1rem;
            text-align: center;
            margin-bottom: 1.2rem;
        }
        .sidebar .side-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar .side-menu li {
            margin-bottom: 1.1rem;
        }
        .sidebar .side-menu a {
            color: var(--accent-color);
            text-decoration: none;
            font-size: 1.08rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
        }
        .sidebar .side-menu a:hover {
            color: var(--secondary-color);
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .profile-card {
            background: var(--card-bg);
            box-shadow: var(--shadow-lg);
            border-radius: 16px;
            padding: 2.5rem 2rem 2rem 2rem;
            margin-bottom: 1.5rem;
        }
        .profile-card h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
            text-align: right;
        }
        .profile-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem 2rem;
        }
        .profile-form label {
            color: var(--text-secondary);
            font-size: 0.98rem;
            margin-bottom: 0.3rem;
            display: block;
            text-align: right;
        }
        .profile-form input[type="text"],
        .profile-form input[type="email"],
        .profile-form input[type="file"],
        .profile-form select,
        .profile-form input[type="date"] {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            color: var(--text-primary);
            background: #f9f9f9;
            transition: border 0.2s;
        }
        .profile-form input:focus,
        .profile-form select:focus {
            border-color: var(--border-focus);
            outline: none;
        }
        .profile-form input[type="file"] {
            padding: 0.3rem 0.5rem;
        }
        .profile-form .full-row {
            grid-column: 1 / 3;
        }
        .profile-card .actions {
            text-align: left;
            margin-top: 1.5rem;
        }
        .profile-card button {
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.7rem 2.2rem;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: background 0.2s;
        }
        .profile-card button:hover {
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
        @media (max-width: 900px) {
            .profile-layout { flex-direction: column; gap: 0; }
            .sidebar { max-width: 100%; margin-bottom: 2rem; }
            .main-content { gap: 1.2rem; }
        }
        @media (max-width: 600px) {
            .profile-card { padding: 1.2rem 0.5rem; }
            .profile-form { grid-template-columns: 1fr; }
            .profile-form .full-row { grid-column: 1 / 2; }
        }
    </style>
</head>
<body>
    <div class="profile-layout">
        <aside class="sidebar">
            <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="Avatar" class="avatar-big">
            <div class="user-email"><?php echo htmlspecialchars($email); ?></div>
            <ul class="side-menu">
                <li><a href="#"><span>حسابي</span></a></li>
                <li><a href="#"><span>الطلبات</span></a></li>
                <li><a href="#"><span>الإرجاع</span></a></li>
                <li><a href="#"><span>المفضلة</span></a></li>
                <li><a href="#"><span>رصيدك</span></a></li>
                <li><a href="logout.php"><span>تسجيل الخروج</span></a></li>
            </ul>
        </aside>
        <main class="main-content">
            <div class="profile-card">
                <h2>معلومات التواصل والشخصية</h2>
                <?php if (isset($_SESSION['profile_error'])): ?>
                    <div class="error"><?php echo $_SESSION['profile_error']; unset($_SESSION['profile_error']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['profile_success'])): ?>
                    <div class="success"><?php echo $_SESSION['profile_success']; unset($_SESSION['profile_success']); ?></div>
                <?php endif; ?>
                <form action="profile_update.php" method="POST" enctype="multipart/form-data" class="profile-form">
                    <div>
                        <label for="name">الاسم الأول</label>
                        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                    </div>
                    <div>
                        <label for="last_name">اسم العائلة</label>
                        <input type="text" name="last_name" id="last_name" value="<?php echo htmlspecialchars($last_name ?? ''); ?>">
                    </div>
                    <div>
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>
                    <div>
                        <label for="avatar">الصورة الشخصية</label>
                        <input type="file" name="avatar" id="avatar" accept="image/*">
                    </div>
                    <div>
                        <label for="phone">رقم الجوال</label>
                        <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                    </div>
                    <div>
                        <label for="nationality">الجنسية</label>
                        <input type="text" name="nationality" id="nationality" value="<?php echo htmlspecialchars($nationality ?? ''); ?>">
                    </div>
                    <div>
                        <label for="birthdate">تاريخ الميلاد</label>
                        <input type="date" name="birthdate" id="birthdate" value="<?php echo htmlspecialchars($birthdate ?? ''); ?>">
                    </div>
                    <div>
                        <label>الجنس</label>
                        <select name="gender">
                            <option value="">اختر</option>
                            <option value="ذكر" <?php if(($gender ?? '')=="ذكر") echo 'selected'; ?>>ذكر</option>
                            <option value="أنثى" <?php if(($gender ?? '')=="أنثى") echo 'selected'; ?>>أنثى</option>
                        </select>
                    </div>
                    <div class="full-row actions">
                        <button type="submit">تحديث الحساب</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html> 