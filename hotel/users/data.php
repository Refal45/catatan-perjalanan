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

// Dapatkan id_user dari session
$id_user = $_SESSION['id_user'];

// Handle filter dan pencarian dengan prepared statements
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';
$filter_lokasi = isset($_GET['filter_lokasi']) ? $_GET['filter_lokasi'] : '';
$filter_suhu = isset($_GET['filter_suhu']) ? $_GET['filter_suhu'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query dengan filter menggunakan prepared statements
$where_conditions = ["p.id_user = ?"];
$params = ["i"];
$param_values = [$id_user];

if (!empty($filter_tanggal)) {
    $where_conditions[] = "p.tanggal = ?";
    $params[0] .= "s";
    $param_values[] = $filter_tanggal;
}

if (!empty($filter_lokasi)) {
    $where_conditions[] = "p.lokasi LIKE ?";
    $params[0] .= "s";
    $param_values[] = "%$filter_lokasi%";
}

if (!empty($filter_suhu)) {
    switch ($filter_suhu) {
        case 'normal':
            $where_conditions[] = "(p.suhu >= 36.1 AND p.suhu <= 37.2 OR p.suhu < 36.1)";
            break;
        case 'ringan':
            $where_conditions[] = "p.suhu >= 37.3 AND p.suhu <= 38.0";
            break;
        case 'demam':
            $where_conditions[] = "p.suhu > 38.0 AND p.suhu <= 39.0";
            break;
        case 'tinggi':
            $where_conditions[] = "p.suhu > 39.0";
            break;
    }
}

if (!empty($search)) {
    $where_conditions[] = "(p.lokasi LIKE ? OR u.nama LIKE ? OR u.nik LIKE ?)";
    $params[0] .= "sss";
    $param_values[] = "%$search%";
    $param_values[] = "%$search%";
    $param_values[] = "%$search%";
}

$where_clause = count($where_conditions) > 0 ? implode(' AND ', $where_conditions) : "1=1";

// Fungsi untuk menjalankan query dengan prepared statement
function executeQuery($conn, $sql, $params = null, $param_values = null)
{
    $stmt = $conn->prepare($sql);
    if ($params && $param_values) {
        $stmt->bind_param($params, ...$param_values);
    }
    $stmt->execute();
    return $stmt->get_result();
}

// Query untuk statistik
$query_statistik = "SELECT 
    COUNT(*) as total_perjalanan,
    AVG(p.suhu) as rata_suhu,
    MIN(p.tanggal) as pertama,
    MAX(p.tanggal) as terakhir,
    SUM(CASE 
        WHEN (p.suhu >= 36.1 AND p.suhu <= 37.2) OR p.suhu < 36.1 
        THEN 1 ELSE 0 
    END) as normal,
    SUM(CASE WHEN p.suhu >= 37.3 AND p.suhu <= 38.0 THEN 1 ELSE 0 END) as ringan,
    SUM(CASE WHEN p.suhu > 38.0 AND p.suhu <= 39.0 THEN 1 ELSE 0 END) as demam,
    SUM(CASE WHEN p.suhu > 39.0 THEN 1 ELSE 0 END) as tinggi
    FROM perjalanan p 
    JOIN users u ON p.id_user = u.id_user 
    WHERE $where_clause";

$result_statistik = executeQuery($conn, $query_statistik, $params[0] ?? null, $param_values ?? null);
$statistik = $result_statistik->fetch_assoc();

// Ambil data perjalanan dengan pagination dan filter
$limit = 10; // Jumlah data per halaman - SAMA DENGAN perjalanan.php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data dengan filter
$query_count = "SELECT COUNT(*) as total FROM perjalanan p 
                JOIN users u ON p.id_user = u.id_user 
                WHERE $where_clause";
$result_count = executeQuery($conn, $query_count, $params[0] ?? null, $param_values ?? null);
$total_row = $result_count->fetch_assoc();
$total_data = $total_row ? $total_row['total'] : 0;
$total_pages = ceil($total_data / $limit);

// Query data dengan filter dan pagination
$query_perjalanan = "SELECT p.*, u.nama, u.nik FROM perjalanan p 
          JOIN users u ON p.id_user = u.id_user 
          WHERE $where_clause
          ORDER BY p.tanggal DESC, p.waktu DESC 
          LIMIT ? OFFSET ?";

// Tambah parameter untuk limit dan offset
$limit_params = $params[0] . "ii";
$limit_values = array_merge($param_values, [$limit, $offset]);

$result_perjalanan = executeQuery($conn, $query_perjalanan, $limit_params, $limit_values);

// Handle error query
if (!$result_perjalanan) {
    die("Error dalam query perjalanan: " . $conn->error);
}

// Ambil daftar lokasi unik untuk filter hanya untuk user yang login
$query_lokasi = "SELECT DISTINCT lokasi FROM perjalanan WHERE id_user = ? ORDER BY lokasi";
$stmt_lokasi = $conn->prepare($query_lokasi);
$stmt_lokasi->bind_param("i", $id_user);
$stmt_lokasi->execute();
$result_lokasi = $stmt_lokasi->get_result();

$lokasi_list = [];
while ($row = $result_lokasi->fetch_assoc()) {
    $lokasi_list[] = $row['lokasi'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perjalanan - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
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
            border-left-color: var(--primary);
        }

        .stat-card.avg {
            border-left-color: var(--normal);
        }

        .stat-card.normal {
            border-left-color: var(--normal);
        }

        .stat-card.ringan {
            border-left-color: var(--ringan);
        }

        .stat-card.demam {
            border-left-color: var(--demam);
        }

        .stat-card.tinggi {
            border-left-color: var(--tinggi);
        }

        .filter-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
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

        /* Pagination Styles */
        .pagination .page-link {
            color: var(--primary);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        /* Export button */
        .btn-export {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
        }

        .btn-export:hover {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: white;
        }

        /* Temperature badge styles */
        .temp-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
            min-width: 70px;
            text-align: center;
        }

        .temp-normal {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--normal);
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .temp-ringan {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--ringan);
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .temp-demam {
            background-color: rgba(253, 126, 20, 0.1);
            color: var(--demam);
            border: 1px solid rgba(253, 126, 20, 0.3);
        }

        .temp-tinggi {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--tinggi);
            border: 1px solid rgba(220, 53, 69, 0.3);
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

            .temp-badge {
                font-size: 0.75rem;
                min-width: 60px;
                padding: 4px 8px;
            }
        }

        @media (max-width: 576px) {
            .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }

            .card-header h5 {
                font-size: 1.1rem;
            }

            .stat-card .card-body {
                padding: 1rem;
            }
        }

        /* Custom orange color */
        .bg-orange {
            background-color: var(--demam) !important;
        }

        .text-orange {
            color: var(--demam) !important;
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
                            <a href="index2.php" class="nav-link">
                                <i class="fas fa-home me-2"></i>Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="perjalanan.php" class="nav-link">
                                <i class="fas fa-route me-2"></i>Perjalanan Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="data.php" class="nav-link active">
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
                            <i class="fas fa-list me-2"></i>Data Perjalanan
                        </h2>
                        <div class="d-none d-md-block">
                            <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                        </div>
                    </div>

                    <!-- Notifikasi -->
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php
                        unset($_SESSION['message']);
                        unset($_SESSION['message_type']);
                        ?>
                    <?php endif; ?>

                    <!-- Statistik Perjalanan dengan Kategori Suhu -->
                    <div class="row mb-4">
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                            <div class="card stat-card total h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Total</h6>
                                            <h4 class="text-primary"><?php echo $statistik['total_perjalanan'] ?? 0; ?></h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-route fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                            <div class="card stat-card avg h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Rata Suhu</h6>
                                            <h4 class="text-success"><?php echo isset($statistik['rata_suhu']) ? number_format($statistik['rata_suhu'], 1) : '0.0'; ?>°C</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-thermometer-half fa-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                            <div class="card stat-card normal h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Normal</h6>
                                            <h4 class="text-success"><?php echo $statistik['normal'] ?? 0; ?></h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check-circle fa-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                            <div class="card stat-card ringan h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Demam Ringan</h6>
                                            <h4 class="text-warning"><?php echo $statistik['ringan'] ?? 0; ?></h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                            <div class="card stat-card demam h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Demam</h6>
                                            <h4 class="text-orange"><?php echo $statistik['demam'] ?? 0; ?></h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-temperature-high fa-2x text-orange"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                            <div class="card stat-card tinggi h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title text-muted">Demam Tinggi</h6>
                                            <h4 class="text-danger"><?php echo $statistik['tinggi'] ?? 0; ?></h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-fire fa-2x text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter dan Pencarian -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card filter-section">
                                <div class="card-header">
                                    <h5 class="mb-0 text-dark">
                                        <i class="fas fa-filter me-2"></i>Filter & Pencarian
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="data.php">
                                        <input type="hidden" name="page" value="1">
                                        <div class="row g-3">
                                            <div class="col-md-2">
                                                <label for="filter_tanggal" class="form-label">Filter Tanggal</label>
                                                <input type="date" class="form-control" id="filter_tanggal" name="filter_tanggal"
                                                    value="<?php echo htmlspecialchars($filter_tanggal); ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <label for="filter_lokasi" class="form-label">Filter Lokasi</label>
                                                <select class="form-select" id="filter_lokasi" name="filter_lokasi">
                                                    <option value="">Semua Lokasi</option>
                                                    <?php foreach ($lokasi_list as $lokasi): ?>
                                                        <option value="<?php echo htmlspecialchars($lokasi); ?>"
                                                            <?php echo $filter_lokasi == $lokasi ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($lokasi); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="filter_suhu" class="form-label">Filter Suhu</label>
                                                <select class="form-select" id="filter_suhu" name="filter_suhu">
                                                    <option value="">Semua Status</option>
                                                    <option value="normal" <?php echo $filter_suhu == 'normal' ? 'selected' : ''; ?>>Normal (≤37.2°C)</option>
                                                    <option value="ringan" <?php echo $filter_suhu == 'ringan' ? 'selected' : ''; ?>>Demam Ringan (37.3-38.0°C)</option>
                                                    <option value="demam" <?php echo $filter_suhu == 'demam' ? 'selected' : ''; ?>>Demam (38.1-39.0°C)</option>
                                                    <option value="tinggi" <?php echo $filter_suhu == 'tinggi' ? 'selected' : ''; ?>>Demam Tinggi (>39.0°C)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search" class="form-label">Pencarian</label>
                                                <input type="text" class="form-control" id="search" name="search"
                                                    value="<?php echo htmlspecialchars($search); ?>"
                                                    placeholder="Cari berdasarkan lokasi, nama, atau NIK...">
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <div class="d-grid gap-2 w-100">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-search me-1"></i>Terapkan
                                                    </button>
                                                    <a href="data.php" class="btn btn-outline-secondary">
                                                        <i class="fas fa-refresh me-1"></i>Reset
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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
                                            <a href="tambah-perjalanan.php" class="btn btn-outline-primary btn-lg w-100 py-3">
                                                <i class="fas fa-plus-circle me-2"></i><br>
                                                <span>Tambah Perjalanan</span>
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="index2.php" class="btn btn-outline-success btn-lg w-100 py-3">
                                                <i class="fas fa-home me-2"></i><br>
                                                <span>Kembali ke Beranda</span>
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="perjalanan.php" class="btn btn-outline-info btn-lg w-100 py-3">
                                                <i class="fas fa-route me-2"></i><br>
                                                <span>Perjalanan Saya</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Perjalanan -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 text-primary">
                                        <i class="fas fa-table me-2"></i>Data Semua Perjalanan
                                        <span class="badge bg-primary ms-2"><?php echo $total_data; ?> Data</span>
                                    </h5>
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-3 align-self-center d-none d-md-block">
                                            Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?>
                                        </span>
                                        <?php if ($total_data > 0): ?>
                                            <button class="btn btn-export btn-sm" onclick="exportToExcel()">
                                                <i class="fas fa-download me-1"></i>Export Excel
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if ($result_perjalanan->num_rows > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover table-sm" id="dataTable">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Tanggal</th>
                                                        <th>Waktu</th>
                                                        <th>Lokasi</th>
                                                        <th>Suhu</th>
                                                        <th>Nama</th>
                                                        <th>NIK</th>
                                                        <th>Status Suhu</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = $offset + 1;
                                                    while ($row = $result_perjalanan->fetch_assoc()):
                                                        $temp = (float)$row['suhu'];
                                                        $temp_class = '';
                                                        $temp_label = '';

                                                        // Sama dengan logika di statistik
                                                        if (($temp >= 36.1 && $temp <= 37.2) || $temp < 36.1) {
                                                            $temp_class = 'temp-normal';
                                                            $temp_label = 'Normal';
                                                        } elseif ($temp >= 37.3 && $temp <= 38.0) {
                                                            $temp_class = 'temp-ringan';
                                                            $temp_label = 'Ringan';
                                                        } elseif ($temp > 38.0 && $temp <= 39.0) {
                                                            $temp_class = 'temp-demam';
                                                            $temp_label = 'Demam';
                                                        } elseif ($temp > 39.0) {
                                                            $temp_class = 'temp-tinggi';
                                                            $temp_label = 'Tinggi';
                                                        } else {
                                                            $temp_class = 'temp-normal';
                                                            $temp_label = 'Normal';
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $no++; ?></td>
                                                            <td>
                                                                <strong><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></strong>
                                                            </td>
                                                            <td><?php echo date('H:i', strtotime($row['waktu'])); ?></td>
                                                            <td>
                                                                <?php
                                                                $lokasi = htmlspecialchars($row['lokasi']);
                                                                echo strlen($lokasi) > 40 ? substr($lokasi, 0, 40) . '...' : $lokasi;
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <span class="temp-badge <?php echo $temp_class; ?>">
                                                                    <?php echo number_format($temp, 1); ?>°C
                                                                </span>
                                                            </td>
                                                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                            <td>
                                                                <code><?php echo htmlspecialchars($row['nik']); ?></code>
                                                            </td>
                                                            <td>
                                                                <?php if ($temp_label == 'Normal'): ?>
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-thermometer-half me-1"></i>Normal
                                                                    </span>
                                                                <?php elseif ($temp_label == 'Ringan'): ?>
                                                                    <span class="badge bg-warning">
                                                                        <i class="fas fa-thermometer-three-quarters me-1"></i>Demam Ringan
                                                                    </span>
                                                                <?php elseif ($temp_label == 'Demam'): ?>
                                                                    <span class="badge bg-orange">
                                                                        <i class="fas fa-thermometer-three-quarters me-1"></i>Demam
                                                                    </span>
                                                                <?php elseif ($temp_label == 'Tinggi'): ?>
                                                                    <span class="badge bg-danger">
                                                                        <i class="fas fa-thermometer-full me-1"></i>Demam Tinggi
                                                                    </span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination -->
                                        <?php if ($total_pages > 1): ?>
                                            <nav aria-label="Page navigation">
                                                <ul class="pagination justify-content-center mt-4">
                                                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                                        <a class="page-link" href="data.php?<?php
                                                                                            $query_params = $_GET;
                                                                                            $query_params['page'] = $page - 1;
                                                                                            echo http_build_query($query_params);
                                                                                            ?>">
                                                            <i class="fas fa-chevron-left"></i>
                                                        </a>
                                                    </li>

                                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                            <a class="page-link" href="data.php?<?php
                                                                                                $query_params = $_GET;
                                                                                                $query_params['page'] = $i;
                                                                                                echo http_build_query($query_params);
                                                                                                ?>">
                                                                <?php echo $i; ?>
                                                            </a>
                                                        </li>
                                                    <?php endfor; ?>

                                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                                        <a class="page-link" href="data.php?<?php
                                                                                            $query_params = $_GET;
                                                                                            $query_params['page'] = $page + 1;
                                                                                            echo http_build_query($query_params);
                                                                                            ?>">
                                                            <i class="fas fa-chevron-right"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-search fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted">Tidak ada data ditemukan</h5>
                                            <p class="text-muted">
                                                <?php if (!empty($filter_tanggal) || !empty($filter_lokasi) || !empty($filter_suhu) || !empty($search)): ?>
                                                    Coba ubah filter atau kata kunci pencarian Anda.
                                                <?php else: ?>
                                                    Belum ada data perjalanan yang tercatat.
                                                <?php endif; ?>
                                            </p>
                                            <a href="tambah-perjalanan.php" class="btn btn-primary mt-3">
                                                <i class="fas fa-plus me-1"></i>Tambah Perjalanan
                                            </a>
                                            <?php if (!empty($filter_tanggal) || !empty($filter_lokasi) || !empty($filter_suhu) || !empty($search)): ?>
                                                <a href="data.php" class="btn btn-outline-secondary mt-3 ms-2">
                                                    <i class="fas fa-refresh me-1"></i>Reset Filter
                                                </a>
                                            <?php endif; ?>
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
            if (sidebarToggle) sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
                sidebarOverlay.classList.toggle('active');
            });

            // Close sidebar when close button is clicked
            if (closeSidebar) closeSidebar.addEventListener('click', function() {
                sidebar.classList.add('sidebar-collapsed');
                sidebarOverlay.classList.remove('active');
            });

            // Close sidebar when overlay is clicked
            if (sidebarOverlay) sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.add('sidebar-collapsed');
                sidebarOverlay.classList.remove('active');
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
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

            updateTime();
            setInterval(updateTime, 60000);
        });

        // Enhanced Excel Export Function
        function exportToExcel() {
            const table = document.getElementById('dataTable');
            let csv = [];

            // Headers
            const headers = [];
            const ths = table.rows[0].cells;
            for (let i = 0; i < ths.length; i++) {
                headers.push(ths[i].innerText);
            }
            csv.push(headers.join(','));

            // Data rows
            for (let i = 1; i < table.rows.length; i++) {
                const row = [];
                const cells = table.rows[i].cells;

                for (let j = 0; j < cells.length; j++) {
                    // Get text content without HTML tags
                    let cellText = cells[j].innerText;
                    // Remove emoji/special characters if needed
                    cellText = cellText.replace(/,/g, '').replace(/\n/g, ' ');
                    row.push(cellText);
                }
                csv.push(row.join(','));
            }

            // Create CSV content
            const csvString = csv.join('\n');
            const blob = new Blob(['\ufeff' + csvString], {
                type: 'text/csv;charset=utf-8;'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', 'data_perjalanan_<?php echo date('Y-m-d'); ?>.csv');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);

            // Show success message
            showToast('success', 'Export Berhasil', 'Data telah diexport ke file CSV');
        }

        // Toast notification function
        function showToast(type, title, message) {
            // Create toast container if not exists
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toastContainer';
                toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                document.body.appendChild(toastContainer);
            }

            // Create toast
            const toastId = 'toast-' + Date.now();
            const toastHTML = `
                <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <strong>${title}</strong><br>
                            <small>${message}</small>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHTML);

            // Show the toast
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                delay: 3000
            });
            toast.show();

            // Remove toast after it's hidden
            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }

        // Reset page to 1 when filter is applied
        document.querySelector('form').addEventListener('submit', function() {
            document.querySelector('input[name="page"]').value = 1;
        });
    </script>
</body>

</html>

<?php $conn->close(); ?>