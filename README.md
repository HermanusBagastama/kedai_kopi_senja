# Kedai Kopi Senja

## 1. Ringkasan

Kedai Kopi Senja merupakan aplikasi manajemen kedai kopi berbasis web yang dikembangkan untuk membantu pemilik kedai dalam mengelola operasional sehari-hari. Sistem ini dibuat berdasarkan permasalahan pencatatan pesanan yang masih dilakukan secara manual, kesulitan memantau stok bahan baku ketika kedai ramai, serta kesulitan menghitung biaya dan keuntungan setiap menu akibat perubahan harga bahan. Aplikasi menyediakan pengelolaan bahan baku, menu, resep, stok, pesanan, perhitungan harga, dan laporan. Kasir dapat mengelola pesanan pelanggan, sedangkan Manajer dapat mengelola data operasional, stok bahan baku, resep, dan memantau laporan. Sistem juga dilengkapi fitur import data awal melalui CSV dan integrasi layanan Supplier untuk memperoleh informasi harga bahan baku.

## 2. Teknologi

| Teknologi | Penggunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 13 | Framework pengembangan aplikasi web |
| MySQL | Database penyimpanan data |
| Blade Template Engine | Membuat tampilan halaman web |
| HTML | Struktur halaman web |
| CSS Custom | Styling dan desain antarmuka |
| JavaScript | Interaksi pada halaman web |

Aplikasi menggunakan Laravel untuk pengelolaan backend, routing, autentikasi, database, dan validasi. Blade digunakan sebagai template engine untuk menampilkan halaman web. Tampilan dibuat menggunakan CSS custom agar desain dapat disesuaikan dengan kebutuhan aplikasi tanpa menggunakan Bootstrap.

## 3. Cara Menjalankan Server

### A. Persiapan

Perangkat yang digunakan:
- Windows
- PHP
- Composer
- MySQL
- Visual Studio Code

Pastikan PHP, Composer, dan MySQL sudah terpasang dan dapat digunakan melalui terminal.

### B. Clone repository

```bash
git clone <repository-url>
```

Masuk ke folder project:

```bash
cd kafe-senja
```

### C. Install dependency

```bash
composer install
```

### D. Konfigurasi environment

Salin file `.env.example` menjadi `.env`.

PowerShell:

```powershell
Copy-Item .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_kafe_senja
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password MySQL dengan konfigurasi perangkat yang digunakan.

### E. Membuat database

Buat database MySQL dengan nama:

```text
db_kafe_senja
```

### F. Generate application key

```bash
php artisan key:generate
```

### G. Migrasi database

```bash
php artisan migrate
```

Perintah ini digunakan untuk membuat tabel database sesuai migration yang tersedia.

### H. Seeder data demo

Jalankan seeder untuk membuat data pengguna awal:

```bash
php artisan db:seed
```

### I. Konfigurasi layanan Supplier

Konfigurasi alamat layanan Supplier dan API key sesuai konfigurasi yang digunakan pada aplikasi.

API key harus diisi sesuai informasi layanan yang disediakan untuk UKK.

### J. Menjalankan server

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

## 4. Cara Memasang APK

Aplikasi ini dikembangkan dalam bentuk web desktop menggunakan Laravel dan Blade.

APK pelanggan tidak dikembangkan dalam project ini.

## 5. Akun Uji

Akun pengguna disiapkan melalui database seeder.

| Peran | Username | Password |
|---|---|---|
| Manajer | (isi username demo) | (isi password demo) |
| Kasir | (isi username demo) | (isi password demo) |

Akun digunakan untuk menguji hak akses masing-masing pengguna.

Password akun demo hanya digunakan untuk pengujian aplikasi.

## 6. Letak Berkas

| Berkas / Folder | Keterangan |
|---|---|
| `database/migrations/` | Berkas migrasi database |
| `database/seeders/` | Seeder data awal dan pengguna demo |
| `database/seeders/UserSeeder.php` | Seeder pengguna |
| `app/Models/` | Model aplikasi |
| `app/Http/Controllers/` | Controller aplikasi |
| `app/Http/Controllers/ImportController.php` | Controller import data CSV |
| `routes/web.php` | Routing aplikasi web |
| `resources/views/` | Tampilan Blade |
| `resources/views/layouts/` | Layout utama aplikasi |
| `public/` | Asset publik aplikasi |

Perintah untuk menjalankan seeder:

```bash
php artisan db:seed
```

Perintah untuk menjalankan migrasi:

```bash
php artisan migrate
```

## 7. Keputusan Anda

### Data awal CSV

Data awal dari klien diimpor melalui fitur import CSV.

Penanganan data dilakukan dengan menyesuaikan satuan bahan ke satuan dasar yang digunakan sistem, yaitu gram (g), mililiter (ml), dan pcs.

Konversi satuan dilakukan agar jumlah stok, takaran resep, dan harga bahan dapat dihitung secara konsisten.

Nama bahan yang tidak sesuai pada data resep perlu dicocokkan dengan data bahan yang tersedia. Bahan yang tidak terdaftar pada data bahan tidak digunakan dalam resep hasil import.

Batas minimum stok awal bahan ditetapkan sebesar 0.

### Hak akses pengguna

Hak akses dibedakan berdasarkan role:

- Kasir: membuat pesanan, mengelola status pesanan, melihat menu, dan melakukan pembatalan sesuai aturan.
- Manajer: mengelola bahan baku, menu, resep, stok masuk, dan laporan.

Pembatasan akses dilakukan melalui autentikasi dan middleware berdasarkan role pengguna.

### Penyimpanan transaksi

Data transaksi disimpan agar informasi pesanan, harga, subtotal, service charge, pajak, dan total transaksi tetap sesuai dengan kondisi saat transaksi dibuat.

### Pengelolaan data

Data yang telah digunakan dalam transaksi tidak dihapus secara sembarangan agar riwayat transaksi dan keterkaitan data tetap terjaga.

## 8. Lembar Self-Check

| No. | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Kelola bahan, menu, dan resep | Ya* | Login Manajer, tambah/edit bahan, menu, dan resep. Uji nama bahan duplikat. |
| 2 | Stok masuk dan batas minimum | Ya* | Tambahkan stok bahan dan ubah batas minimum. Periksa daftar bahan menipis. |
| 3 | Pesanan multi-item dan stok berkurang sesuai resep | Ya* | Buat pesanan beberapa menu dan periksa stok bahan setelah pesanan dibuat. |
| 4 | Pesanan ditolak jika stok tidak cukup | Ya* | Buat pesanan dengan kebutuhan bahan melebihi stok. Periksa pesan penolakan. |
| 5 | Menu otomatis Habis jika bahan tidak cukup untuk satu porsi | Ya* | Periksa status menu ketika bahan tidak mencukupi untuk satu porsi. |
| 6 | Status pesanan berjenjang dan pembatalan | Ya* | Uji perubahan status pesanan dan pembatalan ketika status masih Baru. |
| 7 | Struk, service charge, pajak, dan harga transaksi tetap | Ya* | Buat transaksi, periksa perhitungan, ubah harga menu, lalu periksa kembali transaksi lama. |
| 8 | HPP dan margin per menu | Ya* | Periksa HPP dan margin menu berdasarkan resep serta harga bahan. |
| 9 | Laporan dan pembatasan hak akses | Ya* | Login sebagai Kasir dan Manajer. Uji akses menu manajemen dan laporan. |
| 10 | Import CSV dan normalisasi data | Ya* | Import data CSV, lalu periksa normalisasi satuan, pencocokan bahan, dan bahan yang tidak dikenal. |
| 11 | Integrasi Supplier dan fallback harga | Ya* | Periksa pembaruan harga Supplier serta penggunaan harga terakhir ketika layanan tidak tersedia. |
| 12 | Akun pelanggan melalui APK | Tidak | APK pelanggan tidak dikembangkan. |
| 13 | Pesanan pelanggan melalui APK | Tidak | APK pelanggan tidak dikembangkan. |
| 14 | Monitoring status dan struk melalui APK | Tidak | APK pelanggan tidak dikembangkan. |

\* Klaim fitur web berdasarkan pengerjaan yang telah dilakukan. Verifikasi akhir dilakukan melalui pengujian aplikasi sebelum demo UKK.

## 9. Belum Selesai / Keterbatasan

- APK pelanggan tidak dikembangkan.
- Fitur penerimaan pesanan melalui APK pelanggan tidak tersedia.
- Pemantauan status pesanan pelanggan melalui APK tidak tersedia.
- Fitur opsional UKK belum dikerjakan dan akan dievaluasi setelah fitur wajib selesai diuji.

## 10. Referensi dan Bantuan

Pengembangan aplikasi dibantu menggunakan AI (ChatGPT) untuk:

- Membantu memahami kebutuhan dan aturan bisnis UKK.
- Membantu merancang struktur database dan relasi antar tabel.
- Membantu pengembangan controller, model, middleware, dan tampilan Blade.
- Membantu memahami kode dan melakukan debugging.
- Membantu menyusun dokumentasi aplikasi.

Kode yang dihasilkan atau disarankan ditinjau, disesuaikan, dan diuji selama proses pengembangan. Pengembang mempelajari fungsi kode agar dapat menjelaskan implementasi aplikasi saat wawancara UKK.

## 11. Alur Penggunaan Aplikasi

### A. Manajer

Manajer bertanggung jawab terhadap pengelolaan data operasional kedai.

Alur penggunaan:

1. Login menggunakan akun Manajer.
2. Mengelola data bahan baku.
3. Mengelola menu yang tersedia.
4. Mengelola resep menu dan takaran bahan.
5. Mencatat stok masuk.
6. Mengelola data operasional lainnya sesuai hak akses.
7. Melihat laporan penjualan dan informasi operasional.

### B. Kasir

Kasir bertanggung jawab terhadap pengelolaan pesanan pelanggan.

Alur penggunaan:

1. Login menggunakan akun Kasir.
2. Melihat menu yang tersedia.
3. Membuat pesanan pelanggan.
4. Menambahkan beberapa menu dalam satu pesanan.
5. Menyimpan transaksi.
6. Mengelola status pesanan sesuai alur yang tersedia.
7. Melakukan pembatalan pesanan sesuai aturan aplikasi.
8. Melihat detail transaksi dan struk.

## 12. Informasi Database

Aplikasi menggunakan MySQL sebagai database untuk menyimpan data operasional.

Database yang digunakan:

```text
db_kafe_senja
```

Struktur database dibentuk menggunakan migration Laravel yang tersedia di:

```text
database/migrations/
```

Migration digunakan untuk membuat tabel, kolom, relasi, dan aturan penyimpanan data sesuai kebutuhan aplikasi.

Untuk membuat database dan tabel pada perangkat baru, jalankan:

```bash
php artisan migrate
```

Untuk mengisi data pengguna demo:

```bash
php artisan db:seed
```

## 13. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur aplikasi berjalan sesuai kebutuhan UKK.

Pengujian meliputi:

- Pengelolaan data bahan baku, menu, dan resep.
- Pengelolaan stok bahan baku.
- Pembuatan pesanan.
- Pengurangan stok otomatis berdasarkan resep.
- Validasi ketersediaan stok.
- Perubahan status pesanan.
- Pembatalan pesanan.
- Perhitungan transaksi.
- Perhitungan HPP dan margin.
- Pembatasan hak akses berdasarkan role.
- Import data CSV.
- Integrasi Supplier dan penanganan ketika layanan tidak tersedia.

Hasil pengujian dicatat pada Lembar Self-Check untuk mengetahui fitur yang telah berhasil diuji dan fitur yang masih memerlukan perbaikan.

Pengujian dilakukan menggunakan akun Manajer dan Kasir sesuai hak akses masing-masing.

## 14. Menjalankan Aplikasi Secara Lokal

Aplikasi dapat dijalankan pada perangkat lokal selama PHP, Composer, dan MySQL tersedia serta database telah dikonfigurasi.

Untuk menjalankan aplikasi:

```bash
php artisan serve
```

Kemudian buka:

```text
http://127.0.0.1:8000
```

Fitur operasional yang menggunakan database lokal dapat digunakan tanpa koneksi internet selama server lokal dan database berjalan.

Fitur yang membutuhkan layanan eksternal, seperti integrasi Supplier, tetap bergantung pada ketersediaan layanan tersebut dan koneksi internet.

## 15. Troubleshooting

### A. Database connection error

Pastikan:

- MySQL sedang berjalan.
- Database `db_kafe_senja` sudah dibuat.
- Konfigurasi database pada file `.env` sesuai.
- Username dan password MySQL benar.

Setelah mengubah konfigurasi environment, jalankan:

```bash
php artisan optimize:clear
```

### B. Migration error

Periksa konfigurasi database dan pastikan database yang digunakan benar.

Untuk menjalankan migration:

```bash
php artisan migrate
```

### C. Login gagal

Pastikan akun pengguna sudah tersedia melalui seeder.

Jalankan:

```bash
php artisan db:seed
```

Periksa username dan password akun demo yang digunakan.

### D. Route atau halaman tidak diperbarui

Jalankan:

```bash
php artisan optimize:clear
```

Kemudian refresh browser.

### E. Server tidak dapat diakses

Pastikan server Laravel sedang berjalan:

```bash
php artisan serve
```

Kemudian buka alamat:

```text
http://127.0.0.1:8000
```

## 16. Catatan Pengembangan

Project ini dikembangkan sebagai aplikasi web untuk memenuhi kebutuhan Uji Kompetensi Keahlian Rekayasa Perangkat Lunak.

Pengembangan dilakukan berdasarkan kebutuhan dan ketentuan UKK, dengan fokus pada fungsi aplikasi, pengelolaan data, validasi, perhitungan, dan pembatasan hak akses.

Fitur yang belum dikembangkan atau belum diverifikasi secara menyeluruh dicatat sebagai keterbatasan atau bagian yang masih memerlukan pengujian.

Dokumentasi ini digunakan sebagai panduan instalasi, konfigurasi, penggunaan, dan pengujian aplikasi Kedai Kopi Senja.
