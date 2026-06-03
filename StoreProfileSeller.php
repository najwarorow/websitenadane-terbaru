<?php
// 1. Hubungkan ke database dan mulai session
include "koneksi.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi Halaman Aktif untuk Navigasi
$current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk mengubah format tanggal created_at menjadi teks Indonesia (Bulan Tahun)
function formatTanggalIndonesia($date_string) {
    if (empty($date_string)) return "-";
    $timestamp = strtotime($date_string);
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $bulan_angka = (int)date('m', $timestamp);
    $tahun = date('Y', $timestamp);
    
    return $bulan[$bulan_angka] . " " . $tahun;
}

// 2. Tangkap parameter ID Seller dari URL
if (isset($_GET['id_seller'])) {
    $id_seller = mysqli_real_escape_string($koneksi, $_GET['id_seller']);
    
    // Query JOIN untuk menarik data toko sekaligus info user (foto_profil & created_at)
    $query_seller = mysqli_query($koneksi, "
        SELECT sp.*, u.foto_profil, u.created_at 
        FROM seller_profiles sp
        INNER JOIN users u ON sp.id_user = u.id_user
        WHERE sp.id_seller_profile = '$id_seller'
    ");
    $data_seller  = mysqli_fetch_assoc($query_seller);
    
    // Jika data toko tidak ditemukan di database, kembalikan ke Katalog
    if (!$data_seller) {
        header("Location: Katalog.php");
        exit;
    }

    // 3. Ambil data Produk Unggulan milik seller ini (Limit 4 produk untuk beranda toko)
    $query_unggulan = mysqli_query($koneksi, "SELECT * FROM pakaian_adat WHERE id_seller_profile = '$id_seller' ORDER BY id_pakaian DESC LIMIT 4");
    
    // 4. Ambil semua data produk milik seller ini untuk Katalog Lengkap & Hitung Jumlah Total Produk
    $query_katalog_lengkap = mysqli_query($koneksi, "SELECT * FROM pakaian_adat WHERE id_seller_profile = '$id_seller' ORDER BY id_pakaian DESC");
    $total_produk = mysqli_num_rows($query_katalog_lengkap);

} else {
    header("Location: Katalog.php");
    exit;
}

// Data Dummy Ulasan Pembeli
$ulasan_pembeli = [
    [
        "nama" => "Siti Rahma",
        "inisial" => "S",
        "bg_avatar" => "#E5E7EB",
        "color_avatar" => "#4B5563",
        "waktu" => "2 hari yang lalu",
        "rating" => 5,
        "teks" => "Bahan kebayanya adem banget dan jahitannya super rapi! Pas banget dipakai buat acara wisudaan kemarin. Rekomendasi banget butik ini!"
    ],
    [
        "nama" => "Budi Santoso",
        "inisial" => "B",
        "bg_avatar" => "#FEE2E2",
        "color_avatar" => "#9A3B3B",
        "waktu" => "1 minggu yang lalu",
        "rating" => 4,
        "teks" => "Respon penjual cepat dan ramah, pengiriman ke luar kota juga aman dibungkus tebal. Bajunya pas di badan istri saya."
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($data_seller['nama_toko']); ?> - Profil Toko</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
      * { margin: 0; padding: 0; box-sizing: border-box; }
      body { font-family: "Poppins", sans-serif; background-color: #FFFFFF; color: #111827; }
      
      header {
        background: #ffffff; width: 100%; padding: 15px 40px; display: flex; align-items: center;
        position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); box-sizing: border-box;
      }
      .logo { display: flex; align-items: center; flex-shrink: 0; }
      .logo img { width: 180px; height: auto; }
      .nav-menu { margin-left: auto; margin-right: 40px; }
      .nav-menu ul { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
      .nav-menu ul li a { color: #424e60; text-decoration: none; font-weight: 500; font-size: 16px; position: relative; transition: color 0.3s ease; }
      .nav-menu ul li a.active { font-weight: 700; color: #2c3e50; }

      .search-wrapper { display: flex; align-items: center; justify-content: space-between; width: 350px; height: 46px; background-color: #f7f9fa; border: 1.5px solid #a0aab5; border-radius: 23px; padding: 0 6px 0 20px; box-sizing: border-box; }
      .search-wrapper .search-input { width: 100%; border: none; outline: none; font-size: 15px; color: #2c3e50; background: transparent; }
      .search-wrapper .search-button { border: none; background-color: #dbb13b; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; }
      .search-wrapper .search-button img { width: 16px; height: 16px; filter: brightness(0) invert(1); }

      .nav-icons { display: flex; align-items: center; gap: 20px; flex-shrink: 0; margin-left: auto; }
      .nav-icons img { width: 26px; height: 26px; cursor: pointer; }
      .nav-icons .menu-icon { display: none; }

      .store-hero-banner {
        width: 100%;
        height: 280px; 
        position: relative;
        overflow: hidden;
      }

      .store-profile-container { max-width: 1200px; margin: -60px auto 0 auto; padding: 0 40px; position: relative; z-index: 10; }
      .store-info-card { background: #FFFFFF; border-radius: 16px; padding: 30px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); border: 1px solid #e5e7eb; display: grid; grid-template-columns: 1fr 2fr; gap: 40px; align-items: center; }
      .store-identity { display: flex; gap: 20px; align-items: center; border-right: 1px solid #e5e7eb; padding-right: 20px; }
      
      .store-avatar img { width: 85px; height: 85px; border-radius: 50%; object-fit: cover; border: 3px solid #f3f4f6; }
      .store-name-wrapper h1 { font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 4px; }
      .store-status { font-size: 13px; color: #10B981; font-weight: 500; margin-bottom: 14px; display: flex; align-items: center; gap: 6px; }
      .store-status::before { content: ""; width: 8px; height: 8px; background-color: #10B981; border-radius: 50%; display: inline-block; }
      
      /* Pembungkus Aksi Tombol */
      .store-actions { display: flex; gap: 10px; align-items: center; margin-top: 5px; }
      
      /* Penyesuaian Ukuran Tombol Ikuti & Chat agar presisi kecil seperti semula */
      .btn-follow { background: linear-gradient(to right, #9A3B3B, #7E3030); color: #FFFFFF; border: none; padding: 6px 16px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
      
      .btn-chat-store { background: #FFFFFF; color: #7E3030; border: 1px solid #7E3030; padding: 6px 16px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; height: 32px; transition: all 0.2s ease; }
      .btn-chat-store:hover { background-color: #f9fafb; }

      .store-stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
      .stat-item { display: flex; flex-direction: column; gap: 4px; }
      .stat-label { font-size: 13px; color: #6b7280; }
      .stat-value { font-size: 15px; font-weight: 600; color: #111827; }
      .stat-value.highlight { color: #9A3B3B; }

      .store-tabs { max-width: 1200px; margin: 40px auto 0 auto; padding: 0 40px; display: flex; gap: 30px; border-bottom: 2px solid #f3f4f6; }
      .tab-item { padding-bottom: 12px; font-size: 15px; font-weight: 500; color: #6b7280; cursor: pointer; position: relative; transition: color 0.2s; }
      .tab-item.active, .tab-item:hover { color: #9A3B3B; }
      .tab-item.active::after { content: ""; position: absolute; bottom: -2px; left: 0; width: 100%; height: 2px; background-color: #9A3B3B; }

      .tab-content { display: none; animation: fadeIn 0.4s ease forwards; }
      .tab-content.active { display: block; }
      @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

      .store-catalog-section { max-width: 1200px; margin: 30px auto 60px auto; padding: 0 40px; }
      .catalog-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
      .catalog-header h2 { font-size: 20px; font-weight: 700; }

      .products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; }
      .product-card { background: #FFFFFF; text-decoration: none; color: inherit; display: flex; flex-direction: column; transition: transform 0.2s ease; }
      .product-card:hover { transform: translateY(-4px); }
      .product-card-image { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border-radius: 8px; background-color: #f3f4f6; margin-bottom: 12px; }
      .product-card-title { font-size: 14px; font-weight: 500; color: #111827; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
      .product-card-visitors { font-size: 11px; color: #9ca3af; margin-bottom: 6px; }
      .product-card-rating { display: flex; align-items: center; gap: 4px; font-size: 12px; color: #4b5563; margin-bottom: 8px; font-weight: 500; }
      .product-card-rating span { color: #ffa500; }
      .product-card-price { font-size: 15px; font-weight: 600; color: #D97706; }

      @media (max-width: 1024px) {
        .store-info-card { grid-template-columns: 1fr; gap: 20px; }
        .store-identity { border-right: none; padding-right: 0; }
        .products-grid { grid-template-columns: repeat(3, 1fr); }
      }
      @media (max-width: 640px) {
        .store-stats-grid { grid-template-columns: 1fr; gap: 10px; }
        .products-grid { grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .store-hero-banner { height: 180px; }
        .store-profile-container { padding: 0 20px; margin-top: -40px; }
      }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  </head>
  <body>

  <header>
    <div class="logo">
      <a href="homepage.php"><img src="images/NADANE.png" alt="Logo NADANE" /></a>
    </div>
    <nav class="nav-menu">
      <ul>
        <li><a href="homepage.php" class="<?= ($current_page == 'homepage.php' || $current_page == '') ? 'active' : ''; ?>">Beranda</a></li>
        <li><a href="Katalog.php" class="<?= ($current_page == 'Katalog.php') ? 'active' : ''; ?>">Katalog</a></li>
        <li><a href="tentangkami.php" class="<?= ($current_page == 'tentangkami.php') ? 'active' : ''; ?>">Tentang Kami</a></li>
        <li><a href="Bantuan.php" class="<?= ($current_page == 'Bantuan.php') ? 'active' : ''; ?>">Bantuan</a></li>
      </ul>
    </nav>
    <form action="Katalog.php" method="GET" class="search-wrapper">
      <input type="search" class="search-input" placeholder="Cari produk..." name="search" autocomplete="off" />
      <button type="submit" class="search-button"><img src="images/search.svg" alt="Cari" /></button>
    </form>
    <div class="nav-icons">
      <a href="keranjang.php"><img src="images/keranjang.svg" alt="Keranjang" /></a>
      <a href="profile.php"><img src="images/profile.svg" alt="Profil" /></a>
      <img src="images/hamburger.svg" alt="Menu" class="menu-icon" />
    </div>
  </header>
  
  <main>
    <?php 
      $banner_toko = !empty($data_seller['banner_toko']) ? $data_seller['banner_toko'] : 'bannertoko.jpg';
    ?>
    <section class="store-hero-banner" style="background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.3)), url('images/<?= $banner_toko; ?>') no-repeat center center; background-size: cover;"></section>

    <section class="store-profile-container">
      <div class="store-info-card">
        <div class="store-identity">
          <div class="store-avatar">
            <?php 
              $foto_profil = !empty($data_seller['foto_profil']) ? $data_seller['foto_profil'] : 'logodetailproduk.svg'; 
            ?>
            <img src="images/<?= $foto_profil; ?>" alt="<?= htmlspecialchars($data_seller['nama_toko']); ?>" />
          </div>
          <div class="store-name-wrapper">
            <h1><?= htmlspecialchars($data_seller['nama_toko']); ?></h1>
            <div class="store-status">Online</div>
            <div class="store-actions">
              <button class="btn-follow">Ikuti</button>
              
              <a href="chatpenjual.php?id_seller=<?= $id_seller; ?>" class="btn-chat-store">Chat</a>
            </div>
          </div>
        </div>

        <div class="store-stats-grid">
          <div class="stat-item">
            <span class="stat-label">Produk:</span>
            <span class="stat-value highlight"><?= $total_produk; ?> Produk</span>
          </div>
          <div class="stat-item"><span class="stat-label">Pengikut:</span><span class="stat-value">25.3rb</span></div>
          <div class="stat-item"><span class="stat-label">Rating:</span><span class="stat-value">4.8 (127 Ulasan)</span></div>
          <div class="stat-item"><span class="stat-label">Persentasi Chat Dibalas:</span><span class="stat-value">99% (Hitungan Menit)</span></div>
          <div class="stat-item">
            <span class="stat-label">Bergabung:</span>
            <span class="stat-value"><?= formatTanggalIndonesia($data_seller['created_at']); ?></span>
          </div>
          <div class="stat-item"><span class="stat-label">Lokasi Toko:</span><span class="stat-value">Jakarta Utara</span></div>
        </div>
      </div>
    </section>

    <nav class="store-tabs">
      <div class="tab-item active" data-target="beranda">Beranda Toko</div>
      <div class="tab-item" data-target="produk">Semua Produk</div>
      <div class="tab-item" data-target="koleksi">Koleksi Kebaya</div>
      <div class="tab-item" data-target="ulasan">Ulasan Toko</div>
    </nav>

    <div id="tab-container">
      
      <section id="beranda" class="tab-content active">
        <div class="store-catalog-section">
          <div class="catalog-header"><h2>Produk Unggulan</h2></div>
          <div class="products-grid">
            <?php 
            if (mysqli_num_rows($query_unggulan) > 0):
                while ($row = mysqli_fetch_assoc($query_unggulan)): 
                    $foto_pakaian = !empty($row['foto_pakaian']) ? $row['foto_pakaian'] : 'default_pakaian.jpg';
            ?>
            <a href="detailproduk.php?id=<?= $row['id_pakaian']; ?>" class="product-card">
              <img src="images/<?= $foto_pakaian; ?>" alt="<?= htmlspecialchars($row['nama_pakaian']); ?>" class="product-card-image" />
              <div class="product-card-title"><?= htmlspecialchars($row['nama_pakaian']); ?></div>
              <div class="product-card-visitors">• 3k+ terjual</div>
              <div class="product-card-rating"><span>★</span> 4.8</div>
              <div class="product-card-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
            </a>
            <?php 
                endwhile;
            else:
            ?>
               <p style="grid-column: span 4; text-align: center; color: #6b7280; padding: 40px 0;">Belum ada produk unggulan di toko ini.</p>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <section id="produk" class="tab-content">
        <div class="store-catalog-section">
          <div class="catalog-header"><h2>Katalog Lengkap Toko</h2></div>
          <div class="products-grid">
            <?php 
            if (mysqli_num_rows($query_katalog_lengkap) > 0):
                while ($row = mysqli_fetch_assoc($query_katalog_lengkap)): 
                    $foto_pakaian = !empty($row['foto_pakaian']) ? $row['foto_pakaian'] : 'default_pakaian.jpg';
            ?>
            <a href="detailproduk.php?id=<?= $row['id_pakaian']; ?>" class="product-card">
              <img src="images/<?= $foto_pakaian; ?>" alt="<?= htmlspecialchars($row['nama_pakaian']); ?>" class="product-card-image" />
              <div class="product-card-title"><?= htmlspecialchars($row['nama_pakaian']); ?></div>
              <div class="product-card-visitors">• 100+ dilihat</div>
              <div class="product-card-rating"><span>★</span> 4.5</div>
              <div class="product-card-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
            </a>
            <?php 
                endwhile;
            else:
            ?>
               <p style="grid-column: span 4; text-align: center; color: #6b7280; padding: 40px 0;">Toko ini belum mengunggah katalog produk.</p>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <section id="koleksi" class="tab-content">
        <div class="store-catalog-section">
          <div class="catalog-header"><h2>Koleksi Kain & Kebaya</h2></div>
          <p style="text-align: center; color: #6b7280; padding: 60px 0;">Koleksi album pakaian adat sedang dipilah oleh admin Butik.</p>
        </div>
      </section>

      <section id="ulasan" class="tab-content">
        <div class="store-catalog-section">
          <div class="catalog-header"><h2>Ulasan Pembeli</h2></div>
          <div class="comments-only-wrapper">
            <?php foreach ($ulasan_pembeli as $ulasan): ?>
            <div class="comment-card" style="display: flex; gap: 15px; padding: 20px 0; border-bottom: 1px solid #f3f4f6;">
              <div class="comment-avatar" style="width: 44px; height: 44px; background-color: <?= $ulasan['bg_avatar']; ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; color: <?= $ulasan['color_avatar']; ?>;">
                <?= $ulasan['inisial']; ?>
              </div>
              <div class="comment-main" style="flex: 1;">
                <div class="comment-header" style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                  <span style="font-size: 14px; font-weight: 600;"><?= $ulasan['nama']; ?></span>
                  <span style="font-size: 12px; color: #9CA3AF;"><?= $ulasan['waktu']; ?></span>
                </div>
                <p style="font-size: 14px; color: #4B5563;"><?= $ulasan['teks']; ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      
    </div>
  </main>

  <script>
    const tabs = document.querySelectorAll('.tab-item');
    const contents = document.querySelectorAll('.tab-content');
    
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        const target = tab.getAttribute('data-target');
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        contents.forEach(content => content.classList.remove('active'));
        document.getElementById(target).classList.add('active');
      });
    });
  </script>
  </body>
</html>