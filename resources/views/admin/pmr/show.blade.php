<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran PMR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .photo-frame {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .photo-frame::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #ef4444);
            z-index: 10;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 12px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #ef4444);
            border-radius: 3px;
        }
        
        .info-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .modal-animation {
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen py-8">

    <div class="max-w-6xl mx-auto px-4">
        <!-- Header Section -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 card-hover">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center mb-2">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center mr-3">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800">Detail Pendaftaran PMR</h1>
                    </div>
                    <p class="text-gray-600 mt-2 ml-1">Informasi lengkap pendaftar Palang Merah Remaja</p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <!-- Preview PDF Button -->
                    <button id="previewPdfBtn" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-eye"></i>
                        <span>Preview PDF</span>
                    </button>
                    
                    <!-- Download PDF Button -->
                    <a href="{{ route('admin.pmr.pdf', $data->id) }}" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-5 py-3 rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-download"></i>
                        <span>Download PDF</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Photo & Quick Info -->
            <div class="lg:w-1/3">
                <!-- Photo Container -->
                <div class="bg-white p-6 rounded-2xl shadow-xl mb-6 card-hover">
                    <div class="photo-frame mb-4">
                        <div class="aspect-[3/4] overflow-hidden rounded-lg">
                            <img src="{{ asset('storage/' . $data->foto) }}" 
                                 class="w-full h-full object-cover" 
                                 alt="Foto Pendaftar">
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                            Foto (Rasio 3:4)
                        </p>
                        <span class="info-badge bg-blue-100 text-blue-800">
                            <i class="fas fa-portrait mr-1"></i> Portrait
                        </span>
                    </div>
                </div>
                
                <!-- Quick Info Card -->
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-6 rounded-2xl shadow-xl card-hover">
                    <h3 class="font-semibold text-lg mb-4 flex items-center">
                        <i class="fas fa-id-card mr-2"></i>
                        Info Singkat
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center pb-2 border-b border-indigo-400">
                            <span class="text-indigo-100">Status</span>
                            <span class="font-medium">Pendaftar Baru</span>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b border-indigo-400">
                            <span class="text-indigo-100">Kelas</span>
                            <span class="font-medium">{{ $data->kelas }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-indigo-100">Bergabung</span>
                            <span class="font-medium">{{ date('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Information Cards -->
            <div class="lg:w-2/3">
                <!-- 1. Informasi Pribadi Card -->
                <div class="bg-white p-6 rounded-2xl shadow-xl mb-6 card-hover">
                    <h3 class="font-semibold text-xl text-gray-800 mb-5 section-title flex items-center">
                        <i class="fas fa-user-circle mr-3 text-blue-500"></i>
                        Informasi Pribadi
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">Nama Lengkap</p>
                            <p class="text-gray-800 font-medium">{{ $data->nama_lengkap }}</p>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">Nama Panggilan</p>
                            <p class="text-gray-800 font-medium">{{ $data->nama_panggilan }}</p>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">TTL</p>
                            <p class="text-gray-800 font-medium">{{ $data->ttl }}</p>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">Jenis Kelamin</p>
                            <p class="text-gray-800 font-medium">{{ $data->jenis_kelamin }}</p>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">Agama</p>
                            <p class="text-gray-800 font-medium">{{ $data->agama }}</p>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">Kelas</p>
                            <p class="text-gray-800 font-medium">{{ $data->kelas }}</p>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">No. HP</p>
                            <p class="text-gray-800 font-medium">{{ $data->no_hp }}</p>
                        </div>
                        
                        <div class="md:col-span-2 bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium mb-1">Alamat</p>
                            <p class="text-gray-800 font-medium">{{ $data->alamat }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- 2. Alasan Bergabung Card -->
                <div class="bg-white p-6 rounded-2xl shadow-xl mb-6 card-hover">
                    <h3 class="font-semibold text-xl text-gray-800 mb-5 section-title flex items-center">
                        <i class="fas fa-comment-dots mr-3 text-amber-500"></i>
                        Alasan Bergabung
                    </h3>
                    
                    <div class="bg-amber-50 p-5 rounded-xl border border-amber-200">
                        <div class="flex items-start">
                            <i class="fas fa-quote-left text-amber-400 text-xl mr-3 mt-1"></i>
                            <p class="text-gray-800 italic text-lg">"{{ $data->alasan }}"</p>
                        </div>
                    </div>
                </div>
                
                <!-- 3. Data Orang Tua Card -->
                <div class="bg-white p-6 rounded-2xl shadow-xl card-hover">
                    <h3 class="font-semibold text-xl text-gray-800 mb-5 section-title flex items-center">
                        <i class="fas fa-users mr-3 text-green-500"></i>
                        Informasi Orang Tua
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="bg-green-50 p-4 rounded-xl border border-green-100">
                            <p class="text-sm text-green-700 font-medium mb-1">Nama Ayah</p>
                            <p class="text-gray-800 font-medium">{{ $data->nama_ayah }}</p>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-xl border border-green-100">
                            <p class="text-sm text-green-700 font-medium mb-1">Nama Ibu</p>
                            <p class="text-gray-800 font-medium">{{ $data->nama_ibu }}</p>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-xl border border-green-100">
                            <p class="text-sm text-green-700 font-medium mb-1">No. HP Orang Tua</p>
                            <p class="text-gray-800 font-medium">{{ $data->no_hp_ortu }}</p>
                        </div>
                        
                        <div class="md:col-span-2 bg-green-50 p-4 rounded-xl border border-green-100">
                            <p class="text-sm text-green-700 font-medium mb-1">Alamat Orang Tua</p>
                            <p class="text-gray-800 font-medium">{{ $data->alamat_ortu }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Preview Modal -->
    <div id="pdfPreviewModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden p-4">
        <div class="bg-white rounded-2xl w-full max-w-5xl h-5/6 flex flex-col modal-animation">
            <div class="flex justify-between items-center p-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-2xl">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-file-pdf mr-2 text-red-500"></i>
                    Preview Dokumen Pendaftaran
                </h3>
                <button id="closePreview" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="flex-1 p-4 overflow-auto bg-gray-100">
                <iframe id="pdfFrame" src="{{ route('admin.pmr.pdf', $data->id) }}" class="w-full h-full rounded-lg" frameborder="0"></iframe>
            </div>
            <div class="p-4 border-t bg-white rounded-b-2xl flex justify-end">
                <a href="{{ route('admin.pmr.pdf', $data->id) }}" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-5 py-2.5 rounded-lg hover:from-red-600 hover:to-red-700 transition-all flex items-center justify-center gap-2 shadow-md">
                    <i class="fas fa-download"></i>
                    <span>Download PDF</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // PDF Preview functionality
        document.getElementById('previewPdfBtn').addEventListener('click', function() {
            document.getElementById('pdfPreviewModal').classList.remove('hidden');
        });

        document.getElementById('closePreview').addEventListener('click', function() {
            document.getElementById('pdfPreviewModal').classList.add('hidden');
        });

        // Close modal when clicking outside the content
        document.getElementById('pdfPreviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });

        // Add animation to cards on page load
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>

</body>
</html>