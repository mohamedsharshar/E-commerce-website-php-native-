<?php
require_once 'includes/header.php';
?>
<main class="main-content">
    <section class="section" data-aos="fade-up">
        <div class="section-header">
            <div>
                <h2 class="section-title">
                    <i class="fas fa-envelope"></i>
                    اتصل بنا
                </h2>
                <p class="section-subtitle">نحن هنا لخدمتك! تواصل معنا لأي استفسار أو اقتراح</p>
            </div>
        </div>
        <div class="contact-content" style="max-width:700px;margin:2rem auto 0;line-height:2;font-size:1.15rem;background:#fff;padding:2rem;border-radius:1.5rem;box-shadow:0 4px 24px rgba(44,62,80,0.08);">
            <form method="post" style="display:flex;flex-direction:column;gap:1.2rem;">
                <input type="text" name="name" class="form-control" placeholder="الاسم" required>
                <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
                <input type="text" name="subject" class="form-control" placeholder="الموضوع" required>
                <textarea name="message" class="form-control" placeholder="رسالتك" rows="5" required></textarea>
                <button type="submit" class="btn btn-primary" style="width:180px;align-self:flex-end;">إرسال</button>
            </form>
            <div style="margin-top:2rem;">
                <p><i class="fas fa-map-marker-alt"></i> الرياض، المملكة العربية السعودية</p>
                <p><i class="fas fa-phone"></i> +966 50 123 4567</p>
                <p><i class="fas fa-envelope"></i> info@buyzone.com</p>
            </div>
        </div>
    </section>
</main>
<?php
require_once 'includes/footer.php';
?>
