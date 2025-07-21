<?php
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
session_name('user_session');
session_start();
require_once 'config.php';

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

// Fetch featured products
$featured_products = [];
$stmt = $conn->prepare('SELECT id, name, price, images, description FROM products ORDER BY id DESC LIMIT 12');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $featured_products[] = $row;
    }
    $stmt->close();
}

// Fetch categories
$categories = [];
$stmt = $conn->prepare('SELECT id, name, images FROM categories LIMIT 8');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    $stmt->close();
}

// Fetch deals/offers
$deals = [];
$stmt = $conn->prepare('SELECT id, name, price, images, description FROM products WHERE price < 100 ORDER BY price ASC LIMIT 6');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $deals[] = $row;
    }
    $stmt->close();
}

// Fetch trending products
$trending_products = [];
$stmt = $conn->prepare('SELECT id, name, price, images, description FROM products ORDER BY RAND() LIMIT 8');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $trending_products[] = $row;
    }
    $stmt->close();
}

// Fetch brands
$brands = [];
$res = $conn->query("SELECT id, name, image FROM brands ORDER BY id DESC LIMIT 8");
while ($row = $res->fetch_assoc()) {
    $brands[] = $row;
}

// Fetch latest products for footer
$latest_products = [];
$res = $conn->query("SELECT id, name, images, price FROM products ORDER BY id DESC LIMIT 4");
while ($row = $res->fetch_assoc()) {
    $latest_products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>افاق ستور - متجرك الإلكتروني المتميز</title>
    <meta name="description" content="اكتشف أفضل المنتجات بأسعار منافسة في افاق ستور. شحن مجاني، ضمان الجودة، وخدمة عملاء متميزة.">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #FF9500;
            --primary-hover: #E6850E;
            --secondary-color: #232F3E;
            --accent-color: #146EB4;
            --success-color: #067D62;
            --warning-color: #B12704;
            --text-primary: #0F1111;
            --text-secondary: #565959;
            --text-muted: #6F7373;
            --border-color: #D5D9D9;
            --bg-light: #F7F8F8;
            --bg-section: #FFFFFF;
            --card-bg: #FFFFFF;
            --shadow-sm: 0 2px 5px 0 rgba(213,217,217,.5);
            --shadow: 0 4px 8px 0 rgba(0,0,0,.1);
            --shadow-lg: 0 8px 16px 0 rgba(0,0,0,.15);
            --border-radius: 8px;
            --border-radius-lg: 12px;
            --transition: all 0.2s ease;
            --max-width: 1500px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-light);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Header */
        .header {
            background: var(--secondary-color);
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }

        .header-top {
            background: #37475A;
            padding: 8px 0;
            font-size: 13px;
        }

        .header-top-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-top-left {
            display: flex;
            gap: 20px;
        }

        .header-top-right {
            display: flex;
            gap: 15px;
        }

        .header-main {
            padding: 12px 0;
        }

        .header-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            gap: 20px;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
        }

        .logo i {
            font-size: 28px;
            color: var(--primary-color);
        }

        .search-container {
            display: flex;
            max-width: 600px;
            width: 100%;
            position: relative;
        }

        .search-dropdown {
            background: #F3F3F3;
            border: none;
            padding: 12px 15px;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
            font-size: 14px;
            color: var(--text-primary);
            min-width: 120px;
        }

        .search-input {
            flex: 1;
            border: none;
            padding: 12px 15px;
            font-size: 16px;
            outline: none;
        }

        .search-btn {
            background: var(--primary-color);
            border: none;
            padding: 12px 20px;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            color: white;
            cursor: pointer;
            transition: var(--transition);
        }

        .search-btn:hover {
            background: var(--primary-hover);
        }

        .header-actions {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .header-link {
            color: white;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            transition: var(--transition);
            padding: 8px;
            border-radius: var(--border-radius);
            position: relative;
        }

        .header-link:hover {
            background: rgba(255,255,255,0.1);
        }

        .header-link i {
            font-size: 20px;
        }

        .cart-badge, .wishlist-badge, .comparison-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }

        /* Navigation */
        .nav {
            background: #232F3E;
            padding: 10px 0;
            border-top: 1px solid #3a4553;
        }

        .nav-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }

        .nav-categories {
            background: #37475A;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Hero Banner */
        .hero-banner {
            position: relative;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .hero-content {
            text-align: center;
            color: white;
            z-index: 2;
            max-width: 600px;
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .hero-btn {
            background: var(--primary-color);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: var(--border-radius);
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
        }

        .hero-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Categories Grid */
        .categories-section {
            margin: 30px 0;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-primary);
            border-bottom: 3px solid var(--primary-color);
            padding-bottom: 10px;
            display: inline-block;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .category-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
            border: 1px solid var(--border-color);
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
            border-color: var(--primary-color);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }

        .category-name {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* Deals Section */
        .deals-section {
            background: var(--card-bg);
            border-radius: var(--border-radius-lg);
            padding: 25px;
            margin: 30px 0;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .deals-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .deals-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--warning-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .deals-timer {
            background: var(--warning-color);
            color: white;
            padding: 5px 10px;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 600;
        }

        .view-all-link {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .view-all-link:hover {
            text-decoration: underline;
        }

        .deals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        /* Products Grid */
        .products-section {
            margin: 30px 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .product-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid var(--border-color);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .product-image {
            height: 200px;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--warning-color);
            color: white;
            padding: 4px 8px;
            border-radius: var(--border-radius);
            font-size: 12px;
            font-weight: 600;
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .product-overlay button {
            background: white;
            border: none;
            padding: 10px;
            border-radius: 50%;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .product-overlay button:hover {
            background: var(--primary-color);
            color: white;
        }

        .product-info {
            padding: 15px;
        }

        .product-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-primary);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
        }

        .stars {
            color: var(--primary-color);
            font-size: 14px;
        }

        .rating-count {
            color: var(--text-muted);
            font-size: 12px;
        }

        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--warning-color);
            margin-bottom: 10px;
        }

        .old-price {
            text-decoration: line-through;
            color: var(--text-muted);
            font-size: 14px;
            margin-left: 8px;
        }

        .discount-percentage {
            background: var(--warning-color);
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 8px;
        }

        .add-to-cart {
            width: 100%;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .add-to-cart:hover {
            background: var(--primary-hover);
        }

        /* Trending Section */
        .trending-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: var(--border-radius-lg);
            padding: 30px;
            margin: 30px 0;
            color: white;
        }

        .trending-section .section-title {
            color: white;
            border-bottom-color: rgba(255,255,255,0.3);
        }

        .trending-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .trending-item {
            background: rgba(255,255,255,0.1);
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        .trending-item:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-5px);
        }

        .trending-item img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .trending-item h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .trending-item .price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
        }

        /* Features Section */
        .features-section {
            background: var(--card-bg);
            border-radius: var(--border-radius-lg);
            padding: 30px;
            margin: 30px 0;
            box-shadow: var(--shadow-sm);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .feature-content h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--text-primary);
        }

        .feature-content p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Newsletter */
        .newsletter-section {
            background: var(--secondary-color);
            color: white;
            padding: 40px;
            border-radius: var(--border-radius-lg);
            margin: 30px 0;
            text-align: center;
        }

        .newsletter-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .newsletter-subtitle {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.9;
        }

        .newsletter-form {
            display: flex;
            max-width: 400px;
            margin: 0 auto;
            gap: 10px;
        }

        .newsletter-input {
            flex: 1;
            padding: 12px 15px;
            border: none;
            border-radius: var(--border-radius);
            font-size: 14px;
        }

        .newsletter-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-btn:hover {
            background: var(--primary-hover);
        }

        /* Footer */
        .footer {
            background: var(--secondary-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }

        .footer-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .footer-section a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--primary-color);
        }

        .footer-bottom {
            border-top: 1px solid #3a4553;
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.6);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .header-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .search-container {
                order: 3;
                grid-column: 1 / -1;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }

            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            .newsletter-form {
                flex-direction: column;
            }

            .nav-container {
                flex-wrap: wrap;
                gap: 15px;
            }

            .header-actions {
                gap: 15px;
            }

            .header-link {
                font-size: 11px;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Scroll to top */
        .scroll-top {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            z-index: 1000;
        }

        .scroll-top:hover {
            background: var(--primary-hover);
            transform: translateY(-3px);
        }

        .scroll-top.show {
            display: flex;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: var(--card-bg);
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .breadcrumb-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
        }

        .breadcrumb-list {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .breadcrumb-list a {
            color: var(--accent-color);
            text-decoration: none;
        }

        .breadcrumb-list a:hover {
            text-decoration: underline;
        }

        /* Promotional Banner */
        .promo-banner {
            background: linear-gradient(45deg, var(--primary-color), var(--primary-hover));
            color: white;
            padding: 15px 0;
            text-align: center;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .promo-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Trust Badges */
        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .trust-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .trust-badge i {
            color: var(--success-color);
            font-size: 18px;
        }

        /* Dark mode styles */
        body.dark-mode, body.dark-mode * {
            color: #fff !important;
        }
        body.dark-mode input, body.dark-mode textarea, body.dark-mode select {
            background: #222 !important;
            color: #fff !important;
        }
        body.dark-mode ::placeholder {
            color: #fff !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body>
    <!-- Promotional Banner -->
    <div class="promo-banner">
        🎉 عرض خاص: خصم 25% على جميع المنتجات + شحن مجاني! استخدم كود: SAVE25
    </div>

    <!-- Header -->
    <header class="header">
        <!-- Header Top -->
        <div class="header-top">
            <div class="header-top-container">
                <div class="header-top-left">
                    <span>مرحباً بك في افاق ستور</span>
                    <span>|</span>
                    <span>خدمة العملاء: 966-50-123-4567</span>
                </div>
                <div class="header-top-right">
                    <span>شحن مجاني للطلبات فوق 200 ريال</span>
                </div>
            </div>
        </div>

        <!-- Header Main -->
        <div class="header-main">
            <div class="header-container">
                <a href="index.php" class="logo">
                    <i class="fas fa-store"></i>
                    افاق ستور
                </a>

                <!-- Search Bar (Dynamic Categories) -->
                <div class="search-container">
                    <select class="search-dropdown">
                        <option value="">جميع الأقسام</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" class="search-input" placeholder="ابحث عن المنتجات، العلامات التجارية...">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>

                <div class="header-actions">
                    <?php if (!$is_logged_in): ?>
                        <a href="login.php" class="header-link">
                            <i class="fas fa-user"></i>
                            <span>تسجيل الدخول</span>
                        </a>
                    <?php else: ?>
                        <a href="profile.php" class="header-link">
                            <i class="fas fa-user"></i>
                            <span>حسابي</span>
                        </a>
                    <?php endif; ?>

                    <a href="wishlist.php" class="header-link">
                        <i class="fas fa-heart"></i>
                        <span>المفضلة</span>
                        <span class="wishlist-badge" style="display: none;">0</span>
                    </a>

                    <a href="compare.php" class="header-link">
                        <i class="fas fa-balance-scale"></i>
                        <span>المقارنة</span>
                        <span class="comparison-badge" style="display: none;">0</span>
                    </a>

                    <a href="cart.php" class="header-link cart-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span>السلة</span>
                        <span class="cart-badge">0</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-container">
                <div class="nav-categories">
                    <i class="fas fa-bars"></i>
                    جميع التصنيفات
                </div>
                <a href="index.php" class="nav-link">الرئيسية</a>
                <a href="products.php" class="nav-link">المنتجات</a>
                <a href="deals.php" class="nav-link">العروض الخاصة</a>
                <a href="brands.php" class="nav-link">العلامات التجارية</a>
                <a href="new-arrivals.php" class="nav-link">وصل حديثاً</a>
                <a href="about.php" class="nav-link">من نحن</a>
                <a href="contact.php" class="nav-link">اتصل بنا</a>
            </div>
        </nav>
    </header>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="breadcrumb-container">
            <div class="breadcrumb-list">
                <a href="index.php">الرئيسية</a>
                <i class="fas fa-chevron-left"></i>
                <span>الصفحة الرئيسية</span>
            </div>
        </div>
    </div>

    <!-- Hero Banner -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1>أهلاً وسهلاً بك في افاق ستور</h1>
            <p>اكتشف آلاف المنتجات بأفضل الأسعار وأعلى جودة مع ضمان الرضا التام</p>
            <a href="products.php" class="hero-btn">تسوق الآن واستمتع بالعروض</a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Trust Badges -->
        <div class="trust-badges">
            <div class="trust-badge">
                <i class="fas fa-shield-check"></i>
                <span>منتجات أصلية 100%</span>
            </div>
            <div class="trust-badge">
                <i class="fas fa-truck"></i>
                <span>شحن سريع ومجاني</span>
            </div>
            <div class="trust-badge">
                <i class="fas fa-undo"></i>
                <span>إرجاع مجاني خلال 30 يوم</span>
            </div>
            <div class="trust-badge">
                <i class="fas fa-headset"></i>
                <span>دعم فني 24/7</span>
            </div>
        </div>

        <!-- Categories Section (Dynamic) -->
        <?php if (!empty($categories)): ?>
        <section class="categories-section">
            <h2 class="section-title">تسوق حسب التصنيف</h2>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                <a href="category.php?id=<?php echo $category['id']; ?>" class="category-card" data-aos="fade-up">
                    <?php if ($category['images']): ?>
                        <img src="./admin/uploads/categories/<?php echo htmlspecialchars($category['images']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:50%;margin-bottom:10px;">
                    <?php else: ?>
                        <div class="category-icon"><i class="fas fa-box"></i></div>
                    <?php endif; ?>
                    <div class="category-name"><?php echo htmlspecialchars($category['name']); ?></div>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Brands Section (Dynamic) -->
        <?php if (!empty($brands)): ?>
        <section class="brands-section" data-aos="fade-up">
            <h2 class="section-title">أفضل العلامات التجارية</h2>
            <div class="categories-grid">
                <?php foreach ($brands as $brand): ?>
                <div class="category-card" data-aos="fade-up">
                    <?php if ($brand['image']): ?>
                        <img src="./admin/uploads/<?php echo htmlspecialchars($brand['image']); ?>" alt="<?php echo htmlspecialchars($brand['name']); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:50%;margin-bottom:10px;">
                    <?php else: ?>
                        <div class="category-icon"><i class="fas fa-tag"></i></div>
                    <?php endif; ?>
                    <div class="category-name"><?php echo htmlspecialchars($brand['name']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Deals Section -->
        <?php if (!empty($deals)): ?>
        <section class="deals-section" data-aos="fade-up">
            <div class="deals-header">
                <div>
                    <h2 class="deals-title">
                        <i class="fas fa-fire"></i>
                        عروض اليوم الحارقة
                        <span class="deals-timer">ينتهي خلال: 23:45:12</span>
                    </h2>
                </div>
                <a href="deals.php" class="view-all-link">عرض جميع العروض <i class="fas fa-arrow-left"></i></a>
            </div>
            <div class="deals-grid">
                <?php foreach ($deals as $deal): ?>
                <div class="product-card" data-product-id="<?php echo $deal['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                    <div class="product-image">
                        <?php if ($deal['images']): ?>
                            <img src="./admin/uploads/products/<?php echo htmlspecialchars($deal['images']); ?>" alt="<?php echo htmlspecialchars($deal['name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-image" style="font-size: 48px; color: #ccc;"></i>
                        <?php endif; ?>
                        <div class="product-badge">عرض خاص</div>
                        <div class="product-overlay">
                            <button class="quick-view-btn" title="عرض سريع">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="wishlist-btn" title="أضف للمفضلة" onclick="ecommerce.toggleWishlist(<?php echo $deal['id']; ?>)">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="compare-btn" title="أضف للمقارنة" onclick="ecommerce.toggleComparison(<?php echo $deal['id']; ?>)">
                                <i class="fas fa-balance-scale"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($deal['name']); ?></h3>
                        <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <span class="rating-count">(<?php echo rand(50, 300); ?>)</span>
                        </div>
                        <div class="product-price">
                            <?php echo number_format($deal['price'], 2); ?> جنيه
                            <span class="old-price"><?php echo number_format($deal['price'] * 1.4, 2); ?> جنيه</span>
                            <span class="discount-percentage">30% خصم</span>
                        </div>
                        <button class="add-to-cart" onclick="ecommerce.addToCart(<?php echo $deal['id']; ?>)">
                            <i class="fas fa-cart-plus"></i>
                            أضف للسلة
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Featured Products -->
        <?php if (!empty($featured_products)): ?>
        <section class="products-section" data-aos="fade-up">
            <h2 class="section-title">المنتجات المميزة</h2>
            <div class="products-grid">
                <?php foreach ($featured_products as $product): ?>
                <div class="product-card" data-product-id="<?php echo $product['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                    <div class="product-image">
                        <?php if ($product['images']): ?>
                            <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-image" style="font-size: 48px; color: #ccc;"></i>
                        <?php endif; ?>
                        <div class="product-overlay">
                            <button class="quick-view-btn" title="عرض سريع">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="wishlist-btn" title="أضف للمفضلة" onclick="ecommerce.toggleWishlist(<?php echo $product['id']; ?>)">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="compare-btn" title="أضف للمقارنة" onclick="ecommerce.toggleComparison(<?php echo $product['id']; ?>)">
                                <i class="fas fa-balance-scale"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <span class="rating-count">(<?php echo rand(50, 300); ?>)</span>
                        </div>
                        <div class="product-price">
                            <?php echo number_format($product['price'], 2); ?> جنيه
                        </div>
                        <button class="add-to-cart" onclick="ecommerce.addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-cart-plus"></i>
                            أضف للسلة
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Trending Products -->
        <?php if (!empty($trending_products)): ?>
        <section class="trending-section" data-aos="fade-up">
            <h2 class="section-title">المنتجات الرائجة</h2>
            <div class="trending-grid">
                <?php foreach ($trending_products as $trending): ?>
                <div class="trending-item" data-aos="fade-up" data-aos-delay="100">
                    <?php if ($trending['images']): ?>
                        <img src="./admin/uploads/products/<?php echo htmlspecialchars($trending['images']); ?>" alt="<?php echo htmlspecialchars($trending['name']); ?>">
                    <?php else: ?>
                        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="fas fa-image" style="font-size: 24px;"></i>
                        </div>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($trending['name']); ?></h3>
                    <div class="price"><?php echo number_format($trending['price'], 2); ?> جنيه</div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Features Section -->
        <section class="features-section" data-aos="fade-up">
            <h2 class="section-title">لماذا تختار افاق ستور؟</h2>
            <div class="features-grid">
                <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="feature-content">
                        <h3>شحن سريع ومجاني</h3>
                        <p>شحن مجاني للطلبات فوق 200 جنيه مع التوصيل خلال 24 ساعة</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h3>ضمان الجودة</h3>
                        <p>منتجات أصلية 100% مع ضمان الاستبدال والإرجاع</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="feature-content">
                        <h3>دعم فني 24/7</h3>
                        <p>خدمة عملاء متاحة على مدار الساعة لمساعدتك</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="feature-content">
                        <h3>دفع آمن</h3>
                        <p>طرق دفع متعددة وآمنة مع حماية كاملة للبيانات</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="newsletter-section" data-aos="fade-up">
            <h2 class="newsletter-title">اشترك في النشرة الإخبارية</h2>
            <p class="newsletter-subtitle">احصل على أحدث العروض والمنتجات الجديدة مباشرة في بريدك الإلكتروني</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" class="newsletter-input" placeholder="أدخل بريدك الإلكتروني" required>
                <button type="submit" class="newsletter-btn">اشتراك</button>
            </form>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>افاق ستور</h3>
                    <p>متجرك الإلكتروني المتميز الذي يوفر أفضل المنتجات بأعلى جودة وأفضل الأسعار في مصر. نحن نسعى لتقديم تجربة تسوق استثنائية لعملائنا الكرام في جميع أنحاء الجمهورية.</p>
                </div>
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <a href="index.php">الرئيسية</a>
                    <a href="products.php">المنتجات</a>
                    <a href="deals.php">العروض</a>
                    <a href="brands.php">العلامات التجارية</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="category.php?id=<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="footer-section">
                    <h3>أحدث المنتجات</h3>
                    <?php foreach ($latest_products as $prod): ?>
                        <div style="display:flex;align-items:center;margin-bottom:10px;">
                            <?php if ($prod['images']): ?>
                                <img src="./admin/uploads/products/<?php echo htmlspecialchars($prod['images']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" style="width:40px;height:40px;object-fit:cover;border-radius:6px;margin-left:8px;">
                            <?php endif; ?>
                            <div>
                                <div style="font-size:13px;"><?php echo htmlspecialchars($prod['name']); ?></div>
                                <div style="font-size:12px;color:#FF9500;font-weight:600;">
                                    <?php echo number_format($prod['price'],2); ?> جنيه
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="footer-section">
                    <h3>تواصل معنا</h3>
                    <p><i class="fas fa-phone"></i> +20 10 28857766</p>
                    <p><i class="fas fa-envelope"></i> info@afaqstore.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> القاهرة، جمهورية مصر العربية</p>
                    <div style="margin-top: 15px;">
                        <a href="#" style="display: inline-block; margin-left: 10px; color: var(--primary-color);"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="display: inline-block; margin-left: 10px; color: var(--primary-color);"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="display: inline-block; margin-left: 10px; color: var(--primary-color);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="display: inline-block; margin-left: 10px; color: var(--primary-color);"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" style="display: inline-block; margin-left: 10px; color: var(--primary-color);"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y");?> افاق ستور. جميع الحقوق محفوظة. | تصميم وتطوير بواسطة فريق افاق ستور</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="enhanced_features.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 600,
            easing: 'ease-in-out',
            once: true
        });

        // Scroll to top functionality
        const scrollTopBtn = document.getElementById('scrollTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });

        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Newsletter form
        const newsletterForm = document.getElementById('newsletterForm');
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
            // Show loading
            const btn = this.querySelector('button');
            const originalText = btn.textContent;
            btn.innerHTML = '<span class="loading"></span>';
            btn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                alert('تم الاشتراك بنجاح! سنرسل لك أحدث العروض والمنتجات.');
                btn.textContent = originalText;
                btn.disabled = false;
                this.reset();
            }, 2000);
        });

        // Search functionality
        const searchInput = document.querySelector('.search-input');
        const searchBtn = document.querySelector('.search-btn');
        const searchDropdown = document.querySelector('.search-dropdown');

        searchBtn.addEventListener('click', function() {
            const query = searchInput.value.trim();
            const selectedCategoryId = searchDropdown.value;
            let searchUrl = 'search.php?q=' + encodeURIComponent(query);
            if (selectedCategoryId) {
                searchUrl += '&category_id=' + selectedCategoryId;
            }
            if (query) {
                window.location.href = searchUrl;
            }
        });

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchBtn.click();
            }
        });

        // Deals timer countdown
        function updateDealsTimer() {
            const timer = document.querySelector('.deals-timer');
            if (!timer) return;

            const now = new Date().getTime();
            const endOfDay = new Date();
            endOfDay.setHours(23, 59, 59, 999);
            const distance = endOfDay.getTime() - now;

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timer.textContent = `ينتهي خلال: ${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            if (distance < 0) {
                timer.textContent = "انتهى العرض!";
            }
        }

        // Update timer every second
        setInterval(updateDealsTimer, 1000);
        updateDealsTimer();

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Categories dropdown functionality
        const categoriesBtn = document.querySelector('.nav-categories');
        if (categoriesBtn) {
            categoriesBtn.addEventListener('click', function() {
                // Toggle categories dropdown
                console.log('Categories dropdown clicked');
            });
        }

        // Add loading states to buttons
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('add-to-cart')) {
                const btn = e.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<span class="loading"></span> جاري الإضافة...';
                btn.disabled = true;

                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 1000);
            }
        });
    </script>
</body>
</html>

