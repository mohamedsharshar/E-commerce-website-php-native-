<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// إضافة تصنيف جديد
if (isset($_POST['add'])) {
    
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    // مسار رفع الصور
    $dir_name = "uploads/categories/";
    if (!is_dir($dir_name)) { mkdir($dir_name, 0777, true); }
    $image_name = '';
    if (isset($_FILES["images"]) && $_FILES["images"]["name"]) {
        $image_name = uniqid('cat_') . '.' . strtolower(pathinfo($_FILES["images"]["name"], PATHINFO_EXTENSION));
        $image_dir = $dir_name . $image_name;

        // امتداد الملف
        $file_type = strtolower(pathinfo($image_dir, PATHINFO_EXTENSION));
        $allowed_images = ['jpg', 'jpeg', 'png', 'gif'];

        // التحقق من الامتداد
        if (!in_array($file_type, $allowed_images)) {
            $_SESSION['error'] = "مسموح فقط بالصور (JPG, PNG, GIF)";
            header('Location: categories.php');
            exit;
        }

        // رفع الصورة
        if (!move_uploaded_file($_FILES['images']['tmp_name'], $image_dir)) {
            $_SESSION['error'] = "حدث خطأ أثناء رفع الصورة.";
            header('Location: categories.php');
            exit;
        }
    }

    // التحقق من الاسم
    if ($name == '') {
        $_SESSION['error'] = 'اسم التصنيف مطلوب';
        header('Location: categories.php');
        exit;
    }

    // تخزين البيانات في قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO categories (name, description, images) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $description, $image_name);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'تمت إضافة التصنيف بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء إضافة التصنيف';
    }

    $stmt->close();
    header('Location: categories.php');
    exit();
}

// تعديل تصنيف
if (isset($_POST['update'])) {
    $id = intval($_POST['category_id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $image_sql = '';
    $image_name = '';
    if (isset($_FILES['images']) && $_FILES['images']['name']) {
        $dir_name = "uploads/categories/";
        if (!is_dir($dir_name)) { mkdir($dir_name, 0777, true); }
        $image_name = uniqid('cat_') . '.' . strtolower(pathinfo($_FILES["images"]["name"], PATHINFO_EXTENSION));
        $image_dir = $dir_name . $image_name;
        $file_type = strtolower(pathinfo($image_dir, PATHINFO_EXTENSION));
        $allowed_images = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_type, $allowed_images)) {
            $_SESSION['error'] = "مسموح فقط بالصور (JPG, PNG, GIF)";
            header('Location: categories.php');
            exit;
        }
        if (!move_uploaded_file($_FILES['images']['tmp_name'], $image_dir)) {
            $_SESSION['error'] = "حدث خطأ أثناء رفع الصورة.";
            header('Location: categories.php');
            exit;
        }
        // حذف الصورة القديمة
        $old = $conn->query("SELECT images FROM categories WHERE id = $id");
        if ($old && $old_row = $old->fetch_assoc()) {
            $old_image = $old_row['images'];
            if (!empty($old_image) && file_exists($dir_name . $old_image)) {
                @unlink($dir_name . $old_image);
            }
        }
        $image_sql = ", images=?";
    }
    if ($name == '') {
        $_SESSION['error'] = 'اسم التصنيف مطلوب';
    } else {
        if ($image_sql) {
            $stmt = $conn->prepare("UPDATE categories SET name=?, description=? $image_sql WHERE id=?");
            $stmt->bind_param('sssi', $name, $description, $image_name, $id);
        } else {
            $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
            $stmt->bind_param('ssi', $name, $description, $id);
        }
        if ($stmt->execute()) {
            $_SESSION['success'] = 'تم تعديل التصنيف بنجاح';
        } else {
            $_SESSION['error'] = 'حدث خطأ أثناء تعديل التصنيف';
        }
        $stmt->close();
    }
    header('Location: categories.php');
    exit();
}
// حذف تصنيف
if (isset($_POST['delete'])) {
    $id = intval($_POST['category_id']);
    $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'تم حذف التصنيف بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف التصنيف';
    }
    $stmt->close();
    header('Location: categories.php');
    exit();
}

// حذف كل التصنيفات
if (isset($_POST['delete_all_categories'])) {
    $res = mysqli_query($conn, "SELECT images FROM categories");
    while ($r = mysqli_fetch_assoc($res)) {
        if (!empty($r['images']) && file_exists('uploads/categories/' . $r['images'])) {
            @unlink('uploads/categories/' . $r['images']);
        }
    }
    mysqli_query($conn, "DELETE FROM categories");
    $_SESSION['success'] = 'تم حذف جميع التصنيفات بنجاح';
    header('Location: categories.php');
    exit();
}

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
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(0, 209, 161, 0.3);">
                        <i class="fa fa-plus me-2"></i>إضافة تصنيف جديد
                    </button>
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#importCategoriesModal">
                        <i class="fa fa-upload me-2"></i>استيراد تصنيفات
                    </button>
                    <button class="btn btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#deleteAllCategoriesModal"><i class="fa fa-trash me-2"></i>مسح كل التصنيفات</button>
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

        <!-- Add Category Modal -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="addCategoryModalLabel" style="font-weight: 600;">
                            <i class="fa fa-plus me-2"></i>إضافة تصنيف جديد
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST"  accept="image/*"  class="row g-3" enctype="multipart/form-data" required>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">اسم التصنيف</label>
                                    <input type="text" name="name" id="name" placeholder="أدخل اسم التصنيف" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الوصف</label>
                                    <input type="text" name="description" id="description" placeholder="أدخل وصف التصنيف" style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="images" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الصورة</label>
                                    <input type="file" name="images" id="images"  style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'" accept="image/*">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                    <button type="button" onclick="resetCategoryModalForm()" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
                                        <i class="fa fa-refresh me-2"></i>إعادة تعيين
                                    </button>
                                    <button type="submit" name="add" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fa fa-plus me-2"></i>إضافة التصنيف
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Category Modal -->
        <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="editCategoryModalLabel" style="font-weight: 600;">
                            <i class="fa fa-edit me-2"></i>تعديل التصنيف
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" class="row g-3" enctype="multipart/form-data">
                            <input type="hidden" id="edit_category_id" name="category_id">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">اسم التصنيف</label>
                                    <input type="text" id="edit_name" name="name" placeholder="أدخل اسم التصنيف" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_description" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الوصف</label>
                                    <input type="text" id="edit_description" name="description" placeholder="أدخل وصف التصنيف" style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_images" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">الصورة (اختياري)</label>
                                    <input type="file" name="images" id="edit_images"  style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'" accept="image/*">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                    <button type="button" onclick="resetEditCategoryModalForm()" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
                                        <i class="fa fa-refresh me-2"></i>إعادة تعيين
                                    </button>
                                    <button type="submit" name="update" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fa fa-save me-2"></i>حفظ التعديلات
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Category Modal -->
        <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="deleteCategoryModalLabel" style="font-weight: 600;">
                            <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px; text-align: center;">
                        <div style="margin-bottom: 20px;">
                            <i class="fa fa-folder-times" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                        </div>
                        <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا التصنيف؟</h6>
                        <p style="color: var(--text-secondary); margin-bottom: 20px;">
                            سيتم حذف التصنيف: <strong id="delete_category_name" style="color: var(--text-primary);"></strong>
                        </p>
                        <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                            <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                        </p>
                    </div>
                    <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" id="delete_category_id" name="category_id">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
                                <i class="fa fa-times me-2"></i>إلغاء
                            </button>
                            <button type="submit" name="delete" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                <i class="fa fa-trash me-2"></i>حذف التصنيف
                            </button>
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

        <!-- Delete All Categories Modal -->
        <div class="modal fade" id="deleteAllCategoriesModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background:linear-gradient(135deg,var(--error-color),#C53030);color:white;border-bottom:none;border-radius:12px 12px 0 0;">
                        <h5 class="modal-title" style="font-weight:600;"><i class="fa fa-exclamation-triangle me-2"></i>تأكيد حذف كل التصنيفات</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center" style="padding:30px;">
                        <i class="fa fa-trash" style="font-size:48px;color:var(--error-color);margin-bottom:15px;"></i>
                        <h6 style="color:var(--text-primary);margin-bottom:15px;">هل أنت متأكد أنك تريد حذف جميع التصنيفات؟</h6>
                        <p style="color:var(--text-secondary);margin-bottom:20px;">سيتم حذف جميع التصنيفات وجميع صورها بشكل نهائي ولا يمكن التراجع عن هذا الإجراء.</p>
                    </div>
                    <div class="modal-footer" style="border-top:none;justify-content:center;padding:20px 30px 30px;">
                        <form method="POST" action="categories.php">
                            <button type="submit" name="delete_all_categories" class="btn btn-danger me-2">تأكيد حذف الكل</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        </form>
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
                                if (!empty($category['images'])) {
                                    echo '<img src="uploads/categories/' . htmlspecialchars($category['images']) . '" alt="' . htmlspecialchars($category['name']) . '" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">';
                                } else {
                                    echo '<span style="color:#aaa;">بدون صورة</span>';
                                }
                                echo '</td>';
                                echo '<td>' . htmlspecialchars($category['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($category['description']) . '</td>';
                                echo '<td>' .
                                    '<button type="button" data-bs-toggle="modal" data-bs-target="#editCategoryModal" onclick="openEditCategoryModal(' . $category['id'] . ', \'' . htmlspecialchars(addslashes($category['name']), ENT_QUOTES) . '\', \'' . htmlspecialchars(addslashes($category['description']), ENT_QUOTES) . '\')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                    '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal" onclick="openDeleteCategoryModal(' . $category['id'] . ', \'' . htmlspecialchars(addslashes($category['name']), ENT_QUOTES) . '\')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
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