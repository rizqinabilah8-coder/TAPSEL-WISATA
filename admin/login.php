<?php
session_start();
$error = '';
if ($_POST) {
    include '../includes/db.php';
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Pariwisata Tapsel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts - Ultra Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Sora:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            /* Premium Purple-Blue Gradient Palette */
            --primary-purple: #6366f1;
            --primary-blue: #3b82f6;
            --deep-purple: #7c3aed;
            --deep-blue: #2563eb;
            --light-purple: #a78bfa;
            --light-blue: #60a5fa;
            --accent-violet: #8b5cf6;
            --accent-cyan: #06b6d4;
            
            /* Gradient Combinations */
            --gradient-primary: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #3b82f6 100%);
            --gradient-secondary: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
            --gradient-vivid: linear-gradient(135deg, #a78bfa 0%, #6366f1 25%, #3b82f6 75%, #06b6d4 100%);
            
            /* Effects */
            --blur-glass: blur(24px);
            --transition-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--gradient-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(167, 139, 250, 0.5) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.5) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.4) 0%, transparent 60%);
            animation: backgroundGlow 20s ease infinite;
        }

        @keyframes backgroundGlow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
        }

        body::after {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(255, 255, 255, 0.04) 2px,
                rgba(255, 255, 255, 0.04) 4px
            );
            animation: gridMove 30s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(50px); }
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: var(--blur-glass);
            -webkit-backdrop-filter: var(--blur-glass);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;
            padding: 3.5rem 3rem;
            box-shadow: 
                0 24px 72px rgba(0, 0, 0, 0.3),
                0 0 60px rgba(139, 92, 246, 0.4);
            color: white;
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                from 0deg at 50% 50%,
                transparent 0deg,
                rgba(255, 255, 255, 0.1) 90deg,
                transparent 180deg,
                rgba(255, 255, 255, 0.1) 270deg,
                transparent 360deg
            );
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo & Title */
        .logo-section {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .logo-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.1));
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .logo-icon i {
            background: linear-gradient(135deg, #ffffff, #e0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: iconPulse 3s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .login-title {
            font-family: 'Sora', sans-serif;
            font-weight: 900;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #ffffff, #e0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.03em;
            position: relative;
        }

        .login-subtitle {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.05rem;
            opacity: 0.9;
            font-weight: 500;
            position: relative;
        }

        /* Form Styles */
        .form-label {
            font-family: 'Sora', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.8rem;
            display: block;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 1.8rem;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        .input-icon-left {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.6);
            z-index: 3;
            pointer-events: none;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 1rem 3.5rem 1rem 50px;
            border-radius: 20px;
            font-size: 1.05rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
            transition: var(--transition-smooth);
            width: 100%;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 
                0 0 0 4px rgba(255, 255, 255, 0.1),
                0 8px 24px rgba(139, 92, 246, 0.3);
            color: white;
            outline: none;
        }

        /* Button */
        .btn-login {
            background: linear-gradient(135deg, #ffffff, #f3f4f6);
            color: #6366f1;
            border: none;
            padding: 1.2rem 2rem;
            font-weight: 800;
            font-size: 1.15rem;
            border-radius: 100px;
            width: 100%;
            font-family: 'Sora', sans-serif;
            letter-spacing: 0.02em;
            transition: var(--transition-smooth);
            box-shadow: 
                0 12px 40px rgba(0, 0, 0, 0.3),
                0 0 40px rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
            z-index: 1;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.2), transparent);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .btn-login:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-login:hover {
            transform: translateY(-4px);
            box-shadow: 
                0 20px 50px rgba(0, 0, 0, 0.4),
                0 0 60px rgba(255, 255, 255, 0.5);
            color: #6366f1;
        }

        .btn-login i {
            margin-right: 0.6rem;
            position: relative;
            z-index: 1;
        }

        .btn-login span {
            position: relative;
            z-index: 1;
        }

        /* Alert */
        .alert-danger {
            background: rgba(239, 68, 68, 0.2);
            border: 2px solid rgba(239, 68, 68, 0.5);
            color: #fecaca;
            border-radius: 20px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: shake 0.5s ease;
            backdrop-filter: blur(8px);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }

        .alert-danger i {
            margin-right: 0.6rem;
        }

        /* Back Link */
        .back-link {
            text-align: center;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }

        .back-link a {
            color: white;
            text-decoration: none;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            opacity: 0.9;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-link a:hover {
            opacity: 1;
            transform: translateX(-4px);
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            z-index: 3;
            transition: var(--transition-smooth);
        }

        .password-toggle:hover {
            color: rgba(255, 255, 255, 0.9);
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-card {
                padding: 2.5rem 2rem;
                border-radius: 32px;
            }
            
            .login-title {
                font-size: 1.9rem;
            }
            
            .logo-icon {
                width: 75px;
                height: 75px;
                font-size: 2.5rem;
            }
            
            .form-control {
                padding: 0.95rem 50px 0.95rem 45px;
                font-size: 1rem;
            }

            .input-icon-left {
                width: 45px;
                font-size: 1.1rem;
            }

            .password-toggle {
                width: 45px;
                font-size: 1.1rem;
            }
            
            .btn-login {
                padding: 1.1rem 1.8rem;
                font-size: 1.1rem;
            }
        }

        /* Loading Animation */
        .loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .loading .btn-login::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 3px solid transparent;
            border-top-color: #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 2;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card" data-aos="zoom-in" data-aos-duration="800">
        <div class="logo-section">
            <div class="logo-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="login-title">Login Admin</h1>
            <p class="login-subtitle">Pariwisata Tapanuli Selatan</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" data-aos="fade-down">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="loginForm">
            <div class="input-wrapper" data-aos="fade-up" data-aos-delay="100">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-icon-left">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input type="text" 
                           class="form-control" 
                           name="username" 
                           placeholder="Masukkan username Anda" 
                           required 
                           autocomplete="username"
                           autofocus>
                </div>
            </div>

            <div class="input-wrapper" data-aos="fade-up" data-aos-delay="200">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-icon-left">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input type="password" 
                           class="form-control" 
                           name="password" 
                           id="password"
                           placeholder="Masukkan password Anda" 
                           required 
                           autocomplete="current-password">
                    <span class="password-toggle" id="togglePassword">
                        <i class="bi bi-eye-fill"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-login" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk ke Dashboard</span>
            </button>
        </form>

        <div class="back-link" data-aos="fade-up" data-aos-delay="400">
            <a href="../index.php">
                <i class="bi bi-arrow-left-circle-fill"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true
});

// Password Toggle
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

togglePassword.addEventListener('click', function() {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    // Toggle icon
    const icon = this.querySelector('i');
    icon.classList.toggle('bi-eye-fill');
    icon.classList.toggle('bi-eye-slash-fill');
});

// Form Loading State
const loginForm = document.getElementById('loginForm');
loginForm.addEventListener('submit', function() {
    this.classList.add('loading');
});

// Auto-hide alert after 5 seconds
const alert = document.querySelector('.alert-danger');
if (alert) {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
}
</script>

</body>
</html>