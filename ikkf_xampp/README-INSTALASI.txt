PANDUAN DATABASE IKKF - XAMPP

ISI
- database.sql: membuat database db_ikkf dan 3 tabel
- api/koneksi.php: koneksi PHP ke MySQL
- api/simpan_pesanan.php: menyimpan formulir pesanan
- api/simpan_kontak.php: menyimpan pesan kontak
- api/ulasan.php: menyimpan dan mengambil rating/ulasan
- File HTML IKKF yang sudah disambungkan ke API database

LANGKAH INSTALASI
1. Pastikan XAMPP terpasang.
2. Salin seluruh folder "ikkf_xampp" ke C:\xampp\htdocs\
   Hasilnya: C:\xampp\htdocs\ikkf_xampp\
3. Buka XAMPP Control Panel, klik Start pada Apache dan MySQL.
4. Buka http://localhost/phpmyadmin
5. Pilih tab Import, pilih file database.sql dari folder ikkf_xampp, lalu klik Import/Go.
   Alternatif: buka tab SQL, tempel isi database.sql, lalu jalankan.
6. Buka website melalui:
   http://localhost/ikkf_xampp/index.html
   JANGAN membuka file dengan klik dua kali / file:// karena PHP perlu Apache.
7. Coba kirim formulir Pesan, Kontak, dan Ulasan. Data akan tersimpan di database db_ikkf.

MELIHAT DATA
Di phpMyAdmin pilih database db_ikkf, lalu buka tabel:
- pesanan
- pesan_kontak
- ulasan

PENGATURAN KONEKSI
Default XAMPP umumnya:
host localhost, username root, password kosong.
Jika MySQL Anda memakai password, ubah $pass di api/koneksi.php.

PENTING
- Nomor WhatsApp pada pesan.html dan kontak.html masih contoh 6281234567890.
  Ganti dengan nomor admin IKKF yang benar (format kode negara, tanpa +).
- File menu.html dan halaman lainnya tetap halaman tampilan; data produk saat ini masih ditulis langsung di HTML.
- Simpan cadangan sebelum mengganti folder website yang sudah ada.
