<?php
include "koneksi.php";

$id_order = isset($_GET['id_order']) ? mysqli_real_escape_string($koneksi, $_GET['id_order']) : '';
$snap_token = isset($_GET['token']) ? $_GET['token'] : '';

$query_order = mysqli_query($koneksi, "SELECT * FROM orders WHERE id_order = '$id_order'");
$data_order = mysqli_fetch_assoc($query_order);

if (!$data_order) {
    echo "<div style='font-family: sans-serif; text-align: center; padding: 50px;'><h2>Pesanan tidak ditemukan.</h2><a href='katalog.php'>Kembali ke Katalog</a></div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesaikan Pembayaran - Nadane</title>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="MASUKKAN_CLIENT_KEY_MIDTRANS_MU_DI_SINI"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #7A1E1E;
            --primary-hover: #5c1414;
            --accent-color: #d4a03a;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { 
            background: var(--bg-body); 
            color: var(--text-main); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            padding: 20px;
        }

        .payment-card { 
            background: #fff; 
            padding: 40px 35px; 
            border-radius: 20px; 
            border: 1px solid var(--border-color);
            text-align: center; 
            max-width: 440px; 
            width: 100%; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
        }

        .icon-wrapper {
            width: 72px;
            height: 72px;
            background: rgba(212, 160, 58, 0.1);
            color: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 24px;
        }

        h2 { 
            font-size: 22px; 
            font-weight: 700; 
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .invoice-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }

        .invoice-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }
        .invoice-row:last-child { margin-bottom: 0; }

        .invoice-label { color: var(--text-muted); font-weight: 500; }
        .invoice-value { color: var(--text-main); font-weight: 600; }
        .invoice-value.order-id { color: var(--primary-color); font-family: monospace; font-size: 15px; }

        .amount-container {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed var(--border-color);
        }
        .amount-total {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .btn-bayar { 
            background: var(--primary-color); 
            color: #fff; 
            border: none; 
            padding: 16px 28px; 
            font-size: 16px; 
            font-weight: 600; 
            border-radius: 12px; 
            cursor: pointer; 
            width: 100%; 
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.2s, transform 0.1s;
            box-shadow: 0 4px 12px rgba(122, 30, 30, 0.15);
        }
        .btn-bayar:hover { background: var(--primary-hover); }
        .btn-bayar:active { transform: scale(0.99); }

        .btn-cancel {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .btn-cancel:hover { color: var(--primary-color); }

        .secure-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .secure-footer i { color: #10b981; }
    </style>
</head>
<body>

<div class="payment-card">
    <div class="icon-wrapper">
        <i class="fa-solid fa-wallet"></i>
    </div>

    <h2>Konfirmasi Pembayaran</h2>
    <p class="subtitle">Satu langkah lagi untuk menyelesaikan pesanan Anda</p>
    
    <div class="invoice-box">
        <div class="invoice-row">
            <span class="invoice-label">ID Pesanan</span>
            <span class="invoice-value order-id">#<?= htmlspecialchars($id_order); ?></span>
        </div>
        <div class="invoice-row">
            <span class="invoice-label">Status Logistik</span>
            <span class="invoice-value" style="color: var(--accent-color);"><i class="fa-solid fa-clock"></i> Pending</span>
        </div>
        
        <div class="amount-container">
            <div class="invoice-label" style="margin-bottom: 4px;">Total Tagihan</div>
            <div class="amount-total">Rp <?= number_format($data_order['total_harga'], 0, ',', '.'); ?></div>
        </div>
    </div>
    
    <button id="pay-button" class="btn-bayar">
        <i class="fa-solid fa-credit-card"></i> Bayar Sekarang
    </button>

    <a href="katalog.php" class="btn-cancel">Bayar Nanti & Kembali</a>

    <div class="secure-footer">
        <i class="fa-solid fa-circle-check"></i> Enkripsi Aman & Terotomatisasi oleh Midtrans
    </div>
</div>

<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay('<?= $snap_token; ?>', {
            onSuccess: function(result){
                alert("Pembayaran sukses! Terima kasih.");
                window.location.href = 'katalog.php';
            },
            onPending: function(result){
                alert("Menunggu penyelesaian pembayaran Anda.");
                window.location.href = 'katalog.php';
            },
            onError: function(result){
                alert("Pembayaran gagal, silakan coba lagi.");
            }
        });
    });
</script>

</body>
</html>