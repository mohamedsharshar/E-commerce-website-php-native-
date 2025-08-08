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
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

// التحقق من الاتصال بقاعدة البيانات
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];

// جلب بيانات المستخدم من قاعدة البيانات
$user = null;
$sql = "SELECT name, email, phone, avatar, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    if (!$user) {
        $error_message = 'لم يتم العثور على بيانات المستخدم';
    }
} else {
    $error_message = 'خطأ في جلب بيانات المستخدم: ' . $conn->error;
}

// التحقق من وجود خطأ قبل عرض الصفحة
if (isset($error_message)) {
    echo "<div class='error-message'>$error_message</div>";
    exit;
}

$avatar_url = !empty($user['avatar']) ? 'uploads/avatars/' . $user['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['name']) . '&background=667eea&color=fff&size=128&rounded=true';

// Fetch products for the profile page
$products = [];
$stmt = $conn->prepare('SELECT id, name, price, images, description FROM products ORDER BY id DESC LIMIT 8');
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي - باي زون</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/profile.css">
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/toast.css">
    <style>
        input::placeholder{
            color:#fff;
        }
        body {
            background: var(--primary-gradient);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
    <?php else: ?>
        <!-- Background Decoration -->
        <div class="background-decoration">
            <div class="decoration-circle decoration-circle-1"></div>
            <div class="decoration-circle decoration-circle-2"></div>
            <div class="decoration-circle decoration-circle-3"></div>
            <div class="decoration-circle decoration-circle-4"></div>
        </div>

        <div class="profile-layout">
            <!-- Sidebar -->
            <aside class="sidebar">
                <div class="sidebar-header">
                    <div class="avatar-container">
                        <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="Avatar" class="avatar-big" id="avatarPreview">
                        <div class="avatar-overlay">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <div class="user-info">
                        <h3 class="user-name"><?php echo htmlspecialchars($user['name']); ?></h3>
                        <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                        <div class="user-since">
                            <i class="fas fa-calendar-alt"></i>
                            عضو منذ <?php echo date('Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                </div>
                
                <nav class="sidebar-nav">
                    <ul class="side-menu">
                        <li class="active">
                            <a href="#profile" data-tab="profile">
                                <i class="fas fa-user"></i>
                                <span>حسابي</span>
                            </a>
                        </li>
                        <li>
                            <a href="#orders" data-tab="orders">
                                <i class="fas fa-shopping-bag"></i>
                                <span>طلباتي</span>
                            </a>
                        </li>
                        <li>
                            <a href="#wishlist" data-tab="wishlist">
                                <i class="fas fa-heart"></i>
                                <span>المفضلة</span>
                            </a>
                        </li>
                        <li>
                            <a href="#addresses" data-tab="addresses">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>العناوين</span>
                            </a>
                        </li>
                        <li>
                            <a href="#security" data-tab="security">
                                <i class="fas fa-shield-alt"></i>
                                <span>الأمان</span>
                            </a>
                        </li>
                        <li>
                            <a href="#notifications" data-tab="notifications">
                                <i class="fas fa-bell"></i>
                                <span>الإشعارات</span>
                            </a>
                        </li>
                        <li>
                            <a href="#products" data-tab="products">
                                <i class="fas fa-box-open"></i>
                                <span>المنتجات</span>
                            </a>
                        </li>
                        <li>
                            <a href="index.php" class="home-link">
                                <i class="fas fa-home"></i>
                                <span>الرئيسية</span>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="logout.php" class="logout-link">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>تسجيل الخروج</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                <!-- Profile Tab -->
                <div class="tab-content active" id="profile">
                    <div class="content-header">
                        <h1 class="page-title">
                            <i class="fas fa-user"></i>
                            معلومات الحساب الشخصية
                        </h1>
                        <p class="page-subtitle">قم بتحديث معلوماتك الشخصية وبيانات التواصل لتسهيل عملية التسوق</p>
                    </div>

                    <!-- Alert Messages -->
                    <div id="alert-container">
                        <?php if (isset($_SESSION['profile_error'])): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['profile_error']); unset($_SESSION['profile_error']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['profile_success'])): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['profile_success']); unset($_SESSION['profile_success']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="profile-card">
                        <form action="profile_update.php" method="POST" enctype="multipart/form-data" class="profile-form" id="profileForm">
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-user-edit"></i>
                                    المعلومات الأساسية
                                </h3>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user"></i>
                                            الاسم الكامل
                                        </label>
                                        <input type="text" name="name" id="name" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" 
                                               placeholder="أدخل اسمك الكامل" required>
                                        <div class="error-message" id="name-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope"></i>
                                            البريد الإلكتروني
                                        </label>
                                        <input type="email" name="email" id="email" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                                               placeholder="example@domain.com" required>
                                        <div class="error-message" id="email-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone"></i>
                                            رقم الجوال
                                        </label>
                                        <input type="tel" name="phone" id="phone" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                               placeholder="+20 10 XXX XXXX">
                                        <div class="error-message" id="phone-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="birthdate" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            تاريخ الميلاد
                                        </label>
                                        <input type="date" name="birthdate" id="birthdate" class="form-control">
                                        <div class="error-message" id="birthdate-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="gender" class="form-label">
                                            <i class="fas fa-venus-mars"></i>
                                            الجنس
                                        </label>
                                        <select name="gender" id="gender" class="form-control">
                                            <option value="">اختر الجنس</option>
                                            <option value="male">ذكر</option>
                                            <option value="female">أنثى</option>
                                        </select>
                                        <div class="error-message" id="gender-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="nationality" class="form-label">
                                            <i class="fas fa-flag"></i>
                                            الجنسية
                                        </label>
                                        <input type="text" name="nationality" id="nationality" class="form-control" 
                                               placeholder="أدخل جنسيتك">
                                        <div class="error-message" id="nationality-error"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-image"></i>
                                    الصورة الشخصية
                                </h3>
                                
                                <div class="avatar-upload-section">
                                    <div class="current-avatar">
                                        <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="Current Avatar" id="currentAvatar">
                                    </div>
                                    <div class="upload-controls">
                                        <input type="file" name="avatar" id="avatar" accept="image/*" class="file-input">
                                        <label for="avatar" class="upload-btn">
                                            <i class="fas fa-upload"></i>
                                            اختر صورة جديدة
                                        </label>
                                        <p class="upload-hint">الحد الأقصى: 2MB | الأنواع المدعومة: JPG, PNG, GIF</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="updateBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-save"></i>
                                        تحديث الحساب
                                    </span>
                                    <div class="loading-spinner"></div>
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i>
                                    إعادة تعيين
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security Tab -->
                <div class="tab-content" id="security">
                    <div class="content-header">
                        <h1 class="page-title">
                            <i class="fas fa-shield-alt"></i>
                            إعدادات الأمان
                        </h1>
                        <p class="page-subtitle">قم بتحديث كلمة المرور وإعدادات الأمان</p>
                    </div>

                    <div class="profile-card">
                        <form action="update_password.php" method="POST" class="security-form" id="securityForm">
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-key"></i>
                                    تغيير كلمة المرور
                                </h3>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="current_password" class="form-label">
                                            <i class="fas fa-lock"></i>
                                            كلمة المرور الحالية
                                        </label>
                                        <div class="password-input-container">
                                            <input type="password" name="current_password" id="current_password" class="form-control" 
                                                   placeholder="أدخل كلمة المرور الحالية" required>
                                            <button type="button" class="password-toggle" onclick="togglePassword('current_password')">
                                                <i class="fas fa-eye" id="current_password-eye"></i>
                                            </button>
                                        </div>
                                        <div class="error-message" id="current_password-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="new_password" class="form-label">
                                            <i class="fas fa-lock"></i>
                                            كلمة المرور الجديدة
                                        </label>
                                        <div class="password-input-container">
                                            <input type="password" name="new_password" id="new_password" class="form-control" 
                                                   placeholder="أدخل كلمة مرور جديدة" required>
                                            <button type="button" class="password-toggle" onclick="togglePassword('new_password')">
                                                <i class="fas fa-eye" id="new_password-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-strength" id="password-strength"></div>
                                        <div class="error-message" id="new_password-error"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="confirm_new_password" class="form-label">
                                            <i class="fas fa-lock"></i>
                                            تأكيد كلمة المرور الجديدة
                                        </label>
                                        <div class="password-input-container">
                                            <input type="password" name="confirm_new_password" id="confirm_new_password" class="form-control" 
                                                   placeholder="أعد إدخال كلمة المرور الجديدة" required>
                                            <button type="button" class="password-toggle" onclick="togglePassword('confirm_new_password')">
                                                <i class="fas fa-eye" id="confirm_new_password-eye"></i>
                                            </button>
                                        </div>
                                        <div class="error-message" id="confirm_new_password-error"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-shield-alt"></i>
                                    تحديث كلمة المرور
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Orders Tab -->
                <div class="tab-content" id="orders">
                    <div class="content-header">
                        <h1 class="page-title">
                            <i class="fas fa-shopping-bag"></i>
                            طلباتي
                        </h1>
                        <p class="page-subtitle">تتبع طلباتك السابقة والحالية</p>
                    </div>
                    <div class="profile-card">
                        <div class="empty-state">
                            <i class="fas fa-shopping-bag"></i>
                            <h3>لا توجد طلبات بعد</h3>
                            <p>ابدأ رحلتك التسوقية واستكشف منتجاتنا المتنوعة</p>
                            <a href="products.php" class="btn btn-primary">تسوق الآن</a>
                        </div>
                    </div>
                </div>

                <!-- Wishlist Tab -->
                <div class="tab-content" id="wishlist">
                    <div class="content-header">
                        <h1 class="page-title">
                            <i class="fas fa-heart"></i>
                            المفضلة
                        </h1>
                        <p class="page-subtitle">المنتجات المحفوظة في المفضلة</p>
                    </div>
                    <div class="profile-card">
                        <div class="empty-state">
                            <i class="fas fa-heart"></i>
                            <h3>لا توجد منتجات في المفضلة</h3>
                            <p>احفظ المنتجات التي تهمك في المفضلة</p>
                            <a href="products.php" class="btn btn-primary">استكشف المنتجات</a>
                        </div>
                    </div>
                </div>

                <!-- Addresses Tab -->
                <div class="tab-content" id="addresses">
                    <div class="content-header">
                        <h1 class="page-title">
                            <i class="fas fa-map-marker-alt"></i>
                            العناوين
                        </h1>
                        <p class="page-subtitle">إدارة عناوين الشحن والفوترة</p>
                    </div>
                    <div class="profile-card">
                        <div class="empty-state">
                            <i class="fas fa-map-marker-alt"></i>
                            <h3>لا توجد عناوين محفوظة</h3>
                            <p>أضف عناوين الشحن لتسهيل عملية الطلب</p>
                            <button class="btn btn-primary">إضافة عنوان جديد</button>
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="notifications">
                    <div class="content-header">
                        <h1 class="page-title">
                            <i class="fas fa-bell"></i>
                            إعدادات الإشعارات
                        </h1>
                        <p class="page-subtitle">تحكم في الإشعارات التي تتلقاها</p>
                    </div>
                    <div class="profile-card">
                        <div class="notification-settings">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <h4>إشعارات العروض والخصومات</h4>
                                    <p>تلقي إشعارات حول العروض الخاصة والخصومات</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="setting-item">
                                <div class="setting-info">
                                    <h4>إشعارات المنتجات الجديدة</h4>
                                    <p>تلقي إشعارات عند إضافة منتجات جديدة</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="setting-item">
                                <div class="setting-info">
                                    <h4>إشعارات حالة الطلب</h4>
                                    <p>تلقي إشعارات حول تحديثات طلباتك</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="setting-item">
                                <div class="setting-info">
                                    <h4>إشعارات البريد الإلكتروني</h4>
                                    <p>تلقي إشعارات عبر البريد الإلكتروني</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                                 </div>

                 <!-- Products Tab -->
                 <div class="tab-content" id="products">
                     <div class="content-header">
                         <h1 class="page-title">
                             <i class="fas fa-box-open"></i>
                             المنتجات المميزة
                         </h1>
                         <p class="page-subtitle">اكتشف أحدث المنتجات وأضفها إلى سلة التسوق</p>
                     </div>
                     <div class="profile-card">
                         <div class="products-grid">
                             <?php foreach ($products as $product): ?>
                                 <div class="product-card">
                                     <div class="product-image-container">
                                         <?php if ($product['images']): ?>
                                             <img src="./admin/uploads/products/<?php echo htmlspecialchars($product['images']); ?>"
                                                  alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                  class="product-image">
                                         <?php else: ?>
                                             <div class="no-image">
                                                 <i class="fas fa-image"></i>
                                                 <span>لا توجد صورة</span>
                                             </div>
                                         <?php endif; ?>
                                         
                                         <div class="product-overlay">
                                             <button class="overlay-btn quick-view" title="عرض سريع">
                                                 <i class="fas fa-eye"></i>
                                             </button>
                                             <button class="overlay-btn wishlist-btn" title="أضف للمفضلة">
                                                 <i class="far fa-heart"></i>
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="product-info">
                                         <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                         <div class="product-price"><?php echo number_format($product['price'], 2); ?> جنيه</div>
                                         <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                         
                                         <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                                             <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                             <input type="hidden" name="quantity" value="1">
                                             <input type="hidden" name="return_to" value="profile.php">
                                             <button type="submit" class="btn btn-primary add-to-cart-btn">
                                                 <i class="fas fa-shopping-cart"></i>
                                                 أضف للسلة
                                             </button>
                                         </form>
                                     </div>
                                 </div>
                             <?php endforeach; ?>
                         </div>
                     </div>
                 </div>
             </main>
     <?php endif; ?>

    <script src="./js/profile.js"></script>
    <script src="./js/cart-toast.js"></script>
    <script>
        // التحقق من تحميل JavaScript
        console.log('تم تحميل ملف JavaScript بنجاح');
        
        // التأكد من ظهور المحتوى الرئيسي
        document.addEventListener('DOMContentLoaded', function() {
            const mainContent = document.querySelector('.main-content');
            const firstTab = document.querySelector('.tab-content');
            
            if (mainContent) {
                console.log('Main content found');
                mainContent.style.display = 'block';
            }
            
            if (firstTab) {
                console.log('First tab found');
                firstTab.classList.add('active');
            }
        });

        // Show cart toast notifications
        <?php if (isset($_SESSION['cart_success'])): ?>
            showCartToast('<?php echo htmlspecialchars($_SESSION['cart_success']); ?>', 'success');
            <?php unset($_SESSION['cart_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['cart_error'])): ?>
            showCartToast('<?php echo htmlspecialchars($_SESSION['cart_error']); ?>', 'error');
            <?php unset($_SESSION['cart_error']); ?>
        <?php endif; ?>
    </script>
</body>
</html>