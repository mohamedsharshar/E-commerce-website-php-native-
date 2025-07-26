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
session_name('admin_session');
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

// بيانات الأسئلة الشائعة
$faqData = [
    [
        'id' => 1,
        'question' => 'كيف يمكنني إضافة منتج جديد؟',
        'answer' => 'يمكنك إضافة منتج جديد من خلال صفحة المنتجات ثم الضغط على زر "إضافة منتج جديد" وملء البيانات المطلوبة مثل اسم المنتج، الوصف، السعر، والصور.',
        'category' => 'المنتجات'
    ],
    [
        'id' => 2,
        'question' => 'كيف أعدل أو أحذف تصنيف؟',
        'answer' => 'من صفحة التصنيفات يمكنك الضغط على زر التعديل أو الحذف بجانب كل تصنيف. تأكد من عدم وجود منتجات مرتبطة بالتصنيف قبل حذفه.',
        'category' => 'التصنيفات'
    ],
    [
        'id' => 3,
        'question' => 'كيف أغير كلمة مرور الأدمن؟',
        'answer' => 'من صفحة إعدادات الأدمن يمكنك تعديل بيانات الأدمن وتغيير كلمة المرور. تأكد من استخدام كلمة مرور قوية تحتوي على أرقام وحروف.',
        'category' => 'الإعدادات'
    ],
    [
        'id' => 4,
        'question' => 'كيف أتابع الطلبات الجديدة؟',
        'answer' => 'من خلال صفحة الطلبات يمكنك مشاهدة جميع الطلبات الجديدة وحالتها، ويمكنك تحديث حالة الطلب من "قيد المراجعة" إلى "تم التأكيد" أو "تم الإلغاء".',
        'category' => 'الطلبات'
    ],
    [
        'id' => 5,
        'question' => 'كيف أتواصل مع الدعم الفني؟',
        'answer' => 'يمكنك التواصل مع الدعم الفني من خلال صفحة "تواصل معنا" في القائمة الجانبية، أو عبر البريد الإلكتروني أو الهاتف المتوفر في صفحة الاتصال.',
        'category' => 'الدعم'
    ],
    [
        'id' => 6,
        'question' => 'كيف أدير المستخدمين والصلاحيات؟',
        'answer' => 'من خلال قسم المستخدمين يمكنك إضافة مستخدمين جدد، تعديل صلاحياتهم، أو إلغاء تفعيل حساباتهم حسب الحاجة.',
        'category' => 'المستخدمين'
    ],
    [
        'id' => 7,
        'question' => 'كيف أعرض التقارير والإحصائيات؟',
        'answer' => 'من لوحة التحكم الرئيسية يمكنك مشاهدة ملخص سريع للإحصائيات، وللحصول على تقارير مفصلة انتقل إلى قسم التقارير.',
        'category' => 'التقارير'
    ],
    [
        'id' => 8,
        'question' => 'كيف أحدث إعدادات الموقع العامة؟',
        'answer' => 'من قسم الإعدادات العامة يمكنك تحديث معلومات الموقع، تغيير الشعار، تحديث معلومات الاتصال، وضبط إعدادات الدفع والشحن.',
        'category' => 'الإعدادات'
    ]
];

$categories = ['الكل', 'المنتجات', 'التصنيفات', 'الطلبات', 'المستخدمين', 'الإعدادات', 'الدعم', 'التقارير'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأسئلة الشائعة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
   <link rel="stylesheet" href="./css/faq.css">
   
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #4facfe;
            --warning-color: #43e97b;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --bg-primary: #f7fafc;
            --bg-secondary: #ffffff;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* Main Container */
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Page Title */
        .page-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .title-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 32px;
            box-shadow: var(--shadow-lg);
        }

        .main-title {
            font-size: 42px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 15px;
        }

        .title-description {
            font-size: 18px;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Search and Filter */
        .controls {
            background: var(--bg-secondary);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: var(--shadow-md);
        }

        .search-container {
            margin-bottom: 25px;
        }

        .search-label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .search-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 16px;
            font-family: 'Cairo', sans-serif;
            transition: all 0.3s ease;
            background: var(--bg-primary);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: var(--bg-secondary);
        }

        .categories-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .category-btn {
            padding: 12px 20px;
            border: 2px solid var(--border-color);
            background: var(--bg-secondary);
            color: var(--text-secondary);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Cairo', sans-serif;
        }

        .category-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .category-btn.active {
            background: var(--primary-gradient);
            color: white;
            border-color: transparent;
            box-shadow: var(--shadow-md);
        }

        /* FAQ Items */
        .faq-list {
            display: grid;
            gap: 20px;
        }

        .faq-item {
            background: var(--bg-secondary);
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .faq-question {
            padding: 25px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            border-bottom: 1px solid transparent;
        }

        .faq-question:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .faq-question.active {
            background: var(--primary-gradient);
            color: white;
            border-bottom-color: rgba(255, 255, 255, 0.2);
        }

        .question-content {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }

        .question-number {
            width: 35px;
            height: 35px;
            background: var(--secondary-gradient);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .faq-question.active .question-number {
            background: rgba(255, 255, 255, 0.2);
        }

        .question-text {
            font-size: 18px;
            font-weight: 600;
            flex: 1;
        }

        .question-category {
            display: inline-block;
            background: var(--warning-gradient);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }

        .faq-question.active .question-category {
            background: rgba(255, 255, 255, 0.2);
        }

        .question-icon {
            font-size: 20px;
            transition: transform 0.3s ease;
            color: var(--primary-color);
        }

        .faq-question.active .question-icon {
            transform: rotate(180deg);
            color: white;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
            opacity: 0;
        }

        .faq-answer.active {
            max-height: 500px;
            opacity: 1;
        }

        .answer-content {
            padding: 25px;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-right: 4px solid var(--primary-color);
        }

        .answer-text {
            font-size: 16px;
            line-height: 1.8;
            color: var(--text-primary);
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: var(--bg-secondary);
            border-radius: 15px;
            box-shadow: var(--shadow-md);
        }

        .no-results-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--text-secondary);
            font-size: 32px;
        }

        .no-results h3 {
            font-size: 24px;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .no-results p {
            color: var(--text-secondary);
            font-size: 16px;
        }

        /* Contact Support */
        .support-section {
            margin-top: 60px;
            background: var(--primary-gradient);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            color: white;
            box-shadow: var(--shadow-xl);
        }

        .support-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
        }

        .support-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .support-description {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.9;
        }

        .support-btn {
            background: white;
            color: var(--primary-color);
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
            box-shadow: var(--shadow-md);
        }

        .support-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: #f8fafc;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }

            .main-title {
                font-size: 32px;
            }

            .title-description {
                font-size: 16px;
            }

            .controls {
                padding: 20px;
            }

            .categories-container {
                justify-content: flex-start;
            }

            .category-btn {
                font-size: 13px;
                padding: 10px 16px;
            }

            .faq-question {
                padding: 20px;
            }

            .question-text {
                font-size: 16px;
            }

            .answer-content {
                padding: 20px;
            }

            .support-section {
                padding: 30px 20px;
            }

            .support-title {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .question-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .question-number {
                align-self: flex-start;
            }
        }
    </style>
</head>
<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    <!-- Main Container -->
    <div class="container">
        <!-- Page Title -->
        <div class="page-title">
            <div class="title-icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <h1 class="main-title">الأسئلة الشائعة</h1>
            <p class="title-description">
                اعثر على إجابات للأسئلة الأكثر شيوعاً حول استخدام لوحة التحكم وإدارة النظام
            </p>
        </div>

        <!-- Search and Filter Controls -->
        <div class="controls">
            <div class="search-container">
                <label class="search-label">البحث في الأسئلة</label>
                <input type="text" id="searchInput" class="search-input" placeholder="ابحث عن سؤال...">
            </div>
            
            <div class="categories-container">
                <?php foreach ($categories as $category): ?>
                    <button class="category-btn <?php echo $category === 'الكل' ? 'active' : ''; ?>" 
                            onclick="filterByCategory('<?php echo $category; ?>')">
                        <?php echo $category; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- FAQ List -->
        <div class="faq-list" id="faqList">
            <?php foreach ($faqData as $faq): ?>
                <div class="faq-item" data-category="<?php echo $faq['category']; ?>">
                    <div class="faq-question" onclick="toggleFAQ(<?php echo $faq['id']; ?>)">
                        <div class="question-content">
                            <div class="question-number"><?php echo $faq['id']; ?></div>
                            <div>
                                <div class="question-text"><?php echo $faq['question']; ?></div>
                                <span class="question-category"><?php echo $faq['category']; ?></span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-down question-icon"></i>
                    </div>
                    <div class="faq-answer" id="answer-<?php echo $faq['id']; ?>">
                        <div class="answer-content">
                            <p class="answer-text"><?php echo $faq['answer']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- No Results Message -->
        <div class="no-results" id="noResults" style="display: none;">
            <div class="no-results-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3>لا توجد نتائج</h3>
            <p>لم نجد أي أسئلة تطابق بحثك. جرب مصطلحات أخرى.</p>
        </div>

        <!-- Contact Support Section -->
        <div class="support-section">
            <div class="support-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h3 class="support-title">لم تجد إجابة لسؤالك؟</h3>
            <p class="support-description">
                تواصل مع فريق الدعم الفني للحصول على مساعدة مخصصة
            </p>
            <button class="support-btn" onclick="contactSupport()">
                <i class="fas fa-phone-alt" style="margin-left: 8px;"></i>
                تواصل مع الدعم
            </button>
        </div>
    </div>

    <script>
        let activeCategory = 'الكل';
        let searchTerm = '';

        // Toggle FAQ Answer
        function toggleFAQ(id) {
            const question = document.querySelector(`[onclick="toggleFAQ(${id})"]`);
            const answer = document.getElementById(`answer-${id}`);
            
            question.classList.toggle('active');
            answer.classList.toggle('active');
        }

        // Filter by Category
        function filterByCategory(category) {
            activeCategory = category;
            
            // Update active button
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            filterFAQs();
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            searchTerm = this.value.toLowerCase();
            filterFAQs();
        });

        // Filter FAQs based on category and search
        function filterFAQs() {
            const faqItems = document.querySelectorAll('.faq-item');
            let visibleCount = 0;
            
            faqItems.forEach(item => {
                const category = item.dataset.category;
                const questionText = item.querySelector('.question-text').textContent.toLowerCase();
                const answerText = item.querySelector('.answer-text').textContent.toLowerCase();
                
                const matchesCategory = activeCategory === 'الكل' || category === activeCategory;
                const matchesSearch = questionText.includes(searchTerm) || answerText.includes(searchTerm);
                
                if (matchesCategory && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            const noResults = document.getElementById('noResults');
            const faqList = document.getElementById('faqList');
            
            if (visibleCount === 0) {
                noResults.style.display = 'block';
                faqList.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                faqList.style.display = 'grid';
            }
        }

        // Contact Support
        function contactSupport() {
            alert('سيتم توجيهك إلى صفحة الدعم الفني');
            // يمكنك إضافة رابط صفحة الدعم هنا
            // window.location.href = 'support.php';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>
</html>