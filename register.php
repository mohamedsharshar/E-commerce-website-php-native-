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
?>

<?php if (isset($_SESSION['register_error'])): ?>
<div class="alert alert-danger">
    <?php
    echo $_SESSION['register_error'];
    unset($_SESSION['register_error']);
    ?>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['register_success'])): ?>
<div class="alert alert-success">
    <?php
    echo $_SESSION['register_success'];
    unset($_SESSION['register_success']);
    ?>
</div>
<?php endif; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إنشاء حساب جديد - منصة باي زون</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="./css/register.css">
</head>

<body>
<!-- Background Decoration -->
<div class="background-decoration">
    <div class="decoration-circle decoration-circle-1"></div>
    <div class="decoration-circle decoration-circle-2"></div>
    <div class="decoration-circle decoration-circle-3"></div>
    <div class="decoration-circle decoration-circle-4"></div>
</div>

<div class="register-container">
    <!-- Registration Card -->
    <div class="register-card">
        <!-- Header -->
        <div class="register-header">
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1 class="brand-name">باي زون </h1>
            </div>
            <h2 class="register-title">إنشاء حساب جديد</h2>
            <p class="register-subtitle">سجل دخولك للوصول إلى حسابك</p>
        </div>

        <!-- Alert Messages -->
        <div id="alert-container">
            <?php if (isset($_SESSION['register_error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['register_error']);
                    unset($_SESSION['register_error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['register_success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['register_success']);
                    unset($_SESSION['register_success']); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Registration Form -->
        <form id="registerForm" class="register-form" action="register_process_fixed.php" method="POST" novalidate>
            <div class="form-group">
                <label for="name" class="form-label">
                    <i class="fas fa-user"></i> الاسم الكامل
                </label>
                <input type="text" id="name" name="name" class="form-control"
                    placeholder="أدخل اسمك الكامل"
                    value="<?php echo isset($_SESSION['form_data']['name']) ? htmlspecialchars($_SESSION['form_data']['name']) : ''; ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i> البريد الإلكتروني
                </label>
                <input type="email" id="email" name="email" class="form-control"
                    placeholder="example@domain.com"
                    value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">
                    <i class="fas fa-phone"></i> رقم الهاتف (اختياري)
                </label>
                <input type="tel" id="phone" name="phone" class="form-control"
                    placeholder="+20 10 XXX XXXX"
                    pattern="^(\+20|0)?(10|11|12|15)[0-9]{8}$"
                    title="أدخل رقم هاتف مصري صحيح (مثال: 01012345678 أو +201012345678)"
                    value="<?php echo isset($_SESSION['form_data']['phone']) ? htmlspecialchars($_SESSION['form_data']['phone']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i> كلمة المرور
                </label>
                <div class="password-input-container">
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="أدخل كلمة مرور قوية" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye" id="password-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password" class="form-label">
                    <i class="fas fa-lock"></i> تأكيد كلمة المرور
                </label>
                <div class="password-input-container">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                        placeholder="أعد إدخال كلمة المرور" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                        <i class="fas fa-eye" id="confirm_password-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" id="terms" name="terms" required>
                    <span class="checkmark"></span>
                    أوافق على <a href="terms.php" class="register-link" target="_blank">الشروط والأحكام</a>
                </label>
            </div>

            <button type="submit" class="register-btn" id="registerBtn">
                <span class="btn-text">إنشاء الحساب</span>
                <i class="fas fa-arrow-left btn-icon"></i>
            </button>
        </form>
        <!-- Divider -->
        <div class="divider">
            <span>أو سجل باستخدام</span>
        </div>

        <!-- Social Registration -->
        <div class="social-register">
            <button type="button" class="social-btn google-btn" onclick="socialLogin('google')">
                <i class="fab fa-google"></i>
                التسجيل بحساب Google
            </button>
            <button type="button" class="social-btn facebook-btn" onclick="socialLogin('facebook')">
                <i class="fab fa-facebook-f"></i>
                التسجيل بحساب Facebook
            </button>
        </div>

        <!-- Footer -->
        <div class="register-footer">
            <p>لديك حساب بالفعل؟ <a href="login.php" class="register-link">تسجيل الدخول</a></p>
            <p><a href="forgot_password.php" class="register-link">نسيت كلمة المرور؟</a></p>
        </div>
    </div>

    <!-- Features Section -->
<div class="features-section">
    <h3 class="features-title">لماذا تختار باي زون؟</h3>
    <div class="features-list">
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="feature-content">
                <h4>تسوق سهل وسريع</h4>
                <p>تجربة تسوق سلسة بواجهة بسيطة وسهلة الاستخدام</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="feature-content">
                <h4>أفضل العروض والخصومات</h4>
                <p>استمتع بخصومات يومية وأسعار تنافسية على آلاف المنتجات</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-truck"></i>
            </div>
            <div class="feature-content">
                <h4>شحن سريع وآمن</h4>
                <p>نوصل طلباتك لأي مكان بسرعة وأمان</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-headset"></i>
            </div>
            <div class="feature-content">
                <h4>دعم فني 24/7</h4>
                <p>فريق دعم متواجد دائمًا لمساعدتك في أي وقت</p>
            </div>
        </div>
    </div>
</div>

</div>

<script src="./js/register.js"></script>

</body>

</html>
<?php
// Clear form data after displaying
if (isset($_SESSION['form_data'])) {
unset($_SESSION['form_data']);
}
?>