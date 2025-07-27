<?php
session_name('admin_session');
session_start();
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['renew_coupon'])) {
    $id = intval($_POST['id']);
    $newExpiry = mysqli_real_escape_string($conn, $_POST['new_expiry_date']);

    $query = "UPDATE coupons SET expiry_date = '$newExpiry', status = 1 WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "تم تجديد الكوبون بنجاح.";
    } else {
        $_SESSION['error'] = "فشل في تجديد الكوبون: " . mysqli_error($conn);
    }

    header("Location: ../coupons.php");
    exit;
} else {
    $_SESSION['error'] = "تم الوصول للصفحة بطريقة غير صحيحة.";
    header("Location: ../coupons.php");
    exit;
}
