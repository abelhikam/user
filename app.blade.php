<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Perpustakaan Dispermasdes')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  @stack('styles')

  <style>
    :root { --accent: #ffc107; --dark: #0f1724; }
    body { font-family: "Poppins", sans-serif; margin:0; }
    .navbar { transition: all 0.36s ease; padding: 1rem 0; z-index: 2000; border-bottom: 2px solid transparent; backdrop-filter: blur(6px);}
    .navbar.navbar-transparent { background-color: rgba(255,255,255,0); }
    .navbar.navbar-transparent .navbar-brand, .navbar.navbar-transparent .nav-link { color: #fff !important; }
    .navbar.navbar-scrolled { background-color: rgba(255,255,255,0.96) !important; box-shadow: 0 6px 20px rgba(12,12,12,0.12); border-bottom: 2px solid white; padding: 0.45rem 0;}
    .navbar.navbar-scrolled .navbar-brand, .navbar.navbar-scrolled .nav-link { color: var(--dark) !important; }
    .dropdown-menu { border-radius: 8px; transition: all 0.3s ease; padding: 0; overflow: hidden; }
    .dropdown-item { border-bottom: 1px solid #ccc; padding: 10px 16px; }
    .dropdown-item:last-child { border-bottom: none; }
    .nav-link:hover { color: var(--accent) !important; }
    @media (max-width: 991px) {
      .navbar { backdrop-filter: none; }
      form.navbar-search { width: 100% !important; margin-top: 0.5rem; }
    }
  </style>
</head>
<body>
  <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top navbar-transparent">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('user.home') }}">Perpustakaan Dispermasdes</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navCollapse">
        <ul class="navbar-nav ms-auto align-items-lg-center me-3">
          <li class="nav-item"><a class="nav-link" href="{{ route('user.home') }}">Beranda</a></li>

          <!-- Menu Program -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="ddProgram" data-bs-toggle="dropdown">Program</a>
            <ul class="dropdown-menu" aria-labelledby="ddProgram">
              <li><a class="dropdown-item" href="{{ route('user.penunjangan') }}">Penunjangan Urusan Pemerintahan Daerah Kabupaten</a></li>
              <li><a class="dropdown-item" href="{{ route('user.penataan') }}">Penataan Desa</a></li>
              <li><a class="dropdown-item" href="{{ route('user.kerjasama') }}">Peningkatan Kerja Sama Desa</a></li>
              <li><a class="dropdown-item" href="{{ route('user.administrasi') }}">Program Administrasi Pemerintahan Desa</a></li>
              <li><a class="dropdown-item" href="{{ route('user.pemberdayaan') }}">Pemberdayaan Lembaga Kemasyarakatan, Lembaga Adat dan Masyarakat Hukum Adat</a></li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link" href="{{ route('kontak.index') }}">Kontak</a></li>
        </ul>

        <!-- Search -->
        <form method="GET" action="{{ route('user.search') }}" class="d-flex navbar-search" style="max-width: 300px;">
          <input class="form-control me-2" type="search" placeholder="Cari buku atau dokumen..." name="query" value="{{ request('query') }}">
          <button class="btn btn-outline-warning" type="submit">Cari</button>
        </form>
      </div>
    </div>
  </nav>

  <main class="py-5" style="margin-top: 70px;">
    <div class="container">@yield('content')</div>
  </main>

  <footer class="bg-dark text-white text-center py-3 mt-5">
    © 2025 Dispermasdes Kendal - Perpustakaan Digital
  </footer>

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

      // Hover dropdown untuk desktop
      document.querySelectorAll('.navbar .dropdown').forEach(drop => {
        drop.addEventListener('mouseenter', () => {
          if (window.innerWidth >= 992) {
            drop.classList.add('show');
            drop.querySelector('.dropdown-menu').classList.add('show');
          }
        });
        drop.addEventListener('mouseleave', () => {
          if (window.innerWidth >= 992) {
            drop.classList.remove('show');
            drop.querySelector('.dropdown-menu').classList.remove('show');
          }
        });
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
