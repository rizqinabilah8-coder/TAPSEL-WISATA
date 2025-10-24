<?php
$page_title = "Pariwisata Tapanuli Selatan";
include 'includes/db.php';

// Ambil destinasi populer untuk galeri (hanya yang punya gambar)
$stmt = $pdo->query("SELECT * FROM destinations WHERE is_popular = 1 AND image IS NOT NULL ORDER BY name LIMIT 6");
$gallery_images = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil destinasi populer untuk card
$stmt2 = $pdo->query("SELECT * FROM destinations WHERE is_popular = 1 ORDER BY name LIMIT 6");
$popular_destinations = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Hitung total destinasi
$stmtAll = $pdo->query("SELECT COUNT(*) FROM destinations WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
$total_destinations = (int) $stmtAll->fetchColumn();
$popular_count = count($popular_destinations);

include 'includes/header.php';
?>

<!-- Google Fonts - Ultra Premium -->
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- AOS + Swiper CSS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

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
    --gradient-main: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #667eea 100%);
    --gradient-primary: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #3b82f6 100%);
    --gradient-secondary: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
    --gradient-vivid: linear-gradient(135deg, #a78bfa 0%, #6366f1 25%, #3b82f6 75%, #06b6d4 100%);
    --gradient-shine: linear-gradient(135deg, #c7d2fe 0%, #ddd6fe 50%, #bfdbfe 100%);
    
    /* Neutral Colors */
    --gray-50: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-800: #1e293b;
    --gray-900: #0f172a;
    
    /* Light Mode */
    --card-bg: rgba(255, 255, 255, 0.85);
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
    --shadow-glow: 0 0 60px rgba(139, 92, 246, 0.4);
    
    /* Effects */
    --blur-glass: blur(24px);
    --transition-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-bounce: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.dark-mode {
    --card-bg: rgba(30, 41, 59, 0.7);
    --card-border: rgba(139, 92, 246, 0.2);
    --text-primary: #f1f5f9;
    --text-secondary: #cbd5e1;
    --bg-main: #0f172a;
    
    --shadow-sm: 0 2px 12px rgba(139, 92, 246, 0.2);
    --shadow-md: 0 4px 20px rgba(139, 92, 246, 0.3);
    --shadow-lg: 0 8px 36px rgba(139, 92, 246, 0.4);
    --shadow-xl: 0 16px 56px rgba(139, 92, 246, 0.5);
    --shadow-2xl: 0 24px 72px rgba(139, 92, 246, 0.6);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: var(--bg-main);
    background-image: 
        radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
        radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.1) 0px, transparent 50%);
    color: var(--text-primary);
    overflow-x: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    line-height: 1.7;
    font-weight: 400;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.dark-mode body {
    background: var(--bg-main);
    background-image: 
        radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.2) 0px, transparent 50%),
        radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.2) 0px, transparent 50%);
}

/* Premium Typography */
h1, h2, h3, h4, h5, h6 {
    font-family: 'Sora', sans-serif;
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.2;
}

/* Hero Section - SPEKTAKULER! */
.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--gradient-primary);
    margin-bottom: 0;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 30%, rgba(167, 139, 250, 0.4) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.4) 0%, transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.3) 0%, transparent 60%);
    animation: heroGradient 20s ease infinite;
}

@keyframes heroGradient {
    0%, 100% { 
        opacity: 1; 
        transform: scale(1);
    }
    50% { 
        opacity: 0.8; 
        transform: scale(1.1);
    }
}

.hero::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(255, 255, 255, 0.03) 2px,
        rgba(255, 255, 255, 0.03) 4px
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
    padding: 3rem 2rem;
    color: white;
    z-index: 2;
    position: relative;
}

.hero h1 {
    font-size: clamp(2.8rem, 7vw, 5.5rem);
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 50%, #ddd6fe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 0 80px rgba(255, 255, 255, 0.5);
    animation: titleFloat 3s ease-in-out infinite;
}

@keyframes titleFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.hero p {
    font-size: clamp(1.15rem, 2.2vw, 1.5rem);
    opacity: 0.95;
    margin-bottom: 2.8rem;
    font-weight: 400;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.8;
    font-family: 'Space Grotesk', sans-serif;
    text-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
}

.btn-explore {
    background: linear-gradient(135deg, #ffffff 0%, #f3f4f6 100%);
    color: #6366f1;
    font-weight: 700;
    padding: 20px 56px;
    border-radius: 100px;
    font-size: 1.15rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 14px;
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.3),
        0 0 40px rgba(255, 255, 255, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    transition: var(--transition-smooth);
    border: 2px solid rgba(255, 255, 255, 0.4);
    font-family: 'Sora', sans-serif;
    letter-spacing: 0.02em;
    position: relative;
    overflow: hidden;
}

.btn-explore::before {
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

.btn-explore:hover::before {
    width: 400px;
    height: 400px;
}

.btn-explore:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 
        0 28px 80px rgba(0, 0, 0, 0.4),
        0 0 60px rgba(255, 255, 255, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 1);
    border-color: rgba(255, 255, 255, 0.8);
}

/* Stats Section - GLASSMORPHISM EXTREME */
.stats-section {
    margin: -5rem 0 7rem;
    position: relative;
    z-index: 10;
    padding: 0 1rem;
}

.stats-card {
    background: var(--card-bg);
    backdrop-filter: var(--blur-glass);
    -webkit-backdrop-filter: var(--blur-glass);
    border: 1px solid var(--card-border);
    border-radius: 32px;
    padding: 3rem 2rem;
    text-align: center;
    transition: var(--transition-smooth);
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.5s ease;
}

.stats-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-vivid);
    opacity: 0;
    transition: opacity 0.5s ease;
    border-radius: 32px;
    z-index: -1;
}

.stats-card:hover::before {
    transform: scaleX(1);
}

.stats-card:hover::after {
    opacity: 0.08;
}

.stats-card:hover {
    transform: translateY(-16px) scale(1.02);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.6);
}

.stats-icon {
    font-size: 3.5rem;
    margin-bottom: 1.5rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
    filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.4));
}

.stats-number {
    font-size: 4rem;
    font-weight: 900;
    background: var(--gradient-vivid);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0.8rem 0;
    line-height: 1;
    filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.3));
}

.stats-label {
    font-weight: 600;
    font-size: 1.15rem;
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    margin-top: 0.8rem;
}

/* Features Section - NEW! */
.features-section {
    margin: 7rem 0;
    padding: 0 1rem;
}

.features-section h3 {
    text-align: center;
    margin-bottom: 3.5rem;
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2.5rem;
    margin-top: 3rem;
}

.feature-card {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 32px;
    padding: 3rem;
    backdrop-filter: var(--blur-glass);
    transition: var(--transition-smooth);
    box-shadow: var(--shadow-md);
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 0;
}

.feature-card:hover::before {
    opacity: 0.06;
}

.feature-card:hover {
    transform: translateY(-12px);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.8);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-primary);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    margin-bottom: 2rem;
    position: relative;
    z-index: 1;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
}

.feature-title {
    font-size: 1.6rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: var(--text-primary);
    font-family: 'Sora', sans-serif;
    position: relative;
    z-index: 1;
}

.feature-desc {
    color: var(--text-secondary);
    line-height: 1.8;
    font-family: 'Space Grotesk', sans-serif;
    position: relative;
    z-index: 1;
}

/* Gallery Section - STUNNING */
.gallery-section {
    margin: 7rem 0;
    padding: 0 1rem;
}

.gallery-section h3 {
    text-align: center;
    margin-bottom: 3.5rem;
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.gallery-swiper .swiper-slide {
    padding: 0 12px;
}

.gallery-img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    border-radius: 28px;
    transition: var(--transition-smooth);
    box-shadow: var(--shadow-lg);
    border: 2px solid var(--card-border);
    position: relative;
}

.gallery-img:hover {
    transform: scale(1.05) translateY(-12px) rotate(1deg);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.6);
}

/* Category Section - NEW! */
.category-section {
    margin: 7rem 0;
    padding: 0 1rem;
}

.category-section h3 {
    text-align: center;
    margin-bottom: 3rem;
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.category-card {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 28px;
    padding: 2.5rem;
    text-align: center;
    backdrop-filter: var(--blur-glass);
    transition: var(--transition-bounce);
    box-shadow: var(--shadow-md);
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.category-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}

.category-card:hover::before {
    opacity: 0.1;
}

.category-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.8);
}

.category-icon {
    font-size: 3rem;
    margin-bottom: 1.5rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    z-index: 1;
}

.category-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.8rem;
    font-family: 'Sora', sans-serif;
    position: relative;
    z-index: 1;
}

.category-count {
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    position: relative;
    z-index: 1;
}

/* Map Section - FUTURISTIC */
.map-section {
    margin: 7rem 0;
    padding: 0 1rem;
}

.map-section h3 {
    text-align: center;
    margin-bottom: 2.5rem;
    font-size: clamp(2.2rem, 5vw, 3.2rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.map-card {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 32px;
    padding: 3rem;
    backdrop-filter: var(--blur-glass);
    box-shadow: var(--shadow-xl);
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
}

.map-card::before {
    content: '';
    position: absolute;
    inset: -2px;
    background: var(--gradient-primary);
    border-radius: 32px;
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: -1;
}

.map-card:hover::before {
    opacity: 0.15;
}

.map-card:hover {
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    transform: translateY(-8px);
    border-color: rgba(139, 92, 246, 0.8);
}

#tapsel-map {
    height: 450px;
    width: 100%;
    border-radius: 24px;
    box-shadow: inset 0 2px 16px rgba(99, 102, 241, 0.1);
    border: 1px solid var(--card-border);
}

/* Tips Section - VIBRANT */
.tips-section {
    margin: 7rem 0;
    padding: 0 1rem;
}

.tips-section h3 {
    text-align: center;
    margin-bottom: 3rem;
    font-size: clamp(2.2rem, 5vw, 3.2rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2.5rem;
    margin-top: 2.5rem;
}

.tip-card {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 28px;
    padding: 2.5rem;
    text-align: center;
    transition: var(--transition-bounce);
    backdrop-filter: var(--blur-glass);
    box-shadow: var(--shadow-md);
    position: relative;
    overflow: hidden;
}

.tip-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: var(--gradient-vivid);
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 0;
}

.tip-card:hover::before {
    opacity: 0.08;
}

.tip-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transition: transform 0.5s ease;
}

.tip-card:hover::after {
    transform: scaleX(1);
}

.tip-card:hover {
    transform: translateY(-12px) scale(1.03);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.6);
}

.tip-icon {
    font-size: 3.2rem;
    margin-bottom: 1.5rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.4));
}

.tip-title {
    font-weight: 700;
    margin-bottom: 1rem;
    font-size: 1.3rem;
    color: var(--text-primary);
    font-family: 'Sora', sans-serif;
    position: relative;
    z-index: 1;
}

.tip-card p {
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    line-height: 1.7;
    position: relative;
    z-index: 1;
}

/* Testimonial Section - NEW! */
.testimonial-section {
    margin: 7rem 0;
    padding: 0 1rem;
}

.testimonial-section h3 {
    text-align: center;
    margin-bottom: 3.5rem;
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.testimonial-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2.5rem;
}

.testimonial-card {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 28px;
    padding: 3rem;
    backdrop-filter: var(--blur-glass);
    box-shadow: var(--shadow-md);
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
}

.testimonial-card::before {
    content: '"';
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 8rem;
    opacity: 0.05;
    font-family: Georgia, serif;
    color: var(--primary-purple);
    z-index: 0;
}

.testimonial-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.6);
}

.testimonial-text {
    font-style: italic;
    color: var(--text-secondary);
    margin-bottom: 2rem;
    line-height: 1.8;
    font-family: 'Space Grotesk', sans-serif;
    position: relative;
    z-index: 1;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    z-index: 1;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gradient-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.2rem;
}

.author-info h5 {
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.3rem;
    font-family: 'Sora', sans-serif;
}

.author-info p {
    color: var(--text-secondary);
    font-size: 0.9rem;
    font-family: 'Space Grotesk', sans-serif;
}

/* Destination Cards - MAGNIFICENT */
.dest-card {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 32px;
    overflow: hidden;
    height: 100%;
    transition: var(--transition-smooth);
    backdrop-filter: var(--blur-glass);
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-md);
    position: relative;
}

.dest-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-vivid);
    opacity: 0;
    transition: opacity 0.5s ease;
    pointer-events: none;
    z-index: 1;
}

.dest-card:hover::before {
    opacity: 0.12;
}

.dest-card:hover {
    transform: translateY(-16px) scale(1.02);
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border-color: rgba(139, 92, 246, 0.8);
}

.dest-img {
    height: 280px;
    width: 100%;
    object-fit: cover;
    transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
    filter: brightness(0.95);
}

.dest-card:hover .dest-img {
    transform: scale(1.15) rotate(1deg);
    filter: brightness(1.05);
}

.dest-body {
    padding: 2.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 2;
}

.dest-title {
    font-weight: 800;
    font-size: 1.6rem;
    margin-bottom: 1.2rem;
    color: var(--text-primary);
    line-height: 1.3;
    font-family: 'Sora', sans-serif;
}

.dest-address {
    font-size: 1.05rem;
    color: var(--text-secondary);
    margin-bottom: 1.8rem;
    flex-grow: 1;
    line-height: 1.8;
    font-family: 'Space Grotesk', sans-serif;
}

.dest-badge {
    display: inline-block;
    background: var(--gradient-primary);
    color: white;
    font-size: 0.9rem;
    padding: 0.6rem 1.5rem;
    border-radius: 100px;
    font-weight: 700;
    margin-bottom: 1.8rem;
    width: fit-content;
    letter-spacing: 0.02em;
    font-family: 'Sora', sans-serif;
    box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
}

.btn-detail {
    background: var(--gradient-primary);
    color: white;
    border: none;
    border-radius: 100px;
    padding: 14px 32px;
    font-weight: 700;
    font-size: 1.05rem;
    transition: var(--transition-smooth);
    width: fit-content;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    font-family: 'Sora', sans-serif;
    letter-spacing: 0.02em;
    position: relative;
    overflow: hidden;
}

.btn-detail::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.btn-detail:hover::before {
    opacity: 1;
}

.btn-detail:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(99, 102, 241, 0.6), var(--shadow-glow);
    color: white;
}

/* CTA Section - SPECTACULAR! */
.cta-section {
    background: var(--gradient-primary);
    color: white;
    padding: 7rem 2rem;
    text-align: center;
    border-radius: 48px;
    margin: 9rem 0 7rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-2xl), var(--shadow-glow);
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 70% 80%, rgba(167, 139, 250, 0.3) 0%, transparent 60%),
        radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.2) 0%, transparent 70%);
    animation: ctaPulse 15s ease infinite;
}

@keyframes ctaPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.05); }
}

.cta-section::after {
    content: '';
    position: absolute;
    inset: -100%;
    background: conic-gradient(
        from 0deg at 50% 50%,
        transparent 0deg,
        rgba(255, 255, 255, 0.1) 90deg,
        transparent 180deg,
        rgba(255, 255, 255, 0.1) 270deg,
        transparent 360deg
    );
    animation: ctaRotate 20s linear infinite;
}

@keyframes ctaRotate {
    100% { transform: rotate(360deg); }
}

.cta-content {
    position: relative;
    z-index: 2;
    max-width: 850px;
    margin: 0 auto;
}

.cta-section h2 {
    font-size: clamp(2.2rem, 5.5vw, 4rem);
    margin-bottom: 1.8rem;
    font-weight: 900;
    text-shadow: 0 4px 24px rgba(0, 0, 0, 0.3);
    letter-spacing: -0.03em;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.cta-section p {
    font-size: clamp(1.15rem, 2.2vw, 1.4rem);
    opacity: 0.95;
    margin-bottom: 3rem;
    max-width: 650px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.9;
    font-family: 'Space Grotesk', sans-serif;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
}

.cta-btn {
    background: linear-gradient(135deg, #ffffff, #f3f4f6);
    color: #6366f1;
    font-weight: 800;
    padding: 20px 60px;
    border-radius: 100px;
    font-size: 1.25rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 14px;
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.4),
        0 0 40px rgba(255, 255, 255, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    transition: var(--transition-smooth);
    font-family: 'Sora', sans-serif;
    letter-spacing: 0.02em;
    border: 2px solid rgba(255, 255, 255, 0.5);
}

.cta-btn:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 
        0 28px 80px rgba(0, 0, 0, 0.5),
        0 0 60px rgba(255, 255, 255, 0.6),
        inset 0 1px 0 rgba(255, 255, 255, 1);
    color: #6366f1;
    border-color: rgba(255, 255, 255, 0.9);
}

/* Content Boxes - PREMIUM */
.content-box {
    background: var(--card-bg);
    border: 2px solid var(--card-border);
    border-radius: 32px;
    padding: 3rem;
    backdrop-filter: var(--blur-glass);
    transition: var(--transition-smooth);
    box-shadow: var(--shadow-md);
    position: relative;
    overflow: hidden;
}

.content-box::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 0;
}

.content-box:hover::before {
    opacity: 0.06;
}

.content-box:hover {
    border-color: rgba(139, 92, 246, 0.8);
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl), var(--shadow-glow);
}

.content-box h3 {
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1.8rem;
    font-weight: 800;
    font-size: 1.8rem;
    display: flex;
    align-items: center;
    gap: 14px;
    font-family: 'Sora', sans-serif;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.3));
}

.content-box p {
    color: var(--text-secondary);
    font-family: 'Space Grotesk', sans-serif;
    line-height: 1.8;
    font-size: 1.08rem;
    position: relative;
    z-index: 1;
}

/* Section Heading Styles */
.d-flex h2 {
    font-size: clamp(2.2rem, 4.5vw, 3.2rem);
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.3));
}

.d-flex a {
    color: #6366f1 !important;
    font-weight: 700 !important;
    font-size: 1.15rem !important;
    font-family: 'Sora', sans-serif !important;
    transition: var(--transition-smooth);
    position: relative;
}

.d-flex a::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0;
    height: 3px;
    background: var(--gradient-primary);
    transition: width 0.4s ease;
}

.d-flex a:hover::after {
    width: 100%;
}

.d-flex a:hover {
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transform: translateX(8px);
}

/* Responsive Design */
@media (max-width: 992px) {
    .hero h1 { font-size: clamp(2.5rem, 6vw, 4rem); }
    .stats-number { font-size: 3.2rem; }
}

@media (max-width: 768px) {
    .stats-card { padding: 2.2rem 1.8rem; }
    .btn-explore, .cta-btn {
        padding: 16px 40px;
        font-size: 1.08rem;
    }
    .gallery-img { height: 320px; }
    #tapsel-map { height: 360px; }
    .tips-grid, .features-grid, .category-grid, .testimonial-grid {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 2rem;
    }
}

@media (max-width: 576px) {
    .hero { min-height: 85vh; }
    .stats-section { margin: -3.5rem 0 5rem; }
    .stats-card { padding: 2rem 1.5rem; }
    .stats-number { font-size: 2.8rem; }
    .dest-card { margin-bottom: 2rem; }
    .cta-section { 
        padding: 4.5rem 1.8rem; 
        border-radius: 32px;
        margin: 6rem 0 5rem;
    }
    .map-card, .content-box, .feature-card, .testimonial-card { padding: 2rem; }
}

/* Swiper Pagination - GRADIENT STYLE */
.swiper-pagination-bullet {
    background: var(--gradient-primary);
    opacity: 0.4;
    width: 12px;
    height: 12px;
}

.swiper-pagination-bullet-active {
    opacity: 1;
    width: 32px;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.5);
}

/* Smooth Scrolling */
html {
    scroll-behavior: smooth;
}

/* Selection Color */
::selection {
    background: rgba(139, 92, 246, 0.3);
    color: var(--text-primary);
}

/* Scrollbar Custom */
::-webkit-scrollbar {
    width: 12px;
}

::-webkit-scrollbar-track {
    background: var(--gray-100);
}

::-webkit-scrollbar-thumb {
    background: var(--gradient-primary);
    border-radius: 6px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--gradient-secondary);
}

.dark-mode ::-webkit-scrollbar-track {
    background: var(--gray-900);
}
</style>

<!-- Hero -->
<section class="hero">
    <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
        <h1>Temukan Pesona Tapanuli Selatan</h1>
        <p>Dari air terjun megah hingga warisan budaya Batak yang abadi — semuanya dalam genggaman Anda.</p>
        <a href="wisata.php" class="btn-explore">
            <i class="bi bi-binoculars"></i> Jelajahi Sekarang
        </a>
    </div>
</section>

<div class="container">
    <!-- Statistik -->
    <div class="stats-section" data-aos="fade-up">
        <div class="row g-4">
            <div class="col-md-6 col-lg-6">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stats-icon"><i class="bi bi-geo-alt"></i></div>
                    <div class="stats-number" id="stat-total"><?= $total_destinations ?></div>
                    <div class="stats-label">Destinasi Terdaftar</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stats-icon"><i class="bi bi-stars"></i></div>
                    <div class="stats-number" id="stat-popular"><?= $popular_count ?></div>
                    <div class="stats-label">Destinasi Unggulan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section - BARU! -->
    <div class="features-section" data-aos="fade-up">
        <h3>Mengapa Memilih Kami?</h3>
        <div class="features-grid">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon">
                    <i class="bi bi-compass"></i>
                </div>
                <h4 class="feature-title">Panduan Lengkap</h4>
                <p class="feature-desc">Informasi detail setiap destinasi dengan peta interaktif dan rute perjalanan yang jelas.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h4 class="feature-title">Terverifikasi</h4>
                <p class="feature-desc">Semua destinasi telah diverifikasi oleh Dinas Pariwisata untuk memastikan kualitas terbaik.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h4 class="feature-title">Update Berkala</h4>
                <p class="feature-desc">Informasi selalu diperbarui dengan kondisi terkini dari setiap lokasi wisata.</p>
            </div>
        </div>
    </div>

    <!-- Kategori Wisata - BARU! -->
    <div class="category-section" data-aos="fade-up">
        <h3>Jelajahi Berdasarkan Kategori</h3>
        <div class="category-grid">
            <div class="category-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="category-icon"><i class="bi bi-water"></i></div>
                <h4 class="category-title">Air Terjun</h4>
                <p class="category-count">Kesejukan alam yang memukau</p>
            </div>
            <div class="category-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="category-icon"><i class="bi bi-tree"></i></div>
                <h4 class="category-title">Wisata Alam</h4>
                <p class="category-count">Keindahan flora dan fauna</p>
            </div>
            <div class="category-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="category-icon"><i class="bi bi-buildings"></i></div>
                <h4 class="category-title">Budaya Batak</h4>
                <p class="category-count">Warisan leluhur yang kaya</p>
            </div>
            <div class="category-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="category-icon"><i class="bi bi-cup-hot"></i></div>
                <h4 class="category-title">Kuliner</h4>
                <p class="category-count">Cita rasa khas Tapanuli</p>
            </div>
        </div>
    </div>

    <!-- Galeri Foto Destinasi -->
    <?php if (!empty($gallery_images)): ?>
    <div class="gallery-section" data-aos="fade-up">
        <h3>Galeri Keindahan Tapsel</h3>
        <div class="swiper gallery-swiper">
            <div class="swiper-wrapper">
                <?php foreach ($gallery_images as $img): ?>
                <div class="swiper-slide">
                    <img src="uploads/<?= htmlspecialchars($img['image']) ?>" class="gallery-img" alt="<?= htmlspecialchars($img['name']) ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <?php endif; ?>

    <!-- PETA INTERAKTIF -->
    <div class="map-section" data-aos="fade-up">
        <h3>Lokasi Strategis</h3>
        <div class="map-card">
            <div id="tapsel-map"></div>
        </div>
    </div>

    <!-- Tips & Info Penting -->
    <div class="tips-section" data-aos="fade-up">
        <h3>Tips Wisata di Tapsel</h3>
        <div class="tips-grid">
            <div class="tip-card">
                <div class="tip-icon"><i class="bi bi-thermometer"></i></div>
                <h5 class="tip-title">Cuaca</h5>
                <p>Suhu 15–25°C. Bawa jaket hangat untuk kenyamanan maksimal!</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="bi bi-cash-coin"></i></div>
                <h5 class="tip-title">Pembayaran</h5>
                <p>Siapkan uang tunai karena tidak semua tempat menerima e-wallet.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="bi bi-car-front"></i></div>
                <h5 class="tip-title">Transportasi</h5>
                <p>Kendaraan pribadi atau rental untuk fleksibilitas perjalanan.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="bi bi-hand-thumbs-up"></i></div>
                <h5 class="tip-title">Adat Istiadat</h5>
                <p>Hormati budaya dan tradisi Batak setempat selama berkunjung.</p>
            </div>
        </div>
    </div>

    <!-- Konten Tambahan -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4" data-aos="fade-right">
            <div class="content-box">
                <h3><i class="bi bi-lightbulb"></i> Visi Kami</h3>
                <p>Mengangkat potensi pariwisata Tapanuli Selatan ke kancah nasional dan internasional melalui informasi digital yang akurat, menarik, dan mudah diakses oleh seluruh wisatawan.</p>
            </div>
        </div>
        <div class="col-md-6 mb-4" data-aos="fade-left">
            <div class="content-box">
                <h3><i class="bi bi-shield-check"></i> Keamanan & Kenyamanan</h3>
                <p>Semua destinasi telah diverifikasi oleh Dinas Pariwisata Tapsel untuk memastikan keamanan dan kenyamanan pengunjung. Kami berkomitmen memberikan informasi terbaik.</p>
            </div>
        </div>
    </div>

    <!-- Destinasi Populer -->
    <div class="mb-5" data-aos="fade-up">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Destinasi Unggulan</h2>
            <a href="wisata.php" class="text-decoration-none">
                Lihat Semua →
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($popular_destinations as $dest): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= (array_search($dest, $popular_destinations) % 3) * 100 ?>">
                <div class="dest-card">
                    <img src="<?= !empty($dest['image']) ? 'uploads/' . htmlspecialchars($dest['image']) : 'https://images.unsplash.com/photo-1506260408124-0f4e0d3a8c87?auto=format&fit=crop&w=600&q=80' ?>" 
                         class="dest-img" alt="<?= htmlspecialchars($dest['name']) ?>">
                    <div class="dest-body">
                        <span class="dest-badge"><i class="bi bi-star-fill"></i> Populer</span>
                        <h5 class="dest-title"><?= htmlspecialchars($dest['name']) ?></h5>
                        <p class="dest-address"><?= nl2br(htmlspecialchars($dest['address'] ?? 'Alamat tidak tersedia')) ?></p>
                        <a href="detail.php?id=<?= (int)$dest['id'] ?>" class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- CTA -->
    <div class="cta-section" data-aos="zoom-in">
        <div class="cta-content">
            <h2>Siap Menjelajah Surga Tersembunyi di Sumatra?</h2>
            <p>Rencanakan perjalanan impian Anda hari ini dengan informasi terlengkap dan panduan terpercaya hanya di Pariwisata Tapsel.</p>
            <a href="wisata.php" class="cta-btn">
                <i class="bi bi-compass"></i> Mulai Petualangan
            </a>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
function animateValue(id, start, end, duration) {
    if (start === end) return;
    const range = end - start;
    let current = start;
    const increment = end > start ? 1 : -1;
    const stepTime = Math.abs(Math.floor(duration / range));
    const obj = document.getElementById(id);
    
    const timer = setInterval(() => {
        current += increment;
        obj.textContent = current;
        if (current === end) clearInterval(timer);
    }, stepTime > 0 ? stepTime : 20);
}

document.addEventListener('DOMContentLoaded', () => {
    AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic' });
    
    if (document.querySelector('.gallery-swiper')) {
        new Swiper('.gallery-swiper', {
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            spaceBetween: 20,
            breakpoints: {
                0: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1200: { slidesPerView: 3 }
            }
        });
    }

    animateValue('stat-total', 0, <?= $total_destinations ?>, 2000);
    animateValue('stat-popular', 0, <?= $popular_count ?>, 2000);

    // Inisialisasi Peta
    const map = L.map('tapsel-map').setView([1.3833, 99.5667], 9);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    <?php foreach ($popular_destinations as $dest): ?>
        <?php if (!empty($dest['latitude']) && !empty($dest['longitude'])): ?>
            L.marker([<?= (float)$dest['latitude'] ?>, <?= (float)$dest['longitude'] ?>])
                .addTo(map)
                .bindPopup(`
                    <strong><?= addslashes(htmlspecialchars($dest['name'])) ?></strong><br>
                    <?= addslashes(nl2br(htmlspecialchars($dest['address'] ?? ''))) ?>
                    <br><a href="detail.php?id=<?= (int)$dest['id'] ?>" style="color:#6366f1; text-decoration: none; font-weight:600;">Lihat Detail</a>
                `);
        <?php endif; ?>
    <?php endforeach; ?>
});
</script>

<?php include 'includes/footer.php'; ?>