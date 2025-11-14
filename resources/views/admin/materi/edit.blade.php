<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Materi PMR</title>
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
      <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-4 md:px-8 md:py-6">
        <div class="flex items-center gap-2 md:gap-3">
          <div class="w-8 h-8 md:w-12 md:h-12 bg-white bg-opacity-20 rounded-lg md:rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
          </div>
          <div>
            <h1 class="text-xl md:text-3xl font-bold text-white">Edit Materi</h1>
            <p class="text-blue-100 text-xs md:text-sm mt-1">Perbarui informasi materi pembelajaran</p>
          </div>
        </div>
      </div>

      <!-- Form Content -->
      <form action="{{ route('admin.materi.update', $materi->id) }}" method="POST" class="p-4 md:p-8">
        @csrf
        @method('PUT')
        
        <!-- Judul Field -->
        <div class="mb-4 md:mb-6">
          <label class="flex items-center gap-2 text-gray-700 font-semibold mb-2 md:mb-3 text-sm md:text-base">
            <svg class="w-4 h-4 md:w-5 md:h-5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
            </svg>
            Judul Materi
          </label>
          <input 
            type="text" 
            name="judul" 
            value="{{ $materi->judul }}" 
            class="w-full border-2 border-gray-200 rounded-lg md:rounded-xl px-3 py-2 md:px-4 md:py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none text-sm md:text-base" 
            placeholder="Masukkan judul materi..."
            required>
          <p class="text-gray-500 text-xs md:text-sm mt-1 md:mt-2">Gunakan judul yang jelas dan deskriptif</p>
        </div>

        <!-- Isi Materi Field -->
        <div class="mb-6 md:mb-8">
          <label class="flex items-center gap-2 text-gray-700 font-semibold mb-2 md:mb-3 text-sm md:text-base">
            <svg class="w-4 h-4 md:w-5 md:h-5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Isi Materi
          </label>
          <textarea 
            name="isi" 
            rows="8" 
            class="w-full border-2 border-gray-200 rounded-lg md:rounded-xl px-3 py-2 md:px-4 md:py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none resize-y text-sm md:text-base" 
            placeholder="Tulis konten materi pembelajaran di sini..."
            required>{{ $materi->isi }}</textarea>
          <p class="text-gray-500 text-xs md:text-sm mt-1 md:mt-2">Jelaskan materi secara lengkap dan terstruktur</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 md:gap-3 pt-4 md:pt-6 border-t border-gray-200">
          <button 
            type="submit" 
            class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-4 py-2 md:px-6 md:py-3 rounded-lg md:rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2 text-sm md:text-base">
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Perubahan
          </button>
          <a 
            href="{{ route('admin.materi.index') }}" 
            class="px-4 py-2 md:px-6 md:py-3 border-2 border-gray-300 text-gray-700 rounded-lg md:rounded-xl font-semibold hover:bg-gray-50 transition-colors duration-200 text-center text-sm md:text-base">
            Batal
          </a>
        </div>
      </form>
    </div>

    <!-- Info Card -->
    <div class="mt-4 md:mt-6 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-3 md:p-4 flex items-start gap-2 md:gap-3">
      <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <div class="text-xs md:text-sm text-blue-800">
        <p class="font-semibold mb-1">Tips Mengedit Materi:</p>
        <ul class="list-disc list-inside space-y-0.5 md:space-y-1 text-blue-700">
          <li>Pastikan judul mencerminkan isi materi</li>
          <li>Gunakan bahasa yang mudah dipahami</li>
          <li>Periksa kembali sebelum menyimpan perubahan</li>
        </ul>
      </div>
    </div>
  </div>
</body>
</html>