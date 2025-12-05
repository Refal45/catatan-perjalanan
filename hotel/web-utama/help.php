<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan - Sistem Catatan Perjalanan</title>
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
            background-color: var(--light);
        }

        /* Simple Header */
        .simple-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .simple-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .simple-header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Back Button */
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-5px);
        }

        /* Help Content */
        .help-content {
            padding: 80px 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--primary);
            text-align: center;
        }

        .faq-item {
            background: white;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .faq-question {
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: #f8f9fa;
        }

        .faq-question.active {
            color: var(--primary);
            background: rgba(102, 126, 234, 0.05);
        }

        .faq-question i {
            transition: transform 0.3s ease;
        }

        .faq-question.active i {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
            border-top: 1px solid #eee;
        }

        .faq-answer.active {
            padding: 20px;
            max-height: 500px;
        }

        .contact-info {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }

        .contact-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .contact-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: white;
            font-size: 1.5rem;
        }

        .contact-details h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .contact-details p {
            color: #6c757d;
            margin-bottom: 0;
        }

        .quick-links {
            margin-top: 50px;
        }

        .link-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            color: var(--dark);
            margin-bottom: 20px;
        }

        .link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            color: var(--primary);
        }

        .link-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.8rem;
        }

        .link-card h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .link-card p {
            color: #6c757d;
            font-size: 0.95rem;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 40px 0 20px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
            color: #adb5bd;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .simple-header h1 {
                font-size: 2rem;
            }

            .simple-header p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .help-content {
                padding: 40px 20px;
            }

            .contact-info {
                padding: 20px;
            }

            .contact-item {
                flex-direction: column;
                text-align: center;
            }

            .contact-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 576px) {
            .simple-header {
                padding: 40px 0;
            }

            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin-bottom: 20px;
                display: inline-block;
            }

            .faq-question {
                font-size: 1rem;
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Simple Header -->
    <header class="simple-header">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <div class="container">
            <h1>Pusat Bantuan</h1>
            <p>Temukan jawaban untuk pertanyaan Anda atau hubungi kami untuk bantuan lebih lanjut</p>
        </div>
    </header>

    <!-- Help Content -->
    <main class="help-content">
        <div class="container">
            <!-- FAQ Section -->
            <section class="faq-section">
                <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>

                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-question">
                            Bagaimana cara membuat akun baru?
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Untuk membuat akun baru, klik tombol "Login" di pojok kanan atas, lalu pilih opsi "Daftar Akun Baru". Isi formulir pendaftaran dengan data yang valid dan ikuti petunjuk verifikasi email yang akan dikirimkan.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Bagaimana cara mencatat perjalanan baru?
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Setelah login, masuk ke dashboard dan klik tombol "Catat Perjalanan Baru". Isi formulir dengan detail perjalanan seperti lokasi, tujuan, waktu, dan suhu tubuh. Data akan tersimpan secara otomatis.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Apakah data saya aman?
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Ya, kami menggunakan enkripsi SSL 256-bit untuk semua data yang dikirimkan. Data Anda disimpan di server terjamin dengan backup rutin dan perlindungan firewall tingkat tinggi.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Bagaimana cara mengunduh laporan perjalanan?
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Di halaman dashboard, pilih periode laporan yang diinginkan, lalu klik tombol "Ekspor Laporan". Anda dapat memilih format PDF atau Excel untuk diunduh.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Apa yang harus dilakukan jika lupa password?
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Di halaman login, klik tautan "Lupa Password". Masukkan email terdaftar Anda dan ikuti instruksi reset password yang akan dikirimkan ke email Anda.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Apakah sistem bisa diakses via mobile?
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Ya, sistem kami sepenuhnya responsif dan dapat diakses melalui smartphone, tablet, atau desktop dengan browser apapun.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact Information -->
            <section class="contact-section">
                <h2 class="section-title">Butuh Bantuan Lebih Lanjut?</h2>

                <div class="contact-info">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Email Support</h4>
                                    <p>support@catatanperjalanan.com</p>
                                    <p>Respon dalam 1-2 jam kerja</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Telepon</h4>
                                    <p>+62 21 1234 5678</p>
                                    <p>Senin - Jumat, 08:00 - 17:00 WIB</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Live Chat</h4>
                                    <p>Tersedia 24/7</p>
                                    <p>Cari tombol chat di sudut kanan bawah</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Dokumentasi</h4>
                                    <p>Panduan pengguna lengkap</p>
                                    <p>Video tutorial dan FAQ terperinci</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Links -->
            <section class="quick-links">
                <h2 class="section-title">Tautan Cepat</h2>

                <div class="row">
                    <div class="col-md-4">
                        <a href="../admin/login.php" class="link-card">
                            <div class="link-icon">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <h3>Login</h3>
                            <p>Masuk ke akun Anda untuk mengakses dashboard</p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="status.php" class="link-card">
                            <div class="link-icon">
                                <i class="fas fa-server"></i>
                            </div>
                            <h3>Status Layanan</h3>
                            <p>Periksa status server dan maintenance</p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="contact.php" class="link-card">
                            <div class="link-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3>Hubungi Kami</h3>
                            <p>Kirim pesan langsung ke tim support</p>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> <strong>Sistem Catatan Perjalanan</strong> | Pusat Bantuan</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // FAQ Toggle Functionality
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const answer = button.nextElementSibling;
                const isActive = button.classList.contains('active');

                // Close all other FAQ items
                document.querySelectorAll('.faq-question').forEach(item => {
                    item.classList.remove('active');
                });
                document.querySelectorAll('.faq-answer').forEach(item => {
                    item.classList.remove('active');
                });

                // Toggle current item
                if (!isActive) {
                    button.classList.add('active');
                    answer.classList.add('active');
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>