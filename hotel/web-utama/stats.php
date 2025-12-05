<?php
session_start();

// Pastikan koneksi terbaca
$koneksi_path = __DIR__ . '/../koneksi.php';

if (!file_exists($koneksi_path)) {
    die("File koneksi.php tidak ditemukan: $koneksi_path");
}

require_once $koneksi_path;

// Pastikan $pdo tersedia
if (!isset($pdo)) {
    die("Koneksi database gagal: variabel \$pdo tidak ditemukan.");
}

// Fungsi untuk klasifikasi suhu yang BENAR
function classifyTemperature($temp)
{
    $temp = (float)$temp;
    if ($temp >= 36.1 && $temp <= 37.2) {
        return ['category' => 'normal', 'class' => 'temp-normal', 'label' => 'Normal'];
    } elseif ($temp >= 37.3 && $temp <= 38.0) {
        return ['category' => 'ringan', 'class' => 'temp-ringan', 'label' => 'Ringan'];
    } elseif ($temp > 38.0 && $temp <= 39.0) {
        return ['category' => 'demam', 'class' => 'temp-demam', 'label' => 'Demam'];
    } elseif ($temp > 39.0) {
        return ['category' => 'tinggi', 'class' => 'temp-tinggi', 'label' => 'Tinggi'];
    } else {
        // Untuk suhu di bawah 36.1, masukkan ke normal (atau tambahkan kategori "rendah" jika perlu)
        return ['category' => 'normal', 'class' => 'temp-normal', 'label' => 'Normal'];
    }
}

// Inisialisasi data statistik
$stats = [
    'total_users' => 0,
    'total_travels' => 0,
    'average_temp' => 0,
    'recent_travels' => [],
    'top_locations' => [],
    'monthly_stats' => [],
    'temp_distribution' => [
        'normal' => 0,
        'ringan' => 0,
        'demam' => 0,
        'tinggi' => 0
    ]
];

try {
    // Total pengguna
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Total perjalanan (dari 6 bulan terakhir untuk konsistensi)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM perjalanan WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)");
    $stats['total_travels'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Rata-rata suhu (dari 6 bulan terakhir untuk konsistensi)
    $stmt = $pdo->query("SELECT AVG(suhu) as avg_temp FROM perjalanan WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)");
    $avg_temp = $stmt->fetch(PDO::FETCH_ASSOC)['avg_temp'] ?? 0;
    $stats['average_temp'] = number_format($avg_temp, 1);

    // Distribusi suhu (dari 6 bulan terakhir untuk konsistensi) - KONSISTEN DENGAN FUNGSI
    $stmt = $pdo->query("SELECT suhu FROM perjalanan WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)");
    $all_temps = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($all_temps as $temp) {
        $classification = classifyTemperature($temp);
        $stats['temp_distribution'][$classification['category']]++;
    }

    // Perjalanan terbaru (10 terbaru dari 6 bulan terakhir) - KONSISTEN DENGAN FUNGSI
    $stmt = $pdo->query("
        SELECT p.*, u.nama 
        FROM perjalanan p 
        JOIN users u ON p.id_user = u.id_user 
        WHERE p.tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        ORDER BY p.tanggal DESC, p.waktu DESC 
        LIMIT 10
    ");
    $recent_travels = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    // Tambahkan klasifikasi suhu ke setiap perjalanan - MENGGUNAKAN FUNGSI YANG SAMA
    foreach ($recent_travels as &$travel) {
        $classification = classifyTemperature($travel['suhu']);
        $travel['temp_class'] = $classification['category'];
        $travel['temp_category'] = $classification['class'];
        $travel['temp_label'] = $classification['label'];
    }
    unset($travel);

    $stats['recent_travels'] = $recent_travels;

    // Lokasi paling sering dikunjungi (dari 6 bulan terakhir)
    $stmt = $pdo->query("
        SELECT lokasi, COUNT(*) as jumlah 
        FROM perjalanan 
        WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY lokasi 
        ORDER BY jumlah DESC 
        LIMIT 5
    ");
    $stats['top_locations'] = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    // Statistik bulanan - ambil data 6 bulan terakhir
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(tanggal, '%Y-%m') as bulan,
            COUNT(*) as jumlah_perjalanan,
            AVG(suhu) as suhu_rata_rata
        FROM perjalanan 
        WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
        ORDER BY bulan ASC
    ");
    $monthly_stats = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    // Format data untuk chart
    foreach ($monthly_stats as $stat) {
        $stats['monthly_stats'][] = [
            'bulan' => date('M Y', strtotime($stat['bulan'] . '-01')),
            'jumlah_perjalanan' => (int)$stat['jumlah_perjalanan'],
            'suhu_rata_rata' => round((float)$stat['suhu_rata_rata'], 1)
        ];
    }

    // Jika tidak ada data dalam 6 bulan terakhir, buat data dummy
    if (empty($stats['monthly_stats'])) {
        for ($i = 5; $i >= 0; $i--) {
            $month = date('M Y', strtotime("-$i months"));
            $stats['monthly_stats'][] = [
                'bulan' => $month,
                'jumlah_perjalanan' => 0,
                'suhu_rata_rata' => 36.5
            ];
        }
    } else {
        // Pastikan kita memiliki 6 bulan terakhir penuh
        $existing_months = array_column($stats['monthly_stats'], 'bulan');

        for ($i = 5; $i >= 0; $i--) {
            $month = date('M Y', strtotime("-$i months"));

            // Jika bulan ini tidak ada dalam data, tambahkan dengan nilai 0
            if (!in_array($month, $existing_months)) {
                $stats['monthly_stats'][] = [
                    'bulan' => $month,
                    'jumlah_perjalanan' => 0,
                    'suhu_rata_rata' => 36.5
                ];
            }
        }

        // Urutkan kembali berdasarkan tanggal
        usort($stats['monthly_stats'], function ($a, $b) {
            return strtotime($a['bulan']) - strtotime($b['bulan']);
        });
    }
} catch (PDOException $e) {
    error_log("Error fetching stats: " . $e->getMessage());
    // Set default values untuk chart jika terjadi error
    $stats['top_locations'] = $stats['top_locations'] ?: [];
    $stats['monthly_stats'] = $stats['monthly_stats'] ?: [];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Catatan Perjalanan - Statistik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --light: #f8f9fa;
            --dark: #212529;
            --normal: #28a745;
            --ringan: #ffc107;
            --demam: #fd7e14;
            --tinggi: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Navigation */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-nav .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            margin: 0 15px;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary) !important;
            background-color: rgba(102, 126, 234, 0.1);
        }

        .navbar-nav .nav-link.active {
            color: var(--primary) !important;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            font-weight: 600;
        }

        .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 16px;
            width: calc(100% - 32px);
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 16px;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width 0.3s ease;
        }

        .navbar-nav .nav-link:hover::after {
            width: calc(100% - 32px);
        }

        .btn-auth {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Hero Section - Diubah untuk Stats */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 100px 0 60px;
            min-height: 50vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,122.7C960,117,1056,171,1152,197.3C1248,224,1344,224,1392,224L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.95;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary-hero {
            background: white;
            color: var(--primary);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: var(--primary);
        }

        /* Stats Cards */
        .stats-cards {
            padding: 50px 0;
            background: var(--light);
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            margin-bottom: 30px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.5rem;
            color: white;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #6c757d;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Charts Section */
        .charts-section {
            padding: 50px 0;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            height: 100%;
            position: relative;
            min-height: 450px;
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--primary);
        }

        /* Recent Travels */
        .recent-travels {
            padding: 50px 0;
            background: var(--light);
        }

        .travel-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .travel-table table {
            width: 100%;
            min-width: 700px;
            margin-bottom: 0;
        }

        .travel-table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 15px;
        }

        .travel-table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #dee2e6;
        }

        .travel-table tr:last-child td {
            border-bottom: none;
        }

        .temp-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .temp-normal {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--normal);
        }

        .temp-ringan {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--ringan);
        }

        .temp-demam {
            background-color: rgba(253, 126, 20, 0.1);
            color: var(--demam);
        }

        .temp-tinggi {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--tinggi);
        }

        /* No Data Message */
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 20px;
        }

        .footer-section h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: var(--primary);
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
            color: #adb5bd;
        }

        /* Temperature distribution */
        .temp-distribution {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }

        .temp-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            border-radius: 10px;
            background: #f8f9fa;
            flex: 1;
            min-width: 150px;
        }

        .temp-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }

        .color-normal {
            background-color: var(--normal);
        }

        .color-ringan {
            background-color: var(--ringan);
        }

        .color-demam {
            background-color: var(--demam);
        }

        .color-tinggi {
            background-color: var(--tinggi);
        }

        /* Chart Canvas */
        .chart-wrapper {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* Info Banner */
        .info-banner {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-left: 4px solid var(--primary);
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .info-banner i {
            color: var(--primary);
            margin-right: 10px;
        }

        /* Section Title */
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
            color: var(--dark);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: #6c757d;
            text-align: center;
            margin-bottom: 3rem;
        }

        /* Scrollbar styling */
        .travel-table::-webkit-scrollbar {
            height: 6px;
        }

        .travel-table::-webkit-scrollbar-track {
            background: transparent;
        }

        .travel-table::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 4px;
        }

        /* Scroll animations */
        .scroll-fade {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .scroll-fade.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero {
                padding: 60px 0 40px;
                min-height: 40vh;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .chart-container {
                padding: 20px;
                min-height: 400px;
            }

            .chart-wrapper {
                height: 250px;
            }

            .temp-badge {
                padding: 4px 8px;
                font-size: 0.8rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 50px 0 30px;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .stat-card {
                padding: 20px;
            }

            .temp-item {
                min-width: 100%;
            }

            .chart-container {
                min-height: 350px;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-nav .nav-link {
                margin: 5px 0;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-lg">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-map-location-dot"></i>
                Catatan Perjalanan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="features.php">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="stats.php">Statistik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">Tentang</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                        <a href="../admin/login.php" class="btn btn-auth">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container-lg">
            <div class="hero-content">
                <h1>Statistik Perjalanan</h1>
                <p>Analisis data perjalanan pengguna dalam 6 bulan terakhir</p>
                <a href="#stats-content" class="btn btn-primary-hero">
                    <i class="fas fa-chart-bar me-2"></i>Lihat Statistik
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Content -->
    <div id="stats-content" class="stats-cards">
        <div class="container-lg">
            <div class="info-banner">
                <i class="fas fa-info-circle"></i>
                <strong>Perhatian:</strong> Semua statistik di halaman ini hanya menampilkan data dari 6 bulan terakhir untuk konsistensi analisis.
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card scroll-fade">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                        <div class="stat-label">Total Pengguna</div>
                        <small class="text-muted">*Data semua waktu</small>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card scroll-fade">
                        <div class="stat-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_travels']; ?></div>
                        <div class="stat-label">Total Perjalanan</div>
                        <small class="text-muted">*6 bulan terakhir</small>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card scroll-fade">
                        <div class="stat-icon">
                            <i class="fas fa-thermometer-half"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['average_temp']; ?>°C</div>
                        <div class="stat-label">Rata-rata Suhu</div>
                        <small class="text-muted">*6 bulan terakhir</small>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card scroll-fade">
                        <div class="stat-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="stat-number"><?php echo count($stats['top_locations']); ?></div>
                        <div class="stat-label">Lokasi Unik</div>
                        <small class="text-muted">*6 bulan terakhir</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <section class="charts-section">
        <div class="container-lg">
            <h2 class="section-title scroll-fade">Visualisasi Data</h2>
            <p class="section-subtitle scroll-fade">Analisis komprehensif data perjalanan 6 bulan terakhir</p>
            
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="chart-container scroll-fade">
                        <h3 class="chart-title">Statistik Perjalanan Per Bulan (6 Bulan Terakhir)</h3>
                        <div class="chart-wrapper">
                            <?php if (!empty($stats['monthly_stats'])): ?>
                                <canvas id="monthlyChart"></canvas>
                            <?php else: ?>
                                <div class="no-data">
                                    <i class="fas fa-chart-line"></i>
                                    <p>Belum ada data perjalanan untuk ditampilkan</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="temp-distribution mt-4">
                            <div class="temp-item">
                                <div class="temp-color color-normal"></div>
                                <div>
                                    <small>Normal (36.0-37.2°C)</small>
                                    <div class="fw-bold"><?php echo $stats['temp_distribution']['normal']; ?></div>
                                </div>
                            </div>
                            <div class="temp-item">
                                <div class="temp-color color-ringan"></div>
                                <div>
                                    <small>Demam Ringan (37.3-38.0°C)</small>
                                    <div class="fw-bold"><?php echo $stats['temp_distribution']['ringan']; ?></div>
                                </div>
                            </div>
                            <div class="temp-item">
                                <div class="temp-color color-demam"></div>
                                <div>
                                    <small>Demam (38.1-39.0°C)</small>
                                    <div class="fw-bold"><?php echo $stats['temp_distribution']['demam']; ?></div>
                                </div>
                            </div>
                            <div class="temp-item">
                                <div class="temp-color color-tinggi"></div>
                                <div>
                                    <small>Demam Tinggi (>39.0°C)</small>
                                    <div class="fw-bold"><?php echo $stats['temp_distribution']['tinggi']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-container scroll-fade">
                        <h3 class="chart-title">Lokasi Teratas (6 Bulan Terakhir)</h3>
                        <div class="chart-wrapper">
                            <?php if (!empty($stats['top_locations'])): ?>
                                <canvas id="locationsChart"></canvas>
                            <?php else: ?>
                                <div class="no-data">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <p>Belum ada data lokasi untuk ditampilkan</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Travels -->
    <section class="recent-travels">
        <div class="container-lg">
            <h2 class="section-title scroll-fade">Perjalanan Terbaru</h2>
            <p class="section-subtitle scroll-fade">10 perjalanan terakhir dalam 6 bulan terakhir</p>
            
            <div class="travel-table scroll-fade">
                <?php if (!empty($stats['recent_travels'])): ?>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Lokasi</th>
                                <th>Suhu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['recent_travels'] as $travel): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($travel['tanggal'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($travel['waktu'])); ?></td>
                                    <td><?php echo htmlspecialchars($travel['nama']); ?></td>
                                    <td>
                                        <?php
                                        $location = htmlspecialchars($travel['lokasi']);
                                        echo strlen($location) > 30 ? substr($location, 0, 30) . '...' : $location;
                                        ?>
                                    </td>
                                    <td>
                                        <span class="temp-badge <?php echo $travel['temp_category']; ?>">
                                            <?php echo number_format($travel['suhu'], 1); ?>°C
                                            <small>(<?php echo $travel['temp_label']; ?>)</small>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-route"></i>
                        <p>Belum ada perjalanan yang tercatat dalam 6 bulan terakhir</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container-lg">
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5>Navigasi</h5>
                        <ul>
                            <li><a href="index.php">Beranda</a></li>
                            <li><a href="features.php">Fitur</a></li>
                            <li><a href="stats.php" class="active">Statistik</a></li>
                            <li><a href="contact.php">Kontak</a></li>
                            <li><a href="about.php">Tentang Kami</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5>Dukungan</h5>
                        <ul>
                            <li><a href="help.php">Bantuan</a></li>
                            <li><a href="status.php">Status Layanan</a></li>
                            <li><a href="contact.php">Hubungi Kami</a></li>
                            <li><a href="privacy.php">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> <strong>Sistem Catatan Perjalanan</strong> | Semua Hak Dilindungi</p>
                <small>Statistik halaman ini berdasarkan data 6 bulan terakhir</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-fade').forEach(element => {
            observer.observe(element);
        });

        <?php if (!empty($stats['monthly_stats'])): ?>
            // Monthly Chart - Bar Chart untuk jumlah perjalanan dan Line Chart untuk suhu
            document.addEventListener('DOMContentLoaded', function() {
                const monthlyCtx = document.getElementById('monthlyChart');
                if (monthlyCtx) {
                    // Hapus chart instance sebelumnya jika ada
                    if (window.monthlyChartInstance) {
                        window.monthlyChartInstance.destroy();
                    }

                    const monthlyLabels = <?php echo json_encode(array_column($stats['monthly_stats'], 'bulan')); ?>;
                    const travelData = <?php echo json_encode(array_column($stats['monthly_stats'], 'jumlah_perjalanan')); ?>;
                    const tempData = <?php echo json_encode(array_column($stats['monthly_stats'], 'suhu_rata_rata')); ?>;

                    window.monthlyChartInstance = new Chart(monthlyCtx, {
                        type: 'bar',
                        data: {
                            labels: monthlyLabels,
                            datasets: [{
                                    label: 'Jumlah Perjalanan',
                                    data: travelData,
                                    backgroundColor: 'rgba(102, 126, 234, 0.7)',
                                    borderColor: 'rgba(102, 126, 234, 1)',
                                    borderWidth: 1,
                                    borderRadius: 5,
                                    order: 1
                                },
                                {
                                    label: 'Suhu Rata-rata (°C)',
                                    data: tempData,
                                    type: 'line',
                                    yAxisID: 'y1',
                                    borderColor: '#fd7e14',
                                    backgroundColor: 'rgba(253, 126, 20, 0.1)',
                                    borderWidth: 3,
                                    fill: false,
                                    tension: 0.4,
                                    pointBackgroundColor: '#fd7e14',
                                    pointBorderColor: '#fff',
                                    pointBorderWidth: 2,
                                    pointRadius: 6,
                                    pointHoverRadius: 8,
                                    order: 0
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        font: {
                                            size: 12
                                        },
                                        padding: 20
                                    }
                                },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false,
                                    callbacks: {
                                        label: function(context) {
                                            if (context.datasetIndex === 0) {
                                                return `Perjalanan: ${context.parsed.y}`;
                                            } else {
                                                return `Suhu: ${context.parsed.y.toFixed(1)}°C`;
                                            }
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: true,
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    },
                                    ticks: {
                                        maxRotation: 45,
                                        minRotation: 45
                                    }
                                },
                                y: {
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
                                    title: {
                                        display: true,
                                        text: 'Jumlah Perjalanan'
                                    },
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    },
                                    ticks: {
                                        callback: function(value) {
                                            return value.toFixed(0);
                                        }
                                    }
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    title: {
                                        display: true,
                                        text: 'Suhu (°C)'
                                    },
                                    beginAtZero: false,
                                    min: 35,
                                    max: 40,
                                    grid: {
                                        drawOnChartArea: false,
                                    },
                                    ticks: {
                                        callback: function(value) {
                                            return value.toFixed(1) + '°C';
                                        }
                                    }
                                }
                            },
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            animation: {
                                duration: 1000,
                                easing: 'easeOutQuart'
                            }
                        }
                    });
                }
            });
        <?php endif; ?>

        <?php if (!empty($stats['top_locations'])): ?>
            // Locations Chart
            document.addEventListener('DOMContentLoaded', function() {
                const locationsCtx = document.getElementById('locationsChart');
                if (locationsCtx) {
                    // Hapus chart instance sebelumnya jika ada
                    if (window.locationsChartInstance) {
                        window.locationsChartInstance.destroy();
                    }

                    const locationLabels = <?php echo json_encode(array_map(function ($loc) {
                                                return strlen($loc['lokasi']) > 20 ?
                                                    substr($loc['lokasi'], 0, 20) + '...' :
                                                    $loc['lokasi'];
                                            }, $stats['top_locations'])); ?>;

                    const locationData = <?php echo json_encode(array_column($stats['top_locations'], 'jumlah')); ?>;

                    // Generate warna yang berbeda untuk setiap lokasi
                    const backgroundColors = [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(118, 75, 162, 0.8)',
                        'rgba(253, 126, 20, 0.8)',
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ];

                    window.locationsChartInstance = new Chart(locationsCtx, {
                        type: 'doughnut',
                        data: {
                            labels: locationLabels,
                            datasets: [{
                                data: locationData,
                                backgroundColor: backgroundColors,
                                borderWidth: 2,
                                borderColor: 'white',
                                hoverOffset: 10
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 20,
                                        usePointStyle: true,
                                        font: {
                                            size: 11
                                        },
                                        generateLabels: function(chart) {
                                            const data = chart.data;
                                            if (data.labels.length && data.datasets.length) {
                                                return data.labels.map((label, i) => {
                                                    const value = data.datasets[0].data[i];
                                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;

                                                    return {
                                                        text: `${label}: ${value} (${percentage}%)`,
                                                        fillStyle: data.datasets[0].backgroundColor[i],
                                                        hidden: false,
                                                        index: i
                                                    };
                                                });
                                            }
                                            return [];
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.raw || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                            return `${label}: ${value} perjalanan (${percentage}%)`;
                                        }
                                    }
                                }
                            },
                            cutout: '60%',
                            animation: {
                                animateScale: true,
                                animateRotate: true
                            }
                        }
                    });
                }
            });
        <?php endif; ?>

        // Close mobile menu when clicking links
        document.querySelectorAll('.navbar-collapse a').forEach(link => {
            link.addEventListener('click', function() {
                const navbar = document.querySelector('.navbar-collapse');
                if (navbar && navbar.classList.contains('show')) {
                    document.querySelector('.navbar-toggler').click();
                }
            });
        });
    </script>
</body>

</html>