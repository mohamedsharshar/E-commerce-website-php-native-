<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- زر فتح السايدبار (يظهر فقط على الموبايل) -->
<button class="sidebar-open-btn d-lg-none" id="openSidebarBtn"
    style="position: fixed; top: 80px; right: 10px; z-index: 1200; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border: none; background: var(--primary-color); color: #fff; font-size: 1.7rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
    <i class="fas fa-bars"></i>
</button>

<!-- خلفية شفافة عند فتح السايدبار -->
<div id="sidebarBackdrop" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.35); z-index:1199;"></div>

<!-- Modern Sidebar -->
<div class="sidebar d-flex flex-column" id="sidebar" style="right:0; top:0; z-index:1300; transition:right 0.3s, box-shadow 0.3s;">
    <button class="sidebar-close-btn d-lg-none" id="closeSidebarBtn"
        style="margin: 1rem 1rem 0.5rem auto; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: none; background: transparent; color: #fff; font-size: 1.5rem; border-radius: 8px; position: absolute; top: 10px; left: 10px; z-index: 1100;">
        <i class="fas fa-times"></i>
    </button>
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
    top: 0 !important;
    right: 0 !important;
    height: 100vh !important;
    overflow-y: auto !important;
    width: 280px;
    z-index: 1300;
    background: var(--sidebar-bg, #1F2937);
    box-shadow: 0 0 20px rgba(0,0,0,0.08);
    transform: translateX(100%);
    transition: transform 0.3s cubic-bezier(.4,0,.2,1);
    display: flex;
}
.sidebar.show {
    transform: translateX(0);
    box-shadow: 0 0 40px rgba(0,0,0,0.18);
}
.sidebar-close-btn {
    display: none;
}
@media (max-width: 991.98px) {
    .sidebar {
        top: 0 !important;
        right: 0 !important;
        height: 100vh !important;
        transform: translateX(100%);
        display: flex;
    }
    .sidebar.show {
        transform: translateX(0);
    }
    .sidebar-close-btn {
        display: flex !important;
    }
    #openSidebarBtn {
        display: flex !important;
    }
    #sidebarBackdrop {
        display: none;
    }
}
@media (min-width: 992px) {
    .sidebar {
        transform: none !important;
        position: fixed !important;
        right: 0 !important;
        top: 70px !important;
        height: calc(100vh - 70px) !important;
        z-index: 1030;
        box-shadow: none;
    }
    #openSidebarBtn, .sidebar-close-btn, #sidebarBackdrop {
        display: none !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('openSidebarBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');
    const backdrop = document.getElementById('sidebarBackdrop');

    function openSidebar() {
        sidebar.classList.add('show');
        if (backdrop) backdrop.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        sidebar.classList.remove('show');
        if (backdrop) backdrop.style.display = 'none';
        document.body.style.overflow = '';
    }

    if (openBtn) openBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    // إغلاق السايدبار عند الضغط على أي رابط داخله (موبايل فقط)
    sidebar.querySelectorAll('a.nav-link').forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) closeSidebar();
        });
    });
});
</script>
