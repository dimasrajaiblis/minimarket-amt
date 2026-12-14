# Minimarket AMT

Aplikasi manajemen minimarket untuk Jobsheet 5 PT Aksara Media Teknologi. Dibangun dengan CodeIgniter 4, Bootstrap 5, dan MySQL/MariaDB.

## Fitur
- Registrasi dan login dengan dua peran: Owner dan Karyawan.
- Manajemen barang: kode, nama, stok, tanggal kedaluwarsa, harga jual, dan modal.
- Transaksi penjualan, cetak struk, serta pengurangan stok otomatis dalam transaksi database.
- Laporan omzet, modal barang terjual, dan keuntungan kotor.
- Karyawan tidak melihat harga modal/laporan keuntungan serta tidak dapat menambah, mengubah, atau menghapus barang.

## Persyaratan
- PHP 8.1+ dengan ekstensi intl, mbstring, mysqli, json, mysqlnd, xml, curl.
- Composer 2.
- MySQL atau MariaDB.

## Instalasi lokal
1. Buat database MySQL bernama `minimarket_amt`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial database dan `app.baseURL`.
3. Jalankan `composer install`.
4. Jalankan migrasi: `php spark migrate`.
5. Jalankan server: `php spark serve`.
6. Buka `http://localhost:8080/register` dan buat akun pertama. Akun pertama otomatis menjadi Owner. Registrasi selanjutnya otomatis menjadi Karyawan.

## Catatan keamanan dan pengembangan
- Untuk penggunaan nyata, pendaftaran publik sebaiknya dinonaktifkan setelah Owner dibuat dan akun Karyawan dibuat oleh Owner. Mekanisme registrasi awal pada versi tugas ini menetapkan akun pertama sebagai Owner.
- Gunakan HTTPS, ubah konfigurasi development ke production, dan lakukan backup database berkala sebelum deployment.
- Versi ini merupakan fondasi tugas dan tetap perlu pengujian alur, validasi tanggal kedaluwarsa, serta penguatan manajemen akun sebelum dipakai operasional.
