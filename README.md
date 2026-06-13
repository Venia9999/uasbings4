# 🎓 TOEFL Online — Panduan Setup & Struktur Project

## 📁 Struktur Folder (Tampil di VS Code)

```
toefl-online/
│
├── 📄 index.php                  ← Redirect otomatis ke login/dashboard
├── 📄 login.php                  ← Halaman login
├── 📄 register.php               ← Halaman registrasi peserta
├── 📄 logout.php                 ← Handler logout
├── 📄 database.sql               ← Script SQL (jalankan sekali di phpMyAdmin)
├── 📄 README.md                  ← File ini
│
├── 📁 includes/                  ← File yang di-include semua halaman
│   ├── config.php                ← Koneksi DB + helper functions
│   ├── header.php                ← HTML head + navbar
│   ├── footer.php                ← Script + closing tags
│   └── admin_sidebar.php         ← Sidebar khusus admin
│
├── 📁 admin/                     ← Halaman khusus Admin
│   ├── dashboard.php             ← Dashboard admin (statistik)
│   ├── listening.php             ← CRUD soal listening + upload audio
│   ├── structure.php             ← CRUD soal structure
│   ├── reading.php               ← CRUD passage + soal reading
│   ├── users.php                 ← Manajemen user peserta
│   └── results.php               ← Rekap semua hasil ujian
│
├── 📁 peserta/                   ← Halaman khusus Peserta
│   ├── dashboard.php             ← Dashboard peserta
│   ├── exam.php                  ← Halaman ujian (3 section)
│   ├── submit_exam.php           ← Handler submit + hitung skor
│   ├── result.php                ← Halaman hasil ujian
│   └── history.php               ← Riwayat ujian peserta
│
└── 📁 assets/                    ← File statis
    ├── css/
    │   └── style.css             ← Stylesheet utama
    ├── js/
    │   └── main.js               ← JavaScript (timer, interaksi)
    ├── audio/                    ← File audio listening (.mp3/.wav)
    └── img/                      ← Gambar (jika diperlukan)
```

---

## 🚀 Cara Setup (XAMPP/Laragon)

### 1. Letakkan Project
```
Salin folder `toefl-online` ke:
- XAMPP: C:/xampp/htdocs/toefl-online
- Laragon: C:/laragon/www/toefl-online
```

### 2. Import Database
Buka **phpMyAdmin** → klik **Import** → upload file `database.sql`

ATAU jalankan manual di SQL tab:
```sql
-- Salin isi database.sql dan paste di SQL tab phpMyAdmin
```

### 3. Konfigurasi Database
Edit file `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Username MySQL kamu
define('DB_PASS', '');           // Password MySQL kamu (kosong di XAMPP default)
define('DB_NAME', 'toefl_online');
define('APP_URL', 'http://localhost/toefl-online');
```

### 4. Buka di Browser
```
http://localhost/toefl-online
```

---

## 🔑 Login Default

| Role  | Email              | Password   |
|-------|--------------------|------------|
| Admin | admin@toefl.com    | admin123   |

---

## ✨ Fitur Lengkap

### 👑 Admin
- Dashboard dengan statistik (jumlah peserta, soal, hasil ujian)
- **Soal Listening** — Tambah/edit/hapus soal + **upload file audio** (MP3/WAV/OGG)
- **Soal Structure** — CRUD soal pilihan ganda
- **Soal Reading** — CRUD passage + pertanyaan (relasi one-to-many)
- Manajemen User — lihat & hapus peserta
- Rekap Hasil Ujian — semua peserta, semua nilai

### 🎓 Peserta
- Registrasi & login
- Dashboard pribadi (statistik skor, riwayat)
- **Ujian TOEFL lengkap** — 3 section:
  - 🎧 Listening dengan pemutar audio
  - 📝 Structure & Written Expression
  - 📖 Reading Comprehension dengan teks passage
- Timer countdown 115 menit
- Progress bar jawaban
- Hasil skor otomatis (skala TOEFL PBT 310–677)
- Riwayat semua ujian

---

## 🛠️ Teknologi
- **Backend**: PHP 8+ (PDO, Sessions)
- **Database**: MySQL (sesuai schema yang diberikan)
- **Frontend**: HTML5 + CSS3 + Vanilla JS (tanpa framework)
- **Audio**: HTML5 `<audio>` element

## ⚠️ Catatan
- Folder `assets/audio/` harus **writable** (chmod 755) agar upload audio bisa berjalan
- Password di database.sql sudah di-hash menggunakan `password_hash()` PHP
- Untuk production: ganti `APP_URL` dan aktifkan HTTPS


.
