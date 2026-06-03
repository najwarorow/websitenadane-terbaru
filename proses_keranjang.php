<?php
include "koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan request dikirim melalui metode POST dan parameter yang dibutuhkan tersedia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pakaian']) && isset($_POST['id_user'])) {
    
    $id_pakaian = mysqli_real_escape_string($koneksi, $_POST['id_pakaian']);
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $jumlah_tambah = 1;

    // VALIDASI USER: Memastikan id_user benar-benar terdaftar di dalam tabel 'users'
    $cek_user = mysqli_query($koneksi, "SELECT id_user FROM users WHERE id_user = '$id_user'");
    if (mysqli_num_rows($cek_user) == 0) {
        // Fallback Keamanan: Jika user tidak ditemukan, ambil ID user pertama yang tersedia di database
        $ambil_user_real = mysqli_query($koneksi, "SELECT id_user FROM users LIMIT 1");
        if (mysqli_num_rows($ambil_user_real) > 0) {
            $user_real = mysqli_fetch_assoc($ambil_user_real);
            $id_user = $user_real['id_user'];
        } else {
            echo "Eror: Tabel 'users' Anda masih kosong di database! Silakan isi minimal 1 user.";
            exit;
        }
    }

    // PENGECEKAN KERANJANG: Periksa apakah produk tersebut sudah ada di keranjang milik user ini
    $cek_keranjang = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_user = '$id_user' AND id_pakaian = '$id_pakaian'");

    if (!$cek_keranjang) {
        echo "Eror Query Cek: " . mysqli_error($koneksi);
        exit;
    }

    if (mysqli_num_rows($cek_keranjang) > 0) {
        // Jika item sudah ada, perbarui kuantitasnya (tambahkan jumlahnya)
        $data = mysqli_fetch_assoc($cek_keranjang);
        $jumlah_baru = $data['jumlah'] + $jumlah_tambah;
        
        $query_update = mysqli_query($koneksi, "UPDATE keranjang SET jumlah = '$jumlah_baru' WHERE id_user = '$id_user' AND id_pakaian = '$id_pakaian'");
        if ($query_update) {
            echo "sukses";
        } else {
            echo "Eror Update: " . mysqli_error($koneksi);
        }
    } else {
        // Jika item belum ada, masukkan sebagai baris data baru di tabel keranjang
        $query_insert = mysqli_query($koneksi, "INSERT INTO keranjang (id_user, id_pakaian, jumlah) VALUES ('$id_user', '$id_pakaian', '$jumlah_tambah')");
        if ($query_insert) {
            echo "sukses";
        } else {
            echo "Eror Insert: " . mysqli_error($koneksi);
        }
    }
} else {
    echo "request_invalid";
}
?>