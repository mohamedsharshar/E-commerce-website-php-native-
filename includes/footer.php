</main>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-section">
                <h3>باي زون</h3>
                <p>متجرك الإلكتروني المتميز الذي يوفر أفضل المنتجات بأعلى جودة وأفضل الأسعار. نحن نسعى لتقديم تجربة تسوق استثنائية لعملائنا الكرام.</p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>روابط سريعة</h3>
                <a href="index.php">الرئيسية</a>
                <a href="products.php">المنتجات</a>
                <a href="deals.php">العروض</a>
                <a href="brands.php">العلامات التجارية</a>
                <a href="about.php">من نحن</a>
                <a href="contact.php">اتصل بنا</a>
                <a href="privacy.php">سياسة الخصوصية</a>
                <a href="terms.php">الشروط والأحكام</a>
            </div>
            <div class="footer-section">
                <h3>خدمة العملاء</h3>
                <a href="help.php">مركز المساعدة</a>
                <a href="shipping.php">معلومات الشحن</a>
                <a href="returns.php">الإرجاع والاستبدال</a>
                <a href="warranty.php">الضمان</a>
                <a href="faq.php">الأسئلة الشائعة</a>
                <a href="track-order.php">تتبع الطلب</a>
            </div>
            <div class="footer-section">
                <h3>تواصل معنا</h3>
                <p><i class="fas fa-map-marker-alt"></i> المنوفية و جمهورية مصر العربية</p>
                <p><i class="fas fa-phone"></i> +201 00 383 1471</p>
                <p><i class="fas fa-envelope"></i> info@buyzone.com</p>
                <p><i class="fas fa-clock"></i> الأحد - الخميس: 9:00 ص - 10:00 م</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> باي زون. جميع الحقوق محفوظة. | تصميم وتطوير بواسطة فريق باي زون</p>
        </div>
    </div>
</footer>
<link rel="stylesheet" href="../css/footer.css">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="enhanced_features.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out-cubic',
        once: true,
        offset: 100
    });
</script>
<script>
    document.addEventListener('click', function(e) {
    const btn = e.target.closest('.add-to-cart-btn');
    if (!btn) return;

    const productId = btn.dataset.productId;
    if (!productId) return;

    const fd = new FormData();
    fd.append('product_id', productId);

    btn.disabled = true;
    const spinner = btn.querySelector('.loading-spinner');
    if (spinner) spinner.style.display = 'inline-block';

    fetch('add_to_cart.php', {
        method: 'POST',
        body: fd,
        credentials: 'same-origin' // << مهم جداً لارسال الكوكيز/الجلسة
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        if (spinner) spinner.style.display = 'none';
        if (data.success) {
            const badge = document.querySelector('#cart-count');
            if (badge) badge.textContent = data.total_items;
            // استخدم toast بدل alert لو تحب
        } else {
            alert(data.error || data.message || 'حصل خطأ');
        }
    })
    .catch(err => {
        btn.disabled = false;
        if (spinner) spinner.style.display = 'none';
        console.error(err);
        alert('خطأ في الاتصال');
    });
});

</script>
</body>
</html>
