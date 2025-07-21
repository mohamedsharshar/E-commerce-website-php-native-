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

// استيراد تصنيفات من CSV أو API
$import_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_categories'])) {
    $categories = [];
    if (isset($_FILES['categories_file']) && $_FILES['categories_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['categories_file']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['categories_file']['name'], PATHINFO_EXTENSION));
        if ($ext === 'csv') {
            if (($handle = fopen($file, 'r')) !== false) {
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $categories[] = array_combine($header, $row);
                }
                fclose($handle);
            }
        } else {
            $import_message = '<div class="alert alert-danger">صيغة الملف غير مدعومة.</div>';
        }
    } elseif (!empty($_POST['api_url'])) {
        $api_url = $_POST['api_url'];
        $json = @file_get_contents($api_url);
        if ($json) {
            $data = json_decode($json, true);
            if (is_array($data)) {
                $categories = $data;
            } else {
                $import_message = '<div class="alert alert-danger">فشل في قراءة بيانات JSON من الـ API.</div>';
            }
        } else {
            $import_message = '<div class="alert alert-danger">تعذر الاتصال بالـ API.</div>';
        }
    }
    if ($categories && !$import_message) {
        $count = 0;
        foreach ($categories as $cat) {
            $name = isset($cat['name']) ? trim($cat['name']) : '';
            $description = isset($cat['description']) ? trim($cat['description']) : '';
            $image = isset($cat['image']) ? trim($cat['image']) : '';
            if ($name !== '') {
                $stmt = $conn->prepare("INSERT INTO categories (name, description, images) VALUES (?, ?, ?)");
                $stmt->bind_param('sss', $name, $description, $image);
                if ($stmt->execute()) {
                    $count++;
                }
                $stmt->close();
            }
        }
        $import_message = '<div class="alert alert-success">تم استيراد ' . $count . ' تصنيف بنجاح.</div>';
    } elseif (!$import_message) {
        $import_message = '<div class="alert alert-warning">لم يتم العثور على تصنيفات صالحة للاستيراد.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التصنيفات</title>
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

        .container {
            margin: auto;
            width: 1200px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            direction: rtl;
            background-color: var(--card-bg);
            box-shadow: var(--shadow);
            border-radius: 8px;
            overflow: hidden;
            table-layout: fixed;
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
            color: var(--text-primary);
            font-size: 15px;
            vertical-align: middle;
            word-break: break-word;
        }

        th {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center !important;
        }

        tbody tr:nth-child(even) {
            background-color: var(--main-bg);
        }

        tbody tr:hover {
            background-color: rgb(178 188 197 / 0.2);
            color: #fff;
            cursor: pointer;
            transition: 0.2s ease-in-out;
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-top: 30px;
            font-size: 28px;
        }
    </style>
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
            <!-- Add Category Button -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5><?php echo $page_title; ?></h5>
                    <small>
                        <?php
                        foreach ($breadcrumb as $i => $item) {
                            if ($i > 0) echo ' &gt; ';
                            if (!empty($item['url']) && $i < count($breadcrumb) - 1) {
                                echo '<a href="' . $item['url'] . '" style="color: var(--primary-color); text-decoration: none;">' . $item['title'] . '</a>';
                            } else {
                                echo $item['title'];
                            }
                        }
                        ?>
                    </small>
                </div>
                <div>
                    <a href="insert_category_form.php" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(0, 209, 161, 0.3);">
                        <i class="fa fa-plus me-2"></i>إضافة تصنيف جديد
                    </a>
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#importCategoriesModal">
                        <i class="fa fa-upload me-2"></i>استيراد تصنيفات
                    </button>
                    <button class="btn btn-danger ms-2" onclick="confirmDeleteAllCategories()">
                        <i class="fa fa-trash me-2"></i>مسح كل التصنيفات
                    </button>
                </div>
            </div>

            <!-- Success/Error Messages -->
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
            <?php if($import_message) echo $import_message; ?>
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
                        <form method="post" action="" enctype="multipart/form-data" class="mt-3">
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

        <h1>التصنيفات</h1>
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
                                echo '<td>' .
                                    '<a href="edit_category_form.php?id=' . $category['id'] . '" class="btn btn-sm btn-primary me-1" title="تعديل"><i class="fa fa-edit"></i></a>' .
                                    '<a href="#" onclick="confirmDeleteCategory(\'' . $category['id'] . '\', \'' . htmlspecialchars(addslashes($category['name']), ENT_QUOTES) . '\')" class="btn btn-sm btn-danger" title="حذف"><i class="fa fa-trash"></i></a>' .
                                '</td>';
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
    function resetCategoryModalForm() {
        document.querySelector('#addCategoryModal form').reset();
        document.querySelectorAll('#addCategoryModal input').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    function resetEditCategoryModalForm() {
        document.querySelector('#editCategoryModal form').reset();
        document.querySelectorAll('#editCategoryModal input').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    function openEditCategoryModal(catId, catName, catDesc) {
        document.getElementById('edit_category_id').value = catId;
        document.getElementById('edit_name').value = catName;
        document.getElementById('edit_description').value = catDesc;
        document.querySelectorAll('#editCategoryModal input').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    function openDeleteCategoryModal(catId, catName) {
        document.getElementById('delete_category_id').value = catId;
        document.getElementById('delete_category_name').textContent = catName;
    }
    <?php if (isset($_SESSION['success'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        var addModal = bootstrap.Modal.getInstance(document.getElementById('addCategoryModal'));
        var editModal = bootstrap.Modal.getInstance(document.getElementById('editCategoryModal'));
        if (addModal) { addModal.hide(); }
        if (editModal) { editModal.hide(); }
    });
    <?php endif; ?>
    </script>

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

    <?php include './includes/footer.php'; ?>
</body>

</html>