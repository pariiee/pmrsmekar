<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materi PMR - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-4 md:p-6">
  <div class="max-w-6xl mx-auto">
    <!-- Header Section -->
    <div class="bg-white shadow-lg rounded-2xl p-6 md:p-8 mb-6">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="mb-4 md:mb-0">
          <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Daftar Materi PMR</h1>
          <p class="text-gray-600">Kelola dan atur materi pembelajaran PMR</p>
        </div>
        <a href="{{ route('admin.materi.create') }}" 
           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-3 md:px-6 rounded-xl font-semibold shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2 w-full md:w-auto">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          <span class="hidden md:inline">Tambah Materi</span>
        </a>
      </div>
    </div>

    @if(session('success'))
      <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 md:px-6 md:py-4 mb-6 rounded-lg shadow-md flex items-center gap-3">
        <svg class="w-5 h-5 md:w-6 md:h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="font-medium text-sm md:text-base">{{ session('success') }}</span>
      </div>
    @endif

    <!-- Table Section -->
    <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full">
          <thead>
            <tr class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
              <th class="px-4 py-3 md:px-6 md:py-4 text-left font-semibold text-xs md:text-sm uppercase tracking-wider">Judul Materi</th>
              <th class="px-4 py-3 md:px-6 md:py-4 text-center font-semibold text-xs md:text-sm uppercase tracking-wider">Tanggal Upload</th>
              <th class="px-4 py-3 md:px-6 md:py-4 text-center font-semibold text-xs md:text-sm uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @foreach($materis as $materi)
            <tr class="hover:bg-gray-50 transition-colors duration-150">
              <td class="px-4 py-3 md:px-6 md:py-4">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 md:w-10 md:h-10 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                  </div>
                  <span class="font-medium text-gray-800 text-sm md:text-base truncate max-w-[150px] md:max-w-none">{{ $materi->judul }}</span>
                </div>
              </td>
              <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                <span class="inline-flex items-center gap-1 text-gray-600 text-xs md:text-sm">
                  <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  {{ $materi->created_at->format('d/m/Y') }}
                </span>
              </td>
              <td class="px-4 py-3 md:px-6 md:py-4">
                <div class="flex items-center justify-center gap-1 md:gap-2">
                  <!-- Tombol View -->
                  <a href="{{ route('admin.materi.showPdf', $materi->id) }}" 
                     class="bg-blue-500 hover:bg-blue-600 text-white p-2 md:px-4 md:py-2 rounded-lg font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-1 md:gap-1.5 text-xs md:text-sm"
                     title="Lihat Materi">
                    <svg class="w-4 h-4 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="hidden md:inline">View</span>
                  </a>
                  
                  <!-- Tombol Edit -->
                  <a href="{{ route('admin.materi.edit', $materi->id) }}" 
                     class="bg-amber-500 hover:bg-amber-600 text-white p-2 md:px-4 md:py-2 rounded-lg font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-1 md:gap-1.5 text-xs md:text-sm"
                     title="Edit Materi">
                    <svg class="w-4 h-4 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span class="hidden md:inline">Edit</span>
                  </a>
                  
                  <!-- Tombol Delete -->
                  <form action="{{ route('admin.materi.destroy', $materi->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 hover:bg-red-600 text-white p-2 md:px-4 md:py-2 rounded-lg font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-1 md:gap-1.5 text-xs md:text-sm"
                            title="Hapus Materi">
                      <svg class="w-4 h-4 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                      <span class="hidden md:inline">Delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>