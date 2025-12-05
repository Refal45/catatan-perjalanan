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

// Ambil data statistik
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_perjalanan = $conn->query("SELECT COUNT(*) as total FROM perjalanan")->fetch_assoc()['total'];
$total_perjalanan_hari_ini = $conn->query("SELECT COUNT(*) as total FROM perjalanan WHERE tanggal = CURDATE()")->fetch_assoc()['total'];

// Jika admin, ambil semua data perjalanan terbaru dari users saja
if ($_SESSION['role'] == 'admin') {
    $query_perjalanan = "SELECT p.*, u.nama, u.nik FROM perjalanan p 
              JOIN users u ON p.id_user = u.id_user 
              WHERE u.role = 'user'
              ORDER BY p.tanggal DESC, p.waktu DESC 
              LIMIT 5";
} else {
    // Jika user biasa, hanya ambil data miliknya
    $query_perjalanan = "SELECT p.*, u.nama, u.nik FROM perjalanan p 
              JOIN users u ON p.id_user = u.id_user 
              WHERE p.id_user = {$_SESSION['id_user']} 
              ORDER BY p.tanggal DESC, p.waktu DESC 
              LIMIT 5";
}

$result_perjalanan = $conn->query($query_perjalanan);

// Handle error query
if (!$result_perjalanan) {
    die("Error dalam query perjalanan: " . $conn->error);
}

// Fungsi untuk menentukan warna berdasarkan suhu
function getSuhuColor($suhu)
{
    if ($suhu >= 36.0 && $suhu <= 37.2) {
        return 'success'; // hijau - Normal
    } elseif ($suhu >= 37.3 && $suhu <= 38.0) {
        return 'warning'; // kuning - Demam Ringan
    } elseif ($suhu >= 38.1 && $suhu <= 39.0) {
        return 'danger'; // orange - Demam
    } elseif ($suhu > 39.0) {
        return 'danger'; // merah - Demam Tinggi
    } else {
        return 'secondary'; // untuk suhu di bawah 36.0
    }
}

// Fungsi untuk menentukan status suhu
function getSuhuStatus($suhu)
{
    if ($suhu >= 36.0 && $suhu <= 37.2) {
        return 'Normal';
    } elseif ($suhu >= 37.3 && $suhu <= 38.0) {
        return 'Demam Ringan';
    } elseif ($suhu >= 38.1 && $suhu <= 39.0) {
        return 'Demam';
    } elseif ($suhu > 39.0) {
        return 'Demam Tinggi';
    } else {
        return 'Suhu Rendah';
    }
}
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
        :root {
            --normal: #198754;
            /* hijau */
            --demam-ringan: #ffc107;
            /* kuning */
            --demam: #fd7e14;
            /* orange */
            --demam-tinggi: #dc3545;
            /* merah */
        }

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
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 10px;
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        .stat-card .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .badge-suhu {
            font-size: 0.8em;
            padding: 0.4em 0.6em;
            min-width: 70px;
        }

        .badge-suhu-success {
            background-color: var(--normal) !important;
            color: white !important;
        }

        .badge-suhu-warning {
            background-color: var(--demam-ringan) !important;
            color: black !important;
        }

        .badge-suhu-danger {
            background-color: var(--demam) !important;
            color: white !important;
        }

        .badge-suhu-danger-tinggi {
            background-color: var(--demam-tinggi) !important;
            color: white !important;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }

        .user-badge {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
        }

        /* Legend untuk status suhu */
        .suhu-legend {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            padding: 5px 10px;
            border-radius: 5px;
            background: #f8f9fa;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }

        .legend-normal {
            background-color: var(--normal);
        }

        .legend-demam-ringan {
            background-color: var(--demam-ringan);
        }

        .legend-demam {
            background-color: var(--demam);
        }

        .legend-demam-tinggi {
            background-color: var(--demam-tinggi);
        }

        /* Statistik cards */
        .stats-row .card {
            height: 100%;
        }

        .stats-row .stat-card-1 {
            background: linear-gradient(45deg, #667eea, #764ba2);
        }

        .stats-row .stat-card-2 {
            background: linear-gradient(45deg, #f093fb, #f5576c);
        }

        .stats-row .stat-card-3 {
            background: linear-gradient(45deg, #4facfe, #00f2fe);
        }

        .stats-row .stat-card-4 {
            background: linear-gradient(45deg, #43e97b, #38f9d7);
        }

        .stats-row .card-body {
            padding: 1.5rem;
        }

        .stats-row .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        .stats-row .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        /* Quick Actions */
        .quick-actions .btn-lg {
            padding: 1.5rem 1rem;
            font-size: 1rem;
        }

        .quick-actions i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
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

            .stats-row .stat-number {
                font-size: 1.5rem;
            }

            .stats-row .stat-icon {
                font-size: 2rem;
            }

            .suhu-legend {
                justify-content: center;
            }

            .quick-actions .btn-lg {
                padding: 1rem 0.5rem;
                font-size: 0.875rem;
            }

            .quick-actions i {
                font-size: 1.5rem;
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
                            <a href="index.php" class="nav-link active">
                                <i class="fas fa-home me-2"></i>Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="perjalanan.php" class="nav-link">
                                <i class="fas fa-route me-2"></i>Data Perjalanan
                            </a>
                        </li>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item">
                                <a href="users.php" class="nav-link">
                                    <i class="fas fa-users me-2"></i>Manajemen User
                                </a>
                            </li>
                        <?php endif; ?>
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
                            <span class="badge bg-danger">
                                <?php echo ucfirst($_SESSION['role']); ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="container-fluid p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-primary">
                            <i class="fas fa-home me-2"></i>Dashboard Sistem Catatan Perjalanan
                        </h2>
                        <div class="d-none d-md-block">
                            <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                        </div>
                    </div>

                    <!-- Legenda Status Suhu -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-thermometer-half me-2"></i>Legenda Status Suhu
                            </h6>
                            <div class="suhu-legend">
                                <div class="legend-item">
                                    <div class="legend-color legend-normal"></div>
                                    <span>Normal: 36.0°C - 37.2°C</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color legend-demam-ringan"></div>
                                    <span>Demam Ringan: 37.3°C - 38.0°C</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color legend-demam"></div>
                                    <span>Demam: 38.1°C - 39.0°C</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color legend-demam-tinggi"></div>
                                    <span>Demam Tinggi: > 39.0°C</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik -->
                    <div class="row stats-row mb-4">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card-1 text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number"><?php echo $total_users; ?></div>
                                            <div class="fw-semibold">Total Users</div>
                                        </div>
                                        <i class="fas fa-users stat-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card-2 text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number"><?php echo $total_perjalanan; ?></div>
                                            <div class="fw-semibold">Total Perjalanan</div>
                                        </div>
                                        <i class="fas fa-route stat-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card-3 text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number"><?php echo $total_perjalanan_hari_ini; ?></div>
                                            <div class="fw-semibold">Perjalanan Hari Ini</div>
                                        </div>
                                        <i class="fas fa-calendar-day stat-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card-4 text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number"><?php echo $_SESSION['role'] == 'admin' ? 'Admin' : 'User'; ?></div>
                                            <div class="fw-semibold">Role Anda</div>
                                        </div>
                                        <i class="fas fa-user-tag stat-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Perjalanan Terbaru -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-table me-2"></i>
                                <?php echo $_SESSION['role'] == 'admin' ? 'Perjalanan Terbaru Users' : 'Perjalanan Terbaru Saya'; ?>
                                <span class="badge bg-primary ms-2"><?php echo $result_perjalanan->num_rows; ?> Data</span>
                            </h5>
                            <a href="perjalanan.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>Lihat Semua
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if ($result_perjalanan->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                                    <th>No</th>
                                                    <th>User</th>
                                                    <th>NIK</th>
                                                <?php endif; ?>
                                                <th>Tanggal</th>
                                                <th>Waktu</th>
                                                <th>Lokasi</th>
                                                <th>Suhu (°C)</th>
                                                <th>Status Suhu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while ($row = $result_perjalanan->fetch_assoc()):
                                                $suhu_color_class = getSuhuColor($row['suhu']);
                                                $suhu_status = getSuhuStatus($row['suhu']);

                                                // Tentukan kelas khusus untuk suhu
                                                if ($row['suhu'] > 39.0) {
                                                    $badge_class = 'badge-suhu-danger-tinggi';
                                                } elseif ($suhu_color_class == 'danger') {
                                                    $badge_class = 'badge-suhu-danger';
                                                } elseif ($suhu_color_class == 'warning') {
                                                    $badge_class = 'badge-suhu-warning';
                                                } elseif ($suhu_color_class == 'success') {
                                                    $badge_class = 'badge-suhu-success';
                                                } else {
                                                    $badge_class = '';
                                                }
                                            ?>
                                                <tr>
                                                    <?php if ($_SESSION['role'] == 'admin'): ?>
                                                        <td><?php echo $no++; ?></td>
                                                        <td>
                                                            <span class="badge user-badge"><?php echo htmlspecialchars($row['nama']); ?></span>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                                    <?php endif; ?>
                                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                                    <td><?php echo date('H:i', strtotime($row['waktu'])); ?></td>
                                                    <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                                    <td>
                                                        <span class="badge badge-suhu <?php echo $badge_class; ?>">
                                                            <?php echo number_format($row['suhu'], 1); ?>°C
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $suhu_color_class; ?>">
                                                            <?php echo $suhu_status; ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-route fa-4x text-muted mb-3"></i>
                                    <h5 class="text-muted">
                                        <?php echo $_SESSION['role'] == 'admin' ? 'Belum ada data perjalanan dari users' : 'Belum ada data perjalanan'; ?>
                                    </h5>
                                    <p class="text-muted">
                                        <?php echo $_SESSION['role'] == 'admin' ?
                                            'Users belum mencatat perjalanan mereka.' :
                                            'Mulai catat perjalanan Anda dengan menekan tombol "Tambah Perjalanan"'; ?>
                                    </p>
                                    <?php if ($_SESSION['role'] != 'admin'): ?>
                                        <a href="perjalanan.php?action=tambah" class="btn btn-primary mt-3">
                                            <i class="fas fa-plus me-1"></i>Tambah Perjalanan Pertama
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-bolt me-2"></i>Quick Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center quick-actions">
                                <?php if ($_SESSION['role'] != 'admin'): ?>
                                    <div class="col-md-4 mb-3">
                                        <a href="perjalanan.php?action=tambah" class="btn btn-outline-primary btn-lg w-100 py-3 d-flex flex-column align-items-center">
                                            <i class="fas fa-plus-circle mb-2"></i>
                                            <span>Tambah Perjalanan</span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4 mb-3">
                                    <a href="perjalanan.php" class="btn btn-outline-success btn-lg w-100 py-3 d-flex flex-column align-items-center">
                                        <i class="fas fa-list mb-2"></i>
                                        <span>Data Perjalanan</span>
                                    </a>
                                </div>
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <div class="col-md-4 mb-3">
                                        <a href="users.php" class="btn btn-outline-info btn-lg w-100 py-3 d-flex flex-column align-items-center">
                                            <i class="fas fa-users mb-2"></i>
                                            <span>Manajemen User</span>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="col-md-4 mb-3">
                                        <a href="profile.php" class="btn btn-outline-warning btn-lg w-100 py-3 d-flex flex-column align-items-center">
                                            <i class="fas fa-user mb-2"></i>
                                            <span>Profil Saya</span>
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
        });
    </script>
</body>

</html>

<?php $conn->close(); ?>