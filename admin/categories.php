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
require_once '../config.php';

$import_message = '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التصنيفات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/categories.css">
</head>

<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>

    <div class="content">
        <?php
        $page_title = 'التصنيفات';
        $breadcrumb = [
            ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
            ['title' => 'التصنيفات', 'url' => 'categories.php']
        ];
        ?>
        <div class="container">
            <h1 class="text-center mb-4" style="color: var(--primary-color);">التصنيفات</h1>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <small>
                    <a href="dashboard.php" style="color: var(--primary-color); text-decoration:none;">لوحة التحكم</a> &gt; التصنيفات
                </small>
                <div class='main_process'>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoriesModal">
                        <i class="fa fa-plus me-2"></i>إضافة تصنيف
                    </button>
                    <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#importCategoriesModal">
                        استيراد تصنيفات
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllCategoriesModal">
                        <i class="fa fa-trash me-2"></i>مسح كل التصنيفات
                    </button>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <?php if ($import_message) echo $import_message; ?>
        </div>
        <!-- Add categories Modal -->
        <div class="modal fade" id="addCategoriesModal" tabindex="-1" aria-labelledby="addCategoriesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
                        <h5 class="modal-title" id="addCategoriesModalLabel"><i class="fa fa-plus me-2"></i>إضافة تصنيف جديد</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>
                    <div class="modal-body" style="padding: 36px;">
                        <form method="POST" action="./process_categories/insert.php" enctype="multipart/form-data" id="addcategoriesForm">
                            <div class="mb-3">
                                <label class="form-label">اسم التصنيف <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">الوصف <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">صورة التصنيف</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary px-4">إضافة التصنيف</button>
                                <button type="button" class="btn btn-secondary ms-2" data-bs-dismiss="modal">إلغاء</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Import Categories Modal -->
        <div class="modal fade" id="importCategoriesModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius:12px;overflow:hidden;">
                    <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-color),var(--accent-color));color:white;">
                        <h5 class="modal-title"><i class="fa fa-upload me-2"></i>استيراد تصنيفات دفعة واحدة</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="background:var(--card-bg);">
                        <form method="post" action="./process_categories/import.php" enctype="multipart/form-data" class="mt-3">
                            <input type="hidden" name="import_categories" value="1">
                            <div class="mb-3">
                                <label class="form-label">رفع ملف CSV</label>
                                <input type="file" class="form-control" name="categories_file" accept=".csv">
                            </div>
                            <div class="text-center text-muted mb-2">أو</div>
                            <div class="mb-3">
                                <label class="form-label">رابط API لجلب التصنيفات (اختياري)</label>
                                <input type="url" class="form-control" name="api_url" placeholder="https://api.example.com/categories">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">استيراد التصنيفات</button>
                        </form>
                        <div class="mt-3 text-muted" style="font-size:0.95rem;">
                            <b>ملاحظة:</b> يدعم الاستيراد من ملفات CSV أو من API يعيد بيانات التصنيفات بصيغة JSON.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="categories-table">
            <div class="container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>الصورة</th>
                            <th>اسم التصنيف</th>
                            <th>الوصف</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                        $index = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($category = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $index++ . '</td>';
                                echo '<td>';
                                $img_path = 'uploads/categories/' . $category['images'];
                                if (!empty($category['images']) && file_exists($img_path)) {
                                    echo '<img src="' . $img_path . '" alt="' . htmlspecialchars($category['name']) . '" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">';
                                } else {
                                    echo '<span style="color:#aaa;">بدون صورة</span>';
                                }
                                echo '</td>';
                                echo '<td>' . htmlspecialchars($category['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($category['description']) . '</td>';
                                echo '<td>';
                                echo '<a href="category_view.php?id=' . $category['id'] . '" class="btn btn-info btn-sm me-2" title="عرض التصنيف" style="background:transparent;border:none;cursor:pointer;color:#2563EB;margin:0 2px;"><i class="fa fa-eye"></i></a>';
                                echo '<button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal' . $category['id'] . '" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#F59E42;margin:0 2px;"><i class="fa fa-edit"></i></button>';
                                echo '<button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal' . $category['id'] . '" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#EF4444;margin:0 2px;"><i class="fa fa-trash"></i></button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="4">لا يوجد تصنيفات</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <script>
        $(document).ready(function() {
            function applyCustomTableDark() {
                $('.custom-table').css({
                    'background': '#23272f',
                    'color': '#e2e8f0',
                    'border-color': '#444'
                });
                $('.custom-table th').css({
                    'background': '#1DD1A1',
                    'color': '#fff',
                    'border-color': '#444'
                });
                $('.custom-table td').css({
                    'color': '#e2e8f0',
                    'border-color': '#444'
                });
                $('.custom-table tbody tr:nth-child(even)').css('background', '#23272f');
                $('.custom-table tbody tr:hover').css('background', '#333');
            }

            function removeCustomTableDark() {
                $('.custom-table').css({
                    'background': '',
                    'color': '',
                    'border-color': ''
                });
                $('.custom-table th').css({
                    'background': '',
                    'color': '',
                    'border-color': ''
                });
                $('.custom-table td').css({
                    'color': '',
                    'border-color': ''
                });
                $('.custom-table tbody tr:nth-child(even)').css('background', '');
                $('.custom-table tbody tr:hover').css('background', '');
            }
            if (localStorage.getItem('darkmode') === 'on') applyCustomTableDark();
            window.enableDark = (function(orig) {
                return function() {
                    orig && orig();
                    applyCustomTableDark();
                };
            })(window.enableDark);
            window.disableDark = (function(orig) {
                return function() {
                    orig && orig();
                    removeCustomTableDark();
                };
            })(window.disableDark);
        });
    </script>

    <?php include './includes/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>