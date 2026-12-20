# Helpdesk TI Kampus (`helpdesk-usm`)

Aplikasi web dan JSON API untuk pencatatan, pelacakan, dan pengelolaan tiket gangguan TI kampus berbasis arsitektur MVC Laravel.

## Tech Stack

- **PHP:** `8.5.13` (syarat minimum di `composer.json`: `^8.3`)
- **Framework:** Laravel `13.46.0`
- **Database:** SQLite (`database/database.sqlite`; SQLite `:memory:` untuk pengujian)
- **Frontend & Aset:** Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite` `^4.0.0`, `tailwindcss` `^4.0.0`), Vite `^8.0.0`, Google Fonts `Inter`
- **Testing:** PHPUnit `12.5.48`

## Fitur Utama

- **Daftar, Pencarian & Multi-Filter Tiket:** Pencarian judul (`q`), filter kategori (`category_id`), status (`open`, `in_progress`, `closed`), prioritas (`low`, `medium`, `high`), serta filter *Tiket Saya* (`mine=1` khusus pengguna terautentikasi).
- **Statistik & Paginasi:** Kartu ringkasan jumlah tiket per status (`total`, `open`, `in_progress`, `closed`) yang mengikuti filter aktif, serta paginasi `per_page` (`10`, `25`, `50`, default `10`) dengan `withQueryString()`.
- **Ekspor CSV:** Unduh daftar tiket sesuai filter aktif ke format CSV (`text/csv; charset=UTF-8`, dilengkapi UTF-8 BOM `\xEF\xBB\xBF`).
- **CRUD Tiket & Lampiran Gambar:** Buat tiket baru (status awal `open`), lihat detail, edit/update, dan hapus tiket, serta upload lampiran gambar opsional (`jpg`, `jpeg`, `png`, `webp`, maks. 2 MB) ke disk `public` (`tickets/attachments`).
- **Komentar Tindak Lanjut:** Penambahan dan daftar komentar tiket (`ticket_comments`, maks. 2000 karakter) khusus pengguna terautentikasi.
- **Audit Log Perubahan Status:** Pencatatan otomatis ke `ticket_status_logs` saat tiket dibuat (`from_status: null` -> `open`) dan setiap kali status berubah saat diperbarui.
- **Autentikasi & Otorisasi:** Login/logout berbasis sesi (`AuthController`) dengan `remember me`, `TicketPolicy` (`update`, `delete`), serta `Gate::define('manage-ticket')` untuk membatasi aksi ubah/hapus hanya kepada pemilik tiket.
- **Endpoint JSON API:** Rute `/api/tickets` (`index`, `store`, `show`) dengan autentikasi sesi, validasi input, dan otorisasi `Gate`.

## Daftar Rute Utama

| Akses | Method | URI | Nama Rute | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| Publik | `GET` | `/` | - | Redirect ke `/tickets` |
| Publik | `GET` | `/login` | `login` | Halaman login |
| Publik | `POST` | `/login` | `login.attempt` | Proses login |
| Publik | `GET` | `/tickets` | `tickets.index` | Daftar tiket, statistik & filter |
| Publik | `GET` | `/tickets/export` | `tickets.export` | Ekspor daftar tiket ke CSV |
| Publik | `GET` | `/tickets/{ticket}` | `tickets.show` | Detail tiket, lampiran, komentar & log status |
| Publik | `GET` | `/profil-pelapor` | `tickets.profil` | Halaman profil pelapor demo |
| Publik | `GET` | `/cek-instalasi` | - | Informasi aplikasi & versi PHP |
| `auth` | `POST` | `/logout` | `logout` | Keluar sesi |
| `auth` | `GET` | `/tickets/create` | `tickets.create` | Form buat tiket baru |
| `auth` | `POST` | `/tickets` | `tickets.store` | Simpan tiket baru + lampiran |
| `auth` | `GET` | `/tickets/{ticket}/edit` | `tickets.edit` | Form edit tiket (khusus pemilik) |
| `auth` | `PUT` | `/tickets/{ticket}` | `tickets.update` | Perbarui tiket + catat log status |
| `auth` | `DELETE` | `/tickets/{ticket}` | `tickets.destroy` | Hapus tiket (khusus pemilik) |
| `auth` | `POST` | `/tickets/{ticket}/comments` | `tickets.comments.store` | Simpan komentar tiket |
| `auth` API | `GET` | `/api/tickets` | `api.tickets.index` | Daftar tiket milik user login (JSON) |
| `auth` API | `POST` | `/api/tickets` | `api.tickets.store` | Buat tiket via JSON (`201` / `422`) |
| `auth` API | `GET` | `/api/tickets/{ticket}` | `api.tickets.show` | Detail tiket via JSON (otorisasi `manage-ticket`) |

## Instalasi & Menjalankan Proyek

1. Pasang dependensi PHP dan Node.js:
   ```sh
   composer install
   npm install
   ```
2. Siapkan file environment dan database SQLite (jika belum ada):
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
3. Jalankan migrasi dan seeder:
   ```sh
   php artisan migrate --seed
   ```
4. Buat tautan penyimpanan publik untuk lampiran gambar:
   ```sh
   php artisan storage:link
   ```
5. Build aset frontend dan jalankan server lokal:
   ```sh
   npm run build
   php artisan serve
   ```

## Akun Uji Coba (`DatabaseSeeder`)

Seeder `Database\Seeders\DatabaseSeeder` menyediakan 3 kategori (`Jaringan`, `Perangkat`, `Akun`), 12 tiket simulasi, dan 2 akun demo:

| Nama | Email | Password |
| :--- | :--- | :--- |
| Alya Demo | `alya@example.test` | `Latihan-123!` |
| Bima Demo | `bima@example.test` | `Latihan-123!` |

## Pengujian Otomatis

Jalankan seluruh test suite dengan:

```sh
php artisan test
```

Ringkasan hasil pengujian terakhir (`PHPUnit 12.5.48`):
- **Total:** **9 tests, 24 assertions, 0 failed** (`OK`).
- **Cakupan:**
  - `Tests\Feature\ExampleTest`: redirect `/` ke `/tickets`.
  - `Tests\Unit\ExampleTest`: unit test dasar.
  - `Tests\Feature\TicketApiTest`: proteksi `401` tanpa login, `GET /api/tickets` & `GET /api/tickets/{id}`, serta validasi `422` & pembuatan tiket `201` pada `POST /api/tickets`.
  - `Tests\Feature\TicketFlowTest`: tampilan publik & filter `category_id`, redirect tamu ke `/login` saat membuka `/tickets/create`, penolakan `403` untuk non-pemilik saat mengedit tiket, serta alur `PUT` update dan `DELETE` hapus oleh pemilik tiket.

## Catatan Pengembangan Lanjutan

- Menyelaraskan validasi filter status pada `TicketApiController@index` (saat ini `in:open,in_progress,resolved`) agar konsisten dengan status web (`open`, `in_progress`, `closed`).
- Menambahkan manajemen role pengguna (mis. admin/teknisi vs pelapor) dan halaman registrasi apabila diperlukan.
- Menambahkan feature test otomatis untuk fitur lanjutan (komentar, riwayat status, upload lampiran gambar, filter `priority`/`mine`, serta ekspor CSV) dan pembersihan file lampiran saat tiket dihapus.
