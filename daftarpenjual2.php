<?php
// Memulai session untuk mengambil data dari langkah pertama
session_start();
require_once 'koneksi.php';

$error_message = "";

// Validasi pendaftaran tahap awal
if (!isset($_SESSION['reg_seller_email'])) {
    header("Location: daftarpenjual1.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $store_name  = trim($_POST['storeName'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $agree_terms = $_POST['agreeTerms'] ?? '';

    if (empty($store_name) || empty($address) || empty($description)) {
        $error_message = "Semua bidang formulir toko wajib diisi!";
    } elseif (empty($agree_terms)) {
        $error_message = "Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan.";
    } else {
        // Mulai transaksi database
        mysqli_begin_transaction($koneksi);

        try {
            // 1. Insert ke tabel users 
            // PERBAIKAN: Mengubah 'username' menjadi 'nama' sesuai error struktur field list tabel users Anda
            $query_user = "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'seller')"; 
            $stmt_user = mysqli_prepare($koneksi, $query_user);
            
            if (!$stmt_user) {
                throw new Exception("Gagal menyiapkan data user: " . mysqli_error($koneksi));
            }
            
            mysqli_stmt_bind_param($stmt_user, "sss", $_SESSION['reg_seller_fullname'], $_SESSION['reg_seller_email'], $_SESSION['reg_seller_password']);
            mysqli_stmt_execute($stmt_user);
            
            // Ambil ID User yang baru saja digenerate
            $id_user_baru = mysqli_insert_id($koneksi);
            mysqli_stmt_close($stmt_user);

            // 2. Insert ke tabel seller_profiles
            $query_seller = "INSERT INTO seller_profiles (id_user, nama_toko, link_eksternal) VALUES (?, ?, ?)";
            $stmt_seller = mysqli_prepare($koneksi, $query_seller);
            
            if (!$stmt_seller) {
                throw new Exception("Gagal menyiapkan data profil toko: " . mysqli_error($koneksi));
            }
            
            $link_eksternal = ""; 
            mysqli_stmt_bind_param($stmt_seller, "iss", $id_user_baru, $store_name, $link_eksternal);
            mysqli_stmt_execute($stmt_seller);
            mysqli_stmt_close($stmt_seller);

            // Jika semua query berhasil tanpa error, simpan permanen ke DB
            mysqli_commit($koneksi);

            // Set session sukses untuk halaman berhasil
            $_SESSION['user_terdaftar'] = true;

            // Hapus data temporary pendaftaran dari session agar bersih
            unset($_SESSION['reg_seller_fullname']);
            unset($_SESSION['reg_seller_email']);
            unset($_SESSION['reg_seller_phone']);
            unset($_SESSION['reg_seller_password']);

            // Mengarahkan langsung ke file sukses milik Anda
            header("Location: seller/berhasiljadipenjual.php");
            exit();

        } catch (Exception $e) {
            // Batalkan semua perubahan jika ada salah satu yang gagal
            mysqli_rollback($koneksi);
            $error_message = "Terjadi Kendala: " . $e->getMessage();
        }
    }
}

$old_store_name  = $_POST['storeName'] ?? '';
$old_address     = $_POST['address'] ?? '';
$old_description = $_POST['description'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Sebagai Penjual (Langkah 2) - Nadane</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
      * { margin: 0; padding: 0; box-sizing: border-box; }
      body { font-family: "Poppins", sans-serif; background-color: #F9F4E4; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 40px 20px; }
      .container { display: flex; justify-content: center; align-items: center; width: 100%; }
      .form-card { background-color: white; border-radius: 16px; padding: 45px 50px; width: 540px; max-width: 100%; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); border: 1px solid #000000; }
      .form-title { color: #8b3a3a; font-size: 24px; text-align: center; margin-bottom: 10px; font-weight: 600; }
      .form-subtitle { text-align: center; color: #333; font-size: 14px; margin-bottom: 30px; line-height: 1.6; }
      .form-group { margin-bottom: 20px; }
      .form-group label { display: block; color: #333; font-size: 14px; margin-bottom: 8px; font-weight: 500; }
      .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; font-family: "Poppins", sans-serif; }
      .form-group textarea { min-height: 100px; resize: vertical; }
      .form-group input:focus, .form-group textarea:focus { border-color: #8b3a3a; }
      .alert { padding: 12px; background-color: #fde8e8; color: #9b1c1c; border: 1px solid #f8b4b4; border-radius: 8px; font-size: 13px; margin-bottom: 20px; text-align: center; }
      .terms-section { margin-bottom: 20px; }
      .terms-section h3 { font-size: 14px; color: #333; margin-bottom: 12px; font-weight: 600; }
      .terms-box { background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; padding: 15px; font-size: 12px; color: #666; line-height: 1.6; max-height: 120px; overflow: hidden; position: relative; transition: max-height 0.4s ease; }
      .terms-box.expanded { max-height: 500px; overflow-y: auto; }
      .toggle-terms { background: none; border: none; color: #8b3a3a; font-size: 13px; font-weight: 600; cursor: pointer; padding: 8px 0; margin-top: 8px; display: flex; align-items: center; gap: 5px; }
      .checkbox-group { display: flex; align-items: flex-start; gap: 10px; margin-top: 15px; }
      .checkbox-group input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; margin-top: 2px; flex-shrink: 0; }
      .checkbox-group label { font-size: 13px; color: #333; cursor: pointer; line-height: 1.4; }
      .checkbox-group label a { color: #8b3a3a; text-decoration: none; font-weight: 600; }
      .submit-btn { width: 100%; padding: 15px; background-color: #8b3a3a; color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background-color 0.3s; margin-top: 15px; }
      .submit-btn:hover { background-color: #6d2d2d; }
      .submit-btn:disabled { background-color: #ccc; cursor: not-allowed; }
      @media (max-width: 576px) { .form-card { padding: 30px 20px; } }
    </style>
  </head>
  <body>

    <section class="container">
      <div class="form-card">
        <h1 class="form-title">Daftar Sebagai Penjual</h1>
        <p class="form-subtitle">
          Daftarkan diri Anda sebagai penjual dan hadirkan<br />
          koleksi terbaik pakaian adat Nusantara.
        </p>

        <?php if (!empty($error_message)): ?>
          <div class="alert"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form id="storeForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
          
          <div class="form-group">
            <label for="storeName">Nama toko</label>
            <input type="text" id="storeName" name="storeName" placeholder="Masukkan nama toko anda" value="<?php echo htmlspecialchars($old_store_name); ?>" required />
          </div>

          <div class="form-group">
            <label for="address">Alamat</label>
            <input type="text" id="address" name="address" placeholder="Masukkan alamat lengkap toko anda" value="<?php echo htmlspecialchars($old_address); ?>" required />
          </div>

          <div class="form-group">
            <label for="description">Deskripsi toko</label>
            <textarea id="description" name="description" placeholder="Berikan deskripsi tentang toko anda" required><?php echo htmlspecialchars($old_description); ?></textarea>
          </div>

          <div class="terms-section">
            <h3>Syarat dan Ketentuan</h3>
            <div class="terms-box" id="termsBox">
              <p class="terms-intro">Selamat datang di Nadane! Sebelum Anda mendaftar sebagai penjual, harap baca dan pahami Syarat dan Ketentuan berikut.</p>
              <p class="terms-title">Syarat & Ketentuan Penjual</p>
              <ol class="terms-list">
                <li>Data yang diberikan harus benar dan dapat dihubungi.</li>
                <li>Produk yang dijual harus berkaitan dengan pakaian adat Nusantara.</li>
                <li>Penjual bertanggung jawab atas kualitas produk dan komunikasi dengan pembeli.</li>
              </ol>
            </div>
            
            <button type="button" class="toggle-terms" id="toggleTerms">
              <span id="toggleText">Tampilkan lebih banyak</span>
              <span class="arrow">▼</span>
            </button>
          </div>

          <div class="checkbox-group">
            <input type="checkbox" id="agreeTerms" name="agreeTerms" required />
            <label for="agreeTerms">Saya telah membaca dan menyetujui <a href="#">Syarat dan Ketentuan</a></label>
          </div>

          <button type="submit" class="submit-btn" id="submitBtn" disabled>Daftar</button>
        </form>
      </div>
    </section>

    <script>
      const agreeCheckbox = document.getElementById("agreeTerms");
      const submitBtn     = document.getElementById("submitBtn");
      const toggleBtn     = document.getElementById("toggleTerms");
      const termsBox      = document.getElementById("termsBox");
      const toggleText    = document.getElementById("toggleText");

      toggleBtn.addEventListener("click", function () {
        termsBox.classList.toggle("expanded");
        if (termsBox.classList.contains("expanded")) {
          toggleText.textContent = "Tampilkan lebih sedikit";
        } else {
          toggleText.textContent = "Tampilkan lebih banyak";
        }
      });

      agreeCheckbox.addEventListener("change", function () {
        submitBtn.disabled = !this.checked;
      });
    </script>
  </body>
</html>