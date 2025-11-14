<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <div class="container mx-auto px-4 py-8 max-w-7xl">
          <!-- Footer -->
      <x-sidebar />
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Daftar Galeri</h1>
                    <p class="text-gray-600 mt-2">Kelola konten galeri Anda dengan mudah</p>
                </div>
                <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-medium px-4 py-3 rounded-lg shadow-md transition-all duration-200 transform hover:-translate-y-0.5">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Baru</span>
                </a>
            </div>
        </div>

        <!-- Alert -->
        @if(session('success')) 
            <div class="mb-6 p-4 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 text-green-700 rounded-lg shadow-sm flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div> 
        @endif

        <!-- Table Container -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b">
                        <tr>
                            <th class="py-4 px-6 text-left font-semibold text-gray-700">#</th>
                            <th class="py-4 px-6 text-left font-semibold text-gray-700">Kategori</th>
                            <th class="py-4 px-6 text-left font-semibold text-gray-700">Judul</th>
                            <th class="py-4 px-6 text-left font-semibold text-gray-700">Thumbnail</th>
                            <th class="py-4 px-6 text-left font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($items as $i => $it)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="py-4 px-6 text-gray-600">{{ $items->firstItem() + $i }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $it->category === 'foto' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ strtoupper($it->category) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-medium text-gray-800">{{ $it->title }}</td>
                            <td class="py-4 px-6">
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $it->image) }}" alt="{{ $it->title }}" 
                                         class="h-16 w-16 object-cover rounded-lg shadow-sm border border-gray-200 transition-transform duration-200 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all duration-200"></div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('admin.galeri.edit', $it->id) }}" 
                                       class="inline-flex items-center gap-1 text-primary-600 hover:text-primary-800 transition-colors duration-200 p-2 rounded-md hover:bg-primary-50">
                                        <i class="fas fa-edit text-sm"></i>
                                        <span class="text-sm font-medium">Edit</span>
                                    </a>
                                    <form action="{{ route('admin.galeri.destroy', $it->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 transition-colors duration-200 p-2 rounded-md hover:bg-red-50">
                                            <i class="fas fa-trash-alt text-sm"></i>
                                            <span class="text-sm font-medium">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            @if($items->count() == 0)
            <div class="py-12 text-center">
                <div class="mx-auto w-24 h-24 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-images text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Belum ada galeri</h3>
                <p class="text-gray-500 mb-6">Mulai dengan menambahkan galeri pertama Anda</p>
                <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-medium px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Galeri</span>
                </a>
            </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($items->hasPages())
        <div class="mt-6 flex justify-center">
            <div class="bg-white rounded-lg shadow-sm px-4 py-3 inline-flex space-x-2">
                {{ $items->links() }}
            </div>
        </div>
        @endif
    </div>

    <script>
        // Menambahkan efek hover yang lebih halus pada tombol
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('button, a');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>