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
    <title>باي زون - متجرك الإلكتروني العصري</title>
    <meta name="description" content="اكتشف أفضل المنتجات بأسعار منافسة في باي زون. شحن مجاني، ضمان الجودة، وخدمة عملاء متميزة.">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Animation Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        :root {
            /* Modern Color Palette */
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);

            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #4facfe;
            --warning-color: #43e97b;
            --danger-color: #ff6b6b;

            --text-primary: #2d3748;
            --text-secondary: #4a5568;
            --text-muted: #718096;
            --text-light: #a0aec0;

            --bg-primary: #ffffff;
            --bg-secondary: #f7fafc;
            --bg-dark: #1a202c;
            --bg-card: #ffffff;

            --border-color: #e2e8f0;
            --border-light: #f1f5f9;

            /* Shadows */
            --shadow-xs: 0 0 0 1px rgba(0, 0, 0, 0.05);
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);

            /* Border Radius */
            --radius-sm: 0.375rem;
            --radius: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
            --radius-2xl: 2rem;
            --radius-full: 9999px;

            /* Transitions */
            --transition-fast: all 0.15s ease;
            --transition: all 0.3s ease;
            --transition-slow: all 0.5s ease;

                    /* Spacing */
        --max-width: 1400px;
        --container-padding: 1.5rem;
    }

    /* Toast Notifications Styles */
    #toastContainer {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 350px;
        pointer-events: none;
    }

    #toastContainer > * {
        pointer-events: auto;
    }

    .toast {
        background: #10b981;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Cairo', sans-serif;
        font-size: 14px;
        font-weight: 500;
        min-height: 50px;
    }

    .toast.toast-success {
        background: #10b981;
    }

    .toast.toast-error {
        background: #ef4444;
    }

    .toast.toast-warning {
        background: #f59e0b;
    }

    .toast.toast-info {
        background: #3b82f6;
    }

    .toast i {
        font-size: 16px;
        flex-shrink: 0;
    }

    .toast span {
        flex: 1;
        line-height: 1.4;
    }

    .toast button {
        background: none;
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
        margin-right: auto;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.7;
        transition: opacity 0.2s ease;
    }

    .toast button:hover {
        opacity: 1;
    }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-secondary);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* ===== HEADER STYLES ===== */
        .header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--bg-primary);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-light);
        }

        .header-top {
            background: var(--dark-gradient);
            color: white;
            padding: 0.75rem 0;
            font-size: 0.875rem;
        }

        .header-top-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--container-padding);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-top-left {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .header-top-right {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .header-main {
            padding: 1rem 0;
            background: var(--bg-primary);
        }

        .header-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--container-padding);
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 2rem;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 1.75rem;
            font-weight: 800;
            transition: var(--transition);
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo-icon {
            width: 3rem;
            height: 3rem;
            background: var(--primary-gradient);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: var(--shadow-lg);
        }

        .search-container {
            max-width: 600px;
            width: 100%;
            position: relative;
            display: flex;
            background: var(--bg-secondary);
            border-radius: var(--radius-full);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 2px solid transparent;
            transition: var(--transition);
        }

        .search-container:focus-within {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .search-dropdown {
            background: transparent;
            border: none;
            padding: 1rem 1.25rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
            min-width: 140px;
            cursor: pointer;
            outline: none;
        }

        .search-input {
            flex: 1;
            border: none;
            padding: 1rem 1.25rem;
            font-size: 1rem;
            outline: none;
            background: transparent;
            color: var(--text-primary);
        }

        .search-input::placeholder {
            color: #fff;
        }

        .search-btn {
            background: var(--primary-gradient);
            border: none;
            padding: 1rem 1.5rem;
            color: white;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
        }

        .search-btn:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
        }

        .header-actions {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .header-link {
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            transition: var(--transition);
            padding: 0.75rem;
            border-radius: var(--radius-lg);
            position: relative;
            min-width: 60px;
        }

        .header-link:hover {
            background: var(--bg-secondary);
            transform: translateY(-2px);
            color: var(--primary-color);
        }

        .header-link i {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        .badge {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            background: var(--danger-color);
            color: white;
            border-radius: var(--radius-full);
            width: 1.25rem;
            height: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        /* Navigation */
        .nav {
            background: var(--bg-primary);
            border-top: 1px solid var(--border-light);
            padding: 0.75rem 0;
        }

        .nav-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--container-padding);
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-categories {
            background: var(--primary-gradient);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .nav-categories:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-radius: var(--radius);
            transition: var(--transition);
            position: relative;
        }

        .nav-link:hover {
            background: var(--bg-secondary);
            color: var(--primary-color);
            transform: translateY(-1px);
        }

        .nav-link.active {
            background: var(--primary-gradient);
            color: white;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            position: relative;
            min-height: 600px;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><pattern id="grid" width="50" height="50" patternUnits="userSpaceOnUse"><path d="M 50 0 L 0 0 0 50" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--container-padding);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            color: white;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border: none;
            border-radius: var(--radius-lg);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-family: inherit;
        }

        .btn-primary {
            background: white;
            color: var(--primary-color);
            box-shadow: var(--shadow-lg);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-2px);
        }

        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-image {
            width: 100%;
            max-width: 500px;
            height: auto;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-2xl);
            transform: perspective(1000px) rotateY(-15deg) rotateX(5deg);
            transition: var(--transition-slow);
        }

        .hero-image:hover {
            transform: perspective(1000px) rotateY(-10deg) rotateX(2deg) scale(1.05);
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: 1rem;
            color: white;
            font-weight: 600;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 20%;
            right: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            bottom: 30%;
            right: 5%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            top: 60%;
            left: 10%;
            animation-delay: 4s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--container-padding);
        }

        /* Trust Badges */
        .trust-section {
            padding: 3rem 2rem;
            background: var(--bg-primary);
            margin: 2rem 0;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow);
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--bg-secondary);
            border-radius: var(--radius-lg);
            transition: var(--transition);
        }

        .trust-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .trust-icon {
            width: 3rem;
            height: 3rem;
            background: var(--success-gradient);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .trust-content h3 {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: var(--text-primary);
        }

        .trust-content p {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* Section Styles */
        .section {
            margin: 4rem 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            position: relative;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title::after {
            content: '';
            width: 4rem;
            height: 4px;
            background: var(--primary-gradient);
            border-radius: var(--radius-full);
        }

        .section-subtitle {
            font-size: 1rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }

        .view-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--primary-color);
            border-radius: var(--radius-lg);
            transition: var(--transition);
        }

        .view-all-btn:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Categories Grid */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .category-card {
            background: var(--bg-primary);
            border-radius: var(--radius-xl);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: var(--transition);
        }

        .category-card:hover::before {
            left: 100%;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
        }

        .category-image {
            width: 5rem;
            height: 5rem;
            border-radius: var(--radius-full);
            object-fit: cover;
            margin: 0 auto 1rem;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .category-card:hover .category-image {
            transform: scale(1.1);
        }

        .category-icon {
            width: 5rem;
            height: 5rem;
            background: var(--primary-gradient);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .category-card:hover .category-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .category-name {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: var(--bg-primary);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 2px solid transparent;
            position: relative;
            group: hover;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
        }

        .product-image-container {
            position: relative;
            height: 250px;
            background: var(--bg-secondary);
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition-slow);
        }

        .product-card:hover .product-image {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--danger-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 700;
            z-index: 2;
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            opacity: 0;
            transition: var(--transition);
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .overlay-btn {
            width: 3rem;
            height: 3rem;
            background: white;
            border: none;
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            color: var(--text-primary);
        }

        .overlay-btn:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-title {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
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
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .stars {
            display: flex;
            gap: 0.125rem;
            color: #fbbf24;
        }

        .rating-text {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .current-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-color);
        }

        .original-price {
            font-size: 1rem;
            color: var(--text-muted);
            text-decoration: line-through;
        }

        .discount-badge {
            background: var(--danger-color);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius);
            font-size: 0.75rem;
            font-weight: 700;
        }

        .add-to-cart-btn {
            width: 100%;
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: var(--radius-lg);
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-to-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Special Sections */
        .deals-section {
            background: var(--warning-gradient);
            border-radius: var(--radius-2xl);
            padding: 3rem;
            margin: 4rem 0;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .deals-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .deals-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            z-index: 2;
        }

        .deals-title {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .deals-timer {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 1rem 2rem;
            border-radius: var(--radius-full);
            font-weight: 700;
            backdrop-filter: blur(10px);
            margin-top: 1rem;
        }

        .timer-unit {
            text-align: center;
        }

        .timer-number {
            display: block;
            font-size: 1.5rem;
            font-weight: 900;
        }

        .timer-label {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        /* Newsletter */
        .newsletter-section {
            background: var(--dark-gradient);
            color: white;
            padding: 4rem;
            border-radius: var(--radius-2xl);
            margin: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .newsletter-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="5" cy="5" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23dots)"/></svg>');
        }

        .newsletter-content {
            position: relative;
            z-index: 2;
        }

        .newsletter-title {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
        }

        .newsletter-subtitle {
            font-size: 1.125rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            gap: 1rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem;
            border-radius: var(--radius-full);
            backdrop-filter: blur(10px);
        }

        .newsletter-input {
            flex: 1;
            background: transparent;
            border: none;
            padding: 1rem 1.5rem;
            color: white;
            font-size: 1rem;
            outline: none;
        }

        .newsletter-input::placeholder {
            color: #fff;
        }

        .newsletter-btn {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--radius-full);
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-btn:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
        }

        /* Footer */
        .footer {
            background: var(--dark-gradient);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
        }

        .footer-container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--container-padding);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: white;
            position: relative;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            right: 0;
            width: 3rem;
            height: 2px;
            background: var(--primary-gradient);
            border-radius: var(--radius-full);
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 0.75rem;
            transition: var(--transition);
            padding: 0.25rem 0;
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-section p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-link {
            width: 3rem;
            height: 3rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .social-link:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Scroll to Top */
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            left: 2rem;
            width: 3.5rem;
            height: 3.5rem;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: var(--radius-full);
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            z-index: 1000;
        }

        .scroll-top:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        .scroll-top.show {
            display: flex;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header-container {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .search-container {
                order: 3;
                grid-column: 1 / -1;
            }

            .hero-title {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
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
                gap: 1rem;
            }

            .header-actions {
                gap: 1rem;
            }

            .trust-grid {
                grid-template-columns: 1fr;
            }

            .deals-section,
            .newsletter-section {
                padding: 2rem;
            }

            .deals-title,
            .newsletter-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            :root {
                --container-padding: 1rem;
            }

            .hero-title {
                font-size: 1.75rem;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .categories-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            :root {
                --bg-primary: #1a202c;
                --bg-secondary: #2d3748;
                --text-primary: #f7fafc;
                --text-secondary: #e2e8f0;
                --text-muted: #a0aec0;
                --border-color: #4a5568;
                --border-light: #2d3748;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: var(--radius-full);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-gradient);
        }

        /* Selection */
        ::selection {
            background: var(--primary-color);
            color: white;
        }

        /* Focus Styles */
        *:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Print Styles */
        @media print {

            .header,
            .nav,
            .footer,
            .scroll-top {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <!-- Header Top -->
        <div class="header-top">
            <div class="header-top-container">
                <div class="header-top-left">
                    <span><i class="fas fa-phone"></i> خدمة العملاء: +20 100 383 1471</span>
                    <span><i class="fas fa-envelope"></i> info@buyzone.com</span>
                </div>
                <div class="header-top-right">
                    <span><i class="fas fa-truck"></i> شحن مجاني للطلبات فوق 200 ريال</span>
                    <span><i class="fas fa-shield-alt"></i> ضمان الجودة 100%</span>
                </div>
            </div>
        </div>

        <!-- Header Main -->
        <div class="header-main">
            <div class="header-container">
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <span>باي زون</span>
                </a>

                <!-- Search Bar -->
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
                            <i class="fas fa-user-circle"></i>
                            <span>حسابي</span>
                        </a>
                    <?php endif; ?>

                    <a href="wishlist.php" class="header-link">
                        <i class="fas fa-heart"></i>
                        <span>المفضلة</span>
                        <span class="badge wishlist-badge" style="display: none;">0</span>
                    </a>
                    <a href="cart.php" class="header-link cart-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span>السلة</span>
                        <span class="badge cart-badge">0</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-container">
                <div class="nav-categories">
                    <i class="fas fa-bars"></i>
                    <span>جميع التصنيفات</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <a href="index.php" class="nav-link active">الرئيسية</a>
                <a href="products.php" class="nav-link">المنتجات</a>
                <a href="deals.php" class="nav-link">العروض الخاصة</a>
                <a href="brands.php" class="nav-link">العلامات التجارية</a>
                <a href="about.php" class="nav-link">من نحن</a>
                <a href="contact.php" class="nav-link">اتصل بنا</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="fas fa-fire"></i>
                    <span>عروض حصرية لفترة محدودة</span>
                </div>
                <h1 class="hero-title">اكتشف عالماً من المنتجات المميزة</h1>
                <p class="hero-subtitle">
                    تسوق من أكبر مجموعة من المنتجات عالية الجودة بأفضل الأسعار.
                    شحن مجاني، ضمان الجودة، وخدمة عملاء استثنائية.
                </p>
                <div class="hero-actions">
                    <a href="products.php" class="btn btn-primary">
                        <i class="fas fa-shopping-bag"></i>
                        <span>تسوق الآن</span>
                    </a>
                    <a href="deals.php" class="btn btn-outline">
                        <i class="fas fa-tags"></i>
                        <span>اكتشف العروض</span>
                    </a>
                </div>
            </div>
            <div class="hero-visual" data-aos="fade-left">
                <img src="https://images.pexels.com/photos/230544/pexels-photo-230544.jpeg?auto=compress&cs=tinysrgb&w=600" alt="تسوق عبر الإنترنت" class="hero-image">
                <div class="floating-element">
                    <i class="fas fa-truck"></i>
                    <span>شحن سريع</span>
                </div>
                <div class="floating-element">
                    <i class="fas fa-shield-check"></i>
                    <span>ضمان الجودة</span>
                </div>
                <div class="floating-element">
                    <i class="fas fa-headset"></i>
                    <span>دعم 24/7</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Trust Section -->
        <section class="trust-section" data-aos="fade-up">
            <div class="trust-grid">
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="trust-content">
                        <h3>شحن سريع ومجاني</h3>
                        <p>توصيل مجاني للطلبات فوق 200 ريال خلال 24 ساعة</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="trust-content">
                        <h3>ضمان الجودة</h3>
                        <p>منتجات أصلية 100% مع ضمان الاستبدال والإرجاع</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="trust-content">
                        <h3>دعم فني متميز</h3>
                        <p>خدمة عملاء متاحة على مدار الساعة لمساعدتك</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="trust-content">
                        <h3>دفع آمن</h3>
                        <p>طرق دفع متعددة وآمنة مع حماية كاملة للبيانات</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <?php if (!empty($categories)): ?>
            <section class="section" data-aos="fade-up">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            <i class="fas fa-th-large"></i>
                            تسوق حسب التصنيف
                        </h2>
                        <p class="section-subtitle">اكتشف مجموعة واسعة من المنتجات في جميع الفئات</p>
                    </div>
                    <a href="categories.php" class="view-all-btn">
                        <span>عرض الكل</span>
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
                <div class="categories-grid">
                    <?php foreach ($categories as $category): ?>
                        <a href="category.php?id=<?php echo $category['id']; ?>" class="category-card" data-aos="fade-up" data-aos-delay="100">
                            <?php if ($category['images']): ?>
                                <img src="./admin/uploads/categories/<?php echo htmlspecialchars($category['images']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" class="category-image">
                            <?php else: ?>
                                <div class="category-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                            <?php endif; ?>
                            <div class="category-name"><?php echo htmlspecialchars($category['name']); ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Deals Section -->
        <?php if (!empty($deals)): ?>
            <section class="deals-section" data-aos="fade-up">
                <div class="deals-header">
                    <h2 class="deals-title">
                        <i class="fas fa-fire"></i>
                        عروض اليوم الحارقة
                    </h2>
                    <div class="deals-timer">
                        <div class="timer-unit">
                            <span class="timer-number" id="hours">23</span>
                            <span class="timer-label">ساعة</span>
                        </div>
                        <span>:</span>
                        <div class="timer-unit">
                            <span class="timer-number" id="minutes">45</span>
                            <span class="timer-label">دقيقة</span>
                        </div>
                        <span>:</span>
                        <div class="timer-unit">
                            <span class="timer-number" id="seconds">12</span>
                            <span class="timer-label">ثانية</span>
                        </div>
                    </div>
                </div>
                <div class="products-grid">
                    <?php foreach ($deals as $deal): ?>
                        <div class="product-card" data-product-id="<?php echo $deal['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                            <div class="product-image-container">
                                <?php if ($deal['images']): ?>
                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($deal['images']); ?>" alt="<?php echo htmlspecialchars($deal['name']); ?>" class="product-image">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--bg-secondary);">
                                        <i class="fas fa-image" style="font-size: 3rem; color: var(--text-muted);"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="product-badge">عرض خاص</div>
                                <div class="product-overlay">
                                    <button class="overlay-btn" title="عرض سريع">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="overlay-btn" title="أضف للمفضلة" onclick="toggleWishlist(<?php echo $deal['id']; ?>)">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="overlay-btn" title="أضف للمقارنة" onclick="toggleComparison(<?php echo $deal['id']; ?>)">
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
                                    <span class="rating-text">(<?php echo rand(50, 300); ?> تقييم)</span>
                                </div>
                                <div class="product-price">
                                    <span class="current-price"><?php echo number_format($deal['price'], 2); ?> ريال</span>
                                    <span class="original-price"><?php echo number_format($deal['price'] * 1.4, 2); ?> ريال</span>
                                    <span class="discount-badge">30% خصم</span>
                                </div>
                                <form method="post" action="add_to_cart.php" class="d-inline">
                                    <input type="hidden" name="product_id" value="<?php echo (int)$deal['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                                    <button type="submit" class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i>
                                        <span>أضف للسلة</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Featured Products -->
        <?php if (!empty($featured_products)): ?>
            <section class="section" data-aos="fade-up">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            <i class="fas fa-star"></i>
                            المنتجات المميزة
                        </h2>
                        <p class="section-subtitle">اكتشف أفضل المنتجات المختارة خصيصاً لك</p>
                    </div>
                    <a href="products.php" class="view-all-btn">
                        <span>عرض الكل</span>
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
                <div class="products-grid">
                    <?php foreach ($featured_products as $product): ?>
                        <div class="product-card" data-product-id="<?php echo $product['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                            <div class="product-image-container">
                                <?php if ($product['images']): ?>
                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--bg-secondary);">
                                        <i class="fas fa-image" style="font-size: 3rem; color: var(--text-muted);"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="product-overlay">
                                    <button class="overlay-btn" title="عرض سريع">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="overlay-btn" title="أضف للمفضلة" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="overlay-btn" title="أضف للمقارنة" onclick="toggleComparison(<?php echo $product['id']; ?>)">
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
                                    <span class="rating-text">(<?php echo rand(50, 300); ?> تقييم)</span>
                                </div>
                                <div class="product-price">
                                    <span class="current-price"><?php echo number_format($product['price'], 2); ?> ريال</span>
                                </div>
                                <form method="post" action="add_to_cart.php" class="d-inline">
                                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                                    <button type="submit" class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i>
                                        <span>أضف للسلة</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Brands Section -->
        <?php if (!empty($brands)): ?>
            <section class="section" data-aos="fade-up">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            <i class="fas fa-award"></i>
                            أفضل العلامات التجارية
                        </h2>
                        <p class="section-subtitle">تسوق من أشهر العلامات التجارية العالمية</p>
                    </div>
                    <a href="brands.php" class="view-all-btn">
                        <span>عرض الكل</span>
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
                <div class="categories-grid">
                    <?php foreach ($brands as $brand): ?>
                        <div class="category-card" data-aos="fade-up" data-aos-delay="100">
                            <?php if ($brand['image']): ?>
                                <img src="./admin/uploads/<?php echo htmlspecialchars($brand['image']); ?>" alt="<?php echo htmlspecialchars($brand['name']); ?>" class="category-image">
                            <?php else: ?>
                                <div class="category-icon">
                                    <i class="fas fa-tag"></i>
                                </div>
                            <?php endif; ?>
                            <div class="category-name"><?php echo htmlspecialchars($brand['name']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Trending Products -->
        <?php if (!empty($trending_products)): ?>
            <section class="section" data-aos="fade-up">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            <i class="fas fa-fire"></i>
                            المنتجات الرائجة
                        </h2>
                        <p class="section-subtitle">اكتشف المنتجات الأكثر طلباً ورواجاً</p>
                    </div>
                    <a href="products.php" class="view-all-btn">
                        <span>عرض الكل</span>
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
                <div class="products-grid">
                    <?php foreach ($trending_products as $product): ?>
                        <div class="product-card" data-product-id="<?php echo $product['id']; ?>" data-aos="fade-up" data-aos-delay="100">
                            <div class="product-image-container">
                                <?php if ($product['images']): ?>
                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--bg-secondary);">
                                        <i class="fas fa-image" style="font-size: 3rem; color: var(--text-muted);"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="product-overlay">
                                    <button class="overlay-btn" title="عرض سريع">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="overlay-btn" title="أضف للمفضلة" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="overlay-btn" title="أضف للمقارنة" onclick="toggleComparison(<?php echo $product['id']; ?>)">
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
                                    <span class="rating-text">(<?php echo rand(50, 300); ?> تقييم)</span>
                                </div>
                                <div class="product-price">
                                    <span class="current-price"><?php echo number_format($product['price'], 2); ?> ريال</span>
                                </div>
                                <form method="post" action="add_to_cart.php" class="d-inline">
                                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                                    <button type="submit" class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i>
                                        <span>أضف للسلة</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Newsletter -->
        <section class="newsletter-section" data-aos="fade-up">
            <div class="newsletter-content">
                <h2 class="newsletter-title">اشترك في النشرة الإخبارية</h2>
                <p class="newsletter-subtitle">احصل على أحدث العروض والمنتجات الجديدة مباشرة في بريدك الإلكتروني</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" class="newsletter-input" placeholder="أدخل بريدك الإلكتروني" required>
                    <button type="submit" class="newsletter-btn">
                        <i class="fas fa-paper-plane"></i>
                        اشتراك
                    </button>
                </form>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>باي زون</h3>
                    <p>متجرك الإلكتروني المتميز الذي يوفر أفضل المنتجات بأعلى جودة وأفضل الأسعار. نحن نسعى لتقديم تجربة تسوق استثنائية لعملائنا الكرام.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <a href="index.php">الرئيسية</a>
                    <a href="products.php">المنتجات</a>
                    <a href="deals.php">العروض</a>
                    <a href="brands.php">العلامات التجارية</a>
                    <a href="about.php">من نحن</a>
                    <a href="contact.php">اتصل بنا</a>
                    <a href="privacy.php">سياسة الخصوصية</a>
                    <a href="terms.php">الشروط والأحكام</a>
                </div>
                <div class="footer-section">
                    <h3>خدمة العملاء</h3>
                    <a href="help.php">مركز المساعدة</a>
                    <a href="shipping.php">معلومات الشحن</a>
                    <a href="returns.php">الإرجاع والاستبدال</a>
                    <a href="warranty.php">الضمان</a>
                    <a href="faq.php">الأسئلة الشائعة</a>
                    <a href="track-order.php">تتبع الطلب</a>
                </div>
                <div class="footer-section">
                    <h3>تواصل معنا</h3>
                                          <p><i class="fas fa-map-marker-alt"></i> المنوفية، جمهورية مصر العربية</p>
                                            <p><i class="fas fa-phone"></i> +20 100 383 1471</p>
                    <p><i class="fas fa-envelope"></i> info@buyzone.com</p>
                    <p><i class="fas fa-clock"></i> الأحد - الخميس: 9:00 ص - 10:00 م</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> باي زون. جميع الحقوق محفوظة. | تصميم وتطوير بواسطة فريق باي زون</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out-cubic',
            once: true,
            offset: 100
        });

        // Scroll to top functionality
        const scrollTopBtn = document.getElementById('scrollTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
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
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<span class="loading"></span> جاري الاشتراك...';
            btn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                alert('تم الاشتراك بنجاح! سنرسل لك أحدث العروض والمنتجات.');
                btn.innerHTML = originalHTML;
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
            const now = new Date().getTime();
            const endOfDay = new Date();
            endOfDay.setHours(23, 59, 59, 999);
            const distance = endOfDay.getTime() - now;

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const hoursEl = document.getElementById('hours');
            const minutesEl = document.getElementById('minutes');
            const secondsEl = document.getElementById('seconds');

            if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
            if (minutesEl) minutesEl.textContent = minutes.toString().padStart(2, '0');
            if (secondsEl) secondsEl.textContent = seconds.toString().padStart(2, '0');

            if (distance < 0) {
                if (hoursEl) hoursEl.textContent = '00';
                if (minutesEl) minutesEl.textContent = '00';
                if (secondsEl) secondsEl.textContent = '00';
            }
        }

        // Update timer every second
        setInterval(updateDealsTimer, 1000);
        updateDealsTimer();

        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        let comparison = JSON.parse(localStorage.getItem('comparison')) || [];

        function updateCartBadge() {
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = cart.length;
                cartBadge.style.display = cart.length > 0 ? 'flex' : 'none';
            }
        }

        function updateWishlistBadge() {
            const wishlistBadge = document.querySelector('.wishlist-badge');
            if (wishlistBadge) {
                wishlistBadge.textContent = wishlist.length;
                wishlistBadge.style.display = wishlist.length > 0 ? 'flex' : 'none';
            }
        }

        function updateComparisonBadge() {
            const comparisonBadge = document.querySelector('.comparison-badge');
            if (comparisonBadge) {
                comparisonBadge.textContent = comparison.length;
                comparisonBadge.style.display = comparison.length > 0 ? 'flex' : 'none';
            }
        }

  
        function toggleWishlist(productId) {
            const index = wishlist.indexOf(productId);
            if (index > -1) {
                wishlist.splice(index, 1);
                showNotification('تم إزالة المنتج من المفضلة', 'info');
            } else {
                wishlist.push(productId);
                showNotification('تم إضافة المنتج إلى المفضلة!', 'success');
            }
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            updateWishlistBadge();
        }

        function toggleComparison(productId) {
            const index = comparison.indexOf(productId);
            if (index > -1) {
                comparison.splice(index, 1);
                showNotification('تم إزالة المنتج من المقارنة', 'info');
            } else {
                if (comparison.length >= 4) {
                    showNotification('يمكنك مقارنة 4 منتجات كحد أقصى', 'warning');
                    return;
                }
                comparison.push(productId);
                showNotification('تم إضافة المنتج للمقارنة!', 'success');
            }
            localStorage.setItem('comparison', JSON.stringify(comparison));
            updateComparisonBadge();
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;

            // Add notification styles
            notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            background: ${type === 'success' ? '#10b981' : type === 'warning' ? '#f59e0b' : '#3b82f6'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Initialize badges
        updateCartBadge();
        updateWishlistBadge();
        updateComparisonBadge();

        // Add loading states to buttons
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('add-to-cart-btn') || e.target.closest('.add-to-cart-btn')) {
                const btn = e.target.classList.contains('add-to-cart-btn') ? e.target : e.target.closest('.add-to-cart-btn');
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<span class="loading"></span> جاري الإضافة...';
                btn.disabled = true;

                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                }, 1000);
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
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
                // You can implement dropdown functionality here
            });
        }

        // Lazy loading for images
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));

        // Performance optimization: Debounce scroll events
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Optimized scroll handler
        const optimizedScrollHandler = debounce(() => {
            if (window.scrollY > 500) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        }, 10);

        window.addEventListener('scroll', optimizedScrollHandler);

        // Add to window for global access
        window.toggleWishlist = toggleWishlist;
        window.toggleComparison = toggleComparison;
    </script>
    <script src="./js/cart-toast.js"></script>
    <script>
        // إظهار رسائل النجاح والخطأ
        <?php if (isset($_SESSION['cart_success'])): ?>
            showCartToast('<?php echo addslashes($_SESSION['cart_success']); ?>', 'success');
            <?php unset($_SESSION['cart_success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['cart_error'])): ?>
            showCartToast('<?php echo addslashes($_SESSION['cart_error']); ?>', 'error');
            <?php unset($_SESSION['cart_error']); ?>
        <?php endif; ?>
    </script>
</body>

</html>