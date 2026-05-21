<?php
/**
 * Proses Booking Customer - Wak Rentcar
 * Menggunakan Database Transaction (MySQLi)
 */
session_start();
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil & Sanitasi Input
    $mobil_id     = (int)$_POST['mobil_id'];
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $nik          = mysqli_real_escape_string($conn, trim($_POST['nik']));
    $tgl_mulai    = $_POST['tgl_mulai'];
    $tgl_selesai  = $_POST['tgl_selesai'];

    // 2. Validasi Tanggal
    $today = date('Y-m-d');
    if ($tgl_mulai < $today) {
        die("<script>alert('Tanggal mulai tidak boleh sebelum hari ini!'); window.history.back();</script>");
    }
    if ($tgl_selesai < $tgl_mulai) {
        die("<script>alert('Tanggal selesai tidak boleh sebelum tanggal mulai!'); window.history.back();</script>");
    }

    // 3. Hitung Durasi & Total Harga
    $start_date = new DateTime($tgl_mulai);
    $end_date   = new DateTime($tgl_selesai);
    $durasi     = $start_date->diff($end_date)->days ?: 1;

    // Ambil harga mobil
    $res_mobil = mysqli_query($conn, "SELECT harga_sewa, status_mobil, nama_mobil FROM mobil WHERE id = $mobil_id");
    $data_mobil = mysqli_fetch_assoc($res_mobil);

    if (!$data_mobil || $data_mobil['status_mobil'] !== 'Tersedia') {
        die("<script>alert('Maaf, mobil ini sedang tidak tersedia. Silakan pilih mobil lain.'); window.location.href='index.php#fleet';</script>");
    }

    $total_harga = $durasi * $data_mobil['harga_sewa'];

    $jenis_rental_post = isset($_POST['jenis_rental']) ? trim($_POST['jenis_rental']) : 'Lepas Kunci';
    $jenis_rental = mysqli_real_escape_string($conn, $jenis_rental_post);

    // 3.5 Proses Upload Bukti Transfer
    $bukti_path = null;
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['bukti_transfer']['tmp_name'];
        $file_name = $_FILES['bukti_transfer']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png'];
        
        if (in_array($file_ext, $allowed_exts)) {
            $upload_dir = 'uploads/bukti/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $new_file_name = 'bukti_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $dest_path = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($tmp_name, $dest_path)) {
                $bukti_path = $new_file_name;
            } else {
                die("<script>alert('Gagal mengupload bukti transfer.'); window.history.back();</script>");
            }
        } else {
            die("<script>alert('Format file bukti transfer harus JPG atau PNG.'); window.history.back();</script>");
        }
    } else {
        die("<script>alert('Bukti transfer wajib diupload!'); window.history.back();</script>");
    }

    // 4. MULAI TRANSAKSI DATABASE
    mysqli_begin_transaction($conn);

    try {
        // A. Cek atau Tambah Pelanggan
        $check_pelanggan = mysqli_query($conn, "SELECT id FROM pelanggan WHERE no_hp = '$no_hp'");
        if (mysqli_num_rows($check_pelanggan) > 0) {
            $pelanggan_id = mysqli_fetch_assoc($check_pelanggan)['id'];
            // Update data pelanggan jika perlu
            mysqli_query($conn, "UPDATE pelanggan SET nama_lengkap = '$nama_lengkap', email = '$email', nik_ktp = '$nik' WHERE id = $pelanggan_id");
        } else {
            $sql_ins_p = "INSERT INTO pelanggan (nama_lengkap, no_hp, email, nik_ktp) VALUES ('$nama_lengkap', '$no_hp', '$email', '$nik')";
            mysqli_query($conn, $sql_ins_p);
            $pelanggan_id = mysqli_insert_id($conn);
        }

        // B. Insert ke Tabel Booking
        $sql_booking = "INSERT INTO booking (pelanggan_id, mobil_id, jenis_rental, tgl_mulai, tgl_selesai, total_hari, total_harga, status_booking) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')";
        $stmt_b = mysqli_prepare($conn, $sql_booking);
        mysqli_stmt_bind_param($stmt_b, "iisssii", $pelanggan_id, $mobil_id, $jenis_rental, $tgl_mulai, $tgl_selesai, $durasi, $total_harga);
        mysqli_stmt_execute($stmt_b);
        $booking_id = mysqli_insert_id($conn);

        // C. Insert ke Tabel Pembayaran
        $sql_bayar = "INSERT INTO pembayaran (booking_id, status_bayar, bukti_transfer, metode_bayar) VALUES (?, 'Menunggu Verifikasi', ?, 'Transfer Bank')";
        $stmt_pay = mysqli_prepare($conn, $sql_bayar);
        mysqli_stmt_bind_param($stmt_pay, "is", $booking_id, $bukti_path);
        mysqli_stmt_execute($stmt_pay);

        // D. Update Status Mobil
        mysqli_query($conn, "UPDATE mobil SET status_mobil = 'Disewa' WHERE id = $mobil_id");

        // COMMIT SEMUA PERUBAHAN
        mysqli_commit($conn);

        // 5. REDIRECT SUKSES
        $_SESSION['booking_success'] = [
            'nama_mobil' => $data_mobil['nama_mobil'],
            'tgl_mulai' => $tgl_mulai,
            'total_harga' => $total_harga,
            'booking_id' => $booking_id
        ];
        header("Location: thank-you.php");
        exit;

    } catch (Exception $e) {
        // ROLLBACK JIKA ADA ERROR
        mysqli_rollback($conn);
        die("<script>alert('Gagal memproses pesanan: " . $e->getMessage() . "'); window.history.back();</script>");
    }
} else {
    header("Location: index.php");
}
?>
