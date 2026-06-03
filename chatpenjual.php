<?php
// 1. Hubungkan ke database dan mulai session
include "koneksi.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Tangkap parameter id_seller dari URL hasil klik tombol chat sebelumnya
if (isset($_GET['id_seller'])) {
    $id_seller = mysqli_real_escape_string($koneksi, $_GET['id_seller']);
    
    // Ambil data profil toko & foto profil aslinya dari tabel users (INNER JOIN)
    $query_toko = mysqli_query($koneksi, "
        SELECT sp.nama_toko, u.foto_profil 
        FROM seller_profiles sp
        INNER JOIN users u ON sp.id_user = u.id_user
        WHERE sp.id_seller_profile = '$id_seller'
    ");
    $data_toko = mysqli_fetch_assoc($query_toko);

    // Jika toko tidak valid atau tidak ditemukan di database
    if (!$data_toko) {
        echo "<script>alert('Toko tidak ditemukan!'); window.location.href='Katalog.php';</script>";
        exit;
    }

    $nama_toko   = $data_toko['nama_toko'];
    $avatar_toko = !empty($data_toko['foto_profil']) ? "images/" . $data_toko['foto_profil'] : "images/logodetailproduk.svg";
    $status_toko = "Online"; // Default status visual

} else {
    // Jika tidak ada id_seller di URL, kembalikan ke Katalog
    header("Location: Katalog.php");
    exit;
}

// --- OPTIONAL WIDGET PRODUK ---
// Kamu bisa membiarkannya statis atau nanti dipasangkan query tambahan berdasarkan $_GET['id_pakaian'] jika mau.
$produk = [
    "nama"   => "Kebaya Modern Premium",
    "harga"  => "Rp 350.000",
    "gambar" => "images/krem2.jpg"
];

// 3. PROSES SIMPAN PESAN (Saat user menekan tombol kirim / submit form)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pesan'])) {
    $pesan_baru = trim(mysqli_real_escape_string($koneksi, $_POST['pesan']));
    
    if (!empty($pesan_baru)) {
        // Masukkan pesan ke tabel messages database nyata
        // sender_type set sebagai 'user' karena halaman ini diakses oleh pembeli
        $insert_query = "INSERT INTO messages (id_seller_profile, sender_type, message_text) 
                         VALUES ('$id_seller', 'user', '$pesan_baru')";
        
        if (mysqli_query($koneksi, $insert_query)) {
            // Setelah sukses menyimpan ke database, refresh halaman agar pesan langsung muncul di riwayat
            header("Location: chatpenjual.php?id_seller=" . $id_seller);
            exit;
        }
    }
}

// 4. AMBIL RIWAYAT CHAT REAL-TIME DARI DATABASE
$riwayat_chat = [];
$query_chat = mysqli_query($koneksi, "SELECT * FROM messages WHERE id_seller_profile = '$id_seller' ORDER BY id_message ASC");

while ($row = mysqli_fetch_assoc($query_chat)) {
    // Konversi struktur database ke struktur array agar CSS kamu tetap bekerja sempurna tanpa merusak layout
    // Jika sender_type adalah 'user', itu pesan keluar (outgoing). Jika 'seller', itu pesan masuk (incoming).
    $tipe_chat = ($row['sender_type'] == 'user') ? 'outgoing' : 'incoming';
    
    // Format waktu jam menit (H:i) dari created_at database
    $waktu_chat = date("H:i", strtotime($row['created_at']));

    $riwayat_chat[] = [
        "tipe"  => $tipe_chat,
        "pesan" => $row['message_text'],
        "waktu" => $waktu_chat
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chat Penjual - Nadane</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background-color: #f7f9fa; height: 100vh; overflow: hidden; }
    .chat-container { display: flex; flex-direction: column; width: 100vw; height: 100vh; background: white; }
    .chat-header { background: #832A2A; color: white; padding: 15px 24px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-shrink: 0; }
    .btn-back-chat { color: white; text-decoration: none; font-size: 18px; }
    .seller-avatar-chat { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; background: white; }
    .seller-status-chat h4 { font-size: 16px; font-weight: 600; }
    .seller-status-chat span { font-size: 12px; color: #fcd34d; display: flex; align-items: center; gap: 5px; }
    .chat-messages { flex: 1; padding: 24px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; }
    .product-widget { display: flex; gap: 12px; background: #fffbeb; border: 1px solid #fef3c7; padding: 12px; border-radius: 8px; margin-bottom: 10px; align-items: center; }
    .product-widget img { width: 55px; height: 55px; border-radius: 6px; object-fit: cover; }
    .product-widget-info h5 { font-size: 14px; color: #111827; }
    .product-widget-info p { font-size: 13px; color: #b45309; font-weight: 600; }
    .msg { max-width: 60%; padding: 12px 18px; border-radius: 14px; font-size: 14px; line-height: 1.5; }
    .msg.incoming { background: #f3f4f6; color: #111827; align-self: flex-start; border-top-left-radius: 2px; }
    .msg.outgoing { background: #832A2A; color: white; align-self: flex-end; border-top-right-radius: 2px; }
    .msg-time { display: block; font-size: 10px; margin-top: 5px; text-align: right; opacity: 0.7; }
    .chat-input-area { padding: 18px 24px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px; align-items: center; background: white; flex-shrink: 0; }
    .chat-input-area input { flex: 1; padding: 14px 24px; border: 1px solid #cbd5e1; border-radius: 25px; outline: none; font-size: 14px; transition: border-color 0.2s; }
    .chat-input-area input:focus { border-color: #832A2A; }
    .btn-send-chat { background: #832A2A; color: white; border: none; width: 46px; height: 46px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
    .btn-send-chat:hover { background: #651f1f; }
  </style>
</head>
<body>

  <div class="chat-container">
    <div class="chat-header">
      <a href="javascript:history.back()" class="btn-back-chat"><i class="fa-solid fa-arrow-left"></i></a>
      <img src="<?php echo $avatar_toko; ?>" alt="Avatar Toko" class="seller-avatar-chat" />
      <div class="seller-status-chat">
        <h4><?php echo htmlspecialchars($nama_toko); ?></h4>
        <span>
          <i class="fa-solid fa-circle" style="font-size: 8px; color: <?php echo ($status_toko == 'Online') ? '#22c55e' : '#9ca3af'; ?>;"></i> 
          <?php echo $status_toko; ?>
        </span>
      </div>
    </div>

    <div class="chat-messages" id="chatMessages">
      <div class="product-widget">
        <img src="<?php echo $produk['gambar']; ?>" alt="Produk" />
        <div class="product-widget-info">
          <h5>Menanyakan tentang: <?php echo $produk['nama']; ?></h5>
          <p><?php echo $produk['harga']; ?></p>
        </div>
      </div>

      <?php if (!empty($riwayat_chat)): ?>
          <?php foreach ($riwayat_chat as $chat): ?>
            <div class="msg <?php echo $chat['tipe']; ?>">
              <?php echo htmlspecialchars($chat['pesan']); ?>
              <span class="msg-time"><?php echo $chat['waktu']; ?></span>
            </div>
          <?php endforeach; ?>
      <?php else: ?>
          <div class="msg incoming">
             Halo! Selamat datang di <?php echo htmlspecialchars($nama_toko); ?>. Ada yang bisa kami bantu mengenai produk? 😊
             <span class="msg-time"><?php echo date("H:i"); ?></span>
          </div>
      <?php endif; ?>
    </div>

    <form class="chat-input-area" id="chatForm" method="POST" action="">
      <input type="text" name="pesan" id="chatInput" placeholder="Ketik pesan ke penjual..." autocomplete="off" required />
      <button type="submit" class="btn-send-chat"><i class="fa-solid fa-paper-plane"></i></button>
    </form>
  </div>

  <script>
    const chatMessages = document.getElementById('chatMessages');
    // Berfungsi agar otomatis scroll mentok ke bawah saat pesan baru masuk
    chatMessages.scrollTop = chatMessages.scrollHeight;
  </script>
</body>
</html>