<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arti Lambang PMI & PMR Wira</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fef2f2 0%, #f5f5f5 50%, #fff 100%);
      min-height: 100vh;
    }
    .glass {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.5);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    }
    .card-pmi { border-left: 4px solid #dc2626; }
    .card-pmr { border-left: 4px solid #ca8a04; }
    .gradient-text {
      background: linear-gradient(135deg, #dc2626, #ef4444);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .gradient-text-yellow {
      background: linear-gradient(135deg, #ca8a04, #eab308);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    @keyframes fadeInUp {
      0% {opacity: 0; transform: translateY(20px);}
      100% {opacity: 1; transform: translateY(0);}
    }
    .floating { animation: floating 3s ease-in-out infinite; }
    @keyframes floating {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    .highlight {
      position: relative;
      display: inline-block;
    }
    .highlight::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0;
      width: 100%; height: 30%;
      background-color: rgba(220, 38, 38, 0.15);
      z-index: -1;
      transition: height 0.3s ease;
    }
    .highlight:hover::after { height: 100%; }
    .pulse-red {
      animation: pulse-red 2s infinite;
    }
    @keyframes pulse-red {
      0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
      70% { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
      100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }
  </style>
</head>
<body class="flex flex-col min-h-screen bg-gradient-to-br from-red-50 via-white to-gray-50">

  <!-- Navbar -->
  <x-navbar />

  <!-- Banner Header -->
<section class="w-full rounded-b-[60px] overflow-hidden shadow-xl">
  <!-- Banner Putih Merah -->
  <div class="relative bg-gradient-to-br from-white via-red-50 to-red-100 text-red-700 py-14 px-6 flex flex-col items-center justify-center overflow-hidden" style="background-image: url('https://www.transparenttextures.com/patterns/wrinkled-paper.png'); background-size: cover;">
    <div class="absolute inset-0 bg-gradient-to-t from-red-100/20 to-transparent"></div>
    <div class="absolute top-0 left-1/4 w-48 h-48 bg-red-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-48 h-48 bg-red-200/30 rounded-full blur-3xl"></div>

    <!-- Dekorasi Kiri -->
    <div class="absolute left-10 top-1/2 -translate-y-1/2 floating scale-75">
      <svg width="50" height="50" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M30 0L35.5 24.5L60 30L35.5 35.5L30 60L24.5 35.5L0 30L24.5 24.5L30 0Z" fill="#dc2626" opacity="0.9" />
        <circle cx="30" cy="30" r="8" fill="#dc2626" opacity="0.8" />
      </svg>
    </div>

    <!-- Teks Tengah -->
    <div class="relative z-10 text-center">
      <h1 class="text-4xl md:text-6xl font-extrabold tracking-wider" style="text-shadow: 4px 4px 8px rgba(220,38,38,0.3), 0 0 20px rgba(255,255,255,0.5);">
        ARTI LAMBANG
      </h1>
      <div class="mt-2 h-1 w-36 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
      <p class="mt-3 text-base md:text-lg text-red-800 font-medium max-w-md">
        Palang Merah Remaja SMKN 1 Dukuhturi
      </p>
    </div>

    <!-- Dekorasi Kanan -->
    <div class="absolute right-10 top-1/2 -translate-y-1/2 floating scale-75" style="animation-delay: 1.5s;">
      <svg width="60" height="60" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M35 5C35 5 20 15 20 35C20 55 35 65 35 65C25 60 15 48 15 35C15 22 25 10 35 5Z" fill="#dc2626" opacity="0.9" />
        <circle cx="40" cy="25" r="4" fill="#dc2626" opacity="0.7" />
        <circle cx="48" cy="35" r="3" fill="#dc2626" opacity="0.6" />
        <circle cx="42" cy="45" r="2.5" fill="#dc2626" opacity="0.5" />
      </svg>
    </div>
  </div>

  <!-- Deskripsi Singkat -->
  <div class="bg-white text-gray-700 px-8 py-8 text-center border-t border-gray-100 shadow-sm">
    <div class="max-w-3xl mx-auto">
      <h2 class="text-xl md:text-2xl font-bold text-red-600 mb-3">Arti Lambang PMI & PMR Wira</h2>
      <p class="text-base md:text-lg leading-relaxed text-gray-800">
        Lambangnya keren sih... tapi kamu tahu nggak arti aslinya? 👀  
        Yuk ungkap makna di balik simbol <span class="text-red-600 font-semibold">PMI</span> & <span class="text-yellow-600 font-semibold">PMR Wira</span>!
      </p>
    </div>
  </div>
</section>


  <!-- Konten Utama -->
  <main class="flex flex-col items-center justify-center flex-grow py-16 px-4">
  
    <!-- Cards Section -->
    <div class="grid md:grid-cols-2 gap-10 max-w-6xl w-full">
      <!-- Kartu PMI -->
      <div class="glass p-8 rounded-2xl card-pmi transition-all duration-500 hover:scale-[1.02] animate-[fadeInUp_1s_ease]">
        <div class="flex flex-col md:flex-row items-center gap-6 mb-6">
          <div class="relative floating">
            <img src="/images/pmi-logo.jpg" alt="Logo PMI" class="w-20 h-20 object-contain">
            <div class="absolute -top-2 -right-2 w-6 h-6 bg-white-500 rounded-full flex items-center justify-center">
              <div class="w-2 h-2 bg-white rounded-full"></div>
            </div>
          </div>
          <div>
            <h2 class="text-2xl font-bold text-red-700">Palang Merah Indonesia (PMI)</h2>
            <p class="text-gray-500 mt-1">Organisasi Kemanusiaan Nasional</p>
          </div>
        </div>
        <div class="space-y-4">
          <div class="bg-red-50 p-4 rounded-lg">
            <h3 class="font-semibold text-red-700 mb-2">Bentuk Lambang</h3>
            <p class="text-gray-700">
              <span class="highlight">Palang merah di tengah bunga melati berkelopak lima</span>, melambangkan kemanusiaan, netralitas, kemurnian, dan nilai-nilai Pancasila.
            </p>
          </div>
          <div class="bg-red-50 p-4 rounded-lg">
            <h3 class="font-semibold text-red-700 mb-2">Makna Warna</h3>
            <div class="flex items-center gap-4 flex-wrap">
              <div class="flex items-center">
                <div class="w-4 h-4 bg-red-600 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Merah: Keberanian & Pengorbanan</span>
              </div>
              <div class="flex items-center">
                <div class="w-4 h-4 bg-white border border-gray-300 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Putih: Ketulusan & Kedamaian</span>
              </div>
            </div>
          </div>
          <div class="bg-red-50 p-4 rounded-lg">
            <h3 class="font-semibold text-red-700 mb-2">Filosofi</h3>
            <p class="text-gray-700">
              Mencerminkan tindakan kemanusiaan yang tulus dan penuh kasih tanpa membeda-bedakan, berdasarkan prinsip kemandirian, kenetralan, dan kesukarelaan.
            </p>
          </div>
          <!-- Nilai-Nilai PMI -->
          <div class="bg-red-50 p-4 rounded-lg">
            <h3 class="font-semibold text-red-700 mb-2">Nilai-Nilai PMI</h3>
            <div class="grid grid-cols-2 gap-2">
              <div class="flex items-center">
                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kemanusiaan</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kesukarelaan</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kenetralan</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kemandirian</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kesatuan</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Keterbukaan</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Kartu PMR Wira -->
      <div class="glass p-8 rounded-2xl card-pmr transition-all duration-500 hover:scale-[1.02] animate-[fadeInUp_1s_ease_0.3s]">
        <div class="flex flex-col md:flex-row items-center gap-6 mb-6">
          <div class="relative floating" style="animation-delay: 0.5s">
            <img src="/images/logo-wira.png" alt="Logo PMR Wira" class="w-20 h-20 object-contain">
            <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full flex items-center justify-center">
              <div class="w-2 h-2 bg-white rounded-full"></div>
            </div>
          </div>
          <div>
            <h2 class="text-2xl font-bold text-yellow-700">PMR Wira</h2>
            <p class="text-gray-500 mt-1">Generasi Muda Kemanusiaan</p>
          </div>
        </div>
        <div class="space-y-4">
          <div class="bg-yellow-50 p-4 rounded-lg">
            <h3 class="font-semibold text-yellow-700 mb-2">Bentuk Lambang</h3>
            <p class="text-gray-700">
              <span class="highlight">Perisai berwarna kuning</span> dengan lambang PMI di tengah, melambangkan kekuatan, keteguhan, dan perlindungan bagi generasi muda.
            </p>
          </div>
          <div class="bg-yellow-50 p-4 rounded-lg">
            <h3 class="font-semibold text-yellow-700 mb-2">Makna Warna</h3>
            <div class="flex flex-wrap gap-4">
              <div class="flex items-center">
                <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Kuning: Semangat & Optimisme</span>
              </div>
              <div class="flex items-center">
                <div class="w-4 h-4 bg-red-600 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Merah: Keberanian</span>
              </div>
              <div class="flex items-center">
                <div class="w-4 h-4 bg-white border border-gray-300 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Putih: Keikhlasan</span>
              </div>
            </div>
          </div>
          <div class="bg-yellow-50 p-4 rounded-lg">
            <h3 class="font-semibold text-yellow-700 mb-2">Filosofi</h3>
            <p class="text-gray-700">
              Mencerminkan generasi muda yang disiplin, peduli, tangguh, dan menjadi pelopor kemanusiaan dengan semangat kebersamaan dan kepemimpinan.
            </p>
          </div>
          <div class="bg-yellow-50 p-4 rounded-lg">
            <h3 class="font-semibold text-yellow-700 mb-2">Nilai-Nilai</h3>
            <div class="grid grid-cols-2 gap-2">
              <div class="flex items-center">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kemanusiaan</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kemandirian</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kedisiplinan</span>
              </div>
              <div class="flex items-center">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-700">Kepemimpinan</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <x-footer />

</body>
</html>