<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>افاق ستور - لوحة التحكم</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        :root {
            --primary-color: #3B82F6;
            --primary-hover: #2563EB;
            --secondary-color: #1DD1A1;
            --accent-color: #8B5CF6;
            --main-bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text-primary: #1F2937;
            --text-secondary: #6B7280;
            --border-color: #E5E7EB;
            --sidebar-bg: #1F2937;
            --sidebar-hover: #374151;
            --navbar-bg: #FFFFFF;
            --success-color: #10B981;
            --warning-color: #F59E0B;
            --error-color: #EF4444;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background: var(--main-bg);
            color: var(--text-primary);
            transition: var(--transition);
            overflow-x: hidden;
        }

        /* Dark Mode Variables */
        body.dark-mode {
            --main-bg: #111827;
            --card-bg: #1F2937;
            --text-primary: #F9FAFB;
            --text-secondary: #D1D5DB;
            --border-color: #374151;
            --sidebar-bg: #0F172A;
            --sidebar-hover: #1E293B;
            --navbar-bg: #1F2937;
        }

       
        
        /* Modern Navbar */
        .navbar {
            background: var(--navbar-bg) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            height: 70px;
            padding: 0 2rem;
            transition: var(--transition);
            z-index: 1040;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-primary) !important;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar-brand i {
            color: var(--primary-color);
            font-size: 1.75rem;
        }

        .navbar-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .theme-toggle {
            background: var(--light-card);
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.2rem;
            color: var(--light-text);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body.dark-mode .theme-toggle {
            background: var(--dark-card);
            border-color: #4B5563;
            color: var(--dark-text);
        }
        .theme-toggle:hover {
            transform: scale(1.05);
        }

        .theme-toggle i {
            font-size: 1.5rem;
            transition: color 0.3s;
        }
        .theme-toggle i.fa-sun {
            color: #FCD34D;
        }
        

        .theme-toggle i.fa-sun {
            color: var(--primary-color);
        }

        .theme-toggle i.fa-moon {
            color: var(--primary-color);
        }
        body.dark-mode .theme-toggle i.fa-sun {
            color: #FCD34D;
        }
        body.dark-mode .theme-toggle i.fa-moon {
            color: #FCD34D;
        }

        .sidebar-toggle {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 1.2rem;
            padding: 0.5rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .sidebar-toggle:hover {
            background: var(--primary-color);
            color: white;
        }

        /* Modern Sidebar */
        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: #E5E7EB;
            width: 280px;
            position: fixed;
            top: 70px;
            right: 0;
            z-index: 1030;
            transition: var(--transition);
            border-left: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
            overflow-y: auto;
        }

        .sidebar.hide {
            right: -280px;
        }

        .sidebar-header {
            padding: 2rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }

        .sidebar-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #F9FAFB;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-title i {
            color: var(--secondary-color);
            font-size: 1.5rem;
        }

        .sidebar .nav {
            padding: 0 1rem;
        }

        .sidebar .nav-item {
            margin-bottom: 0rem;
        }

        .sidebar .nav-link {
            color: #D1D5DB;
            padding: 0.875rem 1.25rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.875rem;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            transition: width 0.3s ease;
            z-index: -1;
        }

        .sidebar .nav-link:hover {
            color: #FFFFFF;
            background: var(--sidebar-hover);
            transform: translateX(-5px);
        }

        .sidebar .nav-link:hover::before {
            width: 4px;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #FFFFFF;
            box-shadow: var(--shadow);
            transform: translateX(-5px);
        }

        .sidebar .nav-link.active::before {
            width: 4px;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Content Area */
        .content {
            margin-right: 280px;
            margin-top: 70px;
            padding: 2rem;
            transition: var(--transition);
            min-height: calc(100vh - 70px);
        }

        /* Theme Dropdown */
        .theme-dropdown {
            display: none;
            position: fixed;
            top: 80px;
            left: 2rem;
            z-index: 9999;
            min-width: 200px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            padding: 0.5rem 0;
            transition: var(--transition);
        }

        .theme-dropdown .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            color: var(--text-primary);
            background: transparent;
            border: none;
            font-size: 0.95rem;
            cursor: pointer;
            border-radius: 8px;
            margin: 0 0.5rem;
            transition: var(--transition);
            outline: none;
            text-align: right;
            width: calc(100% - 1rem);
        }

        .theme-dropdown .dropdown-item svg {
            width: 1.2em;
            height: 1.2em;
            stroke-width: 2;
            flex-shrink: 0;
        }

        .theme-dropdown .dropdown-item:hover,
        .theme-dropdown .dropdown-item:focus {
            background: var(--primary-color);
            color: white;
        }

        .theme-dropdown .dropdown-item.selected {
            background: var(--secondary-color);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .navbar {
                padding: 0 0.5rem;
            }
            .navbar-brand {
                font-size: 1.1rem;
            }
            .navbar-controls {
                gap: 0.5rem;
            }
            .sidebar {
                right: -280px;
                top: 70px;
                height: calc(100vh - 70px);
                width: 280px;
                z-index: 1040;
                transition: right 0.3s;
            }
            .sidebar.show {
                right: 0;
            }
            .sidebar-backdrop {
                display: block;
            }
            .content {
                margin-right: 0 !important;
                padding: 0.5rem;
            }
        }
        @media (max-width: 600px) {
            .navbar {
                padding: 0 0.25rem;
            }
            .navbar-brand {
                font-size: 1rem;
            }
            .sidebar {
                width: 90vw;
                min-width: 180px;
                max-width: 320px;
            }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1029;
            backdrop-filter: blur(2px);
        }

        /* Card Improvements */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            background: var(--card-bg);
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        /* Scrollbar Styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Animation for sidebar items */
        .sidebar .nav-item {
            animation: slideInRight 0.3s ease forwards;
            opacity: 0;
            transform: translateX(20px);
        }

        .sidebar .nav-item:nth-child(1) { animation-delay: 0.1s; }
        .sidebar .nav-item:nth-child(2) { animation-delay: 0.15s; }
        .sidebar .nav-item:nth-child(3) { animation-delay: 0.2s; }
        .sidebar .nav-item:nth-child(4) { animation-delay: 0.25s; }
        .sidebar .nav-item:nth-child(5) { animation-delay: 0.3s; }
        .sidebar .nav-item:nth-child(6) { animation-delay: 0.35s; }
        .sidebar .nav-item:nth-child(7) { animation-delay: 0.4s; }
        .sidebar .nav-item:nth-child(8) { animation-delay: 0.45s; }
        .sidebar .nav-item:nth-child(9) { animation-delay: 0.5s; }
        .sidebar .nav-item:nth-child(10) { animation-delay: 0.55s; }
        .sidebar .nav-item:nth-child(11) { animation-delay: 0.6s; }
        .sidebar .nav-item:nth-child(12) { animation-delay: 0.65s; }
        .sidebar .nav-item:nth-child(13) { animation-delay: 0.7s; }
        .sidebar .nav-item:nth-child(14) { animation-delay: 0.75s; }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>

<body>
    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="navbar-brand">
                <i class="fas fa-store"></i>
                <span>افاق ستور</span>
            </div>
            
            <div class="navbar-controls">
                <div class="theme-toggle" id="darkmode">
                    <span class="icon" id="theme-icon-header">🌙</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Theme Dropdown -->
    <div class="theme-dropdown" id="themeDropdownMenu">
        <button class="dropdown-item" data-theme="light" type="button">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
            </svg>
            <span>الوضع الفاتح</span>
        </button>
        <button class="dropdown-item selected" data-theme="dark" type="button">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"/>
            </svg>
            <span>الوضع الداكن</span>
        </button>
        <button class="dropdown-item" data-theme="default" type="button">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 8 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 8a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 8 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09c0 .66.38 1.26 1 1.51a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 8c.66 0 1.26.38 1.51 1H21a2 2 0 1 1 0 4h-.09c-.66 0-1.26.38-1.51 1z"/>
            </svg>
            <span>النظام الافتراضي</span>
        </button>
    </div>

    <script>
        // Global theme functions
        function enableDark() {
            $('body').addClass('dark-mode');
            $('.table').addClass('table-dark');
            $('.form-control, .form-select').css({
                'background': 'var(--card-bg)',
                'color': 'var(--text-primary)',
                'border-color': 'var(--border-color)'
            });
            $('.modal-content').css({
                'background': 'var(--card-bg)',
                'color': 'var(--text-primary)'
            });
            $('#darkmode i').removeClass('fa-sun').addClass('fa-moon');
            $('#theme-icon-header').text('☀️');
        }

        function disableDark() {
            $('body').removeClass('dark-mode');
            $('.table').removeClass('table-dark');
            $('.form-control, .form-select').css({
                'background': '',
                'color': '',
                'border-color': ''
            });
            $('.modal-content').css({
                'background': '',
                'color': ''
            });
            $('#darkmode i').removeClass('fa-moon').addClass('fa-sun');
            $('#theme-icon-header').text('🌙');
        }

        $(document).ready(function() {
            // Sidebar toggle functionality
            $('#sidebarToggle').on('click', function() {
                $('#sidebar').toggleClass('show');
                if ($('#sidebar').hasClass('show')) {
                    $('#sidebarBackdrop').show();
                } else {
                    $('#sidebarBackdrop').hide();
                }
            });

            $('#sidebarBackdrop').on('click', function() {
                $('#sidebar').removeClass('show');
                $(this).hide();
            });

            // Theme dropdown functionality
            $('#darkmode').on('click', function(e) {
                e.stopPropagation();
                $('#themeDropdownMenu').fadeToggle(200);
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#themeDropdownMenu, #darkmode').length) {
                    $('#themeDropdownMenu').fadeOut(200);
                }
            });

            $('#themeDropdownMenu .dropdown-item').on('click', function() {
                $('#themeDropdownMenu .dropdown-item').removeClass('selected');
                $(this).addClass('selected');
                $('#themeDropdownMenu').fadeOut(200);
                
                var theme = $(this).data('theme');
                if (theme === 'dark') {
                    enableDark();
                    localStorage.setItem('darkmode', 'on');
                } else if (theme === 'light' || theme === 'default') {
                    disableDark();
                    localStorage.setItem('darkmode', 'off');
                }
            });

            // Initialize theme from localStorage
            if (localStorage.getItem('darkmode') === 'on') {
                enableDark();
                $('#themeDropdownMenu .dropdown-item[data-theme="dark"]').addClass('selected');
                $('#themeDropdownMenu .dropdown-item[data-theme="light"]').removeClass('selected');
            }

            // Smooth scrolling for sidebar
            $('.sidebar .nav-link').on('click', function(e) {
                if ($(window).width() < 992) {
                    $('#sidebar').removeClass('show');
                    $('#sidebarBackdrop').hide();
                }
            });

            // Add loading animation
            $('.sidebar .nav-link').on('click', function() {
                if (!$(this).hasClass('active')) {
                    $(this).append('<i class="fas fa-spinner fa-spin ms-auto"></i>');
                }
            });
        });
    </script>