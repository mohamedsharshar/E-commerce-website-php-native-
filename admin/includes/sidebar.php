<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Modern Sidebar -->
<div class="sidebar d-flex flex-column" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-title">
            <i class="fas fa-tachometer-alt"></i>
            <span>لوحة التحكم</span>
        </div>
    </div>
   
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link<?php if($current_page=='dashboard.php') echo ' active';?>">
                <i class="fas fa-home"></i>
                <span>الرئيسية</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="products.php" class="nav-link<?php if($current_page=='products.php') echo ' active';?>">
                <i class="fas fa-box-open"></i>
                <span>المنتجات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="categories.php" class="nav-link<?php if($current_page=='categories.php') echo ' active';?>">
                <i class="fas fa-th-list"></i>
                <span>التصنيفات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="orders.php" class="nav-link<?php if($current_page=='orders.php') echo ' active';?>">
                <i class="fas fa-shopping-cart"></i>
                <span>الطلبات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="brands.php" class="nav-link<?php if($current_page=='brands.php') echo ' active';?>">
                <i class="fas fa-tags"></i>
                <span>الماركات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="users.php" class="nav-link<?php if($current_page=='users.php') echo ' active';?>">
                <i class="fas fa-users"></i>
                <span>المستخدمين</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="admins.php" class="nav-link<?php if($current_page=='admins.php') echo ' active';?>">
                <i class="fas fa-user-shield"></i>
                <span>المشرفين</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="reviews.php" class="nav-link<?php if($current_page=='reviews.php') echo ' active';?>">
                <i class="fas fa-star"></i>
                <span>التقييمات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="coupons.php" class="nav-link<?php if($current_page=='coupons.php') echo ' active';?>">
                <i class="fas fa-ticket-alt"></i>
                <span>الكوبونات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="reports.php" class="nav-link<?php if($current_page=='reports.php') echo ' active';?>">
                <i class="fas fa-chart-bar"></i>
                <span>تقارير المبيعات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="notifications.php" class="nav-link<?php if($current_page=='notifications.php') echo ' active';?>">
                <i class="fas fa-bell"></i>
                <span>الإشعارات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="settings.php" class="nav-link<?php if($current_page=='settings.php') echo ' active';?>">
                <i class="fas fa-cog"></i>
                <span>الإعدادات</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="faq.php" class="nav-link<?php if($current_page=='faq.php') echo ' active';?>">
                <i class="fas fa-question-circle"></i>
                <span>الأسئلة الشائعة</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>تسجيل الخروج</span>
            </a>
        </li>
    </ul>
</div>

<style>
.sidebar {
    position: fixed !important;
    top: 70px !important;
    right: 0 !important;
    height: calc(100vh - 70px) !important;
    overflow-y: auto !important;
    width: 280px;
    z-index: 1030;
}

/* Scrollbar Styling for Sidebar */
.sidebar::-webkit-scrollbar {
    width: 8px;
}
.sidebar::-webkit-scrollbar-thumb {
    background: #3B82F6;
    border-radius: 6px;
}
.sidebar::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
}
.sidebar:hover::-webkit-scrollbar-thumb {
    background: #2563EB;
}

/* For Firefox */
.sidebar {
    scrollbar-width: thin;
    scrollbar-color: #3B82F6 rgba(0,0,0,0.05);
}
</style>