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
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الماركات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./css/brands.css">
</head>

<body>
    <style>
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border: none;
        }
        .search input::placeholder {
            color: #fff !important;
        }
    </style>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    <div class="content">
        <div class="container">
            <h1 class="text-center mb-4" style="color: var(--primary-color);">المركات</h1>
            <div class="search d-flex justify-content-between align-items-center mb-3 gap-2 ">
                <form method="get" action="" class="d-flex w-100 gap-2" style="flex-wrap:nowrap;">
                    <div class="input-group position-relative" style="flex:1;">
                        <input type="search" name="search" id="searchInput" class="form-control" placeholder="ابحث عن مركات مختلفه" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right:2.5rem;background: linear-gradient(135deg, var(--primary-color), var(--accent-color));">
                    </div>
                    <button class="btn btn-primary" type="submit">ابحث</button>
                </form>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5>الماركات</h5>
                    <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; الماركات</small>
                </div>
                <div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                        <i class="fa fa-plus me-2"></i>إضافة ماركة جديدة
                    </button>
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#importBrandsModal">
                        <i class="fa fa-upload me-2"></i>استيراد ماركات
                    </button>
                    <button class="btn btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#deleteAllBrandsModal"><i class="fa fa-trash me-2"></i>مسح كل الماركات</button>
                </div>
            </div>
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
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الماركة</th>
                        <th>الصورة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM brands ORDER BY id DESC");
                    $index = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($brand = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td>' . $index++ . '</td>';
                            echo '<td>' . htmlspecialchars($brand['name']) . '</td>';
                            echo '<td>';
if ($brand['image']) {
    echo '<img src="uploads/brands/' . htmlspecialchars($brand['image']) . '" class="brand-img" alt="صورة الماركة">';
} else {
    echo '-';
}
                            echo '</td>';
                            $brand_id = (int)$brand['id'];
                            $brand_name = htmlspecialchars(addslashes($brand['name']), ENT_QUOTES);
                            $brand_image = htmlspecialchars(addslashes($brand['image']), ENT_QUOTES);
                            echo '<td>' .
                                '<button type="button" data-bs-toggle="modal" data-bs-target="#editBrandModal" onclick="openEditBrandModal(' . $brand_id . ', \'' . $brand_name . '\', \'' . $brand_image . '\')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteBrandModal" onclick="openDeleteBrandModal(' . $brand_id . ', \'' . $brand_name . '\')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                                '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4">لا يوجد ماركات</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- إضافة ماركة -->
    <div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="addBrandModalLabel" style="font-weight: 600;">
                        <i class="fa fa-plus me-2"></i>إضافة ماركة جديدة
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="./process_brands/insert.php" enctype="multipart/form-data" class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                    <i class="fa fa-tag me-2"></i>اسم الماركة
                                </label>
                                <input type="text" id="brand_name" name="name" placeholder="أدخل اسم الماركة" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand_image" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                    <i class="fa fa-image me-2"></i>صورة الماركة
                                </label>
                                <input  type="file" id="brand_image" name="image" accept="image/*" style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                <button type="submit" name="add" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);">
                                    <i class="fa fa-plus me-2"></i>إضافة الماركة
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- تعديل ماركة -->
    <div class="modal fade" id="editBrandModal" tabindex="-1" aria-labelledby="editBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editBrandModalLabel" style="font-weight: 600;">
                        <i class="fa fa-edit me-2"></i>تعديل بيانات الماركة
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" enctype="multipart/form-data" class="row g-3">
                        <input type="hidden" id="edit_brand_id" name="brand_id">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_brand_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                    <i class="fa fa-tag me-2"></i>اسم الماركة
                                </label>
                                <input type="text" id="edit_brand_name" name="name" placeholder="أدخل اسم الماركة" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_brand_image" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                    <i class="fa fa-image me-2"></i>تغيير صورة الماركة (اختياري)
                                </label>
                                <input type="file" id="edit_brand_image" name="image" accept="image/*" style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                <button type="submit" name="update" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">
                                    <i class="fa fa-save me-2"></i>حفظ التعديلات
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- حذف ماركة -->
    <div class="modal fade" id="deleteBrandModal" tabindex="-1" aria-labelledby="deleteBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="deleteBrandModalLabel" style="font-weight: 600;">
                        <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px; text-align: center;">
                    <div style="margin-bottom: 20px;">
                        <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                    </div>
                    <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذه الماركة؟</h6>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">
                        سيتم حذف الماركة: <strong id="delete_brand_name" style="color: var(--text-primary);"></strong>
                    </p>
                    <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                        <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                    </p>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                    <form method="POST" style="display: inline;">
                        <input type="hidden" id="delete_brand_id" name="brand_id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;">
                            <i class="fa fa-times me-2"></i>إلغاء
                        </button>
                        <button type="submit" name="delete" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);">
                            <i class="fa fa-trash me-2"></i>حذف الماركة
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Import Brands Modal -->
    <div class="modal fade" id="importBrandsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-color),var(--accent-color));color:white;">
                    <h5 class="modal-title"><i class="fa fa-upload me-2"></i>استيراد ماركات دفعة واحدة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="background:var(--card-bg);">
                    <form method="post" action="" enctype="multipart/form-data" class="mt-3">
                        <input type="hidden" name="import_brands" value="1">
                        <div class="mb-3">
                            <label class="form-label">رفع ملف CSV</label>
                            <input type="file" class="form-control" name="brands_file" accept=".csv">
                        </div>
                        <div class="text-center text-muted mb-2">أو</div>
                        <div class="mb-3">
                            <label class="form-label">رابط API لجلب الماركات (اختياري)</label>
                            <input type="url" class="form-control" name="api_url" placeholder="https://api.example.com/brands">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">استيراد الماركات</button>
                    </form>
                    <div class="mt-3 text-muted" style="font-size:0.95rem;">
                        <b>ملاحظة:</b> يدعم الاستيراد من ملفات CSV أو من API يعيد بيانات الماركات بصيغة JSON.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete All Brands Modal -->
    <div class="modal fade" id="deleteAllBrandsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background:linear-gradient(135deg,var(--error-color),#C53030);color:white;border-bottom:none;border-radius:12px 12px 0 0;">
                    <h5 class="modal-title" style="font-weight:600;"><i class="fa fa-exclamation-triangle me-2"></i>تأكيد حذف كل الماركات</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center" style="padding:30px;">
                    <i class="fa fa-trash" style="font-size:48px;color:var(--error-color);margin-bottom:15px;"></i>
                    <h6 style="color:var(--text-primary);margin-bottom:15px;">هل أنت متأكد أنك تريد حذف جميع الماركات؟</h6>
                    <p style="color:var(--text-secondary);margin-bottom:20px;">سيتم حذف جميع الماركات وجميع صورها بشكل نهائي ولا يمكن التراجع عن هذا الإجراء.</p>
                </div>
                <div class="modal-footer" style="border-top:none;justify-content:center;padding:20px 30px 30px;">
                    <form method="POST" action="brands.php">
                        <button type="submit" name="delete_all_brands" class="btn btn-danger me-2">تأكيد حذف الكل</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // تم حذف كود زر clearSearch
        $('#searchInput').on('input', function() {
            if ($(this).val() === '') {
                window.location = window.location.pathname;
            }
        });
        $('#searchInput').on('keydown', function(e) {
            if (e.key === 'Enter') {
                $(this).closest('form').submit();
            }
        });
    </script>
    <?php include './includes/footer.php'; ?>
</body>

</html>