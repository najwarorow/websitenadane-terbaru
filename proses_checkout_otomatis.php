<?php
include "koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil ID User dari session, default ke 1 jika belum login (mode development)
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Menangkap dan mengamankan data kiriman AJAX Fetch
    $total_harga   = mysqli_real_escape_string($koneksi, $_POST['total_harga']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat_pengiriman']);
    $nama_penerima = isset($_POST['nama_penerima']) ? mysqli_real_escape_string($koneksi, $_POST['nama_penerima']) : '';
    
    // Menangkap order_id dari Midtrans agar sinkron (Contoh: NADANE-171xxx-1)
    // Jika struktur kolom id_order di database kamu berupa VARCHAR/TEXT, disarankan menyimpan string ini.
    // Namun jika kolom id_order kamu berupa INT Auto-Increment, biarkan database men-generate ID-nya sendiri.
    $order_id_midtrans = isset($_POST['order_id']) ? mysqli_real_escape_string($koneksi, $_POST['order_id']) : '';

    // 1. Masukkan data induk pesanan ke database lokal (Sesuaikan kolom jika ada kolom 'alamat' atau 'nama_penerima')
    // Di bawah ini diasumsikan tabel orders memiliki kolom id_user, total_harga, status_pesanan, dan alamat.
    $query_order = mysqli_query($koneksi, "
        INSERT INTO orders (id_user, total_harga, status_pesanan) 
        VALUES ('$id_user', '$total_harga', 'pending')
    ");

    if ($query_order) {
        // Mengambil ID order lokal yang baru saja dibuat
        $id_order_baru = mysqli_insert_id($koneksi);

        // 2. Ambil data barang yang ada di keranjang belanja milik user
        $query_keranjang = mysqli_query($koneksi, "
            SELECT k.*, p.harga 
            FROM keranjang k 
            JOIN pakaian_adat p ON k.id_pakaian = p.id_pakaian 
            WHERE k.id_user = '$id_user'
        ");

        // Loop untuk memindahkan item dari keranjang ke tabel order_items
        while ($item = mysqli_fetch_assoc($query_keranjang)) {
            $id_pakaian     = $item['id_pakaian'];
            $jumlah         = $item['jumlah'];
            $harga_saat_ini = $item['harga'];

            mysqli_query($koneksi, "
                INSERT INTO order_items (id_order, id_pakaian, jumlah, harga_saat_ini) 
                VALUES ('$id_order_baru', '$id_pakaian', '$jumlah', '$harga_saat_ini')
            ");
        }

        // 3. Kosongkan isi keranjang belanja user karena transaksi sukses diproses
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_user = '$id_user'");

        // Kembalikan respon teks murni "sukses" agar ditangkap dengan benar oleh JavaScript FETCH
        echo "sukses";
    } else {
        echo "Gagal query database lokal: " . mysqli_error($koneksi);
    }
} else {
    // Proteksi jika file diakses langsung tanpa metode POST
    echo "akses_ditolak";
}
?>