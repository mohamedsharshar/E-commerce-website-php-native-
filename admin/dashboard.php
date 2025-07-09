<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// إعداد متغيرات العنوان والمسار
$page_title = 'لوحة التحكم';
$breadcrumb = [
    ['title' => 'الرئيسية', 'url' => 'dashboard.php'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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
            background: #f6f7fb;
        }

        .sidebar {
            min-height: 100vh;
            background: #3F4D67;
            color: #fff;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            transition: left 0.3s;
        }

        .sidebar.hide {
            left: -250px;
        }

        .sidebar .nav-link,
        .sidebar .nav-link:visited {
            color: #bfc9d4;
        }

        .sidebar .nav-link.active {
            background: #1de9b6;
            color: #263544;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover {
            color: #fff;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
            transition: margin-left 0.3s;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                left: -250px;
            }

            .sidebar.show {
                left: 0;
            }

            .content {
                margin-left: 0;
            }

            .sidebar-backdrop {
                display: block;
            }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1029;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(44, 62, 80, 0.05);
        }

        .rating-stars i {
            color: #ffc107;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .approve-btn {
            background: #1de9b6;
            color: #fff;
        }

        .reject-btn {
            background: #a7a7a7;
            color: #fff;
        }

        .theme-dropdown {
            display: none;
            position: fixed;
            top: 32px;
            right: 32px;
            z-index: 9999;
            min-width: 200px;
            border-radius: 18px;
            padding: 0.5rem 0;
            transition: box-shadow 0.2s;
        }
        .theme-dropdown .dropdown-menu {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .theme-dropdown .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.9rem 1.5rem 0.9rem 1.2rem;
            color: #000;
            background: transparent;
            border: none;
            font-size: 1.08rem;
            cursor: pointer;
            border-radius: 12px;
            transition: background 0.18s, color 0.18s;
            outline: none;
            text-align: left;
        }
        .theme-dropdown .dropdown-item svg {
            width: 1.3em;
            height: 1.3em;
            stroke-width: 1.7;
            flex-shrink: 0;
        }
        .theme-dropdown .dropdown-item.selected, .theme-dropdown .dropdown-item:hover, .theme-dropdown .dropdown-item:focus {
            background-color: rgb(178 188 197 / 0.2);
            color: #000;
        }
        .theme-dropdown .dropdown-item.selected {
            background-color: rgb(178 188 197 / 0.2);
            color: #000;
        }
        .theme-dropdown .dropdown-header {
            display: none;
        }
        @media (max-width: 600px) {
            .theme-dropdown { top: 12px; right: 12px; min-width: 160px; }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-white px-4 shadow-sm sticky-top">
        <div class="container-fluid">
            <button class="btn d-lg-none" id="sidebarToggle"><i class="fa fa-bars"></i></button>
            <span class="navbar-brand mb-0 h1">لوحة التحكم</span>
            <div>
                <i class="fa fa-sun me-3" id="darkmode"></i>
                <i class="fa fa-cog me-3"></i>
                <i class="fa fa-bell me-3 position-relative">
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">3</span>
                </i>
                <i class="fa fa-user"></i>
            </div>
        </div>
    </nav>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Theme Dropdown -->
    <div class="theme-dropdown" id="themeDropdown">
        <div class="dropdown-menu">
            <button class="dropdown-item" data-theme="dark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
                Dark
            </button>
            <button class="dropdown-item" data-theme="light">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
                Light
            </button>
            <button class="dropdown-item selected" data-theme="default">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M9 12l2 2 4-4"></path>
                    <path d="M21 12c-1 0-2-.4-2-1s1-2 2-2 2 1 2 2-1 1-2 1z"></path>
                    <path d="M3 12c1 0 2-.4 2-1s-1-2-2-2-2 1-2 2 1 1 2 1z"></path>
                    <path d="M12 3c0 1-.4 2-1 2s-2-1-2-2 1-2 2-2 2 1 2 2z"></path>
                    <path d="M12 21c0-1-.4-2-1-2s-2 1-2 2 1 2 2 2 2-1 2-2z"></path>
                </svg>
                Default
            </button>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3 position-fixed" id="sidebar">
        <h4 class="mb-4"><i class="fa fa-chart-line"></i> لوحة التحكم</h4>
       
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link active"><i class="fa fa-home me-2"></i> الرئيسية</a>
            </li>
            <li><a href="products.php" class="nav-link"><i class="fa fa-box-open me-2"></i> المنتجات</a></li>
            <li><a href="categories.php" class="nav-link"><i class="fa fa-th-list me-2"></i> التصنيفات</a></li>
            <li><a href="orders.php" class="nav-link"><i class="fa fa-shopping-cart me-2"></i> الطلبات</a></li>
            <li><a href="customers.php" class="nav-link"><i class="fa fa-users me-2"></i> العملاء</a></li>
            <li><a href="brands.php" class="nav-link"><i class="fa fa-tags me-2"></i> الماركات</a></li>
            <li><a href="users.php" class="nav-link"><i class="fa fa-user me-2"></i> المستخدمين</a></li>
            <li><a href="admins.php" class="nav-link"><i class="fa fa-user-shield me-2"></i> الأدمن</a></li>
            <li><a href="reviews.php" class="nav-link"><i class="fa fa-star me-2"></i> التقييمات</a></li>
            <li><a href="wishlist.php" class="nav-link"><i class="fa fa-heart me-2"></i> الأمنيات</a></li>
            <li><a href="coupons.php" class="nav-link"><i class="fa fa-ticket-alt me-2"></i> الكوبونات</a></li>
            <li><a href="reports.php" class="nav-link"><i class="fa fa-chart-bar me-2"></i> تقارير المبيعات</a></li>
            <li><a href="notifications.php" class="nav-link"><i class="fa fa-bell me-2"></i> الإشعارات</a></li>
            <li><a href="settings.php" class="nav-link"><i class="fa fa-cog me-2"></i> الإعدادات</a></li>
            <li><a href="faq.php" class="nav-link"><i class="fa fa-question-circle me-2"></i> الأسئلة الشائعة</a></li>
            <li><a href="contact.php" class="nav-link"><i class="fa fa-envelope me-2"></i> تواصل معنا</a></li>
            <li><a href="logout.php" class="nav-link"><i class="fa fa-sign-out-alt me-2"></i> تسجيل الخروج</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5><?php echo $page_title; ?></h5>
                <small>
                    <?php
                    foreach ($breadcrumb as $i => $item) {
                        if ($i > 0) echo ' &gt; ';
                        if (!empty($item['url']) && $i < count($breadcrumb) - 1) {
                            echo '<a href="' . $item['url'] . '" style="color: var(--primary-color); text-decoration: none;">' . $item['title'] . '</a>';
                        } else {
                            echo $item['title'];
                        }
                    }
                    ?>
                </small>
            </div>
        </div>
        
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card p-3">
                    <div>Daily Sales</div>
                    <h4 class="mt-2 text-success"><i class="fa fa-arrow-up"></i> $249.95</h4>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 67%"></div>
                    </div>
                    <small class="text-muted">67%</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div>Monthly Sales</div>
                    <h4 class="mt-2 text-danger"><i class="fa fa-arrow-down"></i> $2,942.32</h4>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-danger" style="width: 36%"></div>
                    </div>
                    <small class="text-muted">36%</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div>Yearly Sales</div>
                    <h4 class="mt-2 text-success"><i class="fa fa-arrow-up"></i> $8,638.32</h4>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 80%"></div>
                    </div>
                    <small class="text-muted">80%</small>
                </div>
            </div>
        </div>
        
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card p-3">
                    <div><i class="fab fa-facebook fa-2x text-primary"></i></div>
                    <h4 class="mt-2">12,281</h4>
                    <span class="text-success">+7.2% Total Likes</span>
                    <div class="d-flex justify-content-between mt-2">
                        <small>Target: 35,098</small>
                        <small>Duration: 350</small>
                    </div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-info" style="width: 60%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div><i class="fab fa-twitter fa-2x text-info"></i></div>
                    <h4 class="mt-2">11,200</h4>
                    <span class="text-primary">+6.2% Total Likes</span>
                    <div class="d-flex justify-content-between mt-2">
                        <small>Target: 34,185</small>
                        <small>Duration: 800</small>
                    </div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-info" style="width: 50%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div><i class="fab fa-google-plus fa-2x text-danger"></i></div>
                    <h4 class="mt-2">10,500</h4>
                    <span class="text-danger">+5.9% Total Likes</span>
                    <div class="d-flex justify-content-between mt-2">
                        <small>Target: 25,998</small>
                        <small>Duration: 900</small>
                    </div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-danger" style="width: 40%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-3">
            <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                <div class="card p-3">
                    <div>Rating</div>
                    <div class="d-flex align-items-center">
                        <h2 class="mb-0">4.7</h2>
                        <div class="rating-stars ms-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-alt"></i>
                        </div>
                        <span class="ms-auto">0.4</span>
                    </div>
                    <div class="mt-3">
                        <div class="d-flex align-items-center">
                            <span class="me-2">5</span>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 80%"></div>
                            </div>
                            <span class="ms-2">384</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2">4</span>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 60%"></div>
                            </div>
                            <span class="ms-2">145</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2">3</span>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 20%"></div>
                            </div>
                            <span class="ms-2">24</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2">2</span>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar bg-danger" style="width: 5%"></div>
                            </div>
                            <span class="ms-2">1</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card p-3 h-100">
                    <div>Recent Users</div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center flex-wrap flex-md-nowrap">
                            <img src="https://randomuser.me/api/portraits/women/1.jpg" class="user-avatar me-2 mb-2 mb-md-0">
                            <div class="flex-grow-1">
                                <div>Isabella Christensen</div>
                                <small>Lorem Ipsum is simply dummy text of...</small>
                            </div>
                            <span class="badge bg-success me-2">11 MAY 12:56</span>
                            <button class="btn btn-sm approve-btn me-1">Approve</button>
                            <button class="btn btn-sm reject-btn">Reject</button>
                        </li>
                        <li class="list-group-item d-flex align-items-center flex-wrap flex-md-nowrap">
                            <img src="https://randomuser.me/api/portraits/women/2.jpg" class="user-avatar me-2 mb-2 mb-md-0">
                            <div class="flex-grow-1">
                                <div>Mathilde Andersen</div>
                                <small>Lorem Ipsum is simply dummy text of...</small>
                            </div>
                            <span class="badge bg-danger me-2">11 MAY 10:35</span>
                            <button class="btn btn-sm approve-btn me-1">Approve</button>
                            <button class="btn btn-sm reject-btn">Reject</button>
                        </li>
                        <li class="list-group-item d-flex align-items-center flex-wrap flex-md-nowrap">
                            <img src="https://randomuser.me/api/portraits/women/3.jpg" class="user-avatar me-2 mb-2 mb-md-0">
                            <div class="flex-grow-1">
                                <div>Karla Sorensen</div>
                                <small>Lorem Ipsum is simply dummy text of...</small>
                            </div>
                            <span class="badge bg-success me-2">9 MAY 17:38</span>
                            <button class="btn btn-sm approve-btn me-1">Approve</button>
                            <button class="btn btn-sm reject-btn">Reject</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer & JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(function(){
        var sidebar = $('#sidebar');
        var backdrop = $('#sidebarBackdrop');
        $('#sidebarToggle').on('click', function(){
            sidebar.toggleClass('show');
            sidebar.toggleClass('hide');
            backdrop.toggle();
        });
        backdrop.on('click', function(){
            sidebar.removeClass('show').addClass('hide');
            backdrop.hide();
        });
        $(window).on('resize', function(){
            if($(window).width() >= 992){
                sidebar.removeClass('hide').removeClass('show');
                backdrop.hide();
            } else {
                sidebar.addClass('hide');
            }
        });
        
        // Theme dropdown functionality
        $('#darkmode').on('click', function() {
            $('#themeDropdown').toggle();
        });
        
        $(document).on('click', function(e) {
            if (!$(e.target).closest('#darkmode, #themeDropdown').length) {
                $('#themeDropdown').hide();
            }
        });
        
        $('.theme-dropdown .dropdown-item').on('click', function() {
            $('.theme-dropdown .dropdown-item').removeClass('selected');
            $(this).addClass('selected');
            $('#themeDropdown').hide();
        });
    });
    </script>
</body>
</html> 