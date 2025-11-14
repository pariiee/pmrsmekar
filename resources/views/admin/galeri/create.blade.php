<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Item Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }
        .radio-card {
            transition: all 0.3s ease;
        }
        .radio-card:hover {
            transform: translateY(-2px);
        }
        .radio-card input:checked ~ div {
            border-color: #2563eb;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="container mx-auto p-4 md:p-8 max-w-4xl">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-1 h-8 bg-blue-600 rounded-full"></div>
                <h1 class="text-3xl font-bold text-gray-800">Tambah Item Galeri</h1>
            </div>
            <p class="text-gray-600 ml-6">Lengkapi form di bawah untuk menambahkan item galeri baru</p>
        </div>

        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" id="galeriForm" class="bg-white rounded-2xl shadow-xl overflow-hidden">
            @csrf

            <div class="p-6 md:p-8 space-y-8">
                <!-- Category Selection -->
                <div>
                    <label class="block font-semibold text-gray-800 mb-4 text-lg">Pilih Kategori</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach(['prestasi'=>'PRESTASI','event'=>'EVENT','rutin'=>'KEGIATAN RUTIN','dokumentasi'=>'DOKUMENTASI'] as $val=>$label)
                        <label class="radio-card cursor-pointer">
                            <input type="radio" name="category" value="{{ $val }}" class="category-radio hidden" {{ old('category') == $val ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 rounded-xl p-4 text-center">
                                <div class="text-2xl mb-2">
                                    @if($val == 'prestasi') 🏆
                                    @elseif($val == 'event') 🎉
                                    @elseif($val == 'rutin') 📅
                                    @else 📸
                                    @endif
                                </div>
                                <span class="font-medium text-gray-700">{{ $label }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block font-semibold text-gray-800 mb-3">Upload Foto Thumbnail</label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors">
                        <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="imageInput">
                        <div id="uploadPlaceholder">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="text-gray-600 font-medium">Klik atau drag & drop foto di sini</p>
                            <p class="text-sm text-gray-500 mt-1">PNG, JPG, JPEG hingga 5MB</p>
                        </div>
                        <div id="imagePreview" class="hidden">
                            <img src="" alt="Preview" class="mx-auto max-h-48 rounded-lg">
                            <p class="text-sm text-gray-600 mt-2" id="fileName"></p>
                        </div>
                    </div>
                </div>

                <!-- Title -->
                <div>
                    <label class="block font-semibold text-gray-800 mb-3">Judul</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full border-2 border-gray-200 rounded-xl p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" placeholder="Masukkan judul galeri">
                </div>

                <!-- Short Description -->
                <div>
                    <label class="block font-semibold text-gray-800 mb-3">Deskripsi Singkat</label>
                    <textarea name="short_desc" rows="4" class="w-full border-2 border-gray-200 rounded-xl p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all resize-none" placeholder="Tuliskan deskripsi singkat tentang galeri ini">{{ old('short_desc') }}</textarea>
                </div>

                <!-- Dynamic Fields -->
                <div id="fields-specific" class="animate-slide-in"></div>
            </div>

            <!-- Form Actions -->
            <div class="bg-gray-50 px-6 md:px-8 py-6 flex flex-col sm:flex-row justify-between items-center gap-4 border-t border-gray-200">
                <a href="{{ route('admin.galeri.index') }}" class="text-gray-600 hover:text-gray-800 font-medium transition-colors order-2 sm:order-1">
                    ← Kembali
                </a>
                <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition-all shadow-lg hover:shadow-xl order-1 sm:order-2">
                    💾 Simpan Galeri
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fieldsBox = document.getElementById('fields-specific');
            const radios = document.querySelectorAll('.category-radio');
            const imageInput = document.getElementById('imageInput');
            const uploadPlaceholder = document.getElementById('uploadPlaceholder');
            const imagePreview = document.getElementById('imagePreview');
            const fileName = document.getElementById('fileName');

            // Image preview handler
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.querySelector('img').src = e.target.result;
                        fileName.textContent = file.name;
                        uploadPlaceholder.classList.add('hidden');
                        imagePreview.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });

            const templates = {
                prestasi: `
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 border-2 border-amber-200">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <span>🏆</span> Detail Prestasi
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penerima / Tim</label>
                                <input name="penerima" value="{{ old('penerima') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all" placeholder="Contoh: Tim Robotika SMP 1">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Asal / Sekolah / Kategori</label>
                                <input name="asal" value="{{ old('asal') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all" placeholder="Contoh: Kelas 8A / Kategori Sains">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal / Tahun</label>
                                <input name="tanggal" type="date" value="{{ old('tanggal') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tingkat</label>
                                <input name="tingkat" value="{{ old('tingkat') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all" placeholder="Contoh: Nasional">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lomba</label>
                                <input name="tempat_lomba" value="{{ old('tempat_lomba') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all" placeholder="Contoh: Jakarta">
                            </div>
                        </div>
                    </div>
                `,
                event: `
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border-2 border-purple-200">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <span>🎉</span> Detail Event
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal & Waktu</label>
                                <input name="tanggal_waktu" type="datetime-local" value="{{ old('tanggal_waktu') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi / Tempat</label>
                                <input name="lokasi" value="{{ old('lokasi') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all" placeholder="Contoh: Aula Sekolah">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Penyelenggara / Penanggung Jawab</label>
                                <input name="penyelenggara" value="{{ old('penyelenggara') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all" placeholder="Contoh: OSIS SMP 1">
                            </div>
                        </div>
                    </div>
                `,
                rutin: `
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border-2 border-green-200">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <span>📅</span> Detail Kegiatan Rutin
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jadwal Rutin</label>
                                <input name="jadwal" value="{{ old('jadwal') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all" placeholder="Contoh: Setiap Senin, 15.00">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Kegiatan</label>
                                <input name="tempat" value="{{ old('tempat') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all" placeholder="Contoh: Lapangan Sekolah">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Peserta / Anggota yang Terlibat</label>
                                <input name="peserta" value="{{ old('peserta') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all" placeholder="Contoh: Seluruh Siswa Kelas 7">
                            </div>
                        </div>
                    </div>
                `,
                dokumentasi: `
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl p-6 border-2 border-blue-200">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <span>📸</span> Detail Dokumentasi
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kegiatan</label>
                                <input name="tanggal" type="date" value="{{ old('tanggal') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Kegiatan</label>
                                <input name="tempat" value="{{ old('tempat') }}" class="w-full border-2 border-gray-200 rounded-lg p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" placeholder="Contoh: Ruang Multimedia">
                            </div>
                        </div>
                    </div>
                `
            };

            function renderTemplate(value) {
                fieldsBox.innerHTML = templates[value] || '';
                fieldsBox.classList.remove('animate-slide-in');
                void fieldsBox.offsetWidth; // Trigger reflow
                fieldsBox.classList.add('animate-slide-in');
            }

            radios.forEach(r => r.addEventListener('change', e => renderTemplate(e.target.value)));
            
            // Initial render if old value exists
            const checked = document.querySelector('.category-radio:checked');
            if (checked) renderTemplate(checked.value);
        });
    </script>
</body>
</html> 