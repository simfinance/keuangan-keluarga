# Paket Perbaikan Alur Transaksi — Aplikasi Keuangan Keluarga

## File dan lokasi tujuan

- `app/Services/TransactionService.php` → ganti service transaksi saat ini.
- `app/Wallet.php` → ganti model Wallet agar saldo mencakup transfer keluar dan masuk.
- `app/WalletOwner.php` → model pemilik wallet dengan saldo per anggota yang memperhitungkan transfer masuk berdasarkan `destination_wallet_id`.
- `resources/views/transaction/create.blade.php` → form transaksi untuk tambah/edit, pemetaan hutang-piutang, dan transfer antarwallet milik anggota yang sama.

## Perubahan utama

1. Transaksi pembayaran hutang/piutang tidak dapat diedit atau dihapus lewat menu transaksi biasa.
2. Transaksi hutang/piutang asal yang sudah memiliki riwayat pembayaran tidak dapat diedit atau dihapus. Jika belum ada pembayaran, transaksi asal masih dapat diubah atau dihapus.
3. Validasi arah hutang/piutang diselaraskan dengan alokasi penerima/sumber dana.
4. Hutang internal dapat dipakai pada transfer antarwallet dan perubahan kepemilikan dalam wallet yang sama, dengan debitur/kreditur yang harus sesuai alokasi.
5. Transfer antarwallet milik anggota yang sama diperbolehkan selama tidak dicatat sebagai hutang kepada diri sendiri.
6. Saldo wallet menghitung saldo awal + pemasukan − pengeluaran − transfer keluar + transfer masuk.
7. Form edit menggunakan route update dan memuat kembali data transaksi.

## Pemeriksaan yang dilakukan

- `php -l` pada `TransactionService.php`, `Wallet.php`, dan `WalletOwner.php`.
- `node --check` pada JavaScript form setelah ekspresi Blade `@json` dinormalisasi untuk pemeriksaan sintaks.
- Smoke checks untuk guard riwayat pembayaran, validasi debt/allocation, saldo transfer, edit route, dan skenario saldo sederhana.

Pemeriksaan ini **bukan** pengujian integrasi Laravel/database. Sebelum dipasang pada aplikasi aktif, buat backup dan uji skenario transaksi di database pengembangan. `WalletOwner.php` disusun dari struktur relasi yang tersedia dalam konteks; jika file model yang ada di aplikasi memiliki method tambahan, gabungkan method tersebut sebelum mengganti file.
