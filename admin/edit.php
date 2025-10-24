<?php
include '../includes/auth.php';
include '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM destinations WHERE id = ?");
$stmt->execute([$id]);
$dest = $stmt->fetch();

if (!$dest) {
    die("Data tidak ditemukan.");
}

$error = '';
$success = false;

// Daftar kategori tetap
$categories = ['Gunung', 'Air Terjun', 'Pantai', 'Religi', 'Budaya', 'Alam', 'Kuliner', 'Sejarah', 'Danau', 'Lainnya'];

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $addr = trim($_POST['address'] ?? '');
    $lat = trim($_POST['latitude'] ?? '');
    $lng = trim($_POST['longitude'] ?? '');
    $category = trim($_POST['category'] ?? 'Lainnya');
    $price = !empty($_POST['price']) ? (float)$_POST['price'] : null;
    $open_time = !empty($_POST['open_time']) ? $_POST['open_time'] : null;
    $close_time = !empty($_POST['close_time']) ? $_POST['close_time'] : null;
    $facilities = trim($_POST['facilities'] ?? '');
    $popular = isset($_POST['is_popular']) ? 1 : 0;

    if (!$name || !$desc || !$addr || !$lat || !$lng) {
        $error = "Semua kolom wajib diisi!";
    } elseif (!in_array($category, $categories)) {
        $error = "Kategori tidak valid!";
    } elseif (!is_numeric($lat) || !is_numeric($lng)) {
        $error = "Latitude dan Longitude harus berupa angka!";
    } else {
        $stmt = $pdo->prepare("
            UPDATE destinations 
            SET name = ?, description = ?, address = ?, latitude = ?, longitude = ?, 
                category = ?, price = ?, open_time = ?, close_time = ?, facilities = ?, is_popular = ? 
            WHERE id = ?
        ");
        $stmt->execute([
            $name, $desc, $addr, $lat, $lng, 
            $category, $price, $open_time, $close_time, $facilities, $popular, 
            $id
        ]);
        $success = true;
        header('Location: dashboard.php?updated=1');
        exit();
    }
}

// Set default koordinat jika belum ada
$defaultLat = $dest['latitude'] ?? -1.3890;
$defaultLng = $dest['longitude'] ?? 99.3210;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Destinasi — Tapsel Wisata</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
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
            padding: 3rem 1rem;
            min-height: 100vh;
        }

        /* Form Container - MAGNIFICENT */
        .form-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--card-bg);
            backdrop-filter: var(--blur-glass);
            border: 2px solid var(--card-border);
            border-radius: 40px;
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            overflow: hidden;
            position: relative;
        }

        .form-container::before {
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
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }

        /* Form Header - STUNNING */
        .form-header {
            background: var(--gradient-primary);
            color: white;
            padding: 3rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 30% 50%, rgba(255, 255, 255, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 70% 50%, rgba(255, 255, 255, 0.15) 0%, transparent 50%);
        }

        .form-header-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            position: relative;
        }

        .form-header h1 {
            font-family: 'Sora', sans-serif;
            font-weight: 900;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            position: relative;
            letter-spacing: -0.03em;
        }

        .form-header p {
            font-family: 'Space Grotesk', sans-serif;
            opacity: 0.95;
            font-size: 1.05rem;
            position: relative;
        }

        /* Form Body */
        .form-body {
            padding: 3rem 2.5rem;
            position: relative;
        }

        .form-label {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 0.8rem;
            display: block;
            color: var(--text-primary);
        }

        .form-control, textarea.form-control, .form-select {
            border: 2px solid var(--card-border);
            border-radius: 20px;
            padding: 1rem 1.3rem;
            font-size: 1.05rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
            transition: var(--transition-smooth);
            background: white;
            color: var(--text-primary);
        }

        .form-control:focus, textarea.form-control:focus, .form-select:focus {
            border-color: rgba(139, 92, 246, 0.6);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            outline: none;
            background: white;
        }

        .form-text {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Map */
        #map {
            height: 350px;
            width: 100%;
            border-radius: 24px;
            border: 2px solid var(--card-border);
            margin-top: 1rem;
            box-shadow: var(--shadow-sm);
        }

        /* Checkbox */
        .form-check {
            padding: 1.2rem 1.5rem;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
            border: 2px solid var(--card-border);
            border-radius: 20px;
            transition: var(--transition-smooth);
        }

        .form-check:hover {
            border-color: rgba(139, 92, 246, 0.4);
            transform: translateX(4px);
        }

        .form-check-input {
            width: 24px;
            height: 24px;
            border: 2px solid var(--card-border);
            border-radius: 8px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--accent-violet);
            border-color: var(--accent-violet);
        }

        .form-check-label {
            font-family: 'Sora', sans-serif;
            font-weight: 600;
            color: var(--text-primary);
            cursor: pointer;
            margin-left: 0.5rem;
        }

        /* Buttons */
        .btn-back {
            background: var(--card-bg);
            border: 2px solid var(--card-border);
            color: var(--text-secondary);
            padding: 0.9rem 2rem;
            border-radius: 100px;
            font-weight: 700;
            font-family: 'Sora', sans-serif;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
        }

        .btn-back:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            border-color: rgba(139, 92, 246, 0.5);
            color: var(--accent-violet);
            transform: translateX(-8px);
        }

        .btn-submit {
            background: var(--gradient-primary);
            border: none;
            padding: 1.2rem 2.5rem;
            font-weight: 800;
            font-size: 1.15rem;
            border-radius: 100px;
            box-shadow: var(--shadow-lg), 0 0 40px rgba(139, 92, 246, 0.4);
            transition: var(--transition-smooth);
            width: 100%;
            font-family: 'Sora', sans-serif;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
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

        .btn-submit:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-submit:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-2xl), 0 0 60px rgba(139, 92, 246, 0.6);
            color: white;
        }

        .btn-submit:active {
            transform: translateY(-2px);
        }

        .btn-submit i {
            margin-right: 0.6rem;
            position: relative;
        }

        .btn-submit span {
            position: relative;
        }

        /* Alerts */
        .alert {
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
            border: 2px solid;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
            color: #dc2626;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.3);
            color: #059669;
        }

        .alert i {
            font-size: 1.5rem;
        }

        /* Info Badge */
        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            border: 2px solid rgba(139, 92, 246, 0.3);
            border-radius: 100px;
            padding: 0.5rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--accent-violet);
            font-family: 'Sora', sans-serif;
            margin-bottom: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 2rem 1rem;
            }
            
            .form-container {
                border-radius: 32px;
            }
            
            .form-header {
                padding: 2.5rem 2rem;
            }
            
            .form-header h1 {
                font-size: 1.9rem;
            }
            
            .form-header-icon {
                width: 70px;
                height: 70px;
                font-size: 2rem;
            }
            
            .form-body {
                padding: 2rem 1.5rem;
            }
            
            #map {
                height: 280px;
            }
        }

        /* Loading State */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
</head>
<body>

<div class="form-container" data-aos="fade-up" data-aos-duration="800">
    <div class="form-header">
        <div class="form-header-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <h1>Edit Destinasi Wisata</h1>
        <p>Perbarui informasi destinasi wisata Tapanuli Selatan</p>
    </div>

    <div class="form-body">
        <a href="dashboard.php" class="btn-back mb-4" data-aos="fade-right">
            <i class="bi bi-arrow-left-circle-fill"></i>
            Kembali ke Dashboard
        </a>

        <div class="info-badge" data-aos="fade-down">
            <i class="bi bi-info-circle-fill"></i>
            Mengedit: <strong><?= htmlspecialchars($dest['name']) ?></strong>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" data-aos="shake">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" <?= $success ? 'class="loading"' : '' ?>>
            
            <!-- Nama -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="100">
                <label class="form-label">Nama Destinasi Wisata</label>
                <input type="text" class="form-control" name="name" 
                       value="<?= htmlspecialchars($dest['name']) ?>" 
                       placeholder="Nama destinasi" required>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="150">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea class="form-control" name="description" rows="5" 
                          placeholder="Deskripsi destinasi..." 
                          required><?= htmlspecialchars($dest['description']) ?></textarea>
            </div>

            <!-- Alamat -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
                <label class="form-label">Alamat Lengkap</label>
                <textarea class="form-control" name="address" rows="3" 
                          placeholder="Alamat lengkap..." 
                          required><?= htmlspecialchars($dest['address']) ?></textarea>
            </div>

            <!-- Kategori -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="250">
                <label class="form-label">Kategori Destinasi</label>
                <select class="form-control" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= ($dest['category'] === $cat) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Harga Tiket -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="300">
                <label class="form-label">Harga Tiket (Rp)</label>
                <input type="number" class="form-control" name="price" 
                       value="<?= $dest['price'] ?? '' ?>" 
                       placeholder="Kosongkan jika gratis">
                <small class="form-text">Masukkan 0 atau kosongkan jika gratis</small>
            </div>

            <!-- Jam Operasional -->
            <div class="row mb-4" data-aos="fade-up" data-aos-delay="350">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="form-label">Jam Buka</label>
                    <input type="time" class="form-control" name="open_time" 
                           value="<?= $dest['open_time'] ? date('H:i', strtotime($dest['open_time'])) : '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jam Tutup</label>
                    <input type="time" class="form-control" name="close_time" 
                           value="<?= $dest['close_time'] ? date('H:i', strtotime($dest['close_time'])) : '' ?>">
                </div>
            </div>

            <!-- Fasilitas -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="400">
                <label class="form-label">Fasilitas</label>
                <input type="text" class="form-control" name="facilities" 
                       value="<?= htmlspecialchars($dest['facilities'] ?? '') ?>" 
                       placeholder="Parkir, Toilet, Musholla, Warung">
                <small class="form-text">Pisahkan dengan koma (Contoh: Parkir, Toilet, Musholla)</small>
            </div>

            <!-- Koordinat -->
            <div class="row mb-4" data-aos="fade-up" data-aos-delay="450">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="form-label">Latitude (Lintang)</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" 
                           value="<?= $dest['latitude'] ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Longitude (Bujur)</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" 
                           value="<?= $dest['longitude'] ?>" required>
                </div>
            </div>

            <!-- Peta Interaktif -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="500">
                <label class="form-label">Atur Lokasi di Peta</label>
                <small class="form-text d-block mb-2">Klik pada peta atau drag marker untuk mengubah lokasi</small>
                <div id="map"></div>
            </div>

            <!-- Populer Checkbox -->
            <div class="mb-5" data-aos="fade-up" data-aos-delay="550">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_popular" name="is_popular" 
                           <?= $dest['is_popular'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_popular">
                        ⭐ Tandai sebagai Destinasi Populer
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-submit" data-aos="fade-up" data-aos-delay="600">
                <i class="bi bi-save-fill"></i>
                <span>Simpan Perubahan</span>
            </button>
        </form>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true
});

// Map Initialization
const latInput = document.getElementById('latitude');
const lngInput = document.getElementById('longitude');
let lat = parseFloat(latInput.value) || -1.3890;
let lng = parseFloat(lngInput.value) || 99.3210;

const map = L.map('map').setView([lat, lng], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Custom Marker Icon
const customIcon = L.divIcon({
    className: 'custom-marker',
    html: '<div style="background: linear-gradient(135deg, #6366f1, #8b5cf6); width: 40px; height: 40px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 6px 20px rgba(99,102,241,0.5); display: flex; align-items: center; justify-content: center;"><i class="bi bi-geo-alt-fill" style="transform: rotate(45deg); color: white; font-size: 20px;"></i></div>',
    iconSize: [40, 40],
    iconAnchor: [20, 40]
});

let marker = L.marker([lat, lng], {icon: customIcon, draggable: true}).addTo(map);

// Update form when marker is dragged
marker.on('dragend', function(e) {
    const pos = marker.getLatLng();
    latInput.value = pos.lat.toFixed(6);
    lngInput.value = pos.lng.toFixed(6);
});

// Update marker when clicking on map
map.on('click', function(e) {
    marker.setLatLng(e.latlng);
    latInput.value = e.latlng.lat.toFixed(6);
    lngInput.value = e.latlng.lng.toFixed(6);
});

// Update marker when coordinates are manually entered
latInput.addEventListener('change', updateMarker);
lngInput.addEventListener('change', updateMarker);

function updateMarker() {
    const lat = parseFloat(latInput.value);
    const lng = parseFloat(lngInput.value);
    if (!isNaN(lat) && !isNaN(lng)) {
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], 14);
    }
}
</script>

</body>
</html>