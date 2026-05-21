-- SQL Setup for Wak Rentcar System
CREATE DATABASE IF NOT EXISTS wak_rentcar;
USE wak_rentcar;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: mobil
CREATE TABLE IF NOT EXISTS mobil (
    id_mobil INT AUTO_INCREMENT PRIMARY KEY,
    merk VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    no_plat VARCHAR(20) NOT NULL UNIQUE,
    harga_sewa INT NOT NULL,
    status ENUM('Tersedia', 'Disewa') DEFAULT 'Tersedia',
    gambar VARCHAR(255) DEFAULT 'default_car.jpg'
);

-- Table: pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_telp VARCHAR(20) NOT NULL,
    alamat TEXT,
    nik VARCHAR(20) UNIQUE
);

-- Table: booking
CREATE TABLE IF NOT EXISTS booking (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    id_mobil INT NOT NULL,
    tgl_sewa DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    durasi INT NOT NULL,
    total_biaya INT NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Selesai', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_mobil) REFERENCES mobil(id_mobil)
);

-- Table: pengembalian
CREATE TABLE IF NOT EXISTS pengembalian (
    id_pengembalian INT AUTO_INCREMENT PRIMARY KEY,
    id_booking INT NOT NULL,
    tgl_dikembalikan DATE NOT NULL,
    denda INT DEFAULT 0,
    kondisi_mobil TEXT,
    FOREIGN KEY (id_booking) REFERENCES booking(id_booking)
);

-- Table: pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_booking INT NOT NULL,
    tgl_bayar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_bayar INT NOT NULL,
    status_bayar ENUM('Lunas', 'Belum Lunas') DEFAULT 'Belum Lunas',
    FOREIGN KEY (id_booking) REFERENCES booking(id_booking)
);

-- Insert Default Admin (password: admin123)
-- Hash: $2y$10$8WJjB6l6Q6Y.U8N8PjY6Uu.X3R5e1g4bQ5m0z2.f7V6l9p2z2Q2w. (just an example, better to generate)
INSERT INTO admin (username, password, nama_lengkap) 
VALUES ('admin', '$2y$10$m6/j8B5mD.Yh0zQpX1/X.O8Z5N.Pqf0m.k3y9b0Z1m.K0R9v8Q0u.', 'Admin Wak Rentcar')
ON DUPLICATE KEY UPDATE username=username;

-- Insert Sample Data for Testing
INSERT INTO mobil (merk, model, no_plat, harga_sewa, status) VALUES 
('Honda', 'Brio', 'KB 1234 AA', 300000, 'Tersedia'),
('Toyota', 'Avanza', 'KB 5678 BB', 400000, 'Disewa'),
('Mitsubishi', 'Xpander', 'KB 9012 CC', 500000, 'Tersedia'),
('Toyota', 'Innova', 'KB 3456 DD', 600000, 'Tersedia');

INSERT INTO pelanggan (nama, no_telp, alamat, nik) VALUES 
('Budi Santoso', '081234567890', 'Jl. Merdeka No. 1', '1234567890123456'),
('Siti Aminah', '082198765432', 'Jl. Sudirman No. 10', '6543210987654321');

INSERT INTO booking (id_pelanggan, id_mobil, tgl_sewa, tgl_kembali, durasi, total_biaya, status) VALUES 
(1, 1, '2026-05-15', '2026-05-18', 3, 900000, 'Confirmed'),
(2, 2, '2026-05-16', '2026-05-18', 2, 800000, 'Pending');

INSERT INTO pembayaran (id_booking, total_bayar, status_bayar) VALUES 
(1, 900000, 'Lunas'),
(2, 800000, 'Belum Lunas');
