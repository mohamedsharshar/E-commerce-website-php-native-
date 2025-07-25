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

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

require_once '../../config.php';
require_once '../../vendor/autoload.php';

function insert_brand($conn, $name, $image = null) {
    $name = mysqli_real_escape_string($conn, $name);
    $image = $image ? mysqli_real_escape_string($conn, $image) : null;
    $query = "INSERT INTO brands (name, image) VALUES ('$name', " . ($image ? "'$image'" : "NULL") . ")";
    return mysqli_query($conn, $query);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['brands_file']['name'])) {
        // Handle CSV file upload
        $file = $_FILES['brands_file']['tmp_name'];
        if (($handle = fopen($file, 'r')) !== false) {
            $row = 0;
            $success_count = 0;
            $error_count = 0;
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                if ($row == 0) {
                    // Skip header row
                    $row++;
                    continue;
                }
                $name = trim($data[0]);
                if ($name) {
                    if (insert_brand($conn, $name)) {
                        $success_count++;
                    } else {
                        $error_count++;
                    }
                }
                $row++;
            }
            fclose($handle);
            $_SESSION['success'] = "تم استيراد $success_count ماركة بنجاح.";
            if ($error_count > 0) {
                $_SESSION['error'] = "فشل استيراد $error_count ماركة.";
            }
        } else {
            $_SESSION['error'] = "فشل في فتح ملف CSV.";
        }
    } elseif (!empty($_POST['api_url'])) {
        // Handle API URL JSON import
        $api_url = filter_var($_POST['api_url'], FILTER_VALIDATE_URL);
        if ($api_url) {
            $json = file_get_contents($api_url);
            if ($json !== false) {
                $brands = json_decode($json, true);
                if (is_array($brands)) {
                    $success_count = 0;
                    $error_count = 0;
                    foreach ($brands as $brand) {
                        $name = isset($brand['name']) ? trim($brand['name']) : '';
                        if ($name) {
                            if (insert_brand($conn, $name)) {
                                $success_count++;
                            } else {
                                $error_count++;
                            }
                        }
                    }
                    $_SESSION['success'] = "تم استيراد $success_count ماركة بنجاح من API.";
                    if ($error_count > 0) {
                        $_SESSION['error'] = "فشل استيراد $error_count ماركة من API.";
                    }
                } else {
                    $_SESSION['error'] = "بيانات API غير صالحة.";
                }
            } else {
                $_SESSION['error'] = "فشل في جلب بيانات API.";
            }
        } else {
            $_SESSION['error'] = "رابط API غير صالح.";
        }
    } else {
        $_SESSION['error'] = "يرجى رفع ملف CSV أو إدخال رابط API.";
    }
} else {
    $_SESSION['error'] = "طلب غير صالح.";
}

header('Location: ../brands.php');
exit();
?>
