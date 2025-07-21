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
require_once '../../config.php';
require_once '../../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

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
            // تحقق من وجود التصنيف
            if (!empty($prod['category_id'])) {
                $category_id = intval($prod['category_id']);
                $cat_check = mysqli_query($conn, "SELECT id FROM categories WHERE id = $category_id");
                if (!mysqli_num_rows($cat_check)) {
                    $category_id = 'NULL';
                }
            } else {
                $category_id = 'NULL';
            }
            // تحقق من وجود الماركة
            if (!empty($prod['brand_id'])) {
                $brand_id = intval($prod['brand_id']);
                $brand_check = mysqli_query($conn, "SELECT id FROM brands WHERE id = $brand_id");
                if (!mysqli_num_rows($brand_check)) {
                    $brand_id = 'NULL';
                }
            } else {
                $brand_id = 'NULL';
            }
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

// إعادة التوجيه مع الرسالة
if ($import_message) {
    $_SESSION['import_message'] = $import_message;
    header('Location: ../products.php');
    exit();
}

?>
