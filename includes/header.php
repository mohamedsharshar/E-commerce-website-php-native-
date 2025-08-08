<?php

require_once __DIR__ . '/../config.php';

$is_logged_in = isset($_SESSION['user_id']);
$name = $_SESSION['user_name'] ?? '';
$avatar_url = '';
if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT avatar, name FROM users WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($avatar, $db_name);
    $stmt->fetch();
    $stmt->close();
    $avatar_url = $avatar ? './admin/uploads/avatars/' . $avatar : 'https://ui-avatars.com/api/?name=' . urlencode($db_name) . '&background=1DD1A1&color=fff&size=64&rounded=true';
}

?>
<?php
// Get cart count from database
$totalItems = 0;
if ($is_logged_in) {
    $stmt = $conn->prepare('SELECT SUM(quantity) as total FROM cart WHERE user_id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $totalItems = $row['total'] ?? 0;
    $stmt->close();
}
?>
<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success text-center">
        <?= htmlspecialchars($_SESSION['flash_success']); ?>
    </div>
    <?php unset($_SESSION['flash_success']); endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger text-center">
        <?= htmlspecialchars($_SESSION['flash_error']); ?>
    </div>
    <?php unset($_SESSION['flash_error']); endif; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>باي زون - متجرك الإلكتروني العصري</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="./css/header-updated.css" />
    <style>
        .header-top{
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        }
    </style>
</head>

<body>
    <header class="header">
        <!-- Header content here -->
        <div class="header-top">
            <div class="header-top-container">
                <div class="header-top-left">
                    <span><i class="fas fa-phone"></i> خدمة العملاء: +20 100 383 1471</span>
                    <span><i class="fas fa-envelope"></i> info@buyzone.com</span>
                </div>
                <div class="header-top-right">
                    <span><i class="fas fa-truck"></i> شحن مجاني للطلبات فوق 200 جنيه</span>
                    <span><i class="fas fa-shield-alt"></i> ضمان الجودة 100%</span>
                </div>
            </div>
        </div>
        <div class="header-main">
            <div class="header-container">
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <span>باي زون</span>
                </a>
                <div class="header-actions">
                    <?php if (!$is_logged_in): ?>
                        <a href="login.php" class="header-link">
                            <i class="fas fa-user"></i>
                            <span>تسجيل الدخول</span>
                        </a>
                    <?php else: ?>
                        <a href="profile.php" class="header-link">
                            <i class="fas fa-user-circle"></i>
                            <span>حسابي</span>
                        </a>
                    <?php endif; ?>
                    <a href="wishlist.php" class="header-link">
                        <i class="fas fa-heart"></i>
                        <span>المفضلة</span>
                    </a>
                    <a href="compare.php" class="header-link">
                        <i class="fas fa-balance-scale"></i>
                        <span>المقارنة</span>
                    </a>
                    <a href="cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i> <span id="cart-count"><?= $totalItems ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>
    <main class="main-content">