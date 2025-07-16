<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>افاق ستور</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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
        #darkmode{
            cursor: pointer;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar px-4 shadow-sm sticky-top">
        <div class="container-fluid">
            <button class="btn d-lg-none" id="sidebarToggle"><i class="fa fa-bars"></i></button>
            <span class="navbar-brand mb-0 h1">افاق ستور </span>
            <div>
                <i class="fa fa-sun me-3" id="darkmode"></i>               
            </div>
        </div>
    </nav>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div style="position: relative; min-height: 48px;">
        <div class="theme-dropdown" id="themeDropdownMenu">
            <div class="dropdown-menu">
                <button class="dropdown-item selected" data-theme="dark" type="button">
                    <!-- Moon Icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"/>
                    </svg>
                    <span>Dark</span>
                </button>
                <button class="dropdown-item" data-theme="light" type="button">
                    <!-- Sun Icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                    </svg>
                    <span>Light</span>
                </button>
                <button class="dropdown-item" data-theme="default" type="button">
                    <!-- Cog Icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 8 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 8a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 8 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09c0 .66.38 1.26 1 1.51a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 8c.66 0 1.26.38 1.51 1H21a2 2 0 1 1 0 4h-.09c-.66 0-1.26.38-1.51 1z"/>
                    </svg>
                    <span>Default</span>
                </button>
            </div>
        </div>
    </div>

    <script>
    // تعريف الدوال في النطاق العام
    function enableDark(){
        $('body').addClass('dark-mode').css({'background':'#23272f','color':'#e2e8f0'});
        $('.sidebar').css({'background':'#23272f','color':'#fff'});
        $('.card').css({'background':'#23272f','color':'#fff','box-shadow':'0 2px 8px rgba(44,62,80,0.15)'});
        $('.navbar').css({'background':'#23272F','color':'#fff'});
        $('.navbar-brand').css({'color':'#fff'});
        $('.table').addClass('table-dark');
        $('.form-control, .form-select').css({'background':'#23272f','color':'#fff','border-color':'#444'});
        $('.modal-content').css({'background':'#23272f','color':'#fff'});
    }
    function disableDark(){
        $('body').removeClass('dark-mode').css({'background':'#f6f7fb','color':''});
        $('.sidebar').css({'background':'#3F4D67','color':'#fff'});
        $('.card').css({'background':'#fff','color':'','box-shadow':'0 2px 8px rgba(44,62,80,0.05)'});
        $('.navbar').css({'background':'#fff','color':'#000'});
        $('.table').removeClass('table-dark');
        $('.navbar-brand').css({'color':'#000'});
        $('.form-control, .form-select').css({'background':'#fff','color':'#000','border-color':'#ced4da'});
        $('.modal-content').css({'background':'#fff','color':'#000'});
    }
    $(document).ready(function(){
        // إظهار/إخفاء القائمة عند الضغط على زر الشمس
        $('#darkmode').on('click', function(e){
            e.stopPropagation();
            $('#themeDropdownMenu').fadeToggle(120);
        });
        // إخفاء القائمة عند الضغط خارجها
        $(document).on('click', function(e){
            if (!$(e.target).closest('#themeDropdownMenu, #darkmode').length) {
                $('#themeDropdownMenu').fadeOut(120);
            }
        });
        // تمييز الاختيار الحالي وإخفاء القائمة عند اختيار عنصر
        $('#themeDropdownMenu .dropdown-item').on('click', function(){
            $('#themeDropdownMenu .dropdown-item').removeClass('selected');
            $(this).addClass('selected');
            $('#themeDropdownMenu').fadeOut(120);
            var theme = $(this).data('theme');
            if(theme==='dark'){
                enableDark();
                localStorage.setItem('darkmode','on');
            }else if(theme==='light'||theme==='default'){
                disableDark();
                localStorage.setItem('darkmode','off');
            }
        });
        // تفعيل الدارك مود إذا كان محفوظ
        if(localStorage.getItem('darkmode')==='on') enableDark();
        $('#darkmode').css('cursor','pointer');
    });
    </script>
</body>

</html>