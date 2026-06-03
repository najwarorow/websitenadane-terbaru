<?php
// Mulai session di bagian paling atas untuk membaca user yang login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Hubungkan ke file koneksi database
include "koneksi.php"; 

// =========================================================================
// AMBIL DATA FOTO PROFIL USER LOGGED-IN (Untuk Ikon Header)
// =========================================================================
$foto_profil_user = "images/profile.svg"; // Default avatar bawaan asset jika belum login
if (isset($_SESSION['id_user'])) { 
    $id_log_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);
    $query_header_user = mysqli_query($koneksi, "SELECT foto_profil FROM users WHERE id = '$id_log_user'");
    
    if ($query_header_user && mysqli_num_rows($query_header_user) > 0) {
        $data_header_user = mysqli_fetch_assoc($query_header_user);
        if (!empty($data_header_user['foto_profil'])) {
            $foto_profil_user = "images/" . $data_header_user['foto_profil']; 
        }
    }
}

// Logika penanganan pencarian dari header ke halaman katalog utama
if (isset($_GET['search'])) {
    $search_query = htmlspecialchars($_GET['search']);
}

// 2. Ambil data artikel dari database berdasarkan ID di URL
if (isset($_GET['id'])) {
    $id_artikel_pilihan = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query_artikel = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id_artikel = '$id_artikel_pilihan'");
} else {
    $query_artikel = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id_artikel = '2'");
}

if (!$query_artikel) {
    die("Query ke database gagal! Masalahnya adalah: " . mysqli_error($koneksi));
}

$data_artikel = null;
$id_sekarang = 0; 

if (mysqli_num_rows($query_artikel) > 0) {
    $data_artikel = mysqli_fetch_assoc($query_artikel);
    $id_sekarang = $data_artikel['id_artikel'];
}

// Fallback data jika database kosong
if (!$data_artikel) {
    $judul = "Sejarah Singkat Pakaian Adat Kebaya";
    $foto_sampul = "images/gambardikatalog.svg";
    $penulis = "Agustin Tri Wardani";
    $id_sekarang = 2; 
    
    $konten_intro = "Kebaya adalah pakaian tradisional wanita yang biasanya terdiri dari atasan berbahan tipis dengan potongan panjang dan dipadukan dengan kain batik atau songket sebagai bawahan. Modelnya memang terlihat sederhana, tapi detail seperti bordir and payet yang ada di kebaya membuatnya terlihat sangat elegan.\n\nKebaya sering kita jumpai di acara pernikahan dan juga upacara adat lain.\n\nKeberadaan kebaya di Indonesia bukan hanya sebagai salah satu pakaian adat. Bentuknya yang sederhana bisa dikatakan sebagai wujud kesederhanaan dari masyarakat. Kebaya juga menjadi simbol kepatuhan, kehalusan, dan tindak tanduk wanita yang lembut dan anggun.\n\nBerikut ini penjelasan informasi mengenai sejarah kebaya dan jenis-jenisnya.";
    
    $konten_lengkap = "<p>Sejarah Kebaya<br />Dikutip dari buku berjudul 'Chic In Kebaya' karya Ria Pentasari, kebaya memiliki asal-usul yang menarik. Dalam catatan sejarah, kata 'kebaya' berasal dari bahasa Arab, Tiongkok, dan Portugis yang menjadikan tiga bangsa tersebut terkait erat dengan asal muasal kebaya. Dalam sebuah catatan, tercatat bahwa kebaya berasal dari bahasa Arab 'habaya' yang artinya pakaian labuh yang memiliki belahan di depan.</p>
    <p>Berkaitan dengan ini, Denys Lombard yang merupakan sejarawan yang menekuni budaya Jawa, menyebutkan dalam bukunya bahwa kata kebaya berasal dari bahasa Arab 'kaba' yang berarti pakaian. Di masa kini, istilah Abaya juga masih dipergunakan dalam bahasa Arab untuk menunjuk tunik panjang khas Arab.</p>
    <p>Pendapat lain mengatakan kebaya berkaitan dengan pakaian panjang wanita yang dikenakan pada masa kekaisaran Ming di Tiongkok. Pengaruh dalam gaya pakaian ini menyebar ke Asia Selatan dan Tenggara sekitar abad ke-13 sampai 16 Masehi melalui penyebaran penduduk dataran Tiongkok. Pengaruh ini kemudian menyebar ke Malaka, Jawa, Bali, Sumatra, dan Sulawesi.</p>
    <p>Perkembangan kebaya erat pula kaitannya dengan penyebaran agama Islam di Indonesia sekitar abad ke-15. Pergeseran budaya berpakaian terlihat pada perkembangan kerajaan-kerajaan Jawa kuno ke era Kesultanan atau kerajaan Islam di Pulau Jawa. Sebelum abad ke-15, masyarakat Jawa kuno lebih lazim dengan kain panjang, tenun, ikat, maupun kemben.</p>
    <p>Arca dan relief yang menjadi bagian dari bangunan kuno dan candi sebelum abad ke 15 juga menunjukkan hal yang demikian. Sebagian besar kaum pria tidak mengenakan atasan dan hanya mengenakan kain dan celana serta aneka perhiasan dan atributnya.</p>
    <p>Pada tahun 1600, kebaya dikenakan secara resmi oleh keluarga kerajaan. Setelah penyebaran agama Islam, kebaya menjadi busana yang populer dan bahkan menjadi simbol status. Dokumentasi lama Kerajaan Islam Cirebon, Surakarta, maupun Yogyakarta menunjukkan penggunaan busana ini bagi keluarga kerajaan. Atasan kebaya biasanya dipadukan dengan kain batik sebagai rok atau bawahan. Di era Kartini, kebaya juga dikenakan oleh perempuan Belanda dipadukan dengan kain batik.</p>
    <p>Jenis-jenis Kebaya<br />Kebaya yang berkembang dari awal hingga sekarang memiliki bermacam-macam jenis. Jenis-jenis kebaya ini memiliki ciri khas and model yang berbeda-beda. Dikutip dari jurnal berjudul 'Kebaya Kontemporer sebagai Pengikat Antara Tradisi dan Gaya Hidup Masa Kini' karya Fita Fitria dan Novita Wahyuningsih dari Program Studi Seni Murni Fakultas Seni Rupa dan Desain, Universitas Sebelas Maret Surakarta.</p>
    <p>1. Kebaya Tradisional<br />Kebaya jenis tradisional merupakan cikal bakal kebaya pada umumnya. Terdapat dua jenis model kebaya tradisional antara lain kebaya kartini dan kebaya kutu baru. Kedua kebaya inilah yang pada akhir-nya berkembang menjadi kebaya-kebaya lain seperti kebaya encim dan kebaya modern.</p>
    <p>2. Kebaya Encim<br />Jenis selanjutnya ada kebaya encim. Kebaya jenis ini memiliki unsur adanya budaya Cina. Encim merupakan sebutan bagi wanita paruh baya dalam keturunan bangsa Cina. Kebaya ini berbahan dasar kain yang cukup halus dengan sentuhan bordir, payet, dan pelipit yang menghiasi salah satu bagiannya. Kebaya jenis ini banyak digunakan perempuan etnis Cina yang dahulu tinggal.</p>
    <p>3. Kebaya Modern<br />Terakhir ada kebaya modern, kebaya jenis ini merupakan kebaya dengan model sentuhan yang lebih modern. Bentuk serta pola sudah tidak mutlak seperti kebaya asli. Sudah terdapat perubahan pada beberapa bagian-bagiannya termasuk dalam hal hiasan, bahan, corak dan mode sudah mulai mengikuti tren yang ada. Salah satu yang termasuk dalam kebaya ini adalah kebaya modifikasi. Banyak perancang busana tradisional yang menggunakan kebaya rancangan mereka.</p>";
} else {
    $judul = $data_artikel['judul'];
    $foto_sampul = !empty($data_artikel['foto_sampul']) ? "images/" . $data_artikel['foto_sampul'] : "images/gambardikatalog.svg";
    $konten_intro = $data_artikel['konten'];
    $konten_lengkap = "<p>" . nl2br(htmlspecialchars($data_artikel['konten'])) . "</p>";

    if (isset($data_artikel['peran_pembuat']) && $data_artikel['peran_pembuat'] == 'admin') {
        $penulis = "Admin Nadane";
    } else {
        $id_seller = isset($data_artikel['id_user']) ? $data_artikel['id_user'] : 0;
        $query_user = mysqli_query($koneksi, "SELECT nama FROM users WHERE id = '$id_seller'");
        if ($query_user && mysqli_num_rows($query_user) > 0) {
            $data_user = mysqli_fetch_assoc($query_user);
            $penulis = $data_user['nama'];
        } else {
            $penulis = "Seller Nadane";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($judul); ?> - Nadane</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      background-color: #fff;
    }

    header {
      background: #ffffff;
      width: 100%;
      padding: 15px 40px;
      display: flex;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .logo img {
      width: 180px; 
      height: auto;
    }

    .nav-menu {
      margin-left: auto; 
      margin-right: 35px; 
    }

    .nav-menu ul {
      list-style: none;
      display: flex;
      gap: 30px;
    }

    .nav-menu ul li a {
      color: #424e60;
      text-decoration: none;
      font-weight: 500;
      font-size: 16px;
    }

    .nav-menu ul li a.active {
      font-weight: 700; 
      color: #2B1616; 
    }

    .search-wrapper {
      display: flex;
      align-items: center;
      width: 240px; 
      height: 44px;
      background-color: #f7f9fa; 
      border: 1.5px solid #a0aab5; 
      border-radius: 22px; 
      padding: 0 6px 0 16px; 
    }

    .search-wrapper .search-input {
      width: 100%;
      border: none;
      outline: none; 
      font-size: 14px;
      background: transparent;
    }

    .search-wrapper .search-button {
      border: none;
      background-color: #dbb13b; 
      width: 32px; 
      height: 32px;
      border-radius: 50%; 
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .search-wrapper .search-button img {
      width: 14px;
      filter: brightness(0) invert(1); 
    }

    .nav-icons {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-left: 20px; 
    }

    .nav-icons .profile-img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      object-fit: cover;
      border: 1.5px solid #dbb13b;
    }

    .menu-icon {
      display: none;
    }

    /* =========================================================================
       PERBAIKAN UTAMA: STRUKTUR FLOWABLE CSS FLOAT (TULISAN MENGALIR KE BAWAH)
       ========================================================================= */
    .article-container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 40px;
    }

    /* Judul Artikel ditaruh paling atas agar mendominasi halaman */
    .article-title {
      color: #901A1E;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 24px;
      line-height: 1.2;
    }

    /* Pembungkus Artikel Utama */
    .article-content-flow {
      width: 100%;
    }

    /* Kumpulan gambar disatukan & di-float ke sebelah kiri teks */
    .image-gallery-side {
      float: left;
      width: 420px;
      margin-right: 40px;
      margin-bottom: 20px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .top-image img {
      width: 100%;
      height: auto;
      border-radius: 16px;
      display: block;
    }

    .bottom-images {
      display: flex;
      gap: 16px;
    }

    .bottom-images img {
      width: calc(50% - 8px);
      height: auto;
      border-radius: 16px;
      display: block;
    }

    /* Aturan Text Artikel */
    .article-text {
      font-size: 14px;
      line-height: 1.7;
      color: #4a4a4a;
      text-align: justify;
    }

    .article-text p {
      margin-bottom: 1.2rem;
    }

    /* Pembungkus Menciut bawaan */
    .collapsible-wrapper {
      position: relative;
      max-height: 480px; /* Ditinggikan sedikit agar pas menyelimuti galeri kiri */
      overflow: hidden;
      transition: max-height 0.6s ease-in-out;
    }

    /* Gradasi blur transparan di dasar saat mengkerut */
    .collapsible-wrapper::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 140px;
      background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 1) 100%);
      pointer-events: none;
      transition: opacity 0.4s ease;
    }

    /* Menghilangkan batasan tinggi saat di-expand */
    .collapsible-wrapper.expanded {
      max-height: 6000px; 
    }

    .collapsible-wrapper.expanded::after {
      opacity: 0;
    }

    /* Tombol Baca Selengkapnya */
    .readmore-btn-container {
      text-align: center;
      margin-top: 20px;
      clear: both; /* Menghindari tabrakan float element */
    }

    .btn-link-selengkapnya {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #7A2E2E;
      color: #fff;
      font-weight: 500;
      font-size: 14px;
      padding: 10px 24px;
      border-radius: 25px;
      border: none;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(122, 46, 46, 0.3);
      transition: all 0.3s ease;
    }

    .btn-link-selengkapnya:hover {
      background: #5A1E1E;
      transform: translateY(-2px);
    }

    .btn-link-selengkapnya svg {
      width: 14px;
      height: 14px;
      fill: #fff;
      transition: transform 0.3s ease;
    }

    .collapsible-wrapper.expanded + .readmore-btn-container .btn-link-selengkapnya svg {
      transform: rotate(180deg);
    }

    /* =========================================================================
       FOOTER
       ========================================================================= */
    footer.site-footer {
      margin-top: 80px;
      padding: 60px 100px 30px;
      background: #832A2A;
      color: #fff;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 40px;
    }

    .footer-logo img {
      width: 150px;
      margin-bottom: 16px;
    }

    .footer-col small {
      display: block;
      font-size: 13px;
      color: #f5f5f5;
      line-height: 1.6;
    }

    .footer-col h6 {
      margin-bottom: 20px;
      font-size: 16px;
      font-weight: 600;
    }

    .footer-col a {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      color: #FAF7F7;
      text-decoration: none;
      margin-bottom: 12px;
    }

    .footer-bottom {
      margin-top: 40px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 20px;
      text-align: center;
      font-size: 13px;
    }

    /* Responsivitas Layar */
    @media (max-width: 992px) {
      .image-gallery-side {
        float: none;
        width: 100%;
        max-width: 500px;
        margin: 0 auto 30px;
      }
      .collapsible-wrapper {
        max-height: 600px;
      }
      footer.site-footer {
        padding: 40px 20px;
      }
      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 576px) {
      .footer-grid {
        grid-template-columns: 1fr;
      }
      .article-container {
        padding: 0 20px;
      }
      .article-title {
        font-size: 1.8rem;
      }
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
        <li><a href="Katalog.php" class="active">Katalog</a></li>
        <li><a href="artikel.php">Artikel Budaya</a></li>
        <li><a href="tentangkami.php">Tentang Kami</a></li>
        <li><a href="Bantuan.php">Bantuan</a></li>
      </ul>
    </nav>
    <form class="search-wrapper" action="Katalog.php" method="GET">
      <input type="search" class="search-input" placeholder="Cari produk..." name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" />
      <button type="submit" class="search-button">
        <img src="images/search.svg" alt="Icon pencarian" />
      </button>
    </form>
    <div class="nav-icons">
      <a href="keranjang.php"><img src="images/keranjang.svg" alt="Keranjang" /></a>
      <a href="dashboardProfilUser.php"><img src="<?php echo $foto_profil_user; ?>" alt="Profil" class="profile-img" /></a>
    </div>
  </header>

  <main class="article-container">
    <h1 class="article-title"><?php echo htmlspecialchars($judul); ?></h1>
    
    <div class="article-content-flow">
      <div id="collapsibleArticle" class="collapsible-wrapper">
        
        <div class="image-gallery-side">
          <div class="top-image">
            <img src="<?php echo htmlspecialchars($foto_sampul); ?>" alt="Kebaya Atas" />
          </div>
          <div class="bottom-images">
            <img src="images/gambarnonijab.svg" alt="Kebaya Bawah Kiri" />
            <img src="images/gambarhijab.svg" alt="Kebaya Bawah Kanan" />
          </div>
        </div>

        <div class="article-text">
          <?php 
          if ($data_artikel) {
              echo "<p>" . nl2br(htmlspecialchars($konten_intro)) . "</p>";
          } else {
              $paragraphs = explode("\n\n", $konten_intro);
              foreach ($paragraphs as $p) {
                  echo "<p>" . htmlspecialchars($p) . "</p>";
              }
          }
          ?>
          <div class="more-text">
            <?php echo $konten_lengkap; ?>
          </div>
        </div>

      </div>

      <div class="readmore-btn-container">
        <button type="button" id="readMoreBtn" class="btn-link-selengkapnya">
          <span id="btnText">Baca Selengkapnya</span>
          <svg viewBox="0 0 24 24">
            <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
          </svg>
        </button>
      </div>
      
    </div>
  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="footer-logo"><img src="images/NADANE.png" alt="logo Nadane"></div>
        <small>Nadane hadir untuk melestarikan keindahan pakaian adat Nusantara.</small>
      </div>
      <div class="footer-col">
        <h6>Navigasi Cepat</h6>
        <a href="index.php">Beranda</a>
        <a href="Katalog.php">Katalog produk</a>
      </div>
      <div class="footer-col">
        <h6>Ikuti Kami</h6>
        <a href="#"><img src="images/instagram.svg" alt="Instagram"> Instagram</a>
      </div>
      <div class="footer-col">
        <h6>Kontak</h6>
        <a href="#"><img src="images/email.svg" alt="email"> nadane@gmail.com</a>
      </div>
    </div>
    <div class="footer-bottom">&copy; 2026 Nadane. All rights reserved.</div>
  </footer>

  <script>
    const readMoreBtn = document.getElementById('readMoreBtn');
    const collapsibleArticle = document.getElementById('collapsibleArticle');
    const btnText = document.getElementById('btnText');

    readMoreBtn.addEventListener('click', function() {
      collapsibleArticle.classList.toggle('expanded');
      
      if (collapsibleArticle.classList.contains('expanded')) {
        btnText.textContent = "Sembunyikan";
      } else {
        btnText.textContent = "Baca Selengkapnya";
        collapsibleArticle.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  </script>
</body>
</html>