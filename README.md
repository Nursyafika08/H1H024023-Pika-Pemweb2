Tugas Praktikum Pemrograman Web II
	
Nama	Nursyafika
NIM	H1H024023
Program Studi	Teknik Komputer
Shift Awal / Akhir	B / A
Struktur Repositori
```
H1H024023-Pika-Pemweb2/
├── latihan-laravel/     # Proyek Laravel 13 (PHP), Modul 1-5
├── latihan-fiber/       # Proyek awal Fiber v3 (Go), Modul 1
├── latihan-fiber-api/   # REST API Fiber v3 + GORM (Go), Modul 6-7
└── README.md
```
Proyek Laravel dipakai berkelanjutan dan diperbarui pada setiap modul, begitu pula `latihan-fiber-api` pada Modul 6 dan 7, sehingga riwayat perubahannya dapat dilihat pada daftar commit.
Daftar Modul
Modul	Topik	Status
Modul 1	Persiapan lingkungan dan inisialisasi proyek (Laravel dan Fiber)	Selesai
Modul 2	Routing, Controller, dan Blade	Selesai
Modul 3	Basis Data, Migration, dan Eloquent ORM	Selesai
Modul 4	Membangun RESTful API dengan Laravel 13	Selesai
Modul 5	Autentikasi dan Otorisasi API dengan Laravel Sanctum	Selesai
Modul 6	Fondasi Go dan Framework Fiber v3	Selesai
Modul 7	RESTful API CRUD dengan Fiber v3 dan GORM	Selesai
Teknologi
PHP 8.5, Laravel 13, dan Laravel Sanctum
SQLite (basis data proyek Laravel)
Blade dan Bootstrap 5.3.3 (CDN)
Go dan Fiber v3
GORM dan MySQL (`latihan-fiber-api`)
Laragon sebagai lingkungan pengembangan lokal
Cara Menjalankan Proyek Laravel
```bash
cd latihan-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Aplikasi dapat dibuka di `http://127.0.0.1:8000`.
> Pada Windows (PowerShell), gunakan `copy .env.example .env` sebagai pengganti `cp`.
Seeder belum membuat akun admin. Untuk menguji fitur admin, buat lewat `php artisan tinker`:
```php
App\Models\User::create(['name' => 'Administrator', 'email' => 'admin@unsoed.ac.id', 'password' => Hash::make('GANTI_KATA_SANDI'), 'peran' => 'admin']);
```
Cara Menjalankan Proyek Fiber API
Nyalakan MySQL, lalu buat basis data:
```sql
CREATE DATABASE pemweb2_fiber CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Buat berkas `latihan-fiber-api/.env` (tidak ikut diunggah):
```env
APP_NAME=Pemweb2 Fiber API
APP_PORT=3000
APP_ENV=local
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=pemweb2_fiber
DB_USER=root
DB_PASS=
```
Jalankan:
```bash
cd latihan-fiber-api
go mod tidy
go run ./cmd/api
```
API aktif di `http://localhost:3000/api`. Tabel dibuat otomatis dengan AutoMigrate dan data awal program studi diisi saat pertama dijalankan.
Proyek awal Modul 1 dijalankan dengan `cd latihan-fiber` lalu `go run main.go` (memakai port 3000 juga, jadi jalankan bergantian).
---
Modul 2 - Routing, Controller, dan Blade
Yang dikerjakan
Rute dasar, rute dengan parameter (wajib dan opsional), serta pembatasan parameter dengan `whereNumber()`.
Named route dan pemanggilan rute dengan helper `route()`.
`MahasiswaController` (daftar, detail, dan pencarian dengan objek `Request`) dan `MatakuliahController`.
Layout Blade `layouts/app.blade.php` dengan Bootstrap 5.3.3.
Komponen Blade `kartu-info` dan `badge-sks`.
Daftar rute
Method	URI	Nama rute / Penanganan
GET	`/salam`	Closure
GET	`/mahasiswa/{nim}`	Closure
GET	`/uji-matakuliah/{kode?}`	Closure (parameter opsional)
GET	`/semester/{angka}`	Closure (hanya angka)
GET	`/data-mahasiswa`	`web.mahasiswa.index`
GET	`/data-mahasiswa/{nim}`	`web.mahasiswa.detail`
GET	`/cari-mahasiswa`	`MahasiswaController@cari`
GET	`/matakuliah`	`web.matakuliah.index`
GET	`/matakuliah/{kode}`	`web.matakuliah.show`
Modul 3 - Basis Data, Migration, dan Eloquent ORM
Yang dikerjakan
Konfigurasi koneksi basis data dan pengujian dengan `php artisan db:show`.
Migration tabel `program_studis`, `mahasiswas`, `matakuliahs`, dan tabel pivot `mahasiswa_matakuliah` (kolom tambahan `nilai`).
Model Eloquent `ProgramStudi`, `Mahasiswa`, dan `MataKuliah` beserta relasinya.
Factory dan seeder: 3 program studi, 5 mata kuliah, dan 30 data mahasiswa acak.
Pengujian Eloquent melalui Tinker.
Menampilkan data dengan pagination (Bootstrap 5) dan eager loading `with('programStudi')`.
Pengamatan kueri dengan `DB::listen()` untuk memahami masalah N+1.
Relasi antar tabel
Relasi	Keterangan
`ProgramStudi` hasMany `Mahasiswa`	Satu program studi memiliki banyak mahasiswa
`Mahasiswa` belongsTo `ProgramStudi`	Setiap mahasiswa berada pada satu program studi
`Mahasiswa` belongsToMany `MataKuliah`	Melalui tabel pivot `mahasiswa_matakuliah` dengan kolom `nilai`
Rute tambahan
Method	URI	Nama rute / Penanganan
GET	`/mahasiswa-data`	`mahasiswa.data` (daftar mahasiswa dengan pagination)
GET	`/mahasiswa/detail/{mahasiswa}`	`web.mahasiswa.show` (detail mahasiswa, matakuliah, dan nilai)
GET	`/mahasiswa-ipk-tertinggi`	`web.mahasiswa.ipk-tertinggi` (10 mahasiswa Teknik Komputer dengan IPK tertinggi)
Perintah yang sering dipakai
```bash
php artisan migrate:status        # melihat status migration
php artisan migrate:fresh --seed  # membuat ulang tabel dan mengisi data awal
php artisan tinker                # menguji query Eloquent
```
Modul 4 - RESTful API dengan Laravel 13
Yang dikerjakan
Mengaktifkan rute API (`php artisan install:api`).
API Controller untuk mahasiswa dan mata kuliah.
API Resource untuk format respons dan Form Request untuk validasi.
Pencarian, filter, pengurutan dengan daftar kolom yang diizinkan, dan pagination.
Format respons galat JSON yang seragam (404 dan 422).
Endpoint (awalan `/api`)
Method	URI	Keterangan
GET	`/status`	Status API
GET, POST	`/matakuliah`	Daftar dan tambah mata kuliah
GET, PUT/PATCH, DELETE	`/matakuliah/{id}`	Detail, ubah, dan hapus mata kuliah
GET	`/program-studi/{id}/mahasiswa`	Mahasiswa per program studi (pagination)
GET	`/mahasiswa`	Parameter: `cari`, `angkatan`, `program_studi_id`, `urut`, `arah`, `per_halaman`
Rute mahasiswa dilindungi token sejak Modul 5.
Modul 5 - Autentikasi dan Otorisasi dengan Sanctum
Yang dikerjakan
Registrasi, login, profil, ubah kata sandi, logout, dan logout semua perangkat.
Kemampuan token `mahasiswa:baca` dan `mahasiswa:tulis`.
Middleware kustom `PeranAdmin` untuk penghapusan mahasiswa.
Kolom `terakhir_login` pada tabel `users`.
Pembatasan laju login (5 permintaan per menit).
Endpoint (awalan `/api`)
Method	URI	Akses
POST	`/auth/register`	Publik
POST	`/auth/login`	Publik, `throttle:5,1`

GET	`/auth/profil`	Token
PUT	`/auth/password`	Token
POST	`/auth/logout`, `/auth/logout-semua`	Token
GET	`/mahasiswa`, `/mahasiswa/{id}`	Token
POST	`/mahasiswa`	Token + `mahasiswa:tulis`
PUT/PATCH	`/mahasiswa/{id}`	Token + `mahasiswa:tulis`
DELETE	`/mahasiswa/{id}`	Token + `mahasiswa:tulis` + admin
Token dikirim melalui header `Authorization: Bearer <token>`.
Modul 6 - Fondasi Go dan Fiber v3
Yang dikerjakan
Dasar Go: struct, slice, map, dan penanganan galat.
Struktur proyek `cmd/` dan `internal/` serta konfigurasi dari `.env`.
Routing, grup rute, dan parameter pada Fiber.
Middleware bawaan (`requestid`, `logger`, `recover`) dan middleware sendiri (`WaktuProses`).
Error handler global, rute 404, dan build binary.
Tugas: pencarian berdasarkan NIM, parameter `urut`, dan middleware `KunciApi` (header `X-Api-Key`).
Pada Modul 7 data sementara diganti dengan basis data, sehingga rute NIM, parameter `urut`, dan pemakaian `KunciApi` tidak ada lagi di router saat ini. Versi Modul 6 dapat dilihat pada commit "Modul 6 Go dan Fiber v3".
Modul 7 - CRUD dengan Fiber v3 dan GORM
Yang dikerjakan
Koneksi MySQL dengan GORM, AutoMigrate, dan data awal.
Pemisahan lapisan handler dan repository.
CRUD mahasiswa dengan pencarian, filter angkatan, dan pagination.
CRUD mata kuliah.
Jumlah mahasiswa per program studi.
Soft delete dan pemulihan data mahasiswa.
Pengamatan kueri SQL dan eager loading dengan `Preload`.
Endpoint (awalan `/api`)
Method	URI	Keterangan
GET	`/status`	Status API
GET	`/mahasiswa`	Parameter: `cari`, `angkatan`, `halaman`, `per_halaman`
POST	`/mahasiswa`	Tambah mahasiswa
GET, PUT, DELETE	`/mahasiswa/{id}`	Detail, ubah, dan soft delete
POST	`/mahasiswa/{id}/pulihkan`	Memulihkan data terhapus
GET, POST	`/matakuliah`	Daftar dan tambah mata kuliah
GET, PUT, DELETE	`/matakuliah/{id}`	Detail, ubah, dan hapus
GET	`/program-studi`	Program studi beserta jumlah mahasiswa
Contoh body `POST /api/mahasiswa`:
```json
{"program_studi_id":1,"nim":"H1A125001","nama":"Eko Saputra","email":"eko@example.com","angkatan":2025,"ipk":3.55}
```