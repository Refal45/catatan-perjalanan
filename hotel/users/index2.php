<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi database
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "db_catatan";
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data perjalanan user saja
$query_perjalanan = "SELECT p.*, u.nama, u.nik FROM perjalanan p 
          JOIN users u ON p.id_user = u.id_user 
          WHERE p.id_user = {$_SESSION['id_user']} 
          ORDER BY p.tanggal DESC, p.waktu DESC 
          LIMIT 10";

$result_perjalanan = $conn->query($query_perjalanan);

// Handle error query
if (!$result_perjalanan) {
    die("Error dalam query perjalanan: " . $conn->error);
}

// Hitung statistik perjalanan
$query_statistik = "SELECT 
    COUNT(*) as total_perjalanan,
    AVG(suhu) as rata_suhu,
    MIN(tanggal) as pertama,
    MAX(tanggal) as terakhir
    FROM perjalanan 
    WHERE id_user = {$_SESSION['id_user']}";

$result_statistik = $conn->query($query_statistik);
$statistik = $result_statistik->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s;
        }

        .sidebar .nav-link {
            color: #fff;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .badge-status {
            font-size: 0.75em;
        }

        .card {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .card-header {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
        }

        .stat-card {
            border-left: 4px solid;
        }

        .stat-card.total {
            border-left-color: #007bff;
        }

        .stat-card.avg {
            border-left-color: #28a745;
        }

        .stat-card.first {
            border-left-color: #ffc107;
        }

        .stat-card.last {
            border-left-color: #dc3545;
        }

        /* Burger Menu Styles */
        .navbar-toggler {
            border: none;
            outline: none;
            box-shadow: none;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .sidebar-collapsed {
            margin-left: -100%;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 1050;
                width: 280px;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .table-responsive {
                font-size: 0.875rem;
            }
        }

        @media (max-width: 576px) {
            .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-lg-2 sidebar" id="sidebar">
                <div class="d-flex flex-column p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="text-white">
                            <i class="fas fa-route me-2"></i>Catatan Perjalanan
                        </h4>
                        <button class="btn btn-sm btn-light d-lg-none" id="closeSidebar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="index2.php" class="nav-link active">
                                <i class="fas fa-home me-2"></i>Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="perjalanan.php" class="nav-link">
                                <i class="fas fa-route me-2"></i>Perjalanan Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="data.php" class="nav-link">
                                <i class="fas fa-list me-2"></i>Data Perjalanan
                            </a>
                        </li>
                    </ul>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center text-white mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-circle fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold"><?php echo htmlspecialchars($_SESSION['nama']); ?></div>
                                <small class="text-light"><?php echo ucfirst($_SESSION['role']); ?></small>
                            </div>
                        </div>
                        <a href="logout.php" class="nav-link text-danger bg-light">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 main-content" id="mainContent">
                <!-- Top Navigation Bar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" id="sidebarToggle">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="d-flex align-items-center ms-auto">
                            <span class="text-muted me-2 d-none d-sm-inline">Selamat datang, </span>
                            <strong class="me-2"><?php echo htmlspecialchars($_SESSION['nama']); ?></strong>
                            <span class="badge bg-primary">
                                <?php echo ucfirst($_SESSION['role']); ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="container-fluid p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-primary">
                            <i class="fas fa-home me-2"></i>Beranda
                        </h2>
                        <div class="d-none d-md-block">
                            <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                        </div>
                    </div>

                    <!-- GPS Permission Notification -->
                    <div class="alert alert-info alert-dismissible fade show" id="gpsPermissionAlert" role="alert" style="display: none;">
                        <i class="fas fa-location-dot me-2"></i>
                        <strong>Izin Lokasi Diperlukan</strong> - Silakan nyalakan GPS untuk menggunakan fitur auto-tracking dengan akurasi maksimal.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <!-- Statistik Perjalanan -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card stat-card total h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Total Perjalanan</h6>
                                            <h3 class="text-primary"><?php echo $statistik['total_perjalanan'] ?? 0; ?></h3>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-route fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card stat-card avg h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Rata-rata Suhu</h6>
                                            <h3 class="text-success"><?php echo $statistik['rata_suhu'] ? number_format($statistik['rata_suhu'], 1) : '0.0'; ?>°C</h3>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-thermometer-half fa-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card stat-card first h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Perjalanan Pertama</h6>
                                            <h6 class="text-warning"><?php echo $statistik['pertama'] ? date('d/m/Y', strtotime($statistik['pertama'])) : '-'; ?></h6>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card stat-card last h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Perjalanan Terakhir</h6>
                                            <h6 class="text-danger"><?php echo $statistik['terakhir'] ? date('d/m/Y', strtotime($statistik['terakhir'])) : '-'; ?></h6>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-calendar-check fa-2x text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0 text-dark">
                                        <i class="fas fa-bolt me-2"></i>Quick Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4 mb-3">
                                            <a href="perjalanan.php?action=tambah" class="btn btn-outline-primary btn-lg w-100 py-3">
                                                <i class="fas fa-plus-circle me-2"></i><br>
                                                <span>Tambah Perjalanan</span>
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="perjalanan.php" class="btn btn-outline-success btn-lg w-100 py-3">
                                                <i class="fas fa-route me-2"></i><br>
                                                <span>Perjalanan Saya</span>
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="data.php" class="btn btn-outline-info btn-lg w-100 py-3">
                                                <i class="fas fa-list me-2"></i><br>
                                                <span>Data Perjalanan</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Perjalanan Terbaru -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 text-primary">
                                        <i class="fas fa-history me-2"></i>10 Perjalanan Terbaru
                                    </h5>
                                    <a href="perjalanan.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>Lihat Semua
                                    </a>
                                </div>
                                <div class="card-body">
                                    <?php if ($result_perjalanan->num_rows > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Waktu</th>
                                                        <th>Lokasi</th>
                                                        <th>Suhu</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while ($row = $result_perjalanan->fetch_assoc()): ?>
                                                        <tr>
                                                            <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                                            <td><?php echo date('H:i', strtotime($row['waktu'])); ?></td>
                                                            <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                                            <td><span class="badge bg-info"><?php echo $row['suhu']; ?>°C</span></td>
                                                            <td>
                                                                <a href="perjalanan.php?action=edit&id=<?php echo $row['id_perjalanan']; ?>" class="btn btn-sm btn-outline-warning">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <a href="perjalanan.php?action=hapus&id=<?php echo $row['id_perjalanan']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="fas fa-route fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada data perjalanan.</p>
                                            <a href="perjalanan.php?action=tambah" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>Tambah Perjalanan Pertama
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Burger Menu Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const closeSidebar = document.getElementById('closeSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            // Toggle sidebar on mobile
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
                sidebarOverlay.classList.toggle('active');
            });

            // Close sidebar when close button is clicked
            closeSidebar.addEventListener('click', function() {
                sidebar.classList.add('sidebar-collapsed');
                sidebarOverlay.classList.remove('active');
            });

            // Close sidebar when overlay is clicked
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.add('sidebar-collapsed');
                sidebarOverlay.classList.remove('active');
            });

            // Update time every minute
            function updateTime() {
                const now = new Date();
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                const timeElement = document.querySelector('.d-none.d-md-block span');
                if (timeElement) {
                    timeElement.textContent = now.toLocaleDateString('id-ID', options);
                }
            }

            // Update time initially and then every minute
            updateTime();
            setInterval(updateTime, 60000);

            // Check GPS availability on page load
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        // GPS is available, hide notification
                        const gpsAlert = document.getElementById('gpsPermissionAlert');
                        if (gpsAlert) gpsAlert.style.display = 'none';
                    },
                    function(err) {
                        // GPS is unavailable, show notification
                        const gpsAlert = document.getElementById('gpsPermissionAlert');
                        if (gpsAlert) gpsAlert.style.display = 'block';
                        console.warn('GPS error:', err);
                    }, {
                        enableHighAccuracy: false,
                        timeout: 5000
                    }
                );
            } else {
                // Geolocation not supported, show notification
                const gpsAlert = document.getElementById('gpsPermissionAlert');
                if (gpsAlert) gpsAlert.style.display = 'block';
            }
        });
    </script>
</body>

</html>

<?php $conn->close(); ?>