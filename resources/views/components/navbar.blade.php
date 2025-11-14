<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PMR SMKN 1 Dukuhturi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --primary-red: #ff0000;
      --primary-dark: #1e293b;
      --accent-gold: #f59e0b;
      --text-dark: #1a1a1a;
      --light-bg: hsl(0, 100%, 50%);
    }

    body {
      background-color: var(--light-bg);
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    header.sticky-header {
      background: rgba(255, 255, 255, 0.35);
      backdrop-filter: blur(18px) saturate(180%);
      -webkit-backdrop-filter: blur(18px) saturate(180%);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      transition: all 0.4s ease;
      border: 1px solid rgba(255, 255, 255, 0.4);
      border-radius: 1rem;
    }

    .nav-link {
      color: var(--primary-dark);
      position: relative;
      font-weight: 500;
      text-decoration: none;
      padding: 0.5rem 0;
      transition: all 0.3s ease;
    }

    .nav-link:hover {
      color: var(--primary-red);
    }

    .nav-link::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--primary-red);
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .dropdown {
      position: relative;
    }

    .dropdown-menu {
      position: absolute;
      top: 100%;
      left: 0;
      background-color: rgba(255,255,255,0.95);
      backdrop-filter: blur(12px);
      min-width: 220px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      padding: 12px 0;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: all 0.3s ease;
      z-index: 1000;
      border: 1px solid rgba(255,255,255,0.4);
    }

    .dropdown:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown-menu a {
      display: block;
      padding: 10px 20px;
      color: var(--primary-dark);
      transition: all 0.2s ease;
      font-size: 0.95rem;
    }

    .dropdown-menu a:hover {
      background-color: rgba(255,255,255,0.6);
      color: var(--primary-red);
      padding-left: 25px;
    }

    /* MOBILE MENU */
    #mobile-menu {
      display: none;
      background: rgba(255,255,255,0.95);
      border-radius: 12px;
      margin-top: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      backdrop-filter: blur(12px);
    }

    #mobile-menu.show {
      display: block;
      animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hamburger {
      cursor: pointer;
    }

    .hamburger input {
      display: none;
    }

    .hamburger svg {
      height: 2.2em;
      transition: transform 600ms cubic-bezier(0.4, 0, 0.2, 1);
    }

    .line {
      fill: none;
      stroke: var(--primary-red);
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-width: 3;
      transition: stroke-dasharray 600ms cubic-bezier(0.4, 0, 0.2, 1),
                  stroke-dashoffset 600ms cubic-bezier(0.4, 0, 0.2, 1);
    }

    .line-top-bottom {
      stroke-dasharray: 12 63;
    }

    .hamburger input:checked + svg {
      transform: rotate(-45deg);
    }

    .hamburger input:checked + svg .line-top-bottom {
      stroke-dasharray: 20 300;
      stroke-dashoffset: -32.42;
    }

    #mobile-menu a, .mobile-dropdown-toggle {
      display: block;
      padding: 14px 20px;
      color: var(--primary-dark);
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      transition: all 0.2s ease;
      font-weight: 500;
    }

    #mobile-menu a:hover, .mobile-dropdown-toggle:hover {
      background-color: rgba(255,255,255,0.5);
      color: var(--primary-red);
    }

    .mobile-dropdown-content {
      background-color: rgba(248,250,252,0.7);
      border-radius: 0 0 8px 8px;
      overflow: hidden;
    }

    .mobile-dropdown-content a {
      padding-left: 35px;
      font-size: 0.9rem;
      border-bottom: 1px solid rgba(0, 0, 0, 0.03);
    }

    .mobile-dropdown-toggle {
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
    }

    .mobile-dropdown-toggle.active i {
      transform: rotate(180deg);
    }

    .logo-badge {
      display: flex;
      align-items: center;
      justify-content: center;
      width: auto;
      height: auto;
      background: transparent;
      border: 1px solid rgba(255,255,255,0.3);
      border-radius: 8px;
      padding: 4px;
      backdrop-filter: blur(4px);
    }

    .logo-text {
      margin-left: 14px;
    }

    .logo-text h1 {
      font-weight: 700;
      font-size: 1.25rem;
      background: linear-gradient(90deg, var(--primary-dark), var(--primary-red));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1.2;
    }

    .logo-text p {
      font-size: 0.75rem;
      color: #64748b;
      margin-top: 2px;
    }

    /* Tombol Admin */
    .admin-btn {
      background-color: var(--primary-red);
      color: white;
      padding: 0.5rem 1.25rem;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 0, 0, 0.2);
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .admin-btn:hover {
      background-color: #e60000;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
    }

    .admin-btn i {
      margin-right: 6px;
    }

    /* Responsif untuk logo text */
    @media (min-width: 768px) {
      .logo-text {
        display: block;
      }
    }
  </style>
</head>

<body class="bg-gray-50">
  <header class="sticky-header sticky top-0 z-50 mt-3 rounded-none">

    <div class="container mx-auto px-4 py-3 relative">
      <div class="flex items-center justify-between">
        <!-- LOGO -->
        <div class="flex items-center space-x-3">
          <div class="logo-badge">
            <img src="{{ asset('images/pmi-logo.png') }}" alt="Logo PMR" class="h-8 w-auto object-contain">
          </div>

          <div class="logo-text hidden md:block">
            <h1>PMR SMKN 1 DUKUHTURI</h1>
            <p>Palang Merah Remaja - SMK Negeri 1 Dukuhturi</p>
          </div>
        </div>

        <!-- NAVBAR DESKTOP -->
        <nav class="hidden md:flex items-center space-x-8 absolute left-1/2 -translate-x-1/2">
          <a href="/" class="nav-link">Home</a>

          <div class="dropdown">
            <a href="#" class="nav-link flex items-center">Profile <i class="fas fa-chevron-down text-xs ml-1"></i></a>
            <div class="dropdown-menu">
              <a href="/tentang-logo">Arti Lambang</a>
              <a href="/tentang-pmr">Tentang PMR</a>
              <a href="/prinsip-dasar">Prinsip Dasar</a>
              <a href="/materi-pmr">Materi</a>
              <a href="/hymne-mars-pmi">Hymne & Mars PMI</a>
            </div>
          </div>

          <a href="/galeri" class="nav-link">Galeri</a>
          <a href="/pengurus" class="nav-link">Pengurus</a>
          <a href="/kontak" class="nav-link">Kontak</a>
        </nav>

        <!-- TOMBOL ADMIN DESKTOP -->
        <div class="hidden md:block">
          <!-- Ganti kondisi ini sesuai dengan status login admin/super-admin -->
          <?php if (auth()->check() && in_array(auth()->user()->role, ['admin', 'super-admin'])): ?>
            <a href="{{ route('admin.dashboard') }}" class="admin-btn">
              <i class="fas fa-user-shield"></i> ADMIN
            </a>
          <?php endif; ?>
        </div>

        <!-- HAMBURGER -->
        <div class="md:hidden flex items-center space-x-4">
          <!-- TOMBOL ADMIN MOBILE -->
          <!-- Ganti kondisi ini sesuai dengan status login admin/super-admin -->
          <?php if (auth()->check() && in_array(auth()->user()->role, ['admin', 'super-admin'])): ?>
            <a href="{{ route('admin.dashboard') }}" class="admin-btn text-sm py-2 px-3">
              <i class="fas fa-user-shield"></i>
            </a>
          <?php endif; ?>
          
          <label class="hamburger" id="hamburger-menu">
            <input type="checkbox" />
            <svg viewBox="0 0 32 32">
              <path d="M27 10 13 10C10.8 10 9 8.2 9 6 9 3.5 10.8 2 13 2 15.2 2 17 3.8 17 6L17 26C17 28.2 18.8 30 21 30 23.2 30 25 28.2 25 26 25 23.8 23.2 22 21 22L7 22" class="line line-top-bottom"></path>
              <path d="M7 16 27 16" class="line"></path>
            </svg>
          </label>
        </div>
      </div>

      <!-- MENU MOBILE -->
      <nav id="mobile-menu" class="md:hidden mt-4 space-y-0" aria-label="Mobile navigation">
        <a href="/" class="rounded-t-lg">Home</a>

        <div>
          <div class="mobile-dropdown-toggle" data-target="profile">
            <span>Profile</span>
            <i class="fas fa-chevron-down text-sm"></i>
          </div>
          <div class="mobile-dropdown-content hidden" id="profile-content">
            <a href="/tentang-logo">Arti Lambang</a>
            <a href="/tentang-pmr">Tentang PMR</a>
            <a href="prinsip-dasar">Prinsip Dasar</a>
            <a href="/materi-pmr">Materi</a>
            <a href="/hymne-mars-pmi">Hymne & Mars PMI</a>
          </div>
        </div>

        <a href="/galeri" class="rounded-lg">Galeri</a>
        <a href="/pengurus">Pengurus</a>
        <a href="/kontak" class="rounded-b-lg">Kontak</a>
        
        <!-- TOMBOL ADMIN DI MOBILE MENU -->
        <!-- Ganti kondisi ini sesuai dengan status login admin/super-admin -->
        <?php if (auth()->check() && in_array(auth()->user()->role, ['admin', 'super-admin'])): ?>
          <a href="{{ route('admin.dashboard') }}" class="admin-btn mx-4 my-3 text-center rounded-lg">
            <i class="fas fa-user-shield"></i> ADMIN DASHBOARD
          </a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const hamburger = document.getElementById("hamburger-menu");
      const mobileMenu = document.getElementById("mobile-menu");
      const checkbox = hamburger.querySelector("input");

      checkbox.addEventListener("change", () => {
        mobileMenu.classList.toggle("show", checkbox.checked);
      });

      document.querySelectorAll(".mobile-dropdown-toggle").forEach(toggle => {
        toggle.addEventListener("click", () => {
          const target = document.getElementById(toggle.dataset.target + "-content");
          target.classList.toggle("hidden");
          toggle.classList.toggle("active");
        });
      });

      document.addEventListener("click", e => {
        if (!hamburger.contains(e.target) && !mobileMenu.contains(e.target)) {
          mobileMenu.classList.remove("show");
          checkbox.checked = false;
          document.querySelectorAll(".mobile-dropdown-content").forEach(content => content.classList.add("hidden"));
          document.querySelectorAll(".mobile-dropdown-toggle").forEach(toggle => toggle.classList.remove("active"));
        }
      });
    });
  </script>
</body>
</html>