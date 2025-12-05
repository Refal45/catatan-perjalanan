<?php
session_start();

$errors = [];
$success = false;
$name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Nama harus diisi.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if ($message === '') $errors[] = 'Pesan tidak boleh kosong.';

    if (empty($errors)) {
        $success = true;
        $name = $email = $subject = $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --light: #f8f9fa;
            --dark: #212529;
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

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 100px 0;
            min-height: 60vh;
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
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        /* Contact Section */
        .contact-section {
            padding: 80px 0;
            background: var(--light);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: #6c757d;
            text-align: center;
            margin-bottom: 3rem;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: none;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }

        .alert-danger ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .contact-info {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #dee2e6;
        }

        .contact-info h5 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .contact-info p {
            margin-bottom: 12px;
            color: #495057;
        }

        .contact-info i {
            width: 20px;
            color: var(--primary);
        }

        .map-placeholder {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: 15px;
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .map-placeholder i {
            font-size: 4rem;
            color: rgba(102, 126, 234, 0.3);
            width: auto;
        }

        .hours-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .hours-card h6 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hours-card p {
            margin-bottom: 8px;
            color: #495057;
        }

        .hours-card p:last-child {
            margin-bottom: 0;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-nav .nav-link {
                margin: 5px 0;
                text-align: center;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero {
                padding: 60px 0;
                min-height: auto;
                text-align: center;
            }

            .section-title {
                font-size: 2rem;
            }

            .section-subtitle {
                font-size: 1rem;
            }

            .contact-card {
                padding: 25px 20px;
            }

            .map-placeholder {
                min-height: 250px;
            }

            .contact-section {
                padding: 60px 0;
            }
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 10px 0;
            }

            .navbar-brand {
                font-size: 1rem;
            }

            .hero h1 {
                font-size: 1.5rem;
            }

            .hero {
                padding: 40px 0;
                min-height: auto;
            }

            .contact-section {
                padding: 40px 0;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .contact-card,
            .hours-card {
                padding: 20px;
            }

            .footer-section {
                margin-bottom: 30px;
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
                        <a class="nav-link" href="stats.php">Statistik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Kontak</a>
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
                <h1>Hubungi Kami</h1>
                <p>Ada pertanyaan atau butuh bantuan? Hubungi tim dukungan kami. Kami siap membantu Anda 24/7.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container-lg">
            <h2 class="section-title">Kirim Pesan Kepada Kami</h2>
            <p class="section-subtitle">Tim dukungan kami akan merespons pesan Anda secepatnya</p>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="contact-card">
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>Terima kasih! Pesan Anda telah diterima.
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?php echo htmlspecialchars($err); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="contact.php" class="row g-3">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>Nama Lengkap
                                </label>
                                <input type="text" name="name" class="form-control" placeholder="Masukkan nama Anda" value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-heading me-2"></i>Subjek
                                </label>
                                <input type="text" name="subject" class="form-control" placeholder="Tuliskan subjek pesan" value="<?php echo htmlspecialchars($subject); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-message me-2"></i>Pesan
                                </label>
                                <textarea name="message" class="form-control" placeholder="Tuliskan pesan Anda di sini..." required><?php echo htmlspecialchars($message); ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-auth w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </form>

                        <div class="contact-info">
                            <h5><i class="fas fa-info-circle me-2"></i>Informasi Kontak</h5>
                            <p>
                                <i class="fas fa-envelope"></i>
                                <strong>Email:</strong> support@catatanperjalanan.local
                            </p>
                            <p>
                                <i class="fas fa-phone"></i>
                                <strong>Telepon:</strong> +62 21 1234 5678
                            </p>
                            <p>
                                <i class="fas fa-map-marker-alt"></i>
                                <strong>Alamat:</strong> Jl. Contoh No.1, Jakarta, Indonesia
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="map-placeholder">
                        <i class="fas fa-map"></i>
                    </div>

                    <div class="hours-card">
                        <h6><i class="fas fa-clock me-2"></i>Jam Operasional</h6>
                        <p>
                            <strong>Senin - Jumat</strong><br>
                            08:00 - 17:00 WIB
                        </p>
                        <p>
                            <strong>Sabtu</strong><br>
                            09:00 - 13:00 WIB
                        </p>
                        <p>
                            <strong>Minggu</strong><br>
                            Tutup (Dukungan Email Aktif)
                        </p>
                    </div>

                    <div class="hours-card" style="margin-top: 20px;">
                        <h6><i class="fas fa-headset me-2"></i>Dukungan Pelanggan</h6>
                        <p>
                            Tim dukungan kami siap membantu Anda dengan:
                        </p>
                        <ul style="list-style: none; padding-left: 0;">
                            <li><i class="fas fa-check me-2" style="color: var(--primary);"></i>Bantuan teknis</li>
                            <li><i class="fas fa-check me-2" style="color: var(--primary);"></i>Pertanyaan umum</li>
                            <li><i class="fas fa-check me-2" style="color: var(--primary);"></i>Laporan bug</li>
                            <li><i class="fas fa-check me-2" style="color: var(--primary);"></i>Feedback & saran</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container-lg">
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5>Navigasi</h5>
                        <ul>
                            <li><a href="index.php">Beranda</a></li>
                            <li><a href="features.php">Fitur</a></li>
                            <li><a href="stats.php">Statistik</a></li>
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
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        document.querySelectorAll('.navbar-collapse a').forEach(link => {
            link.addEventListener('click', function() {
                const navbar = document.querySelector('.navbar-collapse');
                if (navbar.classList.contains('show')) {
                    document.querySelector('.navbar-toggler').click();
                }
            });
        });
    </script>
</body>

</html>