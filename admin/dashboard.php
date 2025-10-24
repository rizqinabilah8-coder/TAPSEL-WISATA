<?php
include '../includes/auth.php';
include '../includes/db.php';

$total = $pdo->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
$popular = $pdo->query("SELECT COUNT(*) FROM destinations WHERE is_popular = 1")->fetchColumn();
$stmt = $pdo->query("SELECT * FROM destinations ORDER BY id DESC");
$destinations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin — Tapsel Wisata</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            --gradient-gold: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            
            /* Light Mode */
            --card-bg: rgba(255, 255, 255, 0.9);
            --card-border: rgba(226, 232, 240, 0.6);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --bg-main: #ffffff;
            
            /* Shadows */
            --shadow-sm: 0 2px 12px rgba(99, 102, 241, 0.08);
            --shadow-md: 0 4px 20px rgba(99, 102, 241, 0.12);
            --shadow-lg: 0 8px 36px rgba(99, 102, 241, 0.16);
            --shadow-xl: 0 16px 56px rgba(99, 102, 241, 0.2);
            --shadow-2xl: 0 24px 72px rgba(99, 102, 241, 0.24);
            --shadow-glow: 0 0 60px rgba(139, 92, 246, 0.5);
            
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
            background: var(--bg-main);
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.15) 0px, transparent 50%);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar - ULTRA PREMIUM */
        .sidebar {
            background: var(--gradient-primary);
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 1000;
            padding: 2rem 0;
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            overflow-y: auto;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .brand {
            padding: 0 1.5rem 2rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 2rem;
            position: relative;
        }

        .brand h5 {
            font-family: 'Sora', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin: 0;
            background: linear-gradient(135deg, #ffffff, #e0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand i {
            font-size: 1.8rem;
            background: white;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar-menu {
            padding: 0 1rem;
            position: relative;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            border-radius: 16px;
            margin-bottom: 0.5rem;
            transition: var(--transition-smooth);
            font-family: 'Space Grotesk', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.15);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .sidebar a:hover::before,
        .sidebar a.active::before {
            opacity: 1;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: white;
            transform: translateX(8px);
        }

        .sidebar i {
            font-size: 1.3rem;
            width: 32px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2.5rem;
            min-height: 100vh;
        }

        /* Header */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .header-text h1 {
            font-family: 'Sora', sans-serif;
            font-weight: 900;
            font-size: clamp(2rem, 5vw, 2.8rem);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            margin-bottom: 0.5rem;
            filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
        }

        .header-text p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-family: 'Space Grotesk', sans-serif;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--card-bg);
            backdrop-filter: var(--blur-glass);
            border: 2px solid var(--card-border);
            border-radius: 100px;
            padding: 0.5rem 1.5rem 0.5rem 0.5rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition-smooth);
        }

        .admin-profile:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .admin-avatar {
            width: 48px;
            height: 48px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
        }

        .admin-info {
            text-align: left;
        }

        .admin-name {
            font-weight: 700;
            font-size: 1rem;
            font-family: 'Sora', sans-serif;
            color: var(--text-primary);
        }

        .admin-email {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Stats Cards - MAGNIFICENT */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .stats-card {
            background: var(--card-bg);
            backdrop-filter: var(--blur-glass);
            border: 2px solid var(--card-border);
            border-radius: 28px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-vivid);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .stats-card:hover::before {
            opacity: 0.1;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            border-color: rgba(139, 92, 246, 0.6);
        }

        .stats-icon {
            width: 64px;
            height: 64px;
            background: var(--gradient-primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: 1.2rem;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            position: relative;
        }

        .stats-card.popular .stats-icon {
            background: var(--gradient-gold);
            box-shadow: 0 8px 24px rgba(251, 191, 36, 0.4);
        }

        .stats-label {
            font-size: 0.95rem;
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Space Grotesk', sans-serif;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .stats-value {
            font-size: 2.5rem;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: 'Sora', sans-serif;
            line-height: 1;
            position: relative;
        }

        .stats-card.popular .stats-value {
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Section Title */
        .section-title {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--text-primary);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title i {
            font-size: 2rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Destination Cards - STUNNING */
        .destination-card {
            background: var(--card-bg);
            backdrop-filter: var(--blur-glass);
            border: 2px solid var(--card-border);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition-smooth);
            height: 100%;
            position: relative;
        }

        .destination-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-vivid);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
            z-index: 1;
        }

        .destination-card:hover::before {
            opacity: 0.08;
        }

        .destination-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            border-color: rgba(139, 92, 246, 0.8);
        }

        .destination-img-wrapper {
            position: relative;
            height: 240px;
            overflow: hidden;
        }

        .destination-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .destination-card:hover .destination-img {
            transform: scale(1.15);
        }

        .card-badge {
            position: absolute;
            top: 1.2rem;
            right: 1.2rem;
            z-index: 10;
            font-weight: 800;
            padding: 0.6rem 1.3rem;
            border-radius: 100px;
            font-size: 0.85rem;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
            backdrop-filter: blur(8px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
            font-family: 'Sora', sans-serif;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .card-actions {
            position: absolute;
            bottom: 1.2rem;
            left: 1.2rem;
            right: 1.2rem;
            display: flex;
            gap: 0.8rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 10;
        }

        .destination-card:hover .card-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .card-actions .btn {
            flex: 1;
            font-weight: 700;
            border-radius: 100px;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            font-family: 'Sora', sans-serif;
            border: 2px solid white;
            backdrop-filter: blur(12px);
            transition: var(--transition-smooth);
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.9);
            color: white;
        }

        .btn-edit:hover {
            background: #3b82f6;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.5);
            color: white;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.9);
            color: white;
        }

        .btn-delete:hover {
            background: #ef4444;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(239, 68, 68, 0.5);
            color: white;
        }

        .card-body {
            padding: 1.8rem;
            position: relative;
            z-index: 2;
        }

        .card-title {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .card-text {
            color: var(--text-secondary);
            line-height: 1.7;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* FAB - Floating Action Button */
        .fab-add {
            position: fixed;
            bottom: 2.5rem;
            right: 2.5rem;
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            font-size: 2rem;
            z-index: 999;
            transition: var(--transition-smooth);
            border: none;
            text-decoration: none;
        }

        .fab-add:hover {
            transform: scale(1.15) rotate(90deg);
            box-shadow: var(--shadow-2xl), 0 0 80px rgba(139, 92, 246, 0.6);
            color: white;
        }

        .fab-add:active {
            transform: scale(1.05) rotate(90deg);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: var(--card-bg);
            border: 2px solid var(--card-border);
            border-radius: 32px;
            margin: 2rem 0;
        }

        .empty-state i {
            font-size: 6rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-state h5 {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
        }

        .empty-state p {
            color: var(--text-secondary);
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
            .sidebar span {
                display: none;
            }
            .brand h5 span {
                display: none;
            }
            .main-content {
                margin-left: 80px;
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }
            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }
            .fab-add {
                width: 64px;
                height: 64px;
                font-size: 1.8rem;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
        }

        ::-webkit-scrollbar-track {
            background: var(--card-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 6px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gradient-secondary);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand">
        <h5>
            <i class="bi bi-geo-alt-fill"></i>
            <span>Tapsel Wisata</span>
        </h5>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="active">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="create.php">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Tambah Destinasi</span>
        </a>
        <a href="logout.php" style="margin-top: 2rem;">
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Header -->
    <div class="header-section">
        <div class="header-text" data-aos="fade-right">
            <h1>Dashboard Admin</h1>
            <p>Kelola destinasi wisata Tapanuli Selatan dengan mudah</p>
        </div>
        <div class="admin-profile" data-aos="fade-left">
            <div class="admin-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="admin-info">
                <div class="admin-name">Admin</div>
                <div class="admin-email">admin@tapselwisata.id</div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stats-card" data-aos="fade-up" data-aos-delay="100">
            <div class="stats-icon">
                <i class="bi bi-map-fill"></i>
            </div>
            <div class="stats-label">Total Destinasi</div>
            <div class="stats-value"><?= $total ?></div>
        </div>
        <div class="stats-card popular" data-aos="fade-up" data-aos-delay="200">
            <div class="stats-icon">
                <i class="bi bi-star-fill"></i>
            </div>
            <div class="stats-label">Destinasi Populer</div>
            <div class="stats-value"><?= $popular ?></div>
        </div>
    </div>

    <!-- Destinations -->
    <h2 class="section-title" data-aos="fade-up">
        <i class="bi bi-geo-alt-fill"></i>
        Daftar Destinasi Wisata
    </h2>

    <?php if (empty($destinations)): ?>
        <div class="empty-state" data-aos="zoom-in">
            <i class="bi bi-map"></i>
            <h5>Belum ada destinasi wisata</h5>
            <p>Klik tombol <strong>+</strong> di pojok kanan bawah untuk menambahkan destinasi baru!</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($destinations as $index => $d): 
                $image = !empty($d['image']) 
                    ? '../uploads/' . htmlspecialchars($d['image']) 
                    : 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=80';
            ?>
                <div class="col-12 col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">
                    <div class="destination-card">
                        <div class="destination-img-wrapper">
                            <img src="<?= $image ?>" class="destination-img" alt="<?= htmlspecialchars($d['name']) ?>">
                            <?php if ($d['is_popular']): ?>
                                <div class="card-badge">
                                    <i class="bi bi-star-fill"></i>
                                    Populer
                                </div>
                            <?php endif; ?>
                            <div class="card-actions">
                                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-edit">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <a href="delete.php?id=<?= $d['id'] ?>" 
                                   class="btn btn-delete"
                                   onclick="return confirm('Yakin ingin menghapus destinasi ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($d['name']) ?></h5>
                            <p class="card-text">
                                <?= htmlspecialchars(mb_substr($d['address'], 0, 80)) ?><?= mb_strlen($d['address']) > 80 ? '...' : '' ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- FAB -->
<a href="create.php" class="fab-add" data-aos="zoom-in" data-aos-delay="500">
    <i class="bi bi-plus-lg"></i>
</a>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true
});
</script>

</body>
</html>