<?php
// Mulai session untuk mendeteksi session aktif yang ada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Logika Utama Logout: Menghapus semua data session di server
$_SESSION = array(); 

// Menghapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan session secara permanen
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Berhasil Keluar - Nadane</title>
    <style>
      :root {
        --bg: #fff;
        --color-title: #9a3b3b;
        --color: #111827;
      }

      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }

      body {
        font-family: "Poppins", sans-serif;
        background-color: var(--bg);
      }

      .container {
        max-width: 1440px;
        margin: 0 auto;
        width: 100%;
      }

      section {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 100vh;
        padding: 0 20px;
        gap: 40px;
      }

      /* Gambar */
      .gambar {
        padding-bottom: 20px;
      }
      
      .gambar img {
        width: 150px; 
        height: auto;
      }

      /* Title */
      .title h2 {
        font-size: 40px;
        font-weight: 600;
        color: var(--color-title);
        margin-bottom: 12px;
      }

      /* Subtitle */
      .sub-judul p {
        color: #555555;
        font-size: 18px;
        line-height: 1.5;
        max-width: 600px;
        margin: auto;
      }

      /* Button Wrapper */
      .btn-group {
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: 100%;
        max-width: 400px;
      }

      /* Base Style Link Button */
      .btn-group a {
        text-decoration: none;
        width: 100%;
      }

      /* Button 1 (Kembali ke Beranda) - Gradient Blended */
      .btn1 button {
        background: linear-gradient(90deg, #9A3B3B 0%, #7E3030 100%); 
        color: white;
        padding: 14px 50px;
        border: none;
        border-radius: 20px; 
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
      }

      .btn1 button:hover {
        background: linear-gradient(90deg, #7E3030 0%, #9A3B3B 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(131, 42, 42, 0.3);
      }

      /* Button 2 (Masuk Kembali) */
      .btn2 button {
        background: #F9F4E4;
        color: var(--color);
        padding: 14px 50px;
        border: 1px solid #E2DBCA;
        border-radius: 20px;
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
      }

      .btn2 button:hover {
        background: #F1EBD7;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      }

      /* Responsive Screen */
      @media (max-width: 600px) {
        .title h2 {
          font-size: 28px;
        }
        .sub-judul p {
          font-size: 15px;
        }
        .btn-group {
          max-width: 320px;
        }
      }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  </head>
  <body>
    <div class="container">
      <section>
        <div>
          <div class="gambar">
            <img src="images/verifikasi.svg" alt="Icon Sukses Logout" />
          </div>

          <div class="title">
            <h2>Anda Telah Berhasil Keluar Dari Akun</h2>
          </div>

          <div class="sub-judul">
            <p>
              Terimakasih Telah Mengunjungi Nadane. Kami harap anda kembali lagi!
            </p>
          </div>
        </div>

        <div class="btn-group">
          <div class="btn1">
            <a href="homepage.php"><button>Kembali ke Beranda</button></a>
          </div>
          <div class="btn2">
            <a href="loginuser.php"><button>Masuk Kembali</button></a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>