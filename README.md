# Sistem Tiket Bioskop

Aplikasi web sederhana untuk memesan tiket bioskop, dibuat dengan PHP native dan konsep dasar OOP. Tugas UAS Pemrograman Web.

## Fitur
- Form pemesanan: nama pembeli, judul film, jam tayang (13:00, 16:15, 19:30), jenis studio, jumlah tiket, dan uang bayar
- Harga per studio: Regular Rp 40.000, VIP Rp 65.000, IMAX Rp 85.000
- Diskon 10% untuk pembelian 4 tiket atau lebih
- Pengecekan pembayaran: kurang (gagal), lebih (ada kembalian), atau pas
- Nomor kursi dibuat otomatis (A1, A2, A3, ...)
- Riwayat pesanan disimpan di session, dengan tombol reset

## Struktur File
| File | Fungsi |
|---|---|
| `classes/OrderTiket.php` | Class `OrderTiket` (property private, getter/setter, perhitungan harga dan pembayaran) |
| `process.php` | Validasi input, membuat object, menyimpan hasil ke session |
| `index.php` | Form, notifikasi, dan tabel riwayat (Bootstrap 5) |
| `PANDUAN_PRESENTASI.md` | Panduan demonstrasi video presentasi |

## Konsep yang Digunakan
- OOP: class, object, property private, encapsulation, method
- Percabangan: `if-else`, `switch-case`
- Perulangan: `for`, `foreach`
- Session PHP

## Cara Menjalankan
1. Salin folder proyek ke `htdocs` (XAMPP).
2. Jalankan Apache.
3. Buka `http://localhost/nama-folder/index.php`.

## Pembuat
Nama: Muhammad Fahmi Almakhrizi
NIM: 701250126