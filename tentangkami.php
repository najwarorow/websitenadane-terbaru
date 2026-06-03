<?php
session_start();

// Menggunakan __DIR__ agar PHP mencari file koneksi.php di folder yang tepat
if (file_exists(__DIR__ . '/koneksi.php')) {
    include __DIR__ . '/koneksi.php';
} else {
    include 'koneksi.php'; 
}

// Cek status login
$is_logged_in = isset($_SESSION['id_user']); 
$foto_profil = 'images/profile.svg'; // Default icon jika belum login

if ($is_logged_in) {
    $id_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);
    
    // Fitur Deteksi Otomatis Nama Tabel (Supaya sinkron dengan katalog)
    $tabel_user = 'user'; 
    $cek_tabel = mysqli_query($koneksi, "SHOW TABLES LIKE 'user'");
    if (mysqli_num_rows($cek_tabel) == 0) {
        $cek_tabel_users = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
        if (mysqli_num_rows($cek_tabel_users) > 0) {
            $tabel_user = 'users';
        } else {
            $cek_tabel_pembeli = mysqli_query($koneksi, "SHOW TABLES LIKE 'pembeli'");
            if (mysqli_num_rows($cek_tabel_pembeli) > 0) {
                $tabel_user = 'pembeli';
            }
        }
    }
    
    // Ambil data user berdasarkan tabel yang terdeteksi
    $query = mysqli_query($koneksi, "SELECT * FROM $tabel_user WHERE id_user = '$id_user' LIMIT 1");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $data_user = mysqli_fetch_assoc($query);
        
        // Fleksibel: Cek kolom 'foto_profil', jika kosong cek kolom 'foto'
        $nama_file = '';
        if (!empty($data_user['foto_profil'])) {
            $nama_file = $data_user['foto_profil'];
        } elseif (!empty($data_user['foto'])) {
            $nama_file = $data_user['foto'];
        }
        
        if (!empty($nama_file)) {
            // Cek lokasi fisik file gambar profil dan tambahkan timestamp anti-cache
            if (file_exists('images/' . $nama_file)) {
                $foto_profil = 'images/' . $nama_file . '?v=' . time();
            } elseif (file_exists('uploads/' . $nama_file)) {
                $foto_profil = 'uploads/' . $nama_file . '?v=' . time();
            } else {
                $foto_profil = 'uploads/' . $nama_file . '?v=' . time(); 
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami - Nadane</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: #faf7f7;
    }

    /* === HEADER NAVIGASI FIXED & SINKRON (3 ZONA) === */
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
      font-weight: 500;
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

    .search-wrapper .search-input {
      width: 100%;
      border: none;
      outline: none; 
      font-size: 14px;
      background: transparent;
    }

    .search-wrapper .search-button {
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

    .search-wrapper .search-button img {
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

    .nav-icons img.profile-img {
      width: 32px; /* Disamakan ukurannya dengan halaman katalog */
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
      border: 1.5px solid #dbb13b;
    }

    .nav-icons .menu-icon {
      display: none; 
    }

    .main-container {
      width: 100%;
      padding: 40px 100px;
    }

    .banner-tentang-kami {
      width: 100%;
      min-height: 260px;
      background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('images/batikemas.png');
      background-size: cover;
      background-position: center;
      border-radius: 20px; 
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 40px;
      color: #ffffff;
      margin-bottom: 40px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.04);
    }

    .banner-content {
      max-width: 850px;
    }

    .banner-content h1 {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 14px;
    }

    .banner-content p {
      font-family: 'Roboto', sans-serif;
      font-size: 15px;
      line-height: 1.7;
      color: #f2f2f2;
    }

    .visi-misi-card {
      display: flex;
      align-items: center;
      background-color: white;
      border-radius: 20px;
      padding: 40px;
      width: 100%;
      gap: 45px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
      margin-bottom: 40px;
    }

    .content-left {
      flex: 1.2;
    }

    .content-left h2 {
      font-size: 32px;
      color: #9A3B3B;
      margin-bottom: 20px;
      font-weight: 700;
    }

    .content-left h3 {
      font-size: 18px;
      color: #1C0D0D;
      margin-top: 20px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .content-left p {
      font-family: 'Roboto', sans-serif;
      font-size: 15px;
      line-height: 1.7;
      color: #333333;
    }

    .misi-list {
      list-style: none;
      margin-top: 15px;
    }

    .misi-list li {
      font-family: 'Roboto', sans-serif;
      font-size: 15px;
      line-height: 1.7;
      color: #333333;
      margin-bottom: 12px;
      position: relative;
      padding-left: 25px;
    }

    .misi-list li::before {
      position: absolute;
      left: 0;
      color: #9A3B3B;
      font-weight: bold;
    }
    .misi-list li:nth-child(1)::before { content: "1."; }
    .misi-list li:nth-child(2)::before { content: "2."; }
    .misi-list li:nth-child(3)::before { content: "3."; }
    .misi-list li:nth-child(4)::before { content: "4."; }
    .misi-list li:nth-child(5)::before { content: "5."; }

    .image-wrapper-right {
      flex-shrink: 0;
      width: 320px;
      height: 320px;
      border-radius: 16px;
      overflow: hidden;
    }

    .image-wrapper-right img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .perjalanan-section {
      padding: 20px 0;
    }

    .perjalanan-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .perjalanan-header h2 {
      font-size: 32px;
      color: #9A3B3B;
      font-weight: 700;
      margin-bottom: 12px;
    }

    .perjalanan-header p {
      font-family: 'Roboto', sans-serif;
      font-size: 15px;
      color: #555555;
      max-width: 750px;
      margin: 0 auto;
      line-height: 1.6;
    }

    .timeline-wrapper {
      position: relative;
      max-width: 1000px;
      margin: 0 auto;
      padding: 20px 0;
    }

    .timeline-wrapper::before {
      content: "";
      position: absolute;
      width: 2px;
      background-color: #2C1414;
      top: 0;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
    }

    .timeline-row {
      position: relative;
      width: 50%;
      margin-bottom: 40px;
      display: flex;
    }

    .timeline-row.left {
      left: 0;
      justify-content: flex-end;
      padding-right: 45px;
    }

    .timeline-row.right {
      left: 50%;
      justify-content: flex-start;
      padding-left: 45px;
    }

    .timeline-box {
      background: #ffffff;
      border: 1.5px solid #2C1414;
      border-radius: 16px;
      padding: 25px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.02);
      max-width: 420px;
      text-align: left;
      transition: transform 0.3s ease;
    }

    .timeline-box:hover {
      transform: translateY(-4px);
    }

    .timeline-number {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      background-color: #9A3B3B;
      color: white;
      border-radius: 50%;
      font-weight: bold;
      font-size: 14px;
      margin-bottom: 15px;
    }

    .timeline-box h3 {
      font-size: 16px;
      color: #1C0D0D;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .timeline-box p {
      font-family: 'Roboto', sans-serif;
      font-size: 14px;
      color: #555555;
      line-height: 1.6;
    }

    footer.site-footer {
      padding: 60px 100px 30px;
      background-color: #832A2A; 
      color: #ffffff;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2.2fr 1fr 1fr 1fr;
      gap: 50px;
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
      letter-spacing: 0.5px;
    }

    .footer-col a {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      margin-bottom: 12px;
      transition: color 0.2s ease;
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
      color: rgba(255, 255, 255, 0.8);
    }

    .footer-bottom a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .footer-bottom a:hover {
      color: #ffffff;
    }

    .footer-bottom .divider {
      color: rgba(255, 255, 255, 0.4);
    }

    @media (max-width: 1024px) {
      .search-wrapper { width: 200px; }
      .nav-menu { padding: 0 10px; }
      .nav-menu ul { gap: 20px; }
      .main-container { padding-left: 40px; padding-right: 40px; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 992px) {
      header { padding: 15px 20px; }
      .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; margin: 0; padding: 0; }
      .nav-menu.active { display: block; }
      .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; justify-content: flex-start; }
      .header-right-zone { flex-grow: 1; justify-content: flex-end; }
      .search-wrapper { max-width: 250px; margin: 0; }
      .nav-icons .menu-icon { display: block; }
      .main-container { padding: 20px; }
      .visi-misi-card { flex-direction: column; text-align: center; padding: 30px 20px; }
      .image-wrapper-right { width: 200px; height: 200px; margin: 0 auto; }
      .timeline-wrapper::before { left: 20px; }
      .timeline-row { width: 100%; left: 0 !important; padding-left: 45px !important; justify-content: flex-start !important; }
      footer.site-footer { padding: 40px 20px 20px; }
      .footer-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <a href="homepage.php">
        <img src="images/NADANE.png" alt="Logo NADANE" />
      </a>
    </div>
    
    <nav class="nav-menu">
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="katalog.php">Katalog</a></li>
        <li><a href="DaftarSemuaArtikel.php">Artikel Budaya</a></li>
        <li><a href="tentangkami.php" class="active">Tentang Kami</a></li>
        <li><a href="bantuan.php">Bantuan</a></li>
      </ul>
    </nav>

    <div class="header-right-zone">
      <form action="katalog.php" method="GET" class="search-wrapper" role="search">
        <input type="search" class="search-input" placeholder="Cari produk..." name="search" autocomplete="off" required />
        <button type="submit" class="search-button" aria-label="Cari">
          <img src="images/search.svg" alt="Icon pencarian" />
        </button>
      </form>

      <div class="nav-icons">
        <a href="<?= $is_logged_in ? 'keranjang.php' : 'login.php'; ?>" class="icon-link">
          <img src="images/keranjang.svg" alt="Keranjang" />
        </a>
        
        <a href="<?= $is_logged_in ? 'dashboardProfilUser.php' : 'login.php'; ?>" class="icon-link">
          <img src="<?= $foto_profil; ?>" alt="Profil" class="profile-img" />
        </a>
        
        <img src="images/hamburger.svg" alt="Menu" class="menu-icon" />
      </div>
    </div>
  </header>

  <div class="main-container">
    <section class="banner-tentang-kami">
      <div class="banner-content">
        <h1>Melestarikan Kekayaan Budaya Indonesia</h1>
        <p>Nadané hadir dengan tujuan untuk mengenalkan pakaian adat Nusantara kepada seluruh masyarakat dari segi keindahan, asal daerah, serta asal usulnya. Dengan adanya Nadané, mari selami kekayaan budaya Indonesia dan rasakan kebanggaan mengenakan warisan leluhur.</p>
      </div>
    </section>

    <section class="visi-misi-section">
      <div class="visi-misi-card">
        <div class="content-left">
          <h2>Visi & Misi</h2>
          <h3>Visi Kami</h3>
          <p>Menjadi pusat katalog digital pakaian adat Nusantara yang melestarikan budaya, memberdayakan penjual lokal, dan memudahkan masyarakat dalam mengenal serta memiliki busana tradisional Indonesia.</p>
          
          <h3>Misi Kami</h3>
          <ul class="misi-list">
            <li>Melestarikan budaya dengan menyajikan informasi, artikel, dan katalog pakaian adat dari berbagai daerah di Indonesia.</li>
            <li>Memberdayakan penjual lokal melalui platform digital yang memudahkan promosi dan perluasan pasar.</li>
            <li>Mempermudah pengguna menemukan, mempelajari, dan membeli pakaian adat secara praktis dan terpercaya.</li>
            <li>Menghadirkan pengalaman digital yang ramah dengan desain modern, navigasi mudah, serta fitur interaktif seperti ulasan, rating, dan keranjang.</li>
            <li>Menghubungkan generasi muda dengan warisan budaya, agar pakaian adat tetap relevan dan dicintai sepanjang masa.</li>
          </ul>
        </div>
        <div class="image-wrapper-right">
          <img src="images/timnadane.svg" alt="Ilustrasi Tim Nadane">
        </div>
      </div>
    </section>

    <section class="perjalanan-section">
      <div class="perjalanan-header">
        <h2>Perjalanan Kami</h2>
        <p>Sejak diluncurkan kami telah mencapai beberapa tonggak penting dalam perjalanan kami untuk melestarikan dan mempromosikan budaya Nusantara.</p>
      </div>

      <div class="timeline-wrapper">
        <div class="timeline-row left">
          <div class="timeline-box">
            <div class="timeline-number">1</div>
            <h3>Penemuan & Kolaborasi</h3>
            <p>Kami mendalami komunitas untuk memahami acara dan tradisi unik mereka secara mendalam, memastikan pendekatan kami peka budaya dan penuh hormat.</p>
          </div>
        </div>

        <div class="timeline-row right">
          <div class="timeline-box">
            <div class="timeline-number">2</div>
            <h3>Perencanaan Acara</h3>
            <p>Tim ahli kami dengan cermat merencanakan setiap detail, mulai dari perizinan hingga nuansa budaya, memastikan pengalaman yang lancar dan memperkaya.</p>
          </div>
        </div>

        <div class="timeline-row left">
          <div class="timeline-box">
            <div class="timeline-number">3</div>
            <h3>Pelaksanaan & Koordinasi</h3>
            <p>Kami mengelola semua aspek acara secara ahli, memastikan pelaksanaan yang lancar dan pengalaman yang penuh hormat dan mendalam bagi semua peserta.</p>
          </div>
        </div>

        <div class="timeline-row right">
          <div class="timeline-box">
            <div class="timeline-number">4</div>
            <h3>Perayaan & Refleksi</h3>
            <p>Kami merayakan kesuksesan setiap acara, merefleksikan dampak budayanya, dan mengumpulkan umpan balik untuk terus meningkatkan penawaran kami.</p>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="site-footer" role="contentinfo">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="footer-logo"><img src="images/NADANE.png" alt="Logo Nadane"></div>
        <small>Nadane hadir untuk melestarikan keindahan pakaian adat Nusantara. Dengan katalog online and media edukasi, kami mengajak Anda mengenal dan mencintai warisan budaya Indonesia.</small>
      </div>
      <div class="footer-col">
        <h6>Navigasi Cepat</h6>
        <a href="index.php">Beranda</a>
        <a href="katalog.php?focus=search">Pencarian</a>
        <a href="katalog.php">Katalog produk</a>
        <a href="register.php">Bergabung</a>
        <a href="tentangkami.php">Tentang kami</a>
        <a href="daftarpenjual1.html">Jadi penjual</a>
        <a href="bantuan.php">Bantuan</a>
      </div>
      <div class="footer-col">
        <h6>Ikuti Kami</h6>
        <a href="https://wa.me/081234839603" target="_blank"><i class="fa-brands fa-whatsapp" style="color: #25D366; font-size: 18px;"></i> WhatsApp</a>
        <a href="https://t.me/nadane" target="_blank"><i class="fa-brands fa-telegram" style="color: #26A5E4; font-size: 18px;"></i> Telegram</a>
        <a href="https://www.instagram.com/nmiyung" target="_blank"><i class="fa-brands fa-instagram" style="color: #E1306C; font-size: 18px;"></i> Instagram</a>
        <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook" style="color: #1877F2; font-size: 18px;"></i> Facebook</a>
      </div>
      <div class="footer-col">
        <h6>Kontak</h6>
        <a href="tel:+6281234623303"><i class="fa-solid fa-phone" style="color: #FAF7F7; font-size: 14px;"></i> +6281234623303</a>
        <a href="mailto:nadane@gmail.com"><i class="fa-solid fa-envelope" style="color: #FAF7F7; font-size: 14px;"></i> nadane@gmail.com</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 Nadane. All rights reserved.</span>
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