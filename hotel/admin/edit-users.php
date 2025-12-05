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

// Get user data
$id_user = $_GET['id'] ?? 0;
$user = null;

if ($id_user) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
}

if (!$user) {
    $_SESSION['error'] = "User tidak ditemukan!";
    header("Location: users.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $telp = $_POST['telp'];
    $role = $_POST['role'];

    // Validasi input
    if (empty($nik) || empty($nama) || empty($username)) {
        $_SESSION['error'] = "Field NIK, Nama, dan Username harus diisi!";
    } else {
        // Cek apakah username sudah ada (kecuali untuk user ini)
        $check_stmt = $conn->prepare("SELECT id_user FROM users WHERE username = ? AND id_user != ?");
        $check_stmt->bind_param("si", $username, $id_user);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $_SESSION['error'] = "Username sudah digunakan!";
        } else {
            // Update data
            if (!empty($password)) {
                // Jika password diisi, update dengan password baru
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET nik = ?, nama = ?, username = ?, password = ?, telp = ?, role = ? WHERE id_user = ?");
                $update_stmt->bind_param("ssssssi", $nik, $nama, $username, $hashed_password, $telp, $role, $id_user);
            } else {
                // Jika password tidak diisi, jangan update password
                $update_stmt = $conn->prepare("UPDATE users SET nik = ?, nama = ?, username = ?, telp = ?, role = ? WHERE id_user = ?");
                $update_stmt->bind_param("sssssi", $nik, $nama, $username, $telp, $role, $id_user);
            }

            if ($update_stmt->execute()) {
                $_SESSION['success'] = "User berhasil diupdate!";
                header("Location: users.php");
                exit();
            } else {
                $_SESSION['error'] = "Gagal mengupdate user!";
            }
            $update_stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Sistem Catatan Perjalanan</title>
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

        .form-card {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-left: 4px solid #667eea;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 30px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            color: white;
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

            .form-card {
                margin: 0 -12px;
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
                            <i class="fas fa-user-edit me-2"></i>Edit User
                        </h2>
                        <a href="users.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>

                    <!-- Notifikasi -->
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <!-- Form Edit User -->
                    <div class="card form-card">
                        <div class="card-header">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-user-edit me-2"></i>Form Edit User
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nik" class="form-label fw-semibold">
                                            <i class="fas fa-id-card me-1 text-primary"></i>NIK
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="nik" name="nik"
                                            placeholder="Masukkan NIK..." required
                                            value="<?php echo htmlspecialchars($user['nik']); ?>">
                                        <div class="form-text">Nomor Induk Kependudukan</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nama" class="form-label fw-semibold">
                                            <i class="fas fa-user me-1 text-primary"></i>Nama Lengkap
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="nama" name="nama"
                                            placeholder="Masukkan nama lengkap..." required
                                            value="<?php echo htmlspecialchars($user['nama']); ?>">
                                        <div class="form-text">Nama lengkap user</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="username" class="form-label fw-semibold">
                                            <i class="fas fa-user-circle me-1 text-primary"></i>Username
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="username" name="username"
                                            placeholder="Masukkan username..." required
                                            value="<?php echo htmlspecialchars($user['username']); ?>">
                                        <div class="form-text">Username untuk login</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="password" class="form-label fw-semibold">
                                            <i class="fas fa-lock me-1 text-primary"></i>Password Baru
                                        </label>
                                        <input type="password" class="form-control form-control-lg" id="password" name="password"
                                            placeholder="Kosongkan jika tidak ingin mengubah">
                                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah password</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="telp" class="form-label fw-semibold">
                                            <i class="fas fa-phone me-1 text-primary"></i>Nomor Telepon
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="telp" name="telp"
                                            placeholder="Masukkan nomor telepon..."
                                            value="<?php echo htmlspecialchars($user['telp'] ?? ''); ?>">
                                        <div class="form-text">Nomor telepon (opsional)</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="role" class="form-label fw-semibold">
                                            <i class="fas fa-user-tag me-1 text-primary"></i>Role
                                        </label>
                                        <select class="form-select form-select-lg" id="role" name="role" required>
                                            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                        <div class="form-text">Pilih role user</div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <div class="d-flex gap-3">
                                            <button type="submit" class="btn btn-submit">
                                                <i class="fas fa-save me-1"></i>Update User
                                            </button>
                                            <a href="users.php" class="btn btn-outline-secondary">
                                                <i class="fas fa-times me-1"></i>Batal
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Informasi Card -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card text-center border-primary">
                                <div class="card-body">
                                    <i class="fas fa-info-circle fa-2x text-primary mb-3"></i>
                                    <h5 class="card-title">Informasi User</h5>
                                    <p class="card-text text-muted">ID User: <?php echo $user['id_user']; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center border-warning">
                                <div class="card-body">
                                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                                    <h5 class="card-title">Perhatian</h5>
                                    <p class="card-text text-muted">Pastikan data yang diubah sudah benar</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center border-info">
                                <div class="card-body">
                                    <i class="fas fa-key fa-2x text-info mb-3"></i>
                                    <h5 class="card-title">Password</h5>
                                    <p class="card-text text-muted">Isi password baru hanya jika ingin mengubah</p>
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

            // Password validation (if filled)
            const passwordInput = document.getElementById('password');
            passwordInput.addEventListener('input', function() {
                if (this.value.length > 0 && this.value.length < 6) {
                    this.setCustomValidity('Password minimal 6 karakter');
                } else {
                    this.setCustomValidity('');
                }
            });
        });
    </script>
</body>

</html>

<?php
$conn->close();
?>