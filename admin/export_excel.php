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
// لازم الكود يبدأ مباشرة بدون مسافات أو أسطر قبله
require_once __DIR__ . '/../vendor/autoload.php';
require_once '../config.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// التواريخ من URL أو الافتراضي
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// جلب الطلبات
$orders_query = "SELECT o.id, u.name AS customer_name, o.total, o.status, o.order_date 
                 FROM orders o 
                 LEFT JOIN users u ON o.user_id = u.id 
                 WHERE DATE(o.order_date) BETWEEN '$start_date' AND '$end_date'
                 ORDER BY o.id DESC";
$orders_result = mysqli_query($conn, $orders_query);
if (!$orders_result) {
    http_response_code(500);
    exit;
}

// جلب إجمالي المبيعات
$total_sales_query = "SELECT SUM(total) AS total_sales 
                      FROM orders 
                      WHERE status = 'تم التسليم' AND DATE(order_date) BETWEEN '$start_date' AND '$end_date'";
$total_result = mysqli_query($conn, $total_sales_query);
if (!$total_result) {
    http_response_code(500);
    exit;
}
$total_row = mysqli_fetch_assoc($total_result);
$total_sales = $total_row['total_sales'] ?? 0;

// إنشاء ملف Excel جديد
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// العنوان الرئيسي
$sheet->setCellValue('A1', "تقرير المبيعات من $start_date إلى $end_date");
$sheet->mergeCells('A1:E1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// سطر إجمالي المبيعات
$sheet->setCellValue('A2', 'إجمالي المبيعات:');
$sheet->setCellValue('B2', number_format($total_sales, 2) . ' ج.م');
$sheet->mergeCells('B2:E2');
$sheet->getStyle('A2:B2')->getFont()->setBold(true);

// رؤوس الجدول
$headers = ['رقم الطلب', 'اسم العميل', 'الإجمالي', 'الحالة', 'تاريخ الطلب'];
$sheet->fromArray($headers, null, 'A4');
$sheet->getStyle('A4:E4')->getFont()->setBold(true);
$sheet->getStyle('A4:E4')->getFill()
      ->setFillType(Fill::FILL_SOLID)
      ->getStartColor()->setARGB('FFF0F0F0');
$sheet->getStyle('A4:E4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// البيانات
$row = 5;
while ($order = mysqli_fetch_assoc($orders_result)) {
    $sheet->setCellValue("A$row", $order['id']);
    $sheet->setCellValue("B$row", $order['customer_name'] ?? '-');
    $sheet->setCellValue("C$row", number_format($order['total'], 2));
    $sheet->setCellValue("D$row", $order['status']);
    $sheet->setCellValue("E$row", $order['order_date']);
    $row++;
}

// تنسيق الأعمدة
foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}
$sheet->getStyle("A5:E" . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// تنظيف أي إخراج سابق
if (ob_get_length()) ob_clean();

// إرسال الملف للتحميل
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"sales_report_{$start_date}_to_{$end_date}.xlsx\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

mysqli_close($conn);
exit;
// ممنوع أي طباعة أو نص بعد exit;
