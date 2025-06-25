<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المستخدمين</title>
</head>
<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    <div class="content">
        <h1>المستخدمين</h1>
    </div>
    <?php include './includes/footer.php'; ?>
</body>
</html>