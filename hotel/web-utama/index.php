<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Catatan Perjalanan - Pantau Perjalanan Anda</title>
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
            min-height: 100vh;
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
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-primary-hero {
            background: white;
            color: var(--primary);
            border: none;
            padding: 15px 35px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: var(--primary);
        }

        .btn-secondary-hero {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 13px 33px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary-hero:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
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

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: none;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
        }

        .feature-card h3 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .feature-card p {
            color: #6c757d;
            line-height: 1.6;
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 0;
        }

        .stat-item {
            text-align: center;
            margin-bottom: 30px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* CTA Section */
        .cta {
            padding: 80px 0;
            text-align: center;
            background: var(--light);
        }

        .cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--dark);
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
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
            transition: all 0.3s ease;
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

        /* Scroll animations */
        .scroll-fade {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .scroll-fade.active {
            opacity: 1;
            transform: translateY(0);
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

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary-hero,
            .btn-secondary-hero {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }

            .section-title {
                font-size: 2rem;
            }

            .section-subtitle {
                font-size: 1rem;
            }

            .cta h2 {
                font-size: 1.8rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .feature-card {
                padding: 25px 20px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-buttons .btn {
                width: 100%;
                max-width: 300px;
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
            }

            .features,
            .cta,
            .stats {
                padding: 50px 0;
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
                        <a class="nav-link active" href="index.php">Beranda</a>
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
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1>Pantau Perjalanan Anda dengan Mudah</h1>
                    <p>Sistem pencatatan perjalanan yang aman, cepat, dan terintegrasi. Catat setiap perjalanan dan pantau riwayat perjalanan Anda real-time.</p>
                    <div class="hero-buttons">
                        <a href="../admin/login.php" class="btn btn-primary-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>Mulai Sekarang
                        </a>
                        <a href="features.php" class="btn btn-secondary-hero">
                            <i class="fas fa-arrow-right me-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-image">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" style="filter: drop-shadow(0 20px 40px rgba(0,0,0,0.2));">
                        <!-- Background -->
                        <rect x="20" y="40" width="360" height="300" fill="white" rx="20" ry="20" opacity="0.1" stroke="white" stroke-width="2" />

                        <!-- Person Running -->
                        <circle cx="200" cy="150" r="60" fill="white" opacity="0.2" />

                        <!-- Head -->
                        <circle cx="200" cy="120" r="15" fill="white" opacity="0.8" />

                        <!-- Body -->
                        <line x1="200" y1="135" x2="200" y2="180" stroke="white" stroke-width="4" opacity="0.8" />

                        <!-- Arms -->
                        <line x1="200" y1="150" x2="180" y2="165" stroke="white" stroke-width="3" opacity="0.8" />
                        <line x1="200" y1="150" x2="220" y2="140" stroke="white" stroke-width="3" opacity="0.8" />

                        <!-- Legs -->
                        <line x1="200" y1="180" x2="185" y2="210" stroke="white" stroke-width="3" opacity="0.8" />
                        <line x1="200" y1="180" x2="215" y2="210" stroke="white" stroke-width="3" opacity="0.8" />

                        <!-- Running Path -->
                        <path d="M 100 250 Q 200 200 300 250" stroke="white" stroke-width="3" fill="none" opacity="0.4" stroke-linecap="round" />
                        <circle cx="100" cy="250" r="8" fill="white" opacity="0.5" />
                        <circle cx="300" cy="250" r="8" fill="white" opacity="0.5" />

                        <!-- Text -->
                        <text x="200" y="320" font-size="16" text-anchor="middle" fill="white" opacity="0.3">Tracking Perjalanan Real-Time</text>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container-lg">
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-subtitle">Semua yang Anda butuhkan untuk mengelola catatan perjalanan</p>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card scroll-fade">
                        <div class="feature-icon">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <h3>Pencatatan Real-Time</h3>
                        <p>Catat lokasi perjalanan Anda secara real-time dengan presisi tinggi dan update otomatis ke sistem.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card scroll-fade">
                        <div class="feature-icon">
                            <i class="fas fa-temperature-high"></i>
                        </div>
                        <h3>Monitor Suhu</h3>
                        <p>Pantau suhu tubuh secara otomatis dengan alert ketika ada perubahan yang tidak normal.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card scroll-fade">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Laporan Detail</h3>
                        <p>Buat laporan perjalanan yang detail dengan visualisasi data dan statistik perjalanan Anda.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card scroll-fade">
                        <div class="feature-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3>Keamanan Data</h3>
                        <p>Data perjalanan Anda dilindungi dengan enkripsi tingkat enterprise dan backup otomatis.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card scroll-fade">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3>Mobile Friendly</h3>
                        <p>Akses sistem dari perangkat apapun dengan antarmuka yang responsif dan user-friendly.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card scroll-fade">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Manajemen Tim</h3>
                        <p>Admin dapat mengelola multiple users, monitor perjalanan tim, dan buat laporan komprehensif.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="features.php" class="btn btn-auth">
                    <i class="fas fa-eye me-2"></i>Lihat Semua Fitur
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats" id="stats">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Pengguna Aktif</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Perjalanan Tercatat</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item">
                        <div class="stat-number">99.9%</div>
                        <div class="stat-label">Uptime Server</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Dukungan Pelanggan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container-lg">
            <h2>Siap Mulai Mencatat Perjalanan Anda?</h2>
            <p class="lead text-muted mb-4">Bergabunglah dengan ribuan pengguna yang telah mempercayai sistem kami</p>
            <div class="cta-buttons">
                <a href="../admin/login.php" class="btn btn-auth">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                </a>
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
                            <li><a href="index.php" class="active">Beranda</a></li>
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