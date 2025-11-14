<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar PMI</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .mobile-menu {
      transform: translateX(-100%);
      transition: transform 0.3s ease-in-out;
    }

    .mobile-menu.open {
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
<body class="bg-gray-50 min-h-screen">
  
  <!-- Navbar Desktop/Mobile -->
  <nav class="bg-gradient-to-r from-red-700 to-red-800 shadow-lg fixed w-full top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        
        <!-- Logo & Brand -->
        <div class="flex items-center space-x-3">
          <div class="bg-white text-red-600 rounded-lg p-2">
            <i class="fas fa-heartbeat text-xl"></i>
          </div>
          <div class="text-white">
            <h1 class="text-lg font-bold">Dashboard PMI</h1>
            <p class="text-xs text-red-100 hidden sm:block">Palang Merah Indonesia</p>
          </div>
        </div>

        <!-- Menu Desktop (Hidden on Mobile) -->
        <div class="hidden md:flex items-center space-x-2">
          <a href="/" class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white transition-all duration-300">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
          </a>
          <a href="/dashboard" class="flex items-center space-x-2 px-4 py-2 rounded-lg hover:bg-red-600 text-white transition-all duration-300">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
          </a>
          <form action="{{ route('logout') }}" method="POST" class="inline-block">
            <button type="submit" class="flex items-center space-x-2 px-4 py-2 rounded-lg hover:bg-red-600 text-white transition-all duration-300">
              <i class="fas fa-sign-out-alt"></i>
              <span>Logout</span>
            </button>
          </form>
        </div>

        <!-- Hamburger Button (Visible on Mobile) -->
        <button id="hamburger-btn" class="md:hidden text-white hover:bg-red-600 p-2 rounded-lg transition-all duration-300">
          <i class="fas fa-bars text-2xl"></i>
        </button>
      </div>
    </div>
  </nav>

  <!-- Mobile Menu Sidebar -->
  <div id="mobile-menu" class="mobile-menu fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-red-700 to-red-800 text-white z-50 shadow-2xl md:hidden">
    <div class="p-6 h-full flex flex-col">
      
      <!-- Header Mobile Menu -->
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
        <button id="close-menu" class="text-white hover:bg-red-500/30 p-1 rounded transition-all duration-300">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      
      <!-- Menu Items -->
      <div class="space-y-4 flex-grow">
        <a href="/" class="flex items-center space-x-3 p-3 rounded-lg bg-red-500/30 hover:bg-red-500/50 transition-all duration-300">
          <i class="fas fa-home"></i>
          <span>Beranda</span>
        </a>
        <a href="/dashboard" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-500/30 transition-all duration-300">
          <i class="fas fa-th-large"></i>
          <span>Dashboard</span>
        </a>
      </div>
      
      <!-- Logout Button -->
      <div class="pt-6 border-t border-red-500/30">
        <form action="{{ route('logout') }}" method="POST" class="w-full">
          <button type="submit" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-500/30 transition-all duration-300 w-full text-left">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </div>
  </div>
  
  <!-- Overlay -->
  <div id="overlay" class="overlay fixed inset-0 bg-black/50 z-40 md:hidden"></div>

  <!-- Content Spacer (untuk memberi ruang di bawah navbar fixed) -->
  <div class="h-16"></div>

  <script>
    class ResponsiveNavbar {
      constructor() {
        this.mobileMenu = document.getElementById('mobile-menu');
        this.overlay = document.getElementById('overlay');
        this.hamburgerBtn = document.getElementById('hamburger-btn');
        this.closeBtn = document.getElementById('close-menu');
        this.isOpen = false;
        
        this.init();
      }
      
      init() {
        this.hamburgerBtn.addEventListener('click', () => this.open());
        this.closeBtn.addEventListener('click', () => this.close());
        this.overlay.addEventListener('click', () => this.close());
        
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && this.isOpen) {
            this.close();
          }
        });
      }
      
      open() {
        this.mobileMenu.classList.add('open');
        this.overlay.classList.add('open');
        this.isOpen = true;
        document.body.style.overflow = 'hidden';
      }
      
      close() {
        this.mobileMenu.classList.remove('open');
        this.overlay.classList.remove('open');
        this.isOpen = false;
        document.body.style.overflow = '';
      }
    }
    
    document.addEventListener('DOMContentLoaded', () => {
      new ResponsiveNavbar();
    });
  </script>
</body>
</html>