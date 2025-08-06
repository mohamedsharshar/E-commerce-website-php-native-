<?php
// Handle form submission
$message_sent = false;
$error_message = '';

if ($_POST) {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'جميع الحقول مطلوبة';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'البريد الإلكتروني غير صحيح';
    } else {
        // Here you would typically send the email or save to database
        // For demo purposes, we'll just set success flag
        $message_sent = true;
    }
}

require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - BuyZone</title>
    <link rel="stylesheet" href="contact.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./css/contact.css">
</head>
<body>
    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-content" data-aos="fade-up">
                    <div class="hero-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h1 class="hero-title">اتصل بنا</h1>
                    <p class="hero-subtitle">نحن هنا لخدمتك! تواصل معنا لأي استفسار أو اقتراح</p>
                </div>
            </div>
            <div class="hero-decoration">
                <div class="decoration-circle decoration-circle-1"></div>
                <div class="decoration-circle decoration-circle-2"></div>
                <div class="decoration-circle decoration-circle-3"></div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section">
            <div class="container">
                <div class="contact-wrapper">
                    <!-- Contact Form -->
                    <div class="contact-form-container" data-aos="fade-up" data-aos-delay="200">
                        <div class="form-header">
                            <h2 class="form-title">
                                <i class="fas fa-paper-plane"></i>
                                أرسل لنا رسالة
                            </h2>
                            <p class="form-subtitle">سنقوم بالرد عليك في أسرع وقت ممكن</p>
                        </div>

                        <?php if ($message_sent): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <span>تم إرسال رسالتك بنجاح! سنقوم بالرد عليك قريباً</span>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_message): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span><?php echo $error_message; ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="post" class="contact-form" id="contactForm">
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user"></i>
                                    الاسم الكامل
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    class="form-control" 
                                    placeholder="أدخل اسمك الكامل"
                                    value="<?php echo $name ?? ''; ?>"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    البريد الإلكتروني
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-control" 
                                    placeholder="أدخل بريدك الإلكتروني"
                                    value="<?php echo $email ?? ''; ?>"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    الموضوع
                                </label>
                                <select id="subject" name="subject" class="form-control" required>
                                    <option value="">اختر الموضوع</option>
                                    <option value="استفسار عام" <?php echo (isset($subject) && $subject === 'استفسار عام') ? 'selected' : ''; ?>>استفسار عام</option>
                                    <option value="شكوى" <?php echo (isset($subject) && $subject === 'شكوى') ? 'selected' : ''; ?>>شكوى</option>
                                    <option value="اقتراح" <?php echo (isset($subject) && $subject === 'اقتراح') ? 'selected' : ''; ?>>اقتراح</option>
                                    <option value="دعم فني" <?php echo (isset($subject) && $subject === 'دعم فني') ? 'selected' : ''; ?>>دعم فني</option>
                                    <option value="طلب شراكة" <?php echo (isset($subject) && $subject === 'طلب شراكة') ? 'selected' : ''; ?>>طلب شراكة</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment-alt"></i>
                                    الرسالة
                                </label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    class="form-control" 
                                    placeholder="اكتب رسالتك هنا..."
                                    rows="6"
                                    required
                                ><?php echo $message ?? ''; ?></textarea>
                            </div>

                            <button type="submit" class="submit-btn" id="submitBtn">
                                <span class="btn-text">إرسال الرسالة</span>
                                <span class="btn-icon"><i class="fas fa-paper-plane"></i></span>
                                <div class="loading-spinner"></div>
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="contact-info-container" data-aos="fade-up" data-aos-delay="400">
                        <div class="info-header">
                            <h2 class="info-title">
                                <i class="fas fa-map-marker-alt"></i>
                                معلومات التواصل
                            </h2>
                            <p class="info-subtitle">يمكنك التواصل معنا من خلال الطرق التالية</p>
                        </div>

                        <div class="contact-info">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="info-content">
                                    <h3>العنوان</h3>
                                    <p>الرياض، المملكة العربية السعودية<br>
                                    شارع الملك فهد، حي العليا</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info-content">
                                    <h3>الهاتف</h3>
                                    <p>+966 50 123 4567<br>
                                    +966 11 234 5678</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="info-content">
                                    <h3>البريد الإلكتروني</h3>
                                    <p>info@buyzone.com<br>
                                    support@buyzone.com</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="info-content">
                                    <h3>ساعات العمل</h3>
                                    <p>السبت - الخميس: 9:00 ص - 6:00 م<br>
                                    الجمعة: مغلق</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="social-media">
                            <h3 class="social-title">تابعنا على</h3>
                            <div class="social-links">
                                <a href="#" class="social-link" data-platform="facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-link" data-platform="twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="social-link" data-platform="instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="social-link" data-platform="linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="social-link" data-platform="whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <h2 class="section-title">
                        <i class="fas fa-question-circle"></i>
                        الأسئلة الشائعة
                    </h2>
                    <p class="section-subtitle">إجابات على أكثر الأسئلة شيوعاً</p>
                </div>

                <div class="faq-list" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>كيف يمكنني تتبع طلبي؟</h3>
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="faq-answer">
                            <p>يمكنك تتبع طلبك من خلال الدخول إلى حسابك والذهاب إلى قسم "طلباتي" أو باستخدام رقم الطلب المرسل إليك عبر البريد الإلكتروني.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>ما هي طرق الدفع المتاحة؟</h3>
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="faq-answer">
                            <p>نقبل جميع البطاقات الائتمانية (فيزا، ماستركارد، أمريكان إكسبريس) والدفع عند الاستلام والتحويل البنكي.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>كم تستغرق عملية التوصيل؟</h3>
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="faq-answer">
                            <p>عادة ما يتم التوصيل خلال 1-3 أيام عمل داخل الرياض، و3-7 أيام عمل للمناطق الأخرى في المملكة.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>هل يمكنني إرجاع أو استبدال المنتج؟</h3>
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="faq-answer">
                            <p>نعم، يمكنك إرجاع أو استبدال المنتج خلال 14 يوم من تاريخ الاستلام بشرط أن يكون المنتج في حالته الأصلية.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="./js/contact.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html>

<?php
require_once 'includes/footer.php';
?>