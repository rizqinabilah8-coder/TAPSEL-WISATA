<?php
// Cegah akses langsung
if (!defined('DIRECT_ACCESS') && basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Akses langsung tidak diizinkan.');
}

// Mulai session dengan aman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi admin
$is_admin = !empty($_SERVER['REQUEST_URI']) && str_contains($_SERVER['REQUEST_URI'], '/admin/');

// Status login
$is_logged_in = (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true);

// Halaman saat ini
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Pariwisata Tapanuli Selatan') ?></title>

    <!-- Google Fonts - Ultra Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Sora:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Leaflet (hanya publik) -->
    <?php if (!$is_admin): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <?php endif; ?>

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
            
            /* Light Mode */
            --card-bg: rgba(255, 255, 255, 0.95);
            --card-border: rgba(226, 232, 240, 0.6);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --bg-main: #ffffff;
            
            /* Shadows */
            --shadow-sm: 0 2px 12px rgba(99, 102, 241, 0.08);
            --shadow-md: 0 4px 20px rgba(99, 102, 241, 0.12);
            --shadow-lg: 0 8px 36px rgba(99, 102, 241, 0.16);
            --shadow-xl: 0 16px 56px rgba(99, 102, 241, 0.2);
            
            /* Effects */
            --blur-glass: blur(24px);
            --transition-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dark-mode {
            --card-bg: rgba(30, 41, 59, 0.8);
            --card-border: rgba(139, 92, 246, 0.3);
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --bg-main: #0f172a;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
            transition: var(--transition-smooth);
        }

        /* 🌟 Navbar Ultra Premium */
        .navbar {
            padding: 1.2rem 0;
            background: var(--card-bg);
            backdrop-filter: var(--blur-glass);
            -webkit-backdrop-filter: var(--blur-glass);
            border-bottom: 2px solid var(--card-border);
            box-shadow: var(--shadow-md);
            transition: var(--transition-smooth);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-vivid);
            opacity: 0.03;
            pointer-events: none;
        }

        /* 🎯 Brand Logo */
        .navbar-brand {
            font-family: 'Sora', sans-serif;
            font-weight: 900;
            font-size: 1.6rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            letter-spacing: -0.03em;
            transition: var(--transition-smooth);
            text-decoration: none;
            filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.3));
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
            filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.5));
        }

        .navbar-brand i {
            font-size: 1.8rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* 🔗 Navigation Links - PREMIUM */
        .nav-link {
            position: relative;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-secondary) !important;
            margin: 0 0.8rem;
            padding: 0.7rem 1.2rem;
            border-radius: 100px;
            transition: var(--transition-smooth);
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.4s ease;
            border-radius: 100px;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            opacity: 0.1;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--accent-violet) !important;
            transform: translateY(-2px);
        }

        .nav-link span {
            position: relative;
            z-index: 1;
        }

        /* 🔍 Search Bar - STUNNING */
        .search-container {
            position: relative;
            max-width: 280px;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1.3rem 0.75rem 3.2rem;
            font-size: 0.95rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
            border: 2px solid var(--card-border);
            border-radius: 100px;
            background: var(--card-bg);
            color: var(--text-primary);
            transition: var(--transition-smooth);
        }

        .search-input:focus {
            outline: none;
            border-color: rgba(139, 92, 246, 0.6);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            background: white;
        }

        .dark-mode .search-input:focus {
            background: rgba(30, 41, 59, 0.9);
        }

        .search-input::placeholder {
            color: var(--text-secondary);
            opacity: 0.6;
        }

        .search-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            pointer-events: none;
        }

        /* 🌓 Mode Toggle - MAGNIFICENT */
        .mode-toggle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--card-bg);
            border: 2px solid var(--card-border);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        .mode-toggle::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .mode-toggle:hover::before {
            opacity: 0.15;
        }

        .mode-toggle i {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 1;
        }

        .mode-toggle:hover {
            transform: rotate(180deg) scale(1.1);
            box-shadow: var(--shadow-md);
            border-color: rgba(139, 92, 246, 0.5);
        }

        /* 👤 Admin Button - PREMIUM */
        .btn-admin {
            font-family: 'Sora', sans-serif;
            font-size: 0.95rem;
            font-weight: 800;
            padding: 0.75rem 1.8rem;
            border-radius: 100px;
            letter-spacing: 0.02em;
            transition: var(--transition-smooth);
            border: 2px solid;
            position: relative;
            overflow: hidden;
        }

        .btn-admin::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .btn-admin:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-admin.btn-outline-primary {
            color: var(--accent-violet);
            border-color: var(--card-border);
            background: transparent;
        }

        .btn-admin.btn-outline-primary:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            border-color: rgba(139, 92, 246, 0.5);
            color: var(--accent-violet);
        }

        .btn-admin.btn-primary {
            background: var(--gradient-primary);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
        }

        .btn-admin.btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.6);
            color: white;
        }

        .btn-admin i {
            margin-right: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .btn-admin span {
            position: relative;
            z-index: 1;
        }

        /* 🍔 Hamburger Menu */
        .navbar-toggler {
            border: 2px solid var(--card-border);
            border-radius: 12px;
            padding: 0.5rem 0.75rem;
            transition: var(--transition-smooth);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            border-color: rgba(139, 92, 246, 0.5);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%238b5cf6' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2.5' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            .navbar {
                padding: 1rem 0;
            }

            .navbar-nav {
                margin-top: 1.5rem;
                text-align: center;
            }

            .nav-link {
                margin: 0.5rem 0;
                padding: 0.8rem 1.5rem;
            }

            .search-container {
                max-width: 100%;
                margin: 1rem 0;
            }

            .d-flex.align-items-center {
                flex-direction: column;
                gap: 1rem;
                width: 100%;
            }

            .navbar-brand {
                font-size: 1.4rem;
            }

            .btn-admin {
                width: 100%;
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Selection */
        ::selection {
            background: rgba(139, 92, 246, 0.3);
            color: var(--text-primary);
        }
    </style>
</head>
<body>

<?php if (!$is_admin): ?>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Tapsel Wisata</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'wisata.php' ? 'active' : '' ?>" href="wisata.php">
                        <span>Destinasi</span>
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <div class="search-container">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="search-input" name="q" placeholder="Cari destinasi..." 
                           onkeypress="handleSearch(event)">
                </div>

                <button class="mode-toggle" id="darkModeToggle" title="Ganti Mode Tampilan">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>

                <?php if ($is_logged_in): ?>
                    <a href="admin/dashboard.php" class="btn btn-primary btn-admin">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                <?php else: ?>
                    <a href="admin/login.php" class="btn btn-outline-primary btn-admin">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Login Admin</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script>
// Search Handler
function handleSearch(e) {
    if (e.key === 'Enter') {
        const q = e.target.value.trim();
        if (q) {
            window.location.href = 'cari.php?q=' + encodeURIComponent(q);
        }
    }
}

// Dark Mode Toggle
document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const toggleBtn = document.getElementById('darkModeToggle');
    const icon = toggleBtn.querySelector('i');
    const isDark = localStorage.getItem('dark_mode') === 'enabled';

    // Apply saved preference
    if (isDark) {
        body.classList.add('dark-mode');
        icon.classList.remove('bi-moon-stars-fill');
        icon.classList.add('bi-sun-fill');
    }

    // Toggle on click
    toggleBtn.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        const isActive = body.classList.contains('dark-mode');
        localStorage.setItem('dark_mode', isActive ? 'enabled' : 'disabled');
        
        if (isActive) {
            icon.classList.remove('bi-moon-stars-fill');
            icon.classList.add('bi-sun-fill');
        } else {
            icon.classList.remove('bi-sun-fill');
            icon.classList.add('bi-moon-stars-fill');
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});
</script>
<?php endif; ?>