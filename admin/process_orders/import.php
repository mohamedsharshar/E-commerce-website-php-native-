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
    header('Location: ../login.php');
    exit();
}

require_once '../../config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_orders'])) {
    if (isset($_FILES['orders_file']) && $_FILES['orders_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['orders_file']['tmp_name'];
        $fileName = $_FILES['orders_file']['name'];
        $fileSize = $_FILES['orders_file']['size'];
        $fileType = $_FILES['orders_file']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Allowed file extensions
        $allowedfileExtensions = ['csv', 'xls', 'xlsx'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Use PhpSpreadsheet to read Excel files or fgetcsv for CSV
            require_once '../../vendor/autoload.php';

            $orders = [];

            if ($fileExtension === 'csv') {
                if (($handle = fopen($fileTmpPath, "r")) !== FALSE) {
                    $header = fgetcsv($handle, 1000, ",");
                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        $row = array_combine($header, $data);
                        $orders[] = $row;
                    }
                    fclose($handle);
                } else {
                    $_SESSION['error'] = "فشل في قراءة ملف CSV.";
                    header("Location: ../orders.php");
                    exit();
                }
            } else {
                // Excel file reading
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileTmpPath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();

                $header = array_map('strtolower', $rows[0]);
                for ($i = 1; $i < count($rows); $i++) {
                    $row = array_combine($header, $rows[$i]);
                    $orders[] = $row;
                }
            }

            // Insert orders into database
            $conn->begin_transaction();
            try {
                foreach ($orders as $order) {
                    // Map fields - adjust keys as per your CSV/Excel columns
                    $customer_name = isset($order['customer_name']) ? $conn->real_escape_string($order['customer_name']) : '';
                    $customer_email = isset($order['customer_email']) ? $conn->real_escape_string($order['customer_email']) : '';
                    $products = isset($order['products']) ? $conn->real_escape_string($order['products']) : '';
                    $total = isset($order['total']) ? floatval($order['total']) : 0;
                    $status = isset($order['status']) ? $conn->real_escape_string($order['status']) : 'جديد';
                    $order_date = isset($order['order_date']) ? $conn->real_escape_string($order['order_date']) : date('Y-m-d H:i:s');

                    // Find user id by email or create new user
                    $user_id = null;
                    $user_query = "SELECT id FROM users WHERE email = '$customer_email' LIMIT 1";
                    $user_result = $conn->query($user_query);
                    if ($user_result && $user_result->num_rows > 0) {
                        $user_row = $user_result->fetch_assoc();
                        $user_id = $user_row['id'];
                    } else {
                        // Insert new user
                        $insert_user = "INSERT INTO users (name, email) VALUES ('$customer_name', '$customer_email')";
                        if ($conn->query($insert_user)) {
                            $user_id = $conn->insert_id;
                        } else {
                            throw new Exception("فشل في إضافة المستخدم: " . $conn->error);
                        }
                    }

                    if ($user_id === null) {
                        throw new Exception("لم يتم العثور على معرف المستخدم.");
                    }

                    // Insert order
                    $insert_order = "INSERT INTO orders (user_id, products, total, status, order_date) VALUES ($user_id, '$products', $total, '$status', '$order_date')";
                    if (!$conn->query($insert_order)) {
                        throw new Exception("فشل في إضافة الطلب: " . $conn->error);
                    }
                }
                $conn->commit();
                $_SESSION['success'] = "تم استيراد الطلبات بنجاح.";
            } catch (Exception $e) {
                $conn->rollback();
                $_SESSION['error'] = "حدث خطأ أثناء استيراد الطلبات: " . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = "نوع الملف غير مدعوم. يرجى رفع ملف CSV أو Excel.";
        }
    } else {
        $_SESSION['error'] = "لم يتم رفع ملف أو حدث خطأ أثناء الرفع.";
    }
} else {
    $_SESSION['error'] = "طلب غير صالح.";
}

header("Location: ../orders.php");
exit();
?>
