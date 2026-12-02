# ☕ Sistem Informasi Kedai Kopi Senja

## 1. Ringkasan Project

Sistem Informasi Kedai Kopi Senja merupakan aplikasi berbasis web dan mobile yang dibuat untuk membantu pengelolaan operasional kedai kopi, mulai dari pengelolaan menu, bahan baku, resep, stok, pemesanan, hingga laporan penjualan.

Sistem ini memiliki tiga jenis pengguna:
- **Manajer:** Mengelola menu, resep, bahan baku, stok, dan laporan.
- **Kasir:** Mengelola pesanan, status pesanan, dan struk pembayaran.
- **Pelanggan:** Direncanakan dapat melakukan pemesanan dan melihat pesanan melalui aplikasi mobile.

## 2. Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- HTML, CSS, JavaScript
- Bootstrap
- Ionic React
- Capacitor
- Visual Studio Code
- Android Studio

## 3. Instalasi dan Menjalankan Aplikasi Web

### Persiapan
1. Clone repository:
   ```bash
   git clone https://github.com/syafitrioktaviani887-bit/UKK-KAFE-SENJA.git
   ```
2. Masuk ke folder project:
   ```bash
   cd UKK-KAFE-SENJA
   ```
3. Install dependency:
   ```bash
   composer install
   ```
4. Salin file konfigurasi:
   ```bash
   cp .env.example .env
   ```
5. Buat database MySQL dengan nama `db_cafe`.
6. Atur konfigurasi database pada file `.env`.
7. Generate application key:
   ```bash
   php artisan key:generate
   ```
8. Jalankan migration:
   ```bash
   php artisan migrate
   ```
9. Jika diperlukan, jalankan seeder:
   ```bash
   php artisan db:seed
   ```
10. Jalankan server Laravel:
    ```bash
    php artisan serve
    ```
11. Buka aplikasi melalui:
    `http://127.0.0.1:8000`

Catatan: Konfigurasi CSV dan Supplier API perlu disesuaikan dengan kebutuhan lingkungan masing-masing.

## 4. Aplikasi Mobile (Android)

Aplikasi mobile dikembangkan menggunakan Ionic React dan Capacitor.

Masuk ke folder mobile:
```bash
cd kafe-senja-mobile
```

Install dependency:
```bash
npm install
```

Build aplikasi:
```bash
npm run build
```

Sinkronisasi Android:
```bash
npx cap sync android
```

Buka project Android Studio:
```bash
npx cap open android
```

**Status:** Project Android sudah dibuat dan berhasil disinkronisasi. File APK yang siap diinstal belum tersedia.

Catatan: URL backend harus menggunakan alamat IP atau domain server yang dapat dijangkau perangkat Android, bukan `localhost`.

## 5. Akun Pengujian

| Role | Username / Email | Password |
|---|---|---|
| Manajer | manager@cafesenja.com | Manager123 |
| Kasir | kasir@cafesenja.com | kasir123 |
| Pelanggan | Belum tersedia | Belum tersedia |

Catatan: Akun di atas merupakan akun pengujian. Pastikan tidak menggunakan kredensial produksi sebelum repository dipublikasikan.

## 6. Struktur Folder Project

```text
UKK-KAFE-SENJA/
├── app/
│   └── Http/
│       └── Controllers/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
├── kafe-senja-mobile/
│   ├── src/
│   ├── android/
│   ├── capacitor.config.ts
│   └── package.json
├── .env.example
└── README.md
```

## 7. Fitur dan Ketentuan Sistem

- Pengelolaan bahan baku, menu, dan resep.
- Pencatatan stok masuk dan stok minimum.
- Pemesanan dengan beberapa menu dalam satu transaksi.
- Pengurangan stok berdasarkan kebutuhan bahan pada resep dan jumlah porsi.
- Perhitungan kebutuhan bahan secara keseluruhan untuk menghindari kekurangan stok.
- Status menu otomatis berdasarkan ketersediaan bahan.
- Pengelolaan status pesanan dan pembatalan pesanan oleh kasir saat status masih Baru.
- Pengembalian stok ketika pesanan dibatalkan.
- Pembuatan struk dengan subtotal, biaya layanan 5%, dan pajak 10%.
- Penyimpanan harga transaksi sebagai snapshot.
- Perhitungan HPP dan margin.
- Laporan penjualan berdasarkan hak akses pengguna.
- Import data bahan melalui CSV dengan normalisasi data.
- Integrasi Supplier API dengan fallback menggunakan harga dan tanggal terakhir.

## 8. Checklist Pengujian Fitur

| No. | Kriteria Pengujian | Status |
|---|---|---|
| 1 | Pengelolaan bahan, menu, dan resep | Ya |
| 2 | Stok masuk dan stok minimum | Ya |
| 3 | Pesanan beberapa menu dan pengurangan stok | Ya |
| 4 | Perhitungan kekurangan bahan secara keseluruhan | Ya |
| 5 | Status menu Habis berdasarkan stok | Ya |
| 6 | Status pesanan, pembatalan, dan pengembalian stok | Ya |
| 7 | Struk, pajak, layanan, dan snapshot harga | Ya |
| 8 | Perhitungan HPP dan margin | Ya |
| 9 | Laporan dan hak akses pengguna | Ya |
| 10 | Normalisasi dan import CSV | Ya |
| 11 | Integrasi Supplier API | Ya |
| 12 | Akun pelanggan melalui APK | Tidak |
| 13 | Pemesanan pelanggan melalui APK | Tidak |
| 14 | Pemantauan pesanan dan struk melalui APK | Tidak |

## 9. Keterbatasan dan Pengembangan Selanjutnya

Beberapa bagian yang masih perlu dikembangkan dan diuji:
- Pembuatan file APK yang siap diinstal.
- Pengujian akun pelanggan melalui aplikasi mobile.
- Pengujian pemesanan pelanggan melalui aplikasi mobile.
- Pengujian pemantauan pesanan dan struk melalui aplikasi mobile.
- Pengujian keseluruhan fitur pada berbagai kondisi penggunaan.

## 10. Referensi dan Bantuan Pengembangan

Referensi teknologi:
- Laravel
- Ionic React
- Capacitor
- MySQL
- Visual Studio Code
- Android Studio

ChatGPT digunakan sebagai alat bantu dalam proses pembelajaran, pemrograman, debugging, dan penyusunan dokumentasi project.
