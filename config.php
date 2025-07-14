<?php
// إعداد الاتصال بقاعدة البيانات
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'ecommerce';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die('فشل الاتصال بقاعدة البيانات: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>



