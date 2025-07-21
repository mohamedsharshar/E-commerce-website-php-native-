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
    header('Location: login.php');
    exit();
}
require_once '../config.php';
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$import_message = '';

// معالجة رفع الملف أو API
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $products = [];
    // 1. من ملف CSV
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
    }
    // 2. من API
    elseif (!empty($_POST['api_url'])) {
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
    // إدخال المنتجات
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
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استيراد المنتجات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F8FAFC; font-family: 'Cairo', sans-serif; }
        .import-container { max-width: 500px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); padding: 2.5rem 2rem; }
        .form-label { font-weight: 600; color: #3B82F6; }
        .btn-primary { background: linear-gradient(135deg, #3B82F6, #06B6D4); border: none; font-weight: 600; }
        .or-divider { text-align: center; margin: 1.5rem 0; color: #888; position: relative; }
        .or-divider:before, .or-divider:after { content: ''; display: inline-block; width: 40%; height: 1px; background: #eee; vertical-align: middle; margin: 0 8px; }
    </style>
</head>
<body>
    <div class="import-container">
        <h2 class="mb-4 text-center" style="color:#3B82F6;">استيراد المنتجات دفعة واحدة</h2>
        <form method="post" action="import_products.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="products_file" class="form-label">رفع ملف Excel أو CSV</label>
                <input type="file" class="form-control" id="products_file" name="products_file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
            </div>
            <div class="or-divider">أو</div>
            <div class="mb-3">
                <label for="api_url" class="form-label">رابط API لجلب المنتجات (اختياري)</label>
                <input type="url" class="form-control" id="api_url" name="api_url" placeholder="https://api.example.com/products">
            </div>
            <button type="submit" class="btn btn-primary w-100">استيراد المنتجات</button>
        </form>
        <div class="mt-4 text-muted" style="font-size:0.95rem;">
            <b>ملاحظة:</b> يدعم الاستيراد من ملفات Excel (xlsx, xls) أو CSV أو من API يعيد بيانات المنتجات بصيغة JSON.
        </div>
        <?php echo $import_message; ?>
    </div>
</body>
</html> 