# Keuangan Keluarga

Aplikasi pencatatan dan pengelolaan keuangan keluarga berbasis web. Aplikasi ini membantu keluarga mencatat transaksi, memantau saldo, mengelola kepemilikan dana pada setiap wallet, serta melihat kondisi keuangan keluarga dalam satu tempat.

## Fitur Utama

### 1. Dashboard dan saldo
- Melihat ringkasan kondisi keuangan keluarga.
- Memantau saldo dan informasi keuangan melalui dashboard.
- Melihat informasi saldo secara terpisah melalui halaman saldo.

### 2. Wallet dan kepemilikan dana
- Membuat dan mengelola beberapa wallet, misalnya rekening bank, uang tunai, atau dompet digital.
- Menentukan anggota keluarga yang memiliki dana pada setiap wallet.
- Mencatat saldo awal wallet dan pembagian saldo awal kepada masing-masing pemilik.
- Mengaktifkan atau menonaktifkan wallet.
- Memantau saldo berdasarkan wallet dan pemilik dana.

### 3. Pencatatan transaksi
- Mencatat pemasukan dan pengeluaran.
- Mencatat perpindahan dana antar-wallet.
- Mencatat perpindahan kepemilikan dana di dalam wallet yang sama.
- Mengatur kategori transaksi.
- Mengalokasikan nominal transaksi kepada anggota keluarga yang terkait.
- Mengubah dan menghapus transaksi dengan tetap menerapkan validasi saldo.

### 4. Import transaksi
- Mengimpor transaksi secara massal dari file Excel atau CSV.
- Memetakan kolom tanggal, keterangan, nominal, wallet, pemilik dana, dan kategori.
- Meninjau data sebelum disimpan.
- Memeriksa kemungkinan transaksi duplikat berdasarkan tanggal, wallet, dan nominal.
- Menampilkan peringatan agar data yang perlu diperiksa dapat ditinjau sebelum konfirmasi import.

### 5. Hutang dan piutang
- Mencatat hutang dan piutang antaranggota keluarga maupun dengan pihak luar.
- Menyimpan informasi pihak terkait, nominal, tanggal, dan jatuh tempo.
- Memantau status pelunasan.
- Mencatat pembayaran hutang atau piutang.

### 6. Perencanaan keuangan
- Membuat rencana pemasukan.
- Membuat rencana pengeluaran.
- Menghubungkan realisasi pemasukan dengan transaksi.
- Membuat target tabungan dan menghubungkannya dengan transaksi terkait.

### 7. Laporan
- Melihat laporan keuangan keluarga.
- Melihat mutasi setiap wallet.
- Melihat mutasi keuangan secara keseluruhan.
- Melihat ringkasan transaksi berdasarkan kategori.

### 8. Pengelolaan akun dan data
- Mengelola profil pengguna.
- Mengelola kategori transaksi.
- Mengelola data dalam lingkup keluarga pengguna yang sedang masuk.
- Menyediakan fitur reset data melalui halaman khusus.

## Teknologi

Aplikasi ini dibangun menggunakan:
- **PHP** (kompatibilitas proyek: PHP 7.2.5 atau lebih baru sesuai konfigurasi Composer).
- **Laravel 7** sebagai framework aplikasi.
- **MySQL** sebagai basis data (sesuaikan koneksi melalui konfigurasi environment).
- **Laravel Excel / PhpSpreadsheet** untuk membaca file Excel dan CSV.

## Persyaratan

Pastikan lingkungan pengembangan telah menyediakan:
- PHP sesuai persyaratan pada `composer.json`.
- Composer.
- Database yang didukung Laravel, seperti MySQL.
- Ekstensi PHP yang dibutuhkan Laravel dan PhpSpreadsheet.

## Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/simfinance/keuangan-keluarga.git
   cd keuangan-keluarga
   ```

2. Install dependency:

   ```bash
   composer install
   ```

3. Buat file environment:

   ```bash
   cp .env.example .env
   ```

   Pada Windows, file `.env.example` dapat disalin secara manual menjadi `.env`.

4. Atur koneksi database pada file `.env`, terutama:
   - `DB_DATABASE`
   - `DB_USERNAME`
   - `DB_PASSWORD`

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

7. Jalankan aplikasi untuk lingkungan pengembangan:

   ```bash
   php artisan serve
   ```

   Buka alamat lokal yang ditampilkan oleh Artisan pada browser.

## Catatan Pengelolaan Saldo

- Saldo wallet dan saldo masing-masing pemilik dana merupakan bagian penting dari pencatatan transaksi.
- Transaksi pengeluaran harus memenuhi pemeriksaan kecukupan saldo pemilik dana agar saldo tidak menjadi negatif.
- Pemilik dana yang belum tercatat pada wallet dapat didaftarkan ketika transaksi tertentu diproses, dengan saldo awal Rp0; pemeriksaan kecukupan saldo tetap berlaku.
- Perpindahan dana antar-wallet dan perpindahan kepemilikan dana memiliki validasi tersendiri.
- Import transaksi menggunakan alur layanan transaksi aplikasi agar validasi transaksi tetap diterapkan.

## Keamanan dan Penggunaan

- Halaman pengelolaan utama berada di balik autentikasi pengguna.
- Data transaksi dan wallet dibatasi berdasarkan keluarga pengguna yang sedang masuk.
- Jangan membagikan file `.env` atau kredensial database ke repository publik.
- Lakukan backup database secara berkala, terutama sebelum menjalankan proses reset atau perubahan data dalam jumlah besar.

## Status Dokumentasi

README ini menjelaskan tujuan aplikasi, fitur yang tersedia pada kode aplikasi, teknologi, dan langkah dasar instalasi. Detail konfigurasi server produksi, kebijakan backup, serta alur deployment perlu disesuaikan dengan lingkungan tempat aplikasi dijalankan.
