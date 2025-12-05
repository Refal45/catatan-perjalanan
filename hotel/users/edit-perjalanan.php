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

// Ambil data berdasarkan ID
$id_perjalanan = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : '';
$id_user = $_SESSION['id_user'];
$perjalanan = null;

if ($id_perjalanan) {
    $query = "SELECT * FROM perjalanan WHERE id_perjalanan='$id_perjalanan' AND id_user='$id_user'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $perjalanan = $result->fetch_assoc();
    } else {
        $_SESSION['message'] = "Data perjalanan tidak ditemukan!";
        $_SESSION['message_type'] = "danger";
        header("Location: perjalanan.php");
        exit();
    }
}

// Handle update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_perjalanan = $conn->real_escape_string($_POST['id_perjalanan']);
    $tanggal = $conn->real_escape_string($_POST['tanggal']);
    $waktu = $conn->real_escape_string($_POST['waktu']);
    $lokasi = $conn->real_escape_string($_POST['lokasi']);
    $suhu = $conn->real_escape_string($_POST['suhu']);

    $query = "UPDATE perjalanan SET 
                tanggal = '$tanggal',
                waktu = '$waktu',
                lokasi = '$lokasi',
                suhu = '$suhu'
              WHERE id_perjalanan = '$id_perjalanan' AND id_user = '$id_user'";

    if ($conn->query($query)) {
        $_SESSION['message'] = "Data perjalanan berhasil diperbarui!";
        $_SESSION['message_type'] = "success";
        header("Location: perjalanan.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perjalanan - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --light: #f8f9fa;
            --dark: #212529;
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

        .card {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
        }

        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            border: none;
            color: #fff;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #e0a800 0%, #e68900 100%);
        }

        /* Burger Menu Styles */
        .navbar-toggler {
            border: none;
            outline: none;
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
        }

        /* Temperature guide */
        .temp-guide {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }

        .temp-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .temp-indicator {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .temp-normal {
            background-color: #28a745;
        }

        .temp-ringan {
            background-color: #ffc107;
        }

        .temp-demam {
            background-color: #fd7e14;
        }

        .temp-tinggi {
            background-color: #dc3545;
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
                            <i class="fas fa-edit me-2"></i>Edit Perjalanan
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

                    <!-- Form Edit Perjalanan -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0 text-dark">
                                        <i class="fas fa-edit me-2"></i>Form Edit Perjalanan
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($perjalanan): ?>
                                        <form method="POST" action="edit-perjalanan.php" class="needs-validation" novalidate>
                                            <input type="hidden" name="id_perjalanan" value="<?php echo $perjalanan['id_perjalanan']; ?>">

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="tanggal" class="form-label">
                                                        <i class="fas fa-calendar-alt me-1"></i>Tanggal
                                                    </label>
                                                    <input type="date" class="form-control" id="tanggal" name="tanggal"
                                                        value="<?php echo $perjalanan['tanggal']; ?>" required>
                                                    <div class="invalid-feedback">
                                                        Silakan pilih tanggal perjalanan.
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label for="waktu" class="form-label">
                                                        <i class="fas fa-clock me-1"></i>Waktu
                                                    </label>
                                                    <input type="time" class="form-control" id="waktu" name="waktu"
                                                        value="<?php echo date('H:i', strtotime($perjalanan['waktu'])); ?>" required>
                                                    <div class="invalid-feedback">
                                                        Silakan pilih waktu perjalanan.
                                                    </div>
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label for="lokasi" class="form-label">
                                                        <i class="fas fa-map-marker-alt me-1"></i>Lokasi yang Dikunjungi
                                                    </label>
                                                    <textarea class="form-control" id="lokasi" name="lokasi"
                                                        rows="3" required><?php echo htmlspecialchars($perjalanan['lokasi']); ?></textarea>
                                                    <div class="invalid-feedback">
                                                        Silakan isi lokasi perjalanan.
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label for="suhu" class="form-label">
                                                        <i class="fas fa-thermometer-half me-1"></i>Suhu Tubuh (°C)
                                                    </label>
                                                    <input type="number" step="0.1" min="35.0" max="45.0"
                                                        class="form-control" id="suhu" name="suhu"
                                                        value="<?php echo $perjalanan['suhu']; ?>" required>
                                                    <div class="invalid-feedback">
                                                        Silakan isi suhu tubuh yang valid (35.0 - 45.0°C).
                                                    </div>
                                                    <small class="form-text text-muted mt-2">
                                                        Masukkan suhu tubuh dalam satuan Celsius (°C)
                                                    </small>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="temp-guide">
                                                        <h6 class="mb-3">
                                                            <i class="fas fa-info-circle me-1"></i>Panduan Suhu Tubuh
                                                        </h6>
                                                        <div class="temp-item">
                                                            <div class="temp-indicator temp-normal"></div>
                                                            <span><strong>Normal:</strong> 36.0°C - 37.2°C</span>
                                                        </div>
                                                        <div class="temp-item">
                                                            <div class="temp-indicator temp-ringan"></div>
                                                            <span><strong>Demam Ringan:</strong> 37.3°C - 38.0°C</span>
                                                        </div>
                                                        <div class="temp-item">
                                                            <div class="temp-indicator temp-demam"></div>
                                                            <span><strong>Demam:</strong> 38.1°C - 39.0°C</span>
                                                        </div>
                                                        <div class="temp-item">
                                                            <div class="temp-indicator temp-tinggi"></div>
                                                            <span><strong>Demam Tinggi:</strong> > 39.0°C</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between mt-4">
                                                <a href="perjalanan.php" class="btn btn-outline-secondary">
                                                    <i class="fas fa-arrow-left me-1"></i>Kembali
                                                </a>
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="fas fa-save me-1"></i>Update Perjalanan
                                                </button>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <div class="alert alert-danger">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Data perjalanan tidak ditemukan.
                                        </div>
                                        <a href="perjalanan.php" class="btn btn-primary">
                                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Perjalanan Saya
                                        </a>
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
        // Form validation
        (function() {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()

        // Set max date to today
        document.getElementById('tanggal').max = new Date().toISOString().split("T")[0];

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
        });
    </script>
</body>

</html>

<?php $conn->close(); ?>