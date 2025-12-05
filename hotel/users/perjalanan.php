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

// Handle hapus data
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id_perjalanan = isset($_GET['id']) ? $_GET['id'] : '';

if ($action == 'hapus' && $id_perjalanan) {
    $id_perjalanan = $conn->real_escape_string($id_perjalanan);
    $id_user = $_SESSION['id_user'];

    $query = "DELETE FROM perjalanan WHERE id_perjalanan='$id_perjalanan' AND id_user='$id_user'";

    if ($conn->query($query)) {
        $_SESSION['message'] = "Data perjalanan berhasil dihapus!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }

    header("Location: perjalanan.php");
    exit();
}

// Ambil semua data perjalanan user dengan pagination
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$query_count = "SELECT COUNT(*) as total FROM perjalanan WHERE id_user = {$_SESSION['id_user']}";
$result_count = $conn->query($query_count);
$total_data = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);

// Query data dengan pagination
$query_perjalanan = "SELECT p.*, u.nama, u.nik FROM perjalanan p 
          JOIN users u ON p.id_user = u.id_user 
          WHERE p.id_user = {$_SESSION['id_user']} 
          ORDER BY p.tanggal DESC, p.waktu DESC 
          LIMIT $limit OFFSET $offset";

$result_perjalanan = $conn->query($query_perjalanan);

// Handle error query
if (!$result_perjalanan) {
    die("Error dalam query perjalanan: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perjalanan Saya - Sistem Catatan Perjalanan</title>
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

        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
                            <a href="perjalanan.php" class="nav-link active">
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
                            <i class="fas fa-route me-2"></i>Perjalanan Saya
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

                    <!-- Data Perjalanan -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 text-primary">
                                        <i class="fas fa-list me-2"></i>Data Perjalanan Saya
                                        <span class="badge bg-primary ms-2"><?php echo $total_data; ?> Data</span>
                                    </h5>
                                    <div class="d-flex">
                                        <span class="text-muted me-3 align-self-center">
                                            Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if ($result_perjalanan->num_rows > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Tanggal</th>
                                                        <th>Waktu</th>
                                                        <th>Lokasi</th>
                                                        <th>Suhu</th>
                                                        <th>Status</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = $offset + 1;
                                                    while ($row = $result_perjalanan->fetch_assoc()):
                                                        // Determine temperature category
                                                        $temp = (float)$row['suhu'];
                                                        $temp_class = '';
                                                        $temp_label = '';

                                                        if ($temp >= 36.1 && $temp <= 37.2) {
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
                                                            <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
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
                                                            <td>
                                                                <small class="text-muted"><?php echo $temp_label; ?></small>
                                                            </td>
                                                            <td>
                                                                <div class="btn-group btn-group-sm">
                                                                    <a href="edit-perjalanan.php?id=<?php echo $row['id_perjalanan']; ?>"
                                                                        class="btn btn-outline-warning" title="Edit">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                    <a href="perjalanan.php?action=hapus&id=<?php echo $row['id_perjalanan']; ?>"
                                                                        class="btn btn-outline-danger"
                                                                        onclick="return confirm('Yakin ingin menghapus data perjalanan ini?')"
                                                                        title="Hapus">
                                                                        <i class="fas fa-trash"></i>
                                                                    </a>
                                                                </div>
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
                                                        <a class="page-link" href="perjalanan.php?page=<?php echo $page - 1; ?>">
                                                            <i class="fas fa-chevron-left"></i>
                                                        </a>
                                                    </li>

                                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                            <a class="page-link" href="perjalanan.php?page=<?php echo $i; ?>">
                                                                <?php echo $i; ?>
                                                            </a>
                                                        </li>
                                                    <?php endfor; ?>

                                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                                        <a class="page-link" href="perjalanan.php?page=<?php echo $page + 1; ?>">
                                                            <i class="fas fa-chevron-right"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-route fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted">Belum ada data perjalanan</h5>
                                            <p class="text-muted">Mulai catat perjalanan Anda dengan menekan tombol "Tambah Perjalanan"</p>
                                            <a href="tambah-perjalanan.php" class="btn btn-primary mt-3">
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

            // Update time every minute (top-right)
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
    </script>
</body>

</html>

<?php $conn->close(); ?>