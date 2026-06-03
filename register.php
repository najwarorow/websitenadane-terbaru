<?php
// 1. MENGHUBUNGKAN KONEKSI DATABASE
include 'koneksi.php';

// 2. PROSES KETIKA TOMBOL DAFTAR DIKLIK
if (isset($_POST['daftar'])) {
    $nama             = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email            = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role             = mysqli_real_escape_string($koneksi, $_POST['role']);

    // Validasi 1: Cek apakah password dan konfirmasi password sama
    if ($password !== $confirm_password) {
        echo "<script>alert('Konfirmasi kata sandi tidak cocok!'); window.history.back();</script>";
        exit();
    }

    // Validasi 2: Cek apakah email sudah pernah terdaftar
    $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    if (!$cek_email) {
        die("Gagal cek email: " . mysqli_error($koneksi));
    }
    
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah terdaftar! Silakan gunakan email lain.'); window.history.back();</script>";
        exit();
    }

    // Enkripsi password demi keamanan database
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Query simpan ke tabel users menggunakan kolom 'nama' sesuai database
    $query = "INSERT INTO users (nama, email, password, role) 
              VALUES ('$nama', '$email', '$password_hashed', '$role')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi Berhasil! Silakan masuk ke akunmu.'); window.location='loginuser.php';</script>";
        exit();
    } else {
        die("Gagal menyimpan data ke database. Error: " . mysqli_error($koneksi));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar ke Nadane</title>
  <style>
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

    .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 90%;
      max-width: 1000px;
      gap: 40px;
    }

    .bagian-kiri { flex: 1; text-align: center; }
    .logo-container img { width: 400px; height: auto; }

    .bagian-kanan { flex: 1; display: flex; justify-content: center; }

    .login-container {
      background-color: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
      padding: 40px;
      width: 500px;
      border: 1px solid #000;
    }

    .login-container h2 {
      text-align: center;
      color: #000;
      margin-bottom: 8px;
      font-size: 20px;
    }

    .login-container p {
      text-align: center;
      font-size: 13px;
      color: #000;
      margin-bottom: 20px;
    }

    .form-group { margin-bottom: 15px; }
    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #000;
      font-size: 14px;
    }

    .form-group input, .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
      box-sizing: border-box;
    }

    .input-right-icon {
      display: flex;
      align-items: center;
      border: 1px solid #ddd;
      border-radius: 6px;
      background-color: #fff;
      box-sizing: border-box;
    }

    .input-right-icon input {
      border: none;
      outline: none;
      flex: 1;
      padding: 10px;
      font-size: 14px;
      border-radius: 6px 0 0 6px;
    }

    .input-right-icon input::-ms-reveal,
    .input-right-icon input::-ms-clear,
    .input-right-icon input::-webkit-contacts-auto-fill-button {
      display: none !important;
      width: 0;
      height: 0;
    }

    .input-right-icon img {
      width: 18px;
      height: 18px;
      margin-right: 12px;
      opacity: 0.7;
      cursor: pointer;
      user-select: none;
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
      box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }

    .login-options {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 20px 0;
    }

    .login-options::before,
    .login-options::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid #ccc;
    }

    .login-options span {
      margin: 0 10px;
      color: #6096B4;
      font-size: 14px;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 16px;
      margin-top: 10px;
    }

    .social-icons a img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      transition: 0.2s;
    }

    .social-icons a img:hover { transform: scale(1.1); }

    .register-link { text-align: center; margin-top: 10px; font-size: 14px; }
    .register-link p { color: #696969; }
    .register-link a { color: #6096B4; text-decoration: none; }
    .register-link a:hover { text-decoration: underline; }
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
        <h2>Daftar ke Nadane</h2>
        <p>Gabung dengan kami untuk menjadi bagian dari komunitas dan nikmati berbagai keuntungan.</p>

        <form action="" method="POST">
          
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email" required>
          </div>

          <div class="form-group">
            <label for="role">Daftar Sebagai</label>
            <select id="role" name="role" required>
              <option value="user">User (Pembeli Pakaian Adat)</option>
              <option value="seller">Seller (UMKM / Pemilik Toko)</option>
            </select>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <div class="input-right-icon">
              <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="new-password" required>
              <img src="images/mata.svg" alt="eye icon" id="togglePassword">
            </div>
          </div>

          <div class="form-group">
            <label for="confirmPassword">Konfirmasi Kata Sandi</label>
            <div class="input-right-icon">
              <input type="password" id="confirmPassword" name="confirm_password" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
              <img src="images/mata.svg" alt="eye icon" id="toggleConfirmPassword">
            </div>
          </div>
          
          <div class="form-group" style="margin-top: 25px;">
            <button type="submit" name="daftar">Daftar</button>
          </div>
        </form>

        <div class="login-options">
          <span>atau daftar dengan</span>
        </div>

        <div class="social-icons">
          <a href="#"><img src="images/google.png" alt="Google"></a>
          <a href="#"><img src="images/facebook.svg" alt="Facebook"></a>
          <a href="#"><img src="images/apple.png" alt="Apple"></a>
        </div>

        <div class="register-link">
          <p>Sudah punya akun? <a href="loginuser.php">Log in</a></p>
        </div>
      </div>
    </div>
  </div>

  <script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#password');

    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const confirmPasswordInput = document.querySelector('#confirmPassword');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.style.opacity = type === 'password' ? '0.7' : '1';
    });

    toggleConfirmPassword.addEventListener('click', function () {
        const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPasswordInput.setAttribute('type', type);
        this.style.opacity = type === 'password' ? '0.7' : '1';
    });
  </script>
</body>
</html>