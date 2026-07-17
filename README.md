# 📦 InventoriKu - Sistem Manajemen Inventaris & Pembelian

InventoriKu adalah aplikasi berbasis web yang dirancang untuk membantu pengelolaan siklus persediaan barang secara komprehensif. Aplikasi ini mendigitalisasi proses pencatatan Master Data, memonitor pergerakan stok antar gudang, mengelola alur transaksi pembelian (*Purchase Order*), hingga menyajikan laporan analitik yang dapat diekspor ke dalam format Excel.

Proyek ini dikembangkan sebagai pemenuhan Tugas Akhir / Ujian Akhir Semester (UAS).

## 🚀 Fitur Utama

- **Dashboard Analitik:** Menampilkan metrik dinamis (total stok, PO pending, hutang) dan sistem peringatan dini (*alert*) untuk stok yang sudah menipis beserta rekomendasi supplier.
- **Master Data Terpusat:** Pengelolaan data Produk, Kategori, Gudang, dan Supplier secara terintegrasi (CRUD).
- **Manajemen Stok Otomatis:** Pemantauan daftar stok secara *real-time*, penyesuaian stok (*Stock Adjustment*), dan transfer barang antar gudang.
- **Transaksi Pembelian (PO):** Pencatatan *Purchase Order*, penerimaan barang, dan pelacakan hutang ke *supplier*.
- **Export Laporan:** Pembuatan laporan stok dan laporan pembelian dalam format Excel (`.xlsx`) secara dinamis.

## 🛠️ Teknologi yang Digunakan

- **Backend:** [Laravel](https://laravel.com/) (PHP 8.3)
- **Database:** MySQL / MariaDB
- **Frontend UI:** [Tailwind CSS](https://tailwindcss.com/) & Laravel Blade
- **Local Environment:** Laragon
- **Library Tambahan:** [Maatwebsite Excel](https://laravel-excel.com/) (Export Data)

## 💻 Panduan Instalasi (Local Development)

Jika ingin menjalankan aplikasi ini di komputer lokal, ikuti langkah-langkah berikut:

1. **Clone repository ini**
   ```bash
   git clone [https://github.com/satriawijayantomalang/catalog.git](https://github.com/satriawijayantomalang/catalog.git)
   cd catalog

2. Install Dependencies (Library)
Karena folder vendor dan node_modules tidak ikut diunggah ke GitHub demi keamanan, Anda wajib mengunduhnya kembali dengan perintah:

Bash
composer install
npm install
npm run build
3. Konfigurasi Environment (.env)
Aplikasi butuh pengaturan database. Salin file bawaan dari .env.example dan ubah namanya menjadi .env:

Bash
cp .env.example .env
Setelah disalin, buka file .env tersebut di text editor, lalu cari baris DB_DATABASE=. Ubah menjadi nama database yang sudah Anda siapkan di XAMPP/Laragon Anda (misalnya: DB_DATABASE=catalog_db).

4. Generate Application Key
Jalankan perintah ini untuk membuat kunci keamanan aplikasi:

Bash
php artisan key:generate
5. Buat Tabel Database (Migrasi)
Pastikan MySQL (XAMPP/Laragon) Anda sudah menyala, lalu jalankan perintah ini agar sistem otomatis membuatkan semua struktur tabel aplikasi ke dalam database Anda:

Bash
php artisan migrate
6. Nyalakan Server
Terakhir, jalankan aplikasi dengan perintah:

Bash
php artisan serve
Buka browser Anda dan kunjungi http://localhost:8000. Aplikasi InventoriKu sudah siap digunakan!

👨‍💻 Pengembang: Muhammad Satria Wijayanto (NPM: 2410010558) | Kelas: 4D
