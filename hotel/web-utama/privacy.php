<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - Sistem Catatan Perjalanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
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
        .privacy-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
            position: relative;
        }

        .privacy-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .privacy-header p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto;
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

        /* Privacy Content */
        .privacy-content {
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

        .privacy-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        .privacy-section {
            margin-bottom: 40px;
        }

        .privacy-section:last-child {
            margin-bottom: 0;
        }

        .privacy-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-gray);
        }

        .privacy-section p {
            color: var(--gray);
            margin-bottom: 15px;
        }

        .privacy-section ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .privacy-section li {
            color: var(--gray);
            margin-bottom: 8px;
            position: relative;
        }

        .privacy-section li:before {
            content: "•";
            color: var(--primary);
            font-weight: bold;
            display: inline-block;
            width: 1em;
            margin-left: -1em;
        }

        .info-box {
            background: rgba(102, 126, 234, 0.05);
            border-left: 4px solid var(--primary);
            padding: 20px;
            border-radius: 0 8px 8px 0;
            margin: 25px 0;
        }

        .info-box p {
            margin-bottom: 0;
            color: var(--dark);
        }

        .table-responsive {
            margin: 20px 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .privacy-table {
            width: 100%;
            border-collapse: collapse;
        }

        .privacy-table th {
            background: var(--primary);
            color: white;
            font-weight: 600;
            padding: 15px;
            text-align: left;
        }

        .privacy-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-gray);
            color: var(--gray);
        }

        .privacy-table tr:nth-child(even) {
            background: rgba(102, 126, 234, 0.02);
        }

        .privacy-table tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .update-date {
            text-align: center;
            color: var(--gray);
            font-style: italic;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
        }

        .contact-privacy {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-top: 50px;
            text-align: center;
        }

        .contact-privacy h3 {
            color: var(--primary);
            margin-bottom: 20px;
        }

        .contact-privacy p {
            color: var(--gray);
            margin-bottom: 25px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-btn {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .contact-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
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
            .privacy-header h1 {
                font-size: 2rem;
            }

            .privacy-header p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .privacy-content {
                padding: 40px 20px;
            }

            .privacy-card {
                padding: 20px;
            }

            .contact-privacy {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .privacy-header {
                padding: 40px 0;
            }

            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin-bottom: 20px;
                display: inline-block;
            }

            .privacy-table th,
            .privacy-table td {
                padding: 10px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <!-- Privacy Header -->
    <header class="privacy-header">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <div class="container">
            <h1>Kebijakan Privasi</h1>
            <p>Kami berkomitmen untuk melindungi dan menghormati privasi data pribadi Anda. Baca kebijakan kami untuk memahami bagaimana kami mengelola informasi Anda.</p>
        </div>
    </header>

    <!-- Privacy Content -->
    <main class="privacy-content">
        <div class="container">
            <!-- Last Updated -->
            <div class="update-date">
                <p><i class="fas fa-calendar-alt me-2"></i>Terakhir diperbarui: <?php echo date("d F Y"); ?></p>
            </div>

            <!-- Privacy Policy Card -->
            <div class="privacy-card">
                <!-- Introduction -->
                <div class="privacy-section">
                    <h3>1. Pengantar</h3>
                    <p>Kebijakan Privasi ini menjelaskan bagaimana <strong>Sistem Catatan Perjalanan</strong> mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi pribadi Anda saat Anda menggunakan layanan kami.</p>
                    <p>Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan informasi sesuai dengan kebijakan ini. Jika Anda tidak setuju dengan kebijakan ini, harap jangan gunakan layanan kami.</p>
                </div>

                <!-- Data Collection -->
                <div class="privacy-section">
                    <h3>2. Informasi yang Kami Kumpulkan</h3>
                    <p>Kami mengumpulkan beberapa jenis informasi untuk menyediakan dan meningkatkan layanan kami:</p>

                    <h4 class="mt-4 mb-3">2.1. Data Pribadi</h4>
                    <ul>
                        <li>Nama lengkap</li>
                        <li>Alamat email</li>
                        <li>Nomor telepon</li>
                        <li>Informasi kontak lainnya yang Anda berikan</li>
                    </ul>

                    <h4 class="mt-4 mb-3">2.2. Data Perjalanan</h4>
                    <ul>
                        <li>Lokasi keberangkatan dan tujuan</li>
                        <li>Waktu dan tanggal perjalanan</li>
                        <li>Data suhu tubuh (jika diperlukan)</li>
                        <li>Catatan dan informasi perjalanan lainnya</li>
                    </ul>

                    <h4 class="mt-4 mb-3">2.3. Data Penggunaan</h4>
                    <ul>
                        <li>Alamat IP dan informasi perangkat</li>
                        <li>Riwayat login dan aktivitas</li>
                        <li>Preferensi dan pengaturan</li>
                    </ul>
                </div>

                <!-- Data Usage -->
                <div class="privacy-section">
                    <h3>3. Bagaimana Kami Menggunakan Data Anda</h3>
                    <p>Data yang kami kumpulkan digunakan untuk berbagai tujuan:</p>

                    <div class="table-responsive">
                        <table class="privacy-table">
                            <thead>
                                <tr>
                                    <th>Tujuan Penggunaan</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Penyediaan Layanan</td>
                                    <td>Untuk mengelola akun Anda dan menyediakan fitur Sistem Catatan Perjalanan</td>
                                </tr>
                                <tr>
                                    <td>Komunikasi</td>
                                    <td>Untuk mengirim notifikasi, pembaruan, dan informasi terkait layanan</td>
                                </tr>
                                <tr>
                                    <td>Perbaikan Layanan</td>
                                    <td>Untuk menganalisis penggunaan dan meningkatkan pengalaman pengguna</td>
                                </tr>
                                <tr>
                                    <td>Keamanan</td>
                                    <td>Untuk memverifikasi identitas dan mencegah aktivitas yang tidak sah</td>
                                </tr>
                                <tr>
                                    <td>Kepatuhan Hukum</td>
                                    <td>Untuk mematuhi kewajiban hukum dan peraturan yang berlaku</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="info-box">
                        <p><i class="fas fa-info-circle me-2"></i><strong>Catatan Penting:</strong> Kami tidak akan pernah menjual data pribadi Anda kepada pihak ketiga. Data hanya digunakan untuk keperluan penyediaan layanan dan peningkatan sistem.</p>
                    </div>
                </div>

                <!-- Data Sharing -->
                <div class="privacy-section">
                    <h3>4. Berbagi Data dengan Pihak Ketiga</h3>
                    <p>Kami dapat membagikan informasi pribadi Anda dalam situasi berikut:</p>
                    <ul>
                        <li><strong>Dengan Penyedia Layanan:</strong> Kepada pihak ketiga yang membantu kami mengoperasikan layanan kami (seperti hosting, analitik, dan dukungan pelanggan)</li>
                        <li><strong>Untuk Kepatuhan Hukum:</strong> Ketika diwajibkan oleh hukum atau untuk menanggapi proses hukum yang sah</li>
                        <li><strong>Untuk Perlindungan:</strong> Untuk melindungi hak, properti, atau keselamatan kami, pengguna kami, atau masyarakat</li>
                        <li><strong>Dengan Persetujuan Anda:</strong> Dengan izin eksplisit Anda untuk tujuan tertentu</li>
                    </ul>
                </div>

                <!-- Data Security -->
                <div class="privacy-section">
                    <h3>5. Keamanan Data</h3>
                    <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasi yang sesuai untuk melindungi data pribadi Anda:</p>
                    <ul>
                        <li>Enkripsi data selama transmisi (SSL/TLS)</li>
                        <li>Enkripsi data saat disimpan</li>
                        <li>Akses terbatas hanya untuk personel yang berwenang</li>
                        <li>Pemantauan keamanan 24/7</li>
                        <li>Backup data rutin dan rencana pemulihan bencana</li>
                    </ul>

                    <div class="info-box">
                        <p><i class="fas fa-shield-alt me-2"></i><strong>Keamanan Anda:</strong> Meskipun kami berusaha keras melindungi data Anda, tidak ada metode transmisi melalui internet atau penyimpanan elektronik yang 100% aman. Kami tidak dapat menjamin keamanan mutlak.</p>
                    </div>
                </div>

                <!-- Data Retention -->
                <div class="privacy-section">
                    <h3>6. Penyimpanan dan Retensi Data</h3>
                    <p>Kami menyimpan data pribadi Anda hanya selama diperlukan untuk tujuan yang dijelaskan dalam kebijakan ini, atau sesuai dengan persyaratan hukum.</p>
                    <ul>
                        <li><strong>Data akun:</strong> Disimpan selama akun Anda aktif dan hingga 30 hari setelah penutupan</li>
                        <li><strong>Data perjalanan:</strong> Disimpan sesuai dengan kebijakan retensi organisasi Anda</li>
                        <li><strong>Data log:</strong> Disimpan hingga 12 bulan untuk keperluan keamanan dan pemecahan masalah</li>
                    </ul>
                </div>

                <!-- Your Rights -->
                <div class="privacy-section">
                    <h3>7. Hak-Hak Anda</h3>
                    <p>Anda memiliki hak-hak berikut terkait data pribadi Anda:</p>

                    <div class="table-responsive">
                        <table class="privacy-table">
                            <thead>
                                <tr>
                                    <th>Hak</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Hak Akses</td>
                                    <td>Anda dapat meminta salinan data pribadi yang kami miliki tentang Anda</td>
                                </tr>
                                <tr>
                                    <td>Hak Perbaikan</td>
                                    <td>Anda dapat meminta koreksi data yang tidak akurat atau tidak lengkap</td>
                                </tr>
                                <tr>
                                    <td>Hak Penghapusan</td>
                                    <td>Anda dapat meminta penghapusan data pribadi Anda dalam kondisi tertentu</td>
                                </tr>
                                <tr>
                                    <td>Hak Pembatasan</td>
                                    <td>Anda dapat meminta pembatasan pemrosesan data Anda</td>
                                </tr>
                                <tr>
                                    <td>Hak Portabilitas</td>
                                    <td>Anda dapat meminta transfer data Anda ke organisasi lain</td>
                                </tr>
                                <tr>
                                    <td>Hak Keberatan</td>
                                    <td>Anda dapat menolak pemrosesan data Anda dalam kondisi tertentu</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-3">Untuk menggunakan hak-hak ini, silakan hubungi kami melalui informasi kontak di bawah ini.</p>
                </div>

                <!-- Cookies -->
                <div class="privacy-section">
                    <h3>8. Cookie dan Teknologi Pelacakan</h3>
                    <p>Kami menggunakan cookie dan teknologi pelacakan serupa untuk melacak aktivitas di layanan kami dan menyimpan informasi tertentu.</p>
                    <ul>
                        <li><strong>Cookie Esensial:</strong> Diperlukan untuk operasi dasar sistem</li>
                        <li><strong>Cookie Preferensi:</strong> Mengingat pengaturan dan preferensi Anda</li>
                        <li><strong>Cookie Analitik:</strong> Membantu kami memahami bagaimana pengguna berinteraksi dengan layanan</li>
                        <li><strong>Cookie Keamanan:</strong> Digunakan untuk tujuan keamanan</li>
                    </ul>
                    <p>Anda dapat menginstruksikan browser Anda untuk menolak semua cookie atau untuk menunjukkan ketika cookie dikirim. Namun, jika Anda tidak menerima cookie, beberapa bagian layanan kami mungkin tidak berfungsi dengan baik.</p>
                </div>

                <!-- Children's Privacy -->
                <div class="privacy-section">
                    <h3>9. Privasi Anak</h3>
                    <p>Layanan kami tidak ditujukan untuk siapa pun di bawah usia 13 tahun. Kami tidak dengan sengaja mengumpulkan informasi pribadi dari anak di bawah 13 tahun.</p>
                    <p>Jika Anda adalah orang tua atau wali dan Anda mengetahui bahwa anak Anda telah memberikan data pribadi kepada kami, silakan hubungi kami. Jika kami mengetahui bahwa kami telah mengumpulkan data pribadi dari anak di bawah 13 tahun tanpa verifikasi persetujuan orang tua, kami mengambil langkah-langkah untuk menghapus informasi tersebut dari server kami.</p>
                </div>

                <!-- Policy Changes -->
                <div class="privacy-section">
                    <h3>10. Perubahan Kebijakan Privasi</h3>
                    <p>Kami dapat memperbarui Kebijakan Privasi kami dari waktu ke waktu. Kami akan memberi tahu Anda tentang perubahan apa pun dengan memposting Kebijakan Privasi baru di halaman ini.</p>
                    <p>Kami akan memberi tahu Anda melalui email dan/atau pemberitahuan yang jelas di layanan kami, sebelum perubahan menjadi efektif dan memperbarui tanggal "terakhir diperbarui" di bagian atas Kebijakan Privasi ini.</p>
                    <p>Anda disarankan untuk meninjau Kebijakan Privasi ini secara berkala untuk perubahan apa pun. Perubahan pada kebijakan privasi ini efektif ketika diposting di halaman ini.</p>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="contact-privacy">
                <h3>Pertanyaan tentang Kebijakan Privasi?</h3>
                <p>Jika Anda memiliki pertanyaan tentang Kebijakan Privasi ini, atau ingin menggunakan hak privasi Anda, jangan ragu untuk menghubungi kami.</p>
                <div class="mt-4">
                    <a href="contact.php" class="contact-btn me-3">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                    <a href="help.php" class="contact-btn" style="background: var(--gray);">
                        <i class="fas fa-question-circle me-2"></i>Pusat Bantuan
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> <strong>Sistem Catatan Perjalanan</strong> | Semua hak dilindungi undang-undang</p>
                <p class="mt-2">
                    <a href="privacy.php" class="text-light me-3">Kebijakan Privasi</a> |
                    <a href="terms.php" class="text-light mx-3">Syarat Layanan</a> |
                    <a href="help.php" class="text-light ms-3">Pusat Bantuan</a>
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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

        // Auto-update year in footer
        document.addEventListener('DOMContentLoaded', function() {
            const yearElement = document.querySelector('footer p strong');
            if (yearElement) {
                const currentYear = new Date().getFullYear();
                yearElement.parentElement.innerHTML = `&copy; ${currentYear} <strong>Sistem Catatan Perjalanan</strong> | Semua hak dilindungi undang-undang`;
            }
        });
    </script>
</body>

</html>