<?php
session_start();

// Data status server (simulasi)
$serverStatus = [
    'web_server' => [
        'name' => 'Web Server',
        'status' => 'online',
        'uptime' => '99.95%',
        'response_time' => '45ms',
        'last_checked' => '2 menit lalu',
        'description' => 'Server utama aplikasi web'
    ],
    'database' => [
        'name' => 'Database',
        'status' => 'online',
        'uptime' => '99.99%',
        'response_time' => '12ms',
        'last_checked' => '1 menit lalu',
        'description' => 'Database MySQL server'
    ],
    'api_service' => [
        'name' => 'API Service',
        'status' => 'online',
        'uptime' => '99.98%',
        'response_time' => '28ms',
        'last_checked' => '30 detik lalu',
        'description' => 'REST API backend service'
    ],
    'storage' => [
        'name' => 'File Storage',
        'status' => 'degraded',
        'uptime' => '99.80%',
        'response_time' => '120ms',
        'last_checked' => '5 menit lalu',
        'description' => 'Cloud storage service'
    ],
    'authentication' => [
        'name' => 'Authentication',
        'status' => 'online',
        'uptime' => '100%',
        'response_time' => '18ms',
        'last_checked' => '3 menit lalu',
        'description' => 'User authentication service'
    ]
];

// Data insiden (simulasi)
$incidents = [
    [
        'title' => 'Maintenance Rutin',
        'status' => 'completed',
        'date' => '2024-03-15 02:00 - 04:00',
        'description' => 'Maintenance database rutin untuk optimisasi performa',
        'impact' => 'minor'
    ],
    [
        'title' => 'Peningkatan Load Balancer',
        'status' => 'completed',
        'date' => '2024-03-10 00:00 - 01:00',
        'description' => 'Upgrade konfigurasi load balancer untuk peningkatan kapasitas',
        'impact' => 'minor'
    ],
    [
        'title' => 'Degradasi Kinerja Storage',
        'status' => 'monitoring',
        'date' => '2024-03-20 10:30 - Sekarang',
        'description' => 'Peningkatan latency pada layanan storage, sedang dalam investigasi',
        'impact' => 'minor'
    ]
];

// Warna berdasarkan status
function getStatusColor($status)
{
    switch ($status) {
        case 'online':
            return 'success';
        case 'degraded':
            return 'warning';
        case 'maintenance':
            return 'info';
        case 'offline':
            return 'danger';
        default:
            return 'secondary';
    }
}

function getImpactColor($impact)
{
    switch ($impact) {
        case 'critical':
            return 'danger';
        case 'major':
            return 'warning';
        case 'minor':
            return 'info';
        case 'none':
            return 'success';
        default:
            return 'secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Layanan - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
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
            background-color: #f5f7fb;
        }

        /* Simple Header */
        .status-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .status-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,160L48,149.3C96,139,192,117,288,112C384,107,480,117,576,128C672,139,768,149,864,144C960,139,1056,117,1152,122.7C1248,128,1344,160,1392,176L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
        }

        .status-header-content {
            position: relative;
            z-index: 2;
        }

        .status-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .status-header p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .overall-status {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 25px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            margin-top: 20px;
        }

        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 10px;
            animation: pulse 2s infinite;
        }

        .status-indicator.online {
            background-color: var(--success);
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
            }
        }

        .status-indicator.degraded {
            background-color: var(--warning);
        }

        .status-indicator.offline {
            background-color: var(--danger);
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            z-index: 3;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-5px);
        }

        /* Main Content */
        .status-content {
            padding: 60px 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        /* Service Status Cards */
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }

        .service-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid var(--success);
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .service-card.degraded {
            border-left-color: var(--warning);
        }

        .service-card.offline {
            border-left-color: var(--danger);
        }

        .service-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .service-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark);
        }

        .service-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-online {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .status-degraded {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .status-offline {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        .service-info {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .service-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        /* Incidents Section */
        .incidents-list {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .incident-item {
            padding: 25px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .incident-item:hover {
            background-color: #f8f9fa;
        }

        .incident-item:last-child {
            border-bottom: none;
        }

        .incident-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .incident-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .incident-date {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .incident-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-completed {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .status-monitoring {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--info);
        }

        .status-investigating {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .incident-description {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .incident-impact {
            display: inline-flex;
            align-items: center;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .impact-minor {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--info);
        }

        .impact-major {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .impact-critical {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        /* System Metrics */
        .metrics-section {
            margin-top: 50px;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .metric-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .metric-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.5rem;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .metric-label {
            color: #6c757d;
            font-size: 1rem;
        }

        /* Last Updated */
        .last-updated {
            text-align: center;
            margin-top: 40px;
            color: #6c757d;
            font-size: 0.9rem;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 40px 0 20px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
            color: #adb5bd;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .status-header h1 {
                font-size: 2rem;
            }

            .status-header p {
                font-size: 1rem;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .metrics-grid {
                grid-template-columns: 1fr;
            }

            .incident-header {
                flex-direction: column;
                gap: 10px;
            }

            .incident-status {
                align-self: flex-start;
            }

            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin-bottom: 20px;
                display: inline-block;
            }
        }

        @media (max-width: 576px) {
            .status-header {
                padding: 40px 0;
            }

            .status-content {
                padding: 30px 15px;
            }

            .service-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Status Header -->
    <header class="status-header">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <div class="container">
            <div class="status-header-content">
                <h1><i class="fas fa-server me-2"></i>Status Layanan</h1>
                <p>Informasi real-time tentang status semua layanan Sistem Catatan Perjalanan</p>

                <div class="overall-status">
                    <div class="status-indicator online"></div>
                    <span>Semua Sistem Beroperasi Normal</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="status-content">
        <div class="container">
            <!-- Service Status -->
            <section class="services-section">
                <h2 class="section-title">
                    <i class="fas fa-cogs"></i>Status Layanan
                </h2>

                <div class="service-grid">
                    <?php foreach ($serverStatus as $service): ?>
                        <div class="service-card <?php echo $service['status']; ?>">
                            <div class="service-header">
                                <div>
                                    <h3 class="service-name"><?php echo $service['name']; ?></h3>
                                    <p class="service-info"><?php echo $service['description']; ?></p>
                                </div>
                                <span class="service-status status-<?php echo $service['status']; ?>">
                                    <?php echo $service['status'] === 'online' ? 'Online' : ($service['status'] === 'degraded' ? 'Degraded' : 'Offline'); ?>
                                </span>
                            </div>

                            <div class="service-stats">
                                <div class="stat-item">
                                    <span class="stat-label">Uptime</span>
                                    <span class="stat-value"><?php echo $service['uptime']; ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Response Time</span>
                                    <span class="stat-value"><?php echo $service['response_time']; ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Last Checked</span>
                                    <span class="stat-value"><?php echo $service['last_checked']; ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Status</span>
                                    <span class="stat-value">
                                        <span class="badge bg-<?php echo getStatusColor($service['status']); ?>">
                                            <?php echo $service['status'] === 'online' ? '✓ Online' : ($service['status'] === 'degraded' ? '⚠ Degraded' : '✗ Offline'); ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Recent Incidents -->
            <section class="incidents-section">
                <h2 class="section-title">
                    <i class="fas fa-exclamation-triangle"></i>Insiden Terbaru
                </h2>

                <div class="incidents-list">
                    <?php foreach ($incidents as $incident): ?>
                        <div class="incident-item">
                            <div class="incident-header">
                                <div>
                                    <h3 class="incident-title"><?php echo $incident['title']; ?></h3>
                                    <p class="incident-date">
                                        <i class="far fa-clock me-1"></i><?php echo $incident['date']; ?>
                                    </p>
                                </div>
                                <span class="incident-status status-<?php echo $incident['status']; ?>">
                                    <?php echo $incident['status'] === 'completed' ? 'Selesai' : 'Sedang Dipantau'; ?>
                                </span>
                            </div>

                            <p class="incident-description"><?php echo $incident['description']; ?></p>

                            <span class="incident-impact impact-<?php echo $incident['impact']; ?>">
                                <i class="fas fa-chart-line me-1"></i>
                                Dampak: <?php echo $incident['impact'] === 'minor' ? 'Rendah' : ($incident['impact'] === 'major' ? 'Sedang' : 'Tinggi'); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- System Metrics -->
            <section class="metrics-section">
                <h2 class="section-title">
                    <i class="fas fa-chart-bar"></i>Metrik Sistem
                </h2>

                <div class="metrics-grid">
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="metric-value">1,247</div>
                        <div class="metric-label">Pengguna Aktif</div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="metric-value">99.95%</div>
                        <div class="metric-label">Uptime 30 Hari</div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="metric-value">48ms</div>
                        <div class="metric-label">Response Time Rata-rata</div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="metric-value">99.8%</div>
                        <div class="metric-label">Success Rate API</div>
                    </div>
                </div>
            </section>

            <!-- Last Updated -->
            <div class="last-updated">
                <i class="fas fa-sync-alt me-2"></i>
                Terakhir diperbarui: <?php echo date('d M Y H:i:s'); ?> WIB
                <br>
                <small>Data diperbarui setiap 5 menit</small>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> <strong>Sistem Catatan Perjalanan</strong> | Status Layanan</p>
                <small>Halaman ini otomatis refresh setiap 60 detik</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-refresh page every 60 seconds
        setTimeout(function() {
            window.location.reload();
        }, 60000);

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation to status indicators
        document.querySelectorAll('.status-indicator').forEach(indicator => {
            if (indicator.classList.contains('online')) {
                indicator.style.animation = 'pulse 2s infinite';
            }
        });

        // Update time display
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: 'Asia/Jakarta'
            });
            const dateString = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // Update last checked times (simulation)
            document.querySelectorAll('.service-stats .stat-value').forEach((element, index) => {
                if (index % 4 === 2) { // Every 4th element starting from 2 (last checked positions)
                    const minutes = Math.floor(Math.random() * 5) + 1;
                    element.textContent = `${minutes} menit lalu`;
                }
            });
        }

        // Update time every minute
        setInterval(updateTime, 60000);
        updateTime(); // Initial call
    </script>
</body>

</html>