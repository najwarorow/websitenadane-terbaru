<?php
// 1. WAJIB JALANKAN SESSION START DI PALING ATAS
session_start();

// HUBUNGKAN KE DATABASE
include "koneksi.php";

// Cek apakah user sudah login untuk navigasi icon
$is_logged_in = isset($_SESSION['id_user']); 

// AMBIL FOTO PROFIL DINAMIS
$foto_user = 'images/profile.svg';

if ($is_logged_in) {
    $id_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);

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

    $query_user = "SELECT foto_profil FROM $tabel_user WHERE id_user = '$id_user' LIMIT 1";
    $result_user = mysqli_query($koneksi, $query_user);

    if ($result_user && mysqli_num_rows($result_user) > 0) {
        $data_user = mysqli_fetch_assoc($result_user);

        if (!empty($data_user['foto_profil'])) {
            $nama_file = $data_user['foto_profil'];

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

// FILTER
$search_budaya = isset($_GET['search_budaya']) ? mysqli_real_escape_string($koneksi, $_GET['search_budaya']) : '';
$filter_wilayah = isset($_GET['wilayah']) ? mysqli_real_escape_string($koneksi, $_GET['wilayah']) : '';

// QUERY
$sql = "SELECT * FROM artikel WHERE 1=1";

if (!empty($search_budaya)) {
    $sql .= " AND (judul LIKE '%$search_budaya%' OR konten LIKE '%$search_budaya%')";
}

if (!empty($filter_wilayah)) {
    $sql .= " AND wilayah = '$filter_wilayah'";
}

$sql .= " ORDER BY id_artikel DESC";

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Artikel Budaya - Nadane</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>

:root{
    --primary-color:#7A2E2E;
    --primary-hover:#5A2121;
    --secondary-color:#dbb13b;
    --text-dark:#1E293B;
    --text-muted:#64748B;
    --bg-light:#F8FAFC;
    --shadow-sm:0 2px 5px rgba(0,0,0,0.05);
    --transition:all 0.25s ease;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins",sans-serif;
}

body{
    background-color:var(--bg-light);
    color:var(--text-dark);
    overflow-x:hidden;
}

/* HEADER */

header{
    background:#ffffff;
    width:100%;
    padding:20px 40px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:var(--shadow-sm);
}

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:140px;
}

.nav-menu{
    display:flex;
    align-items:center;
    justify-content:center;
    flex-grow:1;
    padding:0 30px;
}

.nav-menu ul{
    list-style:none;
    display:flex;
    gap:30px;
}

.nav-menu ul li a{
    color:#424e60;
    text-decoration:none;
    font-weight:500;
    font-size:15px;
}

.nav-menu ul li a.active{
    font-weight:700;
    color:#2C1414;
}

.header-right-zone{
    display:flex;
    align-items:center;
    gap:20px;
}

.search-wrapper{
    display:flex;
    align-items:center;
    justify-content:space-between;
    width:260px;
    height:42px;
    background-color:#f7f9fa;
    border:1.5px solid #a0aab5;
    border-radius:21px;
    padding:0 4px 0 16px;
}

.search-input{
    width:100%;
    border:none;
    outline:none;
    font-size:14px;
    background:transparent;
}

.search-button{
    border:none;
    background-color:var(--secondary-color);
    width:32px;
    height:32px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
}

.search-button img{
    width:14px;
    height:14px;
    filter:brightness(0) invert(1);
}

.nav-icons{
    display:flex;
    align-items:center;
    gap:18px;
}

.profile-avatar{
    width:32px;
    height:32px;
    border-radius:50%;
    object-fit:cover;
    border:1.5px solid var(--secondary-color);
}

/* HERO */

.hero-header{
    background:linear-gradient(to bottom, rgba(44,20,20,0.75), rgba(20,10,10,0.85)),
    url('images/bannerartikelbudaya.jpg') no-repeat center center/cover;

    padding:90px 24px 120px;
    text-align:center;
    color:#fff;
    border-bottom:4px solid var(--secondary-color);
}

.hero-content{
    max-width:750px;
    margin:auto;
}

.hero-content h1{
    font-size:2.6rem;
    margin-bottom:15px;
}

.hero-content p{
    color:#F1F5F9;
    line-height:1.6;
}

/* FILTER */

.search-filter-section{
    max-width:1050px;
    margin:-32px auto 40px;
    padding:0 24px;
}

.search-box-wrapper{
    background:#fff;
    padding:12px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

.budaya-form{
    display:grid;
    grid-template-columns:1.8fr 1.2fr auto;
    gap:12px;
}

.input-group{
    position:relative;
    display:flex;
    align-items:center;
}

.input-group i{
    position:absolute;
    left:16px;
    color:#94A3B8;
}

.budaya-form input,
.budaya-form select{
    width:100%;
    padding:14px 16px 14px 44px;
    border:1.5px solid #E2E8F0;
    border-radius:10px;
    outline:none;
}

.btn-filter{
    background-color:var(--primary-color);
    color:#fff;
    border:none;
    padding:0 28px;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

/* CONTAINER */

.container{
    max-width:1050px;
    margin:auto;
    padding:0 24px 60px;
}

.section-info{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.grid-artikel{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:28px;
}

/* CARD */

.card-artikel{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:var(--shadow-sm);
    display:flex;
    flex-direction:column;
}

.card-img-wrapper{
    position:relative;
    width:100%;
    height:200px;
}

.card-artikel img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.badge-wilayah{
    position:absolute;
    top:14px;
    left:14px;
    background:#fff;
    color:var(--primary-color);
    padding:5px 12px;
    border-radius:6px;
    font-size:0.75rem;
    font-weight:600;
}

.card-content{
    padding:20px;
    display:flex;
    flex-direction:column;
    flex-grow:1;
}

.card-content h3{
    font-size:1.15rem;
    margin-bottom:10px;
}

.card-snippet{
    font-size:0.85rem;
    color:var(--text-muted);
    line-height:1.6;
    margin-bottom:18px;
}

.btn-baca{
    margin-top:auto;
    display:block;
    background-color:var(--primary-color);
    color:#fff;
    text-decoration:none;
    padding:10px;
    text-align:center;
    border-radius:8px;
    font-weight:600;
}

/* FOOTER */

footer.site-footer{
    margin-top:80px;
    padding:60px 100px 30px;
    background-color:#832A2A;
    color:#ffffff;
}

.footer-grid{
    display:grid;
    grid-template-columns:2.2fr 1fr 1fr 1fr;
    gap:50px;
}

.footer-logo img{
    width:140px;
    margin-bottom:15px;
}

.footer-col small{
    display:block;
    font-size:13px;
    color:rgba(255,255,255,0.85);
    line-height:1.6;
}

.footer-col h6{
    margin-bottom:20px;
    font-size:16px;
    font-weight:600;
}

.footer-col a{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    color:rgba(255,255,255,0.9);
    text-decoration:none;
    margin-bottom:12px;
}

.footer-bottom{
    margin-top:50px;
    border-top:1.5px solid rgba(255,255,255,0.3);
    padding-top:25px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    font-size:13px;
}

.footer-bottom a{
    color:#fff;
    text-decoration:none;
}

@media(max-width:768px){

    header{
        flex-direction:column;
        gap:15px;
        padding:15px;
    }

    .header-right-zone{
        width:100%;
        justify-content:center;
    }

    .budaya-form{
        grid-template-columns:1fr;
    }

    footer.site-footer{
        padding:40px 20px 20px;
    }

    .footer-grid{
        grid-template-columns:1fr;
        gap:30px;
    }
}

</style>
</head>

<body>

<header>

    <div class="logo">
        <a href="homepage.php">
            <img src="images/NADANE.png" alt="Logo NADANE"/>
        </a>
    </div>

    <nav class="nav-menu">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="katalog.php">Katalog</a></li>
            <li><a href="DaftarSemuaArtikel.php" class="active">Artikel Budaya</a></li>
            <li><a href="tentangkami.php">Tentang Kami</a></li>
            <li><a href="Bantuan.php">Bantuan</a></li>
        </ul>
    </nav>

    <div class="header-right-zone">

        <form action="katalog.php" method="GET" class="search-wrapper">
            <input type="search" class="search-input" placeholder="Cari produk..." name="search" required>

            <button type="submit" class="search-button">
                <img src="images/search.svg" alt="Cari">
            </button>
        </form>

        <div class="nav-icons">

            <a href="<?= $is_logged_in ? 'keranjang.php' : 'login.php'; ?>">
                <img src="images/keranjang.svg" width="24">
            </a>

            <a href="<?= $is_logged_in ? 'dashboardProfilUser.php' : 'login.php'; ?>">
                <img src="<?= $foto_user; ?>" class="profile-avatar">
            </a>

        </div>

    </div>

</header>

<section class="hero-header">
    <div class="hero-content">
        <h1>Edukasi Pakaian Adat Nusantara</h1>

        <p>
            Eksplorasi mahakarya budaya, sejarah autentik,
            dan filosofi luhur busana tradisional Indonesia.
        </p>
    </div>
</section>

<section class="search-filter-section">

    <div class="search-box-wrapper">

        <form action="" method="GET" class="budaya-form">

            <div class="input-group">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search_budaya"
                    placeholder="Cari nama pakaian..."
                    value="<?= htmlspecialchars($search_budaya); ?>"
                >
            </div>

            <div class="input-group">
                <i class="fa-solid fa-location-dot"></i>

                <select name="wilayah">
                    <option value="">Semua Wilayah</option>
                    <option value="Jawa Barat">Jawa Barat</option>
                    <option value="Jawa Tengah">Jawa Tengah</option>
                    <option value="Jawa Timur">Jawa Timur</option>
                    <option value="Sumatera Utara">Sumatera Utara</option>
                </select>
            </div>

            <button type="submit" class="btn-filter">
                Cari Sejarah
            </button>

        </form>

    </div>

</section>

<main class="container">

    <div class="section-info">
        <h2>
            Daftar Pakaian Tradisional
            (<?= mysqli_num_rows($query); ?>)
        </h2>
    </div>

    <div class="grid-artikel">

        <?php
        if(mysqli_num_rows($query) > 0){

            while($row = mysqli_fetch_assoc($query)){

                $foto = !empty($row['foto_sampul'])
                    ? $row['foto_sampul']
                    : 'gambardikatalog.svg';
        ?>

        <div class="card-artikel">

            <div class="card-img-wrapper">

                <span class="badge-wilayah">
                    <?= htmlspecialchars($row['wilayah']); ?>
                </span>

                <img
                    src="images/<?= $foto; ?>"
                    alt="<?= htmlspecialchars($row['judul']); ?>"
                >

            </div>

            <div class="card-content">

                <h3><?= htmlspecialchars($row['judul']); ?></h3>

                <p class="card-snippet">
                    <?= substr(strip_tags($row['konten']),0,120); ?>...
                </p>

                <a
                    href="DetailArtikel.php?id=<?= $row['id_artikel']; ?>"
                    class="btn-baca"
                >
                    Baca Selengkapnya
                </a>

            </div>

        </div>

        <?php
            }
        }
        ?>

    </div>

</main>

<footer class="site-footer" role="contentinfo">

    <div class="footer-grid">

        <div class="footer-col">

            <div class="footer-logo">
                <img src="images/NADANE.png" alt="Logo Nadane">
            </div>

            <small>
                Nadane hadir untuk melestarikan keindahan pakaian adat Nusantara.
                Dengan katalog online dan media edukasi, kami mengajak Anda
                mengenal dan mencintai warisan budaya Indonesia.
            </small>

        </div>

        <div class="footer-col">

            <h6>Navigasi Cepat</h6>

            <a href="index.php">Beranda</a>
            <a href="katalog.php?focus=search">Pencarian</a>
            <a href="katalog.php">Katalog produk</a>
            <a href="register.php">Bergabung</a>
            <a href="tentangkami.php">Tentang kami</a>
            <a href="daftarpenjual1.html">Jadi penjual</a>
            <a href="Bantuan.php">Bantuan</a>

        </div>

        <div class="footer-col">

            <h6>Ikuti Kami</h6>

            <a href="https://wa.me/081234839603" target="_blank">
                <i class="fa-brands fa-whatsapp" style="color:#25D366;"></i>
                WhatsApp
            </a>

            <a href="https://t.me/nadane" target="_blank">
                <i class="fa-brands fa-telegram" style="color:#26A5E4;"></i>
                Telegram
            </a>

            <a href="https://www.instagram.com/nmiyung" target="_blank">
                <i class="fa-brands fa-instagram" style="color:#E1306C;"></i>
                Instagram
            </a>

            <a href="https://facebook.com" target="_blank">
                <i class="fa-brands fa-facebook" style="color:#1877F2;"></i>
                Facebook
            </a>

        </div>

        <div class="footer-col">

            <h6>Kontak</h6>

            <a href="tel:+6281234623303">
                <i class="fa-solid fa-phone"></i>
                +6281234623303
            </a>

            <a href="mailto:nadane@gmail.com">
                <i class="fa-solid fa-envelope"></i>
                nadane@gmail.com
            </a>

        </div>

    </div>

    <div class="footer-bottom">

        <span>
            © <?= date('Y'); ?> Nadane. All rights reserved.
        </span>

        <span>|</span>

        <a href="syarat-ketentuan.php">
            Syarat & Ketentuan
        </a>

        <span>|</span>

        <a href="kebijakan-privasi.php">
            Kebijakan Privasi
        </a>

    </div>

</footer>

</body>
</html>