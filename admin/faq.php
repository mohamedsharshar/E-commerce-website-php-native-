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
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأسئلة الشائعة</title>
    <style>
        :root {
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text-primary: #2D3748;
            --text-secondary: #718096;
            --border-color: #E2E8F0;
            --error-color: #E53E3E;
            --success-color: #38A169;
            --warning-color: #DD6B20;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            background: var(--main-bg);
            font-family: 'Cairo', sans-serif;
        }

        .content {
            margin-right: 250px;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .faq-container {
            width: 100%;
            max-width: 800px;
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 32px 24px;
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 32px;
            font-size: 28px;
        }

        .faq-item {
            margin-bottom: 24px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 16px;
        }

        .faq-q {
            font-weight: bold;
            color: var(--accent-color);
            cursor: pointer;
            font-size: 18px;
            transition: color 0.2s;
        }

        .faq-a {
            color: var(--text-primary);
            margin-top: 8px;
            display: none;
            font-size: 16px;
        }

        .faq-q.active {
            color: var(--primary-color);
        }

        @media (max-width: 991px) {
            .content {
                margin-right: 0;
                padding: 20px 10px;
                display: block;
            }

            .faq-container {
                padding: 16px 10px;
            }
        }
    </style>
</head>
<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>

<div class="content">
    <div class="container" style="max-width: 800px;">
        <div class="card shadow p-4 mt-5 faq-container">
            <h1 style="color: var(--primary-color); text-align: right; margin-bottom: 32px; font-size: 28px;">الأسئلة الشائعة</h1>

            <div class="faq-item">
                <div class="faq-q">كيف يمكنني إضافة منتج جديد؟</div>
                <div class="faq-a">يمكنك إضافة منتج جديد من خلال صفحة المنتجات ثم الضغط على زر "إضافة منتج جديد" وملء البيانات المطلوبة.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">كيف أعدل أو أحذف تصنيف؟</div>
                <div class="faq-a">من صفحة التصنيفات يمكنك الضغط على زر التعديل أو الحذف بجانب كل تصنيف.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">كيف أغير كلمة مرور الأدمن؟</div>
                <div class="faq-a">من صفحة الأدمن يمكنك تعديل بيانات الأدمن وتغيير كلمة المرور.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">كيف أتابع الطلبات الجديدة؟</div>
                <div class="faq-a">من خلال صفحة الطلبات يمكنك مشاهدة جميع الطلبات الجديدة وحالتها.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">كيف أتواصل مع الدعم الفني؟</div>
                <div class="faq-a">يمكنك التواصل مع الدعم الفني من خلال صفحة "تواصل معنا" في القائمة الجانبية.</div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.faq-q').forEach(function (q) {
        q.addEventListener('click', function () {
            this.classList.toggle('active');
            var a = this.nextElementSibling;
            if (a.style.display === 'block') {
                a.style.display = 'none';
            } else {
                a.style.display = 'block';
            }
        });
    });
</script>

<?php include './includes/footer.php'; ?>
</body>
</html>
