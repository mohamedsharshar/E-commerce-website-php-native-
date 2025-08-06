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

$token = $_GET['token'] ?? '';
$valid = false;
$user_id = null;
$message = '';
$messageType = '';

// التحقق من صحة التوكن
if ($token) {
    try {
        $stmt = $conn->prepare('SELECT user_id, expires_at FROM reset_tokens WHERE token = ? AND used = 0 LIMIT 1');
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row && strtotime($row['expires_at']) > time()) {
            $valid = true;
            $user_id = $row['user_id'];
        } else {
            $message = 'الرابط غير صالح أو منتهي الصلاحية.';
            $messageType = 'error';
        }
    } catch (Exception $e) {
        $message = 'حدث خطأ أثناء التحقق من الرابط.';
        $messageType = 'error';
    }
} else {
    $message = 'رابط غير صالح.';
    $messageType = 'error';
}

// معالجة النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $submittedToken = $_POST['token'] ?? '';
    
    // التحقق من CSRF
    if ($submittedToken !== $token) {
        $message = 'طلب غير صالح.';
        $messageType = 'error';
    } elseif (strlen($password) < 8) {
        $message = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.';
        $messageType = 'error';
    } elseif ($password !== $confirmPassword) {
        $message = 'كلمات المرور غير متطابقة.';
        $messageType = 'error';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $message = 'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص.';
        $messageType = 'error';
    } else {
        try {
            $conn->begin_transaction();
            
            // تشفير كلمة المرور
            $hashedPassword = password_hash($password, PASSWORD_ARGON2ID, [
                'memory_cost' => 65536,
                'time_cost' => 4,
                'threads' => 3,
            ]);
            
            // تحديث كلمة المرور
            $updateStmt = $conn->prepare('UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?');
            $updateStmt->bind_param('si', $hashedPassword, $user_id);
            $updateResult = $updateStmt->execute();
            
            // تمييز التوكن كمستخدم
            $tokenStmt = $conn->prepare('UPDATE reset_tokens SET used = 1, used_at = NOW() WHERE token = ?');
            $tokenStmt->bind_param('s', $token);
            $tokenResult = $tokenStmt->execute();
            
            if ($updateResult && $tokenResult) {
                $conn->commit();
                $message = 'تم تعيين كلمة المرور بنجاح! سيتم توجيهك لصفحة تسجيل الدخول.';
                $messageType = 'success';
                $valid = false; // إخفاء النموذج
                
                // إعادة التوجيه بعد 3 ثواني
                header("Refresh: 3; url=login.php");
            } else {
                throw new Exception('فشل في تحديث كلمة المرور');
            }
        } catch (Exception $e) {
            $conn->rollback();
            $message = 'حدث خطأ أثناء تعيين كلمة المرور. حاول مرة أخرى.';
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>إعادة تعيين كلمة المرور - نظام إدارة المستخدمين</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" as="style">
    
    <!-- Stylesheets -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Security headers -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com; script-src 'self' 'unsafe-inline';">
    <link rel="preload" href="./css/resete_password.css" as="style">
   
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

    <main class="reset-container">
        <div class="reset-card">
            <!-- Header -->
            <header class="reset-header">
                <div class="logo">
                    <div class="logo-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <circle cx="12" cy="16" r="1"></circle>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="reset-title">إعادة تعيين كلمة المرور</h1>
                <p class="reset-subtitle">أدخل كلمة المرور الجديدة الآمنة الخاصة بك</p>
            </header>

            <!-- Messages -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                    <div class="alert-icon">
                        <?php if ($messageType === 'success'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20,6 9,17 4,12"></polyline>
                            </svg>
                        <?php else: ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <triangle points="7.86 2 16.14 2 22 13.86 22 22.14 16.14 22 7.86 22 2 16.14 2 7.86"></triangle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <?php if ($valid): ?>
                <form class="reset-form" action="" method="POST" novalidate>
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div class="form-group">
                        <label class="form-label" for="password">
                            <span>كلمة المرور الجديدة</span>
                            <span class="required">*</span>
                        </label>
                        <div class="password-input-container">
                            <input 
                                type="password" 
                                class="form-control" 
                                name="password" 
                                id="password" 
                                placeholder="أدخل كلمة المرور الجديدة" 
                                required 
                                minlength="8"
                                autocomplete="new-password"
                                aria-describedby="password-help"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password')" aria-label="إظهار/إخفاء كلمة المرور">
                                <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        <div class="password-strength" id="password-strength"></div>
                        <small id="password-help" class="form-help">
                            كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل، حرف كبير وصغير، رقم، ورمز خاص
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">
                            <span>تأكيد كلمة المرور</span>
                            <span class="required">*</span>
                        </label>
                        <div class="password-input-container">
                            <input 
                                type="password" 
                                class="form-control" 
                                name="confirm_password" 
                                id="confirm_password" 
                                placeholder="أعد إدخال كلمة المرور" 
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')" aria-label="إظهار/إخفاء تأكيد كلمة المرور">
                                <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        <div class="password-match" id="password-match"></div>
                    </div>

                    <button type="submit" class="reset-btn" id="submit-btn" disabled>
                        <svg class="btn-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <circle cx="12" cy="16" r="1"></circle>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span>تعيين كلمة المرور</span>
                    </button>
                </form>
            <?php endif; ?>

            <!-- Footer -->
            <footer class="reset-footer">
                <p>
                    تذكر كلمة المرور؟ 
                    <a href="login.php" class="footer-link">تسجيل الدخول</a>
                </p>
            </footer>
        </div>
    </main>

    <script src="js/reset-password.js"></script>
</body>
</html>