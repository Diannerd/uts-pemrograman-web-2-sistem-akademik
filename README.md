# NAMA: DIANNE RAMADHANI
# NIM: 23552011364
# KELAS: 23 CNS A

# 🎓 Sistem Informasi Akademik - UTS Pemrograman Web
Proyek ini adalah Sistem Informasi Akademik sederhana yang dibangun menggunakan Laravel 12. Aplikasi ini mencakup manajemen data Jurusan, Mahasiswa, dan Matakuliah, serta dilengkapi dengan sistem keamanan autentikasi.

# 🛠️ Fitur Utama
Authentication: Sistem Login dan Register untuk mengamankan data.

Dashboard: Ringkasan jumlah data (Jurusan, Mahasiswa, Matakuliah).

Manajemen Jurusan: CRUD (Create, Read, Update, Delete) data jurusan.

Manajemen Mahasiswa: CRUD data mahasiswa lengkap dengan relasi ke tabel Jurusan.

Manajemen Matakuliah: CRUD data matakuliah (Nama MK, SKS, dan Jurusan).

Search & Pagination: Mempermudah pencarian data di tabel yang besar.

Responsive UI: Tampilan nyaman diakses melalui perangkat mobile maupun desktop.

# 🚀 Teknologi yang Digunakan
Framework: Laravel 12 (PHP 8.2+)

Database: MySQL

Frontend: Bootstrap (via Laravel UI)

Middleware: Custom HasMiddleware implementation (Standard Laravel 12)

# 💻 Cara Instalasi
Clone Repository

Bash
git clone https://github.com/Diannerd/uts-pemrograman-web-2-sistem-akademik.git
cd uts-pemrograman-web-2-sistem-akademik
Instal Dependensi

Bash
composer install
npm install && npm run dev

Generate App Key

Bash
php artisan serve
Akses di browser melalui: http://localhost:8000

# 🔑 Akun Demo (Default)
Jika kamu menjalankan seed, gunakan akun berikut untuk mencoba sistem:

Email: admin@utb.ac.id

Password: password

# 📁 Struktur Database
users: Menyimpan data akun pengguna.

jurusans: Menyimpan daftar program studi.

mahasiswas: Menyimpan data diri mahasiswa (FK: id_jurusan).

matakuliahs: Menyimpan daftar mata kuliah (FK: id_jurusan).

# 📝 Catatan Pengembangan
Proyek ini menggunakan standar Laravel 12 terbaru di mana pengaturan Middleware tidak lagi di dalam __construct(), melainkan menggunakan implements HasMiddleware pada controller.

# Link Database: http://localhost/phpmyadmin/index.php?route=/database/structure&db=db_sistem_akademik
