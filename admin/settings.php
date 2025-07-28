<?php
// إعدادات الكوكيز للسيشن
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_name('admin_session');
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/header.php';
include 'includes/sidebar.php';
include '../config.php';

$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admins WHERE id = '$admin_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($result);

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = "UPDATE admins SET name='$name', email='$email', password='$password' WHERE id='$admin_id'";
    } else {
        $update = "UPDATE admins SET name='$name', email='$email' WHERE id='$admin_id'";
    }
    if (mysqli_query($conn, $update)) {
        $success = 'تم تحديث البيانات بنجاح';
        $admin['name'] = $name;
        $admin['email'] = $email;
    } else {
        $error = 'حدث خطأ أثناء التحديث';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الاعدادات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text-primary: #2D3748;
            --text-secondary: #718096;
            --border-color: #E2E8F0;
            --error-color: #E53E3E;
            --success-color: #38A169;
            --warning-color: #DD6B20;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body.dark-mode {
            background-color: #111827;
            color: #fff;
        }
        .card.dark-mode {
            background-color: #1a2233 !important;
            color: #fff;
            box-shadow: var(--shadow-lg);
        }
        .settings-form.dark-mode {
            background-color: transparent;
        }
        .form-label {
            text-align: right;
            display: block;
        }
        .form-label.dark-mode {
            color: #fff;
        }
        .form-control.dark-mode {
            background-color: #232b3b;
            color: #fff;
            border-color: #374151;
        }
        .form-control.dark-mode:focus {
            background-color: #232b3b;
            color: #fff;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 2px var(--accent-color);
        }
        .btn.btn-primary.dark-mode {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: #fff;
        }
        .alert.dark-mode {
            background: #10B981 !important;
            color: #fff !important;
            border: none;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="container" style="max-width: 600px;">
            <div class="card shadow p-4 mt-5" id="settings-card">
                <h2 class="mb-4" style="color: var(--accent-color); text-align: right;"><i class="fa fa-cog"></i> إعدادات الأدمن</h2>
                <?php if ($success): ?>
                    <div class="alert alert-success" id="success-alert">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger" id="error-alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form method="post" class="settings-form" id="settings-form">
                    <div class="mb-3">
                        <label class="form-label" id="name-label">الاسم</label>
                        <input type="text" name="name" class="form-control" id="name-input" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" id="email-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" id="email-input" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" id="password-label">كلمة المرور الجديدة (اختياري)</label>
                        <input type="password" name="password" class="form-control" id="password-input">
                    </div>
                    <button type="submit" class="btn btn-primary" id="save-btn" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600;">حفظ التغييرات</button>
                </form>
            </div>
        </div>
    </div>
    <script>
    // تفعيل الدارك مود تلقائياً إذا كان مفعّل في localStorage أو حسب تفضيل النظام
    function applyDarkMode() {
        document.body.classList.add('dark-mode');
        document.getElementById('settings-card').classList.add('dark-mode');
        document.getElementById('settings-form').classList.add('dark-mode');
        document.getElementById('name-label').classList.add('dark-mode');
        document.getElementById('email-label').classList.add('dark-mode');
        document.getElementById('password-label').classList.add('dark-mode');
        document.getElementById('name-input').classList.add('dark-mode');
        document.getElementById('email-input').classList.add('dark-mode');
        document.getElementById('password-input').classList.add('dark-mode');
        document.getElementById('save-btn').classList.add('dark-mode');
        var successAlert = document.getElementById('success-alert');
        if(successAlert) successAlert.classList.add('dark-mode');
        var errorAlert = document.getElementById('error-alert');
        if(errorAlert) errorAlert.classList.add('dark-mode');
    }
    function removeDarkMode() {
        document.body.classList.remove('dark-mode');
        document.getElementById('settings-card').classList.remove('dark-mode');
        document.getElementById('settings-form').classList.remove('dark-mode');
        document.getElementById('name-label').classList.remove('dark-mode');
        document.getElementById('email-label').classList.remove('dark-mode');
        document.getElementById('password-label').classList.remove('dark-mode');
        document.getElementById('name-input').classList.remove('dark-mode');
        document.getElementById('email-input').classList.remove('dark-mode');
        document.getElementById('password-input').classList.remove('dark-mode');
        document.getElementById('save-btn').classList.remove('dark-mode');
        var successAlert = document.getElementById('success-alert');
        if(successAlert) successAlert.classList.remove('dark-mode');
        var errorAlert = document.getElementById('error-alert');
        if(errorAlert) errorAlert.classList.remove('dark-mode');
    }
    // تحقق من localStorage أو تفضيل النظام
    if (localStorage.getItem('theme') === 'dark' || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        applyDarkMode();
    }
    // يمكنك إضافة زر تبديل الوضع إذا أردت
    </script>
    <?php include 'includes/footer.php'; ?>
</body>

</html>