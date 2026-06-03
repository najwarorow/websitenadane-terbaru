<?php
// Memulai session untuk menyimpan status pengiriman email
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";
$message_type = "";

// Memproses input formulir saat metode POST dikirimkan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Membersihkan data input email untuk keamanan dasar
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // --- TEMPAT LOGIKA DATABASE ANDA NANTI ---
        // Contoh: Cek apakah email terdaftar di database, jika ya kirimkan token reset.
        
        // Simulasi Berhasil
        $_SESSION['status_success'] = "Tautan pengaturan ulang kata sandi telah dikirim ke email Anda.";
        
        // Alihkan halaman ke dirinya sendiri untuk menghindari resubmit form (PRG Pattern)
        header("Location: lupakatasandi.php");
        exit();
    } else {
        $message = "Format alamat email tidak valid!";
        $message_type = "error";
    }
}

// Mengambil pesan sukses dari session jika ada
if (isset($_SESSION['status_success'])) {
    $message = $_SESSION['status_success'];
    $message_type = "success";
    unset($_SESSION['status_success']); // Hapus setelah ditampilkan
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lupa Kata Sandi - Nadane</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="forgotPw.css" />
    <style>
      * {
        box-sizing: border-box;
      }

      body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(to right, #e7d3a5, #d4ab63);
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      .container {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 1200px;
        padding: 40px;
        gap: 80px;
      }

      .logo-container {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      .logo-container img {
        width: 100%;
        max-width: 450px;
        height: auto;
        object-fit: contain;
      }

      .login-container {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #000000; 
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 50px 40px;
        width: 100%;
        max-width: 480px;
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      .icon-header {
        margin-bottom: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      .icon-header img {
        width: 44px; 
        height: auto;
      }

      .login-container h2 {
        text-align: center;
        font-size: 24px;
        font-weight: 600;
        color: #b34949;
        margin: 0 0 12px 0;
      }

      .login-container p {
        text-align: center;
        font-size: 13px;
        color: #333333;
        line-height: 1.6;
        margin: 0 0 24px 0;
        max-width: 320px;
      }

      /* Alert Notifikasi Logika PHP */
      .alert-box {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        font-size: 13px;
        text-align: center;
        font-weight: 500;
      }
      .alert-box.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
      }
      .alert-box.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
      }

      form {
        width: 100%;
      }

      .form-group {
        width: 100%;
        margin-bottom: 20px;
      }

      .form-group label {
        display: block;
        text-align: left;
        margin-bottom: 8px;
        color: #000000;
        font-size: 14px;
        font-weight: 500;
      }

      .form-group input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        font-family: "Poppins", sans-serif;
        outline: none;
        transition: border-color 0.2s;
      }

      .form-group input::placeholder {
        color: #b3b3b3;
      }

      .form-group input:focus {
        border-color: #b34949;
      }

      .btn-submit {
        background-color: #b34949;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        width: 100%;
        font-weight: 500;
        font-size: 14px;
        font-family: "Poppins", sans-serif;
        transition: background-color 0.2s;
        margin-top: 10px;
        margin-bottom: 40px; 
      }

      .btn-submit:hover {
        background-color: #9c3f3f;
      }

      .btn-back {
        text-align: center;
        font-size: 14px;
      }

      .btn-back a {
        color: #838383;
        text-decoration: none;
        transition: color 0.2s;
      }

      .btn-back a:hover {
        color: #555555;
      }

      @media (max-width: 992px) {
        .container {
          gap: 40px;
          padding: 24px;
        }
        .logo-container img {
          max-width: 350px;
        }
      }

      @media (max-width: 768px) {
        .container {
          flex-direction: column;
          gap: 30px;
        }
        .logo-container img {
          max-width: 250px;
        }
        .login-container {
          padding: 40px 24px;
        }
      }
    </style>
  </head>
  <body>
    <div class="container">
      
      <div class="logo-container">
        <img src="images/NADANE.png" alt="Logo Nadane" />
      </div>

      <div class="login-container">
        
        <div class="icon-header">
          <img src="images/katasandi.svg" alt="Icon Lupa Kata Sandi" />
        </div>

        <h2>Lupa Kata Sandi?</h2>
        <p>
          Masukkan alamat email Anda di bawah ini dan kami akan mengirimkan
          tautan untuk mengatur ulang kata sandi Anda
        </p>

        <?php if (!empty($message)): ?>
          <div class="alert-box <?= $message_type; ?>">
            <?= htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
          <div class="form-group">
            <label for="email">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="Masukkan email"
              value="<?= isset($_POST['email']) && $message_type !== 'success' ? htmlspecialchars($_POST['email']) : ''; ?>"
              required
            />
          </div>

          <button type="submit" class="btn-submit">Kirim email</button>
        </form>

        <div class="btn-back">
          <a href="loginuser.php">Kembali ke Login</a>
        </div>
        
      </div>
    </div>
  </body>
</html>