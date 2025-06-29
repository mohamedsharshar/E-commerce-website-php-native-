<?php
// بيانات الدخول من Paymob
$api_key = "ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TVRBMU5UZzJOaXdpYm1GdFpTSTZJbWx1YVhScFlXd2lmUS5LVXFra2FmdTBrWU5VRDhWTFJVZ2s2TWlLNWp6QzU4bWxhcnFtdmcwd2xKTnp5Y3dCeXg2UU44NjJGZWtUZWlIczk4TWRDUE5GNVpGZ1hVY3Z0SG5jZw==";
$integration_id = 5166408;
$iframe_id = 934868;
$amount_cents = 10000; // السعر بالجنيه المصري × 100 (مثلاً 100.00 جنيه)


// ===== [1] احصل على التوكن =====
$auth_response = file_get_contents('https://accept.paymob.com/api/auth/tokens', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json",
        'content' => json_encode(['api_key' => $api_key])
    ]
]));

$auth = json_decode($auth_response, true);
$token = $auth['token'];


// ===== [2] إنشاء الطلب =====
$order_data = [
    "auth_token" => $token,
    "delivery_needed" => false,
    "amount_cents" => $amount_cents,
    "currency" => "EGP",
    "items" => []
];

$order_response = file_get_contents('https://accept.paymob.com/api/ecommerce/orders', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json",
        'content' => json_encode($order_data)
    ]
]));

$order = json_decode($order_response, true);
$order_id = $order['id'];


// ===== [3] الحصول على payment_token =====
$billing_data = [
    "apartment" => "803",
    "email" => "test@example.com",
    "floor" => "5",
    "first_name" => "Mohamed",
    "street" => "Fake Street",
    "building" => "1234",
    "phone_number" => "01000000000",
    "shipping_method" => "PKG",
    "postal_code" => "11311",
    "city" => "Cairo",
    "country" => "EG",
    "last_name" => "SharShar",
    "state" => "Cairo"
];

$payment_key_data = [
    "auth_token" => $token,
    "amount_cents" => $amount_cents,
    "expiration" => 3600,
    "order_id" => $order_id,
    "billing_data" => $billing_data,
    "currency" => "EGP",
    "integration_id" => $integration_id
];

$payment_key_response = file_get_contents('https://accept.paymob.com/api/acceptance/payment_keys', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json",
        'content' => json_encode($payment_key_data)
    ]
]));

$payment = json_decode($payment_key_response, true);
$payment_token = $payment['token'];


// ===== [4] توجيه المستخدم لصفحة الدفع =====
$redirect_url = "https://accept.paymob.com/api/acceptance/iframes/$iframe_id?payment_token=$payment_token";
header("Location: $redirect_url");
exit();
