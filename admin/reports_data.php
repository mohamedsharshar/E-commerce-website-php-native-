<?php
// إعدادات الكوكيز والسيشن الآمنة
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

if (!isset($_SESSION['admin']) || empty($_SESSION['admin'])) {
    http_response_code(401);
    echo 'Unauthorized';
    exit();
}

require_once '../config.php';

class ReportsHandler {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    public function validateDate($date, $default) {
        if (empty($date) || !strtotime($date)) {
            return $default;
        }
        return date('Y-m-d', strtotime($date));
    }
    
    public function validatePeriod($period) {
        $validPeriods = ['day', 'week', 'month', 'year'];
        return in_array($period, $validPeriods) ? $period : 'month';
    }
    
    public function getTotalSales($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(total), 0) as total_sales 
            FROM orders 
            WHERE status = 'تم التسليم' 
            AND DATE(order_date) BETWEEN ? AND ?
        ");
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total_sales'] ?? 0;
    }
    
    public function getOrderCount($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as order_count 
            FROM orders 
            WHERE DATE(order_date) BETWEEN ? AND ?
        ");
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['order_count'] ?? 0;
    }
    
    public function getTotalProductsSold($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(oi.quantity), 0) as total_products 
            FROM order_items oi 
            JOIN orders o ON oi.order_id = o.id 
            WHERE DATE(o.order_date) BETWEEN ? AND ?
        ");
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total_products'] ?? 0;
    }
    
    public function getActiveCustomers($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT COUNT(DISTINCT user_id) as active_customers 
            FROM orders 
            WHERE DATE(order_date) BETWEEN ? AND ?
        ");
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['active_customers'] ?? 0;
    }
    
    public function getDailySales($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT DATE(order_date) as date, COALESCE(SUM(total), 0) as daily_total 
            FROM orders 
            WHERE status = 'تم التسليم' 
            AND DATE(order_date) BETWEEN ? AND ?
            GROUP BY DATE(order_date) 
            ORDER BY DATE(order_date)
        ");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $dailySales = [];
        while ($row = $result->fetch_assoc()) {
            $dailySales[] = $row;
        }
        $stmt->close();
        return $dailySales;
    }
    
    public function getTopProducts($startDate, $endDate, $limit = 5) {
        $stmt = $this->conn->prepare("
            SELECT p.name, 
                   SUM(oi.quantity) as total_sold, 
                   SUM(oi.quantity * oi.price) as revenue
            FROM order_items oi 
            JOIN products p ON oi.product_id = p.id
            JOIN orders o ON oi.order_id = o.id
            WHERE DATE(o.order_date) BETWEEN ? AND ?
            GROUP BY p.id, p.name
            ORDER BY total_sold DESC
            LIMIT ?
        ");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("ssi", $startDate, $endDate, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $topProducts = [];
        while ($row = $result->fetch_assoc()) {
            $topProducts[] = $row;
        }
        $stmt->close();
        return $topProducts;
    }
    
    public function getTopCustomers($startDate, $endDate, $limit = 5) {
        $stmt = $this->conn->prepare("
            SELECT u.name, 
                   COUNT(o.id) as order_count, 
                   SUM(o.total) as total_spent
            FROM orders o 
            JOIN users u ON o.user_id = u.id
            WHERE DATE(o.order_date) BETWEEN ? AND ?
            GROUP BY u.id, u.name
            ORDER BY total_spent DESC
            LIMIT ?
        ");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("ssi", $startDate, $endDate, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $topCustomers = [];
        while ($row = $result->fetch_assoc()) {
            $topCustomers[] = $row;
        }
        $stmt->close();
        return $topCustomers;
    }
    
    public function getStatusStats($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT status, COUNT(*) as count 
            FROM orders 
            WHERE DATE(order_date) BETWEEN ? AND ?
            GROUP BY status
        ");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $statusStats = [];
        while ($row = $result->fetch_assoc()) {
            $statusStats[] = $row;
        }
        $stmt->close();
        return $statusStats;
    }
    
    public function getRecentOrders($startDate, $endDate, $limit = 10) {
        $stmt = $this->conn->prepare("
            SELECT o.*, u.name AS customer_name, u.address
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE DATE(o.order_date) BETWEEN ? AND ?
            ORDER BY o.id DESC 
            LIMIT ?
        ");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("ssi", $startDate, $endDate, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $recentOrders = [];
        while ($row = $result->fetch_assoc()) {
            $recentOrders[] = $row;
        }
        $stmt->close();
        return $recentOrders;
    }
}

$reportsHandler = new ReportsHandler($conn);

$startDate = $reportsHandler->validateDate($_GET['start_date'] ?? '', date('Y-m-01'));
$endDate = $reportsHandler->validateDate($_GET['end_date'] ?? '', date('Y-m-d'));
$period = $reportsHandler->validatePeriod($_GET['period'] ?? 'month');

if (strtotime($startDate) > strtotime($endDate)) {
    $temp = $startDate;
    $startDate = $endDate;
    $endDate = $temp;
}

try {
    $totalSales = $reportsHandler->getTotalSales($startDate, $endDate);
    $orderCount = $reportsHandler->getOrderCount($startDate, $endDate);
    $totalProducts = $reportsHandler->getTotalProductsSold($startDate, $endDate);
    $activeCustomers = $reportsHandler->getActiveCustomers($startDate, $endDate);
    $avgOrderValue = $orderCount > 0 ? $totalSales / $orderCount : 0;
    $dailySales = $reportsHandler->getDailySales($startDate, $endDate);
    $topProducts = $reportsHandler->getTopProducts($startDate, $endDate);
    $topCustomers = $reportsHandler->getTopCustomers($startDate, $endDate);
    $statusStats = $reportsHandler->getStatusStats($startDate, $endDate);
    $recentOrders = $reportsHandler->getRecentOrders($startDate, $endDate);
} catch (Exception $e) {
    error_log("خطأ في جلب بيانات التقارير: " . $e->getMessage());
    $totalSales = $orderCount = $totalProducts = $activeCustomers = $avgOrderValue = 0;
    $dailySales = $topProducts = $topCustomers = $statusStats = $recentOrders = [];
}

// Output the HTML partial for the report sections

function formatNumber($number, $decimals = 2) {
    return number_format((float)$number, $decimals);
}

function cleanText($text) {
    return htmlspecialchars(trim($text ?? ''), ENT_QUOTES, 'UTF-8');
}

function getStatusClass($status) {
    $statusClasses = [
        'تم التسليم' => 'success',
        'قيد التحضير' => 'warning',
        'ملغي' => 'danger',
        'قيد المراجعة' => 'info'
    ];
    return $statusClasses[$status] ?? 'secondary';
}

?>

<!-- Statistics Cards -->
<div class="row mb-4" id="statsSection">
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="card stats-card success slide-up">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stats-value"><?= formatNumber($totalSales) ?></div>
                <div class="stats-label">إجمالي المبيعات (ج.م)</div>
                <div class="stats-change positive">+15.3%</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="card stats-card primary slide-up">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stats-value"><?= formatNumber($orderCount, 0) ?></div>
                <div class="stats-label">عدد الطلبات</div>
                <div class="stats-change positive">+8.2%</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="card stats-card warning slide-up">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stats-value"><?= formatNumber($totalProducts, 0) ?></div>
                <div class="stats-label">المنتجات المباعة</div>
                <div class="stats-change positive">+12.7%</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="card stats-card info slide-up">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="stats-value"><?= formatNumber($avgOrderValue) ?></div>
                <div class="stats-label">متوسط قيمة الطلب (ج.م)</div>
                <div class="stats-change positive">+5.1%</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="card stats-card purple slide-up">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-value"><?= formatNumber($activeCustomers, 0) ?></div>
                <div class="stats-label">العملاء النشطون</div>
                <div class="stats-change positive">+18.9%</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="card stats-card dark slide-up">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="stats-value">+12.5%</div>
                <div class="stats-label">معدل النمو</div>
                <div class="stats-change positive">مقارنة بالشهر السابق</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row mb-4">
    <div class="col-lg-8 mb-4">
        <div class="card slide-up">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line text-primary me-2"></i>اتجاه المبيعات
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card slide-up">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie text-primary me-2"></i>حالات الطلبات
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Products and Customers -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4">
        <div class="card slide-up">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-star text-warning me-2"></i>أفضل المنتجات مبيعاً
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($topProducts)): ?>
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
                                <?php foreach($topProducts as $product): ?>
                                <tr>
                                    <td><?= cleanText($product['name']) ?></td>
                                    <td>
                                        <span class="badge primary">
                                            <?= formatNumber($product['total_sold'], 0) ?>
                                        </span>
                                    </td>
                                    <td class="text-success fw-bold">
                                        <?= formatNumber($product['revenue']) ?> ج.م
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>لا توجد بيانات</h5>
                        <p>لم يتم العثور على منتجات في هذه الفترة</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card slide-up">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-crown text-warning me-2"></i>أفضل العملاء
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($topCustomers)): ?>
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
                                <?php foreach($topCustomers as $customer): ?>
                                <tr>
                                    <td><?= cleanText($customer['name']) ?></td>
                                    <td>
                                        <span class="badge info">
                                            <?= formatNumber($customer['order_count'], 0) ?>
                                        </span>
                                    </td>
                                    <td class="text-success fw-bold">
                                        <?= formatNumber($customer['total_spent']) ?> ج.م
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h5>لا توجد بيانات</h5>
                        <p>لم يتم العثور على عملاء في هذه الفترة</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card slide-up">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list text-primary me-2"></i>تفاصيل الطلبات
        </h5>
        <div class="btn-group btn-group-sm no-print">
            <button class="btn btn-outline-primary active" onclick="toggleView('table')">
                <i class="fas fa-table"></i> جدول
            </button>
            <button class="btn btn-outline-primary" onclick="toggleView('cards')">
                <i class="fas fa-th-large"></i> بطاقات
            </button>
        </div>
    </div>
    <div class="card-body">
        <div id="tableView">
            <?php if (!empty($recentOrders)): ?>
            <div class="table-responsive">
                <table class="table table-hover" id="ordersTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم العميل</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>تاريخ الطلب</th>
                            <th class="no-print">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentOrders as $order): ?>
                        <tr>
                            <td class="fw-bold"><?= cleanText($order['id']) ?></td>
                            <td><?= cleanText($order['customer_name'] ?? 'غير محدد') ?></td>
                            <td class="text-success fw-bold">
                                <?= formatNumber($order['total']) ?> ج.م
                            </td>
                            <td>
                                <span class="badge <?= getStatusClass($order['status']) ?>">
                                    <?= cleanText($order['status']) ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d H:i', strtotime($order['order_date'])) ?></td>
                            <td class="no-print">
                                <button class="btn btn-sm btn-outline-primary" 
                                        onclick="viewOrderDetails(<?= $order['id'] ?>)"
                                        title="عرض التفاصيل">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h5>لا توجد طلبات</h5>
                <p>لم يتم العثور على أي طلبات في الفترة المحددة</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div id="cardsView" style="display: none;">
            <div class="row">
                <?php foreach($recentOrders as $order): ?>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h6 class="text-primary mb-0">طلب #<?= cleanText($order['id']) ?></h6>
                                <span class="badge <?= getStatusClass($order['status']) ?>">
                                    <?= cleanText($order['status']) ?>
                                </span>
                            </div>
                            <p class="mb-2"><strong>العميل:</strong> <?= cleanText($order['customer_name'] ?? 'غير محدد') ?></p>
                            <p class="mb-2"><strong>الإجمالي:</strong> <span class="text-success fw-bold"><?= formatNumber($order['total']) ?> ج.م</span></p>
                            <p class="mb-3"><strong>التاريخ:</strong> <?= date('Y-m-d H:i', strtotime($order['order_date'])) ?></p>
                            <button class="btn btn-sm btn-outline-primary no-print" 
                                    onclick="viewOrderDetails(<?= $order['id'] ?>)">
                                <i class="fas fa-eye me-1"></i>عرض التفاصيل
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">تفاصيل الطلب</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="orderDetailsContent">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-2">جاري تحميل التفاصيل...</p>
            </div>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
// متغيرات عامة
let salesChart, statusChart;

// إعداد الرسوم البيانية
function initializeCharts() {
    try {
        // رسم بياني للمبيعات
        const salesCtx = document.getElementById('salesChart');
        if (salesCtx) {
            const salesData = <?= json_encode($dailySales) ?>;
            
            salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: salesData.map(item => item.date),
                    datasets: [{
                        label: 'المبيعات اليومية (ج.م)',
                        data: salesData.map(item => parseFloat(item.daily_total)),
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4f46e5',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    family: 'Cairo',
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#4f46e5',
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + 
                                            Number(context.parsed.y).toLocaleString() + ' ج.م';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                font: {
                                    family: 'Cairo'
                                },
                                callback: function(value) {
                                    return Number(value).toLocaleString() + ' ج.م';
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                font: {
                                    family: 'Cairo'
                                },
                                maxRotation: 45
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        }

        // رسم بياني دائري لحالات الطلبات
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusData = <?= json_encode($statusStats) ?>;
            
            statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusData.map(item => item.status),
                    datasets: [{
                        data: statusData.map(item => parseInt(item.count)),
                        backgroundColor: [
                            '#10b981',  // تم التسليم
                            '#f59e0b',  // قيد التحضير
                            '#ef4444',  // ملغي
                            '#06b6d4',  // قيد المراجعة
                            '#6b7280'   // أخرى
                        ],
                        borderWidth: 4,
                        borderColor: '#fff',
                        hoverBorderWidth: 6,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    family: 'Cairo',
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return label + ': ' + value + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('خطأ في إعداد الرسوم البيانية:', error);
        showError('حدث خطأ في تحميل الرسوم البيانية');
    }
}

// وظائف التصدير
function exportToExcel() {
    showLoading();
    const params = new URLSearchParams({
        start_date: '<?= $startDate ?>',
        end_date: '<?= $endDate ?>',
        period: '<?= $period ?>'
    });
    
    window.location.href = 'export_excel.php?' + params.toString();
    hideLoading();
}

function exportToPDF() {
    showLoading();
    const params = new URLSearchParams({
        start_date: '<?= $startDate ?>',
        end_date: '<?= $endDate ?>',
        period: '<?= $period ?>'
    });
    
    window.location.href = 'export_pdf.php?' + params.toString();
    hideLoading();
}

function printReport() {
    // إخفاء العناصر غير المرغوب فيها في الطباعة
    const printElements = document.querySelectorAll('.no-print');
    printElements.forEach(el => el.style.display = 'none');
    
    window.print();
    
    // إعادة إظهار العناصر بعد الطباعة
    setTimeout(() => {
        printElements.forEach(el => el.style.display = '');
    }, 1000);
}

// إعادة تعيين الفلاتر
function resetFilters() {
    if (confirm('هل أنت متأكد من إعادة تعيين جميع الفلاتر؟')) {
        window.location.href = 'reports.php';
    }
}

// تبديل العرض بين الجدول والبطاقات
function toggleView(view) {
    const tableView = document.getElementById('tableView');
    const cardsView = document.getElementById('cardsView');
    const buttons = document.querySelectorAll('.btn-group .btn');
    
    // إزالة الفئة النشطة من جميع الأزرار
    buttons.forEach(btn => btn.classList.remove('active'));
    
    if (view === 'table') {
        tableView.style.display = 'block';
        cardsView.style.display = 'none';
        buttons[0].classList.add('active');
    } else {
        tableView.style.display = 'none';
        cardsView.style.display = 'block';
        buttons[1].classList.add('active');
    }
}

// عرض تفاصيل الطلب
function viewOrderDetails(orderId) {
    if (!orderId) {
        showError('معرف الطلب غير صحيح');
        return;
    }
    
    const modal = document.getElementById('orderDetailsModal');
    const content = document.getElementById('orderDetailsContent');
    
    // إظهار loader
    content.innerHTML = `
        <div class="text-center">
            <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
            <p class="mt-2">جاري تحميل التفاصيل...</p>
        </div>
    `;
    
    // إظهار المودال
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // تحميل تفاصيل الطلب عبر AJAX
    fetch(`get_order_details.php?order_id=${orderId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('فشل في جلب البيانات');
            }
            return response.text();
        })
        .then(data => {
            content.innerHTML = data;
        })
        .catch(error => {
            console.error('خطأ:', error);
            content.innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p class="mb-0">حدث خطأ في تحميل تفاصيل الطلب. يرجى المحاولة مرة أخرى.</p>
                </div>
            `;
        });
}

// دوال مساعدة
function showLoading() {
    document.getElementById('loadingIndicator').style.display = 'block';
}

function hideLoading() {
    document.getElementById('loadingIndicator').style.display = 'none';
}

function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
    
    document.querySelector('.content').insertBefore(
        errorDiv, 
        document.querySelector('.content').firstChild
    );
    
    // إزالة الرسالة بعد 5 ثوان
    setTimeout(() => {
        errorDiv.remove();
    }, 5000);
}

// تحقق من صحة نموذج الفلاتر
function validateFiltersForm() {
    const startDate = document.querySelector('input[name="start_date"]').value;
    const endDate = document.querySelector('input[name="end_date"]').value;
    
    if (!startDate || !endDate) {
        showError('يرجى تحديد تاريخ البداية والنهاية');
        return false;
    }
    
    if (new Date(startDate) > new Date(endDate)) {
        showError('تاريخ البداية يجب أن يكون قبل تاريخ النهاية');
        return false;
    }
    
    return true;
}

// تهيئة الصفحة عند التحميل
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة الرسوم البيانية
    setTimeout(initializeCharts, 500);
    
    // إضافة مستمع للنموذج
    const filtersForm = document.getElementById('filtersForm');
    if (filtersForm) {
        filtersForm.addEventListener('submit', function(e) {
            if (!validateFiltersForm()) {
                e.preventDefault();
                return false;
            }
            showLoading();
        });
    }
    
    // إضافة تأثيرات hover للبطاقات
    const statsCards = document.querySelectorAll('.stats-card');
    statsCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // تهيئة tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // إضافة تأثيرات الحركة
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    document.querySelectorAll('.slide-up').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease-out';
        observer.observe(el);
    });
});

// معالجة أخطاء JavaScript العامة
window.addEventListener('error', function(e) {
    console.error('خطأ JavaScript:', e.error);
    showError('حدث خطأ غير متوقع. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
});

// تحسين الأداء - تأخير تحميل الرسوم البيانية
window.addEventListener('load', function() {
    hideLoading();
});
</script>

</body>
</html>
</file_content>

<thinking>
The user wants the filtering and all features in admin/reports.php to work dynamically.

Currently, the filtering is server-side with form submission causing page reload.

To make filtering dynamic (without page reload), I planned to create a new endpoint admin/reports_data.php to serve filtered data and update the page via AJAX.

Since the user has not explicitly requested AJAX implementation, I will now proceed to implement the dynamic filtering using AJAX:

- Create admin/reports_data.php to return filtered report HTML partial.
- Update admin/reports.php JavaScript to intercept filter form submission, send AJAX request to reports_data.php, and update page content dynamically.

This will fulfill the user's request for dynamic filtering and dynamic features.

Next step: Create admin/reports_data.php with report data generation code.
</thinking>
