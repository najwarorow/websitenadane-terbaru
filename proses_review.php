<?php
// proses_review.php

// Pastikan database kamu sudah disesuaikan (tidak mewajibkan kolom email/user_id)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $rating = intval($_POST['rating']);
    $ulasan = htmlspecialchars($_POST['ulasan']);

    // Contoh query simpan ke database
    // $query = "INSERT INTO reviews (nama, rating, ulasan) VALUES ('$nama', '$rating', '$ulasan')";
    
    // Tampilan sukses setelah submit
    echo "<h3>Terima kasih, $nama!</h3>";
    echo "<p>Review Anda dengan rating $rating bintang telah berhasil dikirim.</p>";
}
?>