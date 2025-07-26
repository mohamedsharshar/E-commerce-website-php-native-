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

require_once '../config.php'; // تأكد من أن المسار صحيح لملف config.php

// حذف تقييم
if (isset($_POST['delete_review'])) {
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Your custom CSS file -->
    <link rel="stylesheet" href="./css/reviews.css">

    <style>
        .breadcrumb-item.active.dark-mode {
            color: white !important;
        }

        .star {
            color: gold;
            font-size: 18px;
            margin-right: 2px;
        }

        .star-empty {
            color: #ccc;
            /* لون رمادي باهت للنجمة الفارغة */
        }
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
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb" style="margin-bottom: 0;">
                            <li class="breadcrumb-item"><a href="dashboard.php">لوحة التحكم  </a></li>
                            <li class="breadcrumb-item active" aria-current="page"> > التقييمات </li>
                        </ol>
                    </nav>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <h1>إدارة التقييمات</h1>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المستخدم</th>
                            <th>اسم المنتج</th>
                            <th>التقييم</th>
                            <th>النجوم</th>
                            <th>تاريخ الإضافة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // استعلام لجمع بيانات التقييمات مع أسماء المستخدمين والمنتجات
                        $result = mysqli_query($conn, "SELECT r.*, u.name AS user_name, p.name AS product_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id LEFT JOIN products p ON r.product_id = p.id ORDER BY r.id DESC");
                        $index = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($review = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $index++ . '</td>';
                                echo '<td>' . htmlspecialchars($review['user_name'] ?? '-') . '</td>';
                                echo '<td>' . htmlspecialchars($review['product_name'] ?? '-') . '</td>';
                                echo '<td>' . (int)$review['rating'] . '</td>';
                                echo '<td>';
                                // عرض النجوم بناءً على التقييم
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= (int)$review['rating']) {
                                        echo '<span class="star"><i class="fas fa-star"></i></span>';
                                    } else {
                                        echo '<span class="star star-empty"><i class="fas fa-star"></i></span>';
                                    }
                                }

                                echo '</td>';
                                echo '<td>' . htmlspecialchars($review['created_at']) . '</td>';

                                echo '<td>';
                                // زر استدعاء Modal الحذف
                                echo '<button type="button" class="btn btn-link p-0 text-danger" data-bs-toggle="modal" data-bs-target="#deleteModalReview_' . (int)$review['id'] . '">';
                                echo '<i class="fas fa-trash"></i>';
                                echo '</button>';

                                echo '</td>';
                                echo '</tr>';

                                // Modal الحذف الخاص بهذا التقييم
                                echo '<div class="modal fade" id="deleteModalReview_' . (int)$review['id'] . '" tabindex="-1" aria-labelledby="deleteModalLabelReview_' . (int)$review['id'] . '" aria-hidden="true">';
                                echo '    <div class="modal-dialog">';
                                echo '        <div class="modal-content">'; // استخدمنا تنسيق Modal الافتراضي مع تعديلات CSS
                                echo '            <div class="modal-header">';
                                echo '                <h5 class="modal-title" id="deleteModalLabelReview_' . (int)$review['id'] . '"><i class="fas fa-trash me-2"></i>تأكيد حذف التقييم</h5>';
                                echo '                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>';
                                echo '            </div>';
                                echo '            <div class="modal-body">';
                                echo '                <div style="margin-bottom: 20px;">';
                                echo '                    <i class="fas fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>';
                                echo '                </div>';
                                echo '                <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا التقييم؟</h6>';
                                echo '                <p style="color: var(--text-secondary); margin-bottom: 20px;">';
                                echo '                   التقييم من: <strong style="color: var(--text-primary);">' . htmlspecialchars($review['user_name'] ?? '-') . '</strong> للمنتج: <strong style="color: var(--text-primary);">' . htmlspecialchars($review['product_name'] ?? '-') . '</strong>';
                                echo '                </p>';
                                echo '                <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">';
                                echo '                    <i class="fas fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!';
                                echo '                </p>';
                                echo '            </div>';
                                echo '            <div class="modal-footer">';
                                echo '                <form method="POST" action="reviews.php">'; // يتم الإرسال إلى نفس الملف
                                echo '                    <input type="hidden" name="review_id" value="' . (int)$review['id'] . '">';
                                echo '                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>';
                                echo '                    <button type="submit" name="delete_review" class="btn btn-danger">تأكيد الحذف</button>';
                                echo '                </form>';
                                echo '            </div>';
                                echo '        </div>';
                                echo '    </div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<tr><td colspan="7" class="text-center">لا يوجد تقييمات</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include './includes/footer.php'; ?>

    <!-- Bootstrap Bundle JS for modals and dropdowns -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>