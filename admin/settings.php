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
<div class="content">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow p-4 mt-5">
            <h2 class="mb-4" style="color: var(--primary-color); text-align: right;"><i class="fa fa-cog"></i> إعدادات الأدمن</h2>
            <?php if($success): ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; border: none; border-radius: 8px;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; border: none; border-radius: 8px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور الجديدة (اختياري)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600;">حفظ التغييرات</button>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
