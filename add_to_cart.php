<?php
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

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    $_SESSION['cart_error'] = 'يجب تسجيل الدخول أولاً لإضافة المنتجات للسلة';
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $return_to = $_POST['return_to'] ?? 'index.php';
    
    // التحقق من صحة البيانات
    if ($product_id <= 0) {
        $_SESSION['cart_error'] = 'معرف المنتج غير صحيح';
        header('Location: ' . $return_to);
        exit();
    }
    
    if ($quantity <= 0) {
        $quantity = 1;
    }
    
    // التحقق من وجود المنتج
    $product_query = "SELECT id, name, price, quantity as stock_quantity FROM products WHERE id = ?";
    $product_stmt = $conn->prepare($product_query);
    if ($product_stmt) {
        $product_stmt->bind_param("i", $product_id);
        $product_stmt->execute();
        $product_result = $product_stmt->get_result();
        $product = $product_result->fetch_assoc();
        $product_stmt->close();
        
        if (!$product) {
            $_SESSION['cart_error'] = 'المنتج غير موجود';
            header('Location: ' . $return_to);
            exit();
        }
        
        // التحقق من المخزون
        if ($product['stock_quantity'] < $quantity) {
            $_SESSION['cart_error'] = 'الكمية المطلوبة غير متوفرة في المخزون';
            header('Location: ' . $return_to);
            exit();
        }
        
        // التحقق من وجود المنتج في السلة
        $cart_query = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
        $cart_stmt = $conn->prepare($cart_query);
        if ($cart_stmt) {
            $cart_stmt->bind_param("ii", $user_id, $product_id);
            $cart_stmt->execute();
            $cart_result = $cart_stmt->get_result();
            $existing_item = $cart_result->fetch_assoc();
            $cart_stmt->close();
            
            if ($existing_item) {
                // تحديث الكمية إذا كان المنتج موجود بالفعل
                $new_quantity = $existing_item['quantity'] + $quantity;
                
                // التحقق من المخزون مرة أخرى
                if ($product['stock_quantity'] < $new_quantity) {
                    $_SESSION['cart_error'] = 'الكمية الإجمالية تتجاوز المخزون المتاح';
                    header('Location: ' . $return_to);
                    exit();
                }
                
                $update_query = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_query);
                if ($update_stmt) {
                    $update_stmt->bind_param("ii", $new_quantity, $existing_item['id']);
                    if ($update_stmt->execute()) {
                        $_SESSION['cart_success'] = 'تم تحديث كمية المنتج في السلة بنجاح';
                    } else {
                        $_SESSION['cart_error'] = 'خطأ في تحديث السلة';
                    }
                    $update_stmt->close();
                }
            } else {
                // إضافة منتج جديد للسلة
                $insert_query = "INSERT INTO cart (user_id, product_id, quantity, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())";
                $insert_stmt = $conn->prepare($insert_query);
                if ($insert_stmt) {
                    $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);
                    if ($insert_stmt->execute()) {
                        $_SESSION['cart_success'] = 'تم إضافة المنتج للسلة بنجاح';
                    } else {
                        $_SESSION['cart_error'] = 'خطأ في إضافة المنتج للسلة';
                    }
                    $insert_stmt->close();
                }
            }
        }
    }
    
    header('Location: ' . $return_to);
    exit();
} else {
    header('Location: index.php');
    exit();
}
?>
