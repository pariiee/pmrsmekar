<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Galeri PMR SMKN 1 Dukuhturi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    
    body {
      font-family: 'Poppins', sans-serif;
    }
    
    /* Animasi Floating */
    .floating {
      animation: floating 3s ease-in-out infinite;
    }
    
    @keyframes floating {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }
    
    /* Animasi Pulse */
    .pulse-red {
      animation: pulse-red 2s infinite;
    }
    
    @keyframes pulse-red {
      0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
      70% { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
      100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }
    
    /* Efek 3D untuk kartu */
    .card-3d {
      transform-style: preserve-3d;
      transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }
    .card-3d:hover {
      transform: translateY(-10px) rotateX(5deg) rotateY(5deg);
    }
    .card-inner {
      transform: translateZ(20px);
      transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }
    .card-3d:hover .card-inner {
      transform: translateZ(40px);
    }
    .gradient-bg {
      position: relative;
      overflow: hidden;
    }
    .gradient-bg::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      transform: rotate(0deg);
      transition: transform 0.8s ease;
    }
    .card-3d:hover .gradient-bg::before {
      transform: rotate(180deg);
    }
    .shadow-3d {
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      transition: box-shadow 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }
    .card-3d:hover.shadow-3d {
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.25);
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- Navbar Component -->
  <x-navbar />

  <!-- Hero Banner Baru yang Diperbaiki -->
  <section class="w-full rounded-b-[40px] overflow-hidden shadow-2xl">
    <!-- Banner Putih Merah dengan Animasi -->
    <div class="relative bg-gradient-to-br from-white via-red-50 to-red-100 text-red-700 py-12 md:py-16 px-8 flex flex-col items-center justify-center overflow-hidden" style="background-image: url('https://www.transparenttextures.com/patterns/wrinkled-paper.png'); background-size: cover;">

      <!-- Efek Cahaya Background -->
      <div class="absolute inset-0 bg-gradient-to-t from-red-100/20 to-transparent"></div>
      <div class="absolute top-0 left-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>

      <!-- Dekorasi Kiri - Bintang Geometris dengan Animasi Floating -->
      <div class="absolute left-4 md:left-16 top-1/2 -translate-y-1/2 floating">
        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M30 0L35.5 24.5L60 30L35.5 35.5L30 60L24.5 35.5L0 30L24.5 24.5L30 0Z" fill="#dc2626" opacity="0.9" />
          <circle cx="30" cy="30" r="8" fill="#dc2626" opacity="0.8" />
        </svg>
      </div>

      <!-- Teks Tengah -->
      <div class="relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold tracking-wider" style="text-shadow: 4px 4px 8px rgba(220,38,38,0.3), 0 0 20px rgba(255,255,255,0.5);">
          GALLERY
        </h1>
        <div class="mt-2 h-1 w-32 md:w-48 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
        <p class="mt-3 text-base md:text-lg text-red-800 font-medium max-w-md">
          Palang Merah Remaja SMKN 1 Dukuhturi
        </p>
      </div>

      <!-- Dekorasi Kanan - Bulan Sabit dengan Animasi Floating -->
      <div class="absolute right-4 md:right-16 top-1/2 -translate-y-1/2 floating" style="animation-delay: 1.5s;">
        <svg width="60" height="60" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M35 5C35 5 20 15 20 35C20 55 35 65 35 65C25 60 15 48 15 35C15 22 25 10 35 5Z" fill="#dc2626" opacity="0.9" />
          <circle cx="40" cy="25" r="4" fill="#dc2626" opacity="0.7" />
          <circle cx="48" cy="35" r="3" fill="#dc2626" opacity="0.6" />
          <circle cx="42" cy="45" r="2.5" fill="#dc2626" opacity="0.5" />
        </svg>
      </div>

      <!-- Partikel Dekoratif dengan Animasi Pulse -->
      <div class="absolute top-8 left-1/4 w-2 h-2 bg-red-600 rounded-full opacity-60 pulse-red"></div>
      <div class="absolute bottom-12 right-1/3 w-2 h-2 bg-red-600 rounded-full opacity-60 pulse-red" style="animation-delay: 0.5s;"></div>
      <div class="absolute top-1/3 right-1/4 w-1.5 h-1.5 bg-red-500 rounded-full opacity-70 pulse-red" style="animation-delay: 1s;"></div>
    </div>

    <!-- Deskripsi Singkat Halaman -->
    <div class="bg-white text-gray-700 px-6 md:px-10 py-6 md:py-8 text-center border-t border-gray-100 shadow-sm">
      <div class="max-w-4xl mx-auto">
        <h2 class="text-xl md:text-2xl font-bold text-red-600 mb-3">Tentang Galeri PMR SMKN 1 Dukuhturi</h2>
        <p class="text-sm md:text-base leading-relaxed">
          Halaman <span class="font-semibold text-red-600">Galeri PMR</span> ini menampilkan berbagai momen berharga dari kegiatan, prestasi, hingga dokumentasi anggota 
          <span class="font-semibold text-red-600">Palang Merah Remaja SMKN 1 Dukuhturi</span>. 
          Setiap foto dan catatan di sini menjadi bukti nyata dedikasi, kebersamaan, dan semangat kemanusiaan yang kami junjung tinggi.
        </p>
      </div>
    </div>
  </section>

  <main class="pt-10">

    <!-- PRESTASI -->
    <section id="prestasi" class="bg-gray-50 py-12">
      <div class="container mx-auto px-4 max-w-7xl text-center">
        <h2 class="text-3xl font-bold text-blue-600 mb-2">PRESTASI</h2>
        <p class="text-gray-600 mb-8">Berbagai pencapaian dan penghargaan yang telah diraih oleh anggota PMR kami</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
          @forelse($prestasi as $p)
          <div class="flex flex-col bg-white rounded-2xl shadow-3d hover:shadow-xl transition-all duration-300 card-3d">
            <div class="h-40 bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 rounded-t-2xl flex items-center justify-center gradient-bg" style="background-image: none">
              <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->title }}" class="h-full w-full object-cover rounded-t-2xl">
            </div>
            <div class="flex flex-col flex-1 p-6 card-inner">
              <h3 class="text-xl font-semibold mb-2">{{ $p->title }}</h3>
              <p class="text-gray-600 flex-grow">{{ $p->short_desc }}</p>
              <a href="{{ route('galeri.show', $p->id) }}" class="mt-4 bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition inline-block">
                Detail →
              </a>
            </div>
          </div>
          @empty
          <p class="col-span-full text-gray-500">Tidak ada data prestasi</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- EVENT -->
    <section id="event" class="bg-gray-50 py-12">
      <div class="container mx-auto px-4 max-w-7xl text-center">
        <h2 class="text-3xl font-bold text-green-600 mb-2">EVENT</h2>
        <p class="text-gray-600 mb-8">Kegiatan besar dan acara penting yang diselenggarakan oleh PMR</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
          @forelse($event as $e)
          <div class="flex flex-col bg-white rounded-2xl shadow-3d hover:shadow-xl transition-all duration-300 card-3d">
            <div class="h-40 bg-gradient-to-r from-green-600 to-emerald-500 rounded-t-2xl flex items-center justify-center gradient-bg" style="background-image: none">
              <img src="{{ asset('storage/'.$e->image) }}" alt="{{ $e->title }}" class="h-full w-full object-cover rounded-t-2xl">
            </div>
            <div class="flex flex-col flex-1 p-6 card-inner">
              <h3 class="text-xl font-semibold mb-2">{{ $e->title }}</h3>
              <p class="text-gray-600 flex-grow">{{ $e->short_desc }}</p>
              <a href="{{ route('galeri.show', $e->id) }}" class="mt-4 bg-green-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition inline-block">
                Detail →
              </a>
            </div>
          </div>
          @empty
          <p class="col-span-full text-gray-500">Tidak ada data event</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- KEGIATAN RUTIN -->
    <section id="rutin" class="bg-gray-50 py-12">
      <div class="container mx-auto px-4 max-w-7xl text-center">
        <h2 class="text-3xl font-bold text-orange-500 mb-2">KEGIATAN RUTIN</h2>
        <p class="text-gray-600 mb-8">Kegiatan rutin yang dilaksanakan untuk melatih keterampilan anggota PMR</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
          @forelse($rutin as $r)
          <div class="flex flex-col bg-white rounded-2xl shadow-3d hover:shadow-xl transition-all duration-300 card-3d">
            <div class="h-40 bg-gradient-to-r from-orange-500 to-amber-400 rounded-t-2xl flex items-center justify-center gradient-bg" style="background-image: none">
              <img src="{{ asset('storage/'.$r->image) }}" alt="{{ $r->title }}" class="h-full w-full object-cover rounded-t-2xl">
            </div>
            <div class="flex flex-col flex-1 p-6 card-inner">
              <h3 class="text-xl font-semibold mb-2">{{ $r->title }}</h3>
              <p class="text-gray-600 flex-grow">{{ $r->short_desc }}</p>
              <a href="{{ route('galeri.show', $r->id) }}" class="mt-4 bg-orange-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-orange-600 transition inline-block">
                Detail →
              </a>
            </div>
          </div>
          @empty
          <p class="col-span-full text-gray-500">Tidak ada data kegiatan rutin</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- DOKUMENTASI -->
    <section id="dokumentasi" class="bg-gray-50 py-12">
      <div class="container mx-auto px-4 max-w-7xl text-center">
        <h2 class="text-3xl font-bold text-purple-600 mb-2">DOKUMENTASI</h2>
        <p class="text-gray-600 mb-8">Beberapa dokumentasi kegiatan PMR yang terekam dalam foto dan video</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
          @forelse($dokumentasi as $d)
          <div class="flex flex-col bg-white rounded-2xl shadow-3d hover:shadow-xl transition-all duration-300 card-3d">
            <div class="h-40 bg-gradient-to-r from-purple-600 to-violet-500 rounded-t-2xl flex items-center justify-center gradient-bg" style="background-image: none">
              <img src="{{ asset('storage/'.$d->image) }}" alt="{{ $d->title }}" class="h-full w-full object-cover rounded-t-2xl">
            </div>
            <div class="flex flex-col flex-1 p-6 card-inner">
              <h3 class="text-xl font-semibold mb-2">{{ $d->title }}</h3>
              <p class="text-gray-600 flex-grow">{{ $d->short_desc }}</p>
              <a href="{{ route('galeri.show', $d->id) }}" class="mt-4 bg-purple-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-purple-700 transition inline-block">
                Detail →
              </a>
            </div>
          </div>
          @empty
          <p class="col-span-full text-gray-500">Tidak ada data dokumentasi</p>
          @endforelse
        </div>
      </div>
    </section>

  </main>

  <!-- Footer Component -->
  <x-footer />

</body>
</html>