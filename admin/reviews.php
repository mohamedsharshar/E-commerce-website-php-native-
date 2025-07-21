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
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// حذف تقييم
if (isset($_POST['delete'])) {
    $id = intval($_POST['review_id']);
    $del = mysqli_query($conn, "DELETE FROM reviews WHERE id=$id");
    if ($del) {
        $_SESSION['success'] = 'تم حذف التقييم بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف التقييم';
    }
    header('Location: reviews.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقييمات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }
        .container { margin: auto; width: 1200px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; direction: rtl; background-color: var(--card-bg); box-shadow: var(--shadow); border-radius: 8px; overflow: hidden; table-layout: fixed; }
        th, td { padding: 12px 16px; border-bottom: 1px solid var(--border-color); text-align: center; color: var(--text-primary); font-size: 15px; vertical-align: middle; word-break: break-word; }
        th { background-color: var(--primary-color); color: #fff; font-weight: 600; text-transform: uppercase; text-align: center !important; }
        tbody tr:nth-child(even) { background-color: var(--main-bg); }
        tbody tr:hover { background-color: rgb(178 188 197 / 0.2); color: #fff; cursor: pointer; transition: 0.2s ease-in-out; }
        h1 { color: var(--primary-color); text-align: center; margin-top: 30px; font-size: 28px; }
        .star { color: #ffc107; font-size: 18px; }
    </style>
</head>
<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<div class="content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5>التقييمات</h5>
                <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; التقييمات</small>
            </div>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                <i class="fa fa-check-circle me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" style="background: var(--error-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                <i class="fa fa-exclamation-circle me-2"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <h1>التقييمات</h1>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المستخدم</th>
                    <th>اسم المنتج</th>
                    <th>التقييم</th>
                    <th>التعليق</th>
                    <th>تاريخ الإضافة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT r.*, u.name AS user_name, p.name AS product_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id LEFT JOIN products p ON r.product_id = p.id ORDER BY r.id DESC");
                $index = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($review = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $index++ . '</td>';
                        echo '<td>' . htmlspecialchars($review['user_name'] ?? '-') . '</td>';
                        echo '<td>' . htmlspecialchars($review['product_name'] ?? '-') . '</td>';
                        echo '<td>';
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= (int)$review['rating']) {
                                echo '<span class="star"><i class="fa fa-star"></i></span>';
                            } else {
                                echo '<span class="star" style="color:#ddd;"><i class="fa fa-star"></i></span>';
                            }
                        }
                        echo '</td>';
                        echo '<td>' . htmlspecialchars($review['comment']) . '</td>';
                        echo '<td>' . htmlspecialchars($review['created_at']) . '</td>';
                        echo '<td>' .
                            '<form method="POST" onsubmit="return confirm(\'هل أنت متأكد من حذف هذا التقييم؟\')">' .
                                '<input type="hidden" name="review_id" value="' . (int)$review['id'] . '">' .
                                '<button type="submit" name="delete" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;"><i class="fa fa-trash"></i></button>' .
                            '</form>' .
                        '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="7">لا يوجد تقييمات</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include './includes/footer.php'; ?>
<script>
$(document).ready(function(){
    function applyCustomTableDark(){
        $('.custom-table').css({
            'background':'#23272f',
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table th').css({
            'background':'#1DD1A1',
            'color':'#fff',
            'border-color':'#444'
        });
        $('.custom-table td').css({
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','#23272f');
        $('.custom-table tbody tr:hover').css('background','#333');
    }
    function removeCustomTableDark(){
        $('.custom-table').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table th').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table td').css({
            'color':'',
            'border-color':''
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','');
        $('.custom-table tbody tr:hover').css('background','');
    }
    if(localStorage.getItem('darkmode')==='on') applyCustomTableDark();
    window.enableDark = (function(orig){
        return function(){ orig && orig(); applyCustomTableDark(); };
    })(window.enableDark);
    window.disableDark = (function(orig){
        return function(){ orig && orig(); removeCustomTableDark(); };
    })(window.disableDark);
});
</script>
</body>
</html>
