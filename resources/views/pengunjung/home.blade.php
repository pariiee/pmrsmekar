<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMR WIRA SMKN 1 DUKUHTURI - Beranda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pmr: {
                            red: '#EF4444',
                            white: '#FFFFFF',
                            light: '#F8F9FA',
                            cream: '#FFF9F5',
                            soft: '#FEF7F7',
                            darkBg: '#1A1A2E'
                        }
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'bounce-slow': 'bounce 2s infinite',
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
        
        * { 
            scroll-behavior: smooth;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #FFF9F5;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(239, 68, 68, 0.1);
        }

        .gradient-text {
            color: #EF4444;
        }

        .btn-gradient {
            background-color: #EF4444;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-gradient:hover {
            background-color: #DC2626;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        .btn-outline-glow {
            border: 2px solid #EF4444;
            color: #EF4444;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-glow:hover {
            background-color: #EF4444;
            color: white;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
        }

        .card-hover {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .wave-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .wave-bg svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 80px;
        }

        .animate-in {
            opacity: 0;
            transform: translateY(30px);
            animation: slideIn 0.8s ease forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }

        .bg-pmr-cream {
            background-color: #FFF9F5;
        }

        .bg-pmr-soft {
            background-color: #FEF7F7;
        }

        .text-pmr-gray {
            color: #6B7280;
        }

        .section-pattern {
            position: relative;
            overflow: hidden;
        }

        .section-pattern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ef4444' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
            z-index: 0;
        }

        .floating-element {
            animation: floating 8s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .leader-card {
            transition: all 0.4s ease;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            opacity: 0;
            transform: translateY(100px);
        }

        .leader-card.animate-balloon {
            animation: balloonRise 1s ease-out forwards;
        }

        @keyframes balloonRise {
            0% {
                opacity: 0;
                transform: translateY(100px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .leader-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(239, 68, 68, 0.2);
        }

        .leader-year {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #EF4444;
            color: white;
            padding: 8px 16px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 0.9rem;
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
            z-index: 2;
        }

        .leader-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .leader-card:hover .leader-image {
            transform: scale(1.05);
        }

        .leader-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: rgba(0,0,0,0.8);
            padding: 20px;
            color: white;
            transform: translateY(10px);
            opacity: 0;
            transition: all 0.4s ease;
        }

        .leader-card:hover .leader-overlay {
            transform: translateY(0);
            opacity: 1;
        }

        .leader-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .badge-ketua {
            background: #EF4444;
            color: white;
        }

        .badge-wakil {
            background: white;
            color: #EF4444;
        }

        .red-white-theme {
            background-color: #FFFFFF;
        }

        .red-white-header {
            background-color: #FFFFFF;
            color: #EF4444;
        }

        .red-white-card {
            background: white;
            border: 1px solid #FEF7F7;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.1);
        }

        .red-white-text {
            color: #EF4444;
        }

        .red-white-bg {
            background-color: #FFFFFF;
        }

        .red-white-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23EF4444' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        /* Visi Misi Styles */
        .visi-misi-card {
            border-radius: 28px;
            padding: 30px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(209, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(2px);
            border: 1px solid #ffcccc;
            display: flex;
            flex-direction: column;
            background: white;
            transition: all 0.3s ease;
        }

        .visi-misi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(209, 0, 0, 0.12);
        }

        .visi-misi-card h3 {
            margin: 0 0 12px 0;
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            color: #EF4444;
            text-transform: uppercase;
        }

        .visi-misi-card .content {
            font-size: 15px;
            line-height: 1.6;
            color: #660000;
            flex-grow: 1;
            text-align: justify;
        }

        .program-card {
            border-radius: 28px;
            padding: 28px;
            min-height: 220px;
            box-shadow: 0 14px 40px rgba(209, 0, 0, 0.08);
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            border: 1px solid #ffcccc;
            transition: all 0.3s ease;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(209, 0, 0, 0.12);
        }

        .program-card h3 {
            margin: 6px 0 12px;
            font-size: 26px;
            text-transform: uppercase;
            font-weight: 700;
            color: #EF4444;
            letter-spacing: 1px;
        }

        .program-list {
            width: 100%;
            max-width: 820px;
            padding: 6px 12px;
        }

        .program-item {
            margin: 12px 0;
            font-weight: 600;
            font-size: 15px;
            color: #330000;
            padding: 8px 12px;
            border-left: 3px solid #EF4444;
            background-color: rgba(255, 204, 204, 0.1);
            border-radius: 0 8px 8px 0;
            transition: all 0.3s ease;
        }

        .program-item:hover {
            background-color: rgba(255, 204, 204, 0.2);
            transform: translateX(5px);
        }

        .program-item strong {
            color: #EF4444;
        }

        .program-item small {
            display: block;
            font-weight: 400;
            font-size: 14px;
            color: #660000;
            margin-top: 4px;
        }

        /* Timeline Styles */
        .timeline-img {
            transition: all 0.3s ease;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .timeline-img:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .timeline-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #EF4444;
            z-index: 10;
            box-shadow: 0 0 0 4px white, 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .timeline-line {
            background-color: #EF4444;
        }
        
        .timeline-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #EF4444;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* Statistics Styles */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(239, 68, 68, 0.1);
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #EF4444;
            margin-bottom: 8px;
        }

        /* Testimonial Styles */
        .testimonial-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(239, 68, 68, 0.1);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Loading Animation */
        .loading-dots {
            display: inline-block;
            position: relative;
            width: 80px;
            height: 80px;
        }
        .loading-dots div {
            position: absolute;
            top: 33px;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #EF4444;
            animation-timing-function: cubic-bezier(0, 1, 1, 0);
        }
        .loading-dots div:nth-child(1) {
            left: 8px;
            animation: loading-dots1 0.6s infinite;
        }
        .loading-dots div:nth-child(2) {
            left: 8px;
            animation: loading-dots2 0.6s infinite;
        }
        .loading-dots div:nth-child(3) {
            left: 32px;
            animation: loading-dots2 0.6s infinite;
        }
        .loading-dots div:nth-child(4) {
            left: 56px;
            animation: loading-dots3 0.6s infinite;
        }
        @keyframes loading-dots1 {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }
        @keyframes loading-dots3 {
            0% { transform: scale(1); }
            100% { transform: scale(0); }
        }
        @keyframes loading-dots2 {
            0% { transform: translate(0, 0); }
            100% { transform: translate(24px, 0); }
        }

        /* New Card Styles for Kegiatan Section */
        .kegiatan-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .kegiatan-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-container:hover .image-overlay {
            opacity: 1;
        }

        .badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 10;
        }

        /* Updated badge styles for new categories */
        .badge-prestasi {
            background: linear-gradient(to right, #3b82f6, #1d4ed8);
            color: white;
        }

        .badge-event {
            background: linear-gradient(to right, #10b981, #059669);
            color: white;
        }

        .badge-rutin {
            background: linear-gradient(to right, #f59e0b, #d97706);
            color: white;
        }

        .badge-dokumentasi {
            background: linear-gradient(to right, #8b5cf6, #7c3aed);
            color: white;
        }

        /* Card background colors based on category */
        .card-prestasi {
            border-left: 4px solid #3b82f6;
        }

        .card-event {
            border-left: 4px solid #10b981;
        }

        .card-rutin {
            border-left: 4px solid #f59e0b;
        }

        .card-dokumentasi {
            border-left: 4px solid #8b5cf6;
        }

        /* Button colors based on category */
        .btn-prestasi {
            background: linear-gradient(to right, #3b82f6, #1d4ed8);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-prestasi:hover {
            background: linear-gradient(to right, #2563eb, #1e40af);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
        }

        .btn-event {
            background: linear-gradient(to right, #10b981, #059669);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-event:hover {
            background: linear-gradient(to right, #059669, #047857);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-rutin {
            background: linear-gradient(to right, #f59e0b, #d97706);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-rutin:hover {
            background: linear-gradient(to right, #d97706, #b45309);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }

        .btn-dokumentasi {
            background: linear-gradient(to right, #8b5cf6, #7c3aed);
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
        }

        .btn-dokumentasi:hover {
            background: linear-gradient(to right, #7c3aed, #6d28d9);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }
    </style>
</head>
<body class="min-h-screen font-poppins red-white-theme">
   <!-- Navbar -->
     <x-navbar />
   <!-- Hero Section -->
   <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden section-pattern red-white-theme" style="padding-top: 80px;">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 alt="PMR Hero" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-white/90"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-pmr-red/10 rounded-full floating-element"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-pmr-red/20 rounded-full floating-element" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/3 right-1/4 w-12 h-12 bg-white/30 rounded-full floating-element" style="animation-delay: 2s;"></div>
        
        <div class="container mx-auto px-4 relative z-10 text-center red-white-text">
            <div class="max-w-5xl mx-auto">
                <div class="animate-in">
                    <div class="inline-flex items-center gap-2 mb-6 px-6 py-3 bg-white/80 backdrop-blur-md rounded-full border border-pmr-red/30 shadow-sm">
                        <i class="fas fa-heartbeat text-pmr-red animate-pulse"></i>
                        <span class="text-sm font-semibold text-pmr-red">Palang Merah Remaja</span>
                    </div>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight animate-in stagger-1">
                    <span class="text-pmr-red">PMR</span> <span class="text-gray-800">WIRA</span><br/>
                    <span class="text-gray-700 text-4xl md:text-6xl">SMKN 1 DUKUHTURI</span>
                </h1>

                <p class="text-xl md:text-2xl mb-12 max-w-3xl mx-auto text-gray-600 font-light animate-in stagger-2 leading-relaxed">
                    Membangun Generasi Peduli dan Berbakti untuk Kemanusiaan melalui Aksi Nyata
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-in stagger-3">
                    <button onclick="window.location.href='/pendaftaran-pmr'" 
                            class="btn-gradient px-8 py-4 rounded-full font-bold text-lg flex items-center justify-center gap-3 group">
                        <span class="relative z-10">Daftar Sekarang</span>
                        <i class="fas fa-arrow-right relative z-10 group-hover:translate-x-1 transition-transform"></i>
                    </button>

                    <button onclick="window.location.href='#kegiatan'"
                            class="btn-outline-glow px-8 py-4 rounded-full font-bold text-lg flex items-center justify-center gap-3">
                        <span class="relative z-10">Lihat Kegiatan</span>
                        <i class="fas fa-images relative z-10"></i>
                    </button>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 max-w-3xl mx-auto animate-in stagger-4">
                    <div class="stat-card">
                        <div class="stat-number">150+</div>
                        <p class="text-pmr-gray text-sm">Anggota Aktif</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">25+</div>
                        <p class="text-pmr-gray text-sm">Kegiatan/Tahun</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">10+</div>
                        <p class="text-pmr-gray text-sm">Penghargaan</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">5+</div>
                        <p class="text-pmr-gray text-sm">Tahun Berdiri</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="wave-bg">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" 
                      fill="#ffffff"></path>
            </svg>
        </div>
   </section>

   <!-- About Section -->
   <section id="about" class="py-20 bg-white section-pattern red-white-pattern">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center animate-in">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-pmr-red rounded-full text-sm font-bold mb-6 shadow-sm">
                    <i class="fas fa-info-circle"></i>
                    TENTANG KAMI
                </span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-8">
                    PMR <span class="gradient-text">WIRA</span>
                </h2>
                <p class="text-lg text-pmr-gray leading-relaxed mb-12">
                    PMR WIRA SMKN 1 DUKUHTURI adalah organisasi kepalangmerahan yang menjadi wadah pembinaan dan pengembangan remaja. 
                    Kami bertujuan membangun karakter generasi muda yang peduli, berbakti, dan siap membantu sesama sesuai dengan 
                    prinsip-prinsip Gerakan Palang Merah dan Bulan Sabit Merah Internasional.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                    <div class="red-white-card rounded-2xl p-6 text-center card-hover">
                        <div class="w-16 h-16 bg-pmr-red rounded-2xl flex items-center justify-center text-white shadow-lg mx-auto mb-4">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Komunitas Solid</h3>
                        <p class="text-pmr-gray">Bergabung dengan komunitas yang peduli terhadap sesama</p>
                    </div>
                    
                    <div class="red-white-card rounded-2xl p-6 text-center card-hover">
                        <div class="w-16 h-16 bg-pmr-red rounded-2xl flex items-center justify-center text-white shadow-lg mx-auto mb-4">
                            <i class="fas fa-hand-holding-heart text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Aksi Kemanusiaan</h3>
                        <p class="text-pmr-gray">Terlibat dalam aksi nyata untuk membantu masyarakat</p>
                    </div>
                    
                    <div class="red-white-card rounded-2xl p-6 text-center card-hover">
                        <div class="w-16 h-16 bg-pmr-red rounded-2xl flex items-center justify-center text-white shadow-lg mx-auto mb-4">
                            <i class="fas fa-graduation-cap text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Pengembangan Diri</h3>
                        <p class="text-pmr-gray">Tingkatkan kemampuan dan jiwa kepemimpinan</p>
                    </div>
                </div>
            </div>
        </div>
   </section>

   <!-- Visi Misi Section -->
   <section id="visi-misi" class="py-20 relative overflow-hidden bg-white section-pattern red-white-pattern">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12 animate-in">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-pmr-red rounded-full text-sm font-bold mb-4">
                        <i class="fas fa-bullseye"></i>
                        VISI & MISI
                    </span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                        Arah & <span class="gradient-text">Tujuan</span>
                    </h2>
                    <p class="text-pmr-gray text-lg max-w-2xl mx-auto">
                        Pedoman dan komitmen kami dalam membangun organisasi yang berkualitas
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <!-- Visi -->
                    <article class="visi-misi-card animate-in" aria-label="Visi">
                        <h3>VISI</h3>
                        <div class="content">
                            Mewujudkan PMR Wira SMK N 1 Dukuhturi yang berkualitas di bidang keterampilan hidup sehat dan menerapkan pola pikir kreatif, inovatif, dan mengikuti perkembangan zaman, serta membentuk anggota yang berintegritas, disiplin, dan menjaga benang komunikasi yang baik antar anggota.
                        </div>
                    </article>

                    <!-- Misi -->
                    <article class="visi-misi-card animate-in stagger-1" aria-label="Misi">
                        <h3>MISI</h3>
                        <div class="content">
                            <ol style="padding-left:18px; margin:0;">
                                <li>Meningkatkan komunikasi dan menjauhi sikap sekteraritas antar anggota.</li>
                                <li>Meningkatkan wawasan pengetahuan kepalangmerahan.</li>
                                <li>Menjadikan PMR yang eksis dan berprestasi.</li>
                                <li>Mengadakan kegiatan yang meningkatkan jiwa kemanusiaan.</li>
                            </ol>
                        </div>
                    </article>
                </div>

                <!-- Program Kerja -->
                <section class="program-card animate-in stagger-2" aria-label="Program Kerja">
                    <h3>PROGRAM KERJA</h3>
                    <div class="program-list">
                        <div class="program-item">1. <strong>GELAGBES</strong>
                            <small>(Gerakan Latihan Gabungan bersama sekolah lain)</small>
                        </div>
                        <div class="program-item">2. <strong>GEBERLINGS</strong>
                            <small>(Gerakan Bersih-bersih Lingkungan Sekitar)</small>
                        </div>
                        <div class="program-item">3. <strong>GEBERBUR</strong>
                            <small>(Gerakan Berbagi Bulan Ramadhan)</small>
                        </div>
                        <div class="program-item">4. <strong>GKPP</strong>
                            <small>(Gerakan Ketrampilan Pertolongan Pertama)</small>
                        </div>
                    </div>
                </section>
            </div>
        </div>
   </section>

   <!-- Kegiatan Section -->
   <section id="kegiatan" class="py-20 bg-white section-pattern red-white-pattern">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-16 animate-in">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-pmr-red rounded-full text-sm font-bold mb-4">
                    <i class="fas fa-tasks"></i>
                    GALERI TERBARU
                </span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                    Kegiatan <span class="gradient-text">Terbaru</span>
                </h2>
                <p class="text-pmr-gray text-lg max-w-2xl mx-auto">
                    Dokumentasi kegiatan terbaru PMR WIRA SMKN 1 DUKUHTURI
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @forelse($galeri as $item)
                <div class="relative flex w-full flex-col rounded-xl bg-gradient-to-br from-white to-gray-50 bg-clip-border text-gray-700 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 kegiatan-card animate-in card-{{ $item->category }}">
                    <div class="relative mx-4 -mt-6 h-40 overflow-hidden rounded-xl bg-clip-border shadow-lg group image-container">
                        <div class="badge badge-{{ $item->category }}">
                            <i class="fas 
                                @if($item->category == 'prestasi') fa-trophy 
                                @elseif($item->category == 'event') fa-calendar-alt 
                                @elseif($item->category == 'rutin') fa-redo-alt 
                                @else fa-camera 
                                @endif mr-1"></i> 
                            {{ strtoupper($item->category) }}
                        </div>
                        <img src="{{ $item->imageUrl() }}" 
                             alt="{{ $item->title }}" 
                             class="w-full h-full object-cover">
                        
                    </div>
                    <div class="p-6">
                        <h5 class="mb-2 block font-sans text-xl font-semibold leading-snug tracking-normal text-gray-900 antialiased group-hover:text-blue-600 transition-colors duration-300">
                            {{ $item->title }}
                        </h5>
                        <p class="block font-sans text-base font-light leading-relaxed text-gray-700 antialiased">
                            {{ $item->short_desc }}
                        </p>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('galeri.show', $item->id) }}" class="group relative w-full inline-flex items-center justify-center px-6 py-3 font-bold text-white rounded-lg btn-{{ $item->category }} shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                            <span class="relative flex items-center gap-2">
                                Detail
                                <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" class="w-5 h-5 transform transition-transform group-hover:translate-x-1">
                                    <path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
                @empty
               
                @endforelse
            </div>
            
            <div class="text-center mt-12 animate-in stagger-3">
                <a href="/galeri" class="btn-outline-glow px-8 py-4 rounded-full font-bold text-lg inline-block">
                    Lihat Semua Galeri
                </a>
            </div>
        </div>
   </section>

   <!-- Ketua & Wakil PMR Section -->
   <section id="ketua-pmr" class="py-20 relative bg-white section-pattern red-white-pattern">
        <div class="max-w-4xl mx-auto px-4 relative z-10">
            <div class="text-center mb-16 animate-in">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-pmr-red rounded-full text-sm font-bold mb-4">
                    <i class="fas fa-users"></i>
                    KEPENGURUSAN
                </span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                    Pemimpin dari <span class="gradient-text">Masa ke Masa</span>
                </h2>
                <p class="text-pmr-gray text-lg max-w-2xl mx-auto">
                    Perjalanan kepemimpinan yang membentuk sejarah PMR WIRA SMKN 1 DUKUHTURI
                </p>
            </div>
            
            <!-- Timeline Container -->
            <div class="relative">
                <!-- Garis Tengah -->
                <div class="timeline-line absolute left-1/2 transform -translate-x-1/2 h-full w-1.5 rounded-full"></div>

                <!-- Timeline Items -->
                <div class="space-y-20">
                    
                    <!-- ITEM 1 -->
                    <div class="flex flex-col items-center relative">
                        <!-- Dot -->
                        <div class="timeline-dot absolute left-1/2 transform -translate-x-1/2"></div>
                        
                        <div class="mb-6 z-20">
    <img src="{{ asset('images/ketua2025.jpg') }}" 
         alt="Ketua 2025" 
         class="timeline-img rounded-full w-32 h-32 md:w-40 md:h-40 object-cover">
</div>

                        <!-- Card -->
                        <div class="w-full md:w-1/3">
                            <div class="timeline-content p-4 text-center">
                                <h3 class="font-bold text-xl text-gray-800 mb-2">2025</h3>
                                <p class="font-semibold text-lg text-pmr-red">DINDA & RAYIS</p>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 2 -->
                    <div class="flex flex-col items-center relative">
                        <!-- Dot -->
                        <div class="timeline-dot absolute left-1/2 transform -translate-x-1/2"></div>
                       <div class="mb-6 z-20">
    <img src="{{ asset('images/ketua2024.jpg') }}" 
         alt="Ketua 2024" 
         class="timeline-img rounded-full w-32 h-32 md:w-40 md:h-40 object-cover">
</div>

                        
                        <!-- Card -->
                        <div class="w-full md:w-1/3">
                            <div class="timeline-content p-4 text-center">
                                <h3 class="font-bold text-xl text-gray-800 mb-2">2024</h3>
                                <p class="font-semibold text-lg text-pmr-red">HANNA & NANDA</p>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 3 -->
                    <div class="flex flex-col items-center relative">
                        <!-- Dot -->
                        <div class="timeline-dot absolute left-1/2 transform -translate-x-1/2"></div>
                        
                        <!-- Foto -->
                      <div class="mb-6 z-20">
    <img src="{{ asset('images/ketua2023.jpg') }}" 
         alt="Ketua 2023" 
         class="timeline-img rounded-full w-32 h-32 md:w-40 md:h-40 object-cover">
</div>

                        
                        <!-- Card -->
                        <div class="w-full md:w-1/3">
                            <div class="timeline-content p-4 text-center">
                                <h3 class="font-bold text-xl text-gray-800 mb-2">2023</h3>
                                <p class="font-semibold text-lg text-pmr-red"> ZARA & DILA</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <!-- Tombol Lihat Pengurus Lainnya -->
           <div class="text-center mt-16 animate-in">
    <a href="/pengurus">
        <button class="btn-gradient px-8 py-4 rounded-full font-bold text-lg">
            Lihat Pengurus Lainnya
        </button>
    </a>
</div>

        </div>
   </section>

   <!-- Testimonial Section -->
   <section id="testimonial" class="py-20 bg-white section-pattern red-white-pattern">
        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="text-center mb-16 animate-in">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-pmr-red rounded-full text-sm font-bold mb-4">
                    <i class="fas fa-comment-alt"></i>
                    TESTIMONI
                </span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                    Kata <span class="gradient-text">Mereka</span>
                </h2>
                <p class="text-pmr-gray text-lg max-w-2xl mx-auto">
                    Pengalaman dan kesan anggota PMR WIRA SMKN 1 DUKUHTURI
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="testimonial-card animate-in">
                    <div class="flex items-center mb-4">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                             alt="Testimoni 1" 
                             class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Siti Nurhaliza</h4>
                            <p class="text-sm text-pmr-gray">Anggota PMR 2023</p>
                        </div>
                    </div>
                    <p class="text-pmr-gray">
                        "PMR memberikan pengalaman berharga dalam membantu sesama dan mengembangkan kemampuan leadership saya."
                    </p>
                </div>

                <div class="testimonial-card animate-in stagger-1">
                    <div class="flex items-center mb-4">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                             alt="Testimoni 2" 
                             class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Ahmad Rizki</h4>
                            <p class="text-sm text-pmr-gray">Ketua PMR 2024</p>
                        </div>
                    </div>
                    <p class="text-pmr-gray">
                        "Organisasi ini mengajarkan nilai-nilai kemanusiaan dan kepedulian sosial yang sangat penting bagi generasi muda."
                    </p>
                </div>

                <div class="testimonial-card animate-in stagger-2">
                    <div class="flex items-center mb-4">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                             alt="Testimoni 3" 
                             class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Maya Sari</h4>
                            <p class="text-sm text-pmr-gray">Anggota PMR 2022</p>
                        </div>
                    </div>
                    <p class="text-pmr-gray">
                        "Bergabung dengan PMR membuka wawasan saya tentang pentingnya pertolongan pertama dan bantuan kemanusiaan."
                    </p>
                </div>
            </div>
        </div>
   </section>

   <!-- Footer -->
      <x-footer />

   <script>
        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMobileMenu = document.getElementById('close-mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.add('open');
        });

        closeMobileMenu.addEventListener('click', () => {
            mobileMenu.classList.remove('open');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
                mobileMenu.classList.remove('open');
            }
        });

        // Add scroll animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    
                    // Special animation for leader cards
                    if (entry.target.id === 'ketua-pmr') {
                        const leaderCards = document.querySelectorAll('.leader-card');
                        leaderCards.forEach((card, index) => {
                            setTimeout(() => {
                                card.classList.add('animate-balloon');
                            }, index * 300);
                        });
                    }
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card-hover, .animate-in, #ketua-pmr, .stat-card, .testimonial-card, .kegiatan-card').forEach(el => {
            observer.observe(el);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
                // Close mobile menu after clicking a link
                mobileMenu.classList.remove('open');
            });
        });

    
        // Counter animation for statistics
        const statNumbers = document.querySelectorAll('.stat-number');
        const observerStats = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumber = entry.target;
                    const target = parseInt(statNumber.textContent);
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            statNumber.textContent = target + '+';
                            clearInterval(timer);
                        } else {
                            statNumber.textContent = Math.floor(current) + '+';
                        }
                    }, 30);
                    observerStats.unobserve(statNumber);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(statNumber => {
            observerStats.observe(statNumber);
        });
   </script>
</body>
</html> 