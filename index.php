<?php
session_start();
require_once 'config/database.php';

// Fetch all cars (Available, Rented, Maintenance)
$result = mysqli_query($conn, "SELECT * FROM mobil ORDER BY harga_sewa ASC");
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WakRenCar | Sewa Mobil Premium Pontianak</title>
    <meta
      name="description"
      content="Temukan layanan sewa mobil terbaik di Pontianak bersama WakRenCar. Pesan perjalanan nyaman Anda hari ini."
    />
    <link rel="stylesheet" href="style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800&display=swap"
      rel="stylesheet"
    />
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
      /* Additional minimal styles for the booking form section */
      #booking { scroll-margin-top: 100px; padding: 60px 0; }
      .booking-form-wrapper { max-width: 800px; margin: 0 auto; padding: 30px; border-radius: 20px; }
      .selected-car-info { margin-bottom: 20px; padding: 15px; border-left: 4px solid var(--primary); background: rgba(229, 9, 20, 0.1); }
      .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
      @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
      /* Car Status & Disabled States */
      .btn-disabled { 
        background: #333 !important; 
        color: #777 !important; 
        cursor: not-allowed !important; 
        box-shadow: none !important;
        transform: none !important;
        border: 1px solid rgba(255,255,255,0.1) !important;
      }
      .car-status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        z-index: 10;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      .badge-rented { background: rgba(229, 9, 20, 0.9); color: white; }
      .badge-maintenance { background: #ffc107; color: #000; }
      .car-image { position: relative; }
      .car-card.unavailable { opacity: 0.85; filter: grayscale(0.3); }
    </style>
  </head>
  <body class="dark-theme">
    <nav id="navbar" class="navbar">
      <div class="container">
        <a href="#" class="logo">
          <img
            src="images/logo_wakrencar.jpg"
            alt="WakRenCar Logo"
            class="brand-logo"
          />
          <span class="logo-text">WakRenCar</span>
        </a>
        <ul class="nav-links" id="nav-links">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#fleet">Armada</a></li>
          <li><a href="#layanan">Layanan</a></li>
          <li><a href="#harga">Harga</a></li>
          <li><a href="#testimoni">Testimoni</a></li>
          <li><a href="#syarat">Syarat</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ul>
        <div class="nav-actions">
          <button
            class="btn btn-primary nav-cta"
            onclick="window.location.hash = '#fleet'"
          >
            Pesan Sekarang
          </button>
          <div class="menu-toggle" id="mobile-menu">
            <span></span>
            <span></span>
            <span></span>
          </div>
        </div>
      </div>
    </nav>

    <main>
      <section id="home" class="hero">
        <div class="hero-slider">
          <div
            class="slide active"
            style="background-image: url(&quot;images/Honda Brio.jpeg&quot;)"
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Toyota All New Avanza.jpeg&quot;);
            "
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Toyota Kijang Innova Reborn.jpeg&quot;);
            "
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Toyota Kijang Innova Zenix.jpeg&quot;);
            "
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Mitsubishi Pajero Sport Facelift .jpeg&quot;);
            "
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Toyota Fortuner GR Sport.jpeg&quot;);
            "
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Toyota Hiace Premio.jpeg&quot;);
            "
          ></div>
          <div
            class="slide"
            style="
              background-image: url(&quot;images/Toyota Hilux Double Cab.jpeg&quot;);
            "
          ></div>
        </div>
        <div class="hero-overlay"></div>

        <div class="container hero-content">
          <div class="hero-text">
            <h1 class="reveal">Perjalanan <span>Nyaman</span> Tanpa Batas</h1>
            <p class="reveal">
              Rasakan kenyamanan berkendara dengan armada premium kami. Sewa
              mobil terbaik dengan harga terjangkau hanya di wak.rentcar
              Pontianak.
            </p>
            <div class="hero-actions reveal">
              <a href="#fleet" class="btn btn-primary">Lihat Armada</a>
              <a href="#layanan" class="btn btn-outline"
                >Pelajari Lebih Lanjut</a
              >
            </div>
          </div>
          <div class="hero-form glass reveal">
            <h3>Pemesanan Cepat</h3>
            <form id="quick-booking">
              <div class="input-group">
                <label>Lokasi Penjemputan</label>
                <input
                  type="text"
                  value="Pontianak Tengah"
                  placeholder="Ketik lokasi atau bandara (contoh: Supadio)"
                  required
                />
              </div>
              <div class="input-row">
                <div class="input-group">
                  <label>Tanggal</label>
                  <input type="date" required />
                </div>
                <div class="input-group">
                  <label>Durasi (Hari)</label>
                  <input type="number" value="1" min="1" max="30" required />
                </div>
              </div>
              <button type="submit" class="btn btn-primary btn-full">
                🚗 Pesan via WhatsApp
              </button>
            </form>
          </div>
        </div>
        <div class="hero-bg-accent"></div>
      </section>

      <!-- SECTION TENTANG KAMI -->
      <section id="tentang" class="section tentang-section">
        <div class="container">
          <div class="tentang-wrapper glass">
            <div
              class="section-header"
              style="text-align: left; margin-bottom: 1.5rem"
            >
              <h2>Tentang <span>wak.rentcar</span></h2>
            </div>
            <div class="tentang-body">
              <p>
                Berbasis di <strong>Pontianak</strong>, wak.rentcar didirikan
                dengan satu komitmen utama: menyediakan pengalaman dan mobilitas
                perjalanan yang aman, nyaman, dan berkelas bagi setiap klien
                kami.
              </p>
              <p>
                Kami memahami bahwa setiap perjalanan Anda &mdash; baik itu
                urusan bisnis penting, jamuan VIP, hingga liburan keluarga
                &mdash; membutuhkan armada yang selalu dalam performa prima.
                Oleh karena itu, seluruh unit kendaraan kami dikelola dengan
                standar perawatan tertinggi, diiringi oleh layanan pengemudi
                atau lepas kunci selama 24 jam di seluruh Kalimantan Barat.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section id="fleet" class="fleet section">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title">Jelajahi <span>Armada Kami</span></h2>
            <p>
              Temukan berbagai pilihan kendaraan premium dan ekonomis yang
              sesuai dengan kebutuhan Anda di Pontianak.
            </p>
          </div>
          
          <div class="car-grid" id="car-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while($mobil = mysqli_fetch_assoc($result)): ?>
              <div class="car-card glass reveal <?= $mobil['status_mobil'] !== 'Tersedia' ? 'unavailable' : '' ?>">
                <div class="car-image">
                  <?php if ($mobil['status_mobil'] === 'Disewa'): ?>
                    <span class="car-status-badge badge-rented">Disewa</span>
                  <?php elseif ($mobil['status_mobil'] === 'Maintenance'): ?>
                    <span class="car-status-badge badge-maintenance">Maintenance</span>
                  <?php endif; ?>
                  <img src="uploads/mobil/<?= htmlspecialchars($mobil['gambar'] ?: 'default_car.jpg') ?>" 
                       alt="<?= htmlspecialchars($mobil['nama_mobil']) ?>">
                </div>
                <div class="car-info">
                  <h3><?= htmlspecialchars($mobil['nama_mobil']) ?></h3>
                  <p class="car-merk"><?= htmlspecialchars($mobil['merk']) ?> (<?= htmlspecialchars($mobil['tahun']) ?>)</p>
                  <div class="car-meta">
                    <span class="badge-kapasitas">
                      <i data-lucide="users" size="14"></i>
                      <?= (stripos($mobil['nama_mobil'], 'Brio') !== false) ? '5 Kursi' : '7 Kursi' ?>
                    </span>
                    <span class="badge-bbm">
                      <i data-lucide="fuel" size="14"></i>
                      <?= htmlspecialchars($mobil['bahan_bakar']) ?>
                    </span>
                    <span class="badge-transmisi">
                      <i data-lucide="cog" size="14"></i>
                      <?= htmlspecialchars($mobil['transmisi']) ?>
                    </span>
                  </div>
                  <div class="car-footer">
                    <div class="car-price">
                      <span class="amount">Rp <?= number_format($mobil['harga_sewa'], 0, ',', '.') ?></span>
                      <span class="unit">/hari</span>
                    </div>
                    
                    <?php if ($mobil['status_mobil'] === 'Tersedia'): ?>
                      <a href="#booking" class="btn btn-primary btn-sewa" 
                         data-mobil-id="<?= $mobil['id'] ?>" 
                         data-mobil-name="<?= htmlspecialchars($mobil['nama_mobil']) ?>"
                         data-harga="<?= $mobil['harga_sewa'] ?>"
                         data-layanan="<?= $mobil['layanan_mobil'] ?>">Sewa Sekarang</a>
                    <?php elseif ($mobil['status_mobil'] === 'Disewa'): ?>
                      <button class="btn btn-disabled" title="Mobil ini sedang dalam masa sewa" disabled>
                        <i data-lucide="lock" size="16" style="margin-right: 5px;"></i> Sedang Disewa
                      </button>
                    <?php else: ?>
                      <button class="btn btn-disabled" title="Sedang dalam perbaikan" disabled>
                        <i data-lucide="wrench" size="16" style="margin-right: 5px;"></i> Maintenance
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div class="glass" style="grid-column: span 3; padding: 40px; text-align: center; border-radius: 20px;">
                <i data-lucide="car" size="48" style="color: var(--primary); margin-bottom: 15px;"></i>
                <p>Belum ada armada yang tersedia saat ini.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- SECTION BOOKING FORM (NEW) -->
      <section id="booking" class="section booking-section">
        <div class="container">
          <div class="section-header">
            <h2>Form <span>Pemesanan</span></h2>
            <p>Lengkapi data di bawah ini untuk melakukan pemesanan mobil.</p>
          </div>
          
          <div class="booking-form-wrapper glass reveal">
            <div id="selected-car-display" class="selected-car-info" style="display:none;">
              <strong>Mobil Terpilih:</strong> <span id="car-name-text">-</span>
            </div>

            <form action="proses_booking.php" method="POST" id="main-booking-form" enctype="multipart/form-data">
              <input type="hidden" name="mobil_id" id="form-mobil-id" required>
              <input type="hidden" name="harga_per_hari" id="form-harga-per-hari">
              
              <div class="form-grid">
                <div class="input-group">
                  <label for="nama_lengkap">Nama Lengkap</label>
                  <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
                </div>
                <div class="input-group">
                  <label for="no_hp">Nomor WhatsApp</label>
                  <input type="text" name="no_hp" id="no_hp" placeholder="Contoh: 081234567890" required>
                </div>
                <div class="input-group">
                  <label for="email">Email (Opsional)</label>
                  <input type="email" name="email" id="email" placeholder="email@contoh.com">
                </div>
                <div class="input-group">
                  <label for="nik">NIK KTP</label>
                  <input type="text" name="nik" id="nik" placeholder="Masukkan NIK KTP Anda" required>
                </div>
                <div class="input-group">
                  <label for="tgl_mulai">Tanggal Mulai Sewa</label>
                  <input type="date" name="tgl_mulai" id="tgl_mulai" required min="<?= date('Y-m-d') ?>">
                </div>
                <div class="input-group">
                  <label for="tgl_selesai">Tanggal Selesai Sewa</label>
                  <input type="date" name="tgl_selesai" id="tgl_selesai" required min="<?= date('Y-m-d') ?>">
                </div>
                <div class="input-group" id="jenis-rental-group">
                  <label for="jenis_rental">Jenis Rental</label>
                  <select name="jenis_rental" id="jenis_rental" required style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 12px; border-radius: 12px; outline: none;">
                    <option value="Lepas Kunci">Lepas Kunci</option>
                    <option value="Dengan Sopir">Dengan Sopir</option>
                  </select>
                  <small id="jenis-rental-info" style="color: var(--primary); display: none; margin-top: 5px; font-size: 0.75rem;"></small>
                </div>
              </div>

              <div id="booking-summary" class="glass" style="margin-top: 20px; padding: 15px; border-radius: 12px; display: none;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                  <span>Durasi Sewa:</span>
                  <span id="summary-days">0 Hari</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 700; color: var(--primary); font-size: 1.2rem;">
                  <span>Total Harga:</span>
                  <span id="summary-total">Rp 0</span>
                </div>
              </div>

              <div id="payment-info" class="glass" style="margin-top: 20px; padding: 20px; border-radius: 12px; border: 1px solid rgba(229, 9, 20, 0.2); background: rgba(10,10,10,0.8); display: none;">
                <h3 style="color: var(--primary); font-size: 1.1rem; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                  <i data-lucide="credit-card"></i> Informasi Pembayaran
                </h3>
                <div style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 10px; margin-bottom: 15px;">
                  <p style="margin: 0; color: #aaa; font-size: 0.9rem;">Bank BCA</p>
                  <p style="margin: 5px 0; font-size: 1.5rem; font-weight: 700; color: #fff; letter-spacing: 2px;">1234 5678 90</p>
                  <p style="margin: 0; color: #aaa; font-size: 0.9rem;">a.n. PT Wak Rentcar Indonesia</p>
                </div>
                
                <div class="input-group">
                  <label for="bukti_transfer" style="display: flex; justify-content: space-between; align-items: center;">
                    Upload Bukti Transfer
                    <span style="font-size: 0.8rem; color: #e50914; font-weight:normal;">*Wajib (JPG/PNG)</span>
                  </label>
                  <div style="position: relative; overflow: hidden; display: block; border: 2px dashed rgba(255,255,255,0.2); border-radius: 12px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer; background: rgba(0,0,0,0.3);" id="upload-area">
                    <input type="file" name="bukti_transfer" id="bukti_transfer" accept="image/jpeg, image/png" required style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 2;">
                    
                    <div id="upload-placeholder">
                      <i data-lucide="upload-cloud" style="width: 32px; height: 32px; color: var(--primary); margin-bottom: 10px; display: inline-block;"></i>
                      <p style="margin:0; font-size: 0.9rem; color: #fff;">Klik atau Tap untuk Upload</p>
                      <p style="margin:5px 0 0; font-size: 0.8rem; color: #888;">Maksimal 2MB</p>
                    </div>
                    
                    <div id="upload-preview-container" style="display: none; align-items: center; justify-content: center; flex-direction: column;">
                      <img id="upload-preview" src="" alt="Preview Bukti Transfer" style="max-height: 120px; max-width: 100%; border-radius: 8px; margin-bottom: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
                      <p id="upload-filename" style="margin:0; font-size: 0.85rem; color: #28a745; font-weight: 600;"><i data-lucide="check-circle" style="width:14px; height:14px; display:inline-block; vertical-align:middle;"></i> Berhasil dilampirkan</p>
                    </div>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary btn-full" id="btn-confirm-booking" style="margin-top: 20px; opacity: 0.5; cursor: not-allowed;" disabled>
                <i data-lucide="check-circle"></i> Konfirmasi Pemesanan
              </button>
            </form>
          </div>
        </div>
      </section>

      <!-- SECTION LAYANAN KAMI -->
      <section id="layanan" class="section layanan-section">
        <div class="container">
          <div class="section-header">
            <h2>Layanan <span>Kami</span></h2>
            <p>
              Kami menyediakan berbagai layanan transportasi terbaik untuk
              memenuhi kebutuhan Anda di Pontianak dan sekitarnya.
            </p>
          </div>
          <div class="layanan-grid">
            <div class="layanan-card glass">
              <h3>Rental Mobil</h3>
              <p class="layanan-subtitle">Driver / Lepas Kunci</p>
              <p>
                Sewa mobil dengan pilihan menggunakan driver profesional atau
                lepas kunci (self-drive). Cocok untuk keperluan bisnis,
                keluarga, atau pribadi.
              </p>
            </div>
            <div class="layanan-card glass">
              <h3>Antar Jemput</h3>
              <p class="layanan-subtitle">Dalam Kota / Luar Kota</p>
              <p>
                Layanan antar jemput bandara, stasiun, atau ke lokasi tujuan
                Anda. Tersedia untuk perjalanan dalam kota maupun luar kota
                Pontianak.
              </p>
            </div>
            <div class="layanan-card glass">
              <h3>Wedding Car</h3>
              <p class="layanan-subtitle">Mobil Pengantin Premium</p>
              <p>
                Jadikan hari istimewa Anda semakin berkesan dengan armada mobil
                pengantin mewah kami. Tersedia dekorasi mobil sesuai tema
                pernikahan.
              </p>
            </div>
            <div class="layanan-card glass">
              <h3>Perjalanan Wisata</h3>
              <p class="layanan-subtitle">Tour & Wisata Kalbar</p>
              <p>
                Jelajahi destinasi wisata di Kalimantan Barat dengan nyaman.
                Paket wisata lengkap dengan driver berpengalaman yang mengenal
                rute terbaik.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- SECTION TABEL HARGA -->
      <section id="harga" class="section harga-section">
        <div class="container">
          <div class="section-header">
            <h2>Daftar <span>Harga Sewa</span></h2>
            <p>
              Estimasi harga sewa berdasarkan jumlah hari. Harga sudah termasuk
              bensin &amp; asuransi.
            </p>
          </div>
          <div class="table-wrapper glass">
            <table class="harga-table">
              <thead>
                <tr>
                  <th>Tipe Mobil</th>
                  <th>1 Hari</th>
                  <th>2 Hari</th>
                  <th>3 Hari</th>
                  <th>4 Hari</th>
                  <th>5 Hari</th>
                  <th>6 Hari</th>
                  <th>7 Hari</th>
                  <th>8 Hari</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="car-name">Honda Brio (Matic)</td>
                  <td>Rp 350.000</td>
                  <td>Rp 700.000</td>
                  <td>Rp 1.050.000</td>
                  <td>Rp 1.400.000</td>
                  <td>Rp 1.750.000</td>
                  <td>Rp 2.100.000</td>
                  <td>Rp 2.450.000</td>
                  <td>Rp 2.800.000</td>
                </tr>
                <tr>
                  <td class="car-name">Toyota All New Avanza (Matic)</td>
                  <td>Rp 400.000</td>
                  <td>Rp 800.000</td>
                  <td>Rp 1.200.000</td>
                  <td>Rp 1.600.000</td>
                  <td>Rp 2.000.000</td>
                  <td>Rp 2.400.000</td>
                  <td>Rp 2.800.000</td>
                  <td>Rp 3.200.000</td>
                </tr>
                <tr>
                  <td class="car-name">Toyota Kijang Innova Reborn (Manual)</td>
                  <td>Rp 550.000</td>
                  <td>Rp 1.100.000</td>
                  <td>Rp 1.650.000</td>
                  <td>Rp 2.200.000</td>
                  <td>Rp 2.750.000</td>
                  <td>Rp 3.300.000</td>
                  <td>Rp 3.850.000</td>
                  <td>Rp 4.400.000</td>
                </tr>
                <tr>
                  <td class="car-name">Toyota Kijang Innova Zenix (Matic)</td>
                  <td>Rp 700.000</td>
                  <td>Rp 1.400.000</td>
                  <td>Rp 2.100.000</td>
                  <td>Rp 2.800.000</td>
                  <td>Rp 3.500.000</td>
                  <td>Rp 4.200.000</td>
                  <td>Rp 4.900.000</td>
                  <td>Rp 5.600.000</td>
                </tr>
                <tr>
                  <td class="car-name">Toyota Hilux Double Cab (Manual)</td>
                  <td>Rp 1.200.000</td>
                  <td>Rp 2.400.000</td>
                  <td>Rp 3.600.000</td>
                  <td>Rp 4.800.000</td>
                  <td>Rp 6.000.000</td>
                  <td>Rp 7.200.000</td>
                  <td>Rp 8.400.000</td>
                  <td>Rp 9.600.000</td>
                </tr>
                <tr class="vip-row">
                  <td class="car-name">Toyota Hiace Premio (Manual)</td>
                  <td>Rp 1.300.000</td>
                  <td>Rp 2.600.000</td>
                  <td>Rp 3.900.000</td>
                  <td>Rp 5.200.000</td>
                  <td>Rp 6.500.000</td>
                  <td>Rp 7.800.000</td>
                  <td>Rp 9.100.000</td>
                  <td>Rp 10.400.000</td>
                </tr>
                <tr class="vip-row">
                  <td class="car-name">
                    Mitsubishi Pajero Sport Facelift (Matic)
                  </td>
                  <td>Rp 1.500.000</td>
                  <td>Rp 3.000.000</td>
                  <td>Rp 4.500.000</td>
                  <td>Rp 6.000.000</td>
                  <td>Rp 7.500.000</td>
                  <td>Rp 9.000.000</td>
                  <td>Rp 10.500.000</td>
                  <td>Rp 12.000.000</td>
                </tr>
                <tr class="vip-row">
                  <td class="car-name">Toyota Fortuner GR Sport (Matic)</td>
                  <td>Rp 1.500.000</td>
                  <td>Rp 3.000.000</td>
                  <td>Rp 4.500.000</td>
                  <td>Rp 6.000.000</td>
                  <td>Rp 7.500.000</td>
                  <td>Rp 9.000.000</td>
                  <td>Rp 10.500.000</td>
                  <td>Rp 12.000.000</td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="harga-note">
            * Harga dapat berubah sewaktu-waktu. Hubungi admin untuk penawaran
            spesial &amp; harga rombongan.
          </p>
        </div>
      </section>

      <!-- SECTION TESTIMONI -->
      <section id="testimoni" class="section testimoni-section">
        <div class="container">
          <div class="section-header">
            <h2>Apa Kata <span>Klien Kami</span></h2>
            <p>
              Temukan alasan mengapa wak.rentcar selalu diandalkan untuk urusan
              perjalanan di Pontianak.
            </p>
          </div>
          <div class="ig-embed-wrapper">
            <iframe
              src="https://www.instagram.com/reel/C6x6PKvxFvQ/embed/captioned/?cr=1&v=14"
              width="400"
              height="750"
              frameborder="0"
              scrolling="no"
              allowtransparency="true"
              style="
                max-width: 100%;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.1);
                background: white;
              "
            ></iframe>
          </div>
        </div>
      </section>

      <!-- SECTION SYARAT & KETENTUAN -->
      <section id="syarat" class="section syarat-section">
        <div class="container">
          <div class="section-header">
            <h2>Syarat & <span>Ketentuan</span></h2>
            <p>
              Berikut adalah persyaratan dokumen yang diperlukan untuk menyewa
              kendaraan di wak.rentcar.
            </p>
          </div>
          <div class="syarat-grid">
            <div class="syarat-card glass">
              <h3>Domisili Kalbar</h3>
              <ul>
                <li>KTP (Kartu Tanda Penduduk) asli</li>
                <li>SIM A (Surat Izin Mengemudi)</li>
                <li>Menjamin Motor & STNK asli</li>
              </ul>
            </div>
            <div class="syarat-card glass">
              <h3>Di Luar Kalbar</h3>
              <ul>
                <li>KTP / Paspor asli</li>
                <li>SIM / Lisensi Mengemudi Internasional</li>
                <li>Tiket Pesawat / Bukti Penginapan (Opsional)</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <!-- SECTION KONTAK & PETA -->
      <section id="kontak" class="section kontak-section">
        <div class="container">
          <div class="section-header">
            <h2>Lokasi &amp; <span>Hubungi Kami</span></h2>
            <p>
              Kami siap melayani Anda 7 hari seminggu, 24 jam sehari di
              Pontianak.
            </p>
          </div>
          <div class="kontak-grid">
            <div class="kontak-info glass">
              <div class="kontak-item">
                <div>
                  <h4>Alamat</h4>
                  <p>
                    Jl. Tebu No.38, Pontianak Barat,<br />Pontianak, Kalimantan
                    Barat, Indonesia
                  </p>
                </div>
              </div>
              <div class="kontak-item">
                <div>
                  <h4>Telepon / WhatsApp</h4>
                  <p>
                    <a
                      href="https://wa.me/6285828623163"
                      target="_blank"
                      style="color: #25d366; font-weight: 700"
                      >+62 858-2862-3163</a
                    >
                  </p>
                </div>
              </div>
              <div class="kontak-item">
                <div>
                  <h4>Instagram</h4>
                  <p>
                    <a
                      href="https://www.instagram.com/wak.rentcar"
                      target="_blank"
                      style="color: #e50914; font-weight: 700"
                      >@wak.rentcar</a
                    >
                  </p>
                </div>
              </div>
              <div class="kontak-item">
                <div>
                  <h4>Jam Operasional</h4>
                  <p>
                    Senin – Minggu: 07.00 – 22.00 WIB<br /><span
                      style="color: #e50914"
                      >Antar-Jemput Tersedia 24 Jam</span
                    >
                  </p>
                </div>
              </div>
              <a
                href="https://wa.me/6285828623163?text=Halo%20Admin%20wak.rentcar%2C%20saya%20ingin%20memesan%20mobil"
                target="_blank"
                class="btn btn-primary btn-full wa-btn"
              >
                Chat WhatsApp Sekarang
              </a>
            </div>
            <div class="peta-wrapper glass">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15950.624774432476!2d109.30939!3d-0.02329!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d58027ddb34ab%3A0x505f2c09b90a86cb!2sPontianak%20City%2C%20Pontianak%20City%2C%20West%20Kalimantan!5e0!3m2!1sen!2sid!4v1713340000000"
                width="100%"
                height="100%"
                style="border: 0; border-radius: 12px"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              >
              </iframe>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Tombol WhatsApp Mengambang -->
    <a
      href="https://wa.me/6285828623163?text=Halo%20Admin%20wak.rentcar%2C%20saya%20ingin%20memesan%20mobil"
      target="_blank"
      class="wa-float"
      id="wa-float"
      title="Chat WhatsApp"
    >
      <span style="color: white; font-weight: bold; font-size: 0.8rem">WA</span>
    </a>

    <footer class="footer">
      <div class="container">
        <div class="footer-grid">
          <div class="footer-brand">
            <a href="#" class="logo" style="margin-bottom: 1rem">
              <img
                src="images/Logo Wak.Rentcar.JPG"
                alt="WAK RC Group Logo"
                class="brand-logo"
              />
              <span class="logo-text">wak<span>.rentcar</span></span>
            </a>
            <p>
              Layanan rental mobil terpercaya di Pontianak. Jl. Tebu No.38,
              Pontianak Barat. Menyediakan jasa sewa mobil, antar jemput,
              wedding car, dan perjalanan wisata.
            </p>
          </div>
          <div class="footer-links">
            <h4>Pintasan Menu</h4>
            <ul>
              <li><a href="#home">Beranda</a></li>
              <li><a href="#tentang">Tentang Kami</a></li>
              <li><a href="#fleet">Armada Kami</a></li>
              <li><a href="#kontak">Hubungi Kami</a></li>
            </ul>
          </div>
          <div class="footer-links">
            <h4>Sosial Media</h4>
            <ul>
              <li>
                <a href="https://www.instagram.com/wak.rentcar" target="_blank"
                  >Instagram</a
                >
              </li>
              <li>
                <a href="https://wa.me/6285828623163" target="_blank"
                  >WhatsApp</a
                >
              </li>
            </ul>
          </div>
          <div class="footer-links">
            <h4>Jam Operasional</h4>
            <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.7; margin-bottom: 0.5rem;">
              <strong>Buka Setiap Hari</strong><br>
              Senin – Minggu<br>
              07.00 – 22.00 WIB
            </p>
            <p style="color: var(--primary); font-size: 0.85rem; font-weight: 700;">
              Layanan Antar-Jemput buka 24 Jam
            </p>
          </div>
        </div>
        <div class="footer-bottom">
          <p>
            &copy; 2026 wak.rentcar Pontianak. Hak cipta dilindungi
            undang-undang.
          </p>
        </div>
      </div>
    </footer>

    <!-- Booking Logic Scripts -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const btnSewa = document.querySelectorAll('.btn-sewa');
        const formMobilId = document.getElementById('form-mobil-id');
        const formHargaPerHari = document.getElementById('form-harga-per-hari');
        const carNameText = document.getElementById('car-name-text');
        const carDisplay = document.getElementById('selected-car-display');
        
        const tglMulai = document.getElementById('tgl_mulai');
        const tglSelesai = document.getElementById('tgl_selesai');
        const summaryBox = document.getElementById('booking-summary');
        const summaryDays = document.getElementById('summary-days');
        const summaryTotal = document.getElementById('summary-total');
        
        const paymentInfo = document.getElementById('payment-info');
        const uploadInput = document.getElementById('bukti_transfer');
        const uploadArea = document.getElementById('upload-area');
        const uploadPreviewContainer = document.getElementById('upload-preview-container');
        const uploadPreview = document.getElementById('upload-preview');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const btnConfirmBooking = document.getElementById('btn-confirm-booking');

        // Handle Klik Sewa
        btnSewa.forEach(btn => {
          btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-mobil-id');
            const name = this.getAttribute('data-mobil-name');
            const harga = this.getAttribute('data-harga');
            const layanan = this.getAttribute('data-layanan');

            formMobilId.value = id;
            formHargaPerHari.value = harga;
            carNameText.textContent = name;
            carDisplay.style.display = 'block';

            // Logic Jenis Rental
            const selectJenis = document.getElementById('jenis_rental');
            const infoJenis = document.getElementById('jenis-rental-info');
            const optionLepas = selectJenis.querySelector('option[value="Lepas Kunci"]');

            if (layanan === 'Hanya Sopir') {
              selectJenis.value = 'Dengan Sopir';
              optionLepas.disabled = true;
              infoJenis.textContent = 'Mobil ini hanya tersedia dengan layanan sopir.';
              infoJenis.style.display = 'block';
            } else {
              optionLepas.disabled = false;
              infoJenis.style.display = 'none';
            }

            // Scroll Smooth ke form booking
            document.querySelector('#booking').scrollIntoView({
              behavior: 'smooth'
            });

            calculateTotal();
          });
        });

        // Calculate Total Logic
        function calculateTotal() {
          const start = new Date(tglMulai.value);
          const end = new Date(tglSelesai.value);
          const harga = parseInt(formHargaPerHari.value) || 0;

          if (tglMulai.value && tglSelesai.value && end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1; // Minimal 1 hari
            
            summaryDays.textContent = diffDays + ' Hari';
            const total = diffDays * harga;
            summaryTotal.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            summaryBox.style.display = 'block';
            paymentInfo.style.display = 'block';
          } else {
            summaryBox.style.display = 'none';
            paymentInfo.style.display = 'none';
          }
        }

        tglMulai.addEventListener('change', calculateTotal);
        tglSelesai.addEventListener('change', calculateTotal);
        
        // Form Validation on Submit
        document.getElementById('main-booking-form').addEventListener('submit', function(e) {
          if(!formMobilId.value) {
            e.preventDefault();
            alert('Silakan pilih mobil terlebih dahulu dari daftar armada!');
            document.querySelector('#fleet').scrollIntoView({ behavior: 'smooth' });
          }
        });
        
        // Upload Bukti Transfer Logic
        uploadInput.addEventListener('change', function(e) {
            const file = this.files[0];
            if (file) {
                // Validate size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB!');
                    this.value = '';
                    resetUpload();
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadPreview.src = e.target.result;
                    uploadPlaceholder.style.display = 'none';
                    uploadPreviewContainer.style.display = 'flex';
                    uploadArea.style.borderColor = 'var(--primary)';
                    uploadArea.style.background = 'rgba(229, 9, 20, 0.05)';
                    
                    // Enable button
                    btnConfirmBooking.disabled = false;
                    btnConfirmBooking.style.opacity = '1';
                    btnConfirmBooking.style.cursor = 'pointer';
                }
                reader.readAsDataURL(file);
            } else {
                resetUpload();
            }
        });

        function resetUpload() {
            uploadPlaceholder.style.display = 'block';
            uploadPreviewContainer.style.display = 'none';
            uploadPreview.src = '';
            uploadArea.style.borderColor = 'rgba(255,255,255,0.2)';
            uploadArea.style.background = 'rgba(0,0,0,0.3)';
            
            btnConfirmBooking.disabled = true;
            btnConfirmBooking.style.opacity = '0.5';
            btnConfirmBooking.style.cursor = 'not-allowed';
        }
      });
    </script>
    <script src="main.js"></script>
  </body>
</html>
