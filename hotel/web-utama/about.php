<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Copy-paste style dari features.php di sini (atau import eksternal jika sudah terpisah) */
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

        /* --- Navbar --- */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
            transition: all 0.3s;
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
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* --- Page Header --- */
        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 100px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,122.7C960,117,1056,171,1152,197.3C1248,224,1344,224,1392,224L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
        }

        .page-header-content {
            position: relative;
            z-index: 2;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .page-header p {
            font-size: 1.25rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Tentang Section */
        .about-section {
            padding: 100px 0;
            background: var(--light);
        }

        .about-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            height: 100%;
            border: none;
            margin-bottom: 30px;
        }

        .about-card h3 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .about-card p {
            color: #6c757d;
            line-height: 1.6;
        }

        /* TIM */
        .team-member {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            padding: 30px 20px;
            text-align: center;
            margin-bottom: 30px;
        }

        .team-member .fa-user-circle {
            font-size: 3rem;
            color: var(--primary);
        }

        .team-member h5 {
            margin-top: 15px;
            font-weight: 700;
            color: var(--dark);
        }

        .team-member small {
            color: #777;
        }

        /* --- Footer --- */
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
            transition: all 0.3s;
        }

        .footer-section ul li a:hover {
            color: var(--primary);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(102, 126, 234, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
            color: #adb5bd;
        }

        /* Utility Classes */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Scroll Fade */
        .scroll-fade {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .scroll-fade.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Copy dari features.php */
        @media (max-width:768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-nav .nav-link {
                margin: 5px 0;
                text-align: center;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .page-header p {
                font-size: 1rem;
            }

            .page-header {
                padding: 80px 0 60px;
            }

            .about-section {
                padding: 60px 0;
            }

            .about-card {
                padding: 25px 20px;
            }

            .footer-section {
                margin-bottom: 30px;
            }
        }

        @media (max-width:576px) {
            .navbar {
                padding: 10px 0;
            }

            .navbar-brand {
                font-size: 1rem;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .page-header {
                padding: 60px 0 40px;
            }

            .about-section {
                padding: 30px 0;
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
                        <a class="nav-link" href="contact.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">Tentang</a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container-lg">
            <div class="page-header-content">
                <h1>Tentang Sistem Catatan Perjalanan</h1>
                <p>Kenali lebih jauh tentang aplikasi kami dan visi yang ingin kami capai untuk membantu Anda mengelola perjalanan secara aman dan efisien.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about-description">
        <div class="container-lg">
            <div class="row justify-content-center mb-5">
                <div class="col-md-8 col-lg-8">
                    <div class="about-card scroll-fade">
                        <h3>Apa Itu Sistem Catatan Perjalanan?</h3>
                        <p>
                            Sistem Catatan Perjalanan adalah platform digital yang dirancang untuk mencatat, memonitor, dan mengelola perjalanan Anda dengan mudah. Didukung berbagai fitur modern seperti pencatatan lokasi real-time, pengelolaan suhu tubuh, laporan statistik, keamanan data dan dukungan mobile.
                        </p>
                        <p>
                            Kami percaya bahwa data perjalanan Anda adalah hal yang sensitif, sehingga sistem ini dibangun dengan keamanan dan privasi tingkat tinggi, serta kemudahan akses dari berbagai perangkat.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mb-5">
                <div class="col-md-8 col-lg-8">
                    <div class="about-card scroll-fade">
                        <h3>Visi & Misi</h3>
                        <p>
                            <strong>Visi:</strong> Menjadi solusi terbaik dalam mengelola dan mendokumentasikan perjalanan harian dengan aman, cepat, dan reliabel.
                        </p>
                        <p>
                            <strong>Misi:</strong> Memberikan layanan teknologi yang mendukung keamanan, kesehatan, dan produktivitas para pengguna melalui platform yang inovatif.
                        </p>
                    </div>
                </div>
            </div>
            <!-- Team Section (optional, bisa hapus/ubah jika tidak ada informasi) -->
            <h2 class="section-title text-center">Tim Pengembang</h2>
            <p class="section-subtitle text-center">Kami adalah tim profesional yang berdedikasi membangun aplikasi terbaik untuk Anda</p>
            <div class="row justify-content-center mt-4">
                <div class="col-md-4 col-lg-3">
                    <div class="team-member scroll-fade">
                        <i class="fas fa-user-circle"></i>
                        <h5>Refal45</h5>
                        <small>Founder & Developer</small>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="team-member scroll-fade">
                        <i class="fas fa-user-circle"></i>
                        <h5>Tim Support</h5>
                        <small>Hidup Jokowi</small>
                    </div>
                </div>
                <!-- Tambahkan lagi tim lain jika ada -->
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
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
                            <li><a href="about.php" class="active">Tentang Kami</a></li>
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
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-fade').forEach(element => {
            observer.observe(element);
        });

        // Close mobile menu when clicking links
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