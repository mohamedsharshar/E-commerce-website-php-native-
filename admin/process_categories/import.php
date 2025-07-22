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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_categories'])) {
    $importedCount = 0;

    // ✅ 1- استيراد من ملف CSV
    if (isset($_FILES['categories_file']) && $_FILES['categories_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['categories_file']['tmp_name'];
        $handle = fopen($file, 'r');

        if ($handle) {
            // تخطي أول سطر (العناوين)
            fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== false) {
                // توقع: name, description, image_name
                $name = trim($data[0] ?? '');
                $description = trim($data[1] ?? '');
                $image = trim($data[2] ?? '');

                if (!empty($name)) {
                    $stmt = $conn->prepare("INSERT INTO categories (name, description, images) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $name, $description, $image);
                    if ($stmt->execute()) {
                        $importedCount++;
                    }
                    $stmt->close();
                }
            }
            fclose($handle);
        }

    // ✅ 2- استيراد من API بصيغة JSON
    } elseif (!empty($_POST['api_url'])) {
        $apiUrl = filter_var($_POST['api_url'], FILTER_VALIDATE_URL);
        if ($apiUrl) {
            $json = file_get_contents($apiUrl);
            $data = json_decode($json, true);

            if (is_array($data)) {
                foreach ($data as $item) {
                    $name = trim($item['name'] ?? '');
                    $description = trim($item['description'] ?? '');
                    $image = trim($item['image'] ?? '');

                    if (!empty($name)) {
                        $stmt = $conn->prepare("INSERT INTO categories (name, description, images) VALUES (?, ?, ?)");
                        $stmt->bind_param("sss", $name, $description, $image);
                        if ($stmt->execute()) {
                            $importedCount++;
                        }
                        $stmt->close();
                    }
                }
            } else {
                $_SESSION['error'] = 'البيانات المستلمة من API غير صالحة.';
                header('Location: ../categories.php');
                exit();
            }
        } else {
            $_SESSION['error'] = 'رابط API غير صالح.';
            header('Location: ../categories.php');
            exit();
        }

    } else {
        $_SESSION['error'] = 'يجب اختيار ملف CSV أو إدخال رابط API.';
        header('Location: ../categories.php');
        exit();
    }

    $_SESSION['success'] = "تم استيراد عدد $importedCount تصنيف بنجاح.";
    header('Location: ../categories.php');
    exit();
} else {
    $_SESSION['error'] = 'طلب غير صالح.';
    header('Location: ../categories.php');
    exit();
}
