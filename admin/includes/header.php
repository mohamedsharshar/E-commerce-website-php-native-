<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f6f7fb; }
        .sidebar {
            min-height: 100vh;
            background: #263544;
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
        .sidebar .nav-link, .sidebar .nav-link:visited {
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
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 1029;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(44,62,80,0.05);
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
        .approve-btn { background: #1de9b6; color: #fff; }
        .reject-btn { background: #a7a7a7; color: #fff; }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-light bg-white px-4 shadow-sm sticky-top">
    <div class="container-fluid">
        <button class="btn d-lg-none" id="sidebarToggle"><i class="fa fa-bars"></i></button>
        <span class="navbar-brand mb-0 h1">لوحة التحكم</span>
        <div>
            <i class="fa fa-sun me-3"></i>
            <i class="fa fa-cog me-3"></i>
            <i class="fa fa-bell me-3 position-relative">
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">3</span>
            </i>
            <i class="fa fa-user"></i>
        </div>
    </div>
</nav>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

</body>
</html> 