<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

if (isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    // جلب الحالة الحالية
    $result = mysqli_query($conn, "SELECT is_active FROM users WHERE id = $user_id LIMIT 1");
    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $new_status = $row['is_active'] ? 0 : 1;
        $update = mysqli_query($conn, "UPDATE users SET is_active = $new_status WHERE id = $user_id");
        if ($update) {
            header('Location: users.php?msg=toggle_success');
            exit();
        } else {
            header('Location: users.php?msg=toggle_error');
            exit();
        }
    } else {
        header('Location: users.php?msg=user_not_found');
        exit();
    }
} else {
    header('Location: users.php?msg=invalid_request');
    exit();
} 