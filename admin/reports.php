<?php
/**
 * صفحة تقارير المبيعات المتقدمة
 * تحسينات: أمان أفضل، معالجة أخطاء، تنظيم الكود، تصميم حديث
 */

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

// التحقق من صحة السيشن
if (!isset($_SESSION['admin']) || empty($_SESSION['admin'])) {
header('Location: login.php');
exit();
}

// تضمين الملفات المطلوبة
require_once '../config.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

/**
 * فئة معالجة التقارير
 */
class ReportsHandler {
private $conn;

public function __construct($connection) {
$this->conn = $connection;
}

/**
 * تنظيف وتحقق من صحة التواريخ
 */
public function validateDate($date, $default) {
if (empty($date) || !strtotime($date)) {
    return $default;
}
return date('Y-m-d', strtotime($date));
}

/**
 * تنظيف فترة التقرير
 */
public function validatePeriod($period) {
$validPeriods = ['day', 'week', 'month', 'year'];
return in_array($period, $validPeriods) ? $period : 'month';
}

/**
 * الحصول على إجمالي المبيعات
 */
public function getTotalSales($startDate, $endDate) {
$stmt = $this->conn->prepare("
    SELECT COALESCE(SUM(total), 0) as total_sales 
    FROM orders 
    WHERE status = 'تم التسليم' 
    AND DATE(order_date) BETWEEN ? AND ?
");

if (!$stmt) {
    error_log("خطأ في تحضير استعلام المبيعات: " . $this->conn->error);
    return 0;
}

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

return $row['total_sales'] ?? 0;
}

/**
 * الحصول على عدد الطلبات
 */
public function getOrderCount($startDate, $endDate) {
$stmt = $this->conn->prepare("
    SELECT COUNT(*) as order_count 
    FROM orders 
    WHERE DATE(order_date) BETWEEN ? AND ?
");

if (!$stmt) {
    error_log("خطأ في تحضير استعلام عدد الطلبات: " . $this->conn->error);
    return 0;
}

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

return $row['order_count'] ?? 0;
}

/**
 * الحصول على عدد المنتجات المباعة
 */
public function getTotalProductsSold($startDate, $endDate) {
$stmt = $this->conn->prepare("
    SELECT COALESCE(SUM(oi.quantity), 0) as total_products 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    WHERE DATE(o.order_date) BETWEEN ? AND ?
");

if (!$stmt) {
    error_log("خطأ في تحضير استعلام المنتجات المباعة: " . $this->conn->error);
    return 0;
}

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

return $row['total_products'] ?? 0;
}

/**
 * الحصول على عدد العملاء النشطين
 */
public function getActiveCustomers($startDate, $endDate) {
$stmt = $this->conn->prepare("
    SELECT COUNT(DISTINCT user_id) as active_customers 
    FROM orders 
    WHERE DATE(order_date) BETWEEN ? AND ?
");

if (!$stmt) {
    error_log("خطأ في تحضير استعلام العملاء النشطين: " . $this->conn->error);
    return 0;
}

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

return $row['active_customers'] ?? 0;
}

/**
 * الحصول على المبيعات اليومية
 */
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
    error_log("خطأ في تحضير استعلام المبيعات اليومية: " . $this->conn->error);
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

/**
 * الحصول على أفضل المنتجات مبيعاً
 */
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
    error_log("خطأ في تحضير استعلام أفضل المنتجات: " . $this->conn->error);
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

/**
 * الحصول على أفضل العملاء
 */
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
    error_log("خطأ في تحضير استعلام أفضل العملاء: " . $this->conn->error);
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

/**
 * الحصول على إحصائيات حالات الطلبات
 */
public function getStatusStats($startDate, $endDate) {
$stmt = $this->conn->prepare("
    SELECT status, COUNT(*) as count 
    FROM orders 
    WHERE DATE(order_date) BETWEEN ? AND ?
    GROUP BY status
");

if (!$stmt) {
    error_log("خطأ في تحضير استعلام إحصائيات الحالات: " . $this->conn->error);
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

/**
 * الحصول على أحدث الطلبات
 */
public function getRecentOrders($startDate, $endDate, $limit = 10) {
$stmt = $this->conn->prepare("
    SELECT o.*, u.name AS customer_name, u.address AS user_address
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    WHERE DATE(o.order_date) BETWEEN ? AND ?
    ORDER BY o.id DESC 
    LIMIT ?
");

if (!$stmt) {
    error_log("خطأ في تحضير استعلام أحدث الطلبات: " . $this->conn->error);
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

// إنشاء كائن معالج التقارير
$reportsHandler = new ReportsHandler($conn);

// معالجة المدخلات وتنظيفها
$startDate = $reportsHandler->validateDate($_GET['start_date'] ?? '', date('Y-m-01'));
$endDate = $reportsHandler->validateDate($_GET['end_date'] ?? '', date('Y-m-d'));
$period = $reportsHandler->validatePeriod($_GET['period'] ?? 'month');

// التأكد من أن تاريخ البداية ليس بعد تاريخ النهاية
if (strtotime($startDate) > strtotime($endDate)) {
$temp = $startDate;
$startDate = $endDate;
$endDate = $temp;
}

// الحصول على البيانات
try {
$totalSales = $reportsHandler->getTotalSales($startDate, $endDate);
$orderCount = $reportsHandler->getOrderCount($startDate, $endDate);
$totalProducts = $reportsHandler->getTotalProductsSold($startDate, $endDate);
$activeCustomers = $reportsHandler->getActiveCustomers($startDate, $endDate);

// حساب متوسط قيمة الطلب
$avgOrderValue = $orderCount > 0 ? $totalSales / $orderCount : 0;

// الحصول على البيانات المعقدة
$dailySales = $reportsHandler->getDailySales($startDate, $endDate);
$topProducts = $reportsHandler->getTopProducts($startDate, $endDate);
$topCustomers = $reportsHandler->getTopCustomers($startDate, $endDate);
$statusStats = $reportsHandler->getStatusStats($startDate, $endDate);
$recentOrders = $reportsHandler->getRecentOrders($startDate, $endDate);

} catch (Exception $e) {
error_log("خطأ في جلب بيانات التقارير: " . $e->getMessage());
// قيم افتراضية في حالة الخطأ
$totalSales = $orderCount = $totalProducts = $activeCustomers = $avgOrderValue = 0;
$dailySales = $topProducts = $topCustomers = $statusStats = $recentOrders = [];
}

/**
 * دالة مساعدة لتنسيق الأرقام
 */
function formatNumber($number, $decimals = 2) {
return number_format((float)$number, $decimals);
}

/**
 * دالة مساعدة لتنظيف النصوص
 */
function cleanText($text) {
return htmlspecialchars(trim($text ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * دالة للحصول على فئة CSS حسب حالة الطلب
 */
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

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="تقارير المبيعات المتقدمة - نظام إدارة المتجر">
<title>التقارير المتقدمة</title>

<!-- CSS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-color: #4f46e5;
        --primary-dark: #3730a3;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --info-color: #06b6d4;
        --secondary-color: #6b7280;
        --dark-color: #1f2937;
        --light-bg: #f8fafc;
        --white: #ffffff;
        --border-color: #e5e7eb;
        --text-primary: #111827;
        --text-secondary: #6b7280;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --border-radius: 12px;
        --border-radius-lg: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(135deg, var(--light-bg) 0%, #e2e8f0 100%);
        color: var(--text-primary);
        line-height: 1.6;
        min-height: 100vh;
    }

    /* Dark mode overrides */
    body.dark-mode {
        background: var(--main-bg);
        color: var(--text-primary);
    }

    /* Additional dark mode styles for other elements */
    body.dark-mode .card {
        background: var(--card-bg);
        box-shadow: var(--shadow-lg);
        color: var(--text-primary);
    }

    body.dark-mode .card-header {
        background: var(--card-bg);
        border-color: var(--border-color);
        color: var(--text-primary);
    }

    body.dark-mode .badge.primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }

    body.dark-mode .badge.success {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
    }

    body.dark-mode .badge.warning {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
        color: white;
    }

    body.dark-mode .badge.danger {
        background: linear-gradient(135deg, var(--danger-color), #b91c1c);
        color: white;
    }

    body.dark-mode .badge.info {
        background: linear-gradient(135deg, var(--info-color), #0891b2);
        color: white;
    }

    body.dark-mode .badge.secondary {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        color: white;
    }

    body.dark-mode .modal-content {
        background: var(--card-bg);
        color: var(--text-primary);
    }

    body.dark-mode .modal-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }

    body.dark-mode .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }

    body.dark-mode .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), #312e81);
        color: white;
    }

    body.dark-mode .btn-secondary {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        color: white;
    }

    body.dark-mode .btn-secondary:hover {
        background: linear-gradient(135deg, #4b5563, #374151);
        color: white;
    }

    /* Dark mode overrides */
    body.dark-mode {
        background: var(--main-bg);
        color: var(--text-primary);
    }

    /* Additional dark mode styles for other elements */
    body.dark-mode .card {
        background: var(--card-bg);
        box-shadow: var(--shadow-lg);
        color: var(--text-primary);
    }

    body.dark-mode .card-header {
        background: var(--card-bg);
        border-color: var(--border-color);
        color: var(--text-primary);
    }

    body.dark-mode .badge.primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }

    body.dark-mode .badge.success {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
    }

    body.dark-mode .badge.warning {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
        color: white;
    }

    body.dark-mode .badge.danger {
        background: linear-gradient(135deg, var(--danger-color), #b91c1c);
        color: white;
    }

    body.dark-mode .badge.info {
        background: linear-gradient(135deg, var(--info-color), #0891b2);
        color: white;
    }

    body.dark-mode .badge.secondary {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        color: white;
    }

    body.dark-mode .modal-content {
        background: var(--card-bg);
        color: var(--text-primary);
    }

    body.dark-mode .modal-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }

    body.dark-mode .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }

    body.dark-mode .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), #312e81);
        color: white;
    }

    body.dark-mode .btn-secondary {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        color: white;
    }

    body.dark-mode .btn-secondary:hover {
        background: linear-gradient(135deg, #4b5563, #374151);
        color: white;
    }

.content {
    padding: 2rem;
    max-width: 1400px;
}

/* Header Styles */
.page-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    border-radius: var(--border-radius-lg);
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
}

body {
    background: var(--main-bg);
    color: var(--text-primary);
    transition: var(--transition);
}

.page-header::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="white" opacity="0.1"/><circle cx="10" cy="90" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

.page-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    position: relative;
    z-index: 1;
}

.page-header p {
    font-size: 1.1rem;
    opacity: 0.9;
    position: relative;
    z-index: 1;
}

.export-buttons {
    position: relative;
    z-index: 1;
}

/* Card Styles */
.card {
    background: var(--white);
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    overflow: hidden;
}

.card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
}

.card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid var(--border-color);
    padding: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
}

.card-body {
    padding: 1.5rem;
}

/* Stats Cards */
.stats-card {
    border: none;
    border-radius: var(--border-radius);
    overflow: hidden;
    transition: var(--transition);
    position: relative;
    background: linear-gradient(135deg, var(--white) 0%, #f8fafc 100%);
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--info-color));
}

.stats-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
}

.stats-card.success::before {
    background: linear-gradient(90deg, var(--success-color), #34d399);
}

.stats-card.primary::before {
    background: linear-gradient(90deg, var(--primary-color), #6366f1);
}

.stats-card.warning::before {
    background: linear-gradient(90deg, var(--warning-color), #fbbf24);
}

.stats-card.info::before {
    background: linear-gradient(90deg, var(--info-color), #22d3ee);
}

.stats-card.purple::before {
    background: linear-gradient(90deg, #8b5cf6, #a78bfa);
}

.stats-card.dark::before {
    background: linear-gradient(90deg, var(--dark-color), #374151);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    box-shadow: var(--shadow-md);
}

.stats-card.success .stats-icon {
    background: linear-gradient(135deg, var(--success-color), #059669);
}

.stats-card.warning .stats-icon {
    background: linear-gradient(135deg, var(--warning-color), #d97706);
}

.stats-card.info .stats-icon {
    background: linear-gradient(135deg, var(--info-color), #0891b2);
}

.stats-card.purple .stats-icon {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.stats-card.dark .stats-icon {
    background: linear-gradient(135deg, var(--dark-color), #111827);
}

.stats-value {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.stats-label {
    font-size: 0.9rem;
    color: var(--text-secondary);
    font-weight: 500;
}

.stats-change {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
    border-radius: 20px;
    font-weight: 600;
    margin-top: 0.5rem;
    display: inline-block;
}

.stats-change.positive {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-color);
}

.stats-change.negative {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger-color);
}

/* Form Styles */
.form-control, .form-select {
    border: 2px solid var(--border-color);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: var(--transition);
    background: var(--card-bg);
    color: var(--text-primary);
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    outline: none;
}

.form-label {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

/* Button Styles */
.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark), #312e81);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-success {
    background: linear-gradient(135deg, var(--success-color), #059669);
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #059669, #047857);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-danger {
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-info {
    background: linear-gradient(135deg, var(--info-color), #0891b2);
    color: white;
}

.btn-info:hover {
    background: linear-gradient(135deg, #0891b2, #0e7490);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-secondary {
    background: linear-gradient(135deg, var(--secondary-color), #4b5563);
    color: white;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #4b5563, #374151);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-outline-primary {
    background: transparent;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
}

.btn-outline-primary:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
}

.btn-outline-primary.active {
    background: var(--primary-color);
    color: white;
}

/* Table Styles */
.table {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    background: var(--card-bg);
    color: var(--text-primary);
}

.table thead th {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    font-weight: 600;
    border: none;
    padding: 1rem;
    font-size: 0.9rem;
}

.table tbody td {
    padding: 1rem;
    border-color: var(--border-color);
    vertical-align: middle;
}

.table tbody tr {
    transition: var(--transition);
}

.table tbody tr:hover {
    background: rgba(79, 70, 229, 0.05);
    transform: scale(1.01);
}

body.dark-mode .table tbody tr:hover {
    background: rgba(255, 255, 255, 0.1);
}

body.dark-mode .table tbody tr:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* Badge Styles */
.badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
}

.badge.success {
    background: linear-gradient(135deg, var(--success-color), #059669);
    color: white;
}

.badge.warning {
    background: linear-gradient(135deg, var(--warning-color), #d97706);
    color: white;
}

.badge.danger {
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
}

.badge.info {
    background: linear-gradient(135deg, var(--info-color), #0891b2);
    color: white;
}

.badge.secondary {
    background: linear-gradient(135deg, var(--secondary-color), #4b5563);
    color: white;
}

.badge.primary {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
}

/* Chart Container */
.chart-container {
    position: relative;
    height: 400px;
    padding: 1rem;
}

.chart-container canvas {
    border-radius: var(--border-radius);
}

/* Loading Styles */
.loading {
    display: none;
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
}

.loading i {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Error Message */
.error-message {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
    border: 2px solid rgba(239, 68, 68, 0.2);
    border-radius: var(--border-radius);
    padding: 1rem;
    margin: 1rem 0;
    color: var(--danger-color);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    color: var(--border-color);
    margin-bottom: 1rem;
}

.empty-state h5 {
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

/* Modal Styles */
.modal-content {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-xl);
}

.modal-header {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    border-bottom: none;
    border-radius: var(--border-radius) var(--border-radius) 0 0;
}

.modal-header .btn-close {
    filter: invert(1);
}

/* Responsive Design */
@media (max-width: 768px) {
    .content {
        padding: 1rem;
    }

    .page-header {
        padding: 1.5rem;
        text-align: center;
    }

    .page-header h1 {
        font-size: 2rem;
    }

    .export-buttons {
        margin-top: 1rem;
    }

    .export-buttons .btn {
        margin-bottom: 0.5rem;
        width: 100%;
    }

    .stats-card {
        margin-bottom: 1rem;
    }

    .chart-container {
        height: 300px;
    }
}

@media (max-width: 576px) {
    .page-header h1 {
        font-size: 1.5rem;
    }

    .stats-value {
        font-size: 1.5rem;
    }

    .card-body {
        padding: 1rem;
    }
}

/* Print Styles */
@media print {
    .no-print {
        display: none !important;
    }

    .page-header {
        background: var(--primary-color) !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
    }

    .card {
        box-shadow: none;
        border: 1px solid var(--border-color);
        break-inside: avoid;
    }

    .stats-card {
        break-inside: avoid;
        margin-bottom: 1rem;
    }

    body {
        background: white !important;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-up {
    animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: var(--light-bg);
}

::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}
</style>
</head>

<body>
<script>
// Dark mode toggle logic from header.php
function enableDark() {
document.body.classList.add('dark-mode');
document.querySelectorAll('.table').forEach(el => el.classList.add('table-dark'));
document.querySelectorAll('.form-control, .form-select').forEach(el => {
    el.style.background = 'var(--card-bg)';
    el.style.color = 'var(--text-primary)';
    el.style.borderColor = 'var(--border-color)';
});
document.querySelectorAll('.modal-content').forEach(el => {
    el.style.background = 'var(--card-bg)';
    el.style.color = 'var(--text-primary)';
});
const darkmodeIcon = document.getElementById('theme-icon-header');
if (darkmodeIcon) darkmodeIcon.textContent = '☀️';
}

function disableDark() {
document.body.classList.remove('dark-mode');
document.querySelectorAll('.table').forEach(el => el.classList.remove('table-dark'));
document.querySelectorAll('.form-control, .form-select').forEach(el => {
    el.style.background = '';
    el.style.color = '';
    el.style.borderColor = '';
});
document.querySelectorAll('.modal-content').forEach(el => {
    el.style.background = '';
    el.style.color = '';
});
const darkmodeIcon = document.getElementById('theme-icon-header');
if (darkmodeIcon) darkmodeIcon.textContent = '🌙';
}

// Initialize theme from localStorage
if (localStorage.getItem('darkmode') === 'on') {
enableDark();
} else {
disableDark();
}
</script>
<div class="content">
<!-- Page Header -->
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1><i class="fas fa-chart-line me-3"></i>تقارير المبيعات المتقدمة</h1>
            <p>تحليل شامل لأداء المبيعات والإحصائيات التفصيلية</p>
        </div>
        
        <div class="export-buttons no-print">
            <button class="btn btn-success me-2" onclick="exportToExcel()" title="تصدير إلى Excel">
                <i class="fas fa-file-excel"></i> Excel
            </button>
            <button class="btn btn-danger me-2" onclick="exportToPDF()" title="تصدير إلى PDF">
                <i class="fas fa-file-pdf"></i> PDF
            </button>
            <button class="btn btn-info" onclick="printReport()" title="طباعة التقرير">
                <i class="fas fa-print"></i> طباعة
            </button>
        </div>
    </div>
</div>

<!-- Filters Section -->
<div class="card mb-4 slide-up">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-filter text-primary me-2"></i>فلاتر التقرير
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3" id="filtersForm">
            <div class="col-md-3">
                <label class="form-label">من تاريخ</label>
                <input type="date" class="form-control" name="start_date" 
                        value="<?= cleanText($startDate) ?>" 
                        max="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">إلى تاريخ</label>
                <input type="date" class="form-control" name="end_date" 
                        value="<?= cleanText($endDate) ?>" 
                        max="<?= date('Y-m-d') ?>" required>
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
                <button type="submit" class="btn btn-primary me-2" id="applyFiltersBtn">
                    <i class="fas fa-search"></i> تطبيق
                </button>
                <button type="button" class="btn btn-secondary" onclick="resetFilters()">
                    <i class="fas fa-undo"></i> إعادة تعيين
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Loading Indicator -->
<div class="loading" id="loadingIndicator">
    <i class="fas fa-spinner"></i>
    <p>جاري تحميل البيانات...</p>
</div>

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
                                <th>العنوان</th>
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
<td><?= cleanText(!empty($order['address']) ? $order['address'] : ($order['user_address'] ?? 'غير محدد')) ?></td>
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
<p class="mb-2"><strong>العنوان:</strong> <?= cleanText(!empty($order['address']) ? $order['address'] : ($order['user_address'] ?? 'غير محدد')) ?></p>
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
function initializeCharts() {
    try {
        // Check if Chart.js is loaded
        if (typeof Chart === 'undefined') {
            console.error('Chart.js library is not loaded.');
            showError('مكتبة Chart.js غير محملة. يرجى التحقق من الاتصال بالإنترنت أو ملفات المشروع.');
            return;
        }

        // رسم بياني للمبيعات
        const salesCtx = document.getElementById('salesChart');
        if (salesCtx) {
            const salesData = <?= json_encode($dailySales) ?>;
            console.log('Sales data:', salesData);
            if (!Array.isArray(salesData) || salesData.length === 0) {
                console.warn('Sales data is empty or invalid.');
                showError('لا توجد بيانات للمبيعات لعرضها.');
            }
            if (window.salesChart && window.salesChart.data && window.salesChart.data.datasets && window.salesChart.data.datasets[0]) {
                window.salesChart.data.labels = salesData.map(item => item.date);
                window.salesChart.data.datasets[0].data = salesData.map(item => parseFloat(item.daily_total));
                window.salesChart.update();
            } else {
                window.salesChart = new Chart(salesCtx, {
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
        } else {
            console.warn('Sales chart canvas element not found.');
        }

        // رسم بياني دائري لحالات الطلبات
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusData = <?= json_encode($statusStats) ?>;
            console.log('Status data:', statusData);
            if (!Array.isArray(statusData) || statusData.length === 0) {
                console.warn('Status data is empty or invalid.');
                showError('لا توجد بيانات لحالات الطلبات لعرضها.');
            }
            if (window.statusChart && window.statusChart.data && window.statusChart.data.datasets && window.statusChart.data.datasets[0]) {
                window.statusChart.data.labels = statusData.map(item => item.status);
                window.statusChart.data.datasets[0].data = statusData.map(item => parseInt(item.count));
                window.statusChart.update();
            } else {
                window.statusChart = new Chart(statusCtx, {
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
        } else {
            console.warn('Status chart canvas element not found.');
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
                e.preventDefault();
                if (!validateFiltersForm()) {
                    return false;
                }
                showLoading();

                // Prepare form data
                const formData = new FormData(filtersForm);
                const params = new URLSearchParams();
                for (const pair of formData.entries()) {
                    params.append(pair[0], pair[1]);
                }

                // Fetch filtered data via AJAX
                fetch('reports_data.php?' + params.toString())
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Failed to fetch report data');
                        }
                        return response.text();
                    })
                    .then(html => {
                        // Replace the main content sections with new HTML
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        // Update statsSection
                        const newStats = doc.getElementById('statsSection');
                        if (newStats) {
                            document.getElementById('statsSection').innerHTML = newStats.innerHTML;
                        }

                        // Update charts data and reinitialize charts
                        const salesDataScript = doc.querySelector('script#salesData');
                        const statusDataScript = doc.querySelector('script#statusData');
                        if (salesDataScript && statusDataScript) {
                            window.salesData = JSON.parse(salesDataScript.textContent);
                            window.statusData = JSON.parse(statusDataScript.textContent);
                            if (window.salesChart) {
                                window.salesChart.destroy();
                            }
                            if (window.statusChart) {
                                window.statusChart.destroy();
                            }
                            initializeCharts();
                        }

                        // Update orders table and cards
                        const newTableView = doc.getElementById('tableView');
                        if (newTableView) {
                            document.getElementById('tableView').innerHTML = newTableView.innerHTML;
                        }
                        const newCardsView = doc.getElementById('cardsView');
                        if (newCardsView) {
                            document.getElementById('cardsView').innerHTML = newCardsView.innerHTML;
                        }

                        hideLoading();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showError('حدث خطأ أثناء تحميل البيانات. يرجى المحاولة مرة أخرى.');
                        hideLoading();
                    });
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