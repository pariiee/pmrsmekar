<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>7 Prinsip Dasar — Gerakan Palang Merah & Bulan Sabit Merah</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --red-600:#D31C1C;
      --red-50:#FFF5F5;
      --red-100:#FED7D7;
      --red-200:#FEB2B2;
    }
    body{font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial}
    .glass{backdrop-filter: blur(6px); background: linear-gradient(135deg, rgba(255,255,255,0.75), rgba(255,255,255,0.45));}
    .accent-ring{box-shadow: 0 6px 18px rgba(211,28,28,0.14);} 
    .gradient-bg {
      background: linear-gradient(135deg, #fef2f2 0%, #fff5f5 50%, #fecaca 100%);
    }
    .card-hover {
      transition: all 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(211,28,28,0.15);
    }
    .number-badge {
      position: relative;
    }
    .number-badge::after {
      content: '';
      position: absolute;
      top: -2px;
      right: -2px;
      width: 12px;
      height: 12px;
      background: #D31C1C;
      border-radius: 50%;
      border: 2px solid white;
    }
    
    /* Floating animation for hero section */
    .floating {
      animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }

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
<body class="gradient-bg text-gray-800 antialiased">
  <!-- Navbar component -->
  <x-navbar />

  <!-- Hero Banner Section -->
 <!-- Ganti bagian dalam Hero Banner Section -->
<section class="w-full rounded-b-[80px] overflow-hidden shadow-2xl">
  <div class="relative bg-gradient-to-br from-white via-red-50 to-red-100 text-red-700 py-20 px-8 flex flex-col items-center justify-center overflow-hidden" style="background-image: url('https://www.transparenttextures.com/patterns/wrinkled-paper.png'); background-size: cover;">
    <div class="absolute inset-0 bg-gradient-to-t from-red-100/20 to-transparent"></div>
    <div class="absolute top-0 left-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>

    <!-- Dekorasi Kiri -->
    <div class="absolute left-16 top-1/2 -translate-y-1/2 floating hidden md:block">
      <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M30 0L35.5 24.5L60 30L35.5 35.5L30 60L24.5 35.5L0 30L24.5 24.5L30 0Z" fill="#dc2626" opacity="0.9" />
        <circle cx="30" cy="30" r="8" fill="#dc2626" opacity="0.8" />
      </svg>
    </div>

    <!-- Teks Tengah (diperkecil) -->
    <div class="relative z-10 text-center">
      <h1 class="text-4xl md:text-6xl font-extrabold tracking-wider" style="text-shadow: 3px 3px 6px rgba(220,38,38,0.3), 0 0 10px rgba(255,255,255,0.4);">
        7 Prinsip Dasar
      </h1>
      <div class="mt-2 h-1 w-40 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
      <p class="mt-3 text-base md:text-lg text-red-800 font-medium max-w-md">
        Palang Merah Remaja SMKN 1 Dukuhturi
      </p>
    </div>

    <!-- Dekorasi Kanan -->
    <div class="absolute right-16 top-1/2 -translate-y-1/2 floating hidden md:block" style="animation-delay: 1.5s;">
      <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M35 5C35 5 20 15 20 35C20 55 35 65 35 65C25 60 15 48 15 35C15 22 25 10 35 5Z" fill="#dc2626" opacity="0.9" />
        <circle cx="40" cy="25" r="4" fill="#dc2626" opacity="0.7" />
        <circle cx="48" cy="35" r="3" fill="#dc2626" opacity="0.6" />
        <circle cx="42" cy="45" r="2.5" fill="#dc2626" opacity="0.5" />
      </svg>
    </div>

    <!-- Partikel -->
    <div class="absolute top-10 left-1/4 w-2 h-2 bg-red-600 rounded-full opacity-60 pulse-red"></div>
    <div class="absolute bottom-16 right-1/3 w-2 h-2 bg-red-600 rounded-full opacity-60 pulse-red" style="animation-delay: 0.5s;"></div>
    <div class="absolute top-1/3 right-1/4 w-1.5 h-1.5 bg-red-500 rounded-full opacity-70 pulse-red" style="animation-delay: 1s;"></div>
  </div>

  <!-- Deskripsi Singkat Halaman (font juga diperkecil sedikit) -->
  <div class="bg-white text-gray-700 px-10 py-10 text-center border-t border-gray-100 shadow-sm">
    <div class="max-w-4xl mx-auto">
      <h2 class="text-xl md:text-2xl font-bold text-red-600 mb-3">Prinsip Dasar Gerakan Internasional</h2>
      <p class="text-base md:text-lg leading-relaxed">
        Tahu nggak, kalau Palang Merah punya tujuh prinsip dasar yang membuat mereka dipercaya di seluruh dunia?🌍✨
      </p>
    </div>
  </div>
</section>


  <main class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
    <!-- Cards of Principles -->
    <section id="prinsip" class="mb-16">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">1</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KEMANUSIAAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Memberi pertolongan tanpa membedakan, mencegah dan mengurangi penderitaan, serta menumbuhkan kerjasama dan perdamaian.</p>
            </div>
          </div>
        </article>

        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">2</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KESAMAAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Tidak membedakan berdasarkan kebangsaan, suku, agama, tingkatan atau pandangan politik; menolong sesuai kebutuhan dan mendahulukan yang paling parah.</p>
            </div>
          </div>
        </article>

        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">3</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KENETRALAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Agar dipercaya semua pihak, gerakan tidak memihak atau terlibat dalam konflik politik, kesukuan, agama, atau ideologi.</p>
            </div>
          </div>
        </article>

        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">4</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KEMANDIRIAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Perhimpunan bersifat mandiri; membantu pemerintah di bidang kemanusiaan namun tetap menjaga otonomi untuk bertindak sesuai prinsip.</p>
            </div>
          </div>
        </article>

        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">5</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KESUKARELAAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Gerakan ini berbasis bantuan sukarela, bukan untuk mencari keuntungan.</p>
            </div>
          </div>
        </article>

        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">6</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KESATUAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Dalam satu negara hanya ada satu Perhimpunan terbuka untuk semua dan melaksanakan tugas kemanusiaan di seluruh wilayah.</p>
            </div>
          </div>
        </article>

        <article class="p-6 rounded-2xl glass border border-white/60 card-hover">
          <div class="flex items-start gap-4">
            <div class="number-badge w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg font-bold text-lg">7</div>
            <div>
              <h3 class="font-bold text-xl text-gray-900">KESEMESTAAN</h3>
              <p class="mt-3 text-gray-700 leading-relaxed">Gerakan bersifat semesta: setiap perhimpunan punya hak dan tanggung jawab yang sama dalam menolong sesama manusia.</p>
            </div>
          </div>
        </article>
      </div>
    </section>
  </main>

  <!-- Footer component -->
  <x-footer />
</body>
</html>