<?php
// 1. MEMULAI SESSION & KONEKSI DATABASE
session_start();
include 'koneksi.php'; // Memastikan file koneksi dipanggil di paling atas halaman

// Cek apakah user sudah login
$is_logged_in = isset($_SESSION['id_user']); 

// =========================================================================
// Ambil data foto_profil langsung dari database jika user login
// =========================================================================
$gambar_avatar = "images/profile.svg"; 

if ($is_logged_in) {
    $id_user = $_SESSION['id_user'];
    $query_user = mysqli_query($koneksi, "SELECT foto_profil FROM users WHERE id_user = '$id_user'");
    
    if ($query_user && mysqli_num_rows($query_user) > 0) {
        $data_user = mysqli_fetch_assoc($query_user);
        
        // Jika kolom foto_profil tidak kosong dan file fisiknya ada di folder images/
        if (!empty($data_user['foto_profil']) && file_exists("images/" . $data_user['foto_profil'])) {
            $gambar_avatar = "images/" . $data_user['foto_profil'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Nadane - Pakaian Adat Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      img {
        cursor: pointer;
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

      /* Menu Beranda diset Aktif */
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

      /* Memastikan avatar navbar bulat rapi dan proporsional */
      .nav-icons img.profile-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid #dbb13b;
      }

      .nav-icons .menu-icon {
        display: none; 
      }

      /* === HERO SECTION === */
      .hero {
        margin: 50px 100px;
        border-radius: 12px;
        text-align: left;
        padding: 100px 50px;
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("images/homepage.svg");
        background-size: cover;
        background-position: center;
        color: white;
      }

      .hero h1 {
        color: #fff;
        font-size: 48px;
        padding-right: 100px;
        margin-bottom: 20px;
        font-weight: bold;
      }

      .hero p {
        color: #ffffffcb;
        font-size: 16px;
        font-weight: 200;
        margin-bottom: 30px;
      }

      .btn {
        display: inline-block;
        background-color: #B04545;
        color: white;
        padding: 12px 30px;
        text-decoration: none;
        border-radius: 25px;
        font-weight: 600;
        transition: 0.2s;
      }

      .btn:hover {
        background-color: #c74f4f;
      }

      section {
        text-align: center;
        margin: auto;
        padding: 30px 100px;
      }

      section h2 {
        text-align: left;
        font-size: 28px;
        margin-bottom: 40px;
      }

      /* === KATALOG POPULER === */
      .katalog {
        background-color: #faf7f7;
      }

      .grid-katalog {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
      }

      .item {
        position: relative;
        text-align: left;
      }

      .item img {
        display: block;
        width: 100%; 
        height: 250px;
        object-fit: cover;
        background-color: #f3eeee; 
        border-radius: 12px;
        transition: transform 0.3s ease;
      }

      .item:hover img {
        transform: scale(1.03);
        filter: brightness(80%);
      }

      .overlay {
        display: flex;
        justify-content: center;
        align-items: center;
        position: absolute;
        top: 38%;
        left: 50%; 
        transform: translate(-50%, -50%);
        background: linear-gradient(135deg, #9a3b3b, #7A2E2E);
        color: white;
        padding: 12px 24px;
        border-radius: 15px;
        opacity: 0;
        transition: opacity 0.3s ease;
        font-weight: 600;
        font-size: 14px;
        text-align: center;
        white-space: nowrap;
        pointer-events: none;
      }

      .item:hover .overlay {
        opacity: 1;
      }

      .item-info {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        width: 100%; 
        margin-top: 15px;
        padding-left: 5px;
      }

      .item h3 {
        font-size: 16px;
        color: #000;
        font-weight: 600;
      }

      .item p {
        font-size: 13px;
        color: #944f4f;
        font-weight: 400;
        white-space: nowrap;
      }

      /* === ALUR PEMESANAN === */
      .pemesanan-section {
        text-align: left;
        padding: 30px 100px;
      }

      .pemesanan-section h2 {
        font-size: 28px;
        font-weight: 700;
        color: #000000;
        margin-bottom: 25px;
      }

      .cards {
        display: flex;
        gap: 20px;
        justify-content: flex-start;
        flex-wrap: wrap;
        width: 100%;
      }

      .card {
        background: #ffffff;
        border: 1.5px solid #6b6b6b;
        padding: 18px 25px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 280px;
        flex: 1;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease-in-out;
      }

      .card i {
        font-size: 18px;
        color: #000000;
        flex-shrink: 0;
      }

      .card span {
        font-size: 15px;
        font-weight: 600;
        color: #000000;
      }

      /* === ARTIKEL SECTION === */
      .grid-artikel {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 30px;
      }

      .artikel-item {
        display: flex;
        align-items: flex-start;
        background-color: #ffffff;
        border: 1px solid rgba(154, 59, 59, 0.4);
        border-radius: 12px;
        padding: 20px;
        gap: 15px;
        transition: transform 0.3s ease;
        text-align: left;
      }

      .artikel-item:hover {
        transform: translateY(-5px);
      }

      .artikel-item img {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 20%;
        flex-shrink: 0;
      }

      .artikel-text {
        display: flex;
        flex-direction: column;
      }

      .artikel-item h3 {
        font-size: 15px;
        margin-bottom: 6px;
        color: #000;
        font-weight: 600;
      }

      .artikel-item p {
        font-size: 13px;
        color: #944f4f;
        line-height: 1.5;
      }

      /* === TOMBOL ARTIKEL === */
      .action-artikel {
        text-align: center;
        padding: 40px 100px 40px; 
      }

      .btn-artikel {
        display: inline-block;
        background-color: #B04545;
        color: white;
        padding: 12px 40px;
        text-decoration: none;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.2s ease;
      }

      .btn-artikel:hover {
        background-color: #c74f4f;
        transform: translateY(-2px);
      }

      /* === CSS HALAMAN PENJUAL (RESPONSIF KONTEN) === */
      .penjual-container {
        max-width: 1140px; 
        margin: 20px auto 80px; 
        padding: 0 24px;
        text-align: center;
        height: auto;
      }

      .penjual-container h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 12px;
        color: #7f3422;
      }

      .penjual-container p.subtitle {
        font-weight: 500;
        margin-bottom: 48px;
        font-size: 14px;
        color: #000;
        max-width: 460px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.4;
      }

      .feature-box {
        background: #fff7f6; 
        border-radius: 12px;
        padding: 40px 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #f1e4e2;
        display: flex;
        gap: 0; 
        justify-content: center;
        flex-wrap: nowrap;
        height: auto; 
        align-items: stretch; 
      }

      .feature-item {
        flex: 1;
        padding: 0 25px;
        border-right: 1.5px solid #bcbcbc; 
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .feature-item:last-child {
        border-right: none; 
      }

      .icon-circle {
        background-color: #dbb13b; 
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
        flex-shrink: 0;
      }

      .icon-circle img {
        width: 24px;
        height: 24px;
        object-fit: contain;
      }

      .feature-item h3 {
        font-size: 18px;
        margin-bottom: 14px;
        font-weight: 700;
        color: #7f3422; 
      }

      .feature-item p {
        font-size: 13.5px;
        font-weight: 400;
        line-height: 1.6;
        color: #616e7c; 
      }

      .start-text {
        margin-top: 48px;
        margin-bottom: 24px;
        font-size: 15px;
        font-weight: 500;
        color: #000;
      }

      .start-button {
        color: white;
        background: linear-gradient(135deg, #9a3b3b, #7a2e2e);
        border: none;
        border-radius: 14px;
        padding: 12px 42px;
        font-size: 15px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        
        /* Modifikasi Baru: Menghilangkan garis bawah dan penyeimbang posisi teks */
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
      }

      .start-button:hover {
        background: #9a3b3b;
      }

      /* === FOOTER === */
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

      /* RESPONSIVE MEDIA QUERIES BREAKPOINT SINKRON */
      @media (max-width: 992px) {
        header { padding: 15px 20px; }
        .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; margin: 0; padding: 0; }
        .nav-menu.active { display: block; }
        .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; }
        .header-right-zone { flex-grow: 1; justify-content: flex-end; }
        .search-wrapper { max-width: 250px; margin: 0; }
        .nav-icons .menu-icon { display: block; }
        section, .pemesanan-section { padding: 20px; }
        .hero { margin: 20px 10px; padding: 50px 20px; }
        
        /* RESPONSIVE UNTUK HALAMAN PENJUAL */
        .feature-box {
          flex-wrap: wrap; 
          flex-direction: column; 
          padding: 20px;
        }
        .feature-item {
          flex-basis: 100%;
          border-right: none;
          border-bottom: 1.5px solid #bcbcbc; 
          padding: 25px 10px;
        }
        .feature-item:first-child {
          padding-top: 10px;
        }
        .feature-item:last-child {
          border-bottom: none;
          padding-bottom: 10px;
        }

        footer.site-footer { padding: 40px 20px 20px; }
        .footer-grid { grid-template-columns: 1fr; gap: 30px; }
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
          <li><a href="index.php" class="active">Beranda</a></li>
          <li><a href="katalog.php">Katalog</a></li>
          <li><a href="DaftarSemuaArtikel.php">Artikel Budaya</a></li>
          <li><a href="tentangkami.php">Tentang Kami</a></li>
          <li><a href="Bantuan.php">Bantuan</a></li>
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
          <a href="<?= $is_logged_in ? 'keranjang.php' : 'loginuser.php'; ?>" class="icon-link">
            <img src="images/keranjang.svg" alt="Keranjang" />
          </a>
          
          <a href="<?= $is_logged_in ? 'dashboardProfilUser.php' : 'loginuser.php'; ?>" class="icon-link">
            <?php if ($is_logged_in && $gambar_avatar !== "images/profile.svg"): ?>
                <img src="<?= $gambar_avatar; ?>" alt="Profil" class="profile-avatar" />
            <?php else: ?>
                <img src="images/profile.svg" alt="Profil" />
            <?php endif; ?>
          </a>
          <img src="images/hamburger.svg" alt="Menu" class="menu-icon" />
        </div>
      </div>
    </header>

    <section class="hero">
      <h1>Jelajahi Kekayaan Pakaian Adat Nusantara</h1>
      <p>Katalog Lengkap Pakaian Adat dari Seluruh Provinsi — Beli Langsung ke Penjual Lokal.</p>
      <a href="katalog.php" class="btn">Lihat Koleksi</a>
    </section>

    <section class="katalog">
      <h2>Katalog Populer</h2>
      <div class="grid-katalog">
        <?php 
        $query_katalog = "SELECT * FROM pakaian_adat ORDER BY id_pakaian DESC LIMIT 8";
        $result_katalog = mysqli_query($koneksi, $query_katalog);

        if ($result_katalog && mysqli_num_rows($result_katalog) > 0) {
            while ($produk = mysqli_fetch_assoc($result_katalog)) {
                
                if (!empty($produk['foto_pakaian'])) {
                    $gambar_produk = 'images/' . $produk['foto_pakaian'];
                } else {
                    $gambar_produk = 'images/pakaianadatlanding.svg'; 
                }
        ?>
              <div class="item">
                <a href="detailproduk.php?id=<?= $produk['id_pakaian']; ?>">
                  <img src="<?= $gambar_produk; ?>" alt="<?= htmlspecialchars($produk['nama_pakaian']); ?>" />
                </a>
                <div class="overlay">Lihat Koleksi</div>
                <div class="item-info">
                  <h3><?= htmlspecialchars($produk['nama_pakaian']); ?></h3>
                  <p>• Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></p>
                </div>
              </div>
        <?php 
            }
        } else { 
            echo "<div style='grid-column: 1/-1; padding: 40px 0; text-align: center;'>
                    <p style='color: #832A2A; font-weight: 500;'>Belum ada produk pakaian adat di database.</p>
                  </div>";
        } 
        ?>
      </div>
    </section>

    <section class="pemesanan-section">
      <h2>Pesan Pakaian Terbaik Kami</h2>
      <div class="cards">
        <div class="card">
          <i class="fa-solid fa-box-open"></i> 
          <span>Pilih Item Produk</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-wand-magic-sparkles"></i> 
          <span>Pilih Sesuai Kemauanmu</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-comment-sms"></i> 
          <span>Hubungi Penjual</span>
        </div>
      </div>
    </section>

    <section class="artikel">
      <h2>Artikel dan Pendidikan Budaya</h2>
      <div class="grid-artikel">
        <div class="artikel-item">
          <img src="images/adat1.svg" alt="Baju Bodo" />
          <div class="artikel-text">
            <h3>Busana Tertua di Dunia: Baju Bodo Makassar</h3>
            <p>Kenali keanggunan Baju Bodo, warisan Bugis yang mendunia. Yuk, baca artikelnya!</p>
          </div>
        </div>
        <div class="artikel-item">
          <img src="images/adat2.svg" alt="Batik" />
          <div class="artikel-text">
            <h3>Memahami Tentang Sejarah Batik Indonesia</h3>
            <p>Ingin tahu cerita dan simbol di balik Batik Nusantara? Klik dan eksplor sekarang!</p>
          </div>
        </div>
        <div class="artikel-item">
          <img src="images/adat3.svg" alt="Kebaya" />
          <div class="artikel-text">
            <h3>Sejarah Kebaya dan Jenis-jenisnya</h3>
            <p>Dari masa ke masa, kebaya selalu hadir dengan pesona berbeda. Cari tahu sejarah kebaya yang membuatnya tetap digunakan hingga kini.</p>
          </div>
        </div>
        <div class="artikel-item">
          <img src="images/adat1.svg" alt="Ulos" />
          <div class="artikel-text">
            <h3>Ciri Khas Ulos Batak di Sumatera Utara yang Penuh Makna</h3>
            <p>Ulos Batak, kain adat penuh makna yang menjadi kebanggaan masyarakat Sumatera Utara.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="action-artikel">
      <a href="DaftarSemuaArtikel.php" class="btn-artikel">Lihat Semua Artikel</a>
    </section>

    <main id="penjual-section" class="penjual-container">
      <h1>Mulai sebagai penjual di Nadane</h1>
      <p class="subtitle">
        Hadirkan koleksi terbaik pakaian adat Nusantara anda untuk dikenal, dilestarikan, dan memberikan manfaat.
      </p>

      <div class="feature-box" aria-label="Keunggulan menjadi penjual Nadane">
        <div class="feature-item" aria-label="Mendapat Sumber Penghasilan">
          <div class="icon-circle" aria-hidden="true">
            <img src="images/rupiah.svg" alt="Ikon Penghasilan" />
          </div>
          <h3>Mendapat Sumber Penghasilan</h3>
          <p>
            Jadikan koleksi pakaian adat anda menjadi sumber penghasilan anda, jangkau ribuan orang agar minat dengan pakaian nusantara
          </p>
        </div>

        <div class="feature-item" aria-label="Lestarikan Budaya Nusantara">
          <div class="icon-circle" aria-hidden="true">
            <img src="images/otak.svg" alt="Ikon Budaya Nusantara" />
          </div>
          <h3>Lestarikan Budaya Nusantara</h3>
          <p>
            Setiap pakaian adat yang Anda jual membantu melestarikan warisan budaya Nusantara agar tetap hidup dan dikenal generasi mendatang
          </p>
        </div>

        <div class="feature-item" aria-label="Proses Mudah dan Aman">
          <div class="icon-circle" aria-hidden="true">
            <img src="images/centang.svg" alt="Ikon Proses Aman" />
          </div>
          <h3>Proses Mudah &amp; Aman</h3>
          <p>
            Kami menyediakan Platform yang mudah dan aman untuk melakukan penjualan produk Pakaian Adat Nusantara
          </p>
        </div>
      </div>

       <p class="start-text">Siap untuk memulai? Klik tombol di bawah ini!</p>
       <a href="daftarpenjual1.php" class="start-button">Mulai Sebagai Penjual</a>
    </main>

    <footer class="site-footer" role="contentinfo">
      <div class="footer-grid">
        <div class="footer-col">
          <div class="footer-logo">
            <img src="images/NADANE.png" alt="Logo Nadane">
          </div>
          <small>Nadane hadir untuk melestarikan keindahan pakaian adat Nusantara. Dengan katalog online and media edukasi, kami mengajak Anda mengenal dan mencintai warisan budaya Indonesia.</small>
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
        <span>© 2025 Nadane. All rights reserved.</span>
        <span class="divider">|</span>
        <a href="syarat-ketentuan.php">Syarat & Ketentuan</a>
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