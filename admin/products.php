<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// معالجة إضافة منتج جديد
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $images = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $images = 'prod_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $images);
    }
    $now = date('Y-m-d H:i:s');
    $sql = "INSERT INTO products (name, price, quantity, description, images, created_at) VALUES ('$name', $price, $quantity, '$description', '$images', '$now')";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'تمت إضافة المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء إضافة المنتج';
    }
    header('Location: products.php');
    exit();
}

// معالجة تعديل منتج
if (isset($_POST['update'])) {
    $id = intval($_POST['product_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_sql = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $images = 'prod_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $images);
        $image_sql = ", images='$images'";
    }
    $sql = "UPDATE products SET name='$name', price=$price, quantity=$quantity, description='$description' $image_sql WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'تم تعديل المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء تعديل المنتج';
    }
    echo "<script>location='products.php';</script>";
    exit();
}

// معالجة حذف منتج
if (isset($_POST['delete'])) {
    $id = intval($_POST['product_id']);
    // حذف الصورة من السيرفر أولاً
    $res = mysqli_query($conn, "SELECT images FROM products WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $img = $row['images'];
        if ($img && file_exists('uploads/' . $img)) {
            unlink('uploads/' . $img);
        }
    }
    $sql = "DELETE FROM products WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'تم حذف المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف المنتج';
    }
    echo "<script>location='products.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المنتجات</title>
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
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: #181A1B;
            --card-bg: #23272A;
            --text-primary: #F1F5F9;
            --text-secondary: #A0AEC0;
            --border-color: #2D3748;
            --error-color: #F87171;
            --success-color: #34D399;
            --warning-color: #FBBF24;
        }
        body.dark-mode {
            background: var(--main-bg);
        }
        body.dark-mode table {
            background-color: var(--card-bg);
            color: var(--text-primary);
        }
        body.dark-mode th {
            background-color: var(--primary-color);
            color: #fff;
        }
        body.dark-mode td {
            color: var(--text-primary);
        }
        body.dark-mode tbody tr:nth-child(even) {
            background-color: #23272A;
        }
        body.dark-mode tbody tr:hover {
            background-color: #2D3748;
            color: #fff;
        }
        body.dark-mode .alert-success {
            background: var(--success-color) !important;
            color: #fff !important;
        }
        body.dark-mode .alert-danger {
            background: var(--error-color) !important;
            color: #fff !important;
        }
        body.dark-mode .modal-content {
            background: var(--card-bg) !important;
            color: var(--text-primary) !important;
        }
        body.dark-mode .product-img {
            border: 1px solid var(--border-color);
        }
        body.dark-mode input,
        body.dark-mode textarea {
            background: #23272A;
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        body.dark-mode input:focus,
        body.dark-mode textarea:focus {
            border-color: var(--primary-color);
        }
        body.dark-mode .btn,
        body.dark-mode button {
            color: #fff;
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

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
    </style>
</head>

<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>

    <div class="content">
        <?php
        $page_title = 'المنتجات';
        $breadcrumb = [
            ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
            ['title' => 'المنتجات', 'url' => 'products.php']
        ];
        ?>
        <div class="container">
            <!-- Add Product Button -->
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
                <button type="button" 
                        class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#addProductModal"
                        style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);">
                    <i class="fa fa-plus me-2"></i>إضافة منتج جديد
                </button>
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
        </div>

        <!-- Add Product Modal -->
        <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="addProductModalLabel" style="font-weight: 600;">
                            <i class="fa fa-plus me-2"></i>إضافة منتج جديد
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" enctype="multipart/form-data" class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-tag me-2"></i>اسم المنتج
                                    </label>
                                    <input type="text" id="product_name" name="name" placeholder="أدخل اسم المنتج" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_price" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-money me-2"></i>السعر
                                    </label>
                                    <input type="number" step="0.01" id="product_price" name="price" placeholder="أدخل سعر المنتج" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_quantity" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block; width: 100%;">
                                        <i class="fa fa-cubes me-2"></i>الكمية
                                    </label>
                                    <input type="number" id="product_quantity" name="quantity" placeholder="أدخل الكمية" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                                </div>
                            </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_image" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-image me-2"></i>صورة المنتج
                                    </label>
                                    <input type="file" id="product_image" name="image" accept="image/*" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="product_desc" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-info-circle me-2"></i>الوصف
                                    </label>
                                    <textarea id="product_desc" name="description" placeholder="أدخل وصف المنتج" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none; min-height: 80px;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'"></textarea>
                                </div>
                            </div>
                          
                            <div class="col-12">
                                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                    <button type="button" onclick="resetProductModalForm()" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
                                        <i class="fa fa-refresh me-2"></i>إعادة تعيين
                                    </button>
                                    <button type="submit" name="add" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fa fa-plus me-2"></i>إضافة المنتج
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="editProductModalLabel" style="font-weight: 600;">
                            <i class="fa fa-edit me-2"></i>تعديل بيانات المنتج
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" enctype="multipart/form-data" class="row g-3">
                            <input type="hidden" id="edit_product_id" name="product_id">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_product_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-tag me-2"></i>اسم المنتج
                                    </label>
                                    <input type="text" id="edit_product_name" name="name" placeholder="أدخل اسم المنتج" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_product_price" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-money me-2"></i>السعر
                                    </label>
                                    <input type="number" step="0.01" id="edit_product_price" name="price" placeholder="أدخل سعر المنتج" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_product_quantity" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-cubes me-2"></i>الكمية
                                    </label>
                                    <input type="number" id="edit_product_quantity" name="quantity" placeholder="أدخل الكمية" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                                </div>
                            </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_product_image" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-image me-2"></i>تغيير صورة المنتج (اختياري)
                                    </label>
                                    <input type="file" id="edit_product_image" name="image" accept="image/*" style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_product_desc" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-info-circle me-2"></i>الوصف
                                    </label>
                                    <textarea id="edit_product_desc" name="description" placeholder="أدخل وصف المنتج" required style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none; min-height: 80px;" onfocus="this.style.borderColor='var(--primary-color)'" onblur="this.style.borderColor='var(--border-color)'"></textarea>
                                </div>
                            </div>
                          
                            <div class="col-12">
                                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                    <button type="button" onclick="resetEditProductModalForm()" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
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

        <!-- Delete Product Modal -->
        <div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="deleteProductModalLabel" style="font-weight: 600;">
                            <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px; text-align: center;">
                        <div style="margin-bottom: 20px;">
                            <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                        </div>
                        <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا المنتج؟</h6>
                        <p style="color: var(--text-secondary); margin-bottom: 20px;">
                            سيتم حذف المنتج: <strong id="delete_product_name" style="color: var(--text-primary);"></strong><br>
                            السعر: <strong id="delete_product_price" style="color: var(--text-primary);"></strong>
                        </p>
                        <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                            <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                        </p>
                    </div>
                    <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" id="delete_product_id" name="product_id">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;" onmouseover="this.style.background='#5a6c7d'" onmouseout="this.style.background='var(--text-secondary)'">
                                <i class="fa fa-times me-2"></i>إلغاء
                            </button>
                            <button type="submit" name="delete" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                <i class="fa fa-trash me-2"></i>حذف المنتج
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <h1>المنتجات</h1>
        <div class="products-table">
            <div class="container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>اسم المنتج</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الوصف</th>
                            <th>الصورة</th>
                            <th>تاريخ الإضافة</th>
                            <th>الأجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM products ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        $index = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($product = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $index++ . '</td>';
                                $name_js = addslashes(htmlspecialchars($product['name'], ENT_QUOTES));
                                $desc_js = addslashes(htmlspecialchars($product['description'], ENT_QUOTES));
                                $image_js = addslashes(htmlspecialchars($product['images'], ENT_QUOTES));
                                echo '<td>' . $name_js . '</td>';
                                echo '<td>' . htmlspecialchars($product['price']) . '</td>';
                                echo '<td>' . htmlspecialchars($product['quantity']) . '</td>';
                                echo '<td>' . $desc_js . '</td>';
                                echo '<td><img src="uploads/' . htmlspecialchars($product['images'] ?? '', ENT_QUOTES) . '" class="product-img" alt="صورة المنتج"></td>';
                                echo '<td>' . htmlspecialchars($product['created_at']) . '</td>';
                                echo '<td>' .
                                    '<div style="display:flex; justify-content:center;">' .
                                        '<button type="button" data-bs-toggle="modal" data-bs-target="#editProductModal" onclick="openEditProductModal(' .
                                            $product['id'] . ', \'' . $name_js . '\', ' . $product['price'] . ', ' . $product['quantity'] . ', \'' . $desc_js . '\', \'' . $image_js . '\')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                        '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteProductModal" onclick="openDeleteProductModal(' .
                                            $product['id'] . ', \'' . $name_js . '\', ' . $product['price'] . ')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                                    '</div>' .
                                '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="8">لا يوجد منتجات</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function resetProductModalForm() {
        document.querySelector('#addProductModal form').reset();
        document.querySelectorAll('#addProductModal input, #addProductModal textarea, #addProductModal select').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    function resetEditProductModalForm() {
        document.querySelector('#editProductModal form').reset();
        document.querySelectorAll('#editProductModal input, #editProductModal textarea, #editProductModal select').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    function openEditProductModal(id, name, price, quantity, description, image) {
        document.getElementById('edit_product_id').value = id;
        document.getElementById('edit_product_name').value = name;
        document.getElementById('edit_product_price').value = price;
        document.getElementById('edit_product_quantity').value = quantity;
        document.getElementById('edit_product_desc').value = description;
        // صورة المنتج لا يتم تعبئتها تلقائياً
        if(document.getElementById('edit_product_image')) document.getElementById('edit_product_image').value = '';
        document.querySelectorAll('#editProductModal input, #editProductModal textarea, #editProductModal select').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    function openDeleteProductModal(id, name, price) {
        document.getElementById('delete_product_id').value = id;
        document.getElementById('delete_product_name').textContent = name;
        document.getElementById('delete_product_price').textContent = price;
    }
    <?php if (isset($_SESSION['success'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        var addModal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
        var editModal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
        if (addModal) { addModal.hide(); }
        if (editModal) { editModal.hide(); }
    });
    <?php endif; ?>
    </script>

    <?php include './includes/footer.php'; ?>
</body>

</html>