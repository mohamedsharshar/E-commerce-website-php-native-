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

$page_title = 'لوحة التحكم';
$breadcrumb = [
    ['title' => 'الرئيسية', 'url' => 'dashboard.php'],
];

include '../config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Database queries
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
$total_orders = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$statuses = ['جديد','قيد المعالجة','تم الشحن','تم التسليم','ملغي'];
$status_counts = [];
foreach ($statuses as $status) {
    $res = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='$status'");
    $status_counts[$status] = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
}

$res = mysqli_query($conn, "SELECT SUM(total) as s FROM orders WHERE status IN ('مكتمل','تم الشحن')");
$total_sales = ($row = mysqli_fetch_assoc($res)) ? ($row['s'] ?? 0) : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
$total_products = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
$total_users = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM coupons WHERE status=1");
$total_coupons = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM reviews");
$total_reviews = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM brands");
$total_brands = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM categories");
$total_categories = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;

$recent_orders = mysqli_query($conn, "SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 7");

// Sales data for last 6 months
$sales_months = [];
$sales_values = [];
for($i=5;$i>=0;$i--){
    $month = date('Y-m', strtotime("-$i month"));
    $label = date('Y-m', strtotime("-$i month"));
    $res = mysqli_query($conn, "SELECT SUM(total) as s FROM orders WHERE DATE_FORMAT(order_date,'%Y-%m')='$month' AND status IN ('مكتمل','تم الشحن')");
    $sales = ($row = mysqli_fetch_assoc($res)) ? ($row['s'] ?? 0) : 0;
    $sales_months[] = $label;
    $sales_values[] = $sales;
}
?>

<style>
:root {
    --primary-color: #3B82F6;
    --success-color: #10B981;
    --warning-color: #F59E0B;
    --danger-color: #EF4444;
    --info-color: #06B6D4;
    --dark-bg: #1F2937;
    --dark-card: #374151;
    --dark-text: #E5E7EB;
    --light-bg: #F9FAFB;
    --border-color: #E2E8F0;
    --light-card: #FFFFFF;
    --light-text: #374151;
    --border-radius: 12px;
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

body {
    background: var(--light-bg);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: all 0.3s ease;
}

body.dark-mode {
    background: var(--dark-bg);
    color: var(--dark-text);
}

.dashboard-container {
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    direction: rtl;
    margin-top: 70px; 
    margin-right: 280px; 
    transition: margin 0.3s;
}

/* Scrollbar Styling for Dashboard */
.dashboard-container::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}
.dashboard-container::-webkit-scrollbar-thumb {
    background: #E5E7EB;
    border-radius: 8px;
}
.dashboard-container::-webkit-scrollbar-track {
    background: #F3F4F6;
}
body.dark-mode .dashboard-container::-webkit-scrollbar-thumb {
    background: #374151;
}
body.dark-mode .dashboard-container::-webkit-scrollbar-track {
    background: #1F2937;
}

/* For Firefox */
.dashboard-container {
    scrollbar-width: thin;
    scrollbar-color: #E5E7EB #F3F4F6;
}
body.dark-mode .dashboard-container {
    scrollbar-color: #374151 #1F2937;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.dashboard-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 2rem;
    font-weight: bold;
    color: var(--light-text);
}

body.dark-mode .dashboard-title {
    color: var(--dark-text);
}

.dashboard-title i {
    color: var(--primary-color);
    font-size: 2rem;
}

.dark-mode-toggle {
    background: var(--light-card);
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1.2rem;
}

body.dark-mode .dark-mode-toggle {
    background: var(--dark-card);
    border-color: #4B5563;
    color: var(--dark-text);
}

.dark-mode-toggle:hover {
    transform: scale(1.05);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stats-grid.secondary {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
}

.stat-card {
    background: var(--light-card);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    text-align: center;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    border: 1px solid #E5E7EB;
}

body.dark-mode .stat-card {
    background: var(--dark-card);
    border-color: #4B5563;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.stat-icon {
    width: 4rem;
    height: 4rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2rem;
}

.stat-card.small .stat-icon {
    width: 3rem;
    height: 3rem;
    font-size: 1.5rem;
}

.stat-icon.blue { background: rgba(59, 130, 246, 0.1); color: var(--primary-color); }
.stat-icon.green { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
.stat-icon.amber { background: rgba(245, 158, 11, 0.1); color: var(--warning-color); }
.stat-icon.cyan { background: rgba(6, 182, 212, 0.1); color: var(--info-color); }

body.dark-mode .stat-icon.blue { background: rgba(59, 130, 246, 0.2); }
body.dark-mode .stat-icon.green { background: rgba(16, 185, 129, 0.2); }
body.dark-mode .stat-icon.amber { background: rgba(245, 158, 11, 0.2); }
body.dark-mode .stat-icon.cyan { background: rgba(6, 182, 212, 0.2); }

.stat-title {
    font-size: 0.875rem;
    color: #6B7280;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

body.dark-mode .stat-title {
    color: #9CA3AF;
}

.stat-value {
    font-size: 1.875rem;
    font-weight: bold;
    color: var(--light-text);
}

.stat-card.small .stat-value {
    font-size: 1.25rem;
}

body.dark-mode .stat-value {
    color: var(--dark-text);
}

.status-badges {
    background: var(--light-card);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--shadow);
    border: 1px solid #E5E7EB;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
}

body.dark-mode .status-badges {
    background: var(--dark-card);
    border-color: #4B5563;
}

.status-badges h6 {
    margin-bottom: 1rem;
    color: var(--light-text);
    font-weight: 500;
}

body.dark-mode .status-badges h6 {
    color: var(--dark-text);
}

.badges-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    border: 1px solid;
    transition: all 0.2s ease;
}

.status-badge:hover {
    transform: scale(1.05);
}

.status-badge.new { background: rgba(59, 130, 246, 0.1); color: #1E40AF; border-color: rgba(59, 130, 246, 0.2); }
.status-badge.processing { background: rgba(245, 158, 11, 0.1); color: #92400E; border-color: rgba(245, 158, 11, 0.2); }
.status-badge.shipped { background: rgba(16, 185, 129, 0.1); color: #047857; border-color: rgba(16, 185, 129, 0.2); }
.status-badge.delivered { background: rgba(5, 150, 105, 0.1); color: #064E3B; border-color: rgba(5, 150, 105, 0.2); }
.status-badge.cancelled { background: rgba(239, 68, 68, 0.1); color: #991B1B; border-color: rgba(239, 68, 68, 0.2); }

body.dark-mode .status-badge.new { background: rgba(59, 130, 246, 0.3); color: #93C5FD; border-color: #1D4ED8; }
body.dark-mode .status-badge.processing { background: rgba(245, 158, 11, 0.3); color: #FCD34D; border-color: #B45309; }
body.dark-mode .status-badge.shipped { background: rgba(16, 185, 129, 0.3); color: #6EE7B7; border-color: #059669; }
body.dark-mode .status-badge.delivered { background: rgba(5, 150, 105, 0.3); color: #6EE7B7; border-color: #047857; }
body.dark-mode .status-badge.cancelled { background: rgba(239, 68, 68, 0.3); color: #FCA5A5; border-color: #DC2626; }

.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.chart-card {
    background: var(--light-card);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--shadow);
    border: 1px solid #E5E7EB;
}

body.dark-mode .chart-card {
    background: var(--dark-card);
    border-color: #4B5563;
}

.chart-title {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--light-text);
}

body.dark-mode .chart-title {
    color: var(--dark-text);
}

.chart-container {
    height: 320px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.orders-table {
    background: var(--light-card);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid #E5E7EB;
    overflow: hidden;
}

body.dark-mode .orders-table {
    background: var(--dark-card);
    border-color: #4B5563;
}

.table-header {
    padding: 1.5rem;
    border-bottom: 1px solid #E5E7EB;
}

body.dark-mode .table-header {
    border-color: #4B5563;
}

.table-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--light-text);
}

body.dark-mode .table-title {
    color: var(--dark-text);
}

.table-responsive {
    overflow-x: auto;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}

.custom-table th {
    background: #F3F4F6;
    padding: 0.75rem 1rem;
    font-weight: 500;
    color: var(--light-text);
    border-bottom: 1px solid #E5E7EB;
}

body.dark-mode .custom-table th {
    background: #4B5563;
    color: var(--dark-text);
    border-color: #6B7280;
}

.custom-table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #E5E7EB;
    color: var(--light-text);
}

body.dark-mode .custom-table td {
    border-color: #4B5563;
    color: var(--dark-text);
}

.custom-table tbody tr:hover {
    background: rgba(59, 130, 246, 0.05);
}

body.dark-mode .custom-table tbody tr:hover {
    background: rgba(59, 130, 246, 0.1);
}

.table-status-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}

@media (max-width: 991.98px) {
    .dashboard-container {
        margin-right: 0 !important;
        margin-top: 70px !important;
        padding: 0.5rem;
        max-width: 100vw;
    }
    .dashboard-header {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
        margin-bottom: 1rem;
    }
    .stats-grid,
    .charts-grid {
        grid-template-columns: 1fr !important;
        gap: 0.75rem !important;
    }
    .stat-card, .stat-card.small, .chart-card, .status-badges {
        padding: 0.75rem !important;
        font-size: 0.95rem;
    }
    .stat-icon, .stat-card.small .stat-icon {
        width: 2.2rem !important;
        height: 2.2rem !important;
        font-size: 1.1rem !important;
        margin-bottom: 0.5rem !important;
    }
    .stat-title, .stat-value {
        font-size: 1rem !important;
    }
    .orders-table {
        font-size: 0.95rem;
    }
    .table-header {
        padding: 0.75rem !important;
    }
    .custom-table th, .custom-table td {
        padding: 0.5rem 0.5rem !important;
        font-size: 0.95rem !important;
    }
    .table-responsive {
        overflow-x: auto;
    }
    .badges-container {
        gap: 0.3rem !important;
    }
}

@media (max-width: 600px) {
    .dashboard-container {
        padding: 0.25rem !important;
    }
    .stat-card, .stat-card.small, .chart-card, .status-badges {
        padding: 0.5rem !important;
        font-size: 0.9rem;
    }
    .stat-icon, .stat-card.small .stat-icon {
        width: 1.5rem !important;
        height: 1.5rem !important;
        font-size: 0.9rem !important;
    }
    .stat-title, .stat-value {
        font-size: 0.95rem !important;
    }
    .custom-table th, .custom-table td {
        font-size: 0.9rem !important;
    }
}
</style>

<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <div class="dashboard-title">
            <i class="fas fa-tachometer-alt"></i>
            <span>لوحة التحكم</span>
        </div>
    </div>

    <!-- Main Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-title">إجمالي الطلبات</div>
            <div class="stat-value"><?= number_format($total_orders) ?></div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-title">إجمالي المبيعات</div>
            <div class="stat-value"><?= number_format($total_sales, 2) ?> ج.م</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon amber">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-title">عدد المنتجات</div>
            <div class="stat-value"><?= number_format($total_products) ?></div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon cyan">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-title">عدد المستخدمين</div>
            <div class="stat-value"><?= number_format($total_users) ?></div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="stats-grid secondary">
        <div class="stat-card small">
            <div class="stat-icon green">
                <i class="fas fa-tag"></i>
            </div>
            <div class="stat-title">الكوبونات الفعالة</div>
            <div class="stat-value"><?= $total_coupons ?></div>
        </div>
        
        <div class="stat-card small">
            <div class="stat-icon amber">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-title">عدد التقييمات</div>
            <div class="stat-value"><?= $total_reviews ?></div>
        </div>
        
        <div class="stat-card small">
            <div class="stat-icon blue">
                <i class="fas fa-award"></i>
            </div>
            <div class="stat-title">عدد الماركات</div>
            <div class="stat-value"><?= $total_brands ?></div>
        </div>
        
        <div class="stat-card small">
            <div class="stat-icon cyan">
                <i class="fas fa-th"></i>
            </div>
            <div class="stat-title">عدد التصنيفات</div>
            <div class="stat-value"><?= $total_categories ?></div>
        </div>
        
        <div class="status-badges" style="grid-column: span 2;">
            <h6>الطلبات حسب الحالة</h6>
            <div class="badges-container">
                <?php 
                $badge_classes = ['new', 'processing', 'shipped', 'delivered', 'cancelled'];
                $i = 0;
                foreach($statuses as $status): 
                ?>
                    <span class="status-badge <?= $badge_classes[$i] ?>">
                        <?= $status ?>: <?= $status_counts[$status] ?>
                    </span>
                <?php 
                $i++;
                endforeach; 
                ?>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-grid">
        <div class="chart-card">
            <h3 class="chart-title">حالات الطلبات</h3>
            <div class="chart-container">
                <canvas id="ordersStatusChart"></canvas>
            </div>
        </div>
        
        <div class="chart-card">
            <h3 class="chart-title">المبيعات آخر 6 شهور</h3>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="orders-table">
        <div class="table-header">
            <h3 class="table-title">أحدث الطلبات</h3>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم العميل</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>تاريخ الطلب</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1; 
                    while($row = mysqli_fetch_assoc($recent_orders)): 
                        $status_class = '';
                        switch($row['status']) {
                            case 'جديد': $status_class = 'new'; break;
                            case 'قيد المعالجة': $status_class = 'processing'; break;
                            case 'تم الشحن': $status_class = 'shipped'; break;
                            case 'تم التسليم': $status_class = 'delivered'; break;
                            case 'ملغي': $status_class = 'cancelled'; break;
                        }
                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['customer_name'] ?? '-') ?></td>
                        <td style="color: var(--success-color); font-weight: 600;">
                            <?= number_format($row['total'], 2) ?> ج.م
                        </td>
                        <td>
                            <span class="status-badge <?= $status_class ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td><?= $row['order_date'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Dark mode functionality
function toggleDarkMode() {
    const body = document.body;
    const themeIcon = document.getElementById('theme-icon');
    
    if (body.classList.contains('dark-mode')) {
        body.classList.remove('dark-mode');
        themeIcon.textContent = '🌙';
        localStorage.setItem('darkMode', 'false');
    } else {
        body.classList.add('dark-mode');
        themeIcon.textContent = '☀️';
        localStorage.setItem('darkMode', 'true');
    }
    
    // Update charts for dark mode
    updateChartsForTheme();
}

// Initialize dark mode from localStorage
document.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
        document.getElementById('theme-icon').textContent = '☀️';
    }
});

// Chart variables
let ordersChart, salesChart;

// Initialize charts
$(function(){
    initializeCharts();
});

function initializeCharts() {
    const isDarkMode = document.body.classList.contains('dark-mode');
    
    // Orders Status Chart
    const ctx1 = document.getElementById('ordersStatusChart').getContext('2d');
    if (ordersChart) ordersChart.destroy();
    
    ordersChart = new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_values($statuses)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($status_counts)) ?>,
                backgroundColor: ['#3B82F6', '#F59E0B', '#10B981', '#059669', '#EF4444'],
                borderWidth: 2,
                borderColor: isDarkMode ? '#374151' : '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: isDarkMode ? '#E5E7EB' : '#374151',
                        font: { size: 12 },
                        padding: 15
                    }
                },
                tooltip: {
                    backgroundColor: isDarkMode ? '#1F2937' : '#FFFFFF',
                    titleColor: isDarkMode ? '#E5E7EB' : '#374151',
                    bodyColor: isDarkMode ? '#E5E7EB' : '#374151',
                    borderColor: isDarkMode ? '#374151' : '#E5E7EB',
                    borderWidth: 1
                }
            }
        }
    });

    // Sales Chart
    const ctx2 = document.getElementById('salesChart').getContext('2d');
    if (salesChart) salesChart.destroy();
    
    salesChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: <?= json_encode($sales_months) ?>,
            datasets: [{
                label: 'المبيعات (ج.م)',
                data: <?= json_encode($sales_values) ?>,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: isDarkMode ? '#1F2937' : '#FFFFFF',
                    titleColor: isDarkMode ? '#E5E7EB' : '#374151',
                    bodyColor: isDarkMode ? '#E5E7EB' : '#374151',
                    borderColor: isDarkMode ? '#374151' : '#000',
                    borderWidth: 1
                }
            },
            scales: {
                x: {
                    ticks: { color: isDarkMode ? '#9CA3AF' : '#6B7280' },
                    grid: { color: isDarkMode ? '#374151' : '#E5E7EB' }
                },
                y: {
                    ticks: { color: isDarkMode ? '#9CA3AF' : '#6B7280' },
                    grid: { color: isDarkMode ? '#374151' : '#E5E7EB' }
                }
            }
        }
    });
}

function updateChartsForTheme() {
    // Reinitialize charts with new theme
    setTimeout(initializeCharts, 100);
}
</script>

<?php include 'includes/footer.php'; ?>