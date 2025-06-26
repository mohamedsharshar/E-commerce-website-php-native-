<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php'; // الاتصال بالداتا بيز بـ mysqli
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المستخدمين</title>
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

    .container {
        margin: auto;
        width: 1200px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        direction: rtl;
        background-color: var(--card-bg);
        box-shadow: var(--shadow);
        border-radius: 8px;
        overflow: hidden;
        table-layout: fixed;
    }

    th, td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-color);
        text-align: center;
        color: var(--text-primary);
        font-size: 15px;
        vertical-align: middle; 
        word-break: break-word;
    }

    th {
        background-color: var(--primary-color);
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        text-align: center !important;
    }

    tbody tr:nth-child(even) {
        background-color: var(--main-bg);
    }

    tbody tr:hover {
        background-color: rgb(178 188 197 / 0.2);
        color: #fff;
        cursor: pointer;
        transition: 0.2s ease-in-out;
    }

    h1 {
        color: var(--primary-color);
        text-align: center;
        margin-top: 30px;
        font-size: 28px;
    }
</style>
</head>
<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>
    
    <div class="content">
    <?php 
    // إعداد متغيرات العنوان والمسار
    $page_title = 'المستخدمين';
    $breadcrumb = [
        ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
        ['title' => 'المستخدمين', 'url' => 'users.php']
    ];
    ?>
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
        <h1>المستخدمين</h1>
        <div class="users-table">
            <div class="container">
                <table>
                    <thead >
                        <tr>
                            <th>id</th>
                            <th>اسم المستخدم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الحالة</th>
                            <th>تاريخ التسجيل</th>
                            <th>آخر تعديل</th>
                            <th>الأجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM users ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        $index = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($user = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $index++ . '</td>';
                                echo '<td>' . htmlspecialchars($user['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                                echo '<td>' . ($user['is_active'] ? 'مفعل' : 'غير مفعل') . '</td>';
                                echo '<td>' . htmlspecialchars($user['created_at']) . '</td>';
                                echo '<td>' . htmlspecialchars($user['updated_at']) . '</td>';
                                echo '<td>' .
                                    '<div style="display:flex; justify-content:center;">'.
                                        '<form method="post" action="toggle_user.php" style="display:inline;">'
                                        .'<input type="hidden" name="user_id" value="'.(int)$user['id'].'">'
                                        .'<button type="submit" name="toggle_active" title="'.($user['is_active'] ? 'إلغاء التفعيل' : 'تفعيل').'" style="background:transparent;border:none;cursor:pointer;color:'.($user['is_active'] ? '#38A169' : '#E53E3E').';margin:0 2px;">'
                                        .'<i class="fa '.($user['is_active'] ? 'fa-toggle-on' : 'fa-toggle-off').'"></i>'
                                        .'</button>'
                                        .'</form>'
                                        .'<button title="إضافة" style="background:transparent;border:none;cursor:pointer;color:var(--primary-color);margin:0 2px;"><i class="fa fa-plus"></i></button>' .
                                        '<button title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>' .
                                        '<button title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                                    '</div>' .
                                '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6">لا يوجد مستخدمين</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include './includes/footer.php'; ?>
</body>
</html>
