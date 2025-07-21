<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
require_once '../vendor/autoload.php';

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
    <link rel="stylesheet" href="./css/products.css">
    <style>
  body.dark-mode .pagination {
    background: transparent;
  }
  body.dark-mode .pagination .page-link {
    background: #23272f;
    color: #e2e8f0;
    border-color: #444;
    transition: background 0.2s, color 0.2s;
    border-radius: 8px !important;
  }
  body.dark-mode .pagination .page-link:hover,
  body.dark-mode .pagination .page-item.active .page-link {
    background: #1DD1A1;
    color: #fff;
    border-color: #1DD1A1;
  }
  body.dark-mode .pagination .page-item.disabled .page-link {
    background: #23272f;
    color: #888;
    border-color: #444;
    opacity: 0.7;
  }
  .pagination .page-link {
    border-radius: 8px !important;
  }
  .search input::placeholder {
    color: #fff !important;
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
                    </div>
                    <button class="btn btn-primary" type="submit">ابحث</button>
                </form>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration:none;">لوحة التحكم</a> &gt; المنتجات</small>
                <div class='main_process'>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fa fa-plus me-2"></i>إضافة منتج</button>
                    <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#importProductsModal" >استيراد منتجات</button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllProductsModal"><i class="fa fa-trash me-2"></i>مسح كل المنتجات</button>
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
                                        <img src="uploads/products/<?php echo htmlspecialchars($prod['images']); ?>" width="60" style="height:60px;object-fit:cover;border-radius:8px;" alt="<?php echo htmlspecialchars($prod['name']); ?>">
                                    <?php else: ?>
                                        <!-- لا تعرض أي صورة أو SVG أو نص، فقط اترك العمود فارغًا أو ضع alt نصي إذا رغبت -->
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="product_view.php?id=<?php echo $prod['id']; ?>" class="btn btn-info btn-sm me-2" title="عرض المنتج" style="background:transparent;border:none;cursor:pointer;color:#2563EB;margin:0 2px;"><i class="fa fa-eye"></i></a>
                                    <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $prod['id']; ?>" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#F59E42;margin:0 2px;"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $prod['id']; ?>" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#EF4444;margin:0 2px;"><i class="fa fa-trash"></i></button>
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
                                            <form method="POST" action="./process_product/update.php" enctype="multipart/form-data" class="g-3">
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
                            <div class="modal fade" id="deleteModal<?php echo $prod['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $prod['id']; ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
                                        <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
                                            <h5 class="modal-title" id="deleteModalLabel<?php echo $prod['id']; ?>"><i class="fa fa-trash me-2"></i>تأكيد حذف المنتج</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                        </div>
                                        <div class="modal-body text-center" style="padding: 30px;">
                                            <div style="margin-bottom: 20px;">
                                                <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                                            </div>
                                            <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف المنتج التالي؟</h6>
                                            <p style="color: var(--text-secondary); margin-bottom: 20px;">
                                                سيتم حذف المنتج: <strong style="color: var(--text-primary);"><?php echo htmlspecialchars($prod['name']); ?></strong>
                                            </p>
                                            <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                                                <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                                            </p>
                                        </div>
                                        <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                                            <form method="POST" action="./process_product/delete.php">
                                                <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                <button type="submit" name="delete" class="btn btn-danger">تأكيد الحذف</button>
                                            </form>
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
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
          <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
            <h5 class="modal-title" id="addProductModalLabel"><i class="fa fa-plus me-2"></i>إضافة منتج جديد</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
          </div>
          <div class="modal-body" style="padding: 36px;">
            <form method="POST" action="process_product/insert.php" enctype="multipart/form-data" id="addProductForm">
              <div class="mb-3">
                <label class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">الوصف <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control" required></textarea>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">السعر <span class="text-danger">*</span></label>
                  <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">الكمية <span class="text-danger">*</span></label>
                  <input type="number" name="quantity" class="form-control" required>
                </div>
              </div>
              <div class="row g-3 mt-2">
                <div class="col-md-6">
                  <label class="form-label">التصنيف <span class="text-danger">*</span></label>
                  <select name="category_id" class="form-control" required>
                    <option value="">اختر التصنيف</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">العلامة التجارية</label>
                  <select name="brand_id" class="form-control">
                    <option value="">بدون</option>
                    <?php foreach ($brands as $brand): ?>
                      <option value="<?php echo $brand['id']; ?>"><?php echo htmlspecialchars($brand['name']); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 mt-3">
                <label class="form-label">صورة المنتج</label>
                <input type="file" name="image" class="form-control" accept="image/*">
              </div>
              <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4">إضافة المنتج</button>
                <button type="button" class="btn btn-secondary ms-2" data-bs-dismiss="modal">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
   
    <!-- Import Products Modal -->
    <div class="modal fade" id="importProductsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-color),var(--accent-color));color:white;">
                    <h5 class="modal-title"><i class="fa fa-upload me-2"></i>استيراد منتجات دفعة واحدة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="background:var(--card-bg);">
                    <form method="post" action="./process_product/import.php" enctype="multipart/form-data" class="mt-3">
                        <input type="hidden" name="import_products" value="1">
                        <div class="mb-3">
                            <label class="form-label">رفع ملف CSV أو Excel</label>
                            <input type="file" class="form-control" name="products_file" accept=".csv,.xlsx,.xls">
                        </div>
                        <div class="text-center text-muted mb-2">أو</div>
                        <div class="mb-3">
                            <label class="form-label">رابط API لجلب المنتجات (اختياري)</label>
                            <input type="url" class="form-control" name="api_url" placeholder="https://api.example.com/products">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">استيراد المنتجات</button>
                    </form>
                    <div class="mt-3 text-muted" style="font-size:0.95rem;">
                        <b>ملاحظة:</b> يدعم الاستيراد من ملفات CSV أو Excel أو من API يعيد بيانات المنتجات بصيغة JSON.
                    </div>
                </div>
            </div>
        </div>
    </div>
   
    <!-- Delete All Products Modal -->
    <div class="modal fade" id="deleteAllProductsModal" tabindex="-1" aria-labelledby="deleteAllProductsModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
          <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
            <h5 class="modal-title" id="deleteAllProductsModalLabel"><i class="fa fa-trash me-2"></i>تأكيد حذف كل المنتجات</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
          </div>
          <div class="modal-body text-center" style="padding: 30px;">
            <div style="margin-bottom: 20px;">
              <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
            </div>
            <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد أنك تريد حذف جميع المنتجات؟</h6>
            <p style="color: var(--text-secondary); margin-bottom: 20px;">سيتم حذف جميع المنتجات وجميع صورها بشكل نهائي ولا يمكن التراجع عن هذا الإجراء.</p>
            <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;"><i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!</p>
          </div>
          <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
            <form method="POST" action="./process_product/deletall.php">
              <input type="hidden" name="delete_all_products" value="1">
              <button type="submit" class="btn btn-danger me-2">تأكيد حذف الكل</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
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

            // تم حذف كود زر clearSearch
            $('#searchInput').on('input', function() {
                if($(this).val() === '') {
                    window.location = window.location.pathname;
                }
            });
            $('#searchInput').on('keydown', function(e) {
                if(e.key === 'Enter') {
                    $(this).closest('form').submit();
                }
            });
        });
    </script>
</body>

</html>