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
require_once '../vendor/autoload.php';
require_once '../config.php';

use Mpdf\Mpdf;

// التاريخ
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// استعلام الطلبات
$orders_query = "SELECT o.id, u.name as customer_name, o.total, o.status, o.order_date 
                 FROM orders o 
                 LEFT JOIN users u ON o.user_id = u.id 
                 WHERE DATE(o.order_date) BETWEEN '$start_date' AND '$end_date'
                 ORDER BY o.id DESC";
$orders = mysqli_query($conn, $orders_query);

// إجمالي المبيعات
$total_sales_query = "SELECT SUM(total) as total_sales FROM orders 
                      WHERE status='تم التسليم' AND DATE(order_date) BETWEEN '$start_date' AND '$end_date'";
$res = mysqli_query($conn, $total_sales_query);
$total_sales = ($row = mysqli_fetch_assoc($res)) ? ($row['total_sales'] ?? 0) : 0;

// بناء HTML
$html = '
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "dejavusans"; direction: rtl; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 8px; text-align: center; font-size: 13px; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .summary { background-color: #f8f9fa; padding: 15px; margin-bottom: 20px; }
        h1, h3 { margin: 0 0 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير المبيعات</h1>
        <p>من ' . $start_date . ' إلى ' . $end_date . '</p>
    </div>
    <div class="summary">
        <h3>ملخص التقرير</h3>
        <p><strong>إجمالي المبيعات: ' . number_format($total_sales, 2) . ' ج.م</strong></p>
    </div>
    <table>
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>اسم العميل</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                <th>تاريخ الطلب</th>
            </tr>
        </thead>
        <tbody>';

while ($order = mysqli_fetch_assoc($orders)) {
    $html .= '<tr>
        <td>' . $order['id'] . '</td>
        <td>' . htmlspecialchars($order['customer_name'] ?? '-') . '</td>
        <td>' . number_format($order['total'], 2) . ' ج.م</td>
        <td>' . htmlspecialchars($order['status']) . '</td>
        <td>' . $order['order_date'] . '</td>
    </tr>';
}

$html .= '</tbody></table></body></html>';

// إنشاء ملف PDF باستخدام mPDF
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'dejavusans', 
]);

$mpdf->WriteHTML($html);
$mpdf->Output('sales_report_' . $start_date . '_to_' . $end_date . '.pdf', 'I'); 
exit;
