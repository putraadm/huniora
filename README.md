# Huniora

Huniora adalah aplikasi web untuk membantu pemilik atau pengelola kos mengelola kamar dan menampilkan katalog kepada calon penyewa. Cakupan produk yang direncanakan meliputi autentikasi, pengelolaan kamar dan penghuni, kontrak sewa, tagihan dan pembayaran, operasional, serta katalog publik. README ini menjelaskan cakupan fitur tersebut sekaligus menandai bagian yang sudah tersedia dan yang masih direncanakan.

> **Penting:** Status di bawah menggambarkan implementasi aplikasi saat ini. Fitur yang berstatus **Belum tersedia** adalah kebutuhan produk yang direncanakan, bukan fungsi yang sudah bisa digunakan.

## Fitur saat ini

- Halaman publik untuk melihat katalog dan detail kamar.
- Pengelolaan kamar: tipe, lantai, ukuran, harga bulanan, deposit, status, deskripsi, fasilitas kamar, dan foto.
- Pengelolaan tipe kamar dan fasilitas (fasilitas kamar atau fasilitas umum).
- Pengelolaan akun pengguna.
- Pengaturan profil, tampilan, keamanan, dan autentikasi dua langkah yang disediakan Fortify.
- Antarmuka interaktif menggunakan Livewire dan Flux UI.

## Kebutuhan fungsional dan status implementasi

Berikut cakupan lengkap fungsi produk, termasuk fitur yang belum diimplementasikan.

| Modul | Kebutuhan fungsional | Status |
| --- | --- | --- |
| Autentikasi dan akun | Login/logout menggunakan email dan kata sandi; reset kata sandi melalui email; verifikasi email; pembatasan percobaan login; pengubahan profil dan kata sandi; autentikasi dua langkah. Akun pengelola dibuat melalui halaman pengguna. Hak akses berbeda untuk pemilik, admin, dan penghuni serta akun penghuni yang dibuat dari proses sewa juga termasuk dalam cakupan produk. | **Sebagian tersedia.** Login menggunakan email (bukan nomor telepon), reset kata sandi, verifikasi, pembatasan login, pengaturan akun, dan 2FA tersedia. Halaman kelola pengguna tersedia. Peran/otorisasi terpisah dan alur pembuatan akun penghuni belum tersedia. |
| Kamar, tipe, fasilitas | Membuat, melihat, mengubah, dan menghapus kamar; mengatur nomor, lantai, ukuran, harga, deposit, deskripsi, status tersedia/terisi/perawatan/nonaktif, dan visibilitas publik; mengelola tipe kamar dan fasilitas; menautkan fasilitas ke kamar; mengunggah beberapa foto, memilih foto utama, dan menyusun urutan foto; mencari serta memfilter daftar kamar. | **Sebagian tersedia.** CRUD kamar, tipe, fasilitas, foto, status, publikasi, pencarian nomor kamar, dan filter admin tersedia. Harga dasar tipe dan pengaturan urutan foto belum tersedia. Filter katalog publik belum selaras dengan kolom data saat ini. |
| Penghuni | Mengelola identitas, NIK, kontak, alamat, pekerjaan/instansi, kontak darurat, dokumen identitas privat, status calon/aktif/mantan, riwayat sewa/tagihan/tiket, serta daftar hitam dengan alasan. | **Belum tersedia.** |
| Sewa dan kontrak | Membuat booking untuk kamar tersedia; menghubungkan penghuni dan kamar; menetapkan tanggal mulai, durasi, harga, dan deposit; mencegah dua sewa aktif pada kamar yang sama; mengelola status booking/aktif/selesai/dibatalkan; check-in/check-out; menghitung pengembalian deposit; memperpanjang sewa dan mengubah harga periode baru; mencetak kontrak; memberi pengingat akhir sewa; serta mencatat pindah kamar. | **Belum tersedia.** |
| Tagihan dan pembayaran | Membuat tagihan sewa bulanan terjadwal; merinci sewa, utilitas, denda, dan biaya lain; menerima pembayaran manual; mendukung Midtrans Snap; memverifikasi webhook dan mencegah pemrosesan notifikasi ganda; mencatat status tagihan dan pembayaran sebagian; menerapkan denda; mencatat pembayaran deposit; membuat pemasukan otomatis saat tagihan lunas; serta menerbitkan dan mengirim kuitansi/invoice. | **Belum tersedia.** Integrasi Midtrans dan konfigurasi kredensialnya tidak tersedia. |
| Keuangan | Mencatat pemasukan non-sewa dan pengeluaran berdasarkan kategori, tanggal, nominal, serta bukti; mengelola kategori; membuat laporan bulanan/tahunan pemasukan, pengeluaran, dan laba; mengekspor laporan; melihat tunggakan dan tingkat hunian. | **Belum tersedia.** |
| Komplain dan pemeliharaan | Membuat tiket komplain/perbaikan oleh penghuni atau admin; melampirkan foto; mengelola status dan prioritas; menyimpan riwayat tanggapan; menghubungkan biaya perbaikan ke pengeluaran; serta menjadwalkan pemeliharaan berkala. | **Belum tersedia.** |
| Situs publik dan katalog | Menampilkan landing page, keunggulan, fasilitas umum, lokasi, kontak dan FAQ; menampilkan kartu kamar dengan harga, foto, fasilitas dan status; melihat detail dan galeri; memfilter tipe, rentang harga, fasilitas dan ketersediaan; menghubungi pengelola melalui WhatsApp dengan pesan kamar; mengirim inquiry/survei; serta mendukung SEO dasar dan tampilan responsif. | **Sebagian tersedia.** Landing/katalog, halaman detail, galeri, dan tautan WhatsApp tersedia. Inquiry belum tersedia. Kontrol filter katalog ada, tetapi implementasinya perlu diselaraskan dan diuji sebelum diandalkan. Daftar katalog juga belum memfilter kamar berdasarkan pengaturan publikasi, sehingga jangan masukkan data yang belum boleh dilihat pengunjung. |

## Teknologi

- PHP 8.3 atau lebih baru dan Laravel 13.
- Livewire 4, Flux UI, Tailwind CSS 4, serta Vite Plus.

## Persyaratan

- PHP 8.3+ beserta ekstensi PHP yang dibutuhkan Laravel.
- Composer.
- Bun (digunakan oleh skrip setup dan aset frontend).

## Instalasi dan menjalankan aplikasi

Perintah berikut ditujukan untuk PowerShell di Windows.

1. Pastikan `database/database.sqlite` tersedia jika menggunakan SQLite:

   ```powershell
   if (-not (Test-Path database\database.sqlite)) {
       New-Item -ItemType File database\database.sqlite | Out-Null
   }
   ```

2. Jalankan skrip setup proyek. Skrip ini memasang dependensi, menyiapkan `.env` dan `APP_KEY` bila diperlukan, menjalankan migrasi, memasang dependensi frontend, lalu membangun aset:

   ```powershell
   composer run setup
   ```

3. Periksa dan sesuaikan `.env`, khususnya `APP_NAME`, `APP_URL`, dan konfigurasi database. Nilai bawaan memakai SQLite dan mail driver `log`.

4. Buat data awal contoh (akun demo pengelola, tipe kamar, fasilitas, dan kamar):

   ```powershell
   php artisan db:seed
   ```

   Seeder membuat akun demo dengan kredensial pengembangan yang ditentukan di kode seeder. Gunakan hanya secara lokal, lalu ganti kredensial sebelum aplikasi dipakai bersama atau dipasang ke server.

5. Siapkan tautan penyimpanan publik agar foto kamar yang diunggah dapat ditampilkan:

   ```powershell
   php artisan storage:link
   ```

6. Jalankan server aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka URL lokal yang ditampilkan Artisan (umumnya `http://127.0.0.1:8000`). Alamat ini hanya untuk komputer lokal, bukan URL deployment. Untuk pengembangan frontend dengan hot reload, jalankan perintah berikut di terminal terpisah:

   ```powershell
   bun run dev
   ```

Untuk memakai MySQL atau database lain, ubah variabel `DB_*` di `.env` dan pastikan databasenya sudah dibuat sebelum menjalankan `php artisan migrate`.

## Panduan penggunaan

### Pengunjung

- Buka `/` untuk melihat halaman katalog.
- Pilih kartu kamar untuk membuka halaman detail kamar (`/kamar/{slug}`).
- Kamar hanya dapat dibuka melalui halaman detail bila ditandai untuk dipublikasikan.
- Halaman detail menampilkan informasi kamar, fasilitas, foto, dan tautan untuk menanyakan kamar melalui WhatsApp.

**Catatan katalog:** halaman berisi kontrol pencarian dan filter, tetapi implementasi filter saat ini belum selaras sepenuhnya dengan kolom model/database. Jangan mengandalkan pencarian/filter untuk menyaring hasil secara akurat. Daftar katalog saat ini juga belum mengecualikan kamar yang tidak dipublikasikan, meskipun halaman detail menolak kamar tersebut. Jangan menyimpan data yang belum boleh dilihat pengunjung sampai perilaku ini diperbaiki.

### Pengelola

Masuk melalui `/login` dengan akun yang telah dibuat. Dashboard dan halaman data kamar, tipe, fasilitas, serta pengguna mensyaratkan login dan email terverifikasi. Pengaturan profil mensyaratkan login; pengaturan keamanan juga meminta konfirmasi kata sandi.

| Halaman | URL | Kegunaan |
| --- | --- | --- |
| Dashboard | `/dashboard` | Halaman dashboard |
| Kamar | `/rooms` | Mencari, memfilter, menambah, mengubah, dan menghapus kamar |
| Tipe kamar | `/room-types` | Mengelola tipe kamar |
| Fasilitas | `/facilities` | Mengelola fasilitas kamar dan fasilitas umum |
| Pengguna | `/users` | Menambah, mengubah, mengaktifkan, atau menghapus akun pengguna |
| Profil | `/settings/profile` | Mengubah informasi profil |
| Keamanan | `/settings/security` | Pengaturan keamanan akun |
| Tampilan | `/settings/appearance` | Pengaturan tampilan |

Untuk menambahkan kamar:

1. Buat tipe kamar di **Tipe Kamar** jika tipe yang diperlukan belum tersedia.
2. Tambahkan fasilitas di **Fasilitas**. Gunakan scope **Fasilitas Kamar** untuk fasilitas yang dapat dipilih pada kamar; scope **Fasilitas Umum** digunakan untuk fasilitas properti secara umum.
3. Buka **Kamar** → **Tambah**, lalu isi nomor kamar, tipe, harga, status, dan informasi lain.
4. Pilih fasilitas kamar dan unggah foto. Foto maksimal 5 MB per file; pilih foto utama sebelum menyimpan.
5. Aktifkan **Tampilkan di Halaman Depan** jika kamar hendak ditampilkan pada katalog publik.

Kamar berstatus terisi tidak dapat dihapus melalui halaman pengelolaan. Tipe kamar yang masih digunakan juga tidak dapat dihapus.

### Fitur yang belum tersedia

Pengelolaan data penghuni dan kontrak sewa, siklus tagihan, pembayaran (termasuk Midtrans), pencatatan transaksi, tiket komplain/perbaikan, inquiry publik, serta laporan keuangan belum tersedia sebagai alur aplikasi.