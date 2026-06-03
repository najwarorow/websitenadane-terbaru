<?php
include "koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil ID User dari session, default ke 1 jika belum login (untuk mode development)
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengamankan input POST
    $total_harga = mysqli_real_escape_string($koneksi, $_POST['total_harga']);
    
    // 1. Masukkan data induk pesanan ke database lokal (Tabel: orders, Kolom: status_pesanan)
    $query_order = mysqli_query($koneksi, "INSERT INTO orders (id_user, total_harga, status_pesanan) VALUES ('$id_user', '$total_harga', 'pending')");

    if ($query_order) {
        // Mengambil ID order yang baru saja dibuat secara auto-increment
        $id_order_baru = mysqli_insert_id($koneksi);

        // 2. Ambil seluruh item belanja di keranjang user saat ini
        $query_keranjang = mysqli_query($koneksi, "
            SELECT k.*, p.harga 
            FROM keranjang k 
            JOIN pakaian_adat p ON k.id_pakaian = p.id_pakaian 
            WHERE k.id_user = '$id_user'
        ");
        
        // Pindahkan satu per satu item dari keranjang ke tabel detail (Tabel: order_items, Kolom: harga_saat_ini)
        while ($item = mysqli_fetch_assoc($query_keranjang)) {
            $id_pakaian = $item['id_pakaian'];
            $jumlah = $item['jumlah'];
            $harga_saat_ini = $item['harga'];
            
            mysqli_query($koneksi, "INSERT INTO order_items (id_order, id_pakaian, jumlah, harga_saat_ini) VALUES ('$id_order_baru', '$id_pakaian', '$jumlah', '$harga_saat_ini')");
        }
        
        // Kosongkan keranjang belanja user karena sudah sukses dikonversi menjadi pesanan resmi
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_user = '$id_user'");

        // ==========================================
        // 3. INTEGRASI DAN REQUEST TOKEN KE MIDTRANS
        // ==========================================
        $SECRET_SERVER_KEY = "MASUKKAN_SERVER_KEY_MIDTRANS_MU_DI_SINI";
        
        // Siapkan data payload JSON utama untuk dikirim ke API Midtrans
        $transaction_details = [
            'order_id'     => $id_order_baru . '-' . time(), // Menambahkan timestamp agar ID Order selalu unik di mata Midtrans jika terjadi re-try
            'gross_amount' => (int)$total_harga,
        ];

        $payload = [
            'transaction_details' => $transaction_details
            // Anda bisa menyisipkan array 'customer_details' atau 'item_details' tambahan di sini jika diperlukan
        ];

        // Lakukan request ke API Midtrans Sandbox menggunakan cURL secara presisi
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://app.sandbox.midtrans.com/snap/v1/transactions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Accept: application/json",
            "Content-Type: application/json",
            "Authorization: Basic " . base64_encode($SECRET_SERVER_KEY . ":")
        ]);

        // Perbaikan Sintaks Eksekusi cURL dari kode sebelumnya agar stabil
        $response = curl_exec($ch);
        curl_close($ch);
        
        // Membaca token response dari Midtrans
        $data_midtrans = json_decode($response, true);
        $snap_token = isset($data_midtrans['token']) ? $data_midtrans['token'] : '';

        // 4. Alihkan halaman user ke pembayaran.php dengan membawa data ID Order Baru & Token Snap Midtrans
        header("Location: pembayaran.php?id_order=" . $id_order_baru . "&token=" . $snap_token);
        exit;
        
    } else {
        echo "<div style='font-family:sans-serif; padding:20px; color:#ef4444;'><h3>Gagal membuat transaksi lokal:</h3> " . mysqli_error($koneksi) . "</div>";
    }
} else {
    // Proteksi jika file diakses secara langsung tanpa metode POST
    header("Location: katalog.php");
    exit;
}
?>