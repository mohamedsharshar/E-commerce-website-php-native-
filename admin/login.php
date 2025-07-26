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
require_once '../config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM admins WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        if ($admin['is_active'] != 1) {
            $error = "حساب الأدمن غير مفعل. يرجى الاتصال بالسوبر أدمن.";
        } elseif (password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $admin['email'];
            $_SESSION['role'] = $admin['role'];
            $_SESSION['admin_id'] = $admin['id']; 
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "كلمة المرور غير صحيحة.";
        }
    } else {
        $error = "البريد الإلكتروني غير مسجل.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الأدمن - افاق ستور</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <style>
        :root {
            --primary-color: #4F46E5;
            --primary-hover: #4338CA;
            --primary-light: #EEF2FF;
            --secondary-color: #06B6D4;
            --accent-color: #8B5CF6;
            --success-color: #10B981;
            --warning-color: #F59E0B;
            --error-color: #EF4444;
            
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-card: linear-gradient(145deg, rgba(255,255,255,0.98), rgba(255,255,255,0.92));
            --gradient-button: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            --gradient-text: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            
            --bg-primary: #0F172A;
            --bg-secondary: #1E293B;
            --card-bg: rgba(255, 255, 255, 0.98);
            --text-primary: #0F172A;
            --text-secondary: #64748B;
            --text-muted: #94A3B8;
            --border-color: #E2E8F0;
            --border-focus: var(--primary-color);
            
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-2xl: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
            
            --border-radius-sm: 8px;
            --border-radius: 16px;
            --border-radius-lg: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-fast: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cairo', sans-serif;
            padding: 1rem;
            position: relative;
            overflow: hidden;
            direction: rtl;
        }

        /* Enhanced Background */
        .background-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -2;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
        }

        .background-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 20%, rgba(79, 70, 229, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(6, 182, 212, 0.2) 0%, transparent 50%),
                        radial-gradient(circle at 20% 80%, rgba(139, 92, 246, 0.2) 0%, transparent 50%);
            animation: backgroundShift 20s ease-in-out infinite;
        }

        @keyframes backgroundShift {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
        }

        #bg-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
        }

        /* Floating Elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .floating-shape {
            position: absolute;
            opacity: 0.1;
            animation: floatComplex 25s infinite linear;
            border-radius: 50%;
            filter: blur(1px);
        }

        .floating-shape:nth-child(1) {
            top: 10%;
            left: 10%;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            animation-delay: 0s;
            animation-duration: 20s;
        }

        .floating-shape:nth-child(2) {
            top: 70%;
            right: 20%;
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg, var(--secondary-color), var(--accent-color));
            animation-delay: -7s;
            animation-duration: 25s;
        }

        .floating-shape:nth-child(3) {
            top: 40%;
            left: 80%;
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, var(--accent-color), var(--primary-color));
            animation-delay: -14s;
            animation-duration: 30s;
        }

        .floating-shape:nth-child(4) {
            top: 20%;
            right: 60%;
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, var(--success-color), var(--secondary-color));
            animation-delay: -3s;
            animation-duration: 18s;
        }

        @keyframes floatComplex {
            0% { transform: translateY(0px) translateX(0px) rotate(0deg) scale(1); }
            25% { transform: translateY(-40px) translateX(30px) rotate(90deg) scale(1.1); }
            50% { transform: translateY(-20px) translateX(-20px) rotate(180deg) scale(0.9); }
            75% { transform: translateY(30px) translateX(40px) rotate(270deg) scale(1.05); }
            100% { transform: translateY(0px) translateX(0px) rotate(360deg) scale(1); }
        }

        /* Main Container */
        .login-container {
            background: var(--gradient-card);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            padding: 1rem 3rem;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-xl);
            width: 100%;
            max-width: 480px;
            text-align: center;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            animation: containerEntrance 1s ease-out;
            overflow: hidden;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-button);
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
        }

        @keyframes containerEntrance {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-container:hover {
            box-shadow: var(--shadow-2xl);
            transform: translateY(-8px);
        }

        /* Header Section */
        .login-header {
            margin-bottom: 3rem;
            animation: headerFadeIn 1.2s ease-out 0.3s both;
        }

        @keyframes headerFadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 2rem;
            background: var(--gradient-button);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            animation: logoFloat 3s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-8px) scale(1.05); }
        }

        .brand-logo::before {
            content: '';
            position: absolute;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
            background: var(--gradient-button);
            border-radius: 50%;
            z-index: -1;
            opacity: 0.3;
            animation: logoRipple 3s ease-in-out infinite;
        }

        @keyframes logoRipple {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.2); opacity: 0; }
        }

        .brand-logo i {
            font-size: 2.5rem;
            color: white;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .login-title {
            color: var(--text-primary);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            background: var(--gradient-text);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.025em;
        }

        .login-subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 500;
            line-height: 1.6;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 2rem;
            text-align: right;
            position: relative;
            animation: formSlideIn 0.8s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.5s; }
        .form-group:nth-child(2) { animation-delay: 0.6s; }

        @keyframes formSlideIn {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-label {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
            display: block;
            margin-bottom: 0.875rem;
            transition: var(--transition);
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.2rem;
            transition: var(--transition);
            z-index: 2;
        }

        .form-input {
            width: 100%;
            padding: 18px 60px 18px 20px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-primary);
            font-size: 1.1rem;
            font-family: 'Cairo', sans-serif;
            font-weight: 500;
            transition: var(--transition);
            outline: none;
            position: relative;
        }

        .form-input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }

        .form-input:focus {
            border-color: var(--border-focus);
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            transform: translateY(-2px);
        }

        .form-input:focus + .input-icon {
            color: var(--border-focus);
            transform: translateY(-50%) scale(1.1);
        }

        .form-input:focus ~ .form-label {
            color: var(--border-focus);
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 20px;
            background: var(--gradient-button);
            color: #fff;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1.2rem;
            font-weight: 700;
            font-family: 'Cairo', sans-serif;
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: buttonSlideUp 0.8s ease-out 0.7s both;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @keyframes buttonSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.8s;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, var(--primary-hover) 0%, var(--secondary-color) 100%);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.4);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:active {
            transform: translateY(-2px);
        }

        .submit-btn:disabled {
            opacity: 0.8;
            cursor: not-allowed;
            transform: none;
        }

        .loading-spinner {
            display: none;
            width: 24px;
            height: 24px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
            margin-left: 12px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Error Message */
        .error-message {
            color: var(--error-color);
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: var(--border-radius);
            padding: 16px 20px;
            margin-bottom: 2rem;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            animation: errorShake 0.8s ease-in-out, errorFadeIn 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }

        .error-message::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--error-color);
        }

        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        @keyframes errorFadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Footer Elements */
        .forgot-password {
            margin-top: 2rem;
            text-align: center;
            animation: fadeInUp 1s ease-out 0.8s both;
        }

        .forgot-password a {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            padding: 8px 16px;
            border-radius: var(--border-radius-sm);
        }

        .forgot-password a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .forgot-password a:hover {
            color: var(--primary-hover);
            background: var(--primary-light);
        }

        .forgot-password a:hover::before {
            width: 100%;
        }

        .form-footer {
            margin-top: 2.5rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(226, 232, 240, 0.6);
            color: var(--text-muted);
            font-size: 0.95rem;
            font-weight: 500;
            animation: fadeInUp 1s ease-out 0.9s both;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .login-container {
                padding: 2.5rem 2rem;
                margin: 1rem;
                border-radius: var(--border-radius);
                max-width: 400px;
            }

            .login-title {
                font-size: 2rem;
            }

            .brand-logo {
                width: 80px;
                height: 80px;
            }

            .brand-logo i {
                font-size: 2rem;
            }

            .form-input {
                padding: 16px 50px 16px 16px;
                font-size: 1rem;
            }

            .submit-btn {
                padding: 18px;
                font-size: 1.1rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 0.5rem;
            }

            .login-container {
                padding: 2rem 1.5rem;
                margin: 0.5rem;
            }

            .login-title {
                font-size: 1.8rem;
            }
        }

        /* Accessibility */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .form-input:focus-visible,
        .submit-btn:focus-visible {
            outline: 3px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Enhanced Visual Effects */
        .login-container::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.03) 0%, transparent 70%);
            animation: backgroundPulse 4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes backgroundPulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }
    </style>

    <div class="background-container">
        <div class="background-overlay"></div>
    </div>
    
    <canvas id="bg-canvas"></canvas>
    
    <div class="floating-elements">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <div class="login-container">
        <div class="login-header">
            <div class="brand-logo">
                <i class="fas fa-store"></i>
            </div>
            <div class="login-title">افاق ستور</div>
            <div class="login-subtitle">لوحة تحكم الأدمن المتقدمة</div>
        </div>

        <?php if (!empty($error)) : ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle" style="margin-left: 8px;"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post" autocomplete="off" id="loginForm">
            <div class="form-group">
                <label class="form-label" for="email">البريد الإلكتروني</label>
                <div class="input-wrapper">
                    <input class="form-input" type="email" name="email" id="email" required autofocus 
                           placeholder="admin@afaqstore.com">
                    <i class="fas fa-envelope input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">كلمة المرور</label>
                <div class="input-wrapper">
                    <input class="form-input" type="password" name="password" id="password" required 
                           placeholder="••••••••••••">
                    <i class="fas fa-lock input-icon"></i>
                </div>
            </div>

            <button class="submit-btn" type="submit" id="submitBtn">
                <span class="loading-spinner" id="loadingSpinner"></span>
                <span id="btnText">تسجيل الدخول</span>
            </button>
        </form>

        <div class="forgot-password">
            <a href="#" onclick="showForgotPasswordAlert()">نسيت كلمة المرور؟</a>
        </div>

        <div class="form-footer">
            <i class="fas fa-shield-alt" style="color: var(--success-color);"></i>
            <span>محمي بأمان عالي &copy; <?php echo date('Y'); ?></span>
        </div>
    </div>

    <script>
        // Enhanced Particle System
        const PARTICLES = 100;
        const SPEED = 1.2;
        const CONNECTION_DISTANCE = 120;
        const PARTICLE_SIZE = 1.5;
        const MOUSE_RADIUS = 150;
        const MOUSE_FORCE = 0.1;

        const canvas = document.getElementById('bg-canvas');
        const ctx = canvas.getContext('2d');
        let width = window.innerWidth;
        let height = window.innerHeight;
        canvas.width = width;
        canvas.height = height;

        let particles = [];
        let mouse = { x: null, y: null };

        // Initialize particles
        for (let i = 0; i < PARTICLES; i++) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * SPEED,
                vy: (Math.random() - 0.5) * SPEED,
                originalVx: (Math.random() - 0.5) * SPEED,
                originalVy: (Math.random() - 0.5) * SPEED,
                size: Math.random() * PARTICLE_SIZE + 0.5,
                opacity: Math.random() * 0.5 + 0.3
            });
        }

        // Mouse events
        window.addEventListener('mousemove', e => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
        });

        window.addEventListener('mouseleave', () => {
            mouse.x = null;
            mouse.y = null;
        });

        window.addEventListener('resize', () => {
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = width;
            canvas.height = height;
        });

        function animate() {
            ctx.clearRect(0, 0, width, height);

            // Update and draw particles
            particles.forEach((particle, i) => {
                // Mouse interaction
                if (mouse.x !== null && mouse.y !== null) {
                    const dx = mouse.x - particle.x;
                    const dy = mouse.y - particle.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    
                    if (distance < MOUSE_RADIUS) {
                        const force = (MOUSE_RADIUS - distance) / MOUSE_RADIUS * MOUSE_FORCE;
                        particle.vx += force * dx / distance;
                        particle.vy += force * dy / distance;
                    }
                } else {
                    // Return to original velocity
                    particle.vx += (particle.originalVx - particle.vx) * 0.02;
                    particle.vy += (particle.originalVy - particle.vy) * 0.02;
                }

                // Update position
                particle.x += particle.vx;
                particle.y += particle.vy;

                // Boundary collision
                if (particle.x < 0 || particle.x > width) {
                    particle.vx *= -1;
                    particle.originalVx *= -1;
                }
                if (particle.y < 0 || particle.y > height) {
                    particle.vy *= -1;
                    particle.originalVy *= -1;
                }

                // Draw particle
                ctx.beginPath();
                ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(79, 70, 229, ${particle.opacity})`;
                ctx.shadowColor = '#4F46E5';
                ctx.shadowBlur = 10;
                ctx.fill();
                ctx.shadowBlur = 0;

                // Draw connections
                particles.slice(i + 1).forEach(otherParticle => {
                    const dx = particle.x - otherParticle.x;
                    const dy = particle.y - otherParticle.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < CONNECTION_DISTANCE) {
                        const opacity = (1 - distance / CONNECTION_DISTANCE) * 0.3;
                        ctx.beginPath();
                        ctx.moveTo(particle.x, particle.y);
                        ctx.lineTo(otherParticle.x, otherParticle.y);
                        ctx.strokeStyle = `rgba(6, 182, 212, ${opacity})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                });
            });

            requestAnimationFrame(animate);
        }

        animate();

        // Form handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const btnText = document.getElementById('btnText');

            submitBtn.disabled = true;
            loadingSpinner.style.display = 'inline-block';
            btnText.textContent = 'جاري تسجيل الدخول...';

            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.disabled = false;
                    loadingSpinner.style.display = 'none';
                    btnText.textContent = 'تسجيل الدخول';
                }
            }, 5000);
        });

        // Enhanced input effects
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function() {
                this.parentElement.parentElement.classList.remove('focused');
            });

            // Add typing effect
            input.addEventListener('input', function() {
                this.style.transform = 'translateY(-1px)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 100);
            });
        });

        // Enhanced button ripple effect
        document.querySelector('.submit-btn').addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.4);
                border-radius: 50%;
                transform: scale(0);
                animation: rippleEffect 0.8s ease-out;
                pointer-events: none;
                z-index: 1;
            `;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 800);
        });

        // Forgot password alert
        function showForgotPasswordAlert() {
            const alertDiv = document.createElement('div');
            alertDiv.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: white;
                padding: 2rem;
                border-radius: 16px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                z-index: 9999;
                text-align: center;
                max-width: 400px;
                width: 90%;
                animation: alertSlideIn 0.3s ease-out;
            `;
            
            alertDiv.innerHTML = `
                <div style="color: #4F46E5; font-size: 3rem; margin-bottom: 1rem;">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 style="color: #0F172A; margin-bottom: 1rem; font-size: 1.5rem;">استعادة كلمة المرور</h3>
                <p style="color: #64748B; margin-bottom: 2rem; line-height: 1.6;">
                    يرجى التواصل مع مطور النظام لاستعادة كلمة المرور الخاصة بك
                </p>
                <button onclick="this.parentElement.remove()" style="
                    background: linear-gradient(135deg, #4F46E5, #06B6D4);
                    color: white;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 8px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                ">
                    حسناً
                </button>
            `;
            
            document.body.appendChild(alertDiv);
        }

        // Add ripple animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes rippleEffect {
                to {
                    transform: scale(2.5);
                    opacity: 0;
                }
            }
            
            @keyframes alertSlideIn {
                from {
                    opacity: 0;
                    transform: translate(-50%, -50%) scale(0.9);
                }
                to {
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>