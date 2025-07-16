<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

// جمع التصنيفات والماركات
$categories = [];
$brands = [];
$cat_res = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
while ($row = mysqli_fetch_assoc($cat_res)) {
    $categories[] = $row;
}
$brand_res = mysqli_query($conn, "SELECT id, name FROM brands ORDER BY name ASC");
while ($row = mysqli_fetch_assoc($brand_res)) {
    $brands[] = $row;
}

// إضافة منتج جديد
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : 'NULL';
    $brand_id = !empty($_POST['brand_id']) ? intval($_POST['brand_id']) : 'NULL';
    $images = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $images = 'prod_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $images);
    }
    $now = date('Y-m-d H:i:s');
    $sql = "INSERT INTO products (name, price, quantity, description, images, category_id, brand_id, created_at) VALUES ('{$name}', {$price}, {$quantity}, '{$description}', '{$images}', {$category_id}, {$brand_id}, '{$now}')";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'تمت إضافة المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء إضافة المنتج: ' . mysqli_error($conn);
    }
    header('Location: products.php');
    exit();
}

// تعديل منتج
if (isset($_POST['update']) && isset($_POST['product_id'])) {
    $id = intval($_POST['product_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : 'NULL';
    $brand_id = !empty($_POST['brand_id']) ? intval($_POST['brand_id']) : 'NULL';
    $image_sql = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newImage = 'prod_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $newImage);
        $image_sql = ", images='{$newImage}'";
    }
    $sql = "UPDATE products SET name='{$name}', price={$price}, quantity={$quantity}, description='{$description}', category_id={$category_id}, brand_id={$brand_id} {$image_sql} WHERE id={$id}";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'تم تعديل المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء تعديل المنتج: ' . mysqli_error($conn);
    }
    header('Location: products.php');
    exit();
}

// حذف منتج
if (isset($_POST['delete']) && isset($_POST['product_id'])) {
    $id = intval($_POST['product_id']);
    $res = mysqli_query($conn, "SELECT images FROM products WHERE id={$id}");
    if ($r = mysqli_fetch_assoc($res)) {
        if (!empty($r['images']) && file_exists('uploads/' . $r['images'])) {
            unlink('uploads/' . $r['images']);
        }
    }
    if (mysqli_query($conn, "DELETE FROM products WHERE id={$id}")) {
        $_SESSION['success'] = 'تم حذف المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء حذف المنتج: ' . mysqli_error($conn);
    }
    header('Location: products.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المنتجات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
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

        .custom-table {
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

        .custom-table th,
        .custom-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
            color: var(--text-primary);
            font-size: 15px;
            vertical-align: middle;
            word-break: break-word;
        }

        .custom-table th {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
        }

        .custom-table tbody tr:nth-child(even) {
            background-color: var(--main-bg);
        }

        .custom-table tbody tr:hover {
            background-color: rgb(178 188 197 / 0.2);
            color: #fff;
            cursor: pointer;
            transition: 0.2s ease-in-out;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border: none;
        }

        .btn-success {
            background: var(--success-color);
            border: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--error-color), #C53030);
            border: none;
        }

        .btn-warning {
            background: var(--accent-color);
            border: none;
            color: white;
        }
    </style>
</head>

<body>

    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    <div class="content">
        <div class="container py-4">
            <h1 class="text-center mb-4" style="color: var(--primary-color);">المنتجات</h1>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; border:none; border-radius:8px; margin-bottom:20px; padding:15px;">
                    <i class="fa fa-check-circle me-2"></i><?php echo $_SESSION['success'];
                                                            unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; border:none; border-radius:8px; margin-bottom:20px; padding:15px;">
                    <i class="fa fa-exclamation-circle me-2"></i><?php echo $_SESSION['error'];
                                                                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration:none;">لوحة التحكم</a> &gt; المنتجات</small>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);"><i class="fa fa-plus me-2"></i>إضافة منتج</button>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الوصف</th>
                        <th>التصنيف</th>
                        <th>الماركة</th>
                        <th>الصورة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p LEFT JOIN categories c ON p.category_id=c.id LEFT JOIN brands b ON p.brand_id=b.id ORDER BY p.id DESC");
                    $index = 1;
                    if (mysqli_num_rows($res) > 0) {
                        while ($prod = mysqli_fetch_assoc($res)):
                    ?>
                            <tr>
                                <td><?php echo $index++; ?></td>
                                <td><?php echo htmlspecialchars($prod['name']); ?></td>
                                <td><?php echo number_format($prod['price'], 2); ?></td>
                                <td><?php echo $prod['quantity']; ?></td>
                                <td><?php echo $prod['description']; ?></td>
                                <td><?php echo htmlspecialchars($prod['category_name'] ?: '-'); ?></td>
                                <td><?php echo htmlspecialchars($prod['brand_name'] ?: '-'); ?></td>
                                <td><img src="uploads/<?php echo htmlspecialchars($prod['images']); ?>" width="60"></td>
                                <td>
                                    <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $prod['id']; ?>" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $prod['id']; ?>" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $prod['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2);">
                                        <div class="modal-header" style="background:linear-gradient(135deg,var(--accent-color),var(--secondary-color));color:white;border-bottom:none;border-radius:12px 12px 0 0;">
                                            <h5 class="modal-title" style="font-weight:600;"><i class="fa fa-edit me-2"></i>تعديل بيانات المنتج</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="padding:30px;">
                                            <form method="POST" action="products.php" enctype="multipart/form-data" class="g-3">
                                                <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">

                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6 ">
                                                        <input type="text" name="name" value="<?php echo htmlspecialchars($prod['name']); ?>" required class="form-control" placeholder="اسم المنتج" style="padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="number" step="0.01" name="price" value="<?php echo $prod['price']; ?>" required class="form-control" placeholder="السعر" style="padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                                                    </div>
                                                </div>

                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <input type="number" name="quantity" value="<?php echo $prod['quantity']; ?>" required class="form-control" placeholder="الكمية" style="padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="file" name="image" class="form-control" style="padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;" accept="image/*">
                                                    </div>
                                                </div>

                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <select name="category_id" class="form-control" style="padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                                                            <option value="">اختر التصنيف</option>
                                                            <?php foreach ($categories as $c): ?>
                                                                <option value="<?php echo $c['id']; ?>" <?php if ($c['id'] == $prod['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <select name="brand_id" class="form-control" style="padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                                                            <option value="">اختر الماركة</option>
                                                            <?php foreach ($brands as $b): ?>
                                                                <option value="<?php echo $b['id']; ?>" <?php if ($b['id'] == $prod['brand_id']) echo 'selected'; ?>><?php echo htmlspecialchars($b['name']); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row g-3 mb-3">
                                                    <div class="col-12">
                                                        <textarea name="description" required class="form-control" placeholder="وصف المنتج" style="min-height:80px; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;"><?php echo htmlspecialchars($prod['description']); ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="row g-3 mb-3">
                                                    <div class="col-12 d-flex justify-content-end mt-3 gap-2">
                                                        <button type="reset" class="btn btn-secondary" style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 500; transition: background 0.3s;">إعادة تعيين</button>
                                                        <button type="submit" name="update" class="btn btn-success" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">حفظ</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin-right: 10px;">إلغاء</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $prod['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2);">
                                        <div class="modal-header" style="background:linear-gradient(135deg,var(--error-color),#C53030);color:white;border-bottom:none;border-radius:12px 12px 0 0;">
                                            <h5 class="modal-title" style="font-weight:600;"><i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center" style="padding:30px;">
                                            <i class="fa fa-trash" style="font-size:48px;color:var(--error-color);margin-bottom:15px;"></i>
                                            <h6 style="color:var(--text-primary);margin-bottom:15px;">هل أنت متأكد من حذف هذا المنتج؟</h6>
                                            <p style="color:var(--text-secondary);margin-bottom:20px;">سيتم حذف المنتج: <strong><?php echo htmlspecialchars($prod['name']); ?></strong></p>
                                        </div>
                                        <div class="modal-footer" style="border-top:none;justify-content:center;padding:20px 30px 30px;">
                                            <form method="POST" action="products.php"><input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>"><button type="submit" name="delete" class="btn btn-danger me-2">حذف المنتج</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button></form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile;
                    } else { ?>
                        <tr>
                            <td colspan="8">لا يوجد منتجات</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-color),var(--accent-color));color:white;border-bottom:none;border-radius:12px 12px 0 0;">
                    <h5 class="modal-title" style="font-weight:600;"><i class="fa fa-plus me-2"></i>إضافة منتج جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:30px;">
                    <form method="POST" action="products.php" enctype="multipart/form-data" class="row g-3">
                        <div class="col-md-6"><input type="text" name="name" required class="form-control" placeholder="اسم المنتج"></div>
                        <div class="col-md-6"><input type="number" step="0.01" name="price" required class="form-control" placeholder="السعر"></div>
                        <div class="col-md-6"><input type="number" name="quantity" required class="form-control" placeholder="الكمية"></div>
                        <div class="col-md-6"><input type="file" name="image" required class="form-control" accept="image/*"></div>
                        <div class="col-md-6"><select name="category_id" required class="form-control">
                                <option value="">اختر التصنيف</option><?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6"><select name="brand_id" required class="form-control">
                                <option value="">اختر الماركة</option><?php foreach ($brands as $brand): ?><option value="<?php echo $brand['id']; ?>"><?php echo htmlspecialchars($brand['name']); ?></option><?php endforeach; ?>
                            </select></div>
                        <div class="col-md-12"><textarea name="description" required class="form-control" placeholder="وصف المنتج" style="min-height:80px;"></textarea></div>
                        <div class="col-12 d-flex justify-content-end mt-3"><button type="submit" name="add" class="btn btn-success me-2">إضافة</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include './includes/footer.php'; ?>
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
</body>

</html>