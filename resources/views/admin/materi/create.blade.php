<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Materi PMR</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-4 md:p-6">
  <div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-4 md:mb-6">
      <a href="{{ route('admin.materi.index') }}" 
         class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 font-medium transition-colors text-sm md:text-base">
        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span class="hidden sm:inline">Kembali ke Daftar Materi</span>
        <span class="sm:hidden">Kembali</span>
      </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl md:rounded-2xl shadow-lg md:shadow-xl overflow-hidden">
      <!-- Header -->
      <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-4 py-4 md:px-8 md:py-6">
        <div class="flex items-center gap-2 md:gap-3">
          <div class="w-8 h-8 md:w-12 md:h-12 bg-white bg-opacity-20 rounded-lg md:rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
          </div>
          <div>
            <h1 class="text-xl md:text-3xl font-bold text-white">Tambah Materi Baru</h1>
            <p class="text-green-100 text-xs md:text-sm mt-1">Buat materi pembelajaran PMR yang baru</p>
          </div>
        </div>
      </div>

      <!-- Form Content -->
      <form action="{{ route('admin.materi.store') }}" method="POST" class="p-4 md:p-8">
        @csrf
        
        <!-- Judul Field -->
        <div class="mb-4 md:mb-6">
          <label class="flex items-center gap-2 text-gray-700 font-semibold mb-2 md:mb-3 text-sm md:text-base">
            <svg class="w-4 h-4 md:w-5 md:h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
            </svg>
            Judul Materi
            <span class="text-red-500">*</span>
          </label>
          <input 
            type="text" 
            name="judul" 
            class="w-full border-2 border-gray-200 rounded-lg md:rounded-xl px-3 py-2 md:px-4 md:py-3 focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all outline-none text-sm md:text-base" 
            placeholder="Contoh: Pertolongan Pertama pada Kecelakaan"
            required>
          <p class="text-gray-500 text-xs md:text-sm mt-1 md:mt-2">Gunakan judul yang jelas dan menarik perhatian</p>
        </div>

        <!-- Isi Materi Field -->
        <div class="mb-6 md:mb-8">
          <label class="flex items-center gap-2 text-gray-700 font-semibold mb-2 md:mb-3 text-sm md:text-base">
            <svg class="w-4 h-4 md:w-5 md:h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Isi Materi
            <span class="text-red-500">*</span>
          </label>
          <textarea 
            name="isi" 
            rows="8" 
            class="w-full border-2 border-gray-200 rounded-lg md:rounded-xl px-3 py-2 md:px-4 md:py-3 focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all outline-none resize-y text-sm md:text-base" 
            placeholder="Tulis konten materi pembelajaran di sini...

Contoh struktur:
1. Pendahuluan
2. Tujuan pembelajaran
3. Materi inti
4. Praktik dan contoh
5. Kesimpulan"
            required></textarea>
          <p class="text-gray-500 text-xs md:text-sm mt-1 md:mt-2">Susun materi secara sistematis dan mudah dipahami oleh peserta didik</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 md:gap-3 pt-4 md:pt-6 border-t border-gray-200">
          <button 
            type="submit" 
            class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-4 py-2 md:px-6 md:py-3 rounded-lg md:rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2 text-sm md:text-base">
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Simpan Materi
          </button>
          <a 
            href="{{ route('admin.materi.index') }}" 
            class="px-4 py-2 md:px-6 md:py-3 border-2 border-gray-300 text-gray-700 rounded-lg md:rounded-xl font-semibold hover:bg-gray-50 transition-colors duration-200 text-center text-sm md:text-base">
            Batal
          </a>
        </div>
      </form>
    </div>

    <!-- Info Cards -->
    <div class="mt-4 md:mt-6 grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
      <!-- Tips Card -->
      <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-3 md:p-4">
        <div class="flex items-start gap-2 md:gap-3">
          <svg class="w-5 h-5 md:w-6 md:h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
          </svg>
          <div class="text-xs md:text-sm text-green-800">
            <p class="font-semibold mb-1">Tips Membuat Materi:</p>
            <ul class="list-disc list-inside space-y-0.5 md:space-y-1 text-green-700">
              <li>Gunakan bahasa yang sederhana</li>
              <li>Buat struktur yang jelas</li>
              <li>Sertakan contoh praktis</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Requirements Card -->
      <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-3 md:p-4">
        <div class="flex items-start gap-2 md:gap-3">
          <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
          </svg>
          <div class="text-xs md:text-sm text-blue-800">
            <p class="font-semibold mb-1">Persyaratan:</p>
            <ul class="list-disc list-inside space-y-0.5 md:space-y-1 text-blue-700">
              <li>Judul wajib diisi</li>
              <li>Isi materi wajib diisi</li>
              <li>Periksa ejaan dan tata bahasa</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>