<?php
$page_title = "Wisata Tapsel • Jelajahi Keindahan Otentik Tapanuli Selatan";
include 'includes/db.php';

// Daftar kategori dengan icon
$categories = [
    'Gunung' => '🏔️',
    'Air Terjun' => '💧',
    'Pantai' => '🏖️',
    'Religi' => '🕌',
    'Budaya' => '🎭',
    'Alam' => '🌿',
    'Kuliner' => '🍴',
    'Sejarah' => '🏛️',
    'Danau' => '🌊',
    'Lainnya' => '✨'
];

// Ambil destinasi populer (maks 6)
$popularStmt = $pdo->query("
    SELECT id, name, image, category, rating
    FROM destinations 
    WHERE is_popular = 1 
    ORDER BY id DESC 
    LIMIT 6
");
$popularDestinations = $popularStmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil semua destinasi
$stmt = $pdo->query("
    SELECT id, name, description, address, image, is_popular, latitude, longitude, 
           price, open_time, close_time, category, rating, facilities
    FROM destinations 
    ORDER BY is_popular DESC, name ASC
");
$destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung total destinasi
$totalDestinations = count($destinations);

include 'includes/header.php';
?>

<!-- Google Fonts - Ultra Premium -->
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Sora:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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
    
    /* Shadows - Ultra Premium */
    --shadow-sm: 0 2px 12px rgba(99, 102, 241, 0.08);
    --shadow-md: 0 4px 20px rgba(99, 102, 241, 0.12);
    --shadow-lg: 0 8px 36px rgba(99, 102, 241, 0.16);
    --shadow-xl: 0 16px 56px rgba(99, 102, 241, 0.2);
    --shadow-2xl: 0 24px 72px rgba(99, 102, 241, 0.24);
    --shadow-glow: 0 0 60px rgba(139, 92, 246, 0.5);
    
    /* Effects */
    --blur-glass: blur(24px);
    --transition-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-bounce: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.dark-mode {
    --card-bg: rgba(30, 41, 59, 0.8);
    --card-border: rgba(139, 92, 246, 0.3);
    --text-primary: #f1f5f9;
    --text-secondary: #cbd5e1;
    --bg-main: #0f172a;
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
    overflow-x: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    line-height: 1.7;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Sora', sans-serif;
    font-weight: 700;
    letter-spacing: -0.03em;
}

/* Hero Section - ULTRA SPECTACULAR */
.hero {
    position: relative;
    min-height: 75vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gradient-primary);
    overflow: hidden;
    margin-bottom: 0;
}

.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: 
        radial-gradient(circle at 20% 30%, rgba(167, 139, 250, 0.5) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.5) 0%, transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.3) 0%, transparent 60%);
    animation: heroGlow 20s ease infinite;
}

@keyframes heroGlow {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.1); }
}

.hero::after {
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

.hero-content {
    text-align: center;
    max-width: 950px;
    padding: 5rem 2rem;
    color: white;
    z-index: 2;
    position: relative;
}

.hero h1 {
    font-size: clamp(2.8rem, 7vw, 5rem);
    font-weight: 900;
    letter-spacing: -0.04em;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 50%, #ddd6fe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 30px rgba(255, 255, 255, 0.5));
    animation: titleFloat 4s ease-in-out infinite;
}

@keyframes titleFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

.hero p {
    font-size: clamp(1.2rem, 2.5vw, 1.5rem);
    opacity: 0.95;
    max-width: 700px;
    margin: 0 auto 2.5rem;
    line-height: 1.9;
    font-family: 'Space Grotesk', sans-serif;
    text-shadow: 0 2px 20px rgba(0, 0, 0, 0.4);
}

.hero-stats {
    display: flex;
    gap: 3rem;
    justify-content: center;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.hero-stat {
    text-align: center;
}

.hero-stat-number {
    font-size: 2.5rem;
    font-weight: 900;
    font-family: 'Sora', sans-serif;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.hero-stat-label {
    font-size: 1rem;
    opacity: 0.9;
    font-family: 'Space Grotesk', sans-serif;
}

/* Search Section - ENHANCED */
.search-section {
    margin: -4rem 0 6rem;
    position: relative;
    z-index: 10;
    padding: 0 1rem;
}

.search-card {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 36px;
    padding: 3rem;
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    max-width: 1000px;
    margin: 0 auto;
    position: relative;
    overflow: hidden;
}

.search-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-vivid);
    opacity: 0.05;
}

.search-box {
    display: flex;
    gap: 1.2rem;
    align-items: center;
    background: white;
    padding: 1.3rem 2rem;
    border-radius: 100px;
    border: 2px solid var(--card-border);
    transition: var(--transition-smooth);
    position: relative;
    box-shadow: var(--shadow-sm);
}

.search-box:focus-within {
    border-color: rgba(139, 92, 246, 0.7);
    box-shadow: 0 0 0 5px rgba(139, 92, 246, 0.15);
    transform: translateY(-2px);
}

.search-box i {
    font-size: 1.6rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.search-box input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 1.15rem;
    font-family: 'Space Grotesk', sans-serif;
    color: var(--text-primary);
    font-weight: 500;
}

.search-box input::placeholder {
    color: var(--text-secondary);
    opacity: 0.6;
}

/* Section Header - STUNNING */
.section-header {
    text-align: center;
    margin: 7rem 0 4rem;
    position: relative;
}

.section-header h2 {
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    font-weight: 900;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1.2rem;
    filter: drop-shadow(0 4px 25px rgba(99, 102, 241, 0.4));
}

.section-subtitle {
    font-size: 1.2rem;
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.8;
}

/* Featured Grid - MAGNIFICENT */
.featured-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 2.5rem;
    margin-bottom: 6rem;
}

.featured-card {
    text-decoration: none;
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 28px;
    overflow: hidden;
    transition: var(--transition-bounce);
    box-shadow: var(--shadow-md);
    position: relative;
}

.featured-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-vivid);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}

.featured-card:hover::before {
    opacity: 0.12;
}

.featured-card:hover {
    transform: translateY(-16px) scale(1.03);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.8);
}

.featured-image {
    height: 220px;
    overflow: hidden;
    position: relative;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
}

.featured-card:hover .featured-image img {
    transform: scale(1.2) rotate(2deg);
}

.featured-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
    backdrop-filter: blur(10px);
    color: #6366f1;
    padding: 0.6rem 1.3rem;
    border-radius: 100px;
    font-size: 0.85rem;
    font-weight: 800;
    font-family: 'Sora', sans-serif;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    border: 2px solid rgba(255, 255, 255, 0.5);
    z-index: 1;
}

.featured-rating {
    position: absolute;
    bottom: 1rem;
    left: 1rem;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(8px);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 100px;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.9rem;
    font-weight: 700;
    font-family: 'Sora', sans-serif;
    z-index: 1;
}

.featured-rating i {
    color: #fbbf24;
}

.featured-content {
    padding: 1.8rem;
    position: relative;
    z-index: 1;
}

.featured-category {
    font-size: 0.85rem;
    color: var(--accent-violet);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-family: 'Space Grotesk', sans-serif;
    display: block;
    margin-bottom: 0.6rem;
}

.featured-title {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.3;
    font-family: 'Sora', sans-serif;
}

/* Category Tabs - PREMIUM */
.category-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 1.2rem;
    margin: 5rem 0;
    padding: 0 1rem;
}

.category-tab {
    padding: 1rem 2.2rem;
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 100px;
    font-weight: 700;
    color: var(--text-secondary);
    text-decoration: none;
    transition: var(--transition-bounce);
    font-family: 'Sora', sans-serif;
    font-size: 1rem;
    box-shadow: var(--shadow-sm);
    position: relative;
    overflow: hidden;
}

.category-tab::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.category-tab:hover::before,
.category-tab.active::before {
    opacity: 1;
}

.category-tab:hover,
.category-tab.active {
    color: white;
    border-color: transparent;
    transform: translateY(-6px);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
}

.category-tab span {
    position: relative;
    z-index: 1;
}

/* Destination Card - ULTRA PREMIUM */
.destination-card {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 36px;
    overflow: hidden;
    transition: var(--transition-smooth);
    box-shadow: var(--shadow-md);
    height: 100%;
    display: flex;
    flex-direction: column;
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
}

.destination-card:hover::before {
    opacity: 0.1;
}

.destination-card:hover {
    transform: translateY(-20px);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.9);
}

.card-img-container {
    height: 280px;
    overflow: hidden;
    position: relative;
}

.card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.2s cubic-bezier(0.4, 0, 0.2, 1);
    filter: brightness(0.95);
}

.destination-card:hover .card-img {
    transform: scale(1.25) rotate(3deg);
    filter: brightness(1.05);
}

.card-badge {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.9));
    backdrop-filter: blur(12px);
    color: #6366f1;
    padding: 0.7rem 1.6rem;
    border-radius: 100px;
    font-weight: 800;
    font-size: 0.9rem;
    font-family: 'Sora', sans-serif;
    box-shadow: 0 6px 24px rgba(0, 0, 0, 0.3);
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    border: 2px solid rgba(255, 255, 255, 0.6);
}

.card-body {
    padding: 2.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    position: relative;
}

.card-category {
    font-size: 0.85rem;
    color: var(--accent-violet);
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 0.9rem;
    font-family: 'Space Grotesk', sans-serif;
}

.card-title {
    font-size: 1.8rem;
    font-weight: 900;
    margin-bottom: 1.3rem;
    color: var(--text-primary);
    line-height: 1.3;
    font-family: 'Sora', sans-serif;
}

.rating {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 1.2rem;
}

.rating i {
    color: #fbbf24;
    font-size: 1.15rem;
    filter: drop-shadow(0 2px 4px rgba(251, 191, 36, 0.3));
}

.rating span {
    font-weight: 700;
    color: var(--text-primary);
    font-family: 'Sora', sans-serif;
}

.card-meta {
    display: flex;
    gap: 1.8rem;
    margin-bottom: 1.3rem;
    font-size: 0.95rem;
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    flex-wrap: wrap;
}

.card-meta span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-meta i {
    color: var(--accent-violet);
    font-size: 1.1rem;
}

.facilities {
    display: flex;
    flex-wrap: wrap;
    gap: 0.7rem;
    margin: 1.2rem 0;
}

.facility-tag {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(139, 92, 246, 0.12));
    color: var(--accent-violet);
    padding: 0.5rem 1.2rem;
    border-radius: 100px;
    font-size: 0.85rem;
    font-weight: 700;
    font-family: 'Space Grotesk', sans-serif;
    border: 1px solid rgba(139, 92, 246, 0.25);
    transition: var(--transition-smooth);
}

.facility-tag:hover {
    background: var(--gradient-primary);
    color: white;
    border-color: transparent;
    transform: translateY(-2px);
}

.card-address {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin: 1.3rem 0;
    color: var(--text-secondary);
    font-size: 1.05rem;
    line-height: 1.7;
    font-family: 'Space Grotesk', sans-serif;
}

.card-address i {
    color: var(--accent-violet);
    font-size: 1.4rem;
    margin-top: 0.2rem;
    flex-shrink: 0;
}

.card-map {
    height: 200px;
    width: 100%;
    border-radius: 24px;
    overflow: hidden;
    margin: 1.5rem 0;
    border: 2px solid var(--card-border);
    box-shadow: inset 0 2px 12px rgba(99, 102, 241, 0.1);
    transition: var(--transition-smooth);
}

.card-map:hover {
    transform: scale(1.02);
    box-shadow: var(--shadow-md);
}

.card-description {
    color: var(--text-secondary);
    font-size: 1.08rem;
    line-height: 1.9;
    margin-bottom: 1.8rem;
    flex: 1;
    font-family: 'Space Grotesk', sans-serif;
}

.card-actions {
    display: flex;
    gap: 1.2rem;
    margin-top: auto;
}

.btn {
    padding: 1.1rem 2rem;
    font-weight: 800;
    border-radius: 100px;
    font-size: 1.05rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
    flex: 1;
    transition: var(--transition-smooth);
    font-family: 'Sora', sans-serif;
    letter-spacing: 0.02em;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.btn:hover::before {
    opacity: 1;
}

.btn-detail {
    background: var(--gradient-primary);
    color: white;
    border: none;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
}

.btn-detail:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 36px rgba(99, 102, 241, 0.6), var(--shadow-glow);
    color: white;
}

.btn-maps {
    background: white;
    color: var(--accent-violet);
    border: 2px solid var(--card-border);
}

.btn-maps:hover {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
    border-color: rgba(139, 92, 246, 0.5);
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 7rem 2rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 7rem;
    margin-bottom: 2.5rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    opacity: 0.3;
}

.empty-state h3 {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: var(--text-primary);
}

/* Responsive */
@media (max-width: 992px) {
    .hero { min-height: 65vh; }
    .hero h1 { font-size: clamp(2.2rem, 5vw, 3.5rem); }
    .featured-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 768px) {
    .hero { min-height: 60vh; }
    .search-section { margin: -2.5rem 0 4rem; }
    .search-card { padding: 2rem; }
    .featured-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    .category-tabs { gap: 0.9rem; }
    .category-tab { padding: 0.8rem 1.6rem; font-size: 0.95rem; }
    .card-actions { flex-direction: column; }
    .card-img-container { height: 240px; }
    .hero-stats { gap: 2rem; }
}

@media (max-width: 576px) {
    .hero { min-height: 50vh; padding: 3rem 0; }
    .featured-grid { grid-template-columns: 1fr; }
    .card-title { font-size: 1.6rem; }
    .btn { padding: 1rem 1.6rem; font-size: 1rem; }
    .search-box { padding: 1.1rem 1.5rem; }
}

/* Smooth Scrolling */
html {
    scroll-behavior: smooth;
}

/* Selection */
::selection {
    background: rgba(139, 92, 246, 0.3);
    color: var(--text-primary);
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 14px;
}

::-webkit-scrollbar-track {
    background: var(--card-bg);
}

::-webkit-scrollbar-thumb {
    background: var(--gradient-primary);
    border-radius: 7px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--gradient-secondary);
}
</style>

<!-- Hero -->
<div class="hero">
    <div class="hero-content" data-aos="fade-up">
        <h1>Jelajahi Keindahan Tapanuli Selatan</h1>
        <p>Temukan pesona alam, warisan budaya, dan kehangatan masyarakat Tapsel yang tak terlupakan dalam genggaman Anda</p>
        
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-number"><?= $totalDestinations ?>+</div>
                <div class="hero-stat-label">Destinasi Wisata</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number"><?= count($popularDestinations) ?></div>
                <div class="hero-stat-label">Unggulan Populer</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number"><?= count($categories) ?></div>
                <div class="hero-stat-label">Kategori Wisata</div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Search Section -->
    <div class="search-section" data-aos="fade-up">
        <div class="search-card">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" placeholder="Cari destinasi wisata impian Anda..." autocomplete="off">
            </div>
        </div>
    </div>

    <!-- Featured Destinations -->
    <?php if (!empty($popularDestinations)): ?>
    <section class="featured-section">
        <div class="section-header" data-aos="fade-up">
            <h2>✨ Destinasi Unggulan</h2>
            <p class="section-subtitle">Pilihan terbaik untuk pengalaman tak terlupakan di Tapanuli Selatan</p>
        </div>

        <div class="featured-grid">
            <?php foreach ($popularDestinations as $index => $pop): ?>
            <a href="detail.php?id=<?= $pop['id'] ?>" class="featured-card" data-aos="zoom-in" data-aos-delay="<?= $index * 100 ?>">
                <div class="featured-image">
                    <img src="<?= !empty($pop['image']) ? 'uploads/' . htmlspecialchars($pop['image']) : 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=80' ?>" 
                         alt="<?= htmlspecialchars($pop['name']) ?>">
                    <div class="featured-badge">⭐ Unggulan</div>
                    <?php if (!empty($pop['rating'])): ?>
                    <div class="featured-rating">
                        <i class="bi bi-star-fill"></i>
                        <?= number_format($pop['rating'], 1) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="featured-content">
                    <span class="featured-category"><?= htmlspecialchars($pop['category'] ?: 'Lainnya') ?></span>
                    <h3 class="featured-title"><?= htmlspecialchars($pop['name']) ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Category Tabs -->
    <div class="category-tabs" data-aos="fade-up">
        <a href="?category=all" class="category-tab <?= !isset($_GET['category']) || $_GET['category'] == 'all' ? 'active' : '' ?>">
            <span>🌟 Semua</span>
        </a>
        <?php foreach ($categories as $cat => $icon): ?>
        <a href="?category=<?= urlencode($cat) ?>" class="category-tab <?= isset($_GET['category']) && $_GET['category'] == $cat ? 'active' : '' ?>">
            <span><?= $icon ?> <?= htmlspecialchars($cat) ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- All Destinations -->
    <div class="section-header" data-aos="fade-up">
        <h2>🗺️ Semua Destinasi Wisata</h2>
        <p class="section-subtitle">Eksplorasi lengkap keindahan Tapanuli Selatan dari berbagai kategori</p>
    </div>

    <div class="row g-4" id="destinationGrid">
        <?php 
        $hasDestinations = false;
        foreach ($destinations as $index => $dest): 
            $categoryFilter = isset($_GET['category']) && $_GET['category'] != 'all' ? $_GET['category'] : null;
            if ($categoryFilter && $dest['category'] != $categoryFilter) continue;
            $hasDestinations = true;
        ?>
        <div class="col-lg-6 destination-item" data-name="<?= strtolower(htmlspecialchars($dest['name'])) ?>" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 100 ?>">
            <div class="destination-card">
                <div class="card-img-container">
                    <img src="<?= !empty($dest['image']) ? 'uploads/' . htmlspecialchars($dest['image']) : 'https://images.unsplash.com/photo-1506260408121-e353d10b87c7?auto=format&fit=crop&w=800&q=80' ?>" 
                         class="card-img" alt="<?= htmlspecialchars($dest['name']) ?>">
                    <?php if ($dest['is_popular']): ?>
                    <div class="card-badge">
                        <i class="bi bi-star-fill"></i> Populer
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <div class="card-category"><?= htmlspecialchars($dest['category'] ?: 'Lainnya') ?></div>
                    <h3 class="card-title"><?= htmlspecialchars($dest['name']) ?></h3>

                    <?php if (!empty($dest['rating'])): ?>
                    <div class="rating">
                        <?php for($i = 0; $i < 5; $i++): ?>
                            <i class="bi bi-star<?= $i < floor($dest['rating']) ? '-fill' : '' ?>"></i>
                        <?php endfor; ?>
                        <span><?= number_format($dest['rating'], 1) ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="card-meta">
                        <?php if (!empty($dest['open_time']) && !empty($dest['close_time'])): ?>
                        <span><i class="bi bi-clock-fill"></i> <?= htmlspecialchars($dest['open_time']) ?> - <?= htmlspecialchars($dest['close_time']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($dest['price'])): ?>
                        <span><i class="bi bi-tag-fill"></i> <?= htmlspecialchars($dest['price']) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($dest['facilities'])): ?>
                    <div class="facilities">
                        <?php 
                        $facilities = is_string($dest['facilities']) ? explode(',', $dest['facilities']) : [];
                        foreach (array_slice($facilities, 0, 3) as $facility): 
                        ?>
                        <span class="facility-tag"><?= htmlspecialchars(trim($facility)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($dest['address'])): ?>
                    <div class="card-address">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span><?= htmlspecialchars($dest['address']) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($dest['latitude']) && !empty($dest['longitude'])): ?>
                    <div class="card-map" id="map-<?= $dest['id'] ?>"></div>
                    <?php endif; ?>

                    <?php if (!empty($dest['description'])): ?>
                    <p class="card-description">
                        <?= htmlspecialchars(mb_substr($dest['description'], 0, 150)) ?><?= mb_strlen($dest['description']) > 150 ? '...' : '' ?>
                    </p>
                    <?php endif; ?>

                    <div class="card-actions">
                        <a href="detail.php?id=<?= $dest['id'] ?>" class="btn btn-detail">
                            <i class="bi bi-info-circle-fill"></i> Lihat Detail
                        </a>
                        <?php if (!empty($dest['latitude']) && !empty($dest['longitude'])): ?>
                        <a href="https://www.google.com/maps?q=<?= $dest['latitude'] ?>,<?= $dest['longitude'] ?>" 
                           target="_blank" class="btn btn-maps">
                            <i class="bi bi-map-fill"></i> Maps
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (!$hasDestinations): ?>
        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-compass"></i>
                <h3>Destinasi Tidak Ditemukan</h3>
                <p>Coba kategori lain atau gunakan pencarian untuk menemukan destinasi impian Anda</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 900,
    once: true,
    easing: 'ease-out-cubic',
    offset: 100
});

// Search functionality
const searchInput = document.getElementById('searchInput');
const destinationItems = document.querySelectorAll('.destination-item');

searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase().trim();
    
    destinationItems.forEach(item => {
        const name = item.dataset.name;
        if (name.includes(searchTerm)) {
            item.style.display = 'block';
            AOS.refresh();
        } else {
            item.style.display = 'none';
        }
    });
});

// Initialize mini maps
<?php foreach ($destinations as $dest): ?>
<?php if (!empty($dest['latitude']) && !empty($dest['longitude'])): ?>
    (function() {
        const mapEl = document.getElementById('map-<?= $dest['id'] ?>');
        if (mapEl) {
            const map = L.map('map-<?= $dest['id'] ?>', {
                center: [<?= $dest['latitude'] ?>, <?= $dest['longitude'] ?>],
                zoom: 14,
                scrollWheelZoom: false,
                dragging: false,
                zoomControl: false
            });
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
            
            const icon = L.divIcon({
                className: 'custom-marker',
                html: '<div style="background: linear-gradient(135deg, #6366f1, #8b5cf6); width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 12px rgba(99,102,241,0.5);"></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });
            
            L.marker([<?= $dest['latitude'] ?>, <?= $dest['longitude'] ?>], {icon: icon}).addTo(map);
        }
    })();
<?php endif; ?>
<?php endforeach; ?>
</script>

<?php include 'includes/footer.php'; ?>