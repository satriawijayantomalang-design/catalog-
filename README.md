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
