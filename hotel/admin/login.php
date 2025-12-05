<?php
session_start();

// Cek beberapa kemungkinan path koneksi
$koneksi_paths = [
    __DIR__ . '/../koneksi.php',                               // Path utama
    $_SERVER['DOCUMENT_ROOT'] . '/db_catatan/koneksi.php',     // Path root hosting lokal
    'C:/xampp/htdocs/hotel/koneksi.php'                       // Path manual Windows
];

$koneksi_loaded = false;
$pdo = null;

// Coba load koneksi dari beberapa path
foreach ($koneksi_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $koneksi_loaded = true;
        break;
    }
}

// Jika koneksi tidak ditemukan
if (!$koneksi_loaded) {
    die("File koneksi database tidak ditemukan!");
}

// Jika variabel koneksi tidak tersedia
if (!isset($pdo) || !$pdo) {
    die("Koneksi database tidak tersedia!");
}

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $user_type = $_POST['user_type']; // admin / user

    try {
        // --- Cek duplikasi username ---
        $stmt_duplikasi = $pdo->prepare("SELECT COUNT(*) AS jumlah FROM users WHERE username = :username");
        $stmt_duplikasi->bindParam(':username', $username);
        $stmt_duplikasi->execute();
        $duplikat = $stmt_duplikasi->fetch(PDO::FETCH_ASSOC);

        if ($duplikat['jumlah'] > 1) {
            $error = "Username duplikat ditemukan! Harap perbaiki data di database.";
            echo "<script>alert('$error');window.location.href='login.php';</script>";
            exit();
        }

        // --- Cek user ---
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Jika username ditemukan
        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // VERIFIKASI PASSWORD YANG BENAR (RECOMMENDED - dengan password_verify)
            // Jika password di database sudah di-hash dengan password_hash()

            // Pilihan 1: Jika password di database sudah di-hash
            // if (password_verify($password, $user['password'])) {

            // Pilihan 2: Jika password di database masih plain text (tidak direkomendasikan)
            // Ganti dengan ini jika Anda ingin membandingkan plain text:
            if ($password === $user['password']) {

                // Cek role kecocokan
                if ($user_type === 'admin' && $user['role'] === 'admin') {

                    $_SESSION['id_user'] = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama'] = $user['nama'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['is_login'] = true;

                    header("Location: index.php");
                    exit();
                } elseif ($user_type === 'user' && $user['role'] === 'user') {

                    $_SESSION['id_user'] = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama'] = $user['nama'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['is_login'] = true;

                    header("Location: http://localhost/hotel/users/index2.php");
                    exit();
                } else {
                    $error = "Tipe user tidak sesuai dengan role dalam database!";
                }
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    } catch (PDOException $e) {
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }

    // Jika ada error kirim kembali ke login
    if (!empty($error)) {
        echo "<script>alert('$error');window.location.href='login.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS tetap sama seperti sebelumnya */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-header h2 {
            margin: 0;
            font-weight: 600;
        }

        .login-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }

        .login-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .user-type-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .user-type-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid;
            background-color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            text-align: center;
            transition: all 0.3s;
            font-weight: 500;
        }

        .user-type-btn.active {
            color: white;
        }

        .user-type-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .admin-btn {
            border-color: #dc3545;
            color: #dc3545;
        }

        .admin-btn.active {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .admin-btn:hover {
            background-color: #dc3545;
            color: white;
        }

        .user-btn {
            border-color: #28a745;
            color: #28a745;
        }

        .user-btn.active {
            background-color: #28a745;
            border-color: #28a745;
        }

        .user-btn:hover {
            background-color: #28a745;
            color: white;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 500;
            width: 100%;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-back:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
        }

        .info-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }

        .admin-info {
            background-color: #ffe6e6;
            color: #dc3545;
            border: 1px solid #f5c6cb;
        }

        .user-info {
            background-color: #e6f7e6;
            color: #28a745;
            border: 1px solid #c3e6cb;
        }

        .hidden {
            display: none;
        }

        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }

        .system-info {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .system-info h6 {
            color: #667eea;
            margin-bottom: 10px;
            font-weight: 600;
        }

        @media (max-width: 576px) {
            .login-container {
                margin: 20px;
            }

            .login-body {
                padding: 20px;
            }

            .user-type-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <h2><i class="fas fa-route me-2"></i>Sistem Catatan Perjalanan</h2>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- System Info -->
            <div class="system-info">
                <h6><i class="fas fa-info-circle me-2"></i>Informasi Sistem</h6>
                <div class="row">
                    <div class="col-6">
                        <small><i class="fas fa-users me-1"></i> Multi-User</small>
                    </div>
                    <div class="col-6">
                        <small><i class="fas fa-shield-alt me-1"></i> Secure Login</small>
                    </div>
                </div>
            </div>

            <form method="POST" action="">
                <!-- Pilihan Tipe User -->
                <div class="form-group">
                    <label class="form-label">Login Sebagai:</label>
                    <div class="user-type-buttons">
                        <div class="user-type-btn admin-btn active" data-type="admin">
                            <i class="fas fa-user-shield me-2"></i>Admin
                        </div>
                        <div class="user-type-btn user-btn" data-type="user">
                            <i class="fas fa-user me-2"></i>User
                        </div>
                    </div>
                    <input type="hidden" id="user_type" name="user_type" value="admin">
                </div>

                <!-- Info Box -->
                <div id="admin_info" class="info-box admin-info">
                    <i class="fas fa-user-shield me-2"></i><strong>Login Admin</strong><br>
                    <small>Akses penuh untuk mengelola sistem dan data users</small>
                </div>
                <div id="user_info" class="info-box user-info hidden">
                    <i class="fas fa-user me-2"></i><strong>Login User</strong><br>
                    <small>Akses untuk membuat dan melihat catatan perjalanan pribadi</small>
                </div>

                <!-- Form Input -->
                <div class="form-group">
                    <label for="username" class="form-label">
                        <i class="fas fa-user me-1"></i>Username:
                    </label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i>Password:
                    </label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>

                <a href="../web-utama/index.php" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Web Utama
                </a>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const adminBtn = document.querySelector('.admin-btn');
            const userBtn = document.querySelector('.user-btn');
            const userTypeInput = document.getElementById('user_type');
            const adminInfo = document.getElementById('admin_info');
            const userInfo = document.getElementById('user_info');

            // Admin button click
            adminBtn.addEventListener('click', function() {
                adminBtn.classList.add('active');
                userBtn.classList.remove('active');
                userTypeInput.value = 'admin';
                adminInfo.classList.remove('hidden');
                userInfo.classList.add('hidden');
            });

            // User button click
            userBtn.addEventListener('click', function() {
                userBtn.classList.add('active');
                adminBtn.classList.remove('active');
                userTypeInput.value = 'user';
                userInfo.classList.remove('hidden');
                adminInfo.classList.add('hidden');
            });

            // Auto focus on username field
            document.getElementById('username').focus();

            // Add animation to form elements
            const formElements = document.querySelectorAll('.form-control, .user-type-btn');
            formElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    element.style.transition = 'all 0.5s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>

</html>