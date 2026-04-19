🎓 Laravel CRUD Siswa
Aplikasi web CRUD (Create, Read, Update, Delete) sederhana yang dibuat menggunakan Laravel 8 untuk mengelola data siswa.

🚀 Fitur

1.Menambahkan data siswa baru (Create)
2.Menampilkan daftar siswa (Read)
3.engubah data siswa (Update)
4.Menghapus data siswa (Delete)
5.Menyimpan nilai siswa (nilai)
6.Menyimpan keterangan tambahan (keterangan)

🛠️ Teknologi yang Digunakan

-Laravel 8
-PHP
-MySQL / MariaDB
-Blade Template
-XAMPP
-Vs code

📦 Instalasi
1. Clone repository
git clone https://github.com/hana1409/appnew.gitcd appnew

2. Install dependencies
composer install

3. Setup environment
cp .env.example .envphp artisan key:generate

4. Konfigurasi database
Buka file .env, lalu ubah:
DB_DATABASE=crud_larave
lDB_USERNAME=root
DB_PASSWORD=

5. Buat database
Buat database dengan nama:
crud_laravel

6. Buat tabel siswas
| Kolom      | Tipe                              |
| ---------- | --------------------------------- |
| id         | INT (Primary Key, Auto Increment) |
| nama       | VARCHAR(100)                      |
| kelas      | VARCHAR(50)                       |
| alamat     | VARCHAR(150)                      |
| nilai      | INT                               |
| keterangan | TEXT                              |
| created_at | TIMESTAMP                         |
| updated_at | TIMESTAMP                         |


7. Jalankan aplikasi
php artisan serve
Buka di browser:
http://127.0.0.1:8000/siswa

📁 Struktur Proyek
app/
 ├── Models/
 │   └── Siswa.php
 ├── Http/
 │   └── Controllers/
 │       └── SiswaController.php

resources/
 └── views/
     └── siswa/
         ├── index.blade.php
         ├── create.blade.php
         └── edit.blade.php

routes/
 └── web.php

⚙️ Konfigurasi
Model (Siswa.php)
protected $fillable = ['nama', 'kelas', 'alamat', 'nilai', 'keterangan'];

Routes
Route::resource('siswa', SiswaController::class);


❗ Catatan
Pastikan MySQL sedang berjalan
Nama kolom harus sama persis (case-sensitive)
Gunakan $fillable untuk mengizinkan mass assignment

👨‍💻 Pembuat- hana marmella

📄 Lisensi
Proyek ini dibuat untuk tujuan pembelajaran.