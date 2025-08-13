<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Perpustakaan Dispermasdes</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --accent: #ffc107;
      --dark: #0f1724;
    }

    body { font-family: "Poppins", sans-serif; margin:0; }

    /* NAVBAR */
    .navbar {
      transition: all 0.36s ease;
      padding: 1rem 0;
      z-index: 2000;
      border-bottom: 2px solid transparent;
      -webkit-backdrop-filter: blur(6px);
      backdrop-filter: blur(6px);
    }
    .navbar.navbar-transparent {
      background-color: rgba(255,255,255,0);
      border-bottom: 2px solid transparent;
    }
    .navbar.navbar-transparent .navbar-brand,
    .navbar.navbar-transparent .nav-link { color: #fff !important; }
    .navbar.navbar-scrolled {
      background-color: rgba(255,255,255,0.96) !important;
      box-shadow: 0 6px 20px rgba(12,12,12,0.12);
      border-bottom: 2px solid white;
      padding: 0.45rem 0;
    }
    .navbar.navbar-scrolled .navbar-brand,
    .navbar.navbar-scrolled .nav-link { color: var(--dark) !important; }

    .dropdown-menu { border: none; border-radius: 8px; transition: all 0.3s ease; }
    .navbar.navbar-transparent .dropdown-menu { background: rgba(255, 255, 255, 0.9); }
    .navbar.navbar-transparent .dropdown-item { color: #0c0c0cff;  border-bottom: 1px solid #767676ff; /* garis tipis abu */ }
    .navbar.navbar-scrolled .dropdown-menu { background: rgba(255, 255, 255, 0.98); }
    .navbar.navbar-scrolled .dropdown-item { color: var(--dark); }
    .nav-link:hover { color: var(--accent) !important; }

    /* HERO SLIDESHOW */
    .hero {
      position: relative;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      background-size: cover;
      background-position: center;
      overflow: hidden;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0,0,0,0.55), rgba(0,0,0,0.28));
      z-index: 1;
    }
    .hero .hero-content { position: relative; z-index: 2; }
    .hero-slide {
      position: absolute;
      inset: 0;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    .hero-slide.active { opacity: 1; }

    /* CARDS */
    .card {
      border: none;
      transition: transform .28s, box-shadow .28s;
    }

    /* CARD BERI WARNA BACKGROUND */
    .card-colored {
      background-color: #e3f2fd; /* biru muda */
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform .28s, box-shadow .28s;
    }
    .card-colored:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 30px rgba(2,6,23,0.2);
    }

    /* KONTEN TAMBAHAN PANJANG */
    .additional-content {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 25px;
      margin-top: 40px;
      max-height: 350px;  /* batas tinggi */
      overflow-y: auto;   /* scroll vertical */
      font-size: 1rem;
      line-height: 1.6;
      color: var(--dark);
    }

    /* Scrollbar styling (optional) */
    .additional-content::-webkit-scrollbar {
      width: 8px;
    }
    .additional-content::-webkit-scrollbar-thumb {
      background-color: var(--accent);
      border-radius: 4px;
    }

    @media (max-width: 991px) {
      .navbar { -webkit-backdrop-filter: none; backdrop-filter: none; }
      /* Supaya form pencarian full width di mobile */
      form.navbar-search {
        width: 100% !important;
        margin-top: 0.5rem;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top navbar-transparent">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Perpustakaan Dispermasdes</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navCollapse">
        <ul class="navbar-nav ms-auto align-items-lg-center me-3">
          <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="ddPenataan" role="button" data-bs-toggle="dropdown" aria-expanded="false">Program</a>
            <ul class="dropdown-menu" aria-labelledby="ddPenataan">
              <li><a class="dropdown-item" href="#">penunjangan urusan<br>pemerintahan daerah kabupaten</a></li>
              <li><a class="dropdown-item" href="#">Penataan desa</a></li>
              <li><a class="dropdown-item" href="#">Peningkatan kerja sama desa</a></li>
              <li><a class="dropdown-item" href="#">Program administrasi pemerintahan desa</a></li>
              <li><a class="dropdown-item" href="#">pemberdayaan lembaga kemasyarakatan,<br>lembaga adat dan masyarakat hukum adat</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
        </ul>

        <!-- FORM PENCARIAN DI NAVBAR -->
        <form method="GET" action="{{ route('user.search') }}" class="d-flex navbar-search" role="search" style="max-width: 300px;">
          <input
            class="form-control me-2"
            type="search"
            placeholder="Cari buku atau dokumen..."
            aria-label="Search"
            name="query"
            value="{{ request('query') }}"
            autocomplete="off"
          />
          <button class="btn btn-outline-warning" type="submit">Cari</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- HERO SLIDESHOW -->
  <header class="hero" id="heroSection">
    <div class="hero-slide" style="background-image:url('assets/images/img1.jpg')"></div>
    <div class="hero-slide" style="background-image:url('assets/images/img2.jpg')"></div>
    <div class="hero-slide" style="background-image:url('assets/images/img3.jpg')"></div>
    <div class="hero-content">
      <h1 class="display-4 fw-bold">Selamat Datang di Perpustakaan Dispermasdes</h1>
      <a href="#content" class="btn btn-warning btn-lg mt-3">Jelajahi Sekarang</a>
    </div>
  </header>

  <!-- KONTEN -->
  <main id="content" class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 card-colored">
            <img src="https://source.unsplash.com/400x300/?law" class="card-img-top" alt="Produk Hukum">
            <div class="card-body">
              <h5 class="card-title">Produk Hukum</h5>
              <p class="card-text">Dokumen dan regulasi penting untuk pembangunan desa.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 card-colored">
            <img src="https://source.unsplash.com/400x300/?presentation" class="card-img-top" alt="Materi Paparan">
            <div class="card-body">
              <h5 class="card-title">Materi Paparan</h5>
              <p class="card-text">Materi presentasi untuk mendukung kegiatan dan program.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 card-colored">
            <img src="https://source.unsplash.com/400x300/?community" class="card-img-top" alt="Program Kegiatan">
            <div class="card-body">
              <h5 class="card-title">Program Kegiatan</h5>
              <p class="card-text">Berbagai kegiatan pemberdayaan masyarakat desa.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Tambahan konten panjang scrollable -->
      <div class="additional-content mt-5">
        <h5>Informasi Lengkap dan Panduan Penggunaan Perpustakaan Digital</h5>
        <p>
          Perpustakaan Digital Dispermasdes menyediakan akses cepat dan mudah untuk dokumen hukum, materi paparan sosial, dan program kegiatan desa.
          Sistem ini dirancang agar semua warga dapat mengakses data secara transparan dan praktis tanpa hambatan teknis.
        </p>
        <p>
          Pengguna dapat menelusuri koleksi dengan fitur pencarian dan filter kategori yang memudahkan pencarian dokumen yang diinginkan.
          Setiap dokumen dilengkapi dengan metadata lengkap sehingga mudah ditemukan.
        </p>
        <p>
          Selain itu, terdapat fitur tambah data untuk admin agar konten selalu up-to-date dan relevan.
          Sistem ini juga telah dioptimalkan untuk perangkat mobile sehingga bisa diakses kapan saja dan di mana saja.
        </p>
        <p>
          Untuk keamanan dan privasi, seluruh data tersimpan pada server terpercaya dengan backup rutin.
          Akses data diatur dengan baik agar tidak ada penyalahgunaan.
        </p>
        <p>
          Kami berkomitmen terus mengembangkan perpustakaan digital ini agar lebih interaktif dan user-friendly.
          Segala masukan dari pengguna sangat kami hargai demi perbaikan berkelanjutan.
        </p>
        <p>
          Silakan eksplorasi konten dan manfaatkan layanan kami dengan optimal. Terima kasih telah menggunakan Perpustakaan Digital Dispermasdes.
        </p>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-dark text-white text-center py-3 mt-5">
    © 2025 Dispermasdes Kendal - Perpustakaan Digital
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function(){
      const navbar = document.getElementById('mainNavbar');
      function onScroll() {
        if (window.scrollY > 60) {
          navbar.classList.add('navbar-scrolled');
          navbar.classList.remove('navbar-transparent');
        } else {
          navbar.classList.add('navbar-transparent');
          navbar.classList.remove('navbar-scrolled');
        }
      }
      document.addEventListener('DOMContentLoaded', onScroll);
      window.addEventListener('scroll', onScroll);

      // Dropdown hover
      const dropdowns = document.querySelectorAll('.navbar .dropdown');
      dropdowns.forEach(drop => {
        drop.addEventListener('mouseenter', () => {
          if (window.innerWidth >= 992) {
            drop.classList.add('show');
            drop.querySelector('.dropdown-menu').classList.add('show');
            drop.querySelector('.dropdown-toggle')?.setAttribute('aria-expanded','true');
          }
        });
        drop.addEventListener('mouseleave', () => {
          if (window.innerWidth >= 992) {
            drop.classList.remove('show');
            drop.querySelector('.dropdown-menu').classList.remove('show');
            drop.querySelector('.dropdown-toggle')?.setAttribute('aria-expanded','false');
          }
        });
      });

      // HERO SLIDESHOW FADE
      const slides = document.querySelectorAll('.hero-slide');
      let current = 0;
      slides[current].classList.add('active');
      setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
      }, 5000);
    })();
  </script>
</body>
</html>
