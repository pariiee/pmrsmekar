<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .fade-in-up {
      animation: fadeInUp 0.6s ease-out forwards;
    }

    .slide-in-right {
      animation: slideInRight 0.6s ease-out forwards;
    }

    .card-hover {
      transition: all 0.3s ease;
    }

    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      line-height: 1;
    }

    .bg-pattern {
      background-image: 
        radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 1px, transparent 1px),
        radial-gradient(circle at 75% 75%, rgba(255,255,255,0.1) 1px, transparent 1px);
      background-size: 50px 50px;
    }

    .glass-effect {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
    }

    /* Sidebar Mobile */
    .mobile-sidebar {
      transform: translateX(-100%);
      transition: transform 0.3s ease-in-out;
    }

    .mobile-sidebar.open {
      transform: translateX(0);
    }

    .overlay {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease-in-out;
    }

    .overlay.open {
      opacity: 1;
      visibility: visible;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-red-50 to-gray-100 text-gray-800 min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-gradient-to-r from-red-600 via-red-700 to-red-800 text-white shadow-2xl">
    <div class="max-w-7xl mx-auto flex justify-between items-center py-5 px-6">
      <div class="flex items-center space-x-3 fade-in-up">
        <div class="bg-white text-red-600 rounded-lg p-2">
          <i class="fas fa-heartbeat text-2xl"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold">Dashboard PMI</h1>
          <p class="text-xs text-red-100">Palang Merah Indonesia</p>
        </div>
      </div>
      
      <!-- Desktop Navigation -->
      <div class="hidden md:flex items-center space-x-4 slide-in-right">
        <a href="/" class="bg-white text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-50 transition-all duration-300 shadow-md hover:shadow-lg flex items-center space-x-2">
          <i class="fas fa-home"></i>
          <span>Beranda</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="bg-white text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-50 transition-all duration-300 shadow-md hover:shadow-lg flex items-center space-x-2">
          <i class="fas fa-user-edit"></i>
          <span>Profil</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="bg-gray-900 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800 transition-all duration-300 shadow-md hover:shadow-lg flex items-center space-x-2">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </button>
        </form>
      </div>
      
      <!-- Mobile Navigation Button -->
      <div class="md:hidden">
        <button id="mobile-menu-button" class="text-white p-2 rounded-lg bg-red-500/30 hover:bg-red-500/50 transition-all duration-300">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Sidebar -->
  <div id="mobile-sidebar" class="mobile-sidebar fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-red-700 to-red-800 text-white z-50 shadow-2xl">
    <div class="p-6">
      <div class="flex items-center justify-between mb-10">
        <div class="flex items-center space-x-3">
          <div class="bg-white text-red-600 rounded-lg p-2">
            <i class="fas fa-heartbeat text-xl"></i>
          </div>
          <div>
            <h1 class="text-lg font-bold">Dashboard PMI</h1>
            <p class="text-xs text-red-100">Palang Merah Indonesia</p>
          </div>
        </div>
        <button id="close-sidebar" class="text-white">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      
      <div class="space-y-4">
        <a href="/" class="flex items-center space-x-3 p-3 rounded-lg bg-red-500/30 hover:bg-red-500/50 transition-all duration-300">
          <i class="fas fa-home"></i>
          <span>Beranda</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-500/30 transition-all duration-300">
          <i class="fas fa-user-edit"></i>
          <span>Profil</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" class="w-full">
          @csrf
          <button type="submit" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-500/30 transition-all duration-300 w-full text-left">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </div>
  </div>
  
  <!-- Overlay for Mobile Sidebar -->
  <div id="overlay" class="overlay fixed inset-0 bg-black/50 z-40"></div>

  <!-- Main Content -->
  <main class="flex-grow max-w-7xl mx-auto mt-10 px-6 w-full">
    <!-- Welcome Card -->
    <div class="glass-effect shadow-2xl rounded-2xl p-8 mb-8 border border-red-100 fade-in-up">
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat datang {{ $user->name }}</h2>
          <p class="text-gray-600 flex items-center space-x-2">
            <i class="fas fa-shield-alt text-red-600"></i>
            <span>Anda login sebagai <strong class="text-red-600">{{ ucfirst($user->role) }}</strong></span>
          </p>
        </div>
        <div class="bg-gradient-to-br from-red-500 to-red-600 text-white px-6 py-3 rounded-xl shadow-lg">
          <p class="text-sm font-medium">Tanggal Hari Ini</p>
          <p class="text-xl font-bold">{{ date('d M Y') }}</p>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <!-- Card 1 -->
      <div class="card-hover bg-gradient-to-br from-red-500 to-red-700 text-white rounded-2xl p-6 shadow-xl relative overflow-hidden bg-pattern fade-in-up" style="animation-delay: 0.1s">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 bg-white/20 rounded-full w-32 h-32"></div>
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-4">
            <div class="bg-white/20 p-3 rounded-xl">
              <i class="fas fa-users text-3xl"></i>
            </div>
            <div class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold">
              Aktif
            </div>
          </div>
          <h3 class="text-xl font-semibold mb-2">Data Pengguna</h3>
          <p class="text-red-100 text-sm mb-4">Total pengguna terdaftar di sistem.</p>
          <div class="flex items-end justify-between">
            <div class="stat-number">248</div>
            <div class="text-right">
              <p class="text-xs text-red-100">↑ 12% bulan ini</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="card-hover bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-2xl p-6 shadow-xl relative overflow-hidden bg-pattern fade-in-up" style="animation-delay: 0.2s">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 bg-white/20 rounded-full w-32 h-32"></div>
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-4">
            <div class="bg-white/20 p-3 rounded-xl">
              <i class="fas fa-calendar-check text-3xl"></i>
            </div>
            <div class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold">
              Terbaru
            </div>
          </div>
          <h3 class="text-xl font-semibold mb-2">Kegiatan PMR</h3>
          <p class="text-blue-100 text-sm mb-4">Lihat dan kelola data kegiatan terkini.</p>
          <div class="flex items-end justify-between">
            <div class="stat-number">34</div>
            <div class="text-right">
              <p class="text-xs text-blue-100">5 kegiatan aktif</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="card-hover bg-gradient-to-br from-green-500 to-green-700 text-white rounded-2xl p-6 shadow-xl relative overflow-hidden bg-pattern fade-in-up" style="animation-delay: 0.3s">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 bg-white/20 rounded-full w-32 h-32"></div>
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-4">
            <div class="bg-white/20 p-3 rounded-xl">
              <i class="fas fa-envelope text-3xl"></i>
            </div>
            <div class="bg-red-500 px-3 py-1 rounded-full text-xs font-semibold animate-pulse">
              Baru
            </div>
          </div>
          <h3 class="text-xl font-semibold mb-2">Pesan Masuk</h3>
          <p class="text-green-100 text-sm mb-4">Tinjau pesan dari halaman kontak publik.</p>
          <div class="flex items-end justify-between">
            <div class="stat-number">18</div>
            <div class="text-right">
              <p class="text-xs text-green-100">7 belum dibaca</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-effect shadow-xl rounded-2xl p-6 border border-gray-200 fade-in-up" style="animation-delay: 0.4s">
      <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
        Aksi Cepat
      </h3>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <a href="{{ route('admin.materi.index') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-4 rounded-xl hover:shadow-lg transition-all duration-300 hover:scale-105 flex flex-col items-center justify-center">
          <i class="fas fa-book text-2xl mb-2"></i>
          <p class="text-sm font-semibold text-center">Tambah Materi</p>
        </a>
        <a href="{{ route('admin.galeri.index') }}" class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-4 rounded-xl hover:shadow-lg transition-all duration-300 hover:scale-105 flex flex-col items-center justify-center">
          <i class="fas fa-images text-2xl mb-2"></i>
          <p class="text-sm font-semibold text-center">Tambah Galery Kegiatan</p>
        </a>
        <a href="{{ route('admin.users.index') }}" class="bg-gradient-to-br from-teal-500 to-teal-600 text-white p-4 rounded-xl hover:shadow-lg transition-all duration-300 hover:scale-105 flex flex-col items-center justify-center">
          <i class="fas fa-users-cog text-2xl mb-2"></i>
          <p class="text-sm font-semibold text-center">Manage User</p>
        </a>
        <a href="{{ route('admin.kontak.index') }}" class="bg-gradient-to-br from-pink-500 to-pink-600 text-white p-4 rounded-xl hover:shadow-lg transition-all duration-300 hover:scale-105 flex flex-col items-center justify-center">
          <i class="fas fa-comment-alt text-2xl mb-2"></i>
          <p class="text-sm font-semibold text-center">Lihat Kritik dan Saran</p>
        </a>
        <a href="{{ route('admin.pmr.index') }}" class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-4 rounded-xl hover:shadow-lg transition-all duration-300 hover:scale-105 flex flex-col items-center justify-center">
          <i class="fas fa-chart-bar text-2xl mb-2"></i>
          <p class="text-sm font-semibold text-center">Lihat Analitik Calon PMR</p>
        </a>
      </div>
    </div>
  </main>

  <!-- JavaScript for Mobile Sidebar -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const mobileMenuButton = document.getElementById('mobile-menu-button');
      const closeSidebar = document.getElementById('close-sidebar');
      const mobileSidebar = document.getElementById('mobile-sidebar');
      const overlay = document.getElementById('overlay');
      
      // Open sidebar
      mobileMenuButton.addEventListener('click', function() {
        mobileSidebar.classList.add('open');
        overlay.classList.add('open');
      });
      
      // Close sidebar
      closeSidebar.addEventListener('click', function() {
        mobileSidebar.classList.remove('open');
        overlay.classList.remove('open');
      });
      
      // Close sidebar when clicking overlay
      overlay.addEventListener('click', function() {
        mobileSidebar.classList.remove('open');
        overlay.classList.remove('open');
      });
    });
  </script>
</body>
</html>