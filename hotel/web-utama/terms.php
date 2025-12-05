<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat Layanan - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --light: #f8f9fa;
            --dark: #212529;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
        }

        .terms-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .terms-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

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
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-5px);
        }

        .terms-content {
            padding: 60px 0;
            max-width: 1000px;
            margin: 0 auto;
        }

        .terms-card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .terms-section {
            margin-bottom: 30px;
        }

        .terms-section h3 {
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .terms-section p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .terms-section ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .terms-section li {
            color: #555;
            margin-bottom: 8px;
        }

        .info-box {
            background: #f8f9fa;
            border-left: 4px solid var(--primary);
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }

        .info-box p {
            margin: 0;
            color: var(--dark);
        }

        footer {
            background: var(--dark);
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .terms-header {
                padding: 40px 0;
            }

            .terms-header h1 {
                font-size: 2rem;
            }

            .terms-content {
                padding: 30px 20px;
            }

            .terms-card {
                padding: 20px;
            }

            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="terms-header">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <div class="container">
            <h1>Syarat Layanan</h1>
        </div>
    </header>

    <!-- Content -->
    <main class="terms-content">
        <div class="container">
            <div class="terms-card">
                <!-- Last Updated -->
                <div class="text-center mb-4 text-muted">
                    <i class="fas fa-calendar-alt me-2"></i>Terakhir diperbarui: <?php echo date("d F Y"); ?>
                </div>

                <!-- Introduction -->
                <div class="terms-section">
                    <h3>1. Pengantar</h3>
                    <p>Syarat Layanan ini mengatur penggunaan Sistem Catatan Perjalanan. Dengan mengakses atau menggunakan layanan ini, Anda setuju untuk terikat oleh syarat-syarat ini.</p>
                </div>

                <!-- Acceptance -->
                <div class="terms-section">
                    <h3>2. Penerimaan Syarat</h3>
                    <p>Dengan menggunakan layanan ini, Anda menerima semua syarat dan ketentuan yang tercantum di sini. Jika Anda tidak setuju, jangan gunakan layanan ini.</p>
                </div>

                <!-- Use of Service -->
                <div class="terms-section">
                    <h3>3. Penggunaan Layanan</h3>
                    <p>Saat menggunakan layanan, Anda setuju untuk:</p>
                    <ul>
                        <li>Menyediakan informasi yang akurat dan lengkap</li>
                        <li>Menjaga keamanan akun dan kata sandi Anda</li>
                        <li>Tidak menggunakan layanan untuk tujuan yang melanggar hukum</li>
                        <li>Tidak mengganggu atau merusak sistem</li>
                    </ul>
                </div>

                <!-- User Accounts -->
                <div class="terms-section">
                    <h3>4. Akun Pengguna</h3>
                    <p>Anda bertanggung jawab atas semua aktivitas yang terjadi di bawah akun Anda. Segera beritahu kami jika ada penggunaan yang tidak sah.</p>
                </div>

                <!-- Privacy -->
                <div class="terms-section">
                    <h3>5. Privasi</h3>
                    <p>Penggunaan data pribadi Anda diatur oleh Kebijakan Privasi kami yang tersedia di <a href="privacy.php">halaman privacy</a>.</p>
                </div>

                <!-- Intellectual Property -->
                <div class="terms-section">
                    <h3>6. Hak Kekayaan Intelektual</h3>
                    <p>Layanan dan semua kontennya adalah milik Sistem Catatan Perjalanan dan dilindungi oleh hukum hak cipta.</p>
                </div>

                <!-- Restrictions -->
                <div class="terms-section">
                    <h3>7. Pembatasan</h3>
                    <p>Anda dilarang:</p>
                    <ul>
                        <li>Melanggar hukum atau peraturan yang berlaku</li>
                        <li>Mengunggah konten berbahaya atau berbahaya</li>
                        <li>Mengakses sistem secara tidak sah</li>
                        <li>Mengganggu pengguna lain</li>
                    </ul>
                </div>

                <!-- Termination -->
                <div class="terms-section">
                    <h3>8. Penghentian</h3>
                    <p>Kami dapat menghentikan atau menangguhkan akun Anda jika Anda melanggar syarat layanan ini.</p>
                </div>

                <!-- Disclaimer -->
                <div class="terms-section">
                    <h3>9. Penafian</h3>
                    <p>Layanan disediakan "sebagaimana adanya" tanpa jaminan apa pun. Kami tidak bertanggung jawab atas kerusakan yang timbul dari penggunaan layanan.</p>
                    <div class="info-box">
                        <p><i class="fas fa-exclamation-triangle me-2"></i>Informasi kesehatan yang dicatat dalam sistem ini bukan pengganti nasihat medis profesional.</p>
                    </div>
                </div>

                <!-- Liability -->
                <div class="terms-section">
                    <h3>10. Pertanggungjawaban</h3>
                    <p>Kami tidak bertanggung jawab atas kerugian atau kerusakan yang timbul dari penggunaan layanan ini.</p>
                </div>

                <!-- Governing Law -->
                <div class="terms-section">
                    <h3>11. Hukum yang Berlaku</h3>
                    <p>Syarat ini diatur oleh hukum Republik Indonesia.</p>
                </div>

                <!-- Changes -->
                <div class="terms-section">
                    <h3>12. Perubahan Syarat</h3>
                    <p>Kami dapat mengubah syarat ini kapan saja. Perubahan akan diberitahukan melalui layanan.</p>
                </div>

                <!-- Contact -->
                <div class="info-box mt-4">
                    <p><i class="fas fa-question-circle me-2"></i>Pertanyaan tentang Syarat Layanan? Hubungi kami di <a href="mailto:legal@catatanperjalanan.com">legal@catatanperjalanan.com</a></p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Sistem Catatan Perjalanan</p>
            <p>
                <a href="terms.php" class="text-light me-3">Syarat Layanan</a> |
                <a href="privacy.php" class="text-light mx-3">Kebijakan Privasi</a> |
                <a href="help.php" class="text-light ms-3">Bantuan</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>