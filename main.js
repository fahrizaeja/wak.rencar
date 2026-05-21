const cars = [
  {
    id: 1,
    name: "Honda Brio",
    type: "City Car",
    price: 350000,
    image: "images/Honda Brio.jpeg",
    seats: 5,
    transmission: "Matic",
    fuel: "Bensin",
  },
  {
    id: 2,
    name: "Toyota All New Avanza",
    type: "MPV",
    price: 400000,
    image: "images/Toyota All New Avanza.jpeg",
    seats: 7,
    transmission: "Matic",
    fuel: "Bensin",
  },
  {
    id: 3,
    name: "Toyota Kijang Innova Reborn",
    type: "MPV",
    price: 550000,
    image: "images/Toyota Kijang Innova Reborn.jpeg",
    seats: 7,
    transmission: "Manual",
    fuel: "Bensin/Diesel",
  },
  {
    id: 4,
    name: "Toyota Kijang Innova Zenix",
    type: "MPV Premium",
    price: 700000,
    image: "images/Toyota Kijang Innova Zenix.jpeg",
    seats: 7,
    transmission: "Matic",
    fuel: "Hybrid/Bensin",
  },
  {
    id: 5,
    name: "Mitsubishi Pajero Sport Facelift",
    type: "SUV Premium",
    price: 1500000,
    image: "images/Mitsubishi Pajero Sport Facelift .jpeg",
    seats: 7,
    transmission: "Matic",
    fuel: "Diesel",
  },
  {
    id: 6,
    name: "Toyota Fortuner GR Sport",
    type: "SUV Premium",
    price: 1500000,
    image: "images/Toyota Fortuner GR Sport.jpeg",
    seats: 7,
    transmission: "Matic",
    fuel: "Diesel",
  },
  {
    id: 7,
    name: "Toyota Hilux Double Cab",
    type: "4x4",
    price: 1200000,
    image: "images/Toyota Hilux Double Cab.jpeg",
    seats: 5,
    transmission: "Manual",
    fuel: "Diesel",
  },
  {
    id: 8,
    name: "Toyota Hiace Premio",
    type: "Minibus",
    price: 1300000,
    image: "images/Toyota Hiace Premio.jpeg",
    seats: 12,
    transmission: "Manual",
    fuel: "Diesel",
  },
];

// Helper format Rupiah
const formatRupiah = (angka) => {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  }).format(angka);
};

document.addEventListener("DOMContentLoaded", () => {
  const carGrid = document.getElementById("car-grid");
  const navbar = document.getElementById("navbar");

  // Hero Power Slider
  const slides = document.querySelectorAll(".hero-slider .slide");
  if (slides.length > 0) {
    let currentSlide = 0;
    setInterval(() => {
      slides[currentSlide].classList.remove("active");
      currentSlide = (currentSlide + 1) % slides.length;
      slides[currentSlide].classList.add("active");
    }, 6000);
  }

  // Quick Booking Form (Pemesanan Cepat di Hero)
  const quickBookingForm = document.getElementById("quick-booking");
  if (quickBookingForm) {
    // Batasi tanggal minimal hari ini
    const inputTanggal = quickBookingForm.querySelector('input[type="date"]');
    if (inputTanggal) {
      inputTanggal.min = new Date().toISOString().split("T")[0];
    }

    quickBookingForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const lokasi = quickBookingForm
        .querySelector('input[type="text"]')
        .value.trim();
      const tanggal =
        quickBookingForm.querySelector('input[type="date"]').value;
      const durasi = parseInt(
        quickBookingForm.querySelector('input[type="number"]').value,
        10,
      );

      // === VALIDASI CLIENT-SIDE ===
      if (!lokasi || lokasi.length < 3) {
        alert(
          "⚠️ Mohon masukkan lokasi penjemputan yang valid (minimal 3 karakter).",
        );
        return;
      }
      if (!tanggal) {
        alert("⚠️ Mohon pilih tanggal sewa terlebih dahulu.");
        return;
      }
      // Cek tanggal tidak di masa lalu
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      if (new Date(tanggal) < today) {
        alert("⚠️ Tanggal sewa tidak boleh di masa lalu.");
        return;
      }
      if (!durasi || durasi < 1 || durasi > 365) {
        alert("⚠️ Durasi sewa harus antara 1 sampai 365 hari.");
        return;
      }

      // Format tanggal ke Indonesia
      const tglFormatted = new Date(tanggal).toLocaleDateString("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric",
      });

      const pesan =
        `Halo kak wak.rentcar! 😊\n\n` +
        `Saya ingin menanyakan ketersediaan mobil dengan detail berikut:\n\n` +
        `📍 *Lokasi Penjemputan:* ${lokasi}\n` +
        `📅 *Tanggal Sewa:* ${tglFormatted}\n` +
        `⏱️ *Durasi:* ${durasi} hari\n\n` +
        `Mohon info armada yang tersedia dan harganya ya kak. Terima kasih! 🙏`;

      // Simpan ke Firestore
      simpanPesanan({
        jenisPemesanan: "Pemesanan Cepat",
        lokasi,
        tanggal,
        durasi,
      });

      const nomorAdmin = "6285828623163";
      const waURL = `https://wa.me/${nomorAdmin}?text=${encodeURIComponent(pesan)}`;
      window.open(waURL, "_blank");
    });
  }

  // renderCars() disabled - Handled by PHP for MySQL integration
  /*
  const renderCars = () => {
    carGrid.innerHTML = "";
    // ... logic removed
  };
  */

  // Navbar Scroll Effect
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });

  // Mobile Menu Logic
  const menuToggle = document.getElementById("mobile-menu");
  const navLinks = document.getElementById("nav-links");
  const navLinksItems = document.querySelectorAll(".nav-links a");

  if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
      menuToggle.classList.toggle("active");
      navLinks.classList.toggle("active");
      document.body.style.overflow = navLinks.classList.contains("active")
        ? "hidden"
        : "initial";
    });

    navLinksItems.forEach((item) => {
      item.addEventListener("click", () => {
        menuToggle.classList.remove("active");
        navLinks.classList.remove("active");
        document.body.style.overflow = "initial";
      });
    });
  }

  // Initial Render disabled
  // renderCars();
});

// Booking Modal Logic disabled - Handled by scroll to #booking form
/*
window.openBooking = (carId) => {
    // ... modal logic removed
};
*/

// Close Modal
document.querySelector(".close-modal").onclick = () => {
  document.getElementById("booking-modal").style.display = "none";
};

window.onclick = (event) => {
  const modal = document.getElementById("booking-modal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
};

// --- Frontend Cinematic Visual Enhancements ---
document.addEventListener("DOMContentLoaded", () => {
  // Add fade-up classes dynamically to avoid touching HTML directly
  const animateElements = document.querySelectorAll('.section-header, .tentang-body, .syarat-card, .kontak-info, .peta-wrapper, .layanan-card');
  animateElements.forEach((el, index) => {
    el.classList.add('fade-up');
    if(index % 3 === 1) el.classList.add('delay-100');
    if(index % 3 === 2) el.classList.add('delay-200');
  });

  const carCards = document.querySelectorAll('.car-card');
  carCards.forEach((el, index) => {
    el.classList.add('fade-up');
    el.classList.add(`delay-${(index % 3) * 100}`);
  });

  // Intersection Observer for scroll animations
  const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.15
  };

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  document.querySelectorAll('.fade-up').forEach(el => {
    observer.observe(el);
  });
});
