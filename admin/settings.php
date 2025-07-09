<?php
// بدء الجلسة والتأكد من تسجيل الدخول
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// الاتصال بقاعدة البيانات
include 'includes/header.php';
include 'includes/sidebar.php';
include '../config.php';

// جلب بيانات الأدمن الحالي
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admins WHERE id = '$admin_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($result);

// تحديث البيانات
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    
    // تحديث كلمة المرور إذا تم إدخالها
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = "UPDATE admins SET name='$name', email='$email', password='$password' WHERE id='$admin_id'";
    } else {
        $update = "UPDATE admins SET name='$name', email='$email' WHERE id='$admin_id'";
    }
    if (mysqli_query($conn, $update)) {
        $success = 'تم تحديث البيانات بنجاح';
        // تحديث البيانات المعروضة
        $admin['name'] = $name;
        $admin['email'] = $email;
    } else {
        $error = 'حدث خطأ أثناء التحديث';
    }
}
?>
<div class="container mt-5">
    <h2 class="mb-4"><i class="fa fa-cog"></i> إعدادات الأدمن</h2>
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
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
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
