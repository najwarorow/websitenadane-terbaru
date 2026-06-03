<?php
// 1. Hubungkan dulu ke file koneksi database kamu agar variabel $koneksi dikenali
include "koneksi.php"; 

// Simulasi status login untuk ikon header (jika menggunakan session)
$is_logged_in = isset($_SESSION['id_user']) ? true : false;

// 2. Menangkap ID dari link yang diklik user (Logika Asli Kamu)
if (isset($_GET['id'])) {
    // Gunakan intval untuk memastikan ID yang masuk berupa angka aman
    $id_artikel = intval($_GET['id']);
    
    // Ambil data yang ID-nya cocok
    $query_artikel = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id_artikel = '$id_artikel'");
    $data_artikel = mysqli_fetch_assoc($query_artikel);
} else {
    // Antisipasi kalau user masuk tanpa ID, ambil artikel paling baru (LIMIT 1)
    $query_artikel = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id_artikel DESC LIMIT 1");
    $data_artikel = mysqli_fetch_assoc($query_artikel);
}

// Tambahan: Jika setelah dicari datanya tetap kosong (misal database kosong)
if (!$data_artikel) {
    echo "<script>
            alert('Maaf, artikel belum tersedia!');
            window.location.href='DaftarSemuaArtikel.php';
          </script>";
    exit;
}

// Atur cadangan jika foto sampul di database kosong
$foto = !empty($data_artikel['foto_sampul']) ? $data_artikel['foto_sampul'] : 'gambardikatalog.svg';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($data_artikel['judul']); ?> - Nadane</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* === REGULASI STYLE UTAMA === */
        :root {
            --primary-color: #7A2E2E;
            --secondary-color: #dbb13b; 
            --text-dark: #1E293B; 
            --text-muted: #64748B;
            --bg-light: #F8FAFC; 
            --shadow-sm: 0 2px 5px rgba(0, 0, 0, 0.05);
            --transition: all 0.25s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.8;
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
            box-shadow: var(--shadow-sm);
        }

        .logo img { width: 140px; height: auto; }
        .nav-menu ul { list-style: none; display: flex; gap: 30px; }
        .nav-menu ul li a { color: #424e60; text-decoration: none; font-weight: 500; font-size: 15px; }
        .nav-menu ul li a.active { font-weight: 700; color: #2C1414; }
        .header-right-zone { display: flex; align-items: center; gap: 20px; }
        
        .search-wrapper {
            display: flex; align-items: center; justify-content: space-between;
            width: 260px; height: 42px; background-color: #f7f9fa; 
            border: 1.5px solid #a0aab5; border-radius: 21px; padding: 0 4px 0 16px;
        }
        .search-wrapper .search-input { width: 100%; border: none; outline: none; font-size: 14px; background: transparent; }
        .search-wrapper .search-button { border: none; background-color: var(--secondary-color); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .search-wrapper .search-button img { width: 14px; height: 14px; filter: brightness(0) invert(1); }
        .nav-icons { display: flex; align-items: center; gap: 18px; }
        .nav-icons img { width: 24px; height: 24px; }

        /* === AREA KONTEN UTAMA ARTIKEL === */
        .main-container {
            max-width: 850px;
            margin: 40px auto 80px auto;
            padding: 0 24px;
        }

        /* Tombol Kembali */
        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 25px;
            transition: var(--transition);
        }
        .btn-kembali:hover {
            transform: translateX(-4px);
        }

        /* Judul & Info */
        .article-header h1 {
            font-family: "Inter", sans-serif;
            font-size: 2.3rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-bottom: 30px;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 15px;
        }
        .article-meta span i {
            color: var(--primary-color);
            margin-right: 6px;
        }

        /* Gambar Sampul Besar */
        .article-cover {
            width: 100%;
            max-height: 450px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 35px;
        }
        .article-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Isi Teks Artikel */
        .article-body {
            font-size: 1.05rem;
            color: #334155;
            text-align: justify;
        }

        @media (max-width: 768px) {
            header { flex-direction: column; gap: 15px; padding: 15px; }
            .article-header h1 { font-size: 1.75rem; }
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
                <li><a href="DaftarSemuaArtikel.php" class="active">Artikel Budaya</a></li>
                <li><a href="tentangkami.php">Tentang Kami</a></li>
                <li><a href="Bantuan.php">Bantuan</a></li>
            </ul>
        </nav>
        <div class="header-right-zone">
            <form action="katalog.php" method="GET" class="search-wrapper">
                <input type="search" class="search-input" placeholder="Cari produk..." name="search" required />
                <button type="submit" class="search-button"><img src="images/search.svg" alt="Cari" /></button>
            </form>
            <div class="nav-icons">
                <a href="<?= $is_logged_in ? 'keranjang.php' : 'login.php'; ?>"><img src="images/keranjang.svg" alt="Keranjang" /></a>
                <a href="<?= $is_logged_in ? 'dashboardProfilUser.php' : 'login.php'; ?>"><img src="images/profile.svg" alt="Profil" /></a>
            </div>
        </div>
    </header>

    <main class="main-container">
        
        <a href="DaftarSemuaArtikel.php" class="btn-kembali">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Artikel
        </a>

        <article>
            <div class="article-header">
                <h1><?php echo htmlspecialchars($data_artikel['judul']); ?></h1>
                
                <div class="article-meta">
                    <span><i class="fa-solid fa-user"></i> Penulis: Admin</span>
                    
                    <?php if(!empty($data_artikel['tanggal_dibuat'])): ?>
                        <span><i class="fa-solid fa-calendar-days"></i> <?php echo date('d M Y', strtotime($data_artikel['tanggal_dibuat'])); ?></span>
                    <?php endif; ?>
                    
                    <span><i class="fa-solid fa-location-dot"></i> Asal: <strong><?php echo htmlspecialchars($data_artikel['wilayah']); ?></strong></span>
                </div>
            </div>

            <div class="article-cover">
                <img src="images/<?php echo $foto; ?>" alt="<?php echo htmlspecialchars($data_artikel['judul']); ?>">
            </div>

            <div class="article-body">
                <?php echo nl2br(htmlspecialchars($data_artikel['konten'])); ?>
            </div>
        </article>

    </main>

</body>
</html>