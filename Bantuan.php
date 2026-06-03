<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

$is_logged_in = isset($_SESSION['id_user']);
$foto_user = 'profile.svg'; 

if ($is_logged_in) {
    $id_user = $_SESSION['id_user'];
    $query_user = mysqli_query($koneksi, "SELECT foto_profil FROM users WHERE id_user = '$id_user'");
    if ($data_user = mysqli_fetch_assoc($query_user)) {
        if (!empty($data_user['foto_profil']) && file_exists("images/" . $data_user['foto_profil'])) {
            $foto_user = $data_user['foto_profil'];
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kirim_kontak'])) {
    $nama  = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $pesan = mysqli_real_escape_string($koneksi, trim($_POST['pesan']));

    $query = "INSERT INTO pesan_bantuan (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        echo "<script>
                alert('Pesan Anda berhasil dikirim! Terima kasih.');
                window.location.href='bantuan.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Gagal mengirim pesan, silakan coba lagi. Kesalahan: " . mysqli_error($koneksi) . "');
                window.location.href='bantuan.php';
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Bantuan - Nadane</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        /* ==========================================================================
           1. RESET & GLOBAL STYLES
           ========================================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #F9FAFB; 
            color: #1C0D0D;
        }

        img {
            cursor: pointer;
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* ==========================================================================
           2. HEADER & NAVBAR STYLES (Sesuai dengan dashboardProfilUser)
           ========================================================================== */
        header { 
            background: #ffffff; 
            width: 100%; 
            padding: 20px 40px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); 
        }
        .logo { 
            display: flex; 
            align-items: center; 
            flex-shrink: 0; 
        }
        .logo img { 
            width: 140px; 
            height: auto; 
        }
        .nav-menu { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            flex-grow: 1; 
            padding: 0 30px; 
        }
        .nav-menu ul { 
            list-style: none; 
            display: flex; 
            gap: 30px; 
            margin: 0; 
            padding: 0; 
        }
        .nav-menu ul li { 
            white-space: nowrap; 
        }
        .nav-menu ul li a { 
            color: #424e60; 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 15px; 
            transition: color 0.2s ease; 
        }
        .nav-menu ul li a.active { 
            font-weight: 700; 
            color: #2C1414; 
        }
        
        .header-right-zone { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
            flex-shrink: 0; 
        }
        .search-wrapper { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            width: 260px; 
            height: 42px; 
            background-color: #f7f9fa; 
            border: 1.5px solid #a0aab5; 
            border-radius: 21px; 
            padding: 0 4px 0 16px; 
            transition: border-color 0.3s ease, box-shadow 0.3s ease; 
        }
        .search-wrapper:focus-within { 
            border-color: #dbb13b; 
            box-shadow: 0 0 8px rgba(219, 177, 59, 0.2); 
        }
        .search-input { 
            width: 100%; 
            border: none; 
            outline: none; 
            font-size: 14px; 
            background: transparent; 
        }
        .search-button { 
            border: none; 
            background-color: #dbb13b; 
            width: 32px; 
            height: 32px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            cursor: pointer; 
            flex-shrink: 0; 
        }
        .search-button img { 
            width: 14px; 
            height: 14px; 
            filter: brightness(0) invert(1); 
        }
        .nav-icons { 
            display: flex; 
            align-items: center; 
            gap: 18px; 
            flex-shrink: 0; 
        }
        .nav-icons .icon-link { 
            display: flex; 
            align-items: center; 
        }
        .nav-icons img { 
            width: 24px; 
            height: 24px; 
        }
        .nav-icons img.profile-icon { 
            width: 32px; 
            height: 32px; 
            border-radius: 50%; 
            object-fit: cover; 
            display: block; 
        }
        .nav-icons .menu-icon { 
            display: none; 
        }

        /* ==========================================================================
           3. HERO & CARDS BANTUAN
           ========================================================================== */
        .hero {
            background-color: transparent; 
            padding: 40px 0;
            text-align: center;
            margin-bottom: 30px;
        }

        .hero h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #9a3b3b;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1C0D0D;
        }

        .hero p {
            font-size: 0.95rem;
            color: #555555;
            max-width: 650px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .hero h1.sub-title {
            font-size: 1.8rem;
            margin-top: 30px;
        }

        .cards {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 30px;
        }

        .card {
            background-color: #fff;
            border-radius: 12px;
            padding: 24px;
            width: 280px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            text-align: center;
            border: 1px solid #E5D1D1;
            transition: all 0.25s ease;
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12); 
            transform: translateY(-4px);
        }

        .card img {
            width: 44px;
            height: 44px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #9a3b3b;
            font-weight: 600;
        }

        .card p {
            font-size: 13.5px;
            color: #555555;
            line-height: 1.6;
        }

        /* ==========================================================================
           4. FAQ SECTION
           ========================================================================== */
        .faq-section {
            text-align: center;
            padding: 40px 0;
        }

        .faq-section h2 {
            font-size: 22px;
            color: #1C0D0D;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .faq-section p {
            font-size: 14px;
            color: #666666;
            margin-bottom: 30px;
        }

        .faq-container {
            max-width: 750px;
            margin: auto;
        }

        .faq-item {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 16px;
            text-align: left;
            transition: all 0.3s ease;
        }

        .faq-item summary {
            font-weight: 600;
            color: #1c0d0d;
            font-size: 15px;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-arrow {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-left: 2px solid #555;
            border-bottom: 2px solid #555;
            transform: rotate(-45deg);
            transition: transform 0.3s ease;
        }

        .faq-item[open] .faq-arrow {
            transform: rotate(135deg);
        }

        .faq-item p {
            margin-top: 12px;
            margin-bottom: 0;
            font-size: 13.5px;
            color: #555555;
            line-height: 1.6;
        }

        /* ==========================================================================
           5. CONTACT SECTION
           ========================================================================== */
        .contact-wrapper {
            max-width: 1100px;
            margin: 40px auto 20px;
            display: flex;
            gap: 50px;
            justify-content: center;
            align-items: flex-start;
        }

        .contact-info {
            flex: 1;
            max-width: 380px;
        }

        .contact-info h2 {
            font-weight: 700;
            font-size: 24px;
            color: #9a3b3b;
            margin-bottom: 12px;
        }

        .contact-info p {
            font-size: 14px;
            color: #555555;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .contact-cards {
            display: flex;
            gap: 20px;
        }

        .contact-card {
            background: white;
            flex: 1;
            height: 140px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            border: 1px solid #e2dede;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 15px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .contact-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        .contact-card img {
            width: 36px;
            height: 36px;
            margin-bottom: 12px;
        }

        .contact-card .title {
            font-weight: 600;
            font-size: 14px;
            color: #1C0D0D;
            margin-bottom: 5px;
        }

        .contact-card .info {
            font-size: 12px;
            color: #666666;
            word-break: break-all;
        }

        .contact-form {
            flex: 1.2;
            max-width: 520px;
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 6px 22px rgba(154, 59, 59, 0.06);
            border: 1px solid #E5D1D1;
        }

        .contact-form h3 {
            font-weight: 700;
            font-size: 20px;
            color: #9a3b3b;
            margin-bottom: 25px;
        }

        .contact-form form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .contact-form label {
            font-weight: 500;
            font-size: 13.5px;
            color: #1C0D0D;
            margin-bottom: -10px;
        }

        .contact-form input,
        .contact-form textarea {
            border: 1.5px solid #d9d9d9;
            border-radius: 10px;
            background-color: #F9FAFB;
            padding: 12px 15px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: #9a3b3b;
        }

        .contact-form textarea {
            min-height: 110px;
            resize: none;
        }

        .contact-form button {
            background: linear-gradient(90deg, #9a3b3b 0%, #7a2e2e 100%);
            border: none;
            padding: 13px;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: opacity 0.2s;
            width: 100%;
            margin-top: 10px;
        }

        .contact-form button:hover {
            opacity: 0.9;
        }

        /* ==========================================================================
           6. GLOBAL FOOTER
           ========================================================================== */
        footer.site-footer {
            margin-top: 80px;
            padding: 60px 100px 30px;
            background-color: #832A2A; 
            color: #ffffff;
        }

        .footer-grid { 
            display: grid; 
            grid-template-columns: 2.2fr 1fr 1fr 1fr; 
            gap: 50px; 
            text-align: left;
        }

        .footer-logo img { 
            width: 140px; 
            height: auto; 
            margin-bottom: 15px; 
        }

        .footer-col small { 
            display: block;
            font-size: 13px; 
            color: rgba(255, 255, 255, 0.85); 
            line-height: 1.6; 
        }

        .footer-col h6 { 
            margin-bottom: 20px; 
            font-size: 16px; 
            font-weight: 600; 
            color: #ffffff; 
        }

        .footer-col a { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            font-size: 14px; 
            color: rgba(255, 255, 255, 0.9); 
            text-decoration: none; 
            margin-bottom: 12px; 
        }

        .footer-col a:hover { 
            color: #ffb8b8; 
        }

        .footer-bottom { 
            margin-top: 50px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.3);
            padding-top: 25px;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            gap: 15px; 
            font-size: 13px; 
        }

        .footer-bottom a { 
            color: #fff; 
            text-decoration: none; 
        }

        .footer-bottom .divider { 
            color: rgba(255, 255, 255, 0.5); 
        }

        /* ==========================================================================
           7. RESPONSIVE MEDIA QUERIES
           ========================================================================== */
        @media (max-width: 992px) {
            header { padding: 15px 20px; }
            .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; margin: 0; padding: 0; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; }
            .header-right-zone { flex-grow: 1; justify-content: flex-end; }
            .search-wrapper { max-width: 250px; margin: 0; }
            .nav-icons .menu-icon { display: block; }
            .contact-wrapper { flex-direction: column; gap: 40px; align-items: center; }
            .contact-info, .contact-form { max-width: 100%; width: 100%; }
            footer.site-footer { padding: 40px 20px 20px; }
            .footer-grid { grid-template-columns: 1fr; gap: 30px; }
        }

        @media (max-width: 600px) {
            .footer-bottom { flex-direction: column; gap: 10px; text-align: center; }
            .footer-bottom .divider { display: none; }
            .contact-cards { flex-direction: column; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <a href="homepage.php"><img src="images/NADANE.png" alt="Logo NADANE" /></a>
        </div>
        
        <nav class="nav-menu">
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="katalog.php">Katalog</a></li>
                <li><a href="DaftarSemuaArtikel.php">Artikel Budaya</a></li>
                <li><a href="tentangkami.php">Tentang Kami</a></li>
                <li><a href="bantuan.php" class="active">Bantuan</a></li>
            </ul>
        </nav>
        
        <div class="header-right-zone">
            <form class="search-wrapper" method="GET" action="katalog.php" role="search">
                <input type="search" class="search-input" placeholder="Cari produk..." name="search" autocomplete="off" required />
                <button type="submit" class="search-button" aria-label="Cari">
                    <img src="images/search.svg" alt="Icon pencarian" />
                </button>
            </form>
            
            <div class="nav-icons">
                <a href="<?php echo $is_logged_in ? 'keranjang.php' : 'loginuser.php'; ?>" class="icon-link">
                    <img src="images/keranjang.svg" alt="Keranjang" />
                </a>
                
                <a href="<?php echo $is_logged_in ? 'dashboardProfilUser.php' : 'loginuser.php'; ?>" class="icon-link">
                    <?php if ($is_logged_in): ?>
                        <img src="images/<?php echo $foto_user; ?>" alt="Profil" class="profile-icon" />
                    <?php else: ?>
                        <img src="images/profile.svg" alt="Profil" class="profile-icon" />
                    <?php endif; ?>
                </a>
                
                <img src="images/hamburger.svg" alt="Menu" class="menu-icon" />
            </div>
        </div>
    </header>

    <div class="main-container">
        
        <div class="hero">
            <h2>Pusat Bantuan</h2>
            <h1>Butuh Bantuan? Kami Siap Membantu</h1>
            <p>Temukan jawaban atas pertanyaan Anda, pelajari cara menggunakan situs kami, atau hubungi kami untuk bantuan lebih lanjut.</p>
            
            <h1 class="sub-title">Cara Menggunakan Website</h1>
            <p>Langkah-langkah mudah untuk menjelajahi katalog, berinteraksi dengan penjual, dan menemukan produk favorit Anda.</p>

            <div class="cards">
                <div class="card">
                    <img src="images/keranjang.svg" alt="Keranjang">
                    <h3>Gunakan Keranjang</h3>
                    <p>Gunakan keranjang belanja untuk menyimpan produk yang ingin Anda beli sebelum melakukan pemesanan.</p>
                </div>
                <div class="card">
                    <img src="images/telepon.svg" alt="Chat">
                    <h3>Hubungi Penjual</h3>
                    <p>Hubungi penjual langsung untuk membeli dan mendukung pelestarian budaya Nusantara.</p>
                </div>
                <div class="card">
                    <img src="images/search.svg" alt="Pencarian">
                    <h3>Gunakan Pencarian</h3>
                    <p>Gunakan fitur pencarian untuk menemukan produk atau penjual yang Anda cari dengan cepat.</p>
                </div>
            </div>
        </div>

        <div class="faq-section">
            <h2>Pertanyaan Yang Sering Diajukan (FAQ)</h2>
            <p>Pertanyaan populer yang sering ditanyakan pengguna kami. Jika Anda tidak menemukan jawaban yang dicari, silakan hubungi kami melalui WhatsApp atau email.</p>

            <div class="faq-container">
                <details class="faq-item">
                    <summary>
                        Bagaimana cara menghubungi penjual?
                        <span class="faq-arrow"></span>
                    </summary>
                    <p>Anda bisa menghubungi penjual melalui tombol “Hubungi Penjual” di halaman produk atau melalui WhatsApp yang tersedia.</p>
                </details>

                <details class="faq-item">
                    <summary>
                        Apakah produk bisa dikirim ke luar kota?
                        <span class="faq-arrow"></span>
                    </summary>
                    <p>Ya, sebagian besar penjual menyediakan pengiriman ke luar kota. Pastikan untuk mengecek detail pengiriman di halaman produk.</p>
                </details>

                <details class="faq-item">
                    <summary>
                        Bagaimana cara menjadi penjual produk?
                        <span class="faq-arrow"></span>
                    </summary>
                    <p>Anda bisa mendaftar sebagai penjual dengan klik tombol “Gabung” di pojok kanan atas dan mengikuti langkah-langkah pendaftaran.</p>
                </details>
            </div>
        </div>

        <section class="contact-wrapper" aria-label="Contact Us Section">
            <div class="contact-info">
                <h2>Hubungi Kami</h2>
                <p>Punya pertanyaan lain atau butuh bantuan lebih spesifik? Tim kami siap membantu Anda.</p>

                <div class="contact-cards">
                    <div class="contact-card">
                        <img src="images/wa.svg" alt="Whatsapp Icon" />
                        <div class="title">WhatsApp</div>
                        <div class="info">+6281330942660</div>
                    </div>
                    <div class="contact-card">
                        <img src="images/emotEmail.svg" alt="Email Icon" />
                        <div class="title">Email</div>
                        <div class="info">nadane@gmail.com</div>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h3>Kirim Pesan</h3>
                <form action="bantuan.php" method="POST">
                    <label for="name">Nama Lengkap Anda</label>
                    <input type="text" id="name" name="nama" required />

                    <label for="email">Email Anda</label>
                    <input type="email" id="email" name="email" required />

                    <label for="message">Pesan</label>
                    <textarea id="message" name="pesan" required></textarea>

                    <button type="submit" name="kirim_kontak">Kirim Pesan</button>
                </form>
            </div>
        </section>

    </div>

    <footer class="site-footer" role="contentinfo" aria-label="Footer">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-logo"><img src="images/NADANE.png" alt="Logo Nadane"></div>
                <small>Nadane hadir untuk melestarikan keindahan pakaian adat Nusantara. Dengan katalog online dan media edukasi, kami mengajak Anda mengenal dan mencintai warisan budaya Indonesia.</small>
            </div>
            
            <div class="footer-col">
                <h6>Navigasi Cepat</h6>
                <a href="index.php">Beranda</a>
                <a href="katalog.php?focus=search">Pencarian</a>
                <a href="katalog.php">Katalog produk</a>
                <a href="register.php">Bergabung</a>
                <a href="tentangkami.php">Tentang kami</a>
                <a href="daftarpenjual1.php">Jadi penjual</a>
                <a href="bantuan.php">Bantuan</a>
            </div>
            
            <div class="footer-col">
                <h6>Ikuti Kami</h6>
                <a href="https://wa.me/081234839603" target="_blank"><i class="fa-brands fa-whatsapp" style="color: #25D366; font-size: 18px;"></i> WhatsApp</a>
                <a href="http://t.me/Najwarorowidari24RPLC" target="_blank"><i class="fa-brands fa-telegram" style="color: #26A5E4; font-size: 18px;"></i> Telegram</a>
                <a href="https://www.instagram.com/nmiyung" target="_blank"><i class="fa-brands fa-instagram" style="color: #E1306C; font-size: 18px;"></i> Instagram</a>
                <a href="https://www.facebook.com/najwarorowidari" target="_blank"><i class="fa-brands fa-facebook" style="color: #1877F2; font-size: 18px;"></i> Facebook</a>
            </div>
            
            <div class="footer-col">
                <h6>Kontak</h6>
                <a href="tel:+6281234623303"><i class="fa-solid fa-phone" style="color: #FAF7F7; font-size: 14px;"></i> +6281234623303</a>
                <a href="mailto:nadane@gmail.com"><i class="fa-solid fa-envelope" style="color: #FAF7F7; font-size: 14px;"></i> nadane@gmail.com</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© 2025 Nadane. All rights reserved.</span>
            <span class="divider">|</span>
            <a href="syarat-ketentuan.php">Syarat &amp; Ketentuan</a>
            <span class="divider">|</span>
            <a href="kebijakan-privasi.php">Kebijakan Privasi</a>
        </div>
    </footer>

    <script>
        const menuIcon = document.querySelector('.menu-icon');
        const navMenu = document.querySelector('.nav-menu');

        if (menuIcon && navMenu) {
            menuIcon.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });
        }
    </script>
</body>
</html>