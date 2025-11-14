<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi Pengurus PMR</title>
    <style>
        :root {
            --bg-main: #f8fafc;
            --bg-secondary: #e0f2fe;
            --text-primary: #0f172a;
            --text-muted: #475569;
            --line-color: #fd9393;
            --accent: #eb2525;
            --accent-soft: #fa6060;
            --card-bg: #ffffff;
            --card-border: #e2e8f0;
            --shadow: 0 18px 45px rgba(42, 15, 15, 0.16);
            --shadow-hover: 0 28px 65px rgba(42, 15, 15, 0.2);
            --pillar-width: clamp(56px, 9vw, 110px);
            --connector-gap: clamp(12px, 2.5vw, 32px);
            --gradient-primary: linear-gradient(135deg, #eb2525 0%, #fa6060 100%);
            --gradient-secondary: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", "Plus Jakarta Sans", system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--gradient-secondary);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Hero Banner Styles - DIPERLEBAR */
        .hero-banner {
            width: 100%;
            max-width: 1580px; /* Diperlebar dari 1080px */
            margin: 0 auto;
            border-radius: 0 0 80px 80px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .banner-white-red {
            position: relative;
            background: linear-gradient(135deg, #ffffff 0%, #ffeded 50%, #ffdada 100%);
            color: #dc2626;
            padding: 4rem 3rem; /* Padding diperlebar */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none" stroke="%23dc2626" stroke-width="0.5" opacity="0.1"/></svg>');
            background-size: 20px 20px;
        }

        .banner-white-red::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }

        .banner-decoration {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            animation: floating 3s ease-in-out infinite;
        }

        .banner-decoration.left {
            left: 5%;
        }

        .banner-decoration.right {
            right: 5%;
            animation-delay: 1.5s;
        }

        .banner-title {
            position: relative;
            z-index: 10;
            text-align: center;
            width: 100%; /* Memastikan judul memanfaatkan lebar penuh */
        }

        .banner-title h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            letter-spacing: 0.05em;
            margin: 0;
            text-shadow: 4px 4px 8px rgba(220,38,38,0.3), 0 0 20px rgba(255,255,255,0.5);
        }

        .banner-divider {
            height: 2px;
            width: 300px; /* Diperlebar dari 200px */
            background: linear-gradient(to right, transparent, #dc2626, transparent);
            margin: 1rem auto;
            opacity: 0.5;
        }

        .banner-subtitle {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            font-weight: 600;
            color: #991b1b;
            margin-top: 0.5rem;
            max-width: 600px; /* Diperlebar dari 500px */
        }

        .banner-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background-color: #dc2626;
            border-radius: 50%;
            opacity: 0.6;
            animation: pulse-red 2s infinite;
        }

        .banner-description {
            background: white;
            color: #4b5563;
            padding: 2.5rem 3rem; /* Padding diperlebar */
            text-align: center;
            border-top: 1px solid #f3f4f6;
        }

        .banner-description h2 {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: #dc2626;
            margin-bottom: 1rem;
        }

        .banner-description p {
            font-size: clamp(1rem, 2vw, 1.125rem);
            line-height: 1.6;
            max-width: 900px; /* Diperlebar dari 800px */
            margin: 0 auto;
        }

        @keyframes floating {
            0% { transform: translateY(-50%) translateY(0px); }
            50% { transform: translateY(-50%) translateY(-10px); }
            100% { transform: translateY(-50%) translateY(0px); }
        }

        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
        }

        /* Existing Organization Structure Styles */
        .org-layout {
            max-width: 1280px; /* Diperlebar dari 1080px */
            margin: 0 auto;
            padding: clamp(1.5rem, 3vw, 3.5rem) clamp(1.5rem, 4vw, 4rem) 4rem;
        }

        /* Desktop Timeline */
        .timeline {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: clamp(0.75rem, 2vw, 1.75rem);
            padding: clamp(0.5rem, 2vw, 1.5rem) 0;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: clamp(0.5rem, 1vw, 1.5rem);
            bottom: clamp(0.5rem, 1vw, 1.5rem);
            left: 50%;
            width: 3px;
            transform: translateX(-50%);
            background: var(--gradient-primary);
            border-radius: 999px;
            opacity: 0.85;
            box-shadow: 0 0 20px rgba(235, 37, 37, 0.2);
        }

        .org-row {
            display: grid;
            grid-template-columns:
                minmax(0, 1fr) minmax(var(--pillar-width), var(--pillar-width))
                minmax(0, 1fr);
            column-gap: var(--connector-gap);
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .org-row.center {
            grid-auto-rows: auto;
            row-gap: 0.75rem;
            padding-top: 0.25rem;
        }

        .card {
            width: min(360px, 100%); /* Diperlebar dari 320px */
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 1.25rem;
            padding: 1.5rem 1.5rem 1.75rem;
            box-shadow: var(--shadow);
            position: relative;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            opacity: 0;
            transform: translateY(24px);
            animation: fade-up 0.75s ease forwards;
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
        }

        .card.center {
            grid-column: 1 / 4;
            justify-self: center;
            text-align: center;
            width: min(480px, 100%); /* Diperlebar dari 420px */
        }

        .card.left,
        .card.right {
            text-align: left;
        }

        .card.left {
            grid-column: 1 / 2;
            justify-self: end;
            text-align: right;
        }

        .card.right {
            grid-column: 3 / 4;
            justify-self: start;
        }

        .card.left::after,
        .card.right::after {
            content: "";
            position: absolute;
            top: 50%;
            width: calc(var(--pillar-width) / 2 + var(--connector-gap));
            height: 2px;
            background: var(--gradient-primary);
            z-index: -1;
        }

        .card.left::after {
            right: calc(-1 * (var(--pillar-width) / 2 + var(--connector-gap)));
        }

        .card.right::after {
            left: calc(-1 * (var(--pillar-width) / 2 + var(--connector-gap)));
        }

        .marker {
            grid-column: 2 / 3;
            justify-self: center;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            position: relative;
            min-height: 28px;
            z-index: 2;
        }

        .marker::before,
        .marker::after {
            content: "";
            position: absolute;
            width: 2px;
            background: rgba(148, 163, 184, 0.5);
            left: 50%;
            transform: translateX(-50%);
        }

        .marker::before {
            top: -70%;
            bottom: 50%;
        }

        .marker::after {
            top: 50%;
            bottom: -70%;
        }

        .org-row:first-child .marker::before {
            display: none;
        }

        .org-row:last-child .marker::after {
            display: none;
        }

        .org-row.center .marker {
            grid-row: 2;
            margin-top: 0.5rem;
        }

        .dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--accent);
            border: 4px solid #fff;
            box-shadow: 0 0 0 4px rgba(235, 37, 37, 0.15);
            animation: pulse 2.6s ease-in-out infinite;
            position: relative;
            z-index: 3;
        }

        .org-placeholder {
            width: 100%;
            min-height: 24px;
            visibility: hidden;
        }

        .role {
            font-size: 0.9rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--accent);
            margin: 0 0 0.1rem;
            font-weight: 600;
        }

        .name {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.3;
        }

        /* Styling untuk foto profil - DIPERBAIKI agar di tengah */
        .profile-photo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 0 auto 0.75rem; /* Center alignment */
            display: block; /* Memastikan foto di tengah */
            transition: transform 0.3s ease;
        }

        .card:hover .profile-photo {
            transform: scale(1.05);
        }

        /* Styling khusus untuk pembina - DIPERBAIKI agar foto di tengah */
        .card.supervisor {
            width: min(520px, 100%); /* Diperlebar dari 480px */
            padding-top: 2rem;
            padding-bottom: 2rem;
            border: 2px solid rgba(235, 37, 37, 0.15);
            background: linear-gradient(135deg, #ffffff 0%, #fef2f2 100%);
            display: flex;
            flex-direction: column;
            align-items: center; /* Memastikan konten di tengah */
            text-align: center; /* Memastikan teks di tengah */
        }

        .card.supervisor .role {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .card.supervisor .name {
            font-size: 1.5rem;
        }

        /* Foto pembina yang lebih besar - DIPERBAIKI agar di tengah */
        .card.supervisor .profile-photo {
            width: 140px;
            height: 140px;
            border: 6px solid white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            margin-bottom: 1rem;
            display: block; /* Memastikan foto di tengah */
            margin-left: auto;
            margin-right: auto;
        }

        /* Styling untuk badge level */
        .level-badge {
            position: absolute;
            top: -10px;
            right: 20px;
            background: var(--gradient-primary);
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(235, 37, 37, 0.3);
        }

        .card.left .level-badge {
            right: auto;
            left: 20px;
        }

        .card.center .level-badge {
            right: 50%;
            transform: translateX(50%);
        }

        /* Mobile Timeline - Garis di tengah card */
        .mobile-timeline {
            display: none;
            position: relative;
            padding: 1rem 0;
        }

        .mobile-timeline::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            background: var(--gradient-primary);
            border-radius: 999px;
            opacity: 0.85;
            box-shadow: 0 0 20px rgba(235, 37, 37, 0.2);
        }

        .mobile-row {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1.5rem;
            position: relative;
            min-height: 120px;
        }

        .mobile-card {
            width: 90%;
            max-width: 360px; /* Diperlebar dari 320px */
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 1.25rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            position: relative;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            opacity: 0;
            transform: translateY(24px);
            animation: fade-up 0.75s ease forwards;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .mobile-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
        }

        .mobile-card.supervisor {
            width: 95%;
            max-width: 420px; /* Diperlebar dari 380px */
            border: 2px solid rgba(235, 37, 37, 0.15);
            background: linear-gradient(135deg, #ffffff 0%, #fef2f2 100%);
            display: flex;
            flex-direction: column;
            align-items: center; /* Memastikan konten di tengah */
        }

        .mobile-card.supervisor .role {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .mobile-card.supervisor .name {
            font-size: 1.5rem;
        }

        .mobile-card.supervisor .profile-photo {
            width: 100px;
            height: 100px;
            border: 6px solid white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            margin-bottom: 1rem;
            display: block; /* Memastikan foto di tengah */
            margin-left: auto;
            margin-right: auto;
        }

        .mobile-level-badge {
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--gradient-primary);
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(235, 37, 37, 0.3);
        }

        /* Garis penghubung antara card di mobile */
        .mobile-row::before {
            content: "";
            position: absolute;
            top: -1.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 1.5rem;
            background: var(--gradient-primary);
            z-index: 1;
        }

        .mobile-row:first-child::before {
            display: none;
        }

        /* Styling untuk tim TB */
        .tb-teams {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-top: 2rem;
            position: relative;
        }

        .tb-teams::before {
            content: "";
            position: absolute;
            top: -1rem;
            left: 50%;
            width: 90%;
            height: 2px;
            background: var(--gradient-primary);
            transform: translateX(-50%);
        }

        .tb-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 1.25rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            position: relative;
        }

        .tb-card::before {
            content: "";
            position: absolute;
            top: -1rem;
            left: 50%;
            width: 2px;
            height: 1rem;
            background: var(--gradient-primary);
            transform: translateX(-50%);
        }

        .tb-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
        }

        .tb-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(235, 37, 37, 0.2);
        }

        .tb-members {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .tb-member {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.95rem;
        }

        .tb-member:last-child {
            border-bottom: none;
        }

        /* Animasi tambahan */
        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(235, 37, 37, 0.35);
            }

            70% {
                box-shadow: 0 0 0 14px rgba(235, 37, 37, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(235, 37, 37, 0);
            }
        }

        /* Responsif */
        @media (max-width: 768px) {
            .timeline {
                display: none;
            }

            .mobile-timeline {
                display: block;
            }

            .tb-teams {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .tb-teams::before {
                display: none;
            }

            .tb-card::before {
                display: none;
            }

            .banner-decoration {
                display: none;
            }

            .banner-white-red {
                padding: 3rem 1.5rem;
            }
        }

        @media (max-width: 580px) {
            .mobile-card {
                width: 95%;
                padding: 1.25rem;
            }

            .mobile-card.supervisor {
                width: 98%;
            }

            .profile-photo {
                width: 70px;
                height: 70px;
            }

            .mobile-card.supervisor .profile-photo {
                width: 90px;
                height: 90px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .card, .mobile-card {
                animation: none;
                opacity: 1;
                transform: none;
            }

            .dot {
                animation: none;
                box-shadow: 0 0 0 4px rgba(235, 37, 37, 0.2);
            }

            .banner-decoration, .particle {
                animation: none;
            }
        }
    </style>
</head>

<body>
     <x-navbar />

    <!-- Hero Banner - DIPERLEBAR -->
    <div class="hero-banner">
        <div class="banner-white-red">
            <!-- Dekorasi Kiri -->
            <div class="banner-decoration left">
                <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 0L35.5 24.5L60 30L35.5 35.5L30 60L24.5 35.5L0 30L24.5 24.5L30 0Z" fill="#dc2626" opacity="0.9" />
                    <circle cx="30" cy="30" r="8" fill="#dc2626" opacity="0.8" />
                </svg>
            </div>

            <!-- Teks Tengah -->
            <div class="banner-title">
                <h1>PENGURUS</h1>
                <div class="banner-divider"></div>
                <p class="banner-subtitle">Palang Merah Remaja SMKN 1 Dukuhturi</p>
            </div>

            <!-- Dekorasi Kanan -->
            <div class="banner-decoration right">
                <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M35 5C35 5 20 15 20 35C20 55 35 65 35 65C25 60 15 48 15 35C15 22 25 10 35 5Z" fill="#dc2626" opacity="0.9" />
                    <circle cx="40" cy="25" r="4" fill="#dc2626" opacity="0.7" />
                    <circle cx="48" cy="35" r="3" fill="#dc2626" opacity="0.6" />
                    <circle cx="42" cy="45" r="2.5" fill="#dc2626" opacity="0.5" />
                </svg>
            </div>

            <!-- Partikel -->
            <div class="banner-particles">
                <div class="particle" style="top: 20%; left: 25%;"></div>
                <div class="particle" style="bottom: 30%; right: 30%; animation-delay: 0.5s;"></div>
                <div class="particle" style="top: 40%; right: 25%; animation-delay: 1s;"></div>
            </div>
        </div>

        <!-- Deskripsi Singkat Halaman -->
        <div class="banner-description">
            <h2>Orang-Orang Keren di Balik Aksi PMR</h2>
            <p>💬 Di balik setiap kegiatan PMR, ada pengurus yang bekerja dengan semangat, kekompakan, dan hati untuk kemanusiaan.</p>
        </div>
    </div>

    <main class="org-layout">
        <!-- Desktop Version -->
        <section id="orgTimeline" class="timeline" aria-label="Struktur organisasi pengurus"></section>
        
        <!-- Mobile Version - Garis di tengah card -->
        <section id="mobileTimeline" class="mobile-timeline" aria-label="Struktur organisasi pengurus"></section>
        
        <div id="tbTeams" class="tb-teams"></div>
    </main>
 <x-footer />

    <script>
        const members = [
            { role: "Pembina Ekstrakurikuler", name: "Dr. Ahmad Fauzi, M.Pd.", hasPhoto: true, level: "Pembina" },
            { role: "Ketua", name: "Dinda Putri Aulia", level: "Pimpinan" },
            { role: "Wakil Ketua", name: "Rayis Abdullah Mufid", level: "Pimpinan" },
            { role: "Sekretaris 1", name: "Yasmin Nur Khoirunnisa", level: "Sekretaris" },
            { role: "Sekretaris 2", name: "Nita Mugnis Aulia", level: "Sekretaris" },
            { role: "Sekretaris 3", name: "Fanesya Julia Putri", level: "Sekretaris" },
            { role: "Bendahara 1", name: "Ratna Khalisa", level: "Bendahara" },
            { role: "Bendahara 2", name: "Jihan Ulfa Talita Arsyani", level: "Bendahara" },
            { role: "Bendahara 3", name: "Naela Fauziah R.", level: "Bendahara" },
            { role: "Ketua Sie Diklat", name: "Nurul Aprilianti", level: "Koordinator" },
            { role: "Ketua IKPD", name: "Muhammad Aditya Nurdiansyah", level: "Koordinator" },
            { role: "Koordinator TB 1", name: "Maya Septia R.", level: "Koordinator" },
            { role: "Koordinator TB 2", name: "Lanjar Diah Febriani", level: "Koordinator" },
            { role: "Koordinator TB 3", name: "Dayana Batrissyia", level: "Koordinator" },
        ];

        // Data TB yang Anda berikan
        const tbData = {
            "TB 1": [
                "Alviyana Rahmi XI AK 3",
                "Ayunda jihan ramadhani XI DKV 3",
                "Fahimatun Aliyah XI RPL",
                "Krishna Aprilia Irawan XI RPL",
                "Defita Indriyani XI DKV 1",
                "Alifa Damarwulan XI BR 1",
                "Mufatikha Salami XI BR 1",
                "Akhmad Maulana Febriansyah Xl RPL",
                "Zelvia Aminah Putri XI TKJ 2",
                "Hani Syasya XI AK 4"
            ],
            "TB 2": [
                "Asa aisy' syifa XI TKJ 2",
                "Nurul Azizah Khisbadiyanah XI DKV 3",
                "Sifa Nurfaozah XI TKJ 1",
                "Ummu Azzahra Xl TkJ 1",
                "Devi Murni Rahayu Putri XI MP 1",
                "Almira Ulfiatun Khasanah XI BR 1",
                "risma aulia m XI BR 1",
                "Alvina Syah Putri XI BR 1"
            ],
            "TB 3": [
                "Eka Nur Afiani",
                "Siti Syabrina Zahrani",
                "Siti Nurhidayah",
                "Naela Maulidah",
                "Diah Ayu Febriyanti",
                "Dwi Fina Febiani",
                "Lestari Aini Putri",
                "Izati Apriliani",
                "Tri Mulya Indriyani",
                "wulan nita rakhmadani",
                "Ghina Naura Khansa"
            ]
        };

        const timelineElement = document.getElementById("orgTimeline");
        const mobileTimelineElement = document.getElementById("mobileTimeline");
        const tbTeamsElement = document.getElementById("tbTeams");

        const getDirection = (index) => {
            if (index === 0) return "center";
            return index % 2 === 0 ? "left" : "right";
        };

        const renderDesktopTimeline = () => {
            if (!timelineElement) return;

            const fragment = document.createDocumentFragment();

            members.forEach((member, index) => {
                const direction = getDirection(index);
                const row = document.createElement("div");
                row.className = `org-row ${direction}`;

                const card = document.createElement("article");
                card.className = `card ${direction} ${index === 0 ? 'supervisor' : ''}`;
                card.style.animationDelay = `${index * 120}ms`;
                
                // Tambahkan foto profil hanya untuk pembina
                const photoHTML = member.hasPhoto
                    ? `<img src="/images/gurupembina.png" alt="Foto ${member.name}" class="profile-photo">`
                    : '';

                // Tambahkan badge level
                const badgeHTML = member.level ? `<span class="level-badge">${member.level}</span>` : '';
                
                card.innerHTML = `
                    ${badgeHTML}
                    ${photoHTML}
                    <p class="role">${member.role}</p>
                    <p class="name">${member.name}</p>
                `;

                const marker = document.createElement("div");
                marker.className = "marker";
                marker.innerHTML = '<span class="dot" aria-hidden="true"></span>';

                const placeholder = document.createElement("span");
                placeholder.className = "org-placeholder";

                if (direction === "center") {
                    row.append(card, marker);
                } else if (direction === "left") {
                    row.append(card, marker, placeholder);
                } else {
                    row.append(placeholder, marker, card);
                }

                fragment.appendChild(row);
            });

            timelineElement.innerHTML = "";
            timelineElement.appendChild(fragment);
        };

        const renderMobileTimeline = () => {
            if (!mobileTimelineElement) return;

            const fragment = document.createDocumentFragment();

            members.forEach((member, index) => {
                const row = document.createElement("div");
                row.className = "mobile-row";

                const card = document.createElement("article");
                card.className = `mobile-card ${index === 0 ? 'supervisor' : ''}`;
                card.style.animationDelay = `${index * 120}ms`;
                
                // Tambahkan foto profil hanya untuk pembina
                const photoHTML = member.hasPhoto
                    ? `<img src="/images/gurupembina.png" alt="Foto ${member.name}" class="profile-photo">`
                    : '';
                
                // Tambahkan badge level
                const badgeHTML = member.level ? `<span class="mobile-level-badge">${member.level}</span>` : '';
                
                card.innerHTML = `
                    ${badgeHTML}
                    ${photoHTML}
                    <p class="role">${member.role}</p>
                    <p class="name">${member.name}</p>
                `;

                row.appendChild(card);
                fragment.appendChild(row);
            });

            mobileTimelineElement.innerHTML = "";
            mobileTimelineElement.appendChild(fragment);
        };

        const renderTbTeams = () => {
            if (!tbTeamsElement) return;
            
            let teamsHTML = '';
            
            Object.entries(tbData).forEach(([teamName, members]) => {
                teamsHTML += `
                    <div class="tb-card">
                        <h3 class="tb-title">${teamName}</h3>
                        <ul class="tb-members">
                            ${members.map(member => `<li class="tb-member">${member}</li>`).join('')}
                        </ul>
                    </div>
                `;
            });
            
            tbTeamsElement.innerHTML = teamsHTML;
        };

        renderDesktopTimeline();
        renderMobileTimeline();
        renderTbTeams();
    </script>
</body>
</html>