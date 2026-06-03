<?php
// 1. PENGATURAN ERROR & SESSION
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php';

// 2. CEK PROTEKSI LOGIN
$is_logged_in = isset($_SESSION['login']) && $_SESSION['login'] === true; 
if (!$is_logged_in) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='loginuser.php';</script>";
    exit();
}

$id_user = $_SESSION['id_user'];

// 3. AMBIL DATA USER AKTIF DARI DATABASE
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
if (!$query) {
    die("Gagal mengambil data dari database. Error: " . mysqli_error($koneksi));
}
$user = mysqli_fetch_assoc($query);

// LOGIKA FOTO DEFAULT
$foto_profil = "images/profile.svg"; 
if (!empty($user['foto_profil']) && file_exists("images/" . $user['foto_profil'])) {
    $foto_profil = "images/" . $user['foto_profil'];
}

// 4. PROSES UPDATE PROFIL SAAT TOMBOL SIMPAN DIKLIK
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['fullName']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    
    $nama_file_baru = $user['foto_profil']; 

    if (isset($_FILES['foto_input']) && $_FILES['foto_input']['error'] === 0) {
        $nama_file = $_FILES['foto_input']['name'];
        $ukuran_file = $_FILES['foto_input']['size'];
        $tmp_name = $_FILES['foto_input']['tmp_name'];
        
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'svg', 'webp'];
        $ekstensi_file = explode('.', $nama_file);
        $ekstensi_file = strtolower(end($ekstensi_file));
        
        if (in_array($ekstensi_file, $ekstensi_valid)) {
            if ($ukuran_file <= 2000000) {
                $nama_file_baru = "profile_" . $id_user . "_" . time() . "." . $ekstensi_file;
                
                if (move_uploaded_file($tmp_name, "images/" . $nama_file_baru)) {
                    if (!empty($user['foto_profil']) && $user['foto_profil'] != "profile.svg" && file_exists("images/" . $user['foto_profil'])) {
                        unlink("images/" . $user['foto_profil']);
                    }
                }
            } else {
                echo "<script>alert('Ukuran gambar terlalu besar! Maksimal ukuran adalah 2MB.');</script>";
            }
        } else {
            echo "<script>alert('Format file tidak didukung! Gunakan format JPG, JPEG, PNG, WEBP, atau SVG.');</script>";
        }
    }

    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $update_query = mysqli_query($koneksi, "UPDATE users SET nama = '$nama', email = '$email', password = '$password_hash', foto_profil = '$nama_file_baru' WHERE id_user = '$id_user'");
    } else {
        $update_query = mysqli_query($koneksi, "UPDATE users SET nama = '$nama', email = '$email', foto_profil = '$nama_file_baru' WHERE id_user = '$id_user'");
    }

    if ($update_query) {
        $_SESSION['nama'] = $nama; 
        echo "<script>
                alert('Perubahan berhasil disimpan');
                window.location='dashboardProfilUser.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal mengupdate profil: " . mysqli_real_escape_string($koneksi, mysqli_error($koneksi)) . "');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Pengguna - Nadane</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: "Poppins", sans-serif; background-color: #F9F4E4; color: #7a3a2a; }
    img { cursor: pointer; }
    
    /* === HEADER STYLE === */
    header { background: #ffffff; width: 100%; padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); }
    .logo { display: flex; align-items: center; flex-shrink: 0; }
    .logo img { width: 140px; height: auto; }
    .nav-menu { display: flex; align-items: center; justify-content: center; flex-grow: 1; padding: 0 30px; }
    .nav-menu ul { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
    .nav-menu ul li { white-space: nowrap; }
    .nav-menu ul li a { color: #424e60; text-decoration: none; font-weight: 500; font-size: 15px; transition: color 0.2s ease; }
    .nav-menu ul li a.active { font-weight: 700; color: #2C1414; }
    
    .header-right-zone { display: flex; align-items: center; gap: 20px; flex-shrink: 0; }
    .search-wrapper { display: flex; align-items: center; justify-content: space-between; width: 260px; height: 42px; background-color: #f7f9fa; border: 1.5px solid #a0aab5; border-radius: 21px; padding: 0 4px 0 16px; transition: border-color 0.3s ease, box-shadow 0.3s ease; }
    .search-wrapper:focus-within { border-color: #dbb13b; box-shadow: 0 0 8px rgba(219, 177, 59, 0.2); }
    .search-input { width: 100%; border: none; outline: none; font-size: 14px; background: transparent; }
    .search-button { border: none; background-color: #dbb13b; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; }
    .search-button img { width: 14px; height: 14px; filter: brightness(0) invert(1); }
    .nav-icons { display: flex; align-items: center; gap: 18px; flex-shrink: 0; }
    .nav-icons .icon-link { display: flex; align-items: center; }
    .nav-icons img { width: 24px; height: 24px; }
    .nav-icons img.profile-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; display: block; border: 1.5px solid #dbb13b; }
    .nav-icons .menu-icon { display: none; }

    /* === CONTENT STYLE === */
    .container { max-width: 960px; margin: 40px auto 0; padding: 0 20px 40px; }
    h2 { font-weight: 700; font-size: 27px; margin-bottom: 16px; color: #7a3a2a; }
    
    /* Card Atas (Info Foto) - Kotak Melengkung Lembut */
    .profile-card { background: #ffffff; padding: 20px 24px; border-radius: 16px; display: flex; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 32px; border: 1px solid #eef0f2; }
    .profile-pic-wrapper { position: relative; display: inline-block; width: 80px; height: 80px; flex-shrink: 0; cursor: pointer; }
    .profile-card img.avatar-preview { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display: block; }
    .edit-icon { position: absolute; bottom: 0; right: 0; width: 28px; height: 28px; background: #dbb13b; border-radius: 50%; border: 2px solid white; display: flex; justify-content: center; align-items: center; }
    .edit-icon svg { width: 16px; height: 16px; fill: #7a3a2a; }
    .profile-info { margin-left: 24px; }
    .profile-info h3 { margin: 0; font-size: 22px; font-weight: 700; color: #1a1a1a; }
    .profile-info p { margin: 4px 0 0 0; font-weight: 400; font-size: 14px; color: #707070; }
    
    .profile-edit { display: flex; gap: 24px; flex-wrap: wrap; align-items: flex-start; }
    
    /* Card Kiri (Form) - Dibuat Kotak Melengkung Lembut (Bukan Oval Lonjong) */
    .edit-profile { flex: 1; min-width: 280px; background: #ffffff; border-radius: 16px; padding: 26px 28px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
    .edit-profile h4 { margin-top: 0; margin-bottom: 24px; font-weight: 700; font-size: 18px; color: #dbb13b; }
    label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; color: #000; }
    input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #cfcfcf; font-size: 14px; margin-bottom: 20px; outline: none; box-sizing: border-box; color: #333; }
    
    /* === TOMBOL DI KANAN & OVAL PILL (IMAGE_F7829F) === */
    .btn-container { display: flex; gap: 14px; margin-top: 25px; justify-content: flex-end; }
    .btn-save { background-color: #832A2A; border: none; color: white; padding: 12px 32px; border-radius: 30px; font-weight: 500; cursor: pointer; font-size: 15px; box-shadow: 0 4px 10px rgba(131, 42, 42, 0.15); transition: background 0.2s; font-family: "Poppins", sans-serif; }
    .btn-save:hover { background-color: #692121; }
    .btn-cancel { background: #ffffff; border: 1.5px solid #000000; padding: 12px 38px; border-radius: 30px; font-weight: 500; cursor: pointer; font-size: 15px; text-decoration: none; display: inline-block; color: #000000; text-align: center; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); transition: background 0.2s; font-family: "Poppins", sans-serif; }
    .btn-cancel:hover { background: #f5f5f5; }
    
    /* === Card Kanan (Pengaturan) - Kotak Melengkung Lembut === */
    .account-settings-wrapper { width: 280px; }
    .account-settings { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); padding: 24px 0 0 0; font-size: 14px; border: 1px solid #edf0f2; overflow: hidden; }
    .account-settings h5 { margin: 0 0 20px 24px; font-weight: 700; font-size: 18px; color: #000000; letter-spacing: -0.3px; }
    
    /* Baris Kontainer Menu */
    .account-settings .option { padding: 16px 24px; border-top: 1px solid #f0f2f5; text-decoration: none; display: flex; justify-content: space-between; align-items: center; color: #444444; font-weight: 400; font-size: 15px; transition: background 0.2s; }
    .account-settings .option:hover { background-color: #f8f9fa; }
    
    /* Icon Panah Kanan Tajam Lurus Hitam */
    .account-settings .option .arrow-figma { width: 18px; height: 18px; fill: none; stroke: #000000; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.2s ease; }
    .account-settings .option:hover .arrow-figma { transform: translateX(3px); }
    
    /* Spesifik Menu Keluar Merah */
    .account-settings .logout { color: #832A2A; font-weight: 500; }
    .account-settings .logout .logout-figma-icon { width: 22px; height: 22px; fill: none; stroke: #832A2A; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .account-settings .logout:hover { background-color: #fdf5f5; }
    
    /* === FOOTER STYLE === */
    footer.site-footer { margin-top: 80px; padding: 60px 100px 30px; background-color: #832A2A; color: #ffffff; }
    .footer-grid { display: grid; grid-template-columns: 2.2fr 1fr 1fr 1fr; gap: 50px; text-align: left; }
    .footer-logo img { width: 140px; height: auto; margin-bottom: 15px; }
    .footer-col small { display: block; font-size: 13px; color: rgba(255, 255, 255, 0.85); line-height: 1.6; }
    .footer-col h6 { margin-bottom: 20px; font-size: 16px; font-weight: 600; color: #ffffff; }
    .footer-col a { display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255, 255, 255, 0.9); text-decoration: none; margin-bottom: 12px; }
    .footer-bottom { margin-top: 50px; border-top: 1.5px solid rgba(255, 255, 255, 0.3); padding-top: 25px; display: flex; justify-content: center; align-items: center; gap: 15px; font-size: 13px; }
    .footer-bottom a { color: #fff; text-decoration: none; }
    .footer-bottom .divider { color: rgba(255, 255, 255, 0.5); }
    
    @media (max-width: 992px) {
        header { padding: 15px 20px; }
        .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; background: #ffffff; display: none; margin: 0; padding: 0; }
        .nav-menu.active { display: block; }
        .nav-menu ul { flex-direction: column; padding: 20px; gap: 15px; }
        .header-right-zone { flex-grow: 1; justify-content: flex-end; }
        .search-wrapper { max-width: 250px; margin: 0; }
        .nav-icons .menu-icon { display: block; }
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
        <img src="<?= $foto_profil; ?>" alt="Profil" class="profile-avatar" />
      </a>
      <img src="images/hamburger.svg" alt="Menu" class="menu-icon" />
    </div>
  </div>
</header>

  <form action="" method="POST" enctype="multipart/form-data">
    <div class="container">
      <h2>Profil Pengguna</h2>
      
      <div class="profile-card">
        <input type="file" id="foto_input" name="foto_input" accept="image/*" style="display: none;" />
        
        <div class="profile-pic-wrapper" id="pilih_foto_btn">
          <img src="<?= $foto_profil; ?>" alt="Foto Profil" class="avatar-preview" id="avatar_image" />
          <div class="edit-icon" title="Edit Foto Profil">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path d="M12 20h9" stroke="#7a3a2a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" stroke="#7a3a2a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
        </div>
        <div class="profile-info">
          <h3><?= !empty($user['nama']) ? htmlspecialchars($user['nama']) : 'Pengguna Baru'; ?></h3>
          <p><?= !empty($user['email']) ? htmlspecialchars($user['email']) : 'Belum ada email'; ?></p>
        </div>
      </div>

      <div class="profile-edit">
        <div class="edit-profile">
          <h4>Edit Profile</h4>
          
          <label for="fullName">Nama Lengkap</label>
          <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($user['nama']); ?>" required />

          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required />

          <label for="password">Kata sandi</label>
          <input type="password" id="password" name="password" placeholder="Masukkan kata sandi baru" />
          <span style="display: block; font-size: 11px; color: #888; margin-top: -14px; margin-bottom: 20px;">
            *Kosongkan jika tidak berniat mengganti password.
          </span>

          <div class="btn-container">
            <button type="submit" name="simpan" class="btn-save">Simpan Perubahan</button>
            <a href="index.php" class="btn-cancel">Batal</a>
          </div>
        </div>

        <div class="account-settings-wrapper">
          <div class="account-settings">
            <h5>Pengaturan Akun</h5>
            
            <a href="daftarpenjual1.php" class="option">
              <div class="opt-left">
                <span>Menjadi penjual</span>
              </div>
              <svg class="arrow-figma" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </a>
            
            <a href="dashboardProfilUser.php" class="option">
              <div class="opt-left">
                <span>Ubah kata sandi</span>
              </div>
              <svg class="arrow-figma" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </a>
            
            <a href="logout.php" class="option logout" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
              <div class="opt-left">
                <span>Keluar</span>
              </div>
              <svg class="logout-figma-icon" viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>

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
    const pilihFotoBtn = document.getElementById('pilih_foto_btn');
    const fotoInput = document.getElementById('foto_input');
    const avatarImage = document.getElementById('avatar_image');

    if (pilihFotoBtn && fotoInput) {
      pilihFotoBtn.addEventListener('click', () => {
        fotoInput.click();
      });

      fotoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            avatarImage.setAttribute('src', e.target.result);
          }
          reader.readAsDataURL(file);
        }
      });
    }
    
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