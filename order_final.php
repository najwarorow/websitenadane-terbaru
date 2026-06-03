<?php
include "koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil ID User dari session, default ke 1 jika belum login (mode development)
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengamankan data input POST
    $total_harga = mysqli_real_escape_string($koneksi, $_POST['total_harga']);
    $alamat      = mysqli_real_escape_string($koneksi, $_POST['alamat_pengiriman']);
    
    // 1. Simpan data utama ke tabel `orders`
    // Menyesuaikan struktur tabel Anda: id_user, total_harga, status_pesanan.
    // Jika tabel orders Anda memiliki kolom 'alamat', Anda bisa menambahkan kolom tersebut ke query di bawah ini.
    $query_order = mysqli_query($koneksi, "
        INSERT INTO orders (id_user, total_harga, status_pesanan) 
        VALUES ('$id_user', '$total_harga', 'pending')
    ");

    if ($query_order) {
        // Ambil ID order yang baru saja dibuat oleh sistem auto-increment
        $id_order_baru = mysqli_insert_id($koneksi);

        // 2. Ambil barang dari keranjang untuk dipindahkan ke detail item pesanan
        $query_keranjang = mysqli_query($koneksi, "
            SELECT k.*, p.harga 
            FROM keranjang k 
            JOIN pakaian_adat p ON k.id_pakaian = p.id_pakaian 
            WHERE k.id_user = '$id_user'
        ");

        while ($item = mysqli_fetch_assoc($query_keranjang)) {
            $id_pakaian     = $item['id_pakaian'];
            $jumlah         = $item['jumlah'];
            $harga_saat_ini = $item['harga'];

            // Masukkan satu-per-satu ke tabel `order_items`
            mysqli_query($koneksi, "
                INSERT INTO order_items (id_order, id_pakaian, jumlah, harga_saat_ini) 
                VALUES ('$id_order_baru', '$id_pakaian', '$jumlah', '$harga_saat_ini')
            ");
        }

        // 3. Kosongkan keranjang belanja user setelah berhasil checkout
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_user = '$id_user'");

        // 4. Lemparkan pembeli langsung ke halaman instruksi pembayaran bawaan ID order baru
        header("Location: pembayaran.php?id_order=" . $id_order_baru);
        exit;
    } else {
        echo "<div style='font-family:sans-serif; padding:20px; color:#ef4444;'><h3>Gagal membuat transaksi:</h3> " . mysqli_error($koneksi) . "</div>";
    }
} else {
    // Redirect aman jika file diakses langsung tanpa method POST
    header("Location: katalog.php");
    exit;
}
?>