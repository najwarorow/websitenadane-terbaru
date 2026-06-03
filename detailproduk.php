<?php
// 1. Hubungkan ke database dan mulai session
include "koneksi.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek status login user secara real
$is_logged_in = isset($_SESSION['id_user']); 
$id_user_aktif = $is_logged_in ? $_SESSION['id_user'] : 1; // Default 1 jika untuk testing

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

// 2. Tangkap parameter ID pakaian dari URL
if (isset($_GET['id'])) {
    $id_pakaian = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // 3. Ambil data pakaian adat yang sesuai dari database
    $query_produk = mysqli_query($koneksi, "SELECT * FROM pakaian_adat WHERE id_pakaian = '$id_pakaian'");
    $data_produk  = mysqli_fetch_assoc($query_produk);
    
    if (!$data_produk) {
        header("Location: Katalog.php");
        exit;
    }

    // 4. Ambil semua gambar dari tabel galeri_foto
    $query_galeri = mysqli_query($koneksi, "SELECT nama_file FROM galeri_foto WHERE id_pakaian = '$id_pakaian'");
    $list_foto = [];
    while ($row_galeri = mysqli_fetch_assoc($query_galeri)) {
        $list_foto[] = $row_galeri['nama_file'];
    }

    if (empty($list_foto)) {
        if (!empty($data_produk['foto_pakaian'])) {
            $list_foto[] = $data_produk['foto_pakaian'];
        } else {
            $list_foto[] = 'default_pakaian.jpg';
        }
    }

    // 5. Ambil informasi toko
    $id_seller = $data_produk['id_seller_profile'];
    $query_seller = mysqli_query($koneksi, "SELECT * FROM seller_profiles WHERE id_seller_profile = '$id_seller'");
    $data_seller = mysqli_fetch_assoc($query_seller);

    // 6. Ambil data rekomendasi produk serupa
    $id_kategori = $data_produk['id_kategori'];
    $query_rekomendasi = mysqli_query($koneksi, "SELECT * FROM pakaian_adat WHERE id_kategori = '$id_kategori' AND id_pakaian != '$id_pakaian' LIMIT 5");

} else {
    header("Location: Katalog.php");
    exit;
}

// Data review statis bawaan
$reviews = [
  [
    "nama" => "Siti Nurhaliza",
    "avatar" => "S",
    "bg" => "bg-siti",
    "tanggal" => "2 minggu yang lalu",
    "isi" => "Kebayanya sangat cantik dan berkualitas tinggi. Bahannya lembut dan nyaman dipakai.",
    "likes" => 12
  ],
  [
    "nama" => "Ayu Ting Ting",
    "avatar" => "A",
    "bg" => "bg-ayu",
    "tanggal" => "1 bulan yang lalu",
    "isi" => "Desainnya elegan dan modern. Cocok untuk acara formal.",
    "likes" => 8
  ],
  [
    "nama" => "Dewi Sandra",
    "avatar" => "D",
    "bg" => "bg-dewi",
    "tanggal" => "2 bulan yang lalu",
    "isi" => "Kualitas premium dengan harga yang sangat worth it.",
    "likes" => 15
  ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($data_produk['nama_pakaian']); ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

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
  background-color: #ffffff;
  color: #111827;
}

/* === HEADER NAVIGASI === */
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
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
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

/* ================= PRODUCT SECTION ================= */
.product-section{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:50px;
  padding: 50px 100px;
  align-items: start;
}

.product-images{
  display:flex;
  gap:16px;
  align-items: flex-start;
}

.thumbnail-column{
  display:flex;
  flex-direction:column;
  justify-content: flex-start;
  gap: 12px;
}

.thumbnail{
  width: 70px; 
  height: 85px; 
  border-radius:10px;
  object-fit:cover;
  cursor:pointer;
  border:2px solid transparent;
  background-color: #f3f4f6;
  transition: all 0.2s ease;
}

.thumbnail.active{
  border-color:#7A1E1E;
}

.main-image-container {
  width: 100%;
  max-width: 420px; 
  height: 350px; 
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.main-image{
  width:100%;
  height:100%;
  object-fit:cover;
}

.product-details h1{
  font-size:30px;
  margin-bottom:12px;
}

.current-price{
  font-size:26px;
  color:#8b1a1a;
  font-weight:700;
}

.rating-info{
  margin:15px 0;
  color:#6b7280;
  font-size:14px;
}

.stars{
  color:#f59e0b;
}

.size-options{
  display:flex;
  gap:12px;
  margin-top:12px;
}

.size-btn{
  width: 60px;
  height: 40px;
  border: 1.5px solid #cbd5e1;
  border-radius: 10px;
  background: #fff;
  font-family: 'Poppins', sans-serif;
  font-size: 16px;
  font-weight: 500;
  color: #0f172a;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.size-btn:hover {
  border-color: #7A1E1E;
}

.size-btn.active{
  background: #7A1E1E;
  color: #fff;
  border-color: #7A1E1E;
  font-weight: 600;
}

.material-info{
  margin:25px 0;
}

.material-info p {
  font-size: 15px;
  color: #4b5563;
  margin-top: 4px;
}

.action-buttons{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:15px;
  margin-top: 10px;
}

.btn-chat,
.btn-add-cart{
  width: 100%;
  padding:14px;
  border:none;
  border-radius:10px;
  font-weight:600;
  font-size:15px;
  cursor:pointer;
  display: inline-block;
  text-align: center;
  text-decoration: none;
}

.btn-chat{
  background:#7A1E1E;
  color:#fff;
}

.btn-add-cart{
  background:#d4a03a;
  color: #111827;
  transition: opacity 0.2s;
}

.btn-add-cart:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.box-edukasi-seller {
  margin-top: 25px;
  padding: 15px;
  background: #fdf5f5;
  border-left: 5px solid #7A1E1E;
  border-radius: 6px;
  font-size: 14px;
}

.box-edukasi-seller a {
  color: #7A1E1E;
  font-weight: 600;
  text-decoration: underline;
}

/* ================= DESCRIPTION & REVIEWS ================= */
.description-section{
  margin: 0 100px;
  padding: 35px;
  background: #f9fafb; 
  border-radius: 20px;
}

/* Tautan wrapper profil seller */
.seller-link-wrapper {
  text-decoration: none;
  color: inherit;
  display: flex;
  gap: 20px;
  align-items: center;
  width: 100%;
}

/* Bagian perbaikan: Saat di-hover, tulisan berubah warna tetapi GARIS BAWAH TETAP HILANG */
.seller-link-wrapper:hover h3 {
  color: #7A1E1E;
  text-decoration: none;
}

.seller-card{
  display:flex;
  gap:20px;
  align-items:center;
  padding-bottom:25px;
  border-bottom:1px solid #e5e7eb;
  margin-bottom:30px;
}

.seller-avatar img{
  width:60px;
  height:60px;
  border-radius:50%;
  object-fit: cover;
}

.product-description-content h3{
  margin-bottom:20px;
}

.product-description-content p{
  line-height:1.8;
  margin-bottom:18px;
  color:#4b5563;
}

.history-content-box {
  margin-top: 35px;
  padding: 25px;
  background: #fff;
  border-radius: 12px;
  border: 1px dashed #7A1E1E;
}

.reviews-section{
  margin:40px 100px;
}

.reviews-section h2{
  margin-bottom:30px;
}

.reviews-summary-container{
  display:grid;
  grid-template-columns:250px 1fr;
  gap:20px;
  margin-bottom:40px;
}

.rating-big-box,
.rating-bars-box{
  background:#f9fafb;
  padding:30px;
  border-radius:18px;
}

.rating-big-number{
  font-size:60px;
  font-weight:700;
}

.rating-bar-row{
  display:flex;
  align-items:center;
  gap:15px;
  margin-bottom:12px;
}

.bar-bg{
  flex:1;
  height:8px;
  background:#e5e7eb;
  border-radius:999px;
}

.bar-fill{
  height:100%;
  background:#d4a03a;
  border-radius:999px;
}

.review-item{
  border-top:1px solid #f3f4f6;
  padding:25px 0;
}

.review-user-header{
  display:flex;
  justify-content:space-between;
}

.user-info-meta{
  display:flex;
  gap:15px;
}

.user-avatar-circle{
  width:45px;
  height:45px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-weight:600;
}

.bg-siti{background:#7A1E1E;}
.bg-ayu{background:#9A3B3B;}
.bg-dewi{background:#B45309;}

.review-comment-text{
  margin-top:14px;
  color:#4b5563;
  line-height:1.7;
}

.review-actions{
  display:flex;
  gap:20px;
  margin-top:14px;
}

.action-btn-link{
  border:none;
  background:none;
  cursor:pointer;
  color:#6b7280;
}

.add-review-section{
  margin:0 100px 40px;
  background:#f9fafb;
  padding:35px;
  border-radius:20px;
}

.add-review-section h3{
  margin-bottom:20px;
}

.star-rating-picker{
  display:flex;
  gap:8px;
  font-size:26px;
  color:#d1d5db;
  cursor:pointer;
}

.star-rating-picker .active{
  color:#f59e0b;
}

.comment-input-wrapper textarea{
  width:100%;
  height:120px;
  border:1px solid #d1d5db;
  border-radius:10px;
  margin-top:10px;
  padding:15px;
  resize:none;
}

.btn-submit-review{
  margin-top:20px;
  padding:13px 30px;
  background:#7A1E1E;
  color:#fff;
  border:none;
  border-radius:10px;
  cursor:pointer;
}

/* ================= RECOMMENDATIONS & FOOTER ================= */
.recommendation-section{
  padding:50px 100px;
}

.products-grid{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:20px;
  margin-top:25px;
}

.product-card{
  text-decoration:none;
  color:#111827;
}

.product-card img{
  width:100%;
  height:200px;
  object-fit:cover;
  border-radius:14px;
}

.product-card-title{
  margin-top:12px;
  font-weight:600;
  font-size:14px;
}

.product-card-price{
  margin-top:6px;
  color:#d97706;
  font-weight:700;
  font-size:15px;
}

.more-products-container{
  display:flex;
  justify-content:center;
  margin-top:35px;
}

.btn-more-products{
  padding:14px 80px;
  border:none;
  border-radius:15px;
  background:#991b1b;
  color:#fff;
  font-size:16px;
  cursor:pointer;
}

footer{
  background:#832A2A;
  padding:60px 100px 30px;
  color:#fff;
  margin-top:60px;
}

.footer-grid{
  display:grid;
  grid-template-columns:2fr 1fr 1fr 1fr;
  gap:40px;
}

.footer-logo img{
  width:140px;
  margin-bottom:15px;
}

.footer-col h6{
  margin-bottom:14px;
  font-size:16px;
}

.footer-col a{
  display:block;
  color:#fff;
  text-decoration:none;
  margin-bottom:10px;
}

.footer-bottom{
  margin-top:35px;
  border-top:1px solid rgba(255,255,255,0.15);
  padding-top:18px;
  text-align:center;
}

/* ================= RESPONSIVE ================= */
@media(max-width:992px){
  header { padding: 15px 20px; }
  .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; margin: 0; padding: 0; }
  .nav-menu.active { display: block; }
  .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; }
  .header-right-zone { flex-grow: 1; justify-content: flex-end; }
  .search-wrapper { max-width: 250px; margin: 0; }
  .nav-icons .menu-icon { display: block; }

  .product-section{
    grid-template-columns:1fr;
    justify-items: center;
    padding: 20px;
  }
  .description-section, .reviews-section, .add-review-section, .recommendation-section {
    margin: 20px;
    padding: 20px;
  }
  .products-grid{
    grid-template-columns:repeat(2,1fr);
  }
  .reviews-summary-container{
    grid-template-columns:1fr;
  }
  .footer-grid{
    grid-template-columns:1fr;
  }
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

<main>

<section class="product-section">
<div class="product-images">
  <div class="thumbnail-column">
    <?php 
    $foto_kontainer = [];
    for ($i = 0; $i < 3; $i++) {
        if (isset($list_foto[$i])) {
            $foto_kontainer[] = $list_foto[$i];
        } else {
            $foto_kontainer[] = isset($list_foto[0]) ? $list_foto[0] : 'default_pakaian.jpg';
        }
    }

    foreach ($foto_kontainer as $index => $foto): 
    ?>
        <img src="images/<?= $foto; ?>" class="thumbnail <?= $index === 0 ? 'active' : ''; ?>">
    <?php endforeach; ?>
  </div>
  <div class="main-image-container">
    <img src="images/<?= isset($list_foto[0]) ? $list_foto[0] : 'default_pakaian.jpg'; ?>" class="main-image" id="mainImage">
  </div>
</div>

<div class="product-details">
  <h1><?= htmlspecialchars($data_produk['nama_pakaian']); ?></h1>

  <div>
    <span class="current-price">Rp <?= number_format($data_produk['harga'], 0, ',', '.'); ?></span>
  </div>

  <div class="rating-info">
    <div class="stars">★★★★★</div>
    4.8 | 127 Reviews | Stok Tersedia: <?= $data_produk['stok']; ?>
  </div>

  <div class="size-section">
    <label style="font-weight: 500; font-size: 15px;">Ukuran Tersedia</label>
    <div class="size-options">
      <button class="size-btn active" type="button">S</button>
      <button class="size-btn" type="button">M</button>
      <button class="size-btn" type="button">L</button>
      <button class="size-btn" type="button">XL</button>
    </div>
  </div>

  <div class="material-info">
    <strong>Asal Provinsi</strong>
    <p><?= htmlspecialchars($data_produk['asal_provinsi']); ?></p>
  </div>

  <div class="action-buttons">
    <button type="button" class="btn-chat">Chat Penjual</button>
    
    <button type="button" 
            id="btnTambahKeranjang" 
            data-id-pakaian="<?= $id_pakaian; ?>" 
            data-id-user="<?= $id_user_aktif; ?>" 
            class="btn-add-cart">
            Tambah ke Keranjang
    </button>
  </div>

  <?php if (!empty($data_produk['sejarah_produk'])): ?>
  <div class="box-edukasi-seller">
    <p>
      📖 <strong>Edukasi Budaya:</strong> Penasaran dengan filosofi baju ini? 
      <a href="#sejarah-toko-section">Baca Sejarah Pakaian Ini...</a>
    </p>
  </div>
  <?php endif; ?>

</div>
</section>

<section class="description-section">
<div class="seller-card">
  <a href="StoreProfileSeller.php?id_seller=<?= $id_seller; ?>" class="seller-link-wrapper">
    <div class="seller-avatar">
      <img src="images/<?= !empty($data_seller['logo_toko']) ? $data_seller['logo_toko'] : 'logodetailproduk.svg'; ?>" alt="Logo Toko">
    </div>
    <div>
      <h3><?= !empty($data_seller['nama_toko']) ? htmlspecialchars($data_seller['nama_toko']) : 'Butik Nusantara Heritage'; ?></h3>
      <p><?= !empty($data_seller['deskripsi_toko']) ? htmlspecialchars($data_seller['deskripsi_toko']) : 'Spesialis pakaian tradisional dan modern berkualitas premium.'; ?></p>
    </div>
  </a>
</div>

<div class="product-description-content">
  <h3>Deskripsi Produk</h3>
  <p><?= nl2br(htmlspecialchars($data_produk['deskripsi'])); ?></p>

  <?php if (!empty($data_produk['sejarah_produk'])): ?>
  <div id="sejarah-toko-section" class="history-content-box">
    <h3 style="color: #7A1E1E; margin-bottom: 10px;"><i class="fa-solid fa-scroll"></i> Asal-Usul & Filosofi Busana</h3>
    <p style="color: #374151; font-style: italic;">
      <?= nl2br(htmlspecialchars($data_produk['sejarah_produk'])); ?>
    </p>
  </div>
  <?php endif; ?>
</div>
</section>

<section class="reviews-section">
<h2>Reviews</h2>
<div class="reviews-summary-container">
  <div class="rating-big-box">
    <div class="rating-big-number">4.8</div>
    <div class="stars">★★★★★</div>
    <p>Berdasarkan 127 reviews</p>
  </div>

  <div class="rating-bars-box">
    <div class="rating-bar-row">
      <span>5 bintang</span>
      <div class="bar-bg">
        <div class="bar-fill" style="width:75%"></div>
      </div>
      <span>75%</span>
    </div>
    <div class="rating-bar-row">
      <span>4 bintang</span>
      <div class="bar-bg">
        <div class="bar-fill" style="width:15%"></div>
      </div>
      <span>15%</span>
    </div>
    <div class="rating-bar-row">
      <span>3 bintang</span>
      <div class="bar-bg">
        <div class="bar-fill" style="width:7%"></div>
      </div>
      <span>7%</span>
    </div>
  </div>
</div>

<?php foreach($reviews as $review): ?>
<div class="review-item">
  <div class="review-user-header">
    <div class="user-info-meta">
      <div class="user-avatar-circle <?= $review['bg']; ?>">
        <?= $review['avatar']; ?>
      </div>
      <div>
        <h4><?= $review['nama']; ?></h4>
        <div class="stars">★★★★★</div>
      </div>
    </div>
    <div><?= $review['tanggal']; ?></div>
  </div>
  <p class="review-comment-text">
    <?= $review['isi']; ?>
  </p>
  <div class="review-actions">
    <button class="action-btn-link" type="button">
      <i class="fa-regular fa-thumbs-up"></i> Suka (<?= $review['likes']; ?>)
    </button>
  </div>
</div>
<?php endforeach; ?>
</section>

<section class="add-review-section">
<h3>Masukkan Review</h3>
<div class="rating-input-wrapper">
  <label>Rating Anda</label>
  <div class="star-rating-picker" id="starPicker">
    <i class="fa-regular fa-star star" data-value="1"></i>
    <i class="fa-regular fa-star star" data-value="2"></i>
    <i class="fa-regular fa-star star" data-value="3"></i>
    <i class="fa-regular fa-star star" data-value="4"></i>
    <i class="fa-regular fa-star star" data-value="5"></i>
  </div>
</div>
<div class="comment-input-wrapper">
  <label>Review Anda</label>
  <textarea placeholder="Bagikan pengalaman Anda..."></textarea>
</div>
<button class="btn-submit-review" type="button">Kirim</button>
</section>

<section class="recommendation-section">
<h2>Rekomendasi Produk Serupa</h2>
<div class="products-grid">
  <?php 
  if (mysqli_num_rows($query_rekomendasi) > 0) {
      while ($rekomendasi = mysqli_fetch_assoc($query_rekomendasi)) {
          $img_rekomendasi = !empty($rekomendasi['foto_pakaian']) ? $rekomendasi['foto_pakaian'] : 'default_pakaian.jpg';
  ?>
      <a href="detailproduk.php?id=<?= $rekomendasi['id_pakaian']; ?>" class="product-card">
        <img src="images/<?= $img_rekomendasi; ?>">
        <div class="product-card-title"><?= htmlspecialchars($rekomendasi['nama_pakaian']); ?></div>
        <div class="stars">★ 4.8</div>
        <div class="product-card-price">Rp <?= number_format($rekomendasi['harga'], 0, ',', '.'); ?></div>
      </a>
  <?php 
      }
  } else {
      for($i=0; $i<2; $i++): 
  ?>
      <a href="#" class="product-card">
        <img src="images/<?= isset($list_foto[0]) ? $list_foto[0] : 'default_pakaian.jpg'; ?>">
        <div class="product-card-title">Produk Nadane Lainnya</div>
        <div class="stars">★ 4.5</div>
        <div class="product-card-price">Rp 250.000</div>
      </a>
  <?php 
      endfor;
  } 
  ?>
</div>
<div class="more-products-container">
  <button class="btn-more-products" type="button" onclick="window.location.href='Katalog.php'">Lihat Produk Lainnya</button>
</div>
</section>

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
// Logic Menu Hamburger Responsif
const menuIcon = document.querySelector('.menu-icon');
const navMenu = document.querySelector('.nav-menu');
if (menuIcon && navMenu) {
  menuIcon.addEventListener('click', () => {
    navMenu.classList.toggle('active');
  });
}

// Logic thumbnail gambar
const thumbnails = document.querySelectorAll('.thumbnail');
const mainImage = document.getElementById('mainImage');
thumbnails.forEach(thumb => {
  thumb.addEventListener('click',function(){
    thumbnails.forEach(t=>t.classList.remove('active'));
    this.classList.add('active');
    mainImage.src = this.src;
  });
});

// Logic pemilihan ukuran
const sizeButtons = document.querySelectorAll('.size-btn');
sizeButtons.forEach(btn => {
  btn.addEventListener('click', function() {
    sizeButtons.forEach(b => b.classList.remove('active'));
    this.classList.add('active');
  });
});

// Logic rating bintang
const stars = document.querySelectorAll('.star');
stars.forEach(star=>{
  star.addEventListener('click',function(){
    const rating = this.dataset.value;
    stars.forEach(s=>{
      if(s.dataset.value <= rating){
        s.classList.remove('fa-regular');
        s.classList.add('fa-solid','active');
      }else{
        s.classList.remove('fa-solid','active');
        s.classList.add('fa-regular');
      }
    });
  });
});

// Logic AJAX Tambah Ke Keranjang Tanpa Pindah Halaman
document.getElementById('btnTambahKeranjang').addEventListener('click', function() {
  const tombol = this;
  const idPakaian = tombol.dataset.idPakaian;
  const idUser = tombol.dataset.idUser;

  tombol.innerText = "Memasukkan...";
  tombol.disabled = true;

  fetch('proses_keranjang.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: `id_pakaian=${idPakaian}&id_user=${idUser}`
  })
  .then(response => response.text())
  .then(data => {
    if (data.trim() === "sukses") {
      alert("Produk berhasil ditambahkan ke keranjang belanja Anda!");
    } else {
      alert("Gagal menambahkan produk. Silakan coba kembali.");
    }
    tombol.innerText = "Tambah ke Keranjang";
    tombol.disabled = false;
  })
  .catch(error => {
    console.error('Error:', error);
    alert("Terjadi kesalahan jaringan.");
    tombol.innerText = "Tambah ke Keranjang";
    tombol.disabled = false;
  });
});
</script>

</body>
</html>