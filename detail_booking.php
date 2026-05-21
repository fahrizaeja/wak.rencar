<?php
/**
 * Detail Booking Pelanggan - Wak Rentcar
 * Menampilkan ringkasan pesanan dan tombol konfirmasi WA
 */
require_once 'config/database.php';

// 1. Validasi ID Booking
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    die("<div style='text-align:center; padding:50px; color:white; background:#0f0f0f; min-height:100vh;'>
            <h2 style='font-family:sans-serif;'>Booking tidak ditemukan atau ID tidak valid.</h2>
            <a href='index.php' style='color:#e50914; text-decoration:none;'>Kembali ke Beranda</a>
         </div>");
}

// 2. Ambil Data Booking Lengkap (JOIN)
$sql = "SELECT b.*, p.nama_lengkap, p.no_hp, m.nama_mobil, m.plat_nomor 
        FROM booking b 
        JOIN pelanggan p ON b.pelanggan_id = p.id 
        JOIN mobil m ON b.mobil_id = m.id 
        WHERE b.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("<div style='text-align:center; padding:50px; color:white; background:#0f0f0f; min-height:100vh;'>
            <h2 style='font-family:sans-serif;'>Maaf, data booking dengan ID #$id tidak ditemukan.</h2>
            <a href='index.php' style='color:#e50914; text-decoration:none;'>Kembali ke Beranda</a>
         </div>");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking #<?= $id ?> | Wak Rentcar</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #070707;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .booking-container {
            width: 100%;
            max-width: 600px;
            animation: fadeIn 0.6s ease-out;
        }

        .booking-card {
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(229, 9, 20, 0.2);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        .booking-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #e50914, #8a030b);
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: #fff;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .status-confirmed { background: rgba(40, 167, 69, 0.1); color: #28a745; border-color: rgba(40, 167, 69, 0.2); }

        .info-section {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-row:last-child { border-bottom: none; }

        .label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .value {
            font-weight: 600;
            color: #fff;
            text-align: right;
        }

        .car-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(229, 9, 20, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(229, 9, 20, 0.1);
        }

        .car-icon {
            font-size: 2rem;
            color: var(--primary);
        }

        .car-details h3 {
            font-size: 1.1rem;
            margin: 0;
        }

        .car-details p {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin: 0;
        }

        .btn-wa {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #25d366;
            color: #fff;
            text-decoration: none;
            padding: 18px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(37, 211, 102, 0.2);
            margin-bottom: 1rem;
        }

        .btn-wa:hover {
            transform: translateY(-3px);
            background: #1eb954;
            box-shadow: 0 15px 30px rgba(37, 211, 102, 0.4);
        }

        .btn-back {
            display: block;
            text-align: center;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .btn-back:hover { color: #fff; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            .booking-card { padding: 1.5rem; }
            .header h1 { font-size: 1.5rem; }
            .info-row { flex-direction: column; gap: 4px; }
            .value { text-align: left; }
        }
    </style>
</head>
<body>

    <div class="booking-container">
        <div class="booking-card">
            <div class="header">
                <p style="color: var(--primary); font-weight: 700; margin-bottom: 5px;">PESANAN BERHASIL</p>
                <h1>ID Booking #<?= str_pad($data['id'], 5, '0', STR_PAD_LEFT) ?></h1>
                <span class="status-badge <?= $data['status_booking'] == 'Confirmed' ? 'status-confirmed' : '' ?>">
                    <i class="fas fa-clock"></i> <?= e($data['status_booking']) ?>
                </span>
            </div>

            <div class="car-info">
                <div class="car-icon"><i class="fas fa-car"></i></div>
                <div class="car-details">
                    <h3><?= e($data['nama_mobil']) ?></h3>
                    <p><?= e($data['plat_nomor']) ?></p>
                </div>
            </div>

            <div class="info-section">
                <div class="info-row">
                    <span class="label">Nama Pelanggan</span>
                    <span class="value"><?= e($data['nama_lengkap']) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">No. HP</span>
                    <span class="value"><?= e($data['no_hp']) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Periode Sewa</span>
                    <span class="value"><?= format_tgl($data['tgl_mulai']) ?> - <?= format_tgl($data['tgl_selesai']) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Durasi</span>
                    <span class="value"><?= $data['total_hari'] ?> Hari</span>
                </div>
                <div class="info-row" style="border-top: 1px dashed rgba(255,255,255,0.1); margin-top: 5px; padding-top: 15px;">
                    <span class="label" style="color: #fff; font-weight: 700;">Total Biaya</span>
                    <span class="value" style="color: #28a745; font-size: 1.2rem; font-weight: 800;">
                        <?= format_rupiah($data['total_harga']) ?>
                    </span>
                </div>
            </div>

            <p style="text-align: center; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 2rem;">
                Mohon tunggu, Admin kami akan segera menghubungi Anda via WhatsApp untuk verifikasi lebih lanjut.
            </p>

            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
        
        <p style="text-align: center; margin-top: 2rem; font-size: 0.8rem; color: #444;">
            &copy; <?= date('Y') ?> Wak Rentcar. All rights reserved.
        </p>
    </div>

</body>
</html>
<?php 
$stmt->close();
$conn->close(); 
?>
