<?php
session_start();
include 'koneksi.php';

// 1. Cek Login & Ambil Foto Profil
$is_logged_in = isset($_SESSION['id_user']); 
$foto_user = 'images/profile.svg'; 

if ($is_logged_in) {
    $id_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);
    
    // Deteksi otomatis nama tabel user
    $tabel_user = 'user'; 
    $cek_tabel = mysqli_query($koneksi, "SHOW TABLES LIKE 'user'");
    if (mysqli_num_rows($cek_tabel) == 0) {
        $cek_tabel_users = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
        if (mysqli_num_rows($cek_tabel_users) > 0) { $tabel_user = 'users'; }
    }

    $query_user = "SELECT foto_profil FROM $tabel_user WHERE id_user = '$id_user' LIMIT 1";
    $result_user = mysqli_query($koneksi, $query_user);
    if ($result_user && mysqli_num_rows($result_user) > 0) {
        $data_user = mysqli_fetch_assoc($result_user);
        if (!empty($data_user['foto_profil']) && file_exists('images/' . $data_user['foto_profil'])) {
            $foto_user = 'images/' . $data_user['foto_profil'];
        }
    }
}

// 2. Tangkap keyword pencarian dari URL
$search_keyword = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_keyword = mysqli_real_escape_string($koneksi, trim($_GET['search']));
}

// 3. Query pencarian produk (Kolom Utama)
if (!empty($search_keyword)) {
    $query_produk = "SELECT p.*, g.nama_file AS foto_galeri 
                     FROM pakaian_adat p 
                     LEFT JOIN galeri_foto g ON p.id_pakaian = g.id_pakaian
                     WHERE p.nama_pakaian LIKE '%$search_keyword%' OR p.deskripsi LIKE '%$search_keyword%'
                     GROUP BY p.id_pakaian
                     ORDER BY p.id_pakaian DESC";
} else {
    $query_produk = "SELECT p.*, g.nama_file AS foto_galeri 
                     FROM pakaian_adat p 
                     LEFT JOIN galeri_foto g ON p.id_pakaian = g.id_pakaian
                     GROUP BY p.id_pakaian
                     ORDER BY p.id_pakaian DESC LIMIT 8";
}
$result_produk = mysqli_query($koneksi, $query_produk);

// 4. Query untuk Referensi / Rekomendasi di Sisi Kanan (Misal: 3 Produk Acak/Terpopuler)
$query_ref = "SELECT p.*, g.nama_file AS foto_galeri 
              FROM pakaian_adat p 
              LEFT JOIN galeri_foto g ON p.id_pakaian = g.id_pakaian
              GROUP BY p.id_pakaian
              ORDER BY RAND() LIMIT 3"; 
$result_ref = mysqli_query($koneksi, $query_ref);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Pencarian - Nadane</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: "Poppins", sans-serif; background-color: #faf7f7; color: #333; }

    /* === HEADER NAVIGASI === */
    header {
      background: #ffffff; width: 100%; padding: 20px 40px; display: flex;
      align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }
    .logo img { width: 140px; height: auto; }
    .nav-menu ul { list-style: none; display: flex; gap: 30px; }
    .nav-menu ul li a { color: #424e60; text-decoration: none; font-weight: 500; font-size: 15px; }
    .nav-menu ul li a.active { font-weight: 700; color: #2C1414; }
    .header-right-zone { display: flex; align-items: center; gap: 20px; }
    
    .search-wrapper {
      display: flex; align-items: center; justify-content: space-between;
      width: 260px; height: 42px; background-color: #f7f9fa; border: 1.5px solid #a0aab5;
      border-radius: 21px; padding: 0 4px 0 16px;
    }
    .search-wrapper .search-input { width: 100%; border: none; outline: none; font-size: 14px; background: transparent; }
    .search-wrapper .search-button {
      border: none; background-color: #dbb13b; width: 32px; height: 32px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .search-wrapper .search-button img { width: 14px; filter: brightness(0) invert(1); }
    .nav-icons { display: flex; align-items: center; gap: 18px; }
    .profile-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid #dbb13b; }

    /* === TATA LETAK UTAMA (Dua Kolom) === */
    .main-container {
      max-width: 1300px;
      margin: 30px auto;
      padding: 0 40px;
      display: flex;
      gap: 30px;
    }

    /* Kolom Hasil Produk (Kiri) */
    .products-column {
      flex: 3; /* Mengambil 75% ruang */
    }
    .search-info-text {
      font-size: 16px;
      margin-bottom: 20px;
      color: #555;
    }

    .produk-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr); /* 3 Kolom produk agar pas dengan sisa ruang */
      gap: 25px;
    }
    .produk-item {
      background: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 10px rgba(0,0,0,0.02);
      transition: transform .3s ease;
      padding: 15px;
    }
    .produk-item:hover { transform: translateY(-5px); }
    .produk-item a { text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%; }
    .produk-item img { width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 12px; }
    .produk-item h4 { font-size: 15px; font-weight: 600; margin-bottom: 8px; color: #2C1414; }
    .produk-meta { display: flex; justify-content: space-between; font-size: 12px; color: #777; margin-bottom: 12px; }
    .harga { color: #FF5900; font-size: 16px; font-weight: 600; margin-top: auto; }

    /* Kolom Referensi / Sidebar (Kanan) */
    .reference-column {
      flex: 1; /* Mengambil 25% ruang */
      background-color: #ffffff;
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
      height: fit-content;
      position: sticky;
      top: 100px;
    }
    .reference-column h3 {
      font-size: 16px;
      color: #9A3B3B;
      margin-bottom: 20px;
      border-bottom: 2px solid #f2e9e9;
      padding-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Item Referensi Kecil Menyamping */
    .ref-item {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
      text-decoration: none;
      color: inherit;
      align-items: center;
      padding-bottom: 15px;
      border-bottom: 1px idotted #eee;
    }
    .ref-item:last-child { border: none; margin-bottom: 0; padding-bottom: 0; }
    .ref-item img { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
    .ref-info h5 { font-size: 13px; font-weight: 600; color: #333; margin-bottom: 4px; line-height: 1.4; }
    .ref-info .ref-price { color: #FF5900; font-size: 13px; font-weight: 600; }

    /* === RESPONSIVE LAYOUT === */
    @media (max-width: 992px) {
      .main-container { flex-direction: column; padding: 0 20px; }
      .produk-grid { grid-template-columns: repeat(2, 1fr); }
      .reference-column { position: static; }
    }
    @media (max-width: 576px) {
      .produk-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <a href="homepage.php"><img src="images/NADANE.png" alt="Logo" /></a>
    </div>
    <nav class="nav-menu">
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="katalog.php" class="active">Katalog</a></li>
        <li><a href="DaftarSemuaArtikel.php">Artikel Budaya</a></li>
      </ul>
    </nav>
    <div class="header-right-zone">
      <form action="hasil_pencarian.php" method="GET" class="search-wrapper">
        <input type="search" class="search-input" placeholder="Cari pakaian adat..." name="search" value="<?= htmlspecialchars($search_keyword); ?>" required />
        <button type="submit" class="search-button">
          <img src="images/search.svg" alt="Search" />
        </button>
      </form>
      <div class="nav-icons">
        <a href="keranjang.php"><img src="images/keranjang.svg" alt="Cart" style="width:24px;" /></a>
        <a href="dashboardProfilUser.php"><img src="<?= $foto_user; ?>" class="profile-avatar" /></a>
      </div>
    </div>
  </header>

  <main class="main-container">
    
    <section class="products-column">
      <div class="search-info-text">
        <?php if(!empty($search_keyword)): ?>
            Hasil pencarian untuk: <strong>"<?= htmlspecialchars($search_keyword); ?>"</strong>
        <?php else: ?>
            Menampilkan Semua Produk
        <?php endif; ?>
      </div>

      <div class="produk-grid">
        <?php 
        if (mysqli_num_rows($result_produk) > 0) {
            while ($produk = mysqli_fetch_assoc($result_produk)) {
                $gambar = !empty($produk['foto_galeri']) ? $produk['foto_galeri'] : (!empty($produk['foto_pakaian']) ? $produk['foto_pakaian'] : 'default_pakaian.jpg');
        ?>
            <div class="produk-item">
              <a href="detailproduk.php?id=<?= $produk['id_pakaian']; ?>">
                  <img src="images/<?= $gambar; ?>" alt="<?= htmlspecialchars($produk['nama_pakaian']); ?>">
                  <h4><?= htmlspecialchars($produk['nama_pakaian']); ?></h4>
                  <div class="produk-meta">
                      <span>Stok: <?= $produk['stok']; ?></span>
                      <span>⭐ 4.8</span>
                  </div>
                  <span class="harga">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></span>
              </a>
            </div>
        <?php 
            }
        } else {
        ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px 0; color: #777;">
                <p style="font-size: 16px; font-weight: 500;">Produk tidak ditemukan. Coba kata kunci lain.</p>
            </div>
        <?php } ?>
      </div>
    </section>

    <aside class="reference-column">
      <h3>Referensi Produk</h3>
      
      <?php 
      if (mysqli_num_rows($result_ref) > 0) {
          while ($ref = mysqli_fetch_assoc($result_ref)) {
              $gambar_ref = !empty($ref['foto_galeri']) ? $ref['foto_galeri'] : (!empty($ref['foto_pakaian']) ? $ref['foto_pakaian'] : 'default_pakaian.jpg');
      ?>
          <a href="detailproduk.php?id=<?= $ref['id_pakaian']; ?>" class="ref-item">
              <img src="images/<?= $gambar_ref; ?>" alt="<?= htmlspecialchars($ref['nama_pakaian']); ?>">
              <div class="ref-info">
                  <h5><?= htmlspecialchars($ref['nama_pakaian']); ?></h5>
                  <div class="ref-price">Rp <?= number_format($ref['harga'], 0, ',', '.'); ?></div>
              </div>
          </a>
      <?php 
          }
      } else {
          echo "<p style='font-size:12px; color:#999;'>Tidak ada referensi.</p>";
      }
      ?>
    </aside>

  </main>

</body>
</html>