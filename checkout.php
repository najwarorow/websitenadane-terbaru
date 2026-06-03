<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

// 1. Ambil data dari keranjang belanja user
$query_keranjang = mysqli_query($koneksi, "
    SELECT k.*, p.nama_pakaian, p.harga 
    FROM keranjang k 
    JOIN pakaian_adat p ON k.id_pakaian = p.id_pakaian 
    WHERE k.id_user = '$id_user'
");

if (!$query_keranjang) {
    die("<div style='font-family:sans-serif; padding:25px; background:#fff1f2; color:#9f1239; border:1px solid #fda4af; border-radius:12px; margin:30px;'>
            <h3>Gagal Mengambil Data Keranjang!</h3>
            <p><strong>Error:</strong> " . mysqli_error($koneksi) . "</p>
         </div>");
}

if (mysqli_num_rows($query_keranjang) == 0) {
    echo "<script>alert('Keranjang belanja Anda kosong!'); window.location.href='katalog.php';</script>";
    exit;
}

$subtotal = 0;
$list_items = [];
while ($row = mysqli_fetch_assoc($query_keranjang)) {
    $list_items[] = $row;
    $subtotal += ($row['harga'] * $row['jumlah']);
}

$biaya_kirim = 20000; 
$total_final = $subtotal + $biaya_kirim;

// Membuat Order ID unik berbasis waktu
$order_id_simulasi = "NADANE-" . time() . "-" . $id_user; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Nadane Store</title>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="GANTI_DENGAN_CLIENT_KEY_MIDTRANS_ANDA"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f7f9fa; padding: 40px; color: #1e293b; }
        .checkout-container { display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; max-width: 1100px; margin: 0 auto; }
        .section-box { background: #fff; padding: 30px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; }
        h2 { font-size: 20px; margin-bottom: 20px; color: #7A1E1E; font-weight: 600; }
        .product-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f3f4f6; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 5px; color: #64748b; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; background: #f8fafc; font-size: 14px; }
        .form-control:focus { border-color: #7A1E1E; background: #fff; }
        
        /* Komponen Metode Pembayaran */
        .payment-options { display: flex; flex-direction: column; gap: 12px; margin: 20px 0; }
        .payment-method-item { display: flex; align-items: flex-start; padding: 15px; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer; transition: 0.2s; background: #f8fafc; }
        .payment-method-item:hover { border-color: #7A1E1E; background: #fff8f8; }
        .payment-method-item input[type="radio"] { margin-right: 15px; margin-top: 4px; accent-color: #7A1E1E; transform: scale(1.2); }
        .payment-method-item label { display: flex; flex-direction: column; cursor: pointer; width: 100%; }
        .payment-method-item .method-title { font-weight: 600; font-size: 14px; color: #1e293b; }
        .payment-method-item .method-desc { font-size: 12px; color: #64748b; margin-bottom: 5px; }
        
        .sub-payment-channels { display: none; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #cbd5e1; }
        .channel-badge { background: #fff; border: 1px solid #e2e8f0; padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; color: #475569; text-align: center; }
        
        input[type="radio"]:checked ~ label .sub-payment-channels { display: grid; }
        
        .btn-order { width: 100%; background: #7A1E1E; color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.2s; margin-top: 10px; }
        .btn-order:hover { background: #5c1414; }
    </style>
</head>
<body>

<div class="checkout-container">
    <div class="section-box">
        <h2>Order Overview</h2>
        <?php foreach ($list_items as $item): ?>
        <div class="product-item">
            <div>
                <h4 style="font-weight:600; text-transform: capitalize;"><?= htmlspecialchars($item['nama_pakaian']); ?></h4>
                <p style="font-size: 13px; color: #6b7280;">Jumlah: <?= $item['jumlah']; ?>x</p>
            </div>
            <div style="font-weight: 600; color: #1e293b;">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></div>
        </div>
        <?php endforeach; ?>
        
        <div style="margin-top: 20px; padding-top: 15px; border-top: 2px dashed #e5e7eb; font-size: 14px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                <span style="color: #64748b;">Subtotal:</span> <span style="font-weight:500;">Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color: #64748b;">Ongkir:</span> <span style="font-weight:500;">Rp <?= number_format($biaya_kirim, 0, ',', '.'); ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top: 10px; padding-top:10px; border-top:1px solid #e2e8f0;">
                <h3 style="color: #7A1E1E; font-weight:700; font-size: 18px;">Total Bayar:</h3>
                <h3 style="color: #d4a03a; font-weight:700; font-size: 20px;">Rp <?= number_format($total_final, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

    <div class="section-box">
        <h2>Payment Details</h2>
        <form id="form-checkout">
            <input type="hidden" id="total_harga" value="<?= $total_final; ?>">
            <input type="hidden" id="order_id_midtrans" value="<?= $order_id_simulasi; ?>">
            
            <div class="form-group">
                <label for="nama_penerima">Nama Penerima</label>
                <input type="text" id="nama_penerima" class="form-control" placeholder="Masukkan nama lengkap penerima" required>
            </div>
            <div class="form-group">
                <label for="alamat_pengiriman">Alamat Lengkap Pengiriman</label>
                <textarea id="alamat_pengiriman" class="form-control" rows="3" style="resize:none;" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, dan kode pos" required></textarea>
            </div>
            
            <div class="form-group" style="margin-top: 20px;">
                <label style="font-weight: 600; color: #1e293b;">Pilih Metode Pembayaran</label>
                <div class="payment-options">
                    
                    <div class="payment-method-item" onclick="document.getElementById('pay_bank').checked = true;">
                        <input type="radio" id="pay_bank" name="payment_method" value="bank_transfer" checked>
                        <label for="pay_bank">
                            <span class="method-title">Transfer Bank / Virtual Account</span>
                            <span class="method-desc">Dapatkan Nomor VA resmi untuk transfer otomatis via m-banking.</span>
                            <div class="sub-payment-channels">
                                <div class="channel-badge">BCA Virtual Account</div>
                                <div class="channel-badge">Mandiri Virtual Account</div>
                                <div class="channel-badge">BNI Virtual Account</div>
                                <div class="channel-badge">BRI Virtual Account</div>
                            </div>
                        </label>
                    </div>

                    <div class="payment-method-item" onclick="document.getElementById('pay_ewallet').checked = true;">
                        <input type="radio" id="pay_ewallet" name="payment_method" value="echannel">
                        <label for="pay_ewallet">
                            <span class="method-title">E-Wallet / QRIS Instant</span>
                            <span class="method-desc">Langsung memunculkan Kode QRIS di layar untuk di-scan HP-mu.</span>
                            <div class="sub-payment-channels">
                                <div class="channel-badge">QRIS (DANA, OVO, LinkAja)</div>
                                <div class="channel-badge">GoPay / ShopeePay</div>
                            </div>
                        </label>
                    </div>

                    <div class="payment-method-item" onclick="document.getElementById('pay_store').checked = true;">
                        <input type="radio" id="pay_store" name="payment_method" value="cstore">
                        <label for="pay_store">
                            <span class="method-title">Gerai Retail / Minimarket</span>
                            <span class="method-desc">Dapatkan kode pembayaran unik untuk dibawa ke kasir minimarket.</span>
                            <div class="sub-payment-channels">
                                <div class="channel-badge">Alfamart / Alfamidi</div>
                                <div class="channel-badge">Indomaret</div>
                            </div>
                        </label>
                    </div>
                    
                    <div class="payment-method-item" onclick="document.getElementById('pay_cod').checked = true;">
                        <input type="radio" id="pay_cod" name="payment_method" value="cod">
                        <label for="pay_cod">
                            <span class="method-title">Cash on Delivery (COD)</span>
                            <span class="method-desc">Bayar tunai langsung di tempat saat pakaian adat sampai.</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <button type="button" id="pay-button" class="btn-order">Pilih Pembayaran & Buat Pesanan</button>
        </form>
    </div>
</div>

<script type="text/javascript">
    var payButton = document.getElementById('pay-button');

    payButton.addEventListener('click', function (e) {
        e.preventDefault();
        
        if(document.getElementById('nama_penerima').value.trim() == "" || document.getElementById('alamat_pengiriman').value.trim() == "") {
            alert("Silakan lengkapi nama penerima dan alamat pengiriman terlebih dahulu!");
            return;
        }

        var total_harga = document.getElementById('total_harga').value;
        var alamat = document.getElementById('alamat_pengiriman').value;
        var order_id = document.getElementById('order_id_midtrans').value;
        var metodePembayaran = document.querySelector('input[name="payment_method"]:checked').value;

        var formData = new FormData();
        formData.append('total_harga', total_harga);
        formData.append('alamat_pengiriman', alamat);
        formData.append('order_id', order_id);
        formData.append('payment_type', metodePembayaran); 

        // Kirim ke backend
        fetch('proses_checkout_otomatis.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // Memastikan jika backend error, kita bisa membaca teks aslinya untuk debugging
            if (!response.ok) {
                throw new Error("HTTP error " + response.status);
            }
            return response.json(); 
        })
        .then(data => {
            if(data.status === "sukses") {
                if (metodePembayaran === "cod") {
                    alert("Pesanan COD Berhasil! Pakaian adat akan segera dikirim ke alamatmu.");
                    window.location.href = 'katalog.php';
                } else {
                    bukaPilihanPembayaran(data.token);
                }
            } else {
                alert("Gagal dari Midtrans: " + data.pesan);
            }
        })
        .catch(error => {
            console.error('Error detail:', error);
            alert("Sistem dialihkan ke simpan database lokal (Offline Mode) atau periksa kunci konfigurasi Server Key Anda.");
            window.location.href = 'katalog.php';
        });
    });

    function bukaPilihanPembayaran(tokenMidtrans) {
        if (!tokenMidtrans || tokenMidtrans === '') {
            alert("Token pembayaran tidak valid. Transaksi dicatat offline.");
            window.location.href = 'katalog.php';
            return;
        }

        window.snap.pay(tokenMidtrans, {
            onSuccess: function(result){
                alert("Pembayaran Anda berhasil dikonfirmasi! Terima kasih.");
                window.location.href = 'katalog.php'; 
            },
            onPending: function(result){
                alert("Pesanan disimpan! Silakan ikuti instruksi pembayaran yang tertera.");
                window.location.href = 'katalog.php'; 
            },
            onError: function(result){
                alert("Maaf, proses pembayaran gagal.");
                window.location.href = 'katalog.php';
            },
            onClose: function(){
                alert('Jendela ditutup. Status pesanan tetap pending di database.');
                window.location.href = 'katalog.php';
            }
        });
    }
</script>

</body>
</html>