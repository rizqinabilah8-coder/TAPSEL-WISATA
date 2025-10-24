<?php
include 'includes/db.php';

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Wisata tidak ditemukan.");
}
$id = (int)$_GET['id'];

// Ambil destinasi utama
$stmt = $pdo->prepare("SELECT * FROM destinations WHERE id = ?");
$stmt->execute([$id]);
$dest = $stmt->fetch();

if (!$dest) {
    die("Wisata tidak ditemukan.");
}

// Ambil 4 destinasi populer (selain yang sedang dilihat)
$popularStmt = $pdo->prepare("
    SELECT id, name, image, category, rating
    FROM destinations 
    WHERE id != ? AND is_popular = 1 
    ORDER BY RAND()
    LIMIT 4
");
$popularStmt->execute([$id]);
$popularDestinations = $popularStmt->fetchAll();

// Ambil destinasi dari kategori yang sama
$relatedStmt = $pdo->prepare("
    SELECT id, name, image, category
    FROM destinations 
    WHERE id != ? AND category = ?
    ORDER BY RAND()
    LIMIT 3
");
$relatedStmt->execute([$id, $dest['category']]);
$relatedDestinations = $relatedStmt->fetchAll();

$page_title = htmlspecialchars($dest['name']) . " - Tapsel Wisata";

// Script peta
$map_script = "
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('map-detail').setView([{$dest['latitude']}, {$dest['longitude']}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    const icon = L.divIcon({
        className: 'custom-marker',
        html: '<div style=\"background: linear-gradient(135deg, #6366f1, #8b5cf6); width: 40px; height: 40px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 4px 16px rgba(99,102,241,0.5); display: flex; align-items: center; justify-content: center;\"><i class=\"bi bi-geo-alt-fill\" style=\"transform: rotate(45deg); color: white; font-size: 20px;\"></i></div>',
        iconSize: [40, 40],
        iconAnchor: [20, 40]
    });
    
    L.marker([{$dest['latitude']}, {$dest['longitude']}], {icon: icon})
        .addTo(map)
        .bindPopup(`<div style='font-family: Sora, sans-serif;'><strong style='color: #6366f1; font-size: 1.1rem;'>" . addslashes(htmlspecialchars($dest['name'])) . "</strong><br><span style='color: #64748b;'>" . addslashes(htmlspecialchars($dest['address'])) . "</span></div>`)
        .openPopup();
});
";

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
    --shadow-gold: 0 8px 32px rgba(251, 191, 36, 0.3);
    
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

/* Back Button - PREMIUM */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.8rem;
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    color: var(--accent-violet);
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    padding: 1rem 2rem;
    border-radius: 100px;
    transition: var(--transition-smooth);
    margin-bottom: 2.5rem;
    box-shadow: var(--shadow-sm);
    font-family: 'Sora', sans-serif;
    position: relative;
    overflow: hidden;
}

.back-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: -1;
}

.back-btn:hover::before {
    opacity: 1;
}

.back-btn:hover {
    color: white;
    border-color: transparent;
    transform: translateX(-12px);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
}

/* Hero Section - SPECTACULAR WITH PARALLAX */
.hero-wrapper {
    position: relative;
    margin-bottom: 4rem;
}

.detail-hero {
    height: 65vh;
    min-height: 500px;
    width: 100%;
    border-radius: 48px;
    overflow: hidden;
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    position: relative;
    border: 3px solid var(--card-border);
}

.detail-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.3) 50%, transparent 100%);
    z-index: 1;
}

.detail-hero img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.detail-hero:hover img {
    transform: scale(1.15);
}

.hero-badge {
    position: absolute;
    top: 2rem;
    right: 2rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
    backdrop-filter: blur(12px);
    padding: 0.8rem 1.8rem;
    border-radius: 100px;
    font-weight: 800;
    font-size: 0.95rem;
    font-family: 'Sora', sans-serif;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
    border: 2px solid rgba(255, 255, 255, 0.5);
}

.hero-badge i {
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 1.2rem;
}

.detail-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 3.5rem;
    color: white;
    z-index: 2;
}

.detail-overlay h1 {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 900;
    letter-spacing: -0.04em;
    margin-bottom: 1.2rem;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(0, 0, 0, 0.5));
}

.location-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.8rem;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(16px);
    padding: 0.8rem 1.5rem;
    border-radius: 100px;
    font-size: 1.1rem;
    font-weight: 500;
    font-family: 'Space Grotesk', sans-serif;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.location-badge i {
    font-size: 1.3rem;
}

/* Stats Bar - NEW! */
.stats-bar {
    display: flex;
    gap: 2rem;
    margin: -3rem 0 3rem;
    position: relative;
    z-index: 10;
    flex-wrap: wrap;
    justify-content: center;
}

.stat-item {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 24px;
    padding: 1.8rem 2.5rem;
    min-width: 200px;
    text-align: center;
    box-shadow: var(--shadow-lg);
    transition: var(--transition-bounce);
    position: relative;
    overflow: hidden;
}

.stat-item::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-vivid);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.stat-item:hover::before {
    opacity: 0.1;
}

.stat-item:hover {
    transform: translateY(-12px) scale(1.05);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.8);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 0.8rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
}

.stat-value {
    font-size: 2rem;
    font-weight: 900;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-family: 'Sora', sans-serif;
    margin-bottom: 0.3rem;
    position: relative;
}

.stat-label {
    font-size: 0.9rem;
    color: var(--text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-family: 'Space Grotesk', sans-serif;
    position: relative;
}

/* Rating Section - ENHANCED */
.rating-showcase {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid rgba(251, 191, 36, 0.3);
    border-radius: 28px;
    padding: 2rem;
    margin: 2rem 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    box-shadow: var(--shadow-gold);
    position: relative;
    overflow: hidden;
}

.rating-showcase::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-gold);
    opacity: 0.08;
}

.rating-left {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    position: relative;
}

.rating-number {
    font-size: 4rem;
    font-weight: 900;
    background: var(--gradient-gold);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-family: 'Sora', sans-serif;
    line-height: 1;
}

.rating-stars-large {
    display: flex;
    gap: 0.4rem;
}

.rating-stars-large i {
    font-size: 2rem;
    color: #fbbf24;
    filter: drop-shadow(0 2px 8px rgba(251, 191, 36, 0.4));
}

.rating-text {
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 600;
}

/* Quick Actions - ENHANCED */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
    margin: 3rem 0;
}

.action-btn {
    padding: 1.5rem;
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.05rem;
    transition: var(--transition-smooth);
    box-shadow: var(--shadow-sm);
    font-family: 'Sora', sans-serif;
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.action-btn.primary {
    background: var(--gradient-primary);
    color: white;
    border-color: transparent;
    box-shadow: var(--shadow-md);
}

.action-btn.primary::before {
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
}

.action-btn.secondary {
    color: var(--accent-violet);
}

.action-btn:hover::before {
    opacity: 1;
}

.action-btn:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
    color: white;
}

.action-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    position: relative;
    z-index: 1;
}

.action-btn.primary .action-icon {
    background: rgba(255, 255, 255, 0.2);
}

.action-text {
    position: relative;
    z-index: 1;
}

/* Content Section - ELEGANT */
.content-section {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2.5rem;
    margin: 3rem 0;
}

.detail-card {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 32px;
    padding: 3rem;
    box-shadow: var(--shadow-lg);
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
}

.detail-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(
        from 0deg at 50% 50%,
        transparent 0deg,
        rgba(139, 92, 246, 0.1) 90deg,
        transparent 180deg,
        rgba(99, 102, 241, 0.1) 270deg,
        transparent 360deg
    );
    opacity: 0;
    transition: opacity 0.6s ease;
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    100% { transform: rotate(360deg); }
}

.detail-card:hover::before {
    opacity: 1;
}

.detail-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.6);
}

.card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
    position: relative;
}

.card-icon {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    box-shadow: var(--shadow-md);
}

.card-title {
    font-size: 1.8rem;
    font-weight: 800;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-family: 'Sora', sans-serif;
    filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.3));
}

.description-text {
    line-height: 2;
    color: var(--text-secondary);
    font-size: 1.15rem;
    font-family: 'Space Grotesk', sans-serif;
    position: relative;
}

/* Facilities - ENHANCED */
.facilities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1.2rem;
    margin-top: 2rem;
    position: relative;
}

.facility-item {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(139, 92, 246, 0.08));
    border: 2px solid rgba(139, 92, 246, 0.2);
    border-radius: 20px;
    padding: 1.3rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: var(--transition-bounce);
    position: relative;
    overflow: hidden;
}

.facility-item::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.facility-item:hover::before {
    opacity: 1;
}

.facility-item:hover {
    color: white;
    transform: translateY(-6px) scale(1.05);
    box-shadow: var(--shadow-lg);
    border-color: transparent;
}

.facility-icon {
    width: 45px;
    height: 45px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
    flex-shrink: 0;
    position: relative;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.facility-item:hover .facility-icon {
    background: white;
    color: var(--accent-violet);
}

.facility-name {
    font-weight: 600;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 0.95rem;
    position: relative;
}

/* Map Section - FUTURISTIC */
.map-wrapper {
    position: sticky;
    top: 2rem;
}

.map-container {
    height: 450px;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 2px solid var(--card-border);
    transition: var(--transition-smooth);
    margin-bottom: 1.5rem;
}

.map-container:hover {
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    transform: scale(1.02);
}

.map-actions {
    display: flex;
    gap: 1rem;
}

.map-btn {
    flex: 1;
    padding: 1rem;
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.95rem;
    transition: var(--transition-smooth);
    font-family: 'Sora', sans-serif;
    color: var(--text-primary);
}

.map-btn:hover {
    background: var(--gradient-primary);
    color: white;
    border-color: transparent;
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

/* Related & Popular Section - STUNNING */
.recommendations-section {
    margin: 5rem 0;
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title {
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 900;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
    font-family: 'Sora', sans-serif;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.section-subtitle {
    font-size: 1.15rem;
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
}

.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
}

.destination-card {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    border: 2px solid var(--card-border);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition-smooth);
    text-decoration: none;
    color: inherit;
    position: relative;
    display: flex;
    flex-direction: column;
}

.destination-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-vivid);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}

.destination-card:hover::before {
    opacity: 0.12;
}

.destination-card:hover {
    transform: translateY(-16px) scale(1.03);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.8);
}

.card-image {
    height: 220px;
    overflow: hidden;
    position: relative;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
}

.destination-card:hover .card-image img {
    transform: scale(1.2) rotate(2deg);
}

.card-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
    backdrop-filter: blur(8px);
    padding: 0.5rem 1.2rem;
    border-radius: 100px;
    font-size: 0.85rem;
    font-weight: 700;
    font-family: 'Sora', sans-serif;
    color: var(--accent-violet);
    z-index: 1;
}

.card-rating {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    padding: 0.5rem 1rem;
    border-radius: 100px;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    font-family: 'Sora', sans-serif;
    z-index: 1;
}

.card-rating i {
    color: #fbbf24;
}

.card-content {
    padding: 1.8rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 1;
}

.card-name {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 0.8rem;
    font-family: 'Sora', sans-serif;
    line-height: 1.3;
}

.card-arrow {
    margin-top: auto;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    color: var(--accent-violet);
    font-weight: 700;
    font-size: 0.95rem;
    font-family: 'Space Grotesk', sans-serif;
}

.destination-card:hover .card-arrow {
    color: var(--accent-violet);
    transform: translateX(8px);
}

.card-arrow i {
    transition: transform 0.4s ease;
}

.destination-card:hover .card-arrow i {
    transform: translateX(6px);
}

/* Responsive */
@media (max-width: 1200px) {
    .content-section {
        grid-template-columns: 1fr;
    }
    
    .map-wrapper {
        position: static;
    }
}

@media (max-width: 992px) {
    .detail-hero { height: 55vh; min-height: 400px; }
    .stats-bar { margin: -2rem 0 2rem; }
}

@media (max-width: 768px) {
    .detail-hero { 
        height: 50vh; 
        min-height: 350px; 
        border-radius: 32px; 
    }
    .detail-overlay { padding: 2rem; }
    .stats-bar { 
        flex-direction: column; 
        align-items: stretch; 
        margin: -2rem 1rem 2rem; 
    }
    .rating-showcase { flex-direction: column; text-align: center; }
    .quick-actions { grid-template-columns: 1fr; }
    .detail-card { padding: 2rem; }
    .destinations-grid { grid-template-columns: 1fr; }
}

@media (max-width: 576px) {
    .detail-hero { 
        height: 40vh; 
        min-height: 300px; 
        border-radius: 24px; 
    }
    .detail-overlay { padding: 1.5rem; }
    .back-btn { padding: 0.8rem 1.5rem; font-size: 0.95rem; }
    .facilities-grid { grid-template-columns: 1fr; }
}

/* Custom Leaflet Marker */
.custom-marker {
    background: transparent;
    border: none;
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

<div class="container py-5">
    <!-- Back Button -->
    <a href="wisata.php" class="back-btn" data-aos="fade-right">
        <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Daftar Wisata
    </a>

    <!-- Hero Section -->
    <div class="hero-wrapper">
        <div class="detail-hero" data-aos="zoom-in">
            <?php if (!empty($dest['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($dest['image']) ?>" 
                     alt="<?= htmlspecialchars($dest['name']) ?>"
                     onerror="this.style.display='none'; this.parentElement.querySelector('.fallback-img').style.display='flex';">
                <div class="fallback-img" style="display:none;">
                    <i class="bi bi-image-fill"></i>
                </div>
            <?php else: ?>
                <div class="fallback-img" style="width:100%; height:100%; background: var(--gradient-primary); display:flex; align-items:center; justify-content:center; color:white; font-size:6rem;">
                    <i class="bi bi-image-fill"></i>
                </div>
            <?php endif; ?>
            
            <?php if ($dest['is_popular']): ?>
            <div class="hero-badge">
                <i class="bi bi-star-fill"></i> Destinasi Populer
            </div>
            <?php endif; ?>
            
            <div class="detail-overlay">
                <h1><?= htmlspecialchars($dest['name']) ?></h1>
                <div class="location-badge">
                    <i class="bi bi-geo-alt-fill"></i>
                    <?= htmlspecialchars($dest['address']) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="stats-bar">
        <?php if (!empty($dest['price'])): ?>
        <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-icon">💰</div>
            <div class="stat-value">
                <?= $dest['price'] > 0 ? 'Rp ' . number_format($dest['price'], 0, ',', '.') : 'Gratis' ?>
            </div>
            <div class="stat-label">Harga Tiket</div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($dest['open_time']) && !empty($dest['close_time'])): ?>
        <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-icon">⏰</div>
            <div class="stat-value">
                <?= date('H:i', strtotime($dest['open_time'])) ?> - <?= date('H:i', strtotime($dest['close_time'])) ?>
            </div>
            <div class="stat-label">Jam Buka</div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($dest['category'])): ?>
        <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-icon">🏷️</div>
            <div class="stat-value"><?= htmlspecialchars($dest['category']) ?></div>
            <div class="stat-label">Kategori</div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Rating Showcase -->
    <?php if (!empty($dest['rating'])): ?>
    <div class="rating-showcase" data-aos="fade-up">
        <div class="rating-left">
            <div class="rating-number"><?= number_format($dest['rating'], 1) ?></div>
            <div>
                <div class="rating-stars-large">
                    <?php for($i = 0; $i < 5; $i++): ?>
                        <i class="bi bi-star<?= $i < floor($dest['rating']) ? '-fill' : '' ?>"></i>
                    <?php endfor; ?>
                </div>
                <div class="rating-text">Berdasarkan ulasan pengunjung</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <?php if (!empty($dest['latitude']) && !empty($dest['longitude'])): ?>
        <a href="https://www.google.com/maps?q=<?= $dest['latitude'] ?>,<?= $dest['longitude'] ?>" 
           target="_blank" class="action-btn primary" data-aos="zoom-in" data-aos-delay="100">
            <div class="action-icon">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <span class="action-text">Buka di Google Maps</span>
        </a>
        <?php endif; ?>
        
        <a href="https://wa.me/?text=<?= urlencode('Lihat destinasi wisata keren ini: ' . $dest['name'] . ' - ' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
           target="_blank" class="action-btn secondary" data-aos="zoom-in" data-aos-delay="200">
            <div class="action-icon">
                <i class="bi bi-whatsapp"></i>
            </div>
            <span class="action-text">Bagikan via WhatsApp</span>
        </a>
        
        <a href="#" class="action-btn secondary" data-aos="zoom-in" data-aos-delay="300" onclick="navigator.share ? navigator.share({title: '<?= addslashes($dest['name']) ?>', text: 'Lihat destinasi wisata ini!', url: window.location.href}) : alert('Browser tidak support share'); return false;">
            <div class="action-icon">
                <i class="bi bi-share-fill"></i>
            </div>
            <span class="action-text">Share</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="content-section">
        <div>
            <!-- Description -->
            <div class="detail-card" data-aos="fade-right">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <h2 class="card-title">Tentang Destinasi</h2>
                </div>
                <div class="description-text">
                    <?= nl2br(htmlspecialchars($dest['description'])) ?>
                </div>
            </div>

            <!-- Facilities -->
            <?php if (!empty($dest['facilities'])): ?>
            <div class="detail-card mt-4" data-aos="fade-right" data-aos-delay="100">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h2 class="card-title">Fasilitas Tersedia</h2>
                </div>
                <div class="facilities-grid">
                    <?php 
                    $facilities = is_string($dest['facilities']) ? explode(',', $dest['facilities']) : [];
                    foreach ($facilities as $facility): 
                    ?>
                    <div class="facility-item">
                        <div class="facility-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <span class="facility-name"><?= htmlspecialchars(trim($facility)) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Map Section -->
        <div class="map-wrapper">
            <div class="detail-card" data-aos="fade-left">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="bi bi-map-fill"></i>
                    </div>
                    <h2 class="card-title">Lokasi</h2>
                </div>
                <div id="map-detail" class="map-container"></div>
                <div class="map-actions">
                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $dest['latitude'] ?>,<?= $dest['longitude'] ?>" 
                       target="_blank" class="map-btn">
                        <i class="bi bi-compass"></i> Navigasi
                    </a>
                    <a href="https://www.google.com/maps?q=<?= $dest['latitude'] ?>,<?= $dest['longitude'] ?>" 
                       target="_blank" class="map-btn">
                        <i class="bi bi-fullscreen"></i> Buka
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Destinations -->
    <?php if (!empty($relatedDestinations)): ?>
    <div class="recommendations-section">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Destinasi Serupa</h2>
            <p class="section-subtitle">Wisata <?= htmlspecialchars($dest['category']) ?> lainnya yang menarik</p>
        </div>
        <div class="destinations-grid">
            <?php foreach ($relatedDestinations as $index => $related): ?>
            <a href="detail.php?id=<?= $related['id'] ?>" class="destination-card" data-aos="zoom-in" data-aos-delay="<?= $index * 100 ?>">
                <div class="card-image">
                    <img src="<?= !empty($related['image']) ? 'uploads/' . htmlspecialchars($related['image']) : 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=80' ?>" 
                         alt="<?= htmlspecialchars($related['name']) ?>">
                    <div class="card-badge"><?= htmlspecialchars($related['category']) ?></div>
                </div>
                <div class="card-content">
                    <h3 class="card-name"><?= htmlspecialchars($related['name']) ?></h3>
                    <div class="card-arrow">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Popular Destinations -->
    <?php if (!empty($popularDestinations)): ?>
    <div class="recommendations-section">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Destinasi Populer</h2>
            <p class="section-subtitle">Wisata terfavorit di Tapanuli Selatan</p>
        </div>
        <div class="destinations-grid">
            <?php foreach ($popularDestinations as $index => $pop): ?>
            <a href="detail.php?id=<?= $pop['id'] ?>" class="destination-card" data-aos="zoom-in" data-aos-delay="<?= $index * 100 ?>">
                <div class="card-image">
                    <img src="<?= !empty($pop['image']) ? 'uploads/' . htmlspecialchars($pop['image']) : 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=80' ?>" 
                         alt="<?= htmlspecialchars($pop['name']) ?>">
                    <div class="card-badge">⭐ Populer</div>
                    <?php if (!empty($pop['rating'])): ?>
                    <div class="card-rating">
                        <i class="bi bi-star-fill"></i>
                        <?= number_format($pop['rating'], 1) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <h3 class="card-name"><?= htmlspecialchars($pop['name']) ?></h3>
                    <div class="card-arrow">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 800,
    once: true,
    easing: 'ease-out-cubic'
});

// Initialize Map
<?= $map_script ?>
</script>

<?php include 'includes/footer.php'; ?>