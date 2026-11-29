# Tugas Praktikum Pemrograman Web II

Repositori ini berisi seluruh tugas Praktikum Pemrograman Web II, Program Studi Teknik Komputer, Fakultas Teknik, Universitas Jenderal Soedirman.

| | |
|---|---|
| **Nama** | Nursyafika |
| **NIM** | H1H024023 |
| **Program Studi** | Teknik Komputer |
| **Shift Awal / Akhir** | B / A |

## Struktur Repositori

```
H1H024023-Pika-Pemweb2/
├── latihan-laravel/   # Proyek Laravel 13 (PHP) untuk seluruh modul
├── latihan-fiber/     # Proyek Fiber v3 (Go)
└── README.md
```

Proyek Laravel dipakai berkelanjutan dan diperbarui pada setiap modul, sehingga riwayat perubahannya dapat dilihat pada daftar commit.

## Daftar Modul

| Modul | Topik | Status |
|---|---|---|
| Modul 1 | Persiapan lingkungan dan inisialisasi proyek (Laravel dan Fiber) | Selesai |
| Modul 2 | Routing, Controller, dan Blade | Selesai |
| Modul 3 | Basis Data, Migration, dan Eloquent ORM | Selesai |

## Teknologi

- PHP 8.5 dan Laravel 13
- SQLite (basis data lokal bawaan Laravel)
- Blade dan Bootstrap 5.3.3 (CDN)
- Go dan Fiber v3 (`latihan-fiber`)
- Laragon sebagai lingkungan pengembangan lokal

## Cara Menjalankan Proyek Laravel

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

---

## Modul 2 - Routing, Controller, dan Blade

**Yang dikerjakan**

- Rute dasar, rute dengan parameter (wajib dan opsional), serta pembatasan parameter dengan `whereNumber()`.
- Named route dan pemanggilan rute dengan helper `route()`.
- `MahasiswaController` (daftar, detail, dan pencarian dengan objek `Request`) dan `MatakuliahController`.
- Layout Blade `layouts/app.blade.php` dengan Bootstrap 5.3.3.
- Komponen Blade `kartu-info` dan `badge-sks`.

**Daftar rute**

| Method | URI | Nama rute / Penanganan |
|---|---|---|
| GET | `/salam` | Closure |
| GET | `/mahasiswa/{nim}` | Closure |
| GET | `/uji-matakuliah/{kode?}` | Closure (parameter opsional) |
| GET | `/semester/{angka}` | Closure (hanya angka) |
| GET | `/data-mahasiswa` | `web.mahasiswa.index` |
| GET | `/data-mahasiswa/{nim}` | `web.mahasiswa.detail` |
| GET | `/cari-mahasiswa` | `MahasiswaController@cari` |
| GET | `/matakuliah` | `web.matakuliah.index` |
| GET | `/matakuliah/{kode}` | `web.matakuliah.show` |

## Modul 3 - Basis Data, Migration, dan Eloquent ORM

**Yang dikerjakan**

- Konfigurasi koneksi basis data dan pengujian dengan `php artisan db:show`.
- Migration tabel `program_studis`, `mahasiswas`, `matakuliahs`, dan tabel pivot `mahasiswa_matakuliah` (kolom tambahan `nilai`).
- Model Eloquent `ProgramStudi`, `Mahasiswa`, dan `MataKuliah` beserta relasinya.
- Factory dan seeder: 3 program studi, 5 mata kuliah, dan 30 data mahasiswa acak.
- Pengujian Eloquent melalui Tinker.
- Menampilkan data dengan pagination (Bootstrap 5) dan eager loading `with('programStudi')`.
- Pengamatan kueri dengan `DB::listen()` untuk memahami masalah N+1.

**Relasi antar tabel**

| Relasi | Keterangan |
|---|---|
| `ProgramStudi` hasMany `Mahasiswa` | Satu program studi memiliki banyak mahasiswa |
| `Mahasiswa` belongsTo `ProgramStudi` | Setiap mahasiswa berada pada satu program studi |
| `Mahasiswa` belongsToMany `MataKuliah` | Melalui tabel pivot `mahasiswa_matakuliah` dengan kolom `nilai` |

**Rute tambahan**

| Method | URI | Nama rute / Penanganan |
|---|---|---|
| GET | `/mahasiswa-data` | `mahasiswa.data` (daftar mahasiswa dengan pagination) |
| GET | `/mahasiswa/detail/{mahasiswa}` | `web.mahasiswa.show` (detail mahasiswa, matakuliah, dan nilai) |
| GET | `/mahasiswa-ipk-tertinggi` | `web.mahasiswa.ipk-tertinggi` (10 mahasiswa Teknik Komputer dengan IPK tertinggi) |

**Perintah yang sering dipakai**

```bash
php artisan migrate:status        # melihat status migration
php artisan migrate:fresh --seed  # membuat ulang tabel dan mengisi data awal
php artisan tinker                # menguji query Eloquent
```
