<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran PMR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.12/dist/cropper.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pmr-red': '#dc2626',
                        'pmr-light': '#fef2f2'
                    }
                }
            }
        }
    </script>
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

        .autocomplete-container {
            position: relative;
        }
        
        .autocomplete-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            max-height: 200px;
            overflow-y: auto;
            z-index: 10;
            display: none;
        }
        
        .autocomplete-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .autocomplete-item:hover, .autocomplete-item.active {
            background-color: #fef2f2;
        }
        
        .autocomplete-item:last-child {
            border-bottom: none;
        }
        
        .upload-area {
            transition: all 0.3s ease;
        }
        
        .upload-area.dragover {
            border-color: #dc2626;
            background-color: #fef2f2;
        }
        
        .preview-container {
            display: none;
            position: relative;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 400px;
        }
        
        .cropper-container {
            max-width: 100%;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .radio-option:hover {
            border-color: #dc2626;
        }
        
        .radio-option.selected {
            border-color: #dc2626;
            background-color: #fef2f2;
        }
        
        .radio-option input {
            margin-right: 0.5rem;
        }

        /* Custom styles for cropper modal */
        .crop-modal-container {
            max-height: 90vh;
            overflow: hidden;
        }

        .crop-image-wrapper {
            max-height: 60vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .crop-modal-container {
                margin: 1rem;
                max-height: 85vh;
            }
            
            .crop-image-wrapper {
                max-height: 50vh;
            }
            
            .crop-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .crop-buttons button {
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-white min-h-screen flex flex-col">
    <x-navbar />
    
    <!-- Hero Banner Section -->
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
                    PENDAFTARAN
                </h1>
                <div class="mt-2 h-1 w-48 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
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
                <h2 class="text-lg md:text-xl font-bold text-red-600 mb-2">📢 Gabung dan Bikin Perubahan!</h2>
<p class="text-sm md:text-base leading-relaxed">
    Punya jiwa penolong? Saatnya buktiin! Daftar sekarang dan jadi bagian dari keluarga besar PMR 🙌
</p>

            </div>
        </div>
    </section>
    
    <div class="flex-grow py-8">
        <div class="max-w-6xl mx-auto px-4">
            <!-- Alert Success -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6" role="alert">
                    <div class="flex">
                        <div class="py-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <div>
                            <p class="font-bold">Berhasil!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Information Cards -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Persyaratan Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-pmr-red text-white p-4">
                            <h2 class="text-xl font-bold flex items-center">
                                <i class="fas fa-clipboard-check mr-2"></i>
                                Persyaratan
                            </h2>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                    <span>Siswa/Siswi SMK N 1 Dukuhturi</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                    <span>Memiliki niat berorganisasi</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                    <span>Siap melakukan kegiatan</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                    <span>Bersedia mengikuti uji kecakapan</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Event PMR Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-pmr-red text-white p-4">
                            <h2 class="text-xl font-bold flex items-center">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                Event PMR
                            </h2>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-4">
                                <li class="flex items-start">
                                    <i class="fas fa-medal text-yellow-500 mt-1 mr-3"></i>
                                    <span>Pengambilan Badge</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-user-plus text-blue-500 mt-1 mr-3"></i>
                                    <span>Pelantikan Anggota</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-tint text-red-500 mt-1 mr-3"></i>
                                    <span>Donor Darah</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-first-aid text-green-500 mt-1 mr-3"></i>
                                    <span>Pelatihan Pertolongan Pertama</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-users text-purple-500 mt-1 mr-3"></i>
                                    <span>Kegiatan Sosial</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-graduation-cap text-indigo-500 mt-1 mr-3"></i>
                                    <span>Uji Kecakapan</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Informasi Kontak Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-pmr-red text-white p-4">
                            <h2 class="text-xl font-bold flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Informasi Kontak
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <i class="fas fa-user-tie text-pmr-red mt-1 mr-3"></i>
                                    <div>
                                        <p class="font-medium">Pembina PMR</p>
                                        <p class="text-sm text-gray-600">Hubungi pembina untuk informasi lebih lanjut</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <i class="fas fa-school text-pmr-red mt-1 mr-3"></i>
                                    <div>
                                        <p class="font-medium">SMK N 1 Dukuhturi</p>
                                        <p class="text-sm text-gray-600">Jl. Raya Dukuhturi, Kec. Dukuhturi, Kab. Tegal</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Form -->
                <div class="lg:col-span-2">
                    <!-- Form Container -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <form action="{{ route('pendaftaran.pmr.kirim') }}" method="POST" enctype="multipart/form-data" class="p-6">
                            @csrf
                            
                            <!-- Data Pribadi Section -->
                            <div class="mb-10">
                                <div class="flex items-center mb-6">
                                    <div class="w-1 h-8 bg-pmr-red rounded-full mr-3"></div>
                                    <h2 class="text-xl font-bold text-gray-800">Data Pribadi</h2>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Nama Lengkap <span class="text-red-500">*</span></label>
                                        <input type="text" name="nama_lengkap" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Nama Panggilan <span class="text-red-500">*</span></label>
                                        <input type="text" name="nama_panggilan" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Tempat, Tanggal Lahir <span class="text-red-500">*</span></label>
                                        <input type="text" name="ttl" placeholder="Contoh: Jakarta, 15 Agustus 2005" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Jenis Kelamin <span class="text-red-500">*</span></label>
                                        <div class="flex space-x-4">
                                            <label class="radio-option">
                                                <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                                                <span>Laki-laki</span>
                                            </label>
                                            <label class="radio-option">
                                                <input type="radio" name="jenis_kelamin" value="Perempuan">
                                                <span>Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="autocomplete-container">
                                        <label class="block text-gray-700 mb-2 font-medium">Agama <span class="text-red-500">*</span></label>
                                        <input type="text" name="agama" id="agama" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition"
                                            placeholder="Pilih agama">
                                        <div class="autocomplete-list" id="agama-list">
                                            <div class="autocomplete-item">Islam</div>
                                            <div class="autocomplete-item">Protestan</div>
                                            <div class="autocomplete-item">Katolik</div>
                                            <div class="autocomplete-item">Hindu</div>
                                            <div class="autocomplete-item">Buddha</div>
                                            <div class="autocomplete-item">Konghucu</div>
                                        </div>
                                    </div>
                                    
                                    <div class="autocomplete-container">
                                        <label class="block text-gray-700 mb-2 font-medium">Kelas <span class="text-red-500">*</span></label>
                                        <input type="text" name="kelas" id="kelas" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition"
                                            placeholder="Ketik nama kelas (contoh: X AKL 1)" oninput="toUpperCaseKelas(event)">
                                        <div class="autocomplete-list" id="kelas-list">
                                            <div class="autocomplete-item">X AKL 1</div>
                                            <div class="autocomplete-item">X AKL 2</div>
                                            <div class="autocomplete-item">X AKL 3</div>
                                            <div class="autocomplete-item">X AKL 4</div>
                                            <div class="autocomplete-item">X MPLB 1</div>
                                            <div class="autocomplete-item">X MPLB 2</div>
                                            <div class="autocomplete-item">X MPLB 3</div>
                                            <div class="autocomplete-item">X PM 1</div>
                                            <div class="autocomplete-item">X PM 2</div>
                                            <div class="autocomplete-item">X PM 3</div>
                                            <div class="autocomplete-item">X DKV 1</div>
                                            <div class="autocomplete-item">X DKV 2</div>
                                            <div class="autocomplete-item">X DKV 3</div>
                                            <div class="autocomplete-item">X TJKT 1</div>
                                            <div class="autocomplete-item">X TJKT 2</div>
                                            <div class="autocomplete-item">X PPLG</div>
                                            <div class="autocomplete-item">XI AK 1</div>
                                            <div class="autocomplete-item">XI AK 2</div>
                                            <div class="autocomplete-item">XI AK 3</div>
                                            <div class="autocomplete-item">XI AK 4</div>
                                            <div class="autocomplete-item">XI MP 1</div>
                                            <div class="autocomplete-item">XI MP 2</div>
                                            <div class="autocomplete-item">XI MP 3</div>
                                            <div class="autocomplete-item">XI BR 1</div>
                                            <div class="autocomplete-item">XI BR 2</div>
                                            <div class="autocomplete-item">XI BD</div>
                                            <div class="autocomplete-item">XI DKV 1</div>
                                            <div class="autocomplete-item">XI DKV 2</div>
                                            <div class="autocomplete-item">XI DKV 3</div>
                                            <div class="autocomplete-item">XI TKJ 1</div>
                                            <div class="autocomplete-item">XI TKJ 2</div>
                                            <div class="autocomplete-item">XI RPL</div>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">No. HP <span class="text-red-500">*</span></label>
                                        <input type="text" name="no_hp" placeholder="Contoh: 081234567890" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Foto (Rasio 3:4, Wajib Portrait)</label>
                                        
                                        <!-- Upload Area -->
                                        <div id="upload-area" class="upload-area flex items-center justify-center w-full border-2 border-dashed border-gray-300 rounded-lg px-4 py-6 text-center cursor-pointer hover:border-pmr-red transition">
                                            <div>
                                                <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                                <p class="text-gray-600">Unggah Foto (Drag & Drop atau Klik)</p>
                                                <p class="text-sm text-gray-500 mt-1">Rasio 3:4, format JPG/PNG, maks. 5MB</p>
                                            </div>
                                            <input type="file" name="foto" id="foto-input" class="hidden" accept="image/*">
                                        </div>
                                        
                                        <!-- Preview Area -->
                                        <div id="preview-container" class="preview-container mt-4">
                                            <div class="bg-gray-100 rounded-lg p-4">
                                                <div class="cropper-container">
                                                    <img id="preview-image" class="preview-image mx-auto">
                                                </div>
                                                <div class="flex flex-col sm:flex-row justify-between gap-2 mt-4">
                                                    <button type="button" id="crop-btn" class="bg-pmr-red text-white px-4 py-2 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-crop-alt mr-2"></i> Atur & Potong
                                                    </button>
                                                    <button type="button" id="change-photo-btn" class="bg-gray-500 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-sync mr-2"></i> Ganti Foto
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Hidden input untuk data crop -->
                                        <input type="hidden" id="crop-data" name="crop_data">
                                    </div>
                                </div>
                                
                                <div class="mt-6">
                                    <label class="block text-gray-700 mb-2 font-medium">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <textarea name="alamat" rows="3" required 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition"></textarea>
                                </div>
                                
                                <div class="mt-6">
                                    <label class="block text-gray-700 mb-2 font-medium">Alasan Bergabung dengan PMR <span class="text-red-500">*</span></label>
                                    <textarea name="alasan" rows="4" placeholder="Ceritakan mengapa Anda ingin bergabung dengan PMR..." required 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition"></textarea>
                                </div>
                            </div>
                            
                            <!-- Data Orang Tua Section -->
                            <div class="mb-10">
                                <div class="flex items-center mb-6">
                                    <div class="w-1 h-8 bg-pmr-red rounded-full mr-3"></div>
                                    <h2 class="text-xl font-bold text-gray-800">Data Orang Tua</h2>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Nama Ayah <span class="text-red-500">*</span></label>
                                        <input type="text" name="nama_ayah" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Nama Ibu <span class="text-red-500">*</span></label>
                                        <input type="text" name="nama_ibu" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">No. HP Orang Tua <span class="text-red-500">*</span></label>
                                        <input type="text" name="no_hp_ortu" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition">
                                    </div>
                                    
                                    <div class="md:col-span-2">
                                        <label class="block text-gray-700 mb-2 font-medium">Alamat Orang Tua <span class="text-red-500">*</span></label>
                                        <textarea name="alamat_ortu" rows="3" required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pmr-red focus:border-transparent transition"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="flex justify-center mt-8">
                                <button type="submit" 
                                    class="bg-pmr-red hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg flex items-center transition duration-300 transform hover:scale-105">
                                    <i class="fas fa-paper-plane mr-2"></i> Kirim Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Crop Foto -->
    <div id="crop-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
        <div class="bg-white rounded-xl w-full max-w-4xl crop-modal-container">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-bold text-gray-800">Atur & Potong Foto</h3>
                <button id="close-crop-modal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4 crop-image-wrapper">
                <img id="crop-image" class="max-w-full max-h-full">
            </div>
            <div class="p-6 border-t">
                <div class="flex flex-col sm:flex-row justify-between gap-3 crop-buttons">
                    <button id="cancel-crop" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition">
                        Batal
                    </button>
                    <button id="save-crop" class="bg-pmr-red hover:bg-red-700 text-white px-6 py-3 rounded-lg transition">
                        Simpan Potongan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Component -->
    <div class="mt-12">
        <x-footer />
    </div>

    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.5.12/dist/cropper.min.js"></script>
    <script>
        // Fungsi untuk mengubah input kelas menjadi huruf besar
        function toUpperCaseKelas(event) {
            event.target.value = event.target.value.toUpperCase();
        }

        // Autocomplete untuk kelas dan agama
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi autocomplete untuk kelas
            const kelasInput = document.getElementById('kelas');
            const kelasList = document.getElementById('kelas-list');
            let activeKelasIndex = -1;
            
            // Inisialisasi autocomplete untuk agama
            const agamaInput = document.getElementById('agama');
            const agamaList = document.getElementById('agama-list');
            let activeAgamaIndex = -1;
            
            // Fungsi untuk menampilkan autocomplete list
            function showAutocompleteList(input, list) {
                const value = input.value.toLowerCase();
                const items = list.querySelectorAll('.autocomplete-item');
                let hasMatches = false;
                
                items.forEach(item => {
                    if (item.textContent.toLowerCase().includes(value)) {
                        item.style.display = 'block';
                        hasMatches = true;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                if (hasMatches && value.length > 0) {
                    list.style.display = 'block';
                } else {
                    list.style.display = 'none';
                }
            }
            
            // Event listener untuk input kelas
            kelasInput.addEventListener('input', function() {
                showAutocompleteList(kelasInput, kelasList);
                activeKelasIndex = -1;
            });
            
            // Event listener untuk input agama
            agamaInput.addEventListener('input', function() {
                showAutocompleteList(agamaInput, agamaList);
                activeAgamaIndex = -1;
            });
            
            // Event listener untuk klik pada item autocomplete kelas
            kelasList.addEventListener('click', function(e) {
                if (e.target.classList.contains('autocomplete-item')) {
                    kelasInput.value = e.target.textContent;
                    kelasList.style.display = 'none';
                }
            });
            
            // Event listener untuk klik pada item autocomplete agama
            agamaList.addEventListener('click', function(e) {
                if (e.target.classList.contains('autocomplete-item')) {
                    agamaInput.value = e.target.textContent;
                    agamaList.style.display = 'none';
                }
            });
            
            // Event listener untuk keyboard navigation pada kelas
            kelasInput.addEventListener('keydown', function(e) {
                const items = kelasList.querySelectorAll('.autocomplete-item:not([style*="display: none"])');
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeKelasIndex = (activeKelasIndex + 1) % items.length;
                    updateActiveItem(items, activeKelasIndex);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeKelasIndex = (activeKelasIndex - 1 + items.length) % items.length;
                    updateActiveItem(items, activeKelasIndex);
                } else if (e.key === 'Enter' && activeKelasIndex > -1) {
                    e.preventDefault();
                    kelasInput.value = items[activeKelasIndex].textContent;
                    kelasList.style.display = 'none';
                    activeKelasIndex = -1;
                }
            });
            
            // Event listener untuk keyboard navigation pada agama
            agamaInput.addEventListener('keydown', function(e) {
                const items = agamaList.querySelectorAll('.autocomplete-item:not([style*="display: none"])');
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeAgamaIndex = (activeAgamaIndex + 1) % items.length;
                    updateActiveItem(items, activeAgamaIndex);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeAgamaIndex = (activeAgamaIndex - 1 + items.length) % items.length;
                    updateActiveItem(items, activeAgamaIndex);
                } else if (e.key === 'Enter' && activeAgamaIndex > -1) {
                    e.preventDefault();
                    agamaInput.value = items[activeAgamaIndex].textContent;
                    agamaList.style.display = 'none';
                    activeAgamaIndex = -1;
                }
            });
            
            // Fungsi untuk memperbarui item aktif
            function updateActiveItem(items, activeIndex) {
                items.forEach((item, index) => {
                    if (index === activeIndex) {
                        item.classList.add('active');
                        item.scrollIntoView({ block: 'nearest' });
                    } else {
                        item.classList.remove('active');
                    }
                });
            }
            
            // Sembunyikan autocomplete list saat klik di luar
            document.addEventListener('click', function(e) {
                if (!kelasInput.contains(e.target) && !kelasList.contains(e.target)) {
                    kelasList.style.display = 'none';
                }
                if (!agamaInput.contains(e.target) && !agamaList.contains(e.target)) {
                    agamaList.style.display = 'none';
                }
            });
            
            // Radio button untuk jenis kelamin
            const radioOptions = document.querySelectorAll('.radio-option');
            radioOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Hapus kelas selected dari semua opsi
                    radioOptions.forEach(opt => opt.classList.remove('selected'));
                    
                    // Tambahkan kelas selected ke opsi yang diklik
                    this.classList.add('selected');
                    
                    // Set radio button yang sesuai menjadi checked
                    const radioInput = this.querySelector('input[type="radio"]');
                    radioInput.checked = true;
                });
            });
        });

        // Upload dan crop foto
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('upload-area');
            const fotoInput = document.getElementById('foto-input');
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');
            const cropBtn = document.getElementById('crop-btn');
            const changePhotoBtn = document.getElementById('change-photo-btn');
            const cropModal = document.getElementById('crop-modal');
            const cropImage = document.getElementById('crop-image');
            const closeCropModal = document.getElementById('close-crop-modal');
            const cancelCrop = document.getElementById('cancel-crop');
            const saveCrop = document.getElementById('save-crop');
            const cropDataInput = document.getElementById('crop-data');
            
            let cropper;
            let currentImageFile;
            
            // Event listener untuk klik pada area upload
            uploadArea.addEventListener('click', function() {
                fotoInput.click();
            });
            
            // Event listener untuk drag & drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                uploadArea.classList.add('dragover');
            }
            
            function unhighlight() {
                uploadArea.classList.remove('dragover');
            }
            
            uploadArea.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                handleFiles(files);
            }
            
            // Event listener untuk perubahan input file
            fotoInput.addEventListener('change', function() {
                handleFiles(this.files);
            });
            
            function handleFiles(files) {
                if (files.length > 0) {
                    const file = files[0];
                    
                    // Validasi tipe file
                    if (!file.type.match('image.*')) {
                        alert('Hanya file gambar yang diizinkan!');
                        return;
                    }
                    
                    // Validasi ukuran file (maks. 5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Ukuran file maksimal 5MB!');
                        return;
                    }
                    
                    currentImageFile = file;
                    
                    // Tampilkan preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.style.display = 'block';
                        uploadArea.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            }
            
            // Event listener untuk tombol crop
            cropBtn.addEventListener('click', function() {
                openCropModal();
            });
            
            // Event listener untuk tombol ganti foto
            changePhotoBtn.addEventListener('click', function() {
                previewContainer.style.display = 'none';
                uploadArea.style.display = 'flex';
                fotoInput.value = '';
            });
            
            // Fungsi untuk membuka modal crop
            function openCropModal() {
                cropImage.src = previewImage.src;
                cropModal.classList.remove('hidden');
                
                // Inisialisasi cropper dengan rasio 3:4
                if (cropper) {
                    cropper.destroy();
                }
                
                // Tunggu hingga gambar dimuat
                cropImage.onload = function() {
                    cropper = new Cropper(cropImage, {
                        aspectRatio: 3/4,
                        viewMode: 1,
                        autoCropArea: 0.8,
                        movable: true,
                        zoomable: true,
                        rotatable: false,
                        scalable: false,
                        minContainerWidth: 300,
                        minContainerHeight: 400,
                        ready: function() {
                            // Optimasi untuk mobile
                            if (window.innerWidth < 768) {
                                this.cropper.setCropBoxData({
                                    width: 250,
                                    height: 333
                                });
                            }
                        }
                    });
                };
            }
            
            // Event listener untuk menutup modal crop
            closeCropModal.addEventListener('click', closeCropModalFunc);
            cancelCrop.addEventListener('click', closeCropModalFunc);
            
            function closeCropModalFunc() {
                cropModal.classList.add('hidden');
                if (cropper) {
                    cropper.destroy();
                }
            }
            
            // Event listener untuk menyimpan crop
            saveCrop.addEventListener('click', function() {
                if (cropper) {
                    // Dapatkan data crop
                    const cropData = cropper.getData();
                    cropDataInput.value = JSON.stringify(cropData);
                    
                    // Dapatkan canvas dengan crop
                    const canvas = cropper.getCroppedCanvas({
                        width: 300,
                        height: 400
                    });
                    
                    // Konversi canvas ke blob
                    canvas.toBlob(function(blob) {
                        // Buat file baru dari blob
                        const fileName = currentImageFile.name;
                        const file = new File([blob], fileName, { type: 'image/jpeg' });
                        
                        // Buat data URL untuk preview
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            previewImage.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                        
                        // Ganti file di input
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        fotoInput.files = dt.files;
                        
                        // Tutup modal
                        closeCropModalFunc();
                    }, 'image/jpeg', 0.9);
                }
            });

            // Close modal ketika klik di luar konten modal
            cropModal.addEventListener('click', function(e) {
                if (e.target === cropModal) {
                    closeCropModalFunc();
                }
            });
        });
    </script>
</body>
</html>