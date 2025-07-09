<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

$page_title = 'قائمة المنتجات';
$breadcrumb = [
    ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
    ['title' => 'قائمة المنتجات', 'url' => 'products.php']
];

// إضافة منتج جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $imageNames = [];
    if (isset($_FILES['images']) && count($_FILES['images']['name']) > 0) {
        $uploadDir = __DIR__ . '/uploads/';
        foreach ($_FILES['images']['name'] as $key => $imgName) {
            if ($_FILES['images']['error'][$key] === 0 && !empty($imgName)) {
                $ext = pathinfo($imgName, PATHINFO_EXTENSION);
                $newName = uniqid('prod_', true) . '.' . $ext;
                move_uploaded_file($_FILES['images']['tmp_name'][$key], $uploadDir . $newName);
                $imageNames[] = $newName;
            }
        }
    }
    $images = implode(',', $imageNames);
    $sql = "INSERT INTO products (name,description,price,quantity,images) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        $stmt->bind_param("ssiss", $name, $description, $price, $quantity, $images);
        if ($stmt->execute()) {
            $_SESSION['success'] = "تم اضافة المنتج بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء اضافة المنتج: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء اضافة المنتج: " . mysqli_error($conn);
    }
    header('Location: products.php');
    exit();
}

// حذف منتج
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    if ($del) {
        $_SESSION['success'] = "تم حذف المنتج بنجاح.";
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء حذف المنتج: " . mysqli_error($conn);
    }
    header('Location: products.php');
    exit();
}

// تعديل منتج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $id = intval($_POST['product_id']);
    $name = trim($_POST['edit_name']);
    $description = trim($_POST['edit_description']);
    $price = floatval($_POST['edit_price']);
    $quantity = intval($_POST['edit_quantity']);
    $images = '';
    if (isset($_FILES['edit_images']) && count($_FILES['edit_images']['name']) > 0 && $_FILES['edit_images']['name'][0] != '') {
        $uploadDir = __DIR__ . '/uploads/';
        $imageNames = [];
        foreach ($_FILES['edit_images']['name'] as $key => $imgName) {
            if ($_FILES['edit_images']['error'][$key] === 0 && !empty($imgName)) {
                $ext = pathinfo($imgName, PATHINFO_EXTENSION);
                $newName = uniqid('prod_', true) . '.' . $ext;
                move_uploaded_file($_FILES['edit_images']['tmp_name'][$key], $uploadDir . $newName);
                $imageNames[] = $newName;
            }
        }
        $images = implode(',', $imageNames);
    } else {
        $images = $_POST['old_images'];
    }
    $sql = "UPDATE products SET name=?, description=?, price=?, quantity=?, images=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        $stmt->bind_param("ssissi", $name, $description, $price, $quantity, $images, $id);
        if ($stmt->execute()) {
            $_SESSION['success'] = "تم تعديل المنتج بنجاح.";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء تعديل المنتج: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = "حدث خطأ أثناء تعديل المنتج: " . mysqli_error($conn);
    }
    header('Location: products.php');
    exit();
}

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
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
        body {
            background: var(--main-bg);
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
        table, th, td {
            border: none !important;
        }
        th, td {
            padding: 12px 16px;
            text-align: center;
            color: var(--text-primary);
            font-size: 15px;
            vertical-align: middle;
            word-break: break-word;
        }
        th {
            background-color: var(--primary-color) !important;
            color: #fff !important;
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
        .product-images {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            justify-content: center;
        }
        .product-images img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 6px rgba(0,0,0,0.07);
            background: #f9f9f9;
        }
        .edit-btn, .delete-btn {
            display: inline-block;
            padding: 7px 13px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 6px;
            font-size: 16px;
            margin: 0 2px;
            color: #fff;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(29, 209, 161, 0.08);
        }
        .edit-btn {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        }
        .edit-btn:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }
        .delete-btn {
            background: linear-gradient(135deg, var(--error-color), #C53030);
        }
        .delete-btn:hover {
            background: linear-gradient(135deg, #C53030, var(--error-color));
            box-shadow: 0 4px 12px rgba(229, 62, 62, 0.15);
        }
        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 15px;
            text-align: center;
            border: none;
        }
        .alert-success {
            background: var(--success-color);
            color: #fff;
        }
        .alert-danger {
            background: var(--error-color);
            color: #fff;
        }
        @media (max-width: 1300px) { .container { width: 98%; padding: 10px; } }
        @media (max-width: 900px) {
            .container { width: 100% !important; padding: 0 8px; }
            table th, table td { font-size: 13px; padding: 8px 6px; }
            h1 { font-size: 22px; }
        }
        @media (max-width: 700px) {
            .container { width: 100%; padding: 2px; }
            table th, table td { font-size: 12px; padding: 6px 4px; }
            .edit-btn, .delete-btn { font-size: 12px !important; padding: 8px 10px !important; }
        }
        @media (max-width: 500px) {
            .container { padding: 0 2px; }
            table { min-width: 350px; width: 100%; display: table; }
            table thead { font-size: 11px; }
            table th, table td { font-size: 11px; padding: 4px 2px; }
            .d-flex { flex-direction: column !important; align-items: stretch !important; }
            .edit-btn, .delete-btn { font-size: 11px !important; padding: 6px 6px !important; }
        }
        /* منع خروج الجدول عن الصفحة */
        .container { overflow-x: auto; }
        table { max-width: 100%; }
    </style>
</head>
<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    <div class="content">
        <div class="container">
            <!-- العنوان والمسار -->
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
                <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fa fa-plus me-2"></i>إضافة منتج جديد</button>
            </div>

            <!-- رسائل النجاح/الخطأ -->
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- جدول المنتجات -->
            <div class="products-table">
                <table>
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>اسم المنتج</th>
                            <th>الوصف</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الصور</th>
                            <th>تاريخ الإضافة</th>
                            <th>آخر تعديل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $index = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $index++ . '</td>';
                                echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['price']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['quantity']) . '</td>';
                                echo '<td><div class="product-images">';
                                $imgs = explode(',', $row['images']);
                                foreach ($imgs as $img) {
                                    if ($img) echo '<img src="uploads/' . htmlspecialchars($img) . '" alt="صورة المنتج">';
                                }
                                echo '</div></td>';
                                echo '<td>' . htmlspecialchars($row['created_at'] ?? '-') . '</td>';
                                echo '<td>' . htmlspecialchars($row['updated_at'] ?? '-') . '</td>';
                                echo '<td>';
                                $js_name = htmlspecialchars(addslashes($row['name']), ENT_QUOTES);
                                $js_description = htmlspecialchars(addslashes($row['description']), ENT_QUOTES);
                                $js_images = addslashes($row['images']);
                                echo '<button class="edit-btn" data-bs-toggle="modal" data-bs-target="#editProductModal" onclick="openEditModal(' . $row['id'] . ', \'$js_name\', \'$js_description\', ' . $row['price'] . ', ' . $row['quantity'] . ', \'$js_images\')"><i class="fa fa-edit"></i></button>';
                                echo '<button class="delete-btn" data-bs-toggle="modal" data-bs-target="#deleteProductModal" onclick="openDeleteModal(' . $row['id'] . ', \'' . htmlspecialchars(addslashes($row['name'])) . '\')"><i class="fa fa-trash"></i></button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="9">لا يوجد منتجات</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- مودال إضافة منتج -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="addProductModalLabel" style="font-weight: 600;">
                        <i class="fa fa-box-open me-2"></i>إضافة منتج جديد
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="" autocomplete="off" enctype="multipart/form-data" class="row g-3">
                        <div class="col-md-6">
                            <label>اسم المنتج</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>السعر</label>
                            <input type="number" name="price" min="0" step="0.01" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label>الوصف</label>
                            <textarea name="description" rows="2" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>الكمية</label>
                            <input type="number" name="quantity" min="0" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>رفع صورة/صور المنتج (يمكن اختيار أكثر من صورة)</label>
                            <input type="file" name="images[]" multiple accept="image/*" class="form-control">
                        </div>
                        <div class="col-12">
                            <button type="submit" name="add_product" class="btn btn-success w-100" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; border-radius: 8px; font-weight: 600; font-size: 16px;">إضافة المنتج</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال تعديل منتج -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title" id="editProductModalLabel" style="font-weight: 600;">
                        <i class="fa fa-edit me-2"></i>تعديل منتج
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <form method="POST" action="" autocomplete="off" enctype="multipart/form-data" class="row g-3">
                        <input type="hidden" name="product_id" id="edit_product_id">
                        <div class="col-md-6">
                            <label>اسم المنتج</label>
                            <input type="text" name="edit_name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>السعر</label>
                            <input type="number" name="edit_price" id="edit_price" min="0" step="0.01" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label>الوصف</label>
                            <textarea name="edit_description" id="edit_description" rows="2" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>الكمية</label>
                            <input type="number" name="edit_quantity" id="edit_quantity" min="0" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>تغيير الصور (يمكن اختيار أكثر من صورة)</label>
                            <input type="file" name="edit_images[]" multiple accept="image/*" class="form-control">
                            <input type="hidden" name="old_images" id="edit_old_images">
                        </div>
                        <div class="col-12">
                            <button type="submit" name="edit_product" class="btn btn-success w-100" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; border-radius: 8px; font-weight: 600; font-size: 16px;">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال حذف منتج -->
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
                        <i class="fa fa-box-open" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                    </div>
                    <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا المنتج؟</h6>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">
                        سيتم حذف المنتج: <strong id="delete_product_name" style="color: var(--text-primary);"></strong>
                    </p>
                    <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                        <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                    </p>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                    <form method="GET" action="products.php" style="display: inline;">
                        <input type="hidden" id="delete_product_id" name="delete">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;"
                            onmouseover="this.style.background='#5a6c7d'"
                            onmouseout="this.style.background='var(--text-secondary)'">
                            <i class="fa fa-times me-2"></i>إلغاء
                        </button>
                        <button type="submit" name="delete" class="btn btn-danger"
                            style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform='translateY(0)'">
                            <i class="fa fa-trash me-2"></i>حذف المنتج
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // فتح مودال التعديل مع تعبئة البيانات
    function openEditModal(id, name, description, price, quantity, images) {
        document.getElementById('edit_product_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_quantity').value = quantity;
        document.getElementById('edit_old_images').value = images;
        // لا تفتح المودال برمجياً إذا كان الزر يحمل data-bs-toggle="modal"
        // فقط عبئ الحقول
    }
    // فتح مودال الحذف مع تعبئة البيانات
    function openDeleteModal(id, name) {
        document.getElementById('delete_product_id').value = id;
        document.getElementById('delete_product_name').textContent = name;
        // لا تفتح المودال برمجياً إذا كان الزر يحمل data-bs-toggle="modal"
    }
    // إغلاق المودالات تلقائياً بعد نجاح العملية
    <?php if (isset($_SESSION['success'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        var addModal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
        var editModal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
        var deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteProductModal'));
        if (addModal) addModal.hide();
        if (editModal) editModal.hide();
        if (deleteModal) deleteModal.hide();
    });
    <?php endif; ?>
    </script>
    <?php include './includes/footer.php'; ?>
</body>
</html>