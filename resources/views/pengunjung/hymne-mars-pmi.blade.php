<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lagu PMI — Mars & Hymne</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    
    :root { --pmired: #c81f25; }
    .text-accent { color: var(--pmired); }
    body { font-family: 'Poppins', sans-serif; }

    .floating { animation: floating 3s ease-in-out infinite; }
    @keyframes floating {
      0% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }

    .pulse-red { animation: pulse-red 2s infinite; }
    @keyframes pulse-red {
      0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
      70% { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
      100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }

    /* Tombol Musik */
    .btn-wrapper {
      --width: 150px;
      --height: 60px;
      --padding: 8px;
      --border-radius: 24px;
      --dot-size: 8px;
      --btn-color: var(--pmired);
      --animation-duration: 1.2s;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      width: var(--width);
      height: var(--height);
      border-radius: var(--border-radius);
      background-color: #fff;
      box-shadow:
        1px 1px 2px 0 #fffd,
        2px 2px 2px #0001 inset,
        2px 2px 8px #0001 inset;
      cursor: pointer;
      user-select: none;
    }

    .toggle { position: absolute; width: 100%; height: 100%; opacity: 0; z-index: 5; cursor: pointer; }

    .btn {
      display: flex; align-items: center; justify-content: center; gap: 6px;
      width: calc(100% - 2 * var(--padding));
      height: calc(100% - 2 * var(--padding));
      border-radius: calc(var(--border-radius) - var(--padding));
      border: none; background: var(--btn-color); color: #fff;
      font-weight: 600; box-shadow: 0 2px 3px rgba(0,0,0,0.15), 0 4px 6px rgba(0,0,0,0.1);
      transition: transform 0.15s ease; z-index: 2;
    }

    .btn-txt { font-size: 16px; font-weight: 600; color: #fff; transition: opacity 0.2s ease; }

    /* PERBAIKAN: Default state - Play terlihat, Playing tersembunyi */
    .play { display: inline; }
    .playing { display: none; }

    /* PERBAIKAN: Saat tombol dicentang - Play tersembunyi, Playing terlihat */
    .toggle:checked ~ .btn .play { display: none; }
    .toggle:checked ~ .btn .playing { display: inline; }

    .dot {
      width: var(--dot-size); height: var(--dot-size);
      border-radius: 50%; background-color: #fff3; border: 1px solid #fff9;
      pointer-events: none; z-index: 3; transition: all 0.15s ease;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(0.8); opacity: 0.4; }
      50% { transform: scale(1.3); opacity: 1; }
    }

    .toggle:checked ~ .btn .dot {
      animation: pulse var(--animation-duration) ease-in-out infinite;
      background-color: #fff;
      box-shadow: 0 0 6px 1px #fff, 0 0 16px 3px #fff4;
    }

    .btn-wrapper:hover .btn { transform: translateY(-2px); }
  </style>
</head>

<body class="min-h-screen bg-gradient-to-b from-white to-red-50 text-gray-800 antialiased">

   
  <!-- Navbar -->
  <x-navbar />

  <!-- Hero Banner -->
  <section class="w-full rounded-b-[80px] overflow-hidden shadow-2xl">
    <div class="relative bg-gradient-to-br from-white via-red-50 to-red-100 text-red-700 py-16 px-6 flex flex-col items-center justify-center overflow-hidden" style="background-image:url('https://www.transparenttextures.com/patterns/wrinkled-paper.png'); background-size:cover;">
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
        <h1 class="text-4xl md:text-6xl font-extrabold tracking-wider" style="text-shadow:4px 4px 8px rgba(220,38,38,0.3), 0 0 20px rgba(255,255,255,0.5);">
          LAGU PMI
        </h1>
        <div class="mt-2 h-1 w-40 mx-auto bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>
        <p class="mt-3 text-base md:text-lg text-red-800 font-medium max-w-md">
          Palang Merah Remaja SMKN 1 Dukuhturi
        </p>
      </div>

      <!-- Dekorasi Kanan -->
      <div class="absolute right-16 top-1/2 -translate-y-1/2 floating" style="animation-delay:1.5s;">
        <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M35 5C35 5 20 15 20 35C20 55 35 65 35 65C25 60 15 48 15 35C15 22 25 10 35 5Z" fill="#dc2626" opacity="0.9" />
          <circle cx="40" cy="25" r="4" fill="#dc2626" opacity="0.7" />
          <circle cx="48" cy="35" r="3" fill="#dc2626" opacity="0.6" />
          <circle cx="42" cy="45" r="2.5" fill="#dc2626" opacity="0.5" />
        </svg>
      </div>

      <!-- Partikel (bintang kecil) -->
      <div class="absolute top-10 left-1/4 w-2 h-2 bg-red-600 rounded-full opacity-60 pulse-red"></div>
      <div class="absolute bottom-16 right-1/3 w-2 h-2 bg-red-600 rounded-full opacity-60 pulse-red" style="animation-delay:0.5s;"></div>
      <div class="absolute top-1/3 right-1/4 w-1.5 h-1.5 bg-red-500 rounded-full opacity-70 pulse-red" style="animation-delay:1s;"></div>
    </div>

    <!-- Deskripsi -->
    <div class="bg-white text-gray-700 px-10 py-10 text-center border-t border-gray-100 shadow-sm">
      <div class="max-w-4xl mx-auto">
        <h2 class="text-2xl md:text-3xl font-bold text-red-600 mb-4">Lagu Mars PMI Dan Hymne PMI</h2>
        <p class="text-lg md:text-xl leading-relaxed">
          Dari nada ke nada, kita diingatkan tentang arti tulus menolong dan bersatu demi kemanusiaan. Inilah lagu-lagu yang menggetarkan hati setiap relawan PMI. 🎶
        </p>
      </div>
    </div>
  </section>

  <!-- Konten Utama -->
  <main class="max-w-5xl mx-auto p-6 lg:p-12">
    <section class="grid gap-6 lg:grid-cols-2">
      <!-- Mars PMI -->
      <article class="relative rounded-2xl border border-red-100 bg-white shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="p-6 pb-24">
          <div class="flex items-start justify-between gap-4">
            <h2 class="text-xl font-bold text-accent">Mars PMI</h2>
            <button onclick="copyLyrics('mars')" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium shadow hover:opacity-95">Salin</button>
          </div>

          <div id="mars" class="prose prose-red mt-6 max-w-none whitespace-pre-line">
Palang Merah Indonesia  
Sumber kasih umat manusia  
Warisan luhur, nusa dan bangsa  
Wujud nyata pengayom Pancasila  

Gerak juangnya keseluruh nusa  
Mendarmakan bhakti bagi ampera  
Tunaikan tugas suci tujuan PMI  
Di Persada Bunda Pertiwi  

Untuk umat manusia  
Di seluruh dunia  
PMI menghantarkan jasa
          </div>
        </div>

        <div class="absolute bottom-6 left-0 right-0 flex justify-center">
          <label class="btn-wrapper">
            <input type="checkbox" class="toggle" onchange="togglePlay('mars-audio', this)" />
            <div class="btn">
              <span class="btn-txt play">Play</span>
              <span class="btn-txt playing">Playing</span>
              <div class="dot"></div>
            </div>
          </label>
          <audio id="mars-audio" src="{{ asset('music/mars-pmi.mp3') }}"></audio>
        </div>
      </article>

      <!-- Hymne PMI -->
      <article class="relative rounded-2xl border border-red-100 bg-white shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="p-6 pb-24">
          <div class="flex items-start justify-between gap-4">
            <h2 class="text-xl font-bold text-accent">Hymne PMI</h2>
            <button onclick="copyLyrics('hymne')" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium shadow hover:opacity-95">Salin</button>
          </div>

          <div id="hymne" class="prose prose-red mt-6 max-w-none whitespace-pre-line">
Hymne PMI  
Palang merah Indonesia  
Wujud kepedulian nyata  
Nurani yang suci  

Untuk membantu menolong sesama  
PMI siaga setiap waktu  
Berbakti, dan mengabdi  
Bagi hidup manusia  
Agar sehat sejahtera di seluruh dunia
          </div>
        </div>

        <div class="absolute bottom-6 left-0 right-0 flex justify-center">
          <label class="btn-wrapper">
            <input type="checkbox" class="toggle" onchange="togglePlay('hymne-audio', this)" />
            <div class="btn">
              <span class="btn-txt play">Play</span>
              <span class="btn-txt playing">Playing</span>
              <div class="dot"></div>
            </div>
          </label>
          <audio id="hymne-audio" src="{{ asset('music/hymne-pmr.mp3') }}"></audio>
        </div>
      </article>
    </section>
  </main>


   
  <!-- footer -->
  <x-footer />


  <script>
    function copyLyrics(id){
      const el = document.getElementById(id);
      if(!el) return;
      navigator.clipboard.writeText(el.innerText).then(()=>{
        const btn = event?.target;
        if(btn) btn.innerText = 'Tersalin';
        setTimeout(()=>{ if(btn) btn.innerText = 'Salin'; },1200);
      }).catch(()=>alert('Gagal menyalin teks'));
    }

    function togglePlay(audioId, checkbox){
      const audio = document.getElementById(audioId);
      if(!audio) return;
      document.querySelectorAll('audio').forEach(a => { if(a !== audio){ a.pause(); a.currentTime = 0; }});
      document.querySelectorAll('.toggle').forEach(t => { if(t !== checkbox) t.checked = false; });
      if(checkbox.checked){ audio.play(); } else { audio.pause(); audio.currentTime = 0; }
      audio.onended = () => { checkbox.checked = false; };
    }
  </script>
</body>
</html>