<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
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

// Handle delete
if (isset($_GET['delete'])) {
    $id_user = $_GET['delete'];

    // Cek apakah user mencoba menghapus diri sendiri
    if ($id_user == $_SESSION['id_user']) {
        $_SESSION['error'] = "Tidak dapat menghapus akun sendiri!";
    } else {
        $delete_stmt = $conn->prepare("DELETE FROM users WHERE id_user = ?");
        $delete_stmt->bind_param("i", $id_user);

        if ($delete_stmt->execute()) {
            $_SESSION['success'] = "User berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus user!";
        }
        $delete_stmt->close();
    }
    header("Location: users.php");
    exit();
}

// Build query dengan filter
$where_conditions = [];
$params = [];
$types = "";

// Filter nama
if (isset($_GET['nama']) && !empty($_GET['nama'])) {
    $where_conditions[] = "nama LIKE ?";
    $params[] = "%" . $_GET['nama'] . "%";
    $types .= "s";
}

// Filter role
if (isset($_GET['role']) && !empty($_GET['role'])) {
    $where_conditions[] = "role = ?";
    $params[] = $_GET['role'];
    $types .= "s";
}

// Build final query
$where_clause = "";
if (!empty($where_conditions)) {
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

$query = "SELECT * FROM users $where_clause ORDER BY nama ASC";
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Sistem Catatan Perjalanan</title>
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

        .badge-role {
            font-size: 0.8em;
            padding: 0.4em 0.6em;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }

        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin: 0 2px;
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

        .filter-card {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-left: 4px solid #667eea;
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

            .btn-action {
                margin: 2px;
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
                            <a href="index.php" class="nav-link">
                                <i class="fas fa-home me-2"></i>Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="perjalanan.php" class="nav-link">
                                <i class="fas fa-route me-2"></i>Data Perjalanan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="users.php" class="nav-link active">
                                <i class="fas fa-users me-2"></i>Manajemen User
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
                            <span class="badge bg-<?php echo $_SESSION['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                <?php echo ucfirst($_SESSION['role']); ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="container-fluid p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-primary">
                            <i class="fas fa-users me-2"></i>Manajemen User
                        </h2>
                        <a href="tambah-users.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Tambah User
                        </a>
                    </div>

                    <!-- Notifikasi -->
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <!-- Filter Section -->
                    <div class="card filter-card mb-4">
                        <div class="card-body">
                            <h5 class="card-title text-dark mb-3">
                                <i class="fas fa-filter me-2"></i>Filter Data
                            </h5>
                            <form method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="nama" placeholder="Cari nama..." value="<?php echo $_GET['nama'] ?? ''; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Role</label>
                                    <select class="form-select" name="role">
                                        <option value="">Semua Role</option>
                                        <option value="admin" <?php echo (isset($_GET['role']) && $_GET['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                        <option value="user" <?php echo (isset($_GET['role']) && $_GET['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100 me-2">
                                        <i class="fas fa-search me-1"></i>Filter
                                    </button>
                                    <a href="users.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-refresh"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-table me-2"></i>Daftar User
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if ($result->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>Username</th>
                                                <th>Telepon</th>
                                                <th>Role</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($row = $result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['telp'] ?? '-'); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $row['role'] == 'admin' ? 'danger' : 'primary'; ?> badge-role">
                                                            <?php echo ucfirst($row['role']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="edit-users.php?id=<?php echo $row['id_user']; ?>" class="btn btn-warning btn-sm btn-action" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <?php if ($row['id_user'] != $_SESSION['id_user']): ?>
                                                            <a href="users.php?delete=<?php echo $row['id_user']; ?>" class="btn btn-danger btn-sm btn-action" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            <button class="btn btn-danger btn-sm btn-action" title="Tidak dapat menghapus akun sendiri" disabled>
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                                    <h5 class="text-muted">Belum ada data user</h5>
                                    <p class="text-muted">Silakan tambahkan user pertama Anda.</p>
                                    <a href="tambah-users.php" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>Tambah User
                                    </a>
                                </div>
                            <?php endif; ?>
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

<?php
$stmt->close();
$conn->close();
?>