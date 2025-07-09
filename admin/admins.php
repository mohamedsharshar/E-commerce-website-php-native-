<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

// إعداد متغيرات العنوان والمسار
$page_title = 'إدارة الأدمن';
$breadcrumb = [
    ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
    ['title' => 'إدارة الأدمن', 'url' => 'admins.php']
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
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

        .add-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .add-btn:hover {
            background-color: var(--secondary-color);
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
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-top: 30px;
            font-size: 28px;
        }

        .edit-btn,
        .delete-btn {
            display: inline-block;
            padding: 7px 13px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 6px;
            font-size: 16px;
            margin: 0 2px;
            color: #fff;
            transition: background 0.2s;
        }

        .edit-btn {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        }

        .delete-btn {
            background: linear-gradient(135deg, var(--error-color), #C53030);
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, #C53030, var(--error-color));
        }

        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 15px;
            text-align: center;
        }

        .alert-success {
            background: var(--success-color);
            color: #fff;
        }

        .alert-danger {
            background: var(--error-color);
            color: #fff;
        }

         @media (max-width: 1300px) {
            .container { width: 98%; padding: 10px; }
        }
        @media (max-width: 900px) {
            .container { width: 100% !important; padding: 0 8px; }
            table th, table td { font-size: 13px; padding: 8px 6px; }
            h1 { font-size: 22px; }
        }
        @media (max-width: 700px) {
            .container { width: 100%; padding: 2px; }
            table th:nth-child(1),
            table td:nth-child(1), /* id */
            table th:nth-child(5),
            table td:nth-child(5), /* تاريخ الإنشاء */
            table th:nth-child(6),
            table td:nth-child(6)  /* آخر تعديل */
            { display: none; }
            table th, table td { font-size: 12px; padding: 6px 4px; }
            .edit-btn, .delete-btn { font-size: 12px !important; padding: 8px 10px !important; }
        }
        @media (max-width: 500px) {
            .container { padding: 0 2px; }
            .admins-table { width: 100vw !important; min-width: 0; }
            .admins-table table { min-width: 350px; }
            table { min-width: 350px; width: 100%; display: table; }
            table thead { font-size: 11px; }
            table th, table td { font-size: 11px; padding: 4px 2px; }
            .d-flex { flex-direction: column !important; align-items: stretch !important; }
            .edit-btn, .delete-btn { font-size: 11px !important; padding: 6px 6px !important; }
        }
        /* منع خروج الجدول عن الصفحة في الرسبونسف */
        .admins-table {
            width: 100%;
            max-width: 100vw;
            overflow-x: auto;
            padding-bottom: 8px;
        }
        .admins-table table {
            min-width: 600px;
            width: 100%;
            max-width: 100%;
            display: table;
        }
        @media (max-width: 700px) {
            .admins-table table { min-width: 500px; }
        }
        @media (max-width: 500px) {
            .admins-table { width: 100vw !important; min-width: 0; }
            .admins-table table { min-width: 350px; }
        }
    </style>
</head>

<body>
    <?php include './includes/header.php'; ?>
    <?php include './includes/sidebar.php'; ?>

    <div class="content">
        <?php
        // إعداد متغيرات العنوان والمسار
        $page_title = 'إدارة الأدمن';
        $breadcrumb = [
            ['title' => 'لوحة التحكم', 'url' => 'dashboard.php'],
            ['title' => 'إدارة الأدمن', 'url' => 'admins.php']
        ];
        ?>
        <div class="container">
            <!-- Add Admin Button -->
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
                        data-bs-target="#addAdminModal"
                        style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 15px rgba(0, 209, 161, 0.3);">
                    <i class="fa fa-plus me-2"></i>إضافة أدمن جديد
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
      

        <!-- Add Admin Modal -->
        <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="addAdminModalLabel" style="font-weight: 600;">
                            <i class="fa fa-user-plus me-2"></i>إضافة أدمن جديد
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" action="insert_admin.php" class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user me-2"></i>اسم الأدمن
                                    </label>
                                    <input type="text" 
                                           id="name"
                                           name="name" 
                                           placeholder="أدخل اسم الأدمن" 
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
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user-shield me-2"></i>الصلاحية
                                    </label>
                                    <select id="role" 
                                            name="role" 
                                            required 
                                            style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                            onfocus="this.style.borderColor='var(--primary-color)'"
                                            onblur="this.style.borderColor='var(--border-color)'">
                                        <option value="">اختر الصلاحية</option>
                                        <option value="admin">أدمن</option>
                                        <option value="superadmin">سوبر أدمن</option>
                                    </select>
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
                                            style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(0, 209, 161, 0.3);"
                                            onmouseover="this.style.transform='translateY(-2px)'"
                                            onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fa fa-plus me-2"></i>إضافة الأدمن
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Admin Modal -->
        <div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="editAdminModalLabel" style="font-weight: 600;">
                            <i class="fa fa-edit me-2"></i>تعديل بيانات الأدمن
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" action="update_admin.php" class="row g-3">
                            <input type="hidden" id="edit_admin_id" name="admin_id">
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user me-2"></i>اسم الأدمن
                                    </label>
                                    <input type="text" 
                                           id="edit_name"
                                           name="name" 
                                           placeholder="أدخل اسم الأدمن" 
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
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_role" style="color: var(--text-primary); font-weight: 500; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user-shield me-2"></i>الصلاحية
                                    </label>
                                    <select id="edit_role" 
                                            name="role" 
                                            required 
                                            style="width: 100%; padding: 12px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: border-color 0.3s; outline: none;"
                                            onfocus="this.style.borderColor='var(--primary-color)'"
                                            onblur="this.style.borderColor='var(--border-color)'">
                                        <option value="">اختر الصلاحية</option>
                                        <option value="admin">أدمن</option>
                                        <option value="superadmin">سوبر أدمن</option>
                                    </select>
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

        <!-- Delete Admin Modal -->
        <div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-labelledby="deleteAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(135deg, var(--error-color), #C53030); color: white; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title" id="deleteAdminModalLabel" style="font-weight: 600;">
                            <i class="fa fa-exclamation-triangle me-2"></i>تأكيد الحذف
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px; text-align: center;">
                        <div style="margin-bottom: 20px;">
                            <i class="fa fa-user-times" style="font-size: 48px; color: var(--error-color); margin-bottom: 15px;"></i>
                        </div>
                        <h6 style="color: var(--text-primary); margin-bottom: 15px;">هل أنت متأكد من حذف هذا الأدمن؟</h6>
                        <p style="color: var(--text-secondary); margin-bottom: 20px;">
                            سيتم حذف الأدمن: <strong id="delete_admin_name" style="color: var(--text-primary);"></strong><br>
                            البريد الإلكتروني: <strong id="delete_admin_email" style="color: var(--text-primary);"></strong>
                        </p>
                        <p style="color: var(--warning-color); font-size: 14px; font-weight: 500;">
                            <i class="fa fa-warning me-2"></i>هذا الإجراء لا يمكن التراجع عنه!
                        </p>
                    </div>
                    <div class="modal-footer" style="border-top: none; padding: 20px 30px 30px; justify-content: center;">
                        <form method="POST" action="delete_admin.php" style="display: inline;">
                            <input type="hidden" id="delete_admin_id" name="admin_id">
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
                                <i class="fa fa-trash me-2"></i>حذف الأدمن
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <h1>إدارة الأدمن</h1>
        <div class="admins-table">
            <div class="container">
                <table>
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>اسم الأدمن</th>
                            <th>البريد الإلكتروني</th>
                            <th>الصلاحية</th>
                            <th>تاريخ الإنشاء</th>
                            <th>آخر تعديل</th>
                            <th>الأجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM admins ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        $index = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($admin = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $index++ . '</td>';
                                echo '<td>' . htmlspecialchars($admin['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($admin['email']) . '</td>';
                                echo '<td>' . ($admin['role'] == 'superadmin' ? 'سوبر أدمن' : 'أدمن') . '</td>';
                                echo '<td>' . htmlspecialchars($admin['created_at']) . '</td>';
                                echo '<td>' . htmlspecialchars($admin['updated_at']) . '</td>';
                                echo '<td>' .
                                    '<div style="display:flex; justify-content:center;">' .
                                        '<button type="button" class="edit-btn" data-bs-toggle="modal" data-bs-target="#editAdminModal" onclick="openEditModal(' . $admin['id'] . ', ' . json_encode($admin['name']) . ', ' . json_encode($admin['email']) . ', ' . json_encode($admin['role']) . ')" title="تعديل"><i class="fa fa-edit"></i></button>' .
                                        '<button type="button" class="delete-btn" data-bs-toggle="modal" data-bs-target="#deleteAdminModal" onclick="openDeleteModal(' . $admin['id'] . ', ' . json_encode($admin['name']) . ', ' . json_encode($admin['email']) . ')" title="حذف"><i class="fa fa-trash"></i></button>' .
                                    '</div>' .
                                '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="7">لا يوجد أدمن</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
    <script>
    function resetModalForm() {
        document.querySelector('#addAdminModal form').reset();
        // Reset border colors
        document.querySelectorAll('#addAdminModal input, #addAdminModal select').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    
    function resetEditModalForm() {
        document.querySelector('#editAdminModal form').reset();
        // Reset border colors
        document.querySelectorAll('#editAdminModal input, #editAdminModal select').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    
    function openEditModal(adminId, adminName, adminEmail, adminRole) {
        // Populate the edit form with admin data
        document.getElementById('edit_admin_id').value = adminId;
        document.getElementById('edit_name').value = adminName;
        document.getElementById('edit_email').value = adminEmail;
        document.getElementById('edit_role').value = adminRole;
        
        // Clear password fields
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_confirm_password').value = '';
        
        // Reset border colors
        document.querySelectorAll('#editAdminModal input, #editAdminModal select').forEach(input => {
            input.style.borderColor = 'var(--border-color)';
        });
    }
    
    function openDeleteModal(adminId, adminName, adminEmail) {
        // Populate the delete confirmation modal with admin data
        document.getElementById('delete_admin_id').value = adminId;
        document.getElementById('delete_admin_name').textContent = adminName;
        document.getElementById('delete_admin_email').textContent = adminEmail;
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
        var addModal = bootstrap.Modal.getInstance(document.getElementById('addAdminModal'));
        var editModal = bootstrap.Modal.getInstance(document.getElementById('editAdminModal'));
        var deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteAdminModal'));
        if (addModal) {
            addModal.hide();
        }
        if (editModal) {
            editModal.hide();
        }
        if (deleteModal) {
            deleteModal.hide();
        }
    });
    <?php endif; ?>
    </script>

    <?php include './includes/footer.php'; ?>
</body>

</html>


