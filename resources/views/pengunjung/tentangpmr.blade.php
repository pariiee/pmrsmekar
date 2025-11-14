<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Palang Merah Remaja (PMR)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --merah-pmi: #d52b1e;
            --merah-gelap: #b32015;
            --putih: #ffffff;
            --abu-muda: #f8fafc;
            --abu-tua: #1e293b;
            --shadow: 0 10px 40px rgba(213, 43, 30, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: var(--abu-tua);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section {
            background: var(--putih);
            border-radius: 24px;
            padding: 3rem;
            margin-bottom: 3rem;
            box-shadow: var(--shadow);
            animation: fadeIn 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--merah-pmi) 0%, var(--merah-gelap) 100%);
        }

        .section-title {
            color: var(--merah-pmi);
            margin-bottom: 2rem;
            font-size: 2rem;
            font-weight: 800;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--merah-pmi) 0%, transparent 100%);
            border-radius: 2px;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid transparent;
            position: relative;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 16px 40px rgba(213, 43, 30, 0.2);
            border-color: var(--merah-pmi);
        }

        .card-header {
            background: linear-gradient(135deg, var(--merah-pmi) 0%, var(--merah-gelap) 100%);
            color: var(--putih);
            padding: 1.5rem;
            text-align: center;
            position: relative;
        }

        .card-header h3 {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .card-body {
            padding: 2rem;
        }

        .card-body p {
            margin-bottom: 1rem;
            color: #475569;
            line-height: 1.8;
        }

        .card-body strong {
            color: var(--merah-pmi);
            font-weight: 700;
        }

        .tingkatan-mula {border-left: 6px solid #4ade80;}
        .tingkatan-mula .card-header {background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);}
        .tingkatan-madya {border-left: 6px solid #38bdf8;}
        .tingkatan-madya .card-header {background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);}
        .tingkatan-wira {border-left: 6px solid #fbbf24;}
        .tingkatan-wira .card-header {background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);}

        .styled-list {
            list-style-type: none;
            padding-left: 0;
            display: grid;
            gap: 1rem;
        }

        .styled-list li {
            padding: 1.5rem 3rem;
            background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
            border-radius: 12px;
            border-left: 4px solid var(--merah-pmi);
            transition: all 0.3s;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .styled-list li:hover {
            transform: translateX(10px);
            box-shadow: 0 4px 16px rgba(213, 43, 30, 0.15);
        }

        .styled-list li:before {
            content: "✓";
            color: var(--merah-pmi);
            font-weight: 900;
            font-size: 1.5rem;
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .scroll-reveal {opacity: 0; transform: translateY(30px); transition: all 0.6s ease-out;}
        .scroll-reveal.active {opacity: 1; transform: translateY(0);}
        
        /* Styles untuk hero banner */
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
        
        .hero-banner {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            border-radius: 0 0 80px 80px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <x-navbar />

    <!-- Hero Banner -->
    <!-- Ganti bagian dalam <section class="hero-banner"> -->
<section class="hero-banner">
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

        <!-- Teks Tengah (font diperkecil) -->
        <div class="relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-wider" 
                style="text-shadow: 3px 3px 6px rgba(220,38,38,0.3), 0 0 10px rgba(255,255,255,0.4);">
                TENTANG PMR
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
            <h2 class="text-xl md:text-2xl font-bold text-red-600 mb-3">Apa Sih Itu PMR 🤔</h2>
            <p class="text-base md:text-lg leading-relaxed">
                Pernah nggak ngerasa seru bantu orang tanpa pamrih? 
                Kalo liat temen pingsan, kamu diem atau langsung kasih pertolongan pertama? 
                Bayangin deh... dunia bakal gimana kalo semua orang punya hati kayak anak PMR?
            </p>
        </div>
    </div>
</section>


    <!-- Main Content -->
    <div class="container">
        <section class="section scroll-reveal">
            <h2 class="section-title">Apa itu PMR?</h2>
            <p>Palang Merah Remaja (disingkat PMR) adalah wadah pembinaan dan pengembangan anggota remaja PMI, yang selanjutnya disebut PMR. Terdapat di PMI kota atau kabupaten di seluruh Indonesia, dengan anggota lebih dari 5 juta orang.</p>
            <p>Anggota PMR merupakan salah satu kekuatan PMI dalam melaksanakan kegiatan-kegiatan kemanusiaan dibidang kesehatan dan siaga bencana, mempromosikan prinsip-prinsip dasar gerakan palang merah dan bulan sabit merah internasional, serta mengembangkan kapasitas organisasi PMI.</p>
        </section>

        <section class="section scroll-reveal">
            <h2 class="section-title">Kebijakan PMI tentang Pembinaan Remaja</h2>
            <ul class="styled-list">
                <li>Remaja merupakan prioritas pembinaan, baik dalam keanggotaan maupun kegiatan kepalangmerahan.</li>
                <li>Remaja berperan penting dalam pengembangan kegiatan kepalangmerahan.</li>
                <li>Remaja berperan penting dalam perencanaan, pelaksanaan kegiatan dan proses pengambilan keputusan untuk kegiatan PMI.</li>
                <li>Remaja adalah kader relawan.</li>
                <li>Remaja calon pemimpin PMI pada masa depan.</li>
            </ul>
        </section>

        <section class="section scroll-reveal">
            <h2 class="section-title">Karakteristik PMR</h2>
            <div class="card-container">
                <div class="card"><div class="card-header"><h3>Bersih & Sehat</h3></div><div class="card-body"><p>Menjaga kebersihan diri dan lingkungan serta menerapkan pola hidup sehat.</p></div></div>
                <div class="card"><div class="card-header"><h3>Kepemimpinan & Kerja Sama</h3></div><div class="card-body"><p>Mengembangkan jiwa kepemimpinan dan kemampuan bekerja dalam tim.</p></div></div>
                <div class="card"><div class="card-header"><h3>Peduli & Bersahabat</h3></div><div class="card-body"><p>Memiliki rasa empati terhadap sesama dan membangun hubungan persahabatan.</p></div></div>
                <div class="card"><div class="card-header"><h3>Kreatif & Ceria</h3></div><div class="card-body"><p>Mengembangkan kreativitas dalam berkarya dan selalu ceria dalam beraktivitas.</p></div></div>
            </div>
        </section>

        <section class="section scroll-reveal">
            <h2 class="section-title">Tingkatan PMR</h2>
            <div class="card-container">
                <div class="card tingkatan-mula">
                    <div class="card-header"><h3>PMR Mula</h3></div>
                    <div class="card-body">
                        <p>Tingkatan setara pelajar Sekolah Dasar (10-12 tahun)</p>
                        <p><strong>Warna slayer:</strong> Hijau muda</p>
                        <p><strong>Fungsi:</strong> Peer leadership - menjadi contoh/model ketrampilan hidup sehat bagi teman sebaya</p>
                    </div>
                </div>
                <div class="card tingkatan-madya">
                    <div class="card-header"><h3>PMR Madya</h3></div>
                    <div class="card-body">
                        <p>Tingkatan setara pelajar Sekolah Menengah Pertama (12-15 tahun)</p>
                        <p><strong>Warna slayer:</strong> Biru langit</p>
                        <p><strong>Fungsi:</strong> Peer support - memberikan dukungan, bantuan, semangat kepada teman sebaya</p>
                    </div>
                </div>
                <div class="card tingkatan-wira">
                    <div class="card-header"><h3>PMR Wira</h3></div>
                    <div class="card-body">
                        <p>Tingkatan setara pelajar Sekolah Menengah Atas (15-17 tahun)</p>
                        <p><strong>Warna slayer:</strong> Kuning cerah</p>
                        <p><strong>Fungsi:</strong> Peer educator - pendidik sebaya keterampilan hidup sehat</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section scroll-reveal">
            <h2 class="section-title">Tri Bhakti PMR</h2>
            <div class="card-container">
                <div class="card"><div class="card-header"><h3>1. Meningkatkan Keterampilan Hidup Sehat</h3></div><div class="card-body"><p>Mengembangkan kemampuan diri dalam menerapkan pola hidup sehat dan menyebarkannya kepada masyarakat.</p></div></div>
                <div class="card"><div class="card-header"><h3>2. Berkarya dan Berbakti di Masyarakat</h3></div><div class="card-body"><p>Melakukan berbagai kegiatan sosial dan kemanusiaan untuk membantu masyarakat yang membutuhkan.</p></div></div>
                <div class="card"><div class="card-header"><h3>3. Mempererat Persahabatan Nasional dan Internasional</h3></div><div class="card-body"><p>Membangun jaringan dan kerja sama dengan organisasi kepemudaan baik di dalam maupun luar negeri.</p></div></div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <x-footer />

    <script>
        const observer = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('active')});
        },{threshold:0.1,rootMargin:'0px 0px -100px 0px'});
        document.querySelectorAll('.scroll-reveal').forEach(el=>observer.observe(el));
    </script>
</body>
</html>