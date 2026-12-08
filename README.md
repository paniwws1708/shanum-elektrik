# Shanum Elektrik: Sistem Manajemen Inventory dan Kasir

Aplikasi web kasir dan inventaris untuk Toko Shanum Elektrik (peralatan listrik dan ATK).
Proyek Ujian Akhir Semester mata kuliah Framework Pemrograman Web, Kelompok 4.
Dosen pengampu: Kamal Prihandani.


## Anggota Kelompok
| Nama | NIM |
|---|---|
| Hafidz Rasyid | 2410631170140 |
| Sri Bintang Pamungkas | 2410631170110 |
| Stevani Eka Putri Gultom | 2410631170049 |
| Sarah Nur Faiza | 2410631170108 |
| Destria Ayu Lestari | 2410631170016 |

## Teknologi
Laravel 12, PHP 8.2+, MySQL, Blade, Tailwind CSS, Alpine.js, Vite.

## Aplikasi Online
[https://shanum-elektrik.my.id]

## Peran Pengguna
| Peran | Akses |
|---|---|
| Admin | Seluruh fitur: dashboard, pengguna, barang, transaksi, keuangan, laporan, log aktivitas |
| Kasir | Dashboard kasir, transaksi baru (POS), riwayat dan detail transaksi miliknya, struk |
| Staff Barang | Data barang, kategori, supplier, barang masuk, riwayat stok, barang rusak dan retur, permintaan restock |

## Fitur Utama
- Login, logout, profil, dan ubah kata sandi
- Kelola pengguna dan peran oleh Admin
- Data barang, kategori, dan supplier (CRUD dengan validasi)
- Barang masuk dan riwayat stok otomatis
- Transaksi kasir (POS), riwayat, dan struk
- Barang rusak dan retur dengan unggah foto bukti
- Keuangan dan laporan (PDF dan Excel), serta log aktivitas

## Kebutuhan Sistem
- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (misalnya melalui Laragon atau XAMPP)

## Cara Instalasi
1. Clone repositori:
   ```
   git clone [isi URL repositori]
   cd shanum-elektrik
   ```
2. Pasang dependensi PHP dan JavaScript:
   ```
   composer install
   npm install
   ```
3. Salin file konfigurasi:
   ```
   copy .env.example .env
   ```
   (di Linux/Mac: `cp .env.example .env`)
4. Buat database kosong di MySQL, lalu ubah bagian database di file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=shanum_elektrik
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Buat kunci aplikasi:
   ```
   php artisan key:generate
   ```
6. Buat tabel dan isi data contoh:
   ```
   php artisan migrate --seed
   ```
7. Hubungkan folder penyimpanan foto:
   ```
   php artisan storage:link
   ```
8. Jalankan aplikasi (dua terminal terpisah):
   ```
   npm run dev
   php artisan serve
   ```
9. Buka `http://127.0.0.1:8000` di browser.

## Akun Uji
| Peran | Email | Password |
|---|---|---|
| Admin | admin@toko.com | pw: password |
| Staff Barang | staff@toko.com | pw: password |
| Kasir | kasir@toko.com | pw: 12345678 |

Akun di atas hanya untuk pengembangan dan penilaian. Untuk penggunaan nyata, ganti
kata sandi atau buat akun Admin baru.

## Masalah Umum
- **Foto tidak tampil:** jalankan `php artisan storage:link`.
- **Tampilan tidak berstyle:** pastikan `npm run dev` berjalan, atau jalankan `npm run build`.
- **Error saat `migrate`:** pastikan MySQL sudah menyala, database sudah dibuat, dan data di `.env` benar.

## Catatan
Data awal hanya contoh. Sebelum dipakai sungguhan, kosongkan data contoh dan
buat akun Admin sendiri.
