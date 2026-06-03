<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

// Proteksi halaman: Jika belum login, dialihkan ke loginuser.php
if (!isset($_SESSION['id_user'])) {
    header("Location: loginuser.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$foto_user = 'profile.svg'; 

// Ambil data foto profil user untuk header
$query_user = mysqli_query($koneksi, "SELECT foto_profil FROM users WHERE id_user = '$id_user'");
if ($data_user = mysqli_fetch_assoc($query_user)) {
    if (!empty($data_user['foto_profil']) && file_exists("images/" . $data_user['foto_profil'])) {
        $foto_user = $data_user['foto_profil'];
    }
}

// LOGIKA 1: Hapus item dari keranjang
if (isset($_GET['hapus'])) {
    $id_keranjang = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $query_hapus = "DELETE FROM keranjang WHERE id_keranjang = '$id_keranjang' AND id_user = '$id_user'";
    if (mysqli_query($koneksi, $query_hapus)) {
        header("Location: keranjang.php");
        exit;
    }
}

// LOGIKA 2: Update jumlah (quantity) via GET untuk mempermudah tombol + dan -
if (isset($_GET['update']) && isset($_GET['qty'])) {
    $id_keranjang = mysqli_real_escape_string($koneksi, $_GET['update']);
    $jumlah_baru = (int)$_GET['qty'];
    
    if ($jumlah_baru > 0) {
        $query_update = "UPDATE keranjang SET jumlah = '$jumlah_baru' WHERE id_keranjang = '$id_keranjang' AND id_user = '$id_user'";
        mysqli_query($koneksi, $query_update);
    } else {
        // Jika di-minus sampai 0, otomatis hapus
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang = '$id_keranjang' AND id_user = '$id_user'");
    }
    header("Location: keranjang.php");
    exit;
}

// QUERY UTAMA: Mengambil data keranjang dan detail pakaian adat
$query_keranjang = mysqli_query($koneksi, "
    SELECT 
        k.id_keranjang, 
        k.id_pakaian,
        k.jumlah, 
        p.nama_pakaian, 
        p.harga, 
        p.foto_pakaian,
        p.id_seller_profile
    FROM keranjang k
    LEFT JOIN pakaian_adat p ON k.id_pakaian = p.id_pakaian
    WHERE k.id_user = '$id_user'
");

if (!$query_keranjang) {
    die("Query Gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Nadane</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #F4F6F9; color: #111827; }
        img { cursor: pointer; }
        
        /* === HEADER NAVIGASI FIXED & SINKRON === */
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

        .logo { display: flex; align-items: center; flex-shrink: 0; }
        .logo img { width: 140px; height: auto; }

        .nav-menu { display: flex; align-items: center; justify-content: center; flex-grow: 1; padding: 0 30px; }
        .nav-menu ul { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
        .nav-menu ul li { white-space: nowrap; }
        .nav-menu ul li a { color: #424e60; text-decoration: none; font-weight: 500; font-size: 15px; transition: color 0.2s ease; }
        .nav-menu ul li a.active { font-weight: 700; color: #2C1414; }

        .header-right-zone { display: flex; align-items: center; gap: 20px; flex-shrink: 0; }
        .search-wrapper {
          display: flex; align-items: center; justify-content: space-between; width: 260px; height: 42px; background-color: #f7f9fa; border: 1.5px solid #a0aab5; border-radius: 21px; padding: 0 4px 0 16px; transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .search-wrapper:focus-within { border-color: #dbb13b; box-shadow: 0 0 8px rgba(219, 177, 59, 0.2); }
        .search-wrapper .search-input { width: 100%; border: none; outline: none; font-size: 14px; background: transparent; }
        .search-wrapper .search-button { border: none; background-color: #dbb13b; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; }
        .search-wrapper .search-button img { width: 14px; height: 14px; filter: brightness(0) invert(1); }

        .nav-icons { display: flex; align-items: center; gap: 18px; flex-shrink: 0; }
        .nav-icons .icon-link { display: flex; align-items: center; }
        .nav-icons img { width: 24px; height: 24px; }
        .nav-icons img.profile-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid #dbb13b; }

        /* === CART LAYOUT === */
        .cart-container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .cart-labels { display: flex; background: #fff; padding: 15px 20px; border-radius: 8px; font-size: 14px; color: #666; font-weight: 500; margin-bottom: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .lbl-produk { flex: 4; }
        .lbl-harga { flex: 2; text-align: center; }
        .lbl-jumlah { flex: 2; text-align: center; }
        .lbl-total { flex: 2; text-align: center; }
        .lbl-aksi { flex: 1; text-align: center; }

        .cart-card { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 15px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); display: flex; align-items: center; }
        .prod-details { flex: 4; display: flex; align-items: center; gap: 15px; }
        .prod-details img { width: 85px; height: 85px; object-fit: cover; border-radius: 6px; border: 1px solid #e0e0e0; }
        .prod-info-text { display: flex; flex-direction: column; gap: 5px; }
        .prod-name { font-weight: 600; color: #1C0D0D; font-size: 15px; }
        .prod-badge { background: #832A2A; color: white; font-size: 11px; padding: 3px 8px; border-radius: 4px; width: fit-content; font-weight: 500; display: inline-flex; align-items: center; gap: 5px; }

        .prod-price { flex: 2; text-align: center; font-size: 14px; color: #333; font-weight: 500; }
        .prod-quantity { flex: 2; display: flex; justify-content: center; align-items: center; }
        .qty-wrapper { display: flex; border: 1px solid #ccc; border-radius: 4px; overflow: hidden; background: #fff; }
        .qty-btn { background: #f9f9f9; border: none; width: 28px; height: 28px; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #555; text-decoration: none; }
        .qty-btn:hover { background: #eee; }
        .qty-num { width: 40px; height: 28px; text-align: center; border-left: 1px solid #ccc; border-right: 1px solid #ccc; border-top: none; border-bottom: none; font-size: 14px; font-weight: 500; background: transparent; }

        .prod-subtotal { flex: 2; text-align: center; font-size: 15px; font-weight: 600; color: #832A2A; }
        .prod-action { flex: 1; text-align: center; }
        .btn-delete { color: #999; text-decoration: none; font-size: 16px; transition: color 0.2s; }
        .btn-delete:hover { color: #832A2A; }

        .cart-summary-bar { background: #fff; border-radius: 8px; padding: 20px; margin-top: 25px; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; position: sticky; bottom: 0; border: 1px solid #e8e8e8; }
        .summary-left { color: #555; font-size: 15px; }
        .summary-right { display: flex; align-items: center; gap: 25px; }
        .total-amount { font-size: 22px; font-weight: 700; color: #832A2A; }
        .btn-checkout { background: #832A2A; color: white; border: none; padding: 12px 35px; border-radius: 6px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 15px; transition: background 0.2s; }
        .btn-checkout:hover { background: #682020; }

        .empty-cart { text-align: center; padding: 60px 0; background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }

        @media (max-width: 768px) {
            .cart-labels { display: none; }
            .cart-card { flex-direction: column; align-items: flex-start; gap: 15px; position: relative; }
            .prod-details, .prod-price, .prod-quantity, .prod-subtotal, .prod-action { width: 100%; text-align: left; justify-content: flex-start; flex: none; }
            .prod-price::before { content: "Harga: "; color: #777; }
            .prod-subtotal::before { content: "Subtotal: "; color: #777; font-weight: 400; }
            .prod-action { position: absolute; top: 20px; right: 20px; width: auto; }
            .cart-summary-bar { flex-direction: column; gap: 15px; align-items: flex-start; }
            .summary-right { width: 100%; justify-content: space-between; }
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
                <a href="keranjang.php" class="icon-link">
                    <img src="images/keranjang.svg" alt="Keranjang" />
                </a>
                <a href="dashboardProfilUser.php" class="icon-link">
                    <img src="images/<?php echo $foto_user; ?>" class="profile-avatar" alt="Profil" />
                </a>
            </div>
        </div>
    </header>

    <div class="cart-container">
        
        <?php if (mysqli_num_rows($query_keranjang) > 0): ?>
            
            <div class="cart-labels">
                <div class="lbl-produk">Produk</div>
                <div class="lbl-harga">Harga Satuan</div>
                <div class="lbl-jumlah">Jumlah</div>
                <div class="lbl-total">Total Harga</div>
                <div class="lbl-aksi">Aksi</div>
            </div>

            <?php 
            $total_belanja = 0;
            while($row = mysqli_fetch_assoc($query_keranjang)): 
                if (empty($row['nama_pakaian'])) continue;

                $subtotal = $row['harga'] * $row['jumlah'];
                $total_belanja += $subtotal;
                
                // AMBIL NAMA TOKO BERDASARKAN ID SELLER PROFILE YANG ADA DI PAKAIAN
                $id_seller_profile = $row['id_seller_profile'];
                $nama_toko = "Nadane Store"; // Default Fallback jika tidak ditemukan

                if (!empty($id_seller_profile)) {
                    $sub_query_toko = mysqli_query($koneksi, "
                        SELECT nama_toko FROM seller_profiles 
                        WHERE id_seller_profile = '$id_seller_profile' 
                        LIMIT 1
                    ");
                    
                    if($sub_query_toko && mysqli_num_rows($sub_query_toko) > 0){
                        $data_toko = mysqli_fetch_assoc($sub_query_toko);
                        if(!empty($data_toko['nama_toko'])) {
                            $nama_toko = $data_toko['nama_toko'];
                        }
                    }
                }
            ?>
                <div class="cart-card">
                    
                    <div class="prod-details">
                        <img src="images/<?php echo $row['foto_pakaian']; ?>" alt="Foto Produk">
                        <div class="prod-info-text">
                            <span class="prod-badge"><i class="fa-solid fa-store" style="font-size: 10px;"></i> <?php echo htmlspecialchars($nama_toko); ?></span>
                            <div class="prod-name"><?php echo htmlspecialchars($row['nama_pakaian']); ?></div>
                        </div>
                    </div>

                    <div class="prod-price">
                        Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                    </div>

                    <div class="prod-quantity">
                        <div class="qty-wrapper">
                            <a href="keranjang.php?update=<?php echo $row['id_keranjang']; ?>&qty=<?php echo $row['jumlah'] - 1; ?>" class="qty-btn">-</a>
                            <input type="text" class="qty-num" value="<?php echo $row['jumlah']; ?>" readonly>
                            <a href="keranjang.php?update=<?php echo $row['id_keranjang']; ?>&qty=<?php echo $row['jumlah'] + 1; ?>" class="qty-btn">+</a>
                        </div>
                    </div>

                    <div class="prod-subtotal">
                        Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                    </div>

                    <div class="prod-action">
                        <a href="keranjang.php?hapus=<?php echo $row['id_keranjang']; ?>" class="btn-delete" onclick="return confirm('Hapus produk ini dari keranjang?');" title="Hapus Item">
                            <i class="fa-regular fa-trash-can"></i>
                        </a>
                    </div>

                </div>
            <?php endwhile; ?>

            <div class="cart-summary-bar">
                <div class="summary-left">
                    <span>Melayani dengan sepenuh hati kebudayaan Indonesia.</span>
                </div>
                <div class="summary-right">
                    <div>
                        <span style="font-size: 14px; color: #666;">Total Belanja:</span>
                        <div class="total-amount">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></div>
                    </div>
                    <a href="checkout.php" class="btn-checkout">Checkout</a>
                </div>
            </div>

        <?php else: ?>
            <div class="empty-cart">
                <i class="fa-solid fa-basket-shopping" style="font-size: 60px; color: #d0d0d0; margin-bottom: 20px; display: block;"></i>
                <p style="color: #666; font-size: 16px;">Keranjang belanja Anda masih kosong.</p>
                <a href="katalog.php" style="color: #832A2A; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 10px;">Yuk, tengok Katalog Kebaya & Pakaian Adat</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>