<?php
// 1. HUBUNGKAN KE KONEKSI DATABASE
include 'koneksi.php';

// Tambahan: Inisialisasi session jika di header baru memerlukan variabel $is_logged_in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['id_user']); 

// 2. AMBIL DATA DARI TABEL PAKAIAN_ADAT
// Mengambil semua produk terbaru
$query = "SELECT * FROM pakaian_adat ORDER BY id_pakaian DESC"; 
$result = mysqli_query($koneksi, $query);

// Tampung data dari database ke dalam array $produk_list
$produk_list = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $produk_list[] = $row;
    }
}

// Menghitung jumlah total produk yang berhasil diambil
$jumlah_produk = count($produk_list);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk Lainnya - Nadane</title>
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
      justify-content: space-between; /* Membagi merata zona kiri, tengah, dan kanan */
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    /* ZONA 1: LOGO (KIRI) */
    .logo {
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }

    .logo img {
      width: 140px; 
      height: auto;
    }

    /* ZONA 2: MENU UTAMA (TENGAH) */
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

    /* ZONA 3: SEARCH & ICONS DIBUNDEL (KANAN) */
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

    .nav-icons .menu-icon {
      display: none; 
    }

    /* ===== HERO BANNER ===== */
    .hero-banner {
      background: linear-gradient(rgba(28, 13, 13, 0.78), rgba(15, 5, 5, 0.88)), url('images/bannerartikelbudaya.jpg');
      background-size: cover;
      background-position: center 30%;
      background-repeat: no-repeat;
      padding: 85px 20px; 
      text-align: center;
      position: relative;
    }

    .hero-banner h1 {
      font-family: 'Poppins', sans-serif;
      font-size: 2.6rem;
      font-weight: 700; 
      color: #ffffff;
      margin-bottom: 14px;
      letter-spacing: 0.5px;
    }

    .hero-banner p {
      font-family: 'Poppins', sans-serif;
      font-size: 1.05rem;
      font-weight: 400;
      color: rgba(255, 255, 255, 0.85);
      max-width: 680px;
      margin: 0 auto 28px;
      line-height: 1.6;
    }

    .breadcrumb {
      display: flex;
      justify-content: center;
      gap: 8px;
      font-size: 0.9rem;
      position: relative;
    }

    .breadcrumb a {
      color: #DEAC3A;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.2s;
    }

    .breadcrumb a:hover {
      color: #ffca43;
      text-decoration: underline;
    }

    /* ===== FILTER BAR ===== */
    .filter-bar {
      max-width: 1160px;
      margin: 32px auto 0;
      padding: 0 20px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
    }

    .filter-label {
      font-size: 0.85rem;
      color: #555;
      font-weight: 500;
      margin-right: 4px;
    }

    .filter-btn {
      padding: 6px 16px;
      border: 1.5px solid #ddd;
      border-radius: 20px;
      background: #fff;
      font-family: 'Poppins', sans-serif;
      font-size: 0.82rem;
      cursor: pointer;
      color: #444;
      transition: all 0.2s ease;
    }

    .filter-btn:hover,
    .filter-btn.active {
      border-color: #9A3B3B;
      background: #9A3B3B;
      color: #fff;
    }

    /* ===== PRODUK GRID ===== */
    .produk-section {
      max-width: 1160px;
      margin: 32px auto 0;
      padding: 0 20px 60px;
    }

    .section-title {
      font-family: 'Poppins', sans-serif;
      font-size: 1.3rem;
      font-weight: 600;
      color: #1C0D0D;
      margin-bottom: 24px;
      padding-bottom: 10px;
      border-bottom: 2px solid #f0e8e8;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-title span {
      font-size: 0.8rem;
      font-weight: 400;
      color: #999;
    }

    .produk-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }

    .produk-item {
      cursor: pointer;
      transition: transform 0.2s ease;
    }

    .produk-item:hover {
      transform: translateY(-4px);
    }

    .produk-item .thumb-wrapper {
      position: relative;
      border-radius: 16px; 
      overflow: hidden;
      margin-bottom: 12px;
      background: #f5f0f0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
      transition: box-shadow 0.3s ease;
    }

    .produk-item:hover .thumb-wrapper {
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); 
    }

    .produk-item .thumb-wrapper::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 40%; 
      background: linear-gradient(to top, rgba(0, 0, 0, 0.4) 0%, transparent 100%);
      pointer-events: none;
      z-index: 1;
    }

    .produk-item img {
      width: 100%;
      height: 220px;
      object-fit: cover; 
      object-position: center; 
      display: block;
      border-radius: 16px; 
      transition: transform 0.3s ease;
    }

    .produk-item:hover img {
      transform: scale(1.04);
    }

    .badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: #9A3B3B;
      color: #fff;
      font-size: 0.7rem;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      z-index: 2;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); 
    }

    .badge.baru {
      background: #DEAC3A;
      color: #1C0D0D;
    }

    .badge.terlaris {
      background: #9A3B3B;
    }

    .produk-item h4 {
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      font-size: 0.95rem;
      margin: 0 0 4px;
      color: #1C0D0D;
    }

    .produk-item .pengunjung {
      font-size: 0.8rem;
      color: #944F4F;
      margin-bottom: 4px;
    }

    .produk-item .rating {
      font-size: 0.82rem;
      color: #444;
      margin-bottom: 6px;
    }

    .harga {
      font-family: 'Roboto', sans-serif;
      color: #FF5900;
      font-size: 0.95rem;
      font-weight: 500;
    }

    /* ===== KEMBALI BUTTON ===== */
    .kembali-wrapper {
      max-width: 1160px;
      margin: 0 auto;
      padding: 0 20px 20px;
    }

    .kembali-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.9rem;
      color: #9A3B3B;
      text-decoration: none;
      font-weight: 500;
      transition: gap 0.2s ease;
    }

    .kembali-btn:hover {
      gap: 12px;
    }

    /* ===== FOOTER ===== */
    footer.site-footer {
      margin-top: 40px;
      padding: 40px 100px 20px;
      background: #832A2A;
      border-top: 1px solid rgba(16, 24, 40, 0.05);
      color: #fff;
      font-family: "Poppins", sans-serif;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 40px;
      align-items: start;
    }

    .footer-logo img {
      width: 150px;
      height: auto;
      margin-bottom: 12px;
    }

    .footer-col small {
      display: block;
      font-size: 11px;
      color: #fff;
      line-height: 1.6;
    }

    .footer-col h6 {
      margin-bottom: 14px;
      font-size: 15px;
      font-weight: 600;
      color: #fff;
    }

    .footer-col a {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      color: #FAF7F7;
      text-decoration: none;
      margin-bottom: 8px;
      transition: 0.2s ease;
    }

    .footer-col a:hover {
      color: #FF9F03;
    }

    .footer-bottom {
      margin-top: 32px;
      border-top: 1px solid rgba(16, 24, 40, 0.1);
      padding-top: 16px;
      text-align: center;
      font-size: 13px;
      color: #FAF7F7;
    }

    .footer-bottom a { color: #76C3FF; }

    /* --- MEDIA QUERIES RESPONSIVE (DIPADUKAN) --- */
    @media (max-width: 1024px) {
      .search-wrapper { width: 200px; }
      .nav-menu { padding: 0 10px; }
      .nav-menu ul { gap: 20px; }
      .produk-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 992px) {
      header { padding: 15px 20px; }
      .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; margin: 0; padding: 0; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
      .nav-menu.active { display: block; }
      .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; justify-content: flex-start; }
      .header-right-zone { flex-grow: 1; justify-content: flex-end; }
      .search-wrapper { max-width: 250px; margin: 0; }
      .nav-icons .menu-icon { display: block; }
      .logo img { width: 110px; }
    }

    @media (min-width: 601px) and (max-width: 1024px) {
      .produk-item img { height: auto; }
      .hero-banner h1 { font-size: 2rem; }
    }

    @media (max-width: 600px) {
      .produk-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
      .produk-item img { height: 160px; }
      .hero-banner h1 { font-size: 1.7rem; }
      .hero-banner { padding: 50px 20px; }
      .footer-grid { grid-template-columns: 1fr; }
      footer.site-footer { padding: 30px 40px; }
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
        <li><a href="katalog.php" class="active">Katalog</a></li>
        <li><a href="artikel.php">Artikel Budaya</a></li>
        <li><a href="tentangkami.php">Tentang Kami</a></li>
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
          <img src="images/profile.svg" alt="Profil" />
        </a>
        <img src="images/hamburger.svg" alt="Menu" class="menu-icon" />
      </div>
    </div>
  </header>

  <script>
    const currentUrl = window.location.href;
    const navLinks = document.querySelectorAll('.nav-menu ul li a');

    navLinks.forEach(link => {
      if (currentUrl.endsWith(link.getAttribute('href'))) {
        navLinks.forEach(item => item.classList.remove('active'));
        link.classList.add('active');
      }
    });

    const menuIcon = document.querySelector('.menu-icon');
    const navMenu = document.querySelector('.nav-menu');

    if (menuIcon && navMenu) {
      menuIcon.addEventListener('click', () => {
        navMenu.classList.toggle('active');
      });
    }
  </script>

  <section class="hero-banner">
    <h1>Koleksi Lengkap Pakaian Adat</h1>
    <p>Temukan ragam pakaian tradisional Nusantara dari berbagai daerah di Indonesia</p>
    <div class="breadcrumb">
      <a href="Katalog.html">← Kembali ke Katalog</a>
    </div>
  </section>

  <div class="filter-bar">
    <span class="filter-label">Filter:</span>
    <button class="filter-btn active">Semua</button>
    <button class="filter-btn">Kebaya</button>
    <button class="filter-btn">Batik</button>
    <button class="filter-btn">Beskap</button>
    <button class="filter-btn">Songket</button>
    <button class="filter-btn">Ulos</button>
    <button class="filter-btn">Baju Bodo</button>
  </div>

  <section class="produk-section">
    <div class="section-title">Koleksi Terbaru <span><?php echo $jumlah_produk; ?> produk</span></div>
    <div class="produk-grid">

      <?php if ($jumlah_produk > 0): ?>
        <?php foreach ($produk_list as $produk): ?>
        <div class="produk-item">
          <div class="thumb-wrapper">
            <img src="images/<?php echo $produk['foto_pakaian']; ?>" alt="<?php echo $produk['nama_pakaian']; ?>">
            
            <?php if (isset($produk['status_badge']) && !empty($produk['status_badge'])): ?>
              <span class="badge <?php echo ($produk['status_badge'] == 'Baru') ? 'baru' : 'terlaris'; ?>">
                <?php echo $produk['status_badge']; ?>
              </span>
            <?php endif; ?>
          </div>
          
          <h4><?php echo $produk['nama_pakaian']; ?></h4>
          
          <p class="pengunjung">1rb+ pengunjung</p>
          <p class="rating">⭐ 4.8</p>
          
          <span class="harga">Rp. <?php echo number_format($produk['harga'], 0, ',', '.'); ?></span>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="grid-column: span 4; text-align: center; color: #888; padding: 40px 0;">Belum ada data pakaian adat di database.</p>
      <?php endif; ?>

    </div>
  </section>

  <div class="kembali-wrapper">
    <a href="Katalog.html" class="kembali-btn">← Kembali ke Katalog Kebaya</a>
  </div>

  <footer class="site-footer" role="contentinfo">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="footer-logo">
          <img src="images/NADANE.png" alt="logo Nadane">
        </div>
        <small>
          Nadane hadir untuk melestarikan keindahan pakaian adat Nusantara.
          Dengan katalog online dan media edukasi, kami mengajak Anda mengenal dan mencintai warisan budaya Indonesia.
        </small>
      </div>

      <div class="footer-col">
        <h6>Navigasi Cepat</h6>
        <a href="homepage.html">Beranda</a>
        <a href="search">Pencarian</a>
        <a href="Katalog.html">Katalog produk</a>
        <a href="Login.html">Bergabung</a>
        <a href="tentangkami.html">Tentang kami</a>
        <a href="seller">Jadi Penjual</a>
        <a href="Bantuan.html">Bantuan</a>
      </div>

      <div class="footer-col">
        <h6>Ikuti Kami</h6>
        <a href="https://wa.me/081234839603"><img src="images/wa.svg" alt="WhatsApp"> WhatsApp</a>
        <a href="http://t.me/Najwarorowidari24RPLC"><img src="images/telegram.svg" alt="Telegram"> Telegram</a>
        <a href="https://www.instagram.com/nmiyung"><img src="images/instagram.svg" alt="Instagram"> Instagram</a>
        <a href="https://www.facebook.com/najwarorowidari"><img src="images/facebook.svg" alt="Facebook"> Facebook</a>
      </div>

      <div class="footer-col">
        <h6>Kontak</h6>
        <a href="https://wa.me/081234839603"><img src="images/telepon.svg" alt="telepon"> +6281234623303</a>
        <a href="mailto:nadane@gmail.com"><img src="images/email.svg" alt="email"> nadane@gmail.com</a>
      </div>
    </div>

    <div class="footer-bottom">
      © 2025 Nadane. All rights reserved. &nbsp; | &nbsp;
      <a href="#">Syarat & Ketentuan</a> &nbsp; | &nbsp;
      <a href="#">Kebijakan Privasi</a>
    </div>
  </footer>

</body>
</html>