<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->title }} - Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="container mx-auto p-6 max-w-4xl">
        <a href="{{ route('galeri.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 transition duration-150 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Galeri
        </a>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl">
            <div class="relative">
                <img src="{{ asset('storage/'.$item->image) }}" class="w-full h-64 md:h-96 object-cover" alt="{{ $item->title }}">
                <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                    {{ strtoupper($item->category) }}
                </div>
            </div>
            
            <div class="p-6">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">{{ $item->title }}</h1>
                <p class="text-gray-600 text-lg mb-6 leading-relaxed">{{ $item->short_desc }}</p>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="font-semibold text-xl text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                        Detail {{ strtoupper($item->category) }}
                    </h3>
                    
                    <div class="space-y-3 text-gray-700">
                        @forelse($item->details ?? [] as $k => $v)
                            <div class="flex border-b border-gray-100 pb-2">
                                <strong class="w-1/3 md:w-1/4 text-gray-800">{{ ucwords(str_replace('_',' ',$k)) }}:</strong>
                                <span class="w-2/3 md:w-3/4">{{ $v }}</span>
                            </div>
                        @empty
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2"></i>
                                <p>Tidak ada detail tambahan.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} Galeri App. All rights reserved.</p>
        </div>
    </div>
</body>
</html>