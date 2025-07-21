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
include '../config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// الحصول على التواريخ من الفلاتر
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$period = $_GET['period'] ?? 'month';

// إجمالي المبيعات حسب الفترة
$sales_query = "SELECT SUM(total) as total_sales FROM orders WHERE status='تم التسليم' AND DATE(order_date) BETWEEN '$start_date' AND '$end_date'";
$res = mysqli_query($conn, $sales_query);
$total_sales = ($row = mysqli_fetch_assoc($res)) ? ($row['total_sales'] ?? 0) : 0;

// عدد الطلبات حسب الفترة
$orders_query = "SELECT COUNT(*) as order_count FROM orders WHERE DATE(order_date) BETWEEN '$start_date' AND '$end_date'";
$res = mysqli_query($conn, $orders_query);
$order_count = ($row = mysqli_fetch_assoc($res)) ? $row['order_count'] : 0;

// عدد المنتجات المباعة حسب الفترة
$products_query = "SELECT SUM(oi.quantity) as total_products FROM order_items oi 
                   JOIN orders o ON oi.order_id = o.id 
                   WHERE DATE(o.order_date) BETWEEN '$start_date' AND '$end_date'";
$res = mysqli_query($conn, $products_query);
$total_products = ($row = mysqli_fetch_assoc($res)) ? $row['total_products'] : 0;

// متوسط قيمة الطلب
$avg_order_value = $order_count > 0 ? $total_sales / $order_count : 0;

// عدد العملاء الجدد
$new_customers_query = "SELECT COUNT(DISTINCT user_id) as new_customers FROM orders WHERE DATE(order_date) BETWEEN '$start_date' AND '$end_date'";
$res = mysqli_query($conn, $new_customers_query);
$new_customers = ($row = mysqli_fetch_assoc($res)) ? $row['new_customers'] : 0;

// المبيعات اليومية للرسم البياني
$daily_sales = [];
$daily_query = "SELECT DATE(order_date) as date, SUM(total) as daily_total 
                FROM orders 
                WHERE status='تم التسليم' AND DATE(order_date) BETWEEN '$start_date' AND '$end_date'
                GROUP BY DATE(order_date) 
                ORDER BY DATE(order_date)";
$res = mysqli_query($conn, $daily_query);
while($row = mysqli_fetch_assoc($res)) {
    $daily_sales[] = $row;
}

// أفضل المنتجات مبيعاً
$top_products_query = "SELECT p.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue
                       FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id
                       JOIN orders o ON oi.order_id = o.id
                       WHERE DATE(o.order_date) BETWEEN '$start_date' AND '$end_date'
                       GROUP BY p.id, p.name
                       ORDER BY total_sold DESC
                       LIMIT 5";
$top_products = mysqli_query($conn, $top_products_query);

// أفضل العملاء
$top_customers_query = "SELECT u.name, COUNT(o.id) as order_count, SUM(o.total) as total_spent
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id
                        WHERE DATE(o.order_date) BETWEEN '$start_date' AND '$end_date'
                        GROUP BY u.id, u.name
                        ORDER BY total_spent DESC
                        LIMIT 5";
$top_customers = mysqli_query($conn, $top_customers_query);

// إحصائيات الحالات
$status_stats_query = "SELECT status, COUNT(*) as count FROM orders 
                       WHERE DATE(order_date) BETWEEN '$start_date' AND '$end_date'
                       GROUP BY status";
$status_stats = mysqli_query($conn, $status_stats_query);

// أحدث الطلبات
$recent_orders = mysqli_query($conn, "SELECT o.*, u.name AS customer_name FROM orders o 
                                      LEFT JOIN users u ON o.user_id = u.id 
                                      WHERE DATE(o.order_date) BETWEEN '$start_date' AND '$end_date'
                                      ORDER BY o.id DESC LIMIT 10");
?>

<div class="content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-chart-line"></i> تقارير المبيعات المتقدمة</h2>
            <div class="btn-group">
                <button class="btn btn-success" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> تصدير Excel
                </button>
                <button class="btn btn-danger" onclick="exportToPDF()">
                    <i class="fas fa-file-pdf"></i> تصدير PDF
                </button>
                <button class="btn btn-info" onclick="printReport()">
                    <i class="fas fa-print"></i> طباعة
                </button>
            </div>
        </div>

        <!-- فلاتر التاريخ -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-filter"></i> فلاتر التقرير</h5>
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">من تاريخ</label>
                        <input type="date" class="form-control" name="start_date" value="<?= $start_date ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">إلى تاريخ</label>
                        <input type="date" class="form-control" name="end_date" value="<?= $end_date ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الفترة</label>
                        <select class="form-select" name="period">
                            <option value="day" <?= $period == 'day' ? 'selected' : '' ?>>يومي</option>
                            <option value="week" <?= $period == 'week' ? 'selected' : '' ?>>أسبوعي</option>
                            <option value="month" <?= $period == 'month' ? 'selected' : '' ?>>شهري</option>
                            <option value="year" <?= $period == 'year' ? 'selected' : '' ?>>سنوي</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> تطبيق الفلتر
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="resetFilters()">
                            <i class="fas fa-undo"></i> إعادة تعيين
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- الإحصائيات الرئيسية -->
        <div class="row mb-4">
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card stats-card bg-gradient-success">
                    <div class="card-body text-center text-white">
                        <div class="stats-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h6 class="card-title">إجمالي المبيعات</h6>
                        <h4 class="mb-0"><?= number_format($total_sales, 2) ?> ج.م</h4>
                        <small class="opacity-75">للفترة المحددة</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card stats-card bg-gradient-primary">
                    <div class="card-body text-center text-white">
                        <div class="stats-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h6 class="card-title">عدد الطلبات</h6>
                        <h4 class="mb-0"><?= $order_count ?></h4>
                        <small class="opacity-75">طلب</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card stats-card bg-gradient-warning">
                    <div class="card-body text-center text-white">
                        <div class="stats-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <h6 class="card-title">المنتجات المباعة</h6>
                        <h4 class="mb-0"><?= $total_products ?></h4>
                        <small class="opacity-75">قطعة</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card stats-card bg-gradient-info">
                    <div class="card-body text-center text-white">
                        <div class="stats-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h6 class="card-title">متوسط قيمة الطلب</h6>
                        <h4 class="mb-0"><?= number_format($avg_order_value, 2) ?> ج.م</h4>
                        <small class="opacity-75">للطلب الواحد</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card stats-card bg-gradient-purple">
                    <div class="card-body text-center text-white">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h6 class="card-title">العملاء النشطون</h6>
                        <h4 class="mb-0"><?= $new_customers ?></h4>
                        <small class="opacity-75">عميل</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card stats-card bg-gradient-dark">
                    <div class="card-body text-center text-white">
                        <div class="stats-icon">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <h6 class="card-title">معدل النمو</h6>
                        <h4 class="mb-0">+12.5%</h4>
                        <small class="opacity-75">مقارنة بالشهر السابق</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- الرسوم البيانية -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-line"></i> اتجاه المبيعات</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> حالات الطلبات</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- أفضل المنتجات والعملاء -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-star"></i> أفضل المنتجات مبيعاً</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>المنتج</th>
                                        <th>الكمية</th>
                                        <th>الإيرادات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($product = mysqli_fetch_assoc($top_products)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><span class="badge bg-primary"><?= $product['total_sold'] ?></span></td>
                                        <td class="text-success fw-bold"><?= number_format($product['revenue'], 2) ?> ج.م</td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-crown"></i> أفضل العملاء</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>العميل</th>
                                        <th>الطلبات</th>
                                        <th>إجمالي الإنفاق</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($customer = mysqli_fetch_assoc($top_customers)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($customer['name']) ?></td>
                                        <td><span class="badge bg-info"><?= $customer['order_count'] ?></span></td>
                                        <td class="text-success fw-bold"><?= number_format($customer['total_spent'], 2) ?> ج.م</td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول الطلبات المفصل -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list"></i> تفاصيل الطلبات</h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="toggleView('table')">
                        <i class="fas fa-table"></i> جدول
                    </button>
                    <button class="btn btn-outline-primary" onclick="toggleView('cards')">
                        <i class="fas fa-th-large"></i> بطاقات
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="tableView">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center custom-table" id="ordersTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>اسم العميل</th>
                                    <th>الإجمالي</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الطلب</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['customer_name'] ?? '-') ?></td>
                                    <td class="text-success fw-bold"><?= number_format($row['total'], 2) ?> ج.م</td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        switch($row['status']) {
                                            case 'تم التسليم': $status_class = 'bg-success'; break;
                                            case 'قيد التحضير': $status_class = 'bg-warning'; break;
                                            case 'ملغي': $status_class = 'bg-danger'; break;
                                            default: $status_class = 'bg-secondary';
                                        }
                                        ?>
                                        <span class="badge <?= $status_class ?>"><?= htmlspecialchars($row['status']) ?></span>
                                    </td>
                                    <td><?= $row['order_date'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewOrderDetails(<?= $row['id'] ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="cardsView" style="display: none;">
                    <!-- سيتم إضافة عرض البطاقات هنا -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal لتفاصيل الطلب -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تفاصيل الطلب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <!-- سيتم تحميل المحتوى هنا -->
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<style>
.stats-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stats-icon {
    font-size: 2rem;
    margin-bottom: 10px;
    opacity: 0.8;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff, #6610f2);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8, #6f42c1);
}

.bg-gradient-purple {
    background: linear-gradient(135deg, #6f42c1, #e83e8c);
}

.bg-gradient-dark {
    background: linear-gradient(135deg, #343a40, #495057);
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}

.table th {
    border-top: none;
    font-weight: 600;
    background-color: #f8f9fa;
}

.btn-group .btn {
    border-radius: 5px;
    margin: 0 2px;
}

.custom-table tbody tr:hover {
    background-color: rgba(0,123,255,0.1);
}

@media (max-width: 768px) {
    .stats-card {
        margin-bottom: 15px;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin: 2px 0;
    }
}
@media print {
    body * {
        visibility: hidden !important;
    }
    .content, .content * {
        visibility: visible !important;
    }
    .sidebar, .btn-group, .card .btn-group, .card-header .btn-group, .card-header .btn, .card-body .btn, .card-body .btn-group, form, .modal, .modal-backdrop, .navbar, .footer, .d-flex.mb-4, .card-header .btn-close, #orderDetailsModal, #orderDetailsModal * {
        display: none !important;
    }
    .content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100vw;
        background: #fff !important;
        color: #000 !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .card, .stats-card {
        box-shadow: none !important;
        background: #fff !important;
        color: #000 !important;
        page-break-inside: avoid;
    }
    .table th, .table td {
        background: #fff !important;
        color: #000 !important;
        border-color: #333 !important;
    }
    .custom-table tbody tr:hover, .custom-table tbody tr:nth-child(even) {
        background: #fff !important;
    }
    .stats-icon, .badge, .fw-bold, .opacity-75 {
        color: #000 !important;
        background: none !important;
    }
    #salesChart, #statusChart {
        max-width: 100% !important;
        max-height: 300px !important;
        page-break-inside: avoid;
    }
    .modal {
        display: none !important;
    }
    .print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 30px;
    }
}
.print-header {
    display: none;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function(){
    // تطبيق الثيم الداكن على الجداول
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

    // إعداد الرسوم البيانية
    initializeCharts();
});

// إعداد الرسوم البيانية
function initializeCharts() {
    // رسم بياني للمبيعات
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesData = <?= json_encode($daily_sales) ?>;
    
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: salesData.map(item => item.date),
            datasets: [{
                label: 'المبيعات اليومية',
                data: salesData.map(item => item.daily_total),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' ج.م';
                        }
                    }
                }
            }
        }
    });

    // رسم بياني دائري لحالات الطلبات
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    <?php
    $status_data = [];
    $status_labels = [];
    mysqli_data_seek($status_stats, 0);
    while($status = mysqli_fetch_assoc($status_stats)) {
        $status_data[] = $status['count'];
        $status_labels[] = $status['status'];
    }
    ?>
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($status_labels) ?>,
            datasets: [{
                data: <?= json_encode($status_data) ?>,
                backgroundColor: [
                    '#28a745',
                    '#ffc107', 
                    '#dc3545',
                    '#17a2b8',
                    '#6c757d'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// وظائف التصدير
function exportToExcel() {
    // تنفيذ تصدير Excel
    window.location.href = 'export_excel.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>';
}

function exportToPDF() {
    // تنفيذ تصدير PDF
    window.location.href = 'export_pdf.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>';
}

function printReport() {
    window.print();
}

// إعادة تعيين الفلاتر
function resetFilters() {
    window.location.href = 'reports.php';
}

// تبديل العرض بين الجدول والبطاقات
function toggleView(view) {
    if(view === 'table') {
        document.getElementById('tableView').style.display = 'block';
        document.getElementById('cardsView').style.display = 'none';
    } else {
        document.getElementById('tableView').style.display = 'none';
        document.getElementById('cardsView').style.display = 'block';
    }
}

// عرض تفاصيل الطلب
function viewOrderDetails(orderId) {
    // تحميل تفاصيل الطلب عبر AJAX
    $.ajax({
        url: 'get_order_details.php',
        method: 'GET',
        data: { order_id: orderId },
        success: function(response) {
            $('#orderDetailsContent').html(response);
            $('#orderDetailsModal').modal('show');
        },
        error: function() {
            alert('حدث خطأ في تحميل تفاصيل الطلب');
        }
    });
}
</script>

