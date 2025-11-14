
# PMRSMekar

Aplikasi web berbasis Laravel untuk kebutuhan pengelolaan dan informasi PMR. Fokusnya sederhana: mudah dipasang, mudah digunakan.

---

## 🚀 Apa yang Dibutuhkan Sebelum Mulai?

Pastikan sudah terinstall di komputer kamu:

* **PHP 8+**
* **Composer**
* **Node.js + npm**
* **MySQL** (atau MariaDB)
* Browser apa pun (Chrome/Firefox/Edge)

---

## 📥 Cara Install (Super Mudah!)

### 1. Clone repository

Download project-nya:

```bash
git clone https://github.com/pariiee/pmrsmekar.git
cd pmrsmekar
```

---

## 🔧 Setup Awal Laravel

### 2. Install semua package backend

```bash
composer install
```

### 3. Install semua package frontend

```bash
npm install
```

---

## ⚙️ Konfigurasi `.env`

### 4. Copy file environment

```bash
cp .env.example .env
```

### 5. Buat key aplikasi Laravel

```bash
php artisan key:generate
```

### 6. Atur database di file `.env`

Rekomendasi setting untuk lokal:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pmrsmekar
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan:**
>
> * Pastikan database `pmrsmekar` sudah dibuat di phpMyAdmin / Adminer / CLI.
> * Password MySQL default di banyak komputer biasanya memang kosong.

---

## 🗃️ Migrasi Database

Jalankan perintah untuk membuat tabel:

```bash
php artisan migrate
```

Jika ada seeder:

```bash
php artisan db:seed
```

---

## 🎨 Build Asset Frontend

### 7. Saat development:

```bash
npm run dev
```

### 8. Untuk produksi atau final build:

```bash
npm run build
```

---

## ▶️ Jalankan Aplikasi

Terakhir, hidupkan server Laravel:

```bash
php artisan serve
```

Aplikasi bisa diakses di:

👉 **[http://localhost:8000](http://localhost:8000)**

---

## 🎯 Selesai!

Jika semua langkah di atas diikuti, aplikasi sudah langsung jalan tanpa ribet.

Kalau mau, saya bisa tambahkan **screenshot, bagian FAQ, atau troubleshooting** biar README makin lengkap. Mau ditambahin?
