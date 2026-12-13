# Lost & Found Telkom University

**Lost & Found Tel-U** adalah web untuk melaporkan barang hilang dan barang temuan di lingkungan Telkom University, lengkap dengan verifikasi admin dan pengajuan klaim. Tugas Besar Pemrograman Web, **Kelompok 6**.

Dibangun dengan **Laravel 10**, **MySQL** (XAMPP), **Blade + Tailwind CSS 3**, **Alpine.js**, **Vite 4**, dan **Laravel Breeze** untuk autentikasi.

## Kebutuhan

| Komponen | Versi | Sumber |
|---|---|---|
| PHP | 8.1 atau lebih baru | `composer.json` |
| Laravel | 10 | `composer.json` |
| Tailwind CSS | 3 | `package.json` |
| Vite | 4 | `package.json` |
| MySQL | bawaan XAMPP | |
| Composer, Node.js + npm, Git | terpasang di komputer | |

---

## Cara Menjalankan

### 1. Clone dan pasang dependensi

```bash
git clone https://github.com/izanaqi0606-hash/Lost-Found-Telkom-University-by-Kelompok-6.git
cd Lost-Found-Telkom-University-by-Kelompok-6
composer install
npm install
```

### 2. Siapkan konfigurasi

Di Windows (CMD):

```bash
copy .env.example .env
php artisan key:generate
```

(Di macOS/Linux gunakan `cp .env.example .env`.)

Nyalakan **MySQL** di XAMPP, buat database bernama `laravel` lewat phpMyAdmin, lalu pastikan isi `.env` sesuai:

```env
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Isi database dan jalankan

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka **http://127.0.0.1:8000**.

---

## Akun Demo (dari seeder)

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@telkomuniversity.ac.id` | `admin12345` |
| Mahasiswa | `mahasiswa@student.telkomuniversity.ac.id` | `user12345` |

Pengguna baru juga bisa mendaftar sendiri di `/register`. Akun demo hanya untuk uji coba lokal.

## Fitur Utama

- **Pengunjung:** melihat papan laporan aktif, mencari nama barang, deskripsi, atau lokasi, serta memfilter jenis laporan dan kategori.
- **Mahasiswa:** membuat laporan (hilang/temuan) dengan foto, melihat riwayat, mengajukan klaim, menyetujui atau menolak klaim atas laporannya, dan menandai laporan selesai.
- **Admin:** menyetujui, menolak, menyelesaikan, dan menghapus laporan, serta mengelola kategori.
- **Semua akun:** halaman **Profile** untuk mengubah nama dan email, mengganti password, atau menghapus akun.

Hak akses dibatasi dengan middleware `auth` dan `role` (`app/Http/Middleware/RoleMiddleware.php`).

## Alur Laporan dan Klaim

1. Mahasiswa mengirim laporan. Statusnya **pending**.
2. Admin menyetujui (**aktif**, tampil di papan publik) atau menolak (**ditolak**).
3. Pengguna lain mengajukan klaim disertai bukti (minimal 10 karakter, foto opsional).
4. Pelapor menyetujui atau menolak klaim. Jika disetujui, kontak ditampilkan untuk serah terima.
5. Pelapor atau admin menandai laporan **selesai**.

Catatan:
- Foto maksimal 2 MB (jpg, jpeg, png, webp).
- Pelapor tidak bisa mengklaim laporannya sendiri, dan satu pengguna hanya bisa mengklaim satu kali per laporan.
- Menghapus kategori juga menghapus semua laporan di kategori tersebut.

---

## Perintah Harian

```bash
php artisan serve        # menjalankan web
npm run dev              # mode pengembangan tampilan (terminal kedua)
php artisan migrate      # menjalankan migration baru
php artisan db:seed      # mengembalikan akun demo dan kategori bawaan
```

Setelah `git pull`:

```bash
composer install
npm install
php artisan migrate
npm run build
```

Reset database ke data awal (**menghapus semua data lokal**):

```bash
php artisan migrate:fresh --seed
```

> **Hati-hati dengan `php artisan test`.** Konfigurasi test saat ini memakai database di `.env`, sehingga data MySQL lokal bisa terhapus.

## Jika Bermasalah

| Masalah | Solusi |
|---|---|
| Port 8000 sudah dipakai | `php artisan serve --port=8001` |
| Tampilan polos tanpa CSS | `npm install` lalu `npm run build` |
| Foto tidak muncul | `php artisan storage:link` |
| Gagal terhubung ke database | Nyalakan MySQL di XAMPP dan periksa `.env` |

Dikembangkan dengan bantuan Claude (AI).
