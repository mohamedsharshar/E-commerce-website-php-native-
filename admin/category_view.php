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
    header('Location: login.php');
    exit();
}

require_once '../config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$category = null;
if ($id > 0) {
    $sql = "SELECT * FROM categories WHERE id = $id";
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $category = mysqli_fetch_assoc($res);
    }
}
?>
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل التصنيف</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #F8FAFC;
            font-family: 'Cairo', sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
            padding: 32px;
        }

        .category-img {
            width: 260px;
            height: 260px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #eee;
            background: #f7f7f7;
        }

        .category-title {
            font-size: 2rem;
            font-weight: 700;
            color: #146EB4;
            margin-bottom: 10px;
        }

        .category-meta {
            color: #565959;
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .category-price {
            font-size: 1.5rem;
            color: #B12704;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .category-desc {
            font-size: 1.1rem;
            color: #232F3E;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .badge {
            font-size: 1rem;
            margin-left: 8px;
        }

        .back-btn {
            margin-bottom: 25px;
        }

        body.dark-mode {
            background: #111827 !important;
            color: #fff !important;
        }

        body.dark-mode .container {
            background: #23272f !important;
            color: #e2e8f0 !important;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25) !important;
        }

        body.dark-mode .category-title {
            color: #1DD1A1 !important;
        }

        body.dark-mode .category-meta {
            color: #b5b5b5 !important;
        }

        body.dark-mode .category-price {
            color: #10B981 !important;
        }

        body.dark-mode .category-desc {
            color: #e2e8f0 !important;
        }

        body.dark-mode .badge.bg-primary {
            background: #1DD1A1 !important;
            color: #fff !important;
        }

        body.dark-mode .badge.bg-info {
            background: #8B5CF6 !important;
            color: #fff !important;
        }

        body.dark-mode .badge.bg-success {
            background: #10B981 !important;
            color: #fff !important;
        }

        body.dark-mode .btn-secondary {
            background: #374151 !important;
            color: #fff !important;
            border: none !important;
        }

        body.dark-mode .alert-danger {
            background: #2d3748 !important;
            color: #fff !important;
            border: none !important;
        }
    </style>
</head>

<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    <div class="content">
        <div class="container">
            <a href="categories.php" class="btn btn-secondary back-btn">&larr; رجوع للتصنيفات</a>
            <?php if ($category): ?>
                <div class="row g-4 align-items-center">
                    <div class="col-md-5 text-center">
                        <?php if (!empty($category['images'])): ?>
                            <img src="uploads/categories/<?php echo htmlspecialchars($category['images']); ?>" class="category-img" alt="<?php echo htmlspecialchars($category['name']); ?>">
                        <?php else: ?>
                            <div class="category-img d-flex align-items-center justify-content-center" style="color:#ccc;font-size:60px;">
                                <i class="fa fa-image"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-7">

                        <div class="category-title"><?php echo htmlspecialchars($category['name']); ?></div>
                        <div class="category-meta my-3 d-flex flex-wrap gap-2">
                            <span class="badge bg-primary">
                                <i class="fa fa-tags me-1"></i> التصنيف: <?php echo htmlspecialchars($category['name'] ?? '-'); ?>
                            </span>
                            <span class="badge bg-info text-dark">
                                <i class="fa fa-industry me-1"></i> الوصف: <?php echo htmlspecialchars($category['description'] ?? '-'); ?>
                            </span>
                        </div>

                        <div class="category-desc"><strong>الوصف:</strong><br><?php echo nl2br(htmlspecialchars($category['description'])); ?></div>
                        <div class="text-muted">تاريخ الإضافة: <?php echo htmlspecialchars($category['created_at'] ?? '-'); ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">التصنيف غير موجود أو تم حذفه.</div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>

</html>