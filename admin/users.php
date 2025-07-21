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
require_once '../config.php';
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

        th,
        td {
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
        <div class="container">
            <!-- Add User Button -->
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
                <button type="button" 
                        class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#addUserModal"
                        style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);">
                    <i class="fa fa-plus me-2"></i>إضافة مستخدم جديد
                </button>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background: var(--success-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="background: var(--error-color); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: none;">
                    <i class="fa fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Add User Modal -->
        <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="addUserModalLabel" style="font-weight: 600;">
                            <i class="fa fa-user-plus me-2"></i>إضافة مستخدم جديد
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" action="insert_users.php" class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user me-2"></i>اسم المستخدم
                                    </label>
                                    <input type="text" 
                                           id="name"
                                           name="name" 
                                           placeholder="أدخل اسم المستخدم" 
                                           required 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-envelope me-2"></i>البريد الإلكتروني
                                    </label>
                                    <input type="email" 
                                           id="email"
                                           name="email" 
                                           placeholder="أدخل البريد الإلكتروني" 
                                           required 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-lock me-2"></i>كلمة المرور
                                    </label>
                                    <input type="password" 
                                           id="password"
                                           name="password" 
                                           placeholder="أدخل كلمة المرور" 
                                           required 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="confirm_password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-lock me-2"></i>تأكيد كلمة المرور
                                    </label>
                                    <input type="password" 
                                           id="confirm_password"
                                           name="confirm_password" 
                                           placeholder="أعد إدخال كلمة المرور" 
                                           required 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                    <button type="button" 
                                            onclick="resetModalForm()" 
                                            style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;"
                                            onmouseover="this.style.background='#5a6c7d'"
                                            onmouseout="this.style.background='var(--text-secondary)'">
                                        <i class="fa fa-refresh me-2"></i>إعادة تعيين
                                    </button>
                                    <button type="submit" 
                                            name="add" 
                                            style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);"
                                            onmouseover="this.style.transform='translateY(-2px)'"
                                            onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fa fa-plus me-2"></i>إضافة المستخدم
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit User Modal -->
        <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="editUserModalLabel" style="font-weight: 600;">
                            <i class="fa fa-edit me-2"></i>تعديل بيانات المستخدم
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" action="update_user.php" class="row g-3">
                            <input type="hidden" id="edit_user_id" name="user_id">
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user me-2"></i>اسم المستخدم
                                    </label>
                                    <input type="text" 
                                           id="edit_name"
                                           name="name" 
                                           placeholder="أدخل اسم المستخدم" 
                                           required 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_email" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-envelope me-2"></i>البريد الإلكتروني
                                    </label>
                                    <input type="email" 
                                           id="edit_email"
                                           name="email" 
                                           placeholder="أدخل البريد الإلكتروني" 
                                           required 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-lock me-2"></i>كلمة المرور الجديدة (اختياري)
                                    </label>
                                    <input type="password" 
                                           id="edit_password"
                                           name="password" 
                                           placeholder="اتركها فارغة إذا لم ترد تغييرها" 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_confirm_password" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-lock me-2"></i>تأكيد كلمة المرور
                                    </label>
                                    <input type="password" 
                                           id="edit_confirm_password"
                                           name="confirm_password" 
                                           placeholder="أعد إدخال كلمة المرور الجديدة" 
                                           style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                           onfocus="this.style.borderColor='var(--primary-color)'"
                                           onblur="this.style.borderColor='var(--border-color)'">
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                                    <button type="button" 
                                            onclick="resetEditModalForm()" 
                                            style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;"
                                            onmouseover="this.style.background='#5a6c7d'"
                                            onmouseout="this.style.background='var(--text-secondary)'">
                                        <i class="fa fa-refresh me-2"></i>إعادة تعيين
                                    </button>
                                    <button type="submit" 
                                            name="update" 
                                            style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);"
                                            onmouseover="this.style.transform='translateY(-2px)'"
                                            onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fa fa-save me-2"></i>حفظ التعديلات
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete User Modal -->
        <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="deleteUserModalLabel" style="font-weight: 600;">
                            <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px; text-align: center;">
                        <div style="margin-bottom: 20px;">
                            <i class="fa fa-user-times" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                        </div>
                        <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا المستخدم؟</h6>
                        <p style="color: var(--text-secondary); margin-bottom: 20px;">
                            سيتم حذف المستخدم: <strong id="delete_user_name" style="color: var(--text-primary);"></strong><br>
                            البريد الإلكتروني: <strong id="delete_user_email" style="color: var(--text-primary);"></strong>
                        </p>
                        <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                            <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                        </p>
                    </div>
                    <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                        <form method="POST" action="delete_user.php" style="display: inline;">
                            <input type="hidden" id="delete_user_id" name="user_id">
                            <button type="button" 
                                    class="btn btn-secondary" 
                                    data-bs-dismiss="modal"
                                    style="background: var(--text-secondary); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; font-weight: 500; transition: background 0.3s;"
                                    onmouseover="this.style.background='#5a6c7d'"
                                    onmouseout="this.style.background='var(--text-secondary)'">
                                <i class="fa fa-times me-2"></i>إلغاء
                            </button>
                            <button type="submit" 
                                    name="delete" 
                                    style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);"
                                    onmouseover="this.style.transform='translateY(-2px)'"
                                    onmouseout="this.style.transform='translateY(0)'">
                                <i class="fa fa-trash me-2"></i>حذف المستخدم
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <h1>المستخدمين</h1>
        <div class="users-table">
            <div class="container">
                <table class="custom-table">
                    <thead>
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
                                    '<div style="display:flex; justify-content:center;">' .
                                        '<form method="post" action="toggle_user.php" style="display:inline;">'
                                    . '<input type="hidden" name="user_id" value="' . (int)$user['id'] . '">'
                                    . '<button type="submit" name="toggle_active" title="' . ($user['is_active'] ? 'إلغاء التفعيل' : 'تفعيل') . '" style="background:transparent;border:none;cursor:pointer;color:' . ($user['is_active'] ? '#38A169' : '#E53E3E') . ';margin:0 2px;">'
                                    . '<i class="fa ' . ($user['is_active'] ? 'fa-toggle-on' : 'fa-toggle-off') . '"></i>'
                                    . '</button>'
                                    . '</form>'
                                    . '<button type="button" data-bs-toggle="modal" data-bs-target="#editUserModal" onclick="openEditModal(' . $user['id'] . ', \'' . htmlspecialchars($user['name'], ENT_QUOTES) . '\', \'' . htmlspecialchars($user['email'], ENT_QUOTES) . '\')" title="تعديل" style="background:transparent;border:none;cursor:pointer;color:#3B82F6;margin:0 2px;"><i class="fa fa-edit"></i></button>'
                                    . '<button type="button" data-bs-toggle="modal" data-bs-target="#deleteUserModal" onclick="openDeleteModal(' . $user['id'] . ', \'' . htmlspecialchars($user['name'], ENT_QUOTES) . '\', \'' . htmlspecialchars($user['email'], ENT_QUOTES) . '\')" title="حذف" style="background:transparent;border:none;cursor:pointer;color:#E53E3E;margin:0 2px;"><i class="fa fa-trash"></i></button>' .
                                    '</div>' .
                                '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="7">لا يوجد مستخدمين</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function resetModalForm() {
        document.querySelector('#addUserModal form').reset();
        // Reset border colors
        document.querySelectorAll('#addUserModal input').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    
    function resetEditModalForm() {
        document.querySelector('#editUserModal form').reset();
        // Reset border colors
        document.querySelectorAll('#editUserModal input').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    
    function openEditModal(userId, userName, userEmail) {
        // Populate the edit form with user data
        document.getElementById('edit_user_id').value = userId;
        document.getElementById('edit_name').value = userName;
        document.getElementById('edit_email').value = userEmail;
        
        // Clear password fields
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_confirm_password').value = '';
        
        // Reset border colors
        document.querySelectorAll('#editUserModal input').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    
    function openDeleteModal(userId, userName, userEmail) {
        // Populate the delete confirmation modal with user data
        document.getElementById('delete_user_id').value = userId;
        document.getElementById('delete_user_name').textContent = userName;
        document.getElementById('delete_user_email').textContent = userEmail;
    }
    
    // Password confirmation validation for add modal
    document.getElementById('confirm_password').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;
        
        if (password !== confirmPassword) {
            this.style.borderColor = 'var(--error-color)';
        } else {
            this.style.borderColor = 'var(--success-color)';
        }
    });
    
    // Password confirmation validation for edit modal
    document.getElementById('edit_confirm_password').addEventListener('input', function() {
        const password = document.getElementById('edit_password').value;
        const confirmPassword = this.value;
        
        if (password && confirmPassword && password !== confirmPassword) {
            this.style.borderColor = 'var(--error-color)';
        } else if (password && confirmPassword && password === confirmPassword) {
            this.style.borderColor = 'var(--success-color)';
        } else {
            this.style.borderColor = 'var(--border-color)';
        }
    });
    
    // Auto-close modal on successful form submission
    <?php if (isset($_SESSION['success'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        var addModal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
        var editModal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
        if (addModal) {
            addModal.hide();
        }
        if (editModal) {
            editModal.hide();
        }
    });
    <?php endif; ?>
    </script>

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
</script>

    <?php include './includes/footer.php'; ?>
</body>

</html>