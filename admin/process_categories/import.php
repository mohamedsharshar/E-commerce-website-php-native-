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
require_once '../../config.php';
require_once '../../vendor/autoload.php';

// استيراد تصنيفات من CSV أو API
$import_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_categories'])) {
    $categories = [];
    if (isset($_FILES['categories_file']) && $_FILES['categories_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['categories_file']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['categories_file']['name'], PATHINFO_EXTENSION));
        if ($ext === 'csv') {
            if (($handle = fopen($file, 'r')) !== false) {
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $categories[] = array_combine($header, $row);
                }
                fclose($handle);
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
                $categories = $data;
            } else {
                $import_message = '<div class="alert alert-danger">فشل في قراءة بيانات JSON من الـ API.</div>';
            }
        } else {
            $import_message = '<div class="alert alert-danger">تعذر الاتصال بالـ API.</div>';
        }
    }
    if ($categories && !$import_message) {
        $count = 0;
        foreach ($categories as $cat) {
            $name = isset($cat['name']) ? trim($cat['name']) : '';
            $description = isset($cat['description']) ? trim($cat['description']) : '';
            $image = isset($cat['image']) ? trim($cat['image']) : '';
            if ($name !== '') {
                $stmt = $conn->prepare("INSERT INTO categories (name, description, images) VALUES (?, ?, ?)");
                $stmt->bind_param('sss', $name, $description, $image);
                if ($stmt->execute()) {
                    $count++;
                }
                $stmt->close();
            }
        }
        $import_message = '<div class="alert alert-success">تم استيراد ' . $count . ' تصنيف بنجاح.</div>';
    } elseif (!$import_message) {
        $import_message = '<div class="alert alert-warning">لم يتم العثور على تصنيفات صالحة للاستيراد.</div>';
    }
}