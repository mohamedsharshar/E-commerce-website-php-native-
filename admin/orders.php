<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./css/orders.css">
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
    </style>
</head>

<body>
      <style>
        .search input::placeholder {
            color: #fff !important;
        }
    </style>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>

    <div class="content">
        <div class="container py-4">
            <h1 class="text-center mb-4" style="color: var(--primary-color);">الطلبات</h1>
            <?php if (isset($_SESSION['success'])) : ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; border:none; border-radius:8px; margin-bottom:20px; padding:15px;">
                    <i class="fa fa-check-circle me-2"></i><?php echo $_SESSION['success'];
                                                            unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])) : ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; border:none; border-radius:8px; margin-bottom:20px; padding:15px;">
                    <i class="fa fa-exclamation-circle me-2"></i><?php echo $_SESSION['error'];
                                                                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <div class="search d-flex justify-content-between align-items-center mb-3 gap-2 ">
                <form method="get" action="" class="d-flex w-100 gap-2" style="flex-wrap:nowrap;">
                    <div class="input-group position-relative" style="flex:1;">
                        <input type="search" name="search" id="searchInput" class="form-control" placeholder="ابحث عن طلب بالاسم أو البريد الإلكتروني أو الحالة" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right:2.5rem;">
                    </div>
                    <button class="btn btn-primary" type="submit">ابحث</button>
                </form>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration:none;">لوحة التحكم</a> &gt; الطلبات</small>
                <div class='main_process'>
                    <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#importOrdersModal" >استيراد طلبات</button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllOrdersModal"><i class="fa fa-trash me-2"></i>مسح كل الطلبات</button>
                </div>
            </div>

        <div class="orders-table">
            <div class="container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العميل</th>
                            <th>البريد الإلكتروني</th>
                            <th>المنتجات</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
                        $per_page = 50;
                        $offset = ($page - 1) * $per_page;
                        
                        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                        $where = '';
                        if ($search !== '') {
                            $search_esc = mysqli_real_escape_string($conn, $search);
                            $where = "WHERE (
                                u.name LIKE '%$search_esc%' OR
                                u.email LIKE '%$search_esc%' OR
                                o.status LIKE '%$search_esc%'
                            )";
                        }

                        $total_orders_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders o LEFT JOIN users u ON o.user_id = u.id $where");
                        $total_orders = ($row = mysqli_fetch_assoc($total_orders_res)) ? (int)$row['total'] : 0;
                        $total_pages = ceil($total_orders / $per_page);

                        $query = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        $where
                        ORDER BY o.id DESC
                        LIMIT $per_page OFFSET $offset";
                        $result = mysqli_query($conn, $query);
                        $index = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($order = mysqli_fetch_assoc($result)) {
                                $products = htmlspecialchars($order['product_name']) . ' (x' . (int)$order['quantity'] . ')';

                                $order_date = !empty($order['order_date'])
                                    ? date('Y-m-d H:i', strtotime($order['order_date']))
                                    : 'N/A';

                                $order['status'] = !empty($order['status']) ? $order['status'] : '-';
                        ?>
                                <tr>
                                    <td><?php echo $index++; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_email'], ENT_QUOTES); ?></td>
                                    <td><?php echo $products; ?></td>
                                    <td><?php echo number_format($order['total']); ?></td>
                                    <td><?php echo htmlspecialchars($order['status'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($order['order_date'] ?: '-'); ?></td>

                                    <td>
                                        <a href="order_view.php?id=<?php echo $order['id']; ?>" class="btn btn-info btn-sm me-2" title="عرض الطلب" style="background:transparent;border:none;cursor:pointer;color:#2563EB;margin:0 2px;"><i class="fa fa-eye"></i></a>
                                        <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $order['id']; ?>" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#F59E42;margin:0 2px;"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $order['id']; ?>" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#EF4444;margin:0 2px;"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>

                                <!-- Edit Order Modal for each order -->
                                <div class="modal fade" id="editModal<?php echo $order['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                                            <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                                                <h5 class="modal-title" id="editOrderModalLabel" style="font-weight: 600;">
                                                    <i class="fa fa-edit me-2"></i>تعديل حالة الطلب
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body" style="padding: 30px;">
                                                <form method="POST" action="./process_orders/update.php">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <div class="form-group mb-3">
                                                        <label for="edit_status" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                                            <i class="fa fa-info-circle me-2"></i>حالة الطلب
                                                        </label>
                                                        <select id="edit_status" name="status" class="form-control" style="width:100%;padding:12px 16px;border:2px solid var(--border-color);border-radius:8px;font-size:14px;">
                                                            <option value="جديد" <?php echo ($order['status'] == 'جديد') ? 'selected' : ''; ?>>جديد</option>
                                                            <option value="قيد المعالجة" <?php echo ($order['status'] == 'قيد المعالجة') ? 'selected' : ''; ?>>قيد المعالجة</option>
                                                            <option value="تم الشحن" <?php echo ($order['status'] == 'تم الشحن') ? 'selected' : ''; ?>>تم الشحن</option>
                                                            <option value="تم التسليم" <?php echo ($order['status'] == 'تم التسليم') ? 'selected' : ''; ?>>تم التسليم</option>
                                                            <option value="ملغي" <?php echo ($order['status'] == 'ملغي') ? 'selected' : ''; ?>>ملغي</option>
                                                        </select>
                                                    </div>
                                                    <div class="d-flex justify-content-end">
                                                        <button type="submit" name="update" class="btn btn-success">حفظ التعديلات</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Modal for each order -->
                                <div class="modal fade" id="deleteModal<?php echo $order['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $order['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
                                            <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $order['id']; ?>"><i class="fa fa-trash me-2"></i>تأكيد حذف الطلب</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                            </div>
                                            <div class="modal-body text-center" style="padding: 30px;">
                                                <div style="margin-bottom: 20px;">
                                                    <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                                                </div>
                                                <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف الطلب التالي؟</h6>
                                                <p style="color: var(--text-secondary); margin-bottom: 20px;">
                                                    سيتم حذف الطلب رقم: <strong style="color: var(--text-primary);"><?php echo $order['id']; ?></strong>
                                                </p>
                                                <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                                                    <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                                                </p>
                                            </div>
                                            <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                                                <form method="POST" action="./process_orders/delete.php">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                    <button type="submit" name="delete" class="btn btn-danger">تأكيد الحذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php
                        }
                        } else {
                            echo '<tr><td colspan="8" class="text-center">لا توجد طلبات</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
                <nav aria-label="صفحات الطلبات" class="mt-4">
              <ul class="pagination justify-content-center">
                <li class="page-item<?php if($page <= 1) echo ' disabled'; ?>">
                  <a class="page-link" href="?page=<?php echo max(1, $page-1) . ($search ? '&search=' . urlencode($search) : ''); ?>">السابق</a>
                </li>
                <?php
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);
                if ($start > 1) {
                  echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                for ($i = $start; $i <= $end; $i++) {
                    echo '<li class="page-item' . ($i == $page ? ' active' : '') . '"><a class="page-link" href="?page=' . $i . ($search ? '&search=' . urlencode($search) : '') . '">' . $i . '</a></li>';
                }
                if ($end < $total_pages) {
                  echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                ?>
                <li class="page-item<?php if($page >= $total_pages) echo ' disabled'; ?>">
                  <a class="page-link" href="?page=<?php echo min($total_pages, $page+1) . ($search ? '&search=' . urlencode($search) : ''); ?>">التالي</a>
                </li>
              </ul>
            </nav>
            </div>
        </div>
    </div>

   

    <!-- Import Orders Modal -->
    <div class="modal fade" id="importOrdersModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-color),var(--accent-color));color:white;">
                    <h5 class="modal-title"><i class="fa fa-upload me-2"></i>استيراد طلبات دفعة واحدة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="background:var(--card-bg);">
                    <form method="post" action="./process_orders/import.php" enctype="multipart/form-data" class="mt-3">
                        <input type="hidden" name="import_orders" value="1">
                        <div class="mb-3">
                            <label class="form-label">رفع ملف CSV أو Excel</label>
                            <input type="file" class="form-control" name="orders_file" accept=".csv,.xlsx,.xls">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">استيراد الطلبات</button>
                    </form>
                    <div class="mt-3 text-muted" style="font-size:0.95rem;">
                        <b>ملاحظة:</b> يدعم الاستيراد من ملفات CSV أو Excel.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete All Orders Modal -->
    <div class="modal fade" id="deleteAllOrdersModal" tabindex="-1" aria-labelledby="deleteAllOrdersModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 14px; box-shadow: var(--shadow, 0 4px 6px -1px rgba(0,0,0,0.1));">
          <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 14px 14px 0 0;">
            <h5 class="modal-title" id="deleteAllOrdersModalLabel"><i class="fa fa-trash me-2"></i>تأكيد حذف كل الطلبات</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
          </div>
          <div class="modal-body" text-center" style="padding: 30px;">
            <div style="margin-bottom: 20px;">
              <i class="fa fa-trash" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
            </div>
            <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد أنك تريد حذف جميع الطلبات؟</h6>
            <p style="color: var(--text-secondary); margin-bottom: 20px;">سيتم حذف جميع الطلبات بشكل نهائي ولا يمكن التراجع عن هذا الإجراء.</p>
            <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;"><i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!</p>
          </div>
          <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
            <form method="POST" action="./process_orders/deleteall.php">
              <input type="hidden" name="delete_all_orders" value="1">
              <button type="submit" class="btn btn-danger me-2">تأكيد حذف الكل</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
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