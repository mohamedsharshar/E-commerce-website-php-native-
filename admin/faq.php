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
        'category' => 'المنتجات',
        'icon' => 'fas fa-box-open',
        'priority' => 'high'
    ],
    [
        'id' => 2,
        'question' => 'كيف أعدل أو أحذف تصنيف؟',
        'answer' => 'من صفحة التصنيفات يمكنك الضغط على زر التعديل أو الحذف بجانب كل تصنيف. تأكد من عدم وجود منتجات مرتبطة بالتصنيف قبل حذفه.',
        'category' => 'التصنيفات',
        'icon' => 'fas fa-th-list',
        'priority' => 'medium'
    ],
    [
        'id' => 3,
        'question' => 'كيف أغير كلمة مرور الأدمن؟',
        'answer' => 'من صفحة إعدادات الأدمن يمكنك تعديل بيانات الأدمن وتغيير كلمة المرور. تأكد من استخدام كلمة مرور قوية تحتوي على أرقام وحروف.',
        'category' => 'الإعدادات',
        'icon' => 'fas fa-cog',
        'priority' => 'high'
    ],
    [
        'id' => 4,
        'question' => 'كيف أتابع الطلبات الجديدة؟',
        'answer' => 'من خلال صفحة الطلبات يمكنك مشاهدة جميع الطلبات الجديدة وحالتها، ويمكنك تحديث حالة الطلب من "قيد المراجعة" إلى "تم التأكيد" أو "تم الإلغاء".',
        'category' => 'الطلبات',
        'icon' => 'fas fa-shopping-cart',
        'priority' => 'high'
    ],
    [
        'id' => 5,
        'question' => 'كيف أتواصل مع الدعم الفني؟',
        'answer' => 'يمكنك التواصل مع الدعم الفني من خلال صفحة "تواصل معنا" في القائمة الجانبية، أو عبر البريد الإلكتروني أو الهاتف المتوفر في صفحة الاتصال.',
        'category' => 'الدعم',
        'icon' => 'fas fa-headset',
        'priority' => 'medium'
    ],
    [
        'id' => 6,
        'question' => 'كيف أدير المستخدمين والصلاحيات؟',
        'answer' => 'من خلال قسم المستخدمين يمكنك إضافة مستخدمين جدد، تعديل صلاحياتهم، أو إلغاء تفعيل حساباتهم حسب الحاجة.',
        'category' => 'المستخدمين',
        'icon' => 'fas fa-users',
        'priority' => 'medium'
    ],
    [
        'id' => 7,
        'question' => 'كيف أعرض التقارير والإحصائيات؟',
        'answer' => 'من لوحة التحكم الرئيسية يمكنك مشاهدة ملخص سريع للإحصائيات، وللحصول على تقارير مفصلة انتقل إلى قسم التقارير.',
        'category' => 'التقارير',
        'icon' => 'fas fa-chart-bar',
        'priority' => 'low'
    ],
    [
        'id' => 8,
        'question' => 'كيف أحدث إعدادات الموقع العامة؟',
        'answer' => 'من قسم الإعدادات العامة يمكنك تحديث معلومات الموقع، تغيير الشعار، تحديث معلومات الاتصال، وضبط إعدادات الدفع والشحن.',
        'category' => 'الإعدادات',
        'icon' => 'fas fa-globe',
        'priority' => 'medium'
    ],
    [
        'id' => 9,
        'question' => 'كيف أقوم بعمل نسخة احتياطية من البيانات؟',
        'answer' => 'من قسم الإعدادات، انتقل إلى "النسخ الاحتياطية" واضغط على "إنشاء نسخة احتياطية جديدة". سيتم حفظ نسخة من قاعدة البيانات والملفات.',
        'category' => 'الإعدادات',
        'icon' => 'fas fa-database',
        'priority' => 'high'
    ],
    [
        'id' => 10,
        'question' => 'كيف أضبط إعدادات الشحن والدفع؟',
        'answer' => 'من صفحة الإعدادات، انتقل إلى "إعدادات المتجر" لضبط طرق الدفع المتاحة وحساب تكاليف الشحن حسب المنطقة.',
        'category' => 'الطلبات',
        'icon' => 'fas fa-truck',
        'priority' => 'high'
    ]
];

$categories = [
    'الكل' => ['count' => count($faqData), 'icon' => 'fas fa-list-ul'],
    'المنتجات' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'المنتجات')), 'icon' => 'fas fa-box-open'],
    'التصنيفات' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'التصنيفات')), 'icon' => 'fas fa-th-list'],
    'الطلبات' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'الطلبات')), 'icon' => 'fas fa-shopping-cart'],
    'المستخدمين' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'المستخدمين')), 'icon' => 'fas fa-users'],
    'الإعدادات' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'الإعدادات')), 'icon' => 'fas fa-cog'],
    'الدعم' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'الدعم')), 'icon' => 'fas fa-headset'],
    'التقارير' => ['count' => count(array_filter($faqData, fn($item) => $item['category'] === 'التقارير')), 'icon' => 'fas fa-chart-bar']
];
?>

<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>

<div class="content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <div class="d-flex align-items-center">
                        <div class="page-icon me-3">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div>
                            <h1 class="page-title mb-1">الأسئلة الشائعة</h1>
                            <p class="page-description text-muted mb-0">اعثر على إجابات للأسئلة الأكثر شيوعاً حول استخدام لوحة التحكم</p>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="stats-badge">
                        <i class="fas fa-question-circle me-2"></i>
                        <span class="fw-bold"><?php echo count($faqData); ?></span> سؤال
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card stat-primary">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <h4><?php echo count(array_filter($faqData, fn($item) => $item['priority'] === 'high')); ?></h4>
                        <p>أسئلة مهمة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card stat-success">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h4><?php echo count(array_filter($faqData, fn($item) => $item['priority'] === 'medium')); ?></h4>
                        <p>أسئلة متوسطة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card stat-info">
                    <div class="stat-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h4><?php echo count(array_filter($faqData, fn($item) => $item['priority'] === 'low')); ?></h4>
                        <p>أسئلة عامة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card stat-warning">
                    <div class="stat-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="stat-content">
                        <h4><?php echo count($categories) - 1; ?></h4>
                        <p>فئات</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card search-card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <div class="search-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" id="searchInput" class="form-control search-input" placeholder="ابحث في الأسئلة الشائعة...">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <select id="priorityFilter" class="form-select">
                            <option value="">جميع الأولويات</option>
                            <option value="high">عالية الأولوية</option>
                            <option value="medium">متوسطة الأولوية</option>
                            <option value="low">أولوية منخفضة</option>
                        </select>
                    </div>
                </div>
                
                <!-- Category Filter -->
                <div class="category-filters">
                    <?php foreach ($categories as $category => $data): ?>
                        <button class="category-btn <?php echo $category === 'الكل' ? 'active' : ''; ?>" 
                                onclick="filterByCategory('<?php echo $category; ?>')" 
                                data-category="<?php echo $category; ?>">
                            <i class="<?php echo $data['icon']; ?> me-2"></i>
                            <?php echo $category; ?>
                            <span class="badge"><?php echo $data['count']; ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- FAQ Items -->
        <div class="faq-container">
            <div class="row">
                <div class="col-12">
                    <div id="faqList">
                        <?php foreach ($faqData as $index => $faq): ?>
                            <div class="faq-item" data-category="<?php echo $faq['category']; ?>" data-priority="<?php echo $faq['priority']; ?>">
                                <div class="faq-question" onclick="toggleFAQ(<?php echo $faq['id']; ?>)">
                                    <div class="question-left">
                                        <div class="question-number <?php echo $faq['priority']; ?>">
                                            <?php echo $index + 1; ?>
                                        </div>
                                        <div class="question-icon-wrapper">
                                            <i class="<?php echo $faq['icon']; ?> question-category-icon"></i>
                                        </div>
                                        <div class="question-content">
                                            <h5 class="question-text"><?php echo $faq['question']; ?></h5>
                                            <div class="question-meta">
                                                <span class="category-badge <?php echo str_replace(' ', '-', $faq['category']); ?>">
                                                    <?php echo $faq['category']; ?>
                                                </span>
                                                <span class="priority-badge priority-<?php echo $faq['priority']; ?>">
                                                    <?php 
                                                    $priorityLabels = ['high' => 'مهم', 'medium' => 'متوسط', 'low' => 'عام'];
                                                    echo $priorityLabels[$faq['priority']]; 
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="question-toggle">
                                        <i class="fas fa-chevron-down toggle-icon"></i>
                                    </div>
                                </div>
                                <div class="faq-answer" id="answer-<?php echo $faq['id']; ?>">
                                    <div class="answer-content">
                                        <div class="answer-icon">
                                            <i class="fas fa-lightbulb"></i>
                                        </div>
                                        <p class="answer-text"><?php echo $faq['answer']; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- No Results -->
                    <div class="no-results text-center" id="noResults" style="display: none;">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>لا توجد نتائج</h4>
                        <p class="text-muted">لم نجد أي أسئلة تطابق بحثك. جرب مصطلحات أخرى أو تصفح الفئات المختلفة.</p>
                        <button class="btn btn-primary mt-3" onclick="clearFilters()">
                            <i class="fas fa-undo me-2"></i>مسح الفلاتر
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Support Section -->
        <div class="support-section mt-5">
            <div class="row">
                <div class="col-md-8 mx-auto text-center">
                    <div class="support-content">
                        <div class="support-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3>لم تجد إجابة لسؤالك؟</h3>
                        <p class="mb-4">فريق الدعم الفني متاح لمساعدتك على مدار الساعة. تواصل معنا للحصول على مساعدة مخصصة.</p>
                        <div class="support-actions">
                            <button class="btn btn-light btn-lg me-3" onclick="contactSupport()">
                                <i class="fas fa-phone me-2"></i>اتصل بنا
                            </button>
                            <button class="btn btn-outline-light btn-lg" onclick="sendEmail()">
                                <i class="fas fa-envelope me-2"></i>أرسل رسالة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Variables */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    --danger-gradient: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    --dark-bg: #111827;
    --dark-bg-secondary: #20283bff;
    --dark-text-primary: #e0e0e0;
    --dark-text-secondary: #a0a0a0;
    --dark-border-color: #333;
}

/* Dark Mode */
body.dark-mode {
    background-color: var(--dark-bg);
    color: var(--dark-text-primary);
}

body.dark-mode .page-header {
    background: var(--dark-bg-secondary);
    border-left-color: var(--primary-gradient);
    box-shadow: none;
    color: var(--dark-text-primary);
}

body.dark-mode .stat-card {
    background: var(--dark-bg-secondary);
    box-shadow: none;
    border-left-color: transparent;
    color: var(--dark-text-primary);
}

body.dark-mode .stat-card:hover {
    box-shadow: none;
    transform: none;
}

body.dark-mode .stat-icon {
    filter: brightness(0.8);
}

body.dark-mode .search-card {
    background: var(--dark-bg-secondary);
    box-shadow: none;
    color: var(--dark-text-primary);
}

body.dark-mode .search-input {
    background: var(--dark-bg);
    border-color: var(--dark-border-color);
    color: var(--dark-text-primary);
}

body.dark-mode .search-input::placeholder {
    color: #fff !important;
}

body.dark-mode .search-input:focus {
    border-color: var(--primary-gradient);
    box-shadow: 0 0 5px var(--primary-gradient);
    background: var(--dark-bg);
}

body.dark-mode .category-btn {
    background: var(--dark-bg-secondary);
    border-color: var(--dark-border-color);
    color: var(--dark-text-secondary);
}

body.dark-mode .category-btn:hover {
    box-shadow: none;
    border-color: var(--primary-gradient);
    color: var(--dark-text-primary);
}

body.dark-mode .category-btn.active {
    background: var(--primary-gradient);
    color: white;
    border-color: transparent;
    box-shadow: none;
}

body.dark-mode .faq-item {
    background: var(--dark-bg-secondary);
    box-shadow: none;
    border-left-color: transparent;
    color: var(--dark-text-primary);
}

body.dark-mode .faq-item:hover {
    box-shadow: none;
    border-left-color: var(--primary-gradient);
    transform: none;
}

body.dark-mode .faq-question {
    background: var(--dark-bg);
    color: var(--dark-text-primary);
}

body.dark-mode .faq-question:hover {
    background: var(--dark-bg-secondary);
}

body.dark-mode .faq-question.active {
    background: var(--primary-gradient);
    color: white;
}

body.dark-mode .question-number.high {
    background: #ff6b6b;
}

body.dark-mode .question-number.medium {
    background: #ffd93d;
}

body.dark-mode .question-number.low {
    background: #6bcf7f;
}

body.dark-mode .question-icon-wrapper {
    background: var(--dark-bg);
}

body.dark-mode .faq-question.active .question-icon-wrapper {
    background: rgba(255,255,255,0.2);
}

body.dark-mode .question-category-icon {
    color: var(--primary-gradient);
}

body.dark-mode .faq-question.active .question-category-icon {
    color: white;
}

body.dark-mode .question-text {
    color: var(--dark-text-primary);
}

body.dark-mode .faq-question.active .question-text {
    color: white;
}

body.dark-mode .question-meta {
    color: var(--dark-text-secondary);
}

body.dark-mode .category-badge {
    color: white;
}

body.dark-mode .priority-badge {
    color: white;
}

body.dark-mode .toggle-icon {
    color: var(--dark-text-secondary);
}

body.dark-mode .faq-answer {
    background: var(--dark-bg);
    color: var(--dark-text-primary);
}

body.dark-mode .answer-content {
    background: var(--dark-bg-secondary);
}

body.dark-mode .answer-icon {
    background: var(--primary-gradient);
}

body.dark-mode .no-results {
    background: var(--dark-bg-secondary);
    color: var(--dark-text-primary);
}

body.dark-mode .support-section {
    background: var(--primary-gradient);
    box-shadow: none;
    color: white;
}

body.dark-mode .support-actions .btn {
    background: transparent;
    border-color: white;
    color: white;
}

body.dark-mode .support-actions .btn:hover {
    background: rgba(255,255,255,0.1);
}

/* Page Header */
.page-header {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border-left: 4px solid var(--primary-color);
}

.page-icon {
    width: 60px;
    height: 60px;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}

.page-description {
    font-size: 1.1rem;
    color: var(--text-secondary);
}
body.dark-mode .page-description {
    color: #fff !important;
}

.stats-badge {
    background: var(--primary-gradient);
    color: white;
    padding: 12px 20px;
    border-radius: 25px;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Quick Stats */
.stat-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-primary { border-left-color: #667eea; }
.stat-success { border-left-color: #4facfe; }
.stat-info { border-left-color: #a8edea; }
.stat-warning { border-left-color: #43e97b; }

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.stat-primary .stat-icon { background: var(--primary-gradient); }
.stat-success .stat-icon { background: var(--success-gradient); }
.stat-info .stat-icon { background: var(--info-gradient); }
.stat-warning .stat-icon { background: var(--warning-gradient); }

.stat-content h4 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    color: var(--text-primary);
}

.stat-content p {
    margin: 0;
    color: var(--text-secondary);
    font-weight: 500;
}

/* Search Card */
.search-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    background: white;
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
    z-index: 2;
}

.search-input {
    padding: 15px 50px 15px 20px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s ease;
}
.body.dark-mode .search-input::placeholder {
   color: #fff !important;
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* Category Filters */
.category-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 1rem;
}

.category-btn {
    background: white;
    border: 2px solid #e2e8f0;
    padding: 12px 18px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-secondary);
}

.category-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-color: var(--primary-color);
}

.category-btn.active {
    background: var(--primary-gradient);
    color: white;
    border-color: transparent;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.category-btn .badge {
    background: rgba(0,0,0,0.1);
    color: inherit;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
}

.category-btn.active .badge {
    background: rgba(255,255,255,0.2);
}

/* FAQ Items */
.faq-item {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.faq-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-left-color: var(--primary-color);
}

.faq-question {
    padding: 2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s ease;
}

.faq-question:hover {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.faq-question.active {
    background: var(--primary-gradient);
    color: white;
}

.question-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
}

.question-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: white;
    font-size: 16px;
}

.question-number.high { background: var(--danger-gradient); }
.question-number.medium { background: var(--warning-gradient); }
.question-number.low { background: var(--info-gradient); }

.question-icon-wrapper {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.faq-question.active .question-icon-wrapper {
    background: rgba(255,255,255,0.2);
}

.question-category-icon {
    color: var(--primary-color);
    font-size: 18px;
}

.faq-question.active .question-category-icon {
    color: white;
}

.question-content {
    flex: 1;
}

.question-text {
    font-size: 1.2rem;
    font-weight: 600;
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
}

.faq-question.active .question-text {
    color: white;
}

.question-meta {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.category-badge {
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.المنتجات { background: var(--primary-gradient); }
.التصنيفات { background: var(--success-gradient); }
.الطلبات { background: var(--warning-gradient); }
.المستخدمين { background: var(--info-gradient); }
.الإعدادات { background: var(--secondary-gradient); }
.الدعم { background: var(--danger-gradient); }
.التقارير { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

.priority-badge {
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.priority-high { background: #ff6b6b; }
.priority-medium { background: #ffd93d; }
.priority-low { background: #6bcf7f; }

.faq-question.active .category-badge,
.faq-question.active .priority-badge {
    background: rgba(255,255,255,0.2);
}

.toggle-icon {
    font-size: 18px;
    color: var(--text-secondary);
    transition: transform 0.3s ease;
}

.faq-question.active .toggle-icon {
    transform: rotate(180deg);
    color: white;
}

/* FAQ Answer */
.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: all 0.4s ease;
    opacity: 0;
}

.faq-answer.active {
    max-height: 300px;
    opacity: 1;
}

.answer-content {
    padding: 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.answer-icon {
    width: 40px;
    height: 40px;
    background: var(--warning-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    flex-shrink: 0;
}

.answer-text {
    font-size: 1rem;
    line-height: 1.7;
    color: var(--text-primary);
    margin: 0;
}

/* No Results */
.no-results {
    padding: 4rem 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.no-results-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: var(--text-secondary);
    font-size: 32px;
}

/* Support Section */
.support-section {
    background: var(--primary-gradient);
    border-radius: 20px;
    padding: 4rem 2rem;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
}

.support-icon {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    font-size: 32px;
}

.support-content h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.support-actions .btn {
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.support-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        padding: 1.5rem;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .question-left {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .question-number,
    .question-icon-wrapper {
        width: 35px;
        height: 35px;
    }
    
    .category-filters {
        justify-content: center;
    }
    
    .support-content h3 {
        font-size: 1.5rem;
    }
    
    .support-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
}

@media (max-width: 576px) {
    .stat-card {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .question-meta {
        margin-top: 1rem;
    }
}
</style>

<script>
let activeCategory = 'الكل';
let searchTerm = '';
let activePriority = '';

// Toggle FAQ Answer
function toggleFAQ(id) {
    const question = document.querySelector(`[onclick="toggleFAQ(${id})"]`);
    const answer = document.getElementById(`answer-${id}`);
    
    // Close other open FAQs
    document.querySelectorAll('.faq-question.active').forEach(q => {
        if (q !== question) {
            q.classList.remove('active');
            const otherId = q.getAttribute('onclick').match(/\d+/)[0];
            document.getElementById(`answer-${otherId}`).classList.remove('active');
        }
    });
    
    question.classList.toggle('active');
    answer.classList.toggle('active');
}

// Filter by Category
function filterByCategory(category) {
    activeCategory = category;
    
    // Update active button
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.category === category) {
            btn.classList.add('active');
        }
    });
    
    filterFAQs();
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    searchTerm = this.value.toLowerCase();
    filterFAQs();
});

// Priority filter
document.getElementById('priorityFilter').addEventListener('change', function() {
    activePriority = this.value;
    filterFAQs();
});

// Filter FAQs based on all criteria
function filterFAQs() {
    const faqItems = document.querySelectorAll('.faq-item');
    let visibleCount = 0;
    
    faqItems.forEach(item => {
        const category = item.dataset.category;
        const priority = item.dataset.priority;
        const questionText = item.querySelector('.question-text').textContent.toLowerCase();
        const answerText = item.querySelector('.answer-text').textContent.toLowerCase();
        
        const matchesCategory = activeCategory === 'الكل' || category === activeCategory;
        const matchesPriority = !activePriority || priority === activePriority;
        const matchesSearch = !searchTerm || questionText.includes(searchTerm) || answerText.includes(searchTerm);
        
        if (matchesCategory && matchesPriority && matchesSearch) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
            // Close FAQ if it was open
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            question.classList.remove('active');
            answer.classList.remove('active');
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
        faqList.style.display = 'block';
    }
}

// Clear all filters
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('priorityFilter').value = '';
    searchTerm = '';
    activePriority = '';
    activeCategory = 'الكل';
    
    // Reset category buttons
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.category === 'الكل') {
            btn.classList.add('active');
        }
    });
    
    filterFAQs();
}

// Contact Support
function contactSupport() {
    alert('سيتم توجيهك إلى صفحة الدعم الفني');
    // window.location.href = 'support.php';
}

// Send Email
function sendEmail() {
    alert('سيتم فتح تطبيق البريد الإلكتروني');
    // window.location.href = 'mailto:support@example.com';
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    document.querySelectorAll('.faq-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>