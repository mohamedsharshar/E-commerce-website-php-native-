<?php
// بدء الجلسة مع إعدادات أمان محسنة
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

// الحصول على عنوان IP
$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>استرجاع كلمة المرور - نظام إدارة المستخدمين</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" as="style">
    
    <!-- Stylesheets -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/forgot-password.css">
    
    <!-- Security headers -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; script-src 'self' 'unsafe-inline';">
    <link rel="preload" href="./css/forgot-password.css">
</head>
<body>
    <!-- Background decorations -->
    <div class="background-decoration">
        <div class="decoration-circle decoration-circle-1"></div>
        <div class="decoration-circle decoration-circle-2"></div>
        <div class="decoration-circle decoration-circle-3"></div>
        <div class="decoration-wave decoration-wave-1"></div>
        <div class="decoration-wave decoration-wave-2"></div>
    </div>

    <main class="forgot-container">
        <div class="forgot-card">
            <!-- Header -->
            <header class="forgot-header">
                <div class="logo">
                    <div class="logo-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                </div>
                <h1 class="forgot-title">استرجاع كلمة المرور</h1>
                <p class="forgot-subtitle">أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة تعيين كلمة المرور</p>
            </header>

            <!-- Messages -->
            <?php if (isset($_SESSION['forgot_error'])): ?>
                <div class="alert alert-error" role="alert">
                    <div class="alert-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <span><?php echo htmlspecialchars($_SESSION['forgot_error']); unset($_SESSION['forgot_error']); ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['forgot_success'])): ?>
                <div class="alert alert-success" role="alert">
                    <div class="alert-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20,6 9,17 4,12"></polyline>
                        </svg>
                    </div>
                    <span><?php echo htmlspecialchars($_SESSION['forgot_success']); unset($_SESSION['forgot_success']); ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form class="forgot-form" action="forgot_password_process.php" method="POST" novalidate>
                <div class="form-group">
                    <label class="form-label" for="email">
                        <span>البريد الإلكتروني</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-container">
                        <input 
                            type="email" 
                            class="form-control" 
                            name="email" 
                            id="email" 
                            placeholder="أدخل بريدك الإلكتروني" 
                            required 
                            autocomplete="email"
                            aria-describedby="email-help"
                            autofocus
                        >
                        <div class="input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                    </div>
                    <small id="email-help" class="form-help">
                        سنرسل رابط إعادة تعيين كلمة المرور إلى هذا البريد الإلكتروني
                    </small>
                </div>

                <button type="submit" class="forgot-btn" id="submit-btn">
                    <svg class="btn-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span>إرسال رابط الاسترجاع</span>
                </button>
            </form>

            <!-- Footer -->
            <footer class="forgot-footer">
                <div class="footer-links">
                    <a href="login.php" class="footer-link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10,17 15,12 10,7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                        تسجيل الدخول
                    </a>
                    <a href="register.php" class="footer-link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                        إنشاء حساب جديد
                    </a>
                </div>
            </footer>
        </div>
    </main>

    <script src="js/forgot-password.js"></script>
</body>
</html>