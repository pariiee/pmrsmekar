<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami - SMK Negeri 1 Dukuhturi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
    }

    /* ===== HERO SECTION ===== */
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

    /* ===== FORM & CONTACT CARD STYLE ===== */
    .form {
      --input-focus: #2d8cf0;
      --font-color: #323232;
      --font-color-sub: #666;
      --bg-color: #fff;
      --main-color: #323232;
      padding: 25px;
      background: #f8f9fa;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      gap: 15px;
      border-radius: 8px;
      border: 2px solid var(--main-color);
      box-shadow: 4px 4px var(--main-color);
      width: 100%;
      max-width: 500px;
      margin: 0 auto;
    }

    .title {
      color: var(--font-color);
      font-weight: 900;
      font-size: 22px;
      margin-bottom: 15px;
      text-align: center;
      width: 100%;
    }
    .title span {
      color: var(--font-color-sub);
      font-weight: 600;
      font-size: 16px;
      display: block;
      margin-top: 5px;
    }

    .input, .textarea {
      border-radius: 6px;
      border: 2px solid var(--main-color);
      background-color: var(--bg-color);
      box-shadow: 3px 3px var(--main-color);
      font-size: 14px;
      font-weight: 600;
      color: var(--font-color);
      outline: none;
      transition: all 0.3s ease;
    }

    .input {
      width: 100%;
      height: 42px;
      padding: 0 12px;
    }

    .textarea {
      width: 100%;
      min-height: 120px;
      padding: 12px;
      resize: vertical;
      font-family: inherit;
    }

    .input:focus, .textarea:focus {
      border: 2px solid var(--input-focus);
      box-shadow: 3px 3px var(--input-focus);
    }

    .button-confirm {
      margin: 10px auto 0 auto;
      width: 100%;
      height: 44px;
      border-radius: 6px;
      border: 2px solid var(--main-color);
      background-color: var(--bg-color);
      box-shadow: 3px 3px var(--main-color);
      font-size: 16px;
      font-weight: 700;
      color: var(--font-color);
      cursor: pointer;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      transition: all 0.2s ease;
    }

    .button-confirm:hover {
      background-color: #f0f0f0;
    }

    .button-confirm:active {
      box-shadow: 1px 1px var(--main-color);
      transform: translate(2px, 2px);
    }

    .contact-info-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      padding: 30px;
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .contact-info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .contact-icon {
      width: 80px;
      height: 80px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 32px;
      margin-bottom: 20px;
    }

    .address-icon { background: linear-gradient(135deg, #10b981, #059669); }
    .phone-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .email-icon { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

    @media (max-width: 768px) {
      .contact-icon { width: 70px; height: 70px; font-size: 28px; }
    }
  </style>
</head>

<body class="bg-gray-50">
  <x-navbar />

  <!-- Hero Section -->
  <div class="bg-white rounded-b-[80px] overflow-hidden shadow-2xl mt-2">
    <section class="w-full overflow-hidden">
      <div class="relative bg-gradient-to-br from-white via-red-50 to-red-100 text-red-700 py-20 px-8 flex flex-col items-center justify-center overflow-hidden" style="background-image: url('https://www.transparenttextures.com/patterns/wrinkled-paper.png'); background-size: cover;">
        <div class="absolute inset-0 bg-gradient-to-t from-red-100/20 to-transparent"></div>
        <div class="absolute top-0 left-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-red-200/30 rounded-full blur-3xl"></div>

        <!-- Floating Decorations -->
        <div class="absolute left-16 top-1/2 -translate-y-1/2 floating">
          <svg width="60" height="60" viewBox="0 0 60 60" fill="none"><path d="M30 0L35.5 24.5L60 30L35.5 35.5L30 60L24.5 35.5L0 30L24.5 24.5L30 0Z" fill="#dc2626" opacity="0.9" /></svg>
        </div>

        <!-- Hero Text -->
        <div class="relative z-10 text-center">
          <h1 class="text-5xl md:text-6xl font-extrabold tracking-wider" style="text-shadow: 4px 4px 8px rgba(220,38,38,0.3), 0 0 20px rgba(255,255,255,0.5);">
            HUBUNGI KAMI
          </h1>
          <div class="mt-3 h-1 w-48 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
          <p class="mt-4 text-lg md:text-xl text-red-800 font-medium max-w-md mx-auto">
            Palang Merah Remaja SMKN 1 Dukuhturi
          </p>
        </div>

        <div class="absolute right-16 top-1/2 -translate-y-1/2 floating" style="animation-delay: 1.5s;">
          <svg width="70" height="70" viewBox="0 0 70 70" fill="none"><path d="M35 5C35 5 20 15 20 35C20 55 35 65 35 65C25 60 15 48 15 35C15 22 25 10 35 5Z" fill="#dc2626" opacity="0.9" /></svg>
        </div>
      </div>

      <!-- Info Banner -->
      <div class="bg-white text-gray-700 px-10 py-6 text-center border-t border-gray-100 shadow-md">
        <h2 class="text-2xl md:text-3xl font-bold text-red-600 mb-3">📢 PMR Dengerin Kamu!</h2>
        <p class="text-lg md:text-xl leading-relaxed">
          💬 Punya saran, ide keren, atau kritik membangun? Yuk, kasih tahu kami!  
        </p>
         <p class="text-lg md:text-xl leading-relaxed">
                  Suaramu penting buat bikin PMR makin keren dan bermanfaat! 
        </p>

      </div>
    </section>
  </div>

  <!-- Contact Cards -->
  <section class="py-8 px-4 mt-10">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="contact-info-card">
        <div class="contact-icon address-icon"><i class="fas fa-map-marker-alt"></i></div>
        <h3 class="font-semibold text-gray-800 mb-3 text-xl">Alamat</h3>
        <p class="text-gray-600">Jl. Raya Dukuhturi No. 123<br>Dukuhturi, Tegal<br>Jawa Tengah 52192</p>
      </div>
      <div class="contact-info-card">
        <div class="contact-icon phone-icon"><i class="fas fa-phone-alt"></i></div>
        <h3 class="font-semibold text-gray-800 mb-3 text-xl">Telepon</h3>
        <p class="text-gray-600 text-lg">+62 812-3456-7890</p>
      </div>
      <div class="contact-info-card">
        <div class="contact-icon email-icon"><i class="fas fa-envelope"></i></div>
        <h3 class="font-semibold text-gray-800 mb-3 text-xl">Email</h3>
        <p class="text-gray-600">info@smkn1dukuhturi.sch.id</p>
      </div>
    </div>
  </section>

  <!-- Contact Form & Map -->
  <section class="py-12 px-4">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-start">
      <div class="space-y-8 order-2 md:order-1">
        <div>
          <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Unit Kami</h2>
          <p class="text-gray-600">Kunjungi SMK Negeri 1 Dukuhturi di lokasi berikut:</p>
        </div>
        <div class="rounded-lg overflow-hidden shadow-lg h-80 md:h-96">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.279102625921!2d109.1259022749968!3d-6.966779668579354!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fbcd0c5c001c1%3A0x78a21c318e4c9f1d!2sSMK%20Negeri%201%20Dukuhturi!5e0!3m2!1sid!2sid!4v169876543210!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>

      <div class="form order-1 md:order-2">
        <div class="title">Hubungi Kami<br><span>isi form di bawah ini</span></div>
        <form action="{{ route('kontak.kirim') }}" method="POST" class="w-full space-y-4">
          @csrf
          <input type="text" name="nama" class="input" placeholder="Nama Lengkap" required>
          <input type="email" name="email" class="input" placeholder="Email" required>
          <textarea name="pesan" class="textarea" placeholder="Pesan Anda" required></textarea>
          <button type="submit" class="button-confirm"><i class="fas fa-paper-plane"></i>Kirim Pesan</button>
        </form>
      </div>
    </div>
  </section>

  <footer class="bg-gray-800 text-white py-8 text-center">
    <p>&copy; 2023 SMK Negeri 1 Dukuhturi. Semua hak dilindungi.</p>
  </footer>
</body>
</html>
