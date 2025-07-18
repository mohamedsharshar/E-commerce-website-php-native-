<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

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
    $images = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $images = 'prod_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/products/' . $images);
    }
    $now = date('Y-m-d H:i:s');
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $brand_id = !empty($_POST['brand_id']) ? intval($_POST['brand_id']) : null;
    $sql = "INSERT INTO products (name, price, quantity, description, images, category_id, brand_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sdississ', $name, $price, $quantity, $description, $images, $category_id, $brand_id, $now);
    // إذا كان التصنيف أو الماركة null، استخدم NULL حقيقي
    if (is_null($category_id)) $stmt->bind_param('sdissiis', $name, $price, $quantity, $description, $images, $brand_id, $now);
    if (is_null($brand_id)) $stmt->bind_param('sdissisi', $name, $price, $quantity, $description, $images, $category_id, $now);
    if (is_null($category_id) && is_null($brand_id)) $stmt->bind_param('sdissis', $name, $price, $quantity, $description, $images, $now);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'تمت إضافة المنتج بنجاح';
    } else {
        $_SESSION['error'] = 'حدث خطأ أثناء إضافة المنتج: ' . $stmt->error;
    }
    $stmt->close();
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
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/products/' . $newImage);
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
        if (!empty($r['images']) && file_exists('uploads/products/' . $r['images'])) {
            unlink('uploads/products/' . $r['images']);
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

// حذف كل المنتجات
if (isset($_POST['delete_all_products'])) {
    $res = mysqli_query($conn, "SELECT images FROM products");
    while ($r = mysqli_fetch_assoc($res)) {
        if (!empty($r['images']) && file_exists('uploads/products/' . $r['images'])) {
            @unlink('uploads/products/' . $r['images']);
        }
    }
    mysqli_query($conn, "DELETE FROM products");
    $_SESSION['success'] = 'تم حذف جميع المنتجات بنجاح';
    header('Location: products.php');
    exit();
}

// كود المعالجة للاستيراد الجماعي
$import_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_products'])) {
    $products = [];
    if (isset($_FILES['products_file']) && $_FILES['products_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['products_file']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['products_file']['name'], PATHINFO_EXTENSION));
        if ($ext === 'csv') {
            if (($handle = fopen($file, 'r')) !== false) {
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $products[] = array_combine($header, $row);
                }
                fclose($handle);
            }
        } elseif (in_array($ext, ['xlsx', 'xls'])) {
            $spreadsheet = IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet();
            $header = [];
            foreach ($sheet->getRowIterator() as $i => $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);
                $cells = [];
                foreach ($cellIterator as $cell) {
                    $cells[] = $cell->getValue();
                }
                if ($i == 1) {
                    $header = $cells;
                } else {
                    $products[] = array_combine($header, $cells);
                }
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
                $products = $data;
            } else {
                $import_message = '<div class="alert alert-danger">فشل في قراءة بيانات JSON من الـ API.</div>';
            }
        } else {
            $import_message = '<div class="alert alert-danger">تعذر الاتصال بالـ API.</div>';
        }
    }
    if ($products && !$import_message) {
        $count = 0;
        foreach ($products as $prod) {
            $name = mysqli_real_escape_string($conn, $prod['name'] ?? '');
            $price = floatval($prod['price'] ?? 0);
            $quantity = intval($prod['quantity'] ?? 0);
            $description = mysqli_real_escape_string($conn, $prod['description'] ?? '');
            $category_id = !empty($prod['category_id']) ? intval($prod['category_id']) : 'NULL';
            $brand_id = !empty($prod['brand_id']) ? intval($prod['brand_id']) : 'NULL';
            $images = mysqli_real_escape_string($conn, $prod['images'] ?? '');
            $now = date('Y-m-d H:i:s');
            $sql = "INSERT INTO products (name, price, quantity, description, images, category_id, brand_id, created_at) VALUES ('{$name}', {$price}, {$quantity}, '{$description}', '{$images}', {$category_id}, {$brand_id}, '{$now}')";
            if (mysqli_query($conn, $sql)) {
                $count++;
            }
        }
        $import_message = '<div class="alert alert-success">تم استيراد ' . $count . ' منتج بنجاح.</div>';
    } elseif (!$import_message) {
        $import_message = '<div class="alert alert-warning">لم يتم العثور على منتجات صالحة للاستيراد.</div>';
    }
}

// Pagination logic
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 50;
$offset = ($page - 1) * $per_page;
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
            <div class="search d-flex justify-content-between align-items-center mb-3 gap-2 ">
                <form method="get" action="" class="d-flex w-100 gap-2" style="flex-wrap:nowrap;">
                    <div class="input-group position-relative" style="flex:1;">
                        <input type="search" name="search" id="searchInput" class="form-control" placeholder="ابحث عن منتج بالاسم أو الوصف أو التصنيف أو الماركة أو السعر أو الكمية" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right:2.5rem;">
                        <button type="button" id="clearSearch" class="btn btn-outline-secondary p-0" style="position:absolute;top:50%;right:0.75rem;transform:translateY(-50%);border:none;background:transparent;font-size:1.3rem;line-height:1;display:<?php echo (isset($_GET['search']) && $_GET['search']!=='') ? 'block':'none'; ?>;z-index:2;" tabindex="-1">&times;</button>
                    </div>
                    <button class="btn btn-primary" type="submit">ابحث</button>
                </form>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration:none;">لوحة التحكم</a> &gt; المنتجات</small>
                <div>
                    <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#importProductsModal" >استيراد منتجات</button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fa fa-plus me-2"></i>إضافة منتج</button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllProductsModal"><i class="fa fa-trash me-2"></i>مسح كل المنتجات</button>
                </div>
            </div>
            <!-- Delete All Products Modal -->
            <div class="modal fade" id="deleteAllProductsModal" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2);">
                  <div class="modal-header" style="background:linear-gradient(135deg,var(--error-color),#C53030);color:white;border-bottom:none;border-radius:12px 12px 0 0;">
                    <h5 class="modal-title" style="font-weight:600;"><i class="fa fa-exclamation-triangle me-2"></i>تأكيد حذف كل المنتجات</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body text-center" style="padding:30px;">
                    <i class="fa fa-trash" style="font-size:48px;color:var(--error-color);margin-bottom:15px;"></i>
                    <h6 style="color:var(--text-primary);margin-bottom:15px;">هل أنت متأكد أنك تريد حذف جميع المنتجات؟</h6>
                    <p style="color:var(--text-secondary);margin-bottom:20px;">سيتم حذف جميع المنتجات وجميع صورها بشكل نهائي ولا يمكن التراجع عن هذا الإجراء.</p>
                  </div>
                  <div class="modal-footer" style="border-top:none;justify-content:center;padding:20px 30px 30px;">
                    <form method="POST" action="products.php">
                      <button type="submit" name="delete_all_products" class="btn btn-danger me-2">تأكيد حذف الكل</button>
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    </form>
                  </div>
                </div>
              </div>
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
                    // البحث
                    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                    $where = '';
                    $search_sql = '';
                    if ($search !== '') {
                        $search_esc = mysqli_real_escape_string($conn, $search);
                        $search_sql =
                            "WHERE (
                                p.name LIKE '%$search_esc%' OR
                                p.description LIKE '%$search_esc%' OR
                                c.name LIKE '%$search_esc%' OR
                                b.name LIKE '%$search_esc%' OR
                                p.price LIKE '%$search_esc%' OR
                                p.quantity LIKE '%$search_esc%'
                            )";
                    }
                    // عد المنتجات مع البحث
                    $total_products_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id=c.id LEFT JOIN brands b ON p.brand_id=b.id $search_sql");
                    $total_products = ($row = mysqli_fetch_assoc($total_products_res)) ? (int)$row['total'] : 0;
                    $total_pages = ceil($total_products / $per_page);
                    // جلب المنتجات مع البحث
                    $res = mysqli_query($conn, "SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p LEFT JOIN categories c ON p.category_id=c.id LEFT JOIN brands b ON p.brand_id=b.id $search_sql ORDER BY p.id DESC LIMIT $per_page OFFSET $offset");
                    $index = $offset + 1;
                    if (mysqli_num_rows($res) > 0) {
                        while ($prod = mysqli_fetch_assoc($res)):
                    ?>
                            <tr>
                                <td><?php echo $index++; ?></td>
                                <td><?php echo htmlspecialchars($prod['name']); ?></td>
                                <td><?php echo number_format($prod['price'], 2); ?></td>
                                <td><?php echo $prod['quantity']; ?></td>
                                <td><?php echo mb_strlen($prod['description']) > 40 ? htmlspecialchars(mb_substr($prod['description'],0,40)) . '...' : htmlspecialchars($prod['description']); ?></td>
                                <td><?php echo htmlspecialchars($prod['category_name'] ?: '-'); ?></td>
                                <td><?php echo htmlspecialchars($prod['brand_name'] ?: '-'); ?></td>
                                <td>
                                    <?php if (!empty($prod['images'])): ?>
                                        <img src="uploads/products/<?php echo htmlspecialchars($prod['images']); ?>" width="60" style="height:60px;object-fit:cover;border-radius:8px;">
                                    <?php else: ?>
                                        <span style="color:#aaa;">بدون صورة</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="product_view.php?id=<?php echo $prod['id']; ?>" class="btn btn-info btn-sm me-2" title="عرض المنتج" style="background:transparent;border:none;cursor:pointer;color:#146EB4;margin:0 2px;"><i class="fa fa-eye"></i></a>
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
            <nav aria-label="صفحات المنتجات" class="mt-4">
              <ul class="pagination justify-content-center">
                <li class="page-item<?php if($page <= 1) echo ' disabled'; ?>">
                  <a class="page-link" href="?page=<?php echo max(1, $page-1); ?>">السابق</a>
                </li>
                <?php
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);
                if ($start > 1) {
                  echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                for ($i = $start; $i <= $end; $i++) {
                  echo '<li class="page-item'.($i == $page ? ' active' : '').'"><a class="page-link" href="?page='.$i.'">'.$i.'</a></li>';
                }
                if ($end < $total_pages) {
                  echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                ?>
                <li class="page-item<?php if($page >= $total_pages) echo ' disabled'; ?>">
                  <a class="page-link" href="?page=<?php echo min($total_pages, $page+1); ?>">التالي</a>
                </li>
              </ul>
            </nav>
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

    <!-- Modal استيراد المنتجات -->
    <div class="modal fade" id="importProductsModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
          <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-color),var(--accent-color));color:white;">
            <h5 class="modal-title"><i class="fa fa-upload me-2"></i>استيراد منتجات دفعة واحدة</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" style="background:var(--card-bg);">
            <?php if($import_message) echo $import_message; ?>
            <form method="post" action="" enctype="multipart/form-data" class="mt-3">
              <input type="hidden" name="import_products" value="1">
              <div class="mb-3">
                <label class="form-label">رفع ملف Excel أو CSV</label>
                <input type="file" class="form-control" name="products_file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
              </div>
              <div class="text-center text-muted mb-2">أو</div>
              <div class="mb-3">
                <label class="form-label">رابط API لجلب المنتجات (اختياري)</label>
                <input type="url" class="form-control" name="api_url" placeholder="https://api.example.com/products">
              </div>
              <button type="submit" class="btn btn-primary w-100">استيراد المنتجات</button>
            </form>
            <div class="mt-3 text-muted" style="font-size:0.95rem;">
              <b>ملاحظة:</b> يدعم الاستيراد من ملفات Excel (xlsx, xls) أو CSV أو من API يعيد بيانات المنتجات بصيغة JSON.
            </div>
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

            // زر مسح البحث
            $('#clearSearch').on('click', function() {
                $('#searchInput').val('');
                window.location = window.location.pathname;
            });
            // إظهار/إخفاء زر المسح حسب وجود نص
            $('#searchInput').on('input', function() {
                if($(this).val() !== '') {
                    $('#clearSearch').show();
                } else {
                    $('#clearSearch').hide();
                }
            });
        });
    </script>
</body>

</html>