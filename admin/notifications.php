<?php
// إعدادات الكوكيز للسيشن
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_name('admin_session');
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// جعل كل الإشعارات مقروءة
if (isset($_POST['mark_all_read'])) {
    mysqli_query($conn, "UPDATE notifications SET is_read=1");
    $_SESSION['success'] = 'تم تعليم كل الإشعارات كمقروءة';
    header('Location: notifications.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإشعارات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }
        body.dark-mode {
            --primary-color: #1DD1A1;
            --secondary-color: #8B5CF6;
            --accent-color: #3B82F6;
            --main-bg: #181A1B;
            --card-bg: #23272A;
            --text-primary: #F1F5F9;
            --text-secondary: #A0AEC0;
            --border-color: #2D3748;
            --error-color: #F87171;
            --success-color: #34D399;
            --warning-color: #FBBF24;
        }
        body.dark-mode {
            background: var(--main-bg);
        }
       
        body.dark-mode .notification-item {
            background: var(--card-bg);
            color: var(--text-primary);
            border-right: 6px solid var(--primary-color);
        }
        body.dark-mode .notification-item.unread {
            background: #23272A;
            border-right: 6px solid var(--accent-color);
        }
        body.dark-mode .notification-message {
            color: var(--text-primary);
        }
        body.dark-mode .notification-date {
            color: var(--text-secondary);
        }
        body.dark-mode .alert-success {
            background: var(--success-color) !important;
            color: #fff !important;
        }
        body.dark-mode .mark-all-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: #fff;
        }
        body.dark-mode h5, body.dark-mode small, body.dark-mode a {
            color: var(--text-primary) !important;
        }
        body.dark-mode {
            scrollbar-color: #444 #23272A;
        }
        .container { margin: auto; width: 900px; }
        .notification-list { margin-top: 30px; }
        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            background: var(--card-bg);
            border-radius: 8px;
            box-shadow: var(--shadow);
            padding: 18px 20px;
            margin-bottom: 16px;
            border-right: 6px solid var(--primary-color);
            transition: background 0.2s;
        }
        .notification-item.unread {
            background: #e6fcf5;
            border-right: 6px solid var(--accent-color);
        }
        .notification-icon {
            font-size: 22px;
            margin-top: 2px;
        }
        .notification-message {
            flex: 1;
            color: var(--text-primary);
            font-size: 16px;
        }
        .notification-date {
            color: var(--text-secondary);
            font-size: 13px;
            margin-top: 2px;
        }
        .mark-all-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 18px;
            float: left;
            box-shadow: 0 4px 15px rgba(29, 209, 161, 0.13);
            cursor: pointer;
        }
    </style>
</head>
<body>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<div class="content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5>الإشعارات</h5>
                <small><a href="dashboard.php" style="color: var(--primary-color); text-decoration: none;">لوحة التحكم</a> &gt; الإشعارات</small>
            </div>
            <form method="post">
                <button type="submit" name="mark_all_read" class="mark-all-btn"><i class="fa fa-check-double me-2"></i>تعليم الكل كمقروء</button>
            </form>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                <i class="fa fa-check-circle me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <div class="notification-list">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM notifications ORDER BY created_at DESC");
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $icon = 'fa-bell';
                    if ($row['type'] === 'order') $icon = 'fa-shopping-cart';
                    if ($row['type'] === 'review') $icon = 'fa-star';
                    if ($row['type'] === 'user') $icon = 'fa-user';
                    echo '<div class="notification-item' . ($row['is_read'] ? '' : ' unread') . '">';
                    echo '<span class="notification-icon"><i class="fa ' . $icon . '"></i></span>';
                    echo '<div class="notification-message">' . htmlspecialchars($row['message']) . '<div class="notification-date">' . htmlspecialchars($row['created_at']) . '</div></div>';
                    echo '</div>';
                }
            } else {
                echo '<div style="text-align:center;color:var(--text-secondary);margin-top:40px;">لا يوجد إشعارات بعد.</div>';
            }
            ?>
        </div>
    </div>
</div>
<?php include './includes/footer.php'; ?>
<script>
$(document).ready(function(){
    function applyCustomTableDark(){
        $('.custom-table').css({
            'background':'#23272f',
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table th').css({
            'background':'#1DD1A1',
            'color':'#fff',
            'border-color':'#444'
        });
        $('.custom-table td').css({
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','#23272f');
        $('.custom-table tbody tr:hover').css('background','#333');
    }
    function removeCustomTableDark(){
        $('.custom-table').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table th').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table td').css({
            'color':'',
            'border-color':''
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','');
        $('.custom-table tbody tr:hover').css('background','');
    }
    if(localStorage.getItem('darkmode')==='on') applyCustomTableDark();
    window.enableDark = (function(orig){
        return function(){ orig && orig(); applyCustomTableDark(); };
    })(window.enableDark);
    window.disableDark = (function(orig){
        return function(){ orig && orig(); removeCustomTableDark(); };
    })(window.disableDark);
});

// Dark mode toggle logic
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleDarkMode');
    const icon = document.getElementById('darkModeIcon');
    // Load preference
    if (localStorage.getItem('darkMode') === 'enabled') {
        document.body.classList.add('dark-mode');
        icon.textContent = '☀️';
    }
    toggleBtn.addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('darkMode', 'enabled');
            icon.textContent = '☀️';
        } else {
            localStorage.setItem('darkMode', 'disabled');
            icon.textContent = '🌙';
        }
    });
});
</script>
</body>
</html> 