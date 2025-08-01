
<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $brand) {
        $stmt = $conn->prepare("INSERT INTO partners_requests (name, email, brand, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $brand, $message);
        if ($stmt->execute()) {
            $_SESSION['successMessage'] = 'تم إرسال طلبك بنجاح، سنقوم بالتواصل معك قريباً.';
        } else {
            $_SESSION['errorMessage'] = 'حدث خطأ أثناء الإرسال، حاول مرة أخرى.';
        }
        $stmt->close();
    } else {
        $_SESSION['errorMessage'] = 'يرجى ملء جميع الحقول المطلوبة.';
    }
    header("Location: cta.php");
    exit;
}

// عرض النموذج فقط إذا لم يكن هناك POST
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>كن شريكاً معنا</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #4facfe;
            --warning-color: #43e97b;
            --danger-color: #ff6b6b;
            --text-primary: #2d3748;
            --text-secondary: #4a5568;
            --text-muted: #718096;
            --text-light: #a0aec0;
            --bg-primary: #ffffff;
            --bg-secondary: #f7fafc;
            --bg-dark: #1a202c;
            --bg-card: #ffffff;
            --border-color: #e2e8f0;
            --border-light: #f1f5f9;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --radius: 0.5rem;
            --transition: all 0.3s ease;
            --max-width: 1400px;
        }
        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            background: var(--bg-secondary);
            color: var(--text-primary);
            padding: 2rem;
        }
        .form-container {
            max-width: 600px;
            margin: auto;
            background: var(--bg-card);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-light);
        }
        h1 {
            text-align: center;
            margin-bottom: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        label {
            display: block;
            margin-bottom: 0.25rem;
            font-weight: 600;
            color: var(--text-secondary);
        }
        input,
        textarea {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            transition: var(--transition);
            background: var(--bg-primary);
        }
        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
        }
        button {
            width: 100%;
            padding: 0.75rem;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
        }
        button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div class="form-container">
    <?php
    if (isset($_SESSION['successMessage'])) {
        echo '<div style="background: var(--success-gradient); color: white; padding: 1rem; border-radius: var(--radius); margin-bottom: 1rem; text-align: center; font-weight: bold;">'.$_SESSION['successMessage'].'</div>';
        unset($_SESSION['successMessage']);
    }
    if (isset($_SESSION['errorMessage'])) {
        echo '<div style="background: var(--danger-color); color: white; padding: 1rem; border-radius: var(--radius); margin-bottom: 1rem; text-align: center; font-weight: bold;">'.$_SESSION['errorMessage'].'</div>';
        unset($_SESSION['errorMessage']);
    }
    ?>
    <h1>كن شريكاً معنا</h1>
    <form method="post" action="cta.php">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" required>
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" required>
        <label for="brand">اسم العلامة التجارية</label>
        <input type="text" id="brand" name="brand" required>
        <label for="message">رسالة (اختياري)</label>
        <textarea id="message" name="message" rows="4"></textarea>
        <button type="submit">إرسال الطلب</button>
        <button type="button" onclick="history.back()" style="margin-top: 10px; background: #6c757d;">العودة</button>
    </form>
</div>
</body>
</html>
