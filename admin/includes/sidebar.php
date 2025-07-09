<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<div class="sidebar d-flex flex-column p-3 position-fixed" id="sidebar">
    <h4 class="mb-4"><i class="fa fa-chart-line"></i> لوحة التحكم</h4>
   
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link<?php if($current_page=='dashboard.php') echo ' active';?>"><i class="fa fa-home me-2"></i> الرئيسية</a>
        </li>
        <li><a href="products.php" class="nav-link<?php if($current_page=='products.php') echo ' active';?>"><i class="fa fa-box-open me-2"></i> المنتجات</a></li>
        <li><a href="categories.php" class="nav-link<?php if($current_page=='categories.php') echo ' active';?>"><i class="fa fa-th-list me-2"></i> التصنيفات</a></li>
        <li><a href="orders.php" class="nav-link<?php if($current_page=='orders.php') echo ' active';?>"><i class="fa fa-shopping-cart me-2"></i> الطلبات</a></li>
        <li><a href="customers.php" class="nav-link<?php if($current_page=='customers.php') echo ' active';?>"><i class="fa fa-users me-2"></i> العملاء</a></li>
        <li><a href="brands.php" class="nav-link<?php if($current_page=='brands.php') echo ' active';?>"><i class="fa fa-tags me-2"></i> الماركات</a></li>
        <li><a href="users.php" class="nav-link<?php if($current_page=='users.php') echo ' active';?>"><i class="fa fa-user me-2"></i> المستخدمين</a></li>
        <li><a href="admins.php" class="nav-link<?php if($current_page=='admins.php') echo ' active';?>"><i class="fa fa-user-shield me-2"></i> الأدمن</a></li>
        <li><a href="reviews.php" class="nav-link<?php if($current_page=='reviews.php') echo ' active';?>"><i class="fa fa-star me-2"></i> التقييمات</a></li>
        <li><a href="wishlist.php" class="nav-link<?php if($current_page=='wishlist.php') echo ' active';?>"><i class="fa fa-heart me-2"></i> الأمنيات</a></li>
        <li><a href="coupons.php" class="nav-link<?php if($current_page=='coupons.php') echo ' active';?>"><i class="fa fa-ticket-alt me-2"></i> الكوبونات</a></li>
        <li><a href="reports.php" class="nav-link<?php if($current_page=='reports.php') echo ' active';?>"><i class="fa fa-chart-bar me-2"></i> تقارير المبيعات</a></li>
        <li><a href="notifications.php" class="nav-link<?php if($current_page=='notifications.php') echo ' active';?>"><i class="fa fa-bell me-2"></i> الإشعارات</a></li>
        <li><a href="settings.php" class="nav-link<?php if($current_page=='settings.php') echo ' active';?>"><i class="fa fa-cog me-2"></i> الإعدادات</a></li>
        <li><a href="faq.php" class="nav-link<?php if($current_page=='faq.php') echo ' active';?>"><i class="fa fa-question-circle me-2"></i> الأسئلة الشائعة</a></li>
        <li><a href="contact.php" class="nav-link<?php if($current_page=='contact.php') echo ' active';?>"><i class="fa fa-envelope me-2"></i> تواصل معنا</a></li>
        <li><a href="logout.php" class="nav-link"><i class="fa fa-sign-out-alt me-2"></i> تسجيل الخروج</a></li>
    </ul>
</div>