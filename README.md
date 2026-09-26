# Emergency Response Portal 🚒🚨

Portal Web Sistem Tanggap Darurat & Manajemen Armada Posko berbasis **Laravel 11** dan tema **SB Admin 2**. Platform ini mengintegrasikan pemantauan posko penanggulangan bencana/kebakaran, ketersediaan unit armada mobil, dan pencatatan laporan insiden darurat di lapangan.

---

## ✨ Fitur Utama

- 🏢 **Manajemen Posko Siaga**: Monitoring data posko damkar/tanggap darurat, lokasi, dan wilayah kerja.
- 🚒 **Armada Mobil Penyelamat**: Inventarisasi jenis kendaraan armada, nomor plat, status operasional, dan kapasitas.
- 📋 **Pelaporan Kejadian & Insiden**: Pencatatan kejadian darurat, waktu, lokasi, pelapor, dan alokasi unit armada yang dikerahkan.
- 📊 **Dashboard SB Admin 2**: Visualisasi statistik insiden harian, status penanganan, dan kesiapan armada.
- 🔐 **Autentikasi & Otorisasi**: Proteksi login petugas posko dengan session database driver.

---

## 📁 Struktur Direktori

```text
emergency-response-portal/
├── app/
│   ├── Http/Controllers/        # Controller posko, armada, laporan kejadian, & auth
│   └── Models/                  # Model Posko, ArmadaMobil, LaporanKejadian, User
├── database/
│   └── migrations/              # Skema tabel poskos, armada_mobils, laporan_kejadians
├── public/
│   └── sbadmin/                 # Template SB Admin 2 (assets, scripts, styles)
├── resources/views/             # Template antarmuka Blade per modul
├── routes/web.php               # Rute web aplikasi
└── README.md
```

---

## 🚀 Panduan Instalasi & Menjalankan

### Persyaratan Lingkungan:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB

### Langkah Setup:
```bash
# 1. Clone repositori
git clone https://github.com/sulthan3849/emergency-response-portal.git
cd emergency-response-portal

# 2. Install dependensi backend & frontend
composer install
npm install && npm run build

# 3. Salin file konfigurasi environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Konfigurasi kredensial database di .env, kemudian jalankan migrasi
php artisan migrate

# 6. Jalankan server lokal
php artisan serve
```
