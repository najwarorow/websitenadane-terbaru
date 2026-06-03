<?php
// Memulai session untuk pendaftaran bertahap
session_start();

// Menyertakan file koneksi database Anda
require_once 'koneksi.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname         = trim($_POST['fullname'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm-password'] ?? '';

    if (empty($fullname) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $error_message = "Semua bidang formulir wajib diisi!";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format alamat email tidak valid!";
    } 
    elseif ($password !== $confirm_password) {
        $error_message = "Konfirmasi kata sandi tidak cocok!";
    } 
    elseif (strlen($password) < 6) {
        $error_message = "Kata sandi harus minimal 6 karakter!";
    } 
    else {
        // PERBAIKAN: Menggunakan $koneksi sesuai file koneksi.php Anda
        $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE email = ?");
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error_message = "Email sudah terdaftar! Gunakan email lain.";
            } else {
                // Menyimpan data ke session untuk langkah ke-2
                $_SESSION['reg_seller_fullname'] = $fullname;
                $_SESSION['reg_seller_email']    = $email;
                $_SESSION['reg_seller_phone']    = $phone;
                $_SESSION['reg_seller_password'] = password_hash($password, PASSWORD_BCRYPT);

                header("Location: daftarpenjual2.php");
                exit();
            }
            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Terjadi kesalahan koneksi atau struktur tabel pada sistem database.";
        }
    }
}

$old_fullname = $_POST['fullname'] ?? '';
$old_email    = $_POST['email'] ?? '';
$old_phone    = $_POST['phone'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Sebagai Penjual - Nadane</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
      * { margin: 0; padding: 0; box-sizing: border-box; }
      body { font-family: "Poppins", sans-serif; background-color: #F9F4E4; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 40px 20px; }
      .form-card { background-color: white; border-radius: 16px; padding: 45px 50px; width: 540px; max-width: 100%; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); border: 1px solid #000000; }
      .form-title { color: #8b3a3a; font-size: 24px; text-align: center; margin-bottom: 10px; font-weight: 600; }
      .form-subtitle { text-align: center; color: #333; font-size: 14px; margin-bottom: 30px; line-height: 1.6; }
      .form-group { margin-bottom: 20px; }
      .form-group label { display: block; color: #333; font-size: 14px; margin-bottom: 8px; font-weight: 500; }
      .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; }
      .form-group input:focus { border-color: #8b3a3a; }
      .alert { padding: 12px; background-color: #fde8e8; color: #9b1c1c; border: 1px solid #f8b4b4; border-radius: 8px; font-size: 13px; margin-bottom: 20px; text-align: center; }
      .submit-btn { width: 100%; padding: 15px; background-color: #8b3a3a; color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background-color 0.3s; margin-top: 10px; }
      .submit-btn:hover { background-color: #6d2d2d; }
      @media (max-width: 576px) { .form-card { padding: 30px 20px; } }
    </style>
  </head>
  <body>

    <div class="form-card">
      <h1 class="form-title">Daftar Sebagai Penjual</h1>
      <p class="form-subtitle">
        Daftarkan diri Anda sebagai penjual dan hadirkan<br />
        koleksi terbaik pakaian adat Nusantara.
      </p>

      <?php if (!empty($error_message)): ?>
        <div class="alert"><?php echo $error_message; ?></div>
      <?php endif; ?>

      <form id="sellerForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
          <label for="fullname">Nama lengkap</label>
          <input type="text" id="fullname" name="fullname" placeholder="Masukkan nama lengkap anda" value="<?php echo htmlspecialchars($old_fullname); ?>" required />
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Masukkan alamat email anda" value="<?php echo htmlspecialchars($old_email); ?>" required />
        </div>

        <div class="form-group">
          <label for="phone">Nomor telepon</label>
          <input type="tel" id="phone" name="phone" placeholder="Masukkan nomor telepon anda" value="<?php echo htmlspecialchars($old_phone); ?>" required />
        </div>

        <div class="form-group">
          <label for="password">Kata sandi</label>
          <input type="password" id="password" name="password" placeholder="Masukkan kata sandi anda" required />
        </div>

        <div class="form-group">
          <label for="confirm-password">Konfirmasi kata sandi</label>
          <input type="password" id="confirm-password" name="confirm-password" placeholder="Konfirmasi kata sandi" required />
        </div>

        <button type="submit" class="submit-btn">Lanjutkan</button>
      </form>
    </div>

  </body>
</html>