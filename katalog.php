<?php
session_start();
include 'koneksi.php';

// 1. Cek apakah user sudah login untuk navigasi icon
$is_logged_in = isset($_SESSION['id_user']); 

// 2. AMBIL FOTO PROFIL DINAMIS
$foto_user = 'images/profile.svg'; // Default icon jika belum login / belum upload foto

if ($is_logged_in) {
    $id_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);
    
    // Fitur Deteksi Otomatis Nama Tabel (Supaya tidak error Table Doesn't Exist)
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

    // Eksekusi query dengan nama tabel hasil deteksi otomatis
    $query_user = "SELECT foto_profil FROM $tabel_user WHERE id_user = '$id_user' LIMIT 1";
    $result_user = mysqli_query($koneksi, $query_user);
    
    if ($result_user && mysqli_num_rows($result_user) > 0) {
        $data_user = mysqli_fetch_assoc($result_user);
        
        if (!empty($data_user['foto_profil'])) {
            $nama_file = $data_user['foto_profil'];
            
            // Cek lokasi fisik file gambar profil
            if (file_exists('images/' . $nama_file)) {
                $foto_user = 'images/' . $nama_file;
            } elseif (file_exists('uploads/' . $nama_file)) {
                $foto_user = 'uploads/' . $nama_file;
            } else {
                $foto_user = 'images/' . $nama_file; 
            }
        }
    }
}

// 3. Ambil parameter pencarian jika ada input dari form search
$search_keyword = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_keyword = mysqli_real_escape_string($koneksi, trim($_GET['search']));
}

// 4. AMBIL DATA UTAMA SEJARAH KEBAYA DARI TABEL ARTIKEL (ID ARTIKEL = 2)
// Menggunakan alias (AS) agar mencocokkan nama variabel pada HTML di bawah
$query_banner = "SELECT 
                    id_artikel,
                    judul AS nama_pakaian, 
                    konten AS deskripsi, 
                    foto_sampul AS foto_pakaian 
                 FROM artikel 
                 WHERE id_artikel = 2 
                 LIMIT 1";
$result_banner = mysqli_query($koneksi, $query_banner);
$data_banner = mysqli_fetch_assoc($result_banner);

// 5. AMBIL DAFTAR PRODUK SECARA DINAMIS (Mendukung Multi-Foto dari galeri_foto)
if (!empty($search_keyword)) {
    $query_produk = "SELECT p.*, g.nama_file AS foto_galeri 
                     FROM pakaian_adat p 
                     LEFT JOIN galeri_foto g ON p.id_pakaian = g.id_pakaian
                     WHERE p.nama_pakaian LIKE '%$search_keyword%' 
                     GROUP BY p.id_pakaian
                     ORDER BY p.id_pakaian DESC";
} else {
    // Jika tidak sedang mencari, tampilkan semua produk terbaru yang diunggah oleh Seller
    $query_produk = "SELECT p.*, g.nama_file AS foto_galeri 
                     FROM pakaian_adat p 
                     LEFT JOIN galeri_foto g ON p.id_pakaian = g.id_pakaian
                     GROUP BY p.id_pakaian
                     ORDER BY p.id_pakaian DESC";
}
$result_produk = mysqli_query($koneksi, $query_produk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Katalog Produk - Nadane</title>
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

    /* === HEADER NAVIGASI FIXED === */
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

    .nav-icons .profile-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
      border: 1.5px solid #dbb13b; 
      display: block;
    }

    .nav-icons .menu-icon {
      display: none; 
    }
    
    /* === AREA UTAMA === */
    .card-container {
      background-color: #faf7f7;
      width: 100%;
      padding: 40px 100px 20px;
    }

    .adat-card {
      display: flex;
      align-items: center;
      background-color: white;
      border-radius: 20px;
      padding: 40px;
      width: 100%;
      gap: 45px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    }

    .image-wrapper {
      flex-shrink: 0;
      width: 240px;
      height: 240px;
      border-radius: 16px;
      overflow: hidden;
    }

    .adat-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .adat-content h2 {
      font-size: 32px;
      font-weight: 700;
      color: #9A3B3B;
      margin-bottom: 14px;
    }

    .adat-content p {
      font-family: 'Roboto', sans-serif;
      font-size: 15px;
      color: #333333;
      margin-bottom: 24px;
      line-height: 1.7;
    }

    .read-more {
      text-decoration: none;
      color: #DEAC3A;
      font-weight: 700;
      font-size: 15px;
    }

    .produk-kebaya {
      background-color: #faf7f7;
      padding: 30px 100px 50px;
      width: 100%;
    }

    .produk-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      column-gap: 32px;
      row-gap: 48px;
    }

    .produk-item {
      background: transparent;
      display: flex;
      flex-direction: column;
      transition: transform .3s ease;
    }

    .produk-item a {
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .produk-item:hover { transform: translateY(-5px); }

    .produk-item img {
      width: 100%;
      height: 240px;
      object-fit: cover;
      border-radius: 16px;
      margin-bottom: 12px;
    }

    .produk-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      color: #777777;
      margin-bottom: 8px;
    }

    .harga {
      color: #FF5900;
      font-size: 15px;
      font-weight: 600;
      margin-top: auto;
    }

    /* === SINKRONISASI STYLE FOOTER === */
    footer.site-footer {
      margin-top: 80px;
      padding: 60px 100px 30px;
      background-color: #832A2A; 
      color: #ffffff;
      text-align: left;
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

    .footer-bottom a {
      color: #ffffff;
      text-decoration: none;
    }

    /* === RESPONSIVE MEDIA QUERIES === */
    @media (max-width: 992px) {
      header { padding: 15px 20px; }
      .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; z-index: 1001; }
      .nav-menu.active { display: block; }
      .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; }
      .header-right-zone { flex-grow: 1; justify-content: flex-end; }
      .search-wrapper { max-width: 250px; }
      .nav-icons .menu-icon { display: block; }
      .card-container, .produk-kebaya { padding: 20px; }
      .adat-card { flex-direction: column; text-align: center; }
      .produk-grid { grid-template-columns: repeat(2, 1fr); column-gap: 20px; }
      footer.site-footer { padding: 40px 20px 20px; margin-top: 40px; }
      .footer-grid { grid-template-columns: 1fr; gap: 30px; }
      .footer-bottom { flex-direction: column; text-align: center; gap: 10px; }
      .footer-bottom .divider { display: none; }
    }

    @media (max-width: 576px) {
      .produk-grid { grid-template-columns: 1fr; }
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
        <li><a href="DaftarSemuaArtikel.php">Artikel Budaya</a></li>
        <li><a href="tentangkami.php">Tentang Kami</a></li>
        <li><a href="bantuan.php">Bantuan</a></li>
      </ul>
    </nav>

    <div class="header-right-zone">
    <form action="hasil_pencarian.php" method="GET" class="search-wrapper">
  <input type="search" name="search" class="search-input" placeholder="Cari produk..." />
        <button type="submit" class="search-button" aria-label="Cari">
          <img src="images/search.svg" alt="Icon pencarian" />
        </button>
      </form>

      <div class="nav-icons">
        <a href="<?= $is_logged_in ? 'keranjang.php' : 'login.php'; ?>" class="icon-link">
          <img src="images/keranjang.svg" alt="Keranjang" style="width: 24px; height: 24px;" />
        </a>
        
        <a href="<?= $is_logged_in ? 'dashboardProfilUser.php' : 'login.php'; ?>" class="icon-link">
          <img src="<?= $foto_user; ?>" alt="Profil" class="profile-avatar" />
        </a>
        
        <img src="images/hamburger.svg" alt="Menu" class="menu-icon" style="width: 24px; height: 24px;" />
      </div>
    </div>
  </header>

  <section class="card-container">
    <div class="adat-card">
      <div class="image-wrapper">
        <img src="images/<?= !empty($data_banner['foto_pakaian']) ? $data_banner['foto_pakaian'] : 'gambardikatalog.svg'; ?>" alt="Pakaian Adat Kebaya" class="adat-image" />
      </div>
      <div class="adat-content">
        <h2><?= !empty($data_banner['nama_pakaian']) ? htmlspecialchars($data_banner['nama_pakaian']) : 'Sejarah Singkat Pakaian Adat Kebaya'; ?></h2>
        <p><?= !empty($data_banner['deskripsi']) ? htmlspecialchars(substr($data_banner['deskripsi'], 0, 180)) . '...' : 'Kebaya adalah pakaian tradisional wanita yang biasanya terdiri dari atasan berbahan tipis dengan potongan panjang dan dipadukan dengan kain batik atau songket sebagai bawahan.'; ?></p>
        <a href="artikel.php?id=<?= isset($data_banner['id_artikel']) ? $data_banner['id_artikel'] : '2'; ?>" class="read-more">Baca Selengkapnya →</a>
      </div>
    </div>
  </section>

  <section class="produk-kebaya">
    <div class="produk-grid">
      <?php 
      if (mysqli_num_rows($result_produk) > 0) {
          while ($produk = mysqli_fetch_assoc($result_produk)) {
              
              // Logika Fallback Gambar: Prioritaskan galeri_foto -> jika kosong ambil foto_pakaian -> jika kosong pakai default_pakaian.jpg
              if (!empty($produk['foto_galeri'])) {
                  $gambar_final = $produk['foto_galeri'];
              } elseif (!empty($produk['foto_pakaian'])) {
                  $gambar_final = $produk['foto_pakaian'];
              } else {
                  $gambar_final = 'default_pakaian.jpg'; 
              }
      ?>
          <div class="produk-item">
            <a href="detailproduk.php?id=<?= $produk['id_pakaian']; ?>">
                <img src="images/<?= $gambar_final; ?>" alt="<?= htmlspecialchars($produk['nama_pakaian']); ?>">
                <h4><?= htmlspecialchars($produk['nama_pakaian']); ?></h4>
                <div class="produk-meta">
                    <span class="pengunjung">• Stok: <?= $produk['stok']; ?></span>
                    <span class="rating">⭐ 4.8</span>
                </div>
                <span class="harga">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></span>
            </a>
          </div>
      <?php 
          }
      } else {
          // Fallback Statis jika seluruh isi database pakaian_adat benar-benar kosong
          $kebaya_static = [
              ['id' => 1, 'img' => 'putih.svg', 'name' => 'Kebaya Bali (Contoh)', 'price' => 309000],
              ['id' => 2, 'img' => 'merahpose.svg', 'name' => 'Kebaya Kutubaru (Contoh)', 'price' => 295000]
          ];
          foreach ($kebaya_static as $item) {
      ?>
          <div class="produk-item">
            <a href="detailproduk.php?id=<?= $item['id']; ?>">
                <img src="images/<?= $item['img']; ?>" alt="<?= $item['name']; ?>">
                <h4><?= $item['name']; ?></h4>
                <div class="produk-meta">
                    <span class="pengunjung">• Database Kosong</span>
                    <span class="rating">⭐ 4.7</span>
                </div>
                <span class="harga">Rp <?= number_format($item['price'], 0, ',', '.'); ?></span>
            </a>
          </div>
      <?php 
          }
      } 
      ?>
    </div>
  </section>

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