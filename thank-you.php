<?php
session_start();
if (!isset($_SESSION['booking_success'])) {
    header("Location: index.php");
    exit;
}
$booking = $_SESSION['booking_success'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil | Wak Rentcar</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background: #0f0f0f; color: white; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .success-card { max-width: 500px; width: 90%; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); padding: 40px; border-radius: 24px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .success-icon { width: 80px; height: 80px; background: rgba(40, 167, 69, 0.1); color: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 40px; }
        h1 { font-family: 'Outfit', sans-serif; font-size: 2rem; margin-bottom: 10px; color: var(--primary); }
        .details { background: rgba(255, 255, 255, 0.03); padding: 20px; border-radius: 16px; margin: 25px 0; text-align: left; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; }
        .detail-row span:first-child { color: #888; }
        .btn-home { display: inline-block; width: 100%; background: #e50914; color: white; text-decoration: none; padding: 15px; border-radius: 12px; font-weight: 700; transition: transform 0.3s; }
        .btn-home:hover { transform: translateY(-3px); }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <i data-lucide="check-circle"></i>
        </div>
        <h1>Pemesanan Berhasil!</h1>
        <p>Terima kasih telah mempercayakan perjalanan Anda kepada wak.rentcar. Admin kami akan segera menghubungi Anda melalui WhatsApp untuk verifikasi.</p>
        
        <div class="details">
            <div class="detail-row">
                <span>Mobil:</span>
                <span><?= htmlspecialchars($booking['nama_mobil']) ?></span>
            </div>
            <div class="detail-row">
                <span>Tanggal Sewa:</span>
                <span><?= date('d M Y', strtotime($booking['tgl_mulai'])) ?></span>
            </div>
            <div class="detail-row">
                <span>Total Harga:</span>
                <span style="color: #28a745; font-weight: 700;">Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?></span>
            </div>
            <div class="detail-row">
                <span>ID Pesanan:</span>
                <span>#WR-<?= str_pad($booking['booking_id'], 5, '0', STR_PAD_LEFT) ?></span>
            </div>
        </div>

        <a href="detail_booking.php?id=<?= $booking['booking_id'] ?>" class="btn-home" style="margin-bottom: 10px; background: #28a745; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);">
            <i data-lucide="external-link" style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 5px;"></i> 
            Lihat Detail Pesanan
        </a>
        <a href="index.php" class="btn-home" style="background: rgba(255,255,255,0.05); color: #fff; border: 1px solid rgba(255,255,255,0.1);">Kembali ke Beranda</a>
    </div>

    <script>
        lucide.createIcons();
        // Clear session after showing
        <?php unset($_SESSION['booking_success']); ?>
    </script>
</body>
</html>
