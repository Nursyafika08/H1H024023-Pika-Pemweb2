# Tugas Praktikum Pemrograman Web II

| Nama | NIM | Program Studi | Shift Awal / Akhir |
|---|---|---|---|
| Nursyafika | H1H024023 | Teknik Komputer | B / A |

## Struktur Repositori

| Folder | Isi | Modul |
|---|---|---|
| `latihan-laravel/` | Proyek Laravel 13 | 1 - 5 |
| `latihan-fiber/` | Proyek awal Fiber v3 | 1 |
| `latihan-fiber-api/` | REST API Fiber v3 + GORM | 6 - 7 |

## Daftar Modul

| Modul | Topik | Status |
|:---:|---|:---:|
| 1 | Persiapan lingkungan dan inisialisasi proyek | Selesai |
| 2 | Routing, Controller, dan Blade | Selesai |
| 3 | Basis Data, Migration, dan Eloquent ORM | Selesai |
| 4 | RESTful API dengan Laravel 13 | Selesai |
| 5 | Autentikasi dan Otorisasi API dengan Sanctum | Selesai |
| 6 | Fondasi Go dan Fiber v3 | Selesai |
| 7 | RESTful API CRUD dengan Fiber v3 dan GORM | Selesai |

## Teknologi

**Laravel:** PHP 8.5, Laravel 13, Sanctum, SQLite, Blade, Bootstrap 5.3.3

**Fiber:** Go, Fiber v3, GORM, MySQL

## Cara Menjalankan

### Laravel (`http://127.0.0.1:8000`)

```bash
cd latihan-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

### Fiber API (`http://localhost:3000/api`)

Buat database `pemweb2_fiber` di MySQL, lalu buat file `latihan-fiber-api/.env`:

```env
APP_PORT=3000
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=pemweb2_fiber
DB_USER=root
DB_PASS=
```

```bash
cd latihan-fiber-api
go mod tidy
go run ./cmd/api
```

## Ringkasan Modul

<details>
<summary><b>Modul 2 - Routing, Controller, dan Blade</b></summary>

- Rute dasar, parameter wajib dan opsional, named route
- `MahasiswaController` dan `MatakuliahController`
- Layout dan komponen Blade dengan Bootstrap

</details>

<details>
<summary><b>Modul 3 - Basis Data dan Eloquent</b></summary>

- Migration, model, dan relasi (hasMany, belongsTo, belongsToMany)
- Factory dan seeder
- Pagination, eager loading, dan pengamatan masalah N+1

</details>

<details>
<summary><b>Modul 4 - RESTful API Laravel</b></summary>

- CRUD API mahasiswa dan mata kuliah
- API Resource dan Form Request
- Pencarian, filter, pengurutan, pagination, dan format galat JSON

</details>

<details>
<summary><b>Modul 5 - Autentikasi Sanctum</b></summary>

- Register, login, profil, ubah kata sandi, dan logout
- Kemampuan token dan middleware `PeranAdmin`
- Pembatasan laju login

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/auth/register` | Publik |
| POST | `/api/auth/login` | Publik |
| GET | `/api/auth/profil` | Token |
| PUT | `/api/auth/password` | Token |
| POST | `/api/auth/logout` | Token |

</details>

<details>
<summary><b>Modul 6 - Fondasi Go dan Fiber</b></summary>

- Struct, slice, map, dan penanganan galat
- Struktur proyek, routing, middleware, dan build binary
- Tugas: cari NIM, parameter `urut`, middleware `KunciApi` (versi ini ada di riwayat commit)

</details>

<details>
<summary><b>Modul 7 - CRUD Fiber dan GORM</b></summary>

- GORM, AutoMigrate, handler dan repository
- CRUD mahasiswa dan mata kuliah, soft delete, dan `Preload`

| Method | Endpoint | Keterangan |
|---|---|---|
| GET, POST | `/api/mahasiswa` | Daftar dan tambah |
| GET, PUT, DELETE | `/api/mahasiswa/{id}` | Detail, ubah, hapus |
| POST | `/api/mahasiswa/{id}/pulihkan` | Pulihkan data |
| GET, POST | `/api/matakuliah` | Daftar dan tambah |
| GET, PUT, DELETE | `/api/matakuliah/{id}` | Detail, ubah, hapus |
| GET | `/api/program-studi` | Jumlah mahasiswa per prodi |

</details>
