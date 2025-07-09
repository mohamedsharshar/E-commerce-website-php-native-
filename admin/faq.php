<?php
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
        body { background: #f8fafc; font-family: 'Cairo', sans-serif; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); padding: 32px; }
        h1 { color: #1DD1A1; text-align: center; margin-bottom: 32px; }
        .faq-item { margin-bottom: 24px; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; }
        .faq-q { font-weight: bold; color: #3B82F6; cursor: pointer; font-size: 18px; }
        .faq-a { color: #2D3748; margin-top: 8px; display: none; font-size: 16px; }
        .faq-q.active { color: #1DD1A1; }
    </style>
</head>
<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<div class="container">
    <h1>الأسئلة الشائعة</h1>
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
<script>
document.querySelectorAll('.faq-q').forEach(function(q) {
    q.addEventListener('click', function() {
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
