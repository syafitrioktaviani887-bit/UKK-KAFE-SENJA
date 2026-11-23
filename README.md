# README – SISTEM INFORMASI KEDAI KOPI SENJA

## 1. Ringkasan

**Nama Sistem: Sistem Informasi Kedai Kopi Senja**

Sistem Informasi Kedai Kopi Senja adalah aplikasi untuk membantu proses pemesanan dan pengelolaan pesanan di kedai kopi.

Sistem ini memiliki tiga pengguna, yaitu pelanggan, kasir, dan manajer. Pelanggan dapat memesan menu melalui aplikasi mobile, sedangkan kasir dan manajer mengelola data melalui website.

Saat ini, aplikasi mobile masih dijalankan melalui browser dan belum selesai dibuat menjadi aplikasi Android (APK).

## 2. Teknologi

Teknologi yang digunakan dalam pengembangan Sistem Informasi Kedai Kopi Senja adalah:

| Bagian                    | Teknologi                  | Kegunaan                                            |
| ------------------------- | -------------------------- | --------------------------------------------------- |
| Bahasa pemrograman server | PHP                        | Menjalankan proses backend                          |
| Framework server          | Laravel                    | Mengelola API dan sistem backend                    |
| Bahasa pemrograman web    | PHP, HTML, CSS, JavaScript | Membuat tampilan dan fungsi web                     |
| Framework tampilan        | Laravel Blade              | Membuat halaman web                                 |
| Database                  | MySQL                      | Menyimpan data sistem                               |
| Framework mobile          | Ionic React                | Membuat aplikasi pelanggan                          |
| Bahasa mobile             | TypeScript                 | Mengembangkan aplikasi mobile                       |
| Teknologi Android         | Capacitor                  | Mendukung pengembangan aplikasi Ionic untuk Android |

Laravel digunakan untuk mengelola data dan proses sistem melalui API. Ionic React digunakan untuk membangun tampilan aplikasi pelanggan, sedangkan Capacitor disiapkan sebagai teknologi pendukung untuk pengembangan aplikasi Android.

## 3. Cara Menjalankan Server

Panduan berikut dibuat untuk perangkat Windows.

### A. Persiapan

Pastikan perangkat sudah memiliki:

- PHP
- Composer
- MySQL atau XAMPP
- Node.js dan NPM
- Git
- Visual Studio Code

### B. Mengambil project dari GitHub

Clone repository:

```bash
git clone https://github.com/syafitrioktaviani887-bit/UKK-KAFE-SENJA.git
```

Masuk ke folder project Laravel:

```bash
cd UKK-KAFE-SENJA/Cafesenja
```

### C. Instalasi Laravel

Jalankan perintah:

```bash
composer install
```

Salin file konfigurasi:

```bash
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### D. Pengaturan database

Buat database MySQL sesuai nama database yang digunakan pada project.

Atur konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=[NAMA_DATABASE]
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat.

### E. Menjalankan migrasi

Jalankan perintah:

```bash
php artisan migrate
```

Jika diperlukan, jalankan seeder untuk mengisi data awal:

```bash
php artisan db:seed
```

### F. Menjalankan server

Jalankan perintah:

```bash
php artisan serve --host=0.0.0.0
```

Server Laravel secara default menggunakan port 8000.

Alamat API yang digunakan aplikasi mobile perlu disesuaikan dengan alamat IP perangkat yang menjalankan server.

## 4. Cara Menjalankan Aplikasi Mobile

### A. Teknologi dan alat bantu

Aplikasi mobile dikembangkan menggunakan:

- Ionic React untuk membuat tampilan dan fungsi aplikasi.
- TypeScript untuk penulisan kode.
- Capacitor sebagai teknologi pendukung pengembangan aplikasi Android.
- Visual Studio Code sebagai editor kode.
- ChatGPT sebagai alat bantu dalam memahami kode, memperbaiki kesalahan, dan memberikan saran pengembangan. Hasil bantuan diperiksa dan disesuaikan kembali dengan kebutuhan sistem.

### B. Cara menjalankan aplikasi melalui browser

Saat ini aplikasi mobile baru dapat dijalankan melalui browser.

Langkah menjalankan aplikasi:

1. Buka folder `kafe-senja-mobile`.
2. Buka terminal pada folder tersebut.
3. Jalankan perintah:

```bash
npm install
```

4. Jalankan aplikasi menggunakan perintah:

```bash
ionic serve
```

5. Aplikasi akan terbuka melalui browser.

### C. Pengaturan alamat server

Alamat API diatur melalui file:

```text
kafe-senja-mobile/src/services/api.ts
```

Sesuaikan alamat API dengan IP komputer yang menjalankan server Laravel.

Contoh:

```typescript
const API_URL = 'http://192.168.1.10:8000/api';

export default API_URL;
```

Alamat tersebut hanya contoh. Ganti dengan alamat IP komputer yang sebenarnya.

**Penting:** Jangan menggunakan `127.0.0.1` atau `localhost` pada aplikasi yang dijalankan melalui HP karena alamat tersebut mengarah ke perangkat itu sendiri, bukan komputer server.

Pastikan HP dan komputer berada dalam jaringan yang dapat saling terhubung.

**Catatan:** Proses build menggunakan Android Studio belum diselesaikan. Oleh karena itu, file APK belum tersedia dan aplikasi belum dapat dipasang langsung pada perangkat Android.

## 5. Akun Uji

Akun berikut digunakan untuk pengujian sistem.

| Peran     | Username / Nomor HP | Password       |
| --------- | ------------------- | -------------- |
| Manajer   | [ISI AKUN]          | [ISI PASSWORD] |
| Kasir     | [ISI AKUN]          | [ISI PASSWORD] |
| Pelanggan | [ISI NOMOR HP]      | [ISI PASSWORD] |

**Catatan:** Gunakan akun khusus pengujian. Jangan menggunakan password akun pribadi. Jika akun demo belum dibuat, buat akun terlebih dahulu sebelum pengujian.

## 6. Letak Berkas

Berikut lokasi beberapa berkas penting dalam repository:

| Berkas                 | Lokasi                                  |
| ---------------------- | --------------------------------------- |
| Migrasi database       | `Cafesenja/database/migrations/`        |
| Seeder                 | `Cafesenja/database/seeders/`           |
| Impor data awal        | [ISI LOKASI FILE IMPOR CSV]             |
| API pelanggan          | `Cafesenja/routes/api.php`              |
| Controller API         | `Cafesenja/app/Http/Controllers/Api/`   |
| Middleware             | `Cafesenja/app/Http/Middleware/`        |
| Model                  | `Cafesenja/app/Models/`                 |
| Aplikasi mobile        | `kafe-senja-mobile/`                    |
| Konfigurasi alamat API | `kafe-senja-mobile/src/services/api.ts` |

Perintah untuk menjalankan seeder:

```bash
php artisan db:seed
```

Jika menggunakan seeder tertentu:

```bash
php artisan db:seed --class=NamaSeeder
```

## 7. Keputusan Anda

Beberapa keputusan dalam pengembangan sistem:

1. Sistem dibagi menjadi aplikasi web dan aplikasi mobile.
2. Laravel digunakan sebagai backend untuk mengelola proses dan data.
3. Ionic React digunakan untuk mengembangkan aplikasi pelanggan.
4. Pelanggan melakukan login sebelum mengakses proses pemesanan.
5. Pelanggan dapat memilih menu, jumlah pesanan, nomor meja, dan metode pembayaran.
6. Setelah pesanan berhasil dibuat, pelanggan diarahkan ke halaman riwayat pesanan atau struk.
7. Data pesanan pelanggan disimpan dan dapat diakses kembali melalui halaman riwayat.
8. Pelanggan tetap dalam keadaan login sampai menekan tombol Logout.

### Penanganan Data Awal

Data awal diperiksa dan disesuaikan dengan kebutuhan sistem sebelum digunakan. Penyesuaian dilakukan agar data yang digunakan lebih teratur dan sesuai dengan struktur database.

[Sesuaikan penjelasan ini dengan proses pembersihan atau perbaikan data yang benar-benar dilakukan.]

## 8. Lembar Self-Check

Tabel berikut digunakan untuk memeriksa fitur berdasarkan 14 butir penerimaan pada Lampiran A.

| No. | Klaim                 | Langkah Uji Singkat | Status        |
| --- | --------------------- | ------------------- | ------------- |
| 1   | [Butir penerimaan 1]  | [Langkah pengujian] | [Sudah/Belum] |
| 2   | [Butir penerimaan 2]  | [Langkah pengujian] | [Sudah/Belum] |
| 3   | [Butir penerimaan 3]  | [Langkah pengujian] | [Sudah/Belum] |
| 4   | [Butir penerimaan 4]  | [Langkah pengujian] | [Sudah/Belum] |
| 5   | [Butir penerimaan 5]  | [Langkah pengujian] | [Sudah/Belum] |
| 6   | [Butir penerimaan 6]  | [Langkah pengujian] | [Sudah/Belum] |
| 7   | [Butir penerimaan 7]  | [Langkah pengujian] | [Sudah/Belum] |
| 8   | [Butir penerimaan 8]  | [Langkah pengujian] | [Sudah/Belum] |
| 9   | [Butir penerimaan 9]  | [Langkah pengujian] | [Sudah/Belum] |
| 10  | udah                  | [Langkah pengujian] | [Sudah/Belum] |
| 11  | [Butir penerimaan 11] | [Langkah pengujian] | [Sudah/Belum] |
| 12  | [Butir penerimaan 12] | [Langkah pengujian] | [Sudah/Belum] |
| 13  | [Butir penerimaan 13] | [Langkah pengujian] | [Sudah/Belum] |
| 14  | [Butir penerimaan 14] | [Langkah pengujian] | [Sudah/Belum] |

### Fitur Opsional yang Dikerjakan

- [ISI FITUR OPSIONAL YANG SUDAH SELESAI]
- [ISI FITUR OPSIONAL LAINNYA]

## 9. Belum Selesai / Keterbatasan

Beberapa bagian sistem yang masih memiliki keterbatasan:

1. Aplikasi mobile pelanggan masih dijalankan melalui browser menggunakan Ionic Serve.
2. Proses build aplikasi Android melalui Android Studio belum diselesaikan.
3. File APK belum tersedia sehingga aplikasi belum dapat dipasang langsung pada perangkat Android.
4. Pengujian aplikasi melalui perangkat Android belum dilakukan.

Pengembangan selanjutnya adalah menyelesaikan proses build Android dan melakukan pengujian aplikasi pada perangkat Android.

## 10. Referensi dan Bantuan

Referensi dan alat bantu yang digunakan selama pengembangan:

1. Dokumentasi Laravel: [https://laravel.com/docs](https://laravel.com/docs)
2. Dokumentasi Ionic: [https://ionicframework.com/docs](https://ionicframework.com/docs)
3. Dokumentasi React: [https://react.dev](https://react.dev)
4. Dokumentasi Capacitor: [https://capacitorjs.com/docs](https://capacitorjs.com/docs)
5. Dokumentasi MySQL: [https://dev.mysql.com/doc/](https://dev.mysql.com/doc/)
6. Visual Studio Code sebagai editor pengembangan.
7. ChatGPT sebagai alat bantu memahami kode, debugging, dan pengembangan sistem.

---

**Project:** Sistem Informasi Kedai Kopi Senja
**Jenis Aplikasi:** Web dan Mobile (pengembangan)
**Framework Backend:** Laravel
**Framework Mobile:** Ionic React
**Database:** MySQL
**Repository:** [https://github.com/syafitrioktaviani887-bit/UKK-KAFE-SENJA](https://github.com/syafitrioktaviani887-bit/UKK-KAFE-SENJA)
