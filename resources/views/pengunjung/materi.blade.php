<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materi PMR</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
    }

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
<body class="bg-gradient-to-br from-red-50 via-white to-gray-50 min-h-screen flex flex-col">
  
  <!-- Navbar -->
  <x-navbar />

  <!-- Hero Banner -->
  <section class="w-full rounded-b-[80px] overflow-hidden shadow-2xl">
    <!-- Banner Putih Merah -->
    <div class="relative bg-gradient-to-br from-white via-red-50 to-red-100 text-red-700 py-20 px-8 flex flex-col items-center justify-center overflow-hidden" style="background-image: url('https://www.transparenttextures.com/patterns/wrinkled-paper.png'); background-size: cover;">
      <div class="absolute inset-0 bg-gradient-to-t from-red-100/20 to-transparent"></div>
      <div class="absolute top-0 left-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>

      <!-- Dekorasi Kiri -->
      <div class="absolute left-16 top-1/2 -translate-y-1/2 floating">
        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M30 0L35.5 24.5L60 30L35.5 35.5L30 60L24.5 35.5L0 30L24.5 24.5L30 0Z" fill="#dc2626" opacity="0.9" />
          <circle cx="30" cy="30" r="8" fill="#dc2626" opacity="0.8" />
        </svg>
      </div>

    
    <!-- Teks Tengah -->
<div class="relative z-10 text-center">
  <h1 class="text-4xl md:text-6xl font-extrabold tracking-wider" style="text-shadow: 4px 4px 8px rgba(220,38,38,0.3), 0 0 20px rgba(255,255,255,0.5);">
    MATERI PMR
  </h1>
  <div class="mt-2 h-1 w-40 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
  <p class="mt-3 text-base md:text-lg text-red-800 font-medium max-w-md">
    Palang Merah Remaja SMKN 1 Dukuhturi
  </p>
</div>


      <!-- Dekorasi Kanan -->
      <div class="absolute right-16 top-1/2 -translate-y-1/2 floating" style="animation-delay: 1.5s;">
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

    <!-- Deskripsi Singkat Halaman -->
    <div class="bg-white text-gray-700 px-10 py-10 text-center border-t border-gray-100 shadow-sm">
      <div class="max-w-4xl mx-auto">
        <h2 class="text-2xl md:text-3xl font-bold text-red-600 mb-4"> Yuk Pelajari Materi PMR!</h2>
        <p class="text-lg md:text-xl leading-relaxed">
          Setiap ilmu PMR yang kamu pelajari, adalah langkah kecil menuju satu tujuan besar: menolong sesama.
        </p>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <main class="flex-grow container mx-auto px-4 py-8 mt-6">
    <div class="max-w-6xl mx-auto">
      
      <!-- Header Section -->
      <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl shadow-lg p-8 mb-8 text-white">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-4xl font-bold mb-2">Daftar Materi PMR</h1>
            <p class="text-red-100">Akses semua materi pembelajaran Palang Merah Remaja</p>
          </div>
          <div class="hidden md:block">
            <svg class="w-20 h-20 text-red-200 opacity-50" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Table Card -->
      <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b">
          <h2 class="text-xl font-semibold text-gray-800">Koleksi Materi Pembelajaran</h2>
          <p class="text-gray-600 text-sm mt-1">Pilih materi untuk melihat dokumen PDF</p>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                  Judul Materi
                </th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                  Tanggal Upload
                </th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @foreach($materis as $materi)
              <tr class="hover:bg-red-50 transition-colors duration-200">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10 bg-red-100 rounded-lg flex items-center justify-center">
                      <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                      </svg>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ $materi->judul }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $materi->created_at->format('d/m/Y') }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  <a href="{{ route('materi.view', $materi->id) }}" 
                     class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Lihat PDF
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        @if(count($materis) == 0)
        <div class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <p class="mt-4 text-gray-500">Belum ada materi tersedia</p>
        </div>
        @endif
      </div>

    </div>
  </main>

  <!-- Footer -->
  <x-footer />

</body>
</html>