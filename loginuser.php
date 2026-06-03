<?php
// 1. MEMULAI SESSION & MENGHUBUNGKAN DATABASE
session_start();
include 'koneksi.php';

// 2. PROSES KETIKA TOMBOL MASUK DIKLIK
if (isset($_POST['masuk'])) {
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = trim($_POST['password']);

    // Query mencari data berdasarkan email unik
    $query  = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Cek status penangguhan akun
        if ($row['status'] === 'suspended') {
            echo "<script>alert('Akun Anda ditangguhkan oleh Admin. Silakan hubungi bantuan.'); window.history.back();</script>";
            exit();
        }

        // Verifikasi kata sandi terenkripsi hash secara akurat
        if (password_verify($password, $row['password'])) {
            
            // Menyimpan informasi pengguna ke dalam session
            $_SESSION['login']       = true;
            $_SESSION['id_user']     = $row['id_user'];
            $_SESSION['nama']        = $row['nama'];
            $_SESSION['role']        = $row['role'];
            $_SESSION['foto_profil'] = $row['foto_profil']; 

            // Membersihkan ruang kosong dan menyeragamkan format role menjadi huruf kecil
            $role_user = strtolower(trim($row['role']));

            // Pengalihan halaman otomatis berdasarkan hak akses (role)
            if ($role_user === 'admin') {
                echo "<script>
                        alert('Selamat Datang Admin!'); 
                        window.location.href='admin/index.php';
                      </script>";
            } elseif ($role_user === 'seller') {
                echo "<script>
                        alert('Selamat Datang Seller!'); 
                        window.location.href='seller/dashboarduserjadipenjual.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Berhasil Masuk!'); 
                        window.location.href='index.php';
                      </script>";
            }
            exit();

        } else {
            echo "<script>alert('Kata sandi salah!'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email tidak terdaftar!'); window.history.back();</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk ke Nadane</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", Arial, sans-serif;
      background: linear-gradient(135deg, #E7D3A5, #D4AB63);
      margin: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 60px 0;
    }

    /* ========== LAYOUT UTAMA ========== */
    .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 90%;
      max-width: 1000px;
      gap: 40px;
    }

    .bagian-kiri {
      flex: 1;
      text-align: center;
    }

    .logo-container img {
      width: 400px;
      height: auto;
    }

    .bagian-kanan {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    /* ========== CARD LOGIN ========== */
    .login-container {
      background-color: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
      padding: 40px;
      width: 500px;
      border: 1px solid #000;
    }

    .login-container h2 {
      text-align: center;
      color: #B04545;
      margin-bottom: 8px;
      font-size: 17px;
    }

    .login-container p {
      text-align: center;
      font-size: 13px;
      color: #000;
      margin-bottom: 20px;
    }

    /* ========== FORM ========== */
    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #000;
      font-size: 14px;
    }

    .input-icon {
      display: flex;
      align-items: center;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 8px 10px;
      background-color: #fff;
    }

    .input-icon img {
      width: 16px;
      height: 16px;
      margin-right: 6px;
      opacity: 0.7;
      transition: opacity 0.2s ease;
      object-fit: contain;
    }

    .input-icon:focus-within img {
      opacity: 0;
    }

    .input-icon input {
      border: none;
      outline: none;
      flex: 1;
      font-size: 14px;
    }

    .lupa {
        display: flex;
        justify-content: flex-end;
        margin-top: 10px;
        margin-bottom: 15px;
        color: #6096B4;
        text-decoration: none;
        font-size: 12px;
    }

    .form-group button {
      background-color: #B04545;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 15px;
      cursor: pointer;
      width: 100%;
      font-weight: bold;
      font-size: 15px;
      transition: 0.2s;
    }

    .form-group button:hover {
      background-color: #c74f4f;
      transform: translateY(-1px);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
    }

    /* ========== LOGIN OPTIONS ========== */
    .login-options {
      text-align: center;
      margin-top: 20px;
    }

    .login-options a {
      color: #6096B4;
      text-decoration: none;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 16px;
      margin-bottom: 10px;
      margin-top: 10px;
    }

    .social-icons a img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      transition: 0.2s;
    }

    .social-icons a img:hover {
      transform: scale(1.1);
    }

    /* ========== LINK REGISTER ========== */
    .register-link {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .register-link p {
      color: #696969;
      margin: 0;
    }

    .register-link a {
      color: #D885A3;
      text-decoration: none;
    }

    .register-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        gap: 20px;
      }

      .logo-container img {
        width: 250px;
      }

      .login-container {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="bagian-kiri">
      <div class="logo-container">
        <img src="images/NADANE.png" alt="Logo Nadane">
      </div>
    </div>

    <div class="bagian-kanan">
      <div class="login-container">
        <h2>Masuk ke Nadane</h2>
        <p>Gabung dengan kami untuk menjadi bagian dari komunitas dan nikmati berbagai keuntungan.</p>

        <form action="" method="POST" autocomplete="off">
          
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <div class="input-icon">
              <img src="images/profile.svg" alt="user icon" class="icon">
              <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" autocomplete="off" required>
            </div>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <div class="input-icon">
              <img src="images/email.svg" alt="email icon" class="icon">
              <input type="email" id="email" name="email" placeholder="Masukkan email" autocomplete="disabled" required>
            </div>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <div class="input-icon">
              <img src="images/gembok.svg" alt="lock icon" class="icon">
              <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="new-password" required>
            </div>
          </div>

          <a href="lupakatasandi.html" class="lupa">Lupa kata sandi?</a>

          <div class="form-group">
            <button type="submit" name="masuk">Masuk</button>
          </div>
        </form>

        <div class="login-options">
          <p>- <a href="#">Atau masuk dengan</a> -</p>
          <div class="social-icons">
            <a href="#"><img src="images/google.png" alt="Google"></a>
            <a href="#"><img src="images/facebook.svg" alt="Facebook"></a>
            <a href="#"><img src="images/apple.png" alt="Apple"></a>
          </div>
        </div>

        <div class="register-link">
          <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>