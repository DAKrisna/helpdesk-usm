# Helpdesk TI Kampus (helpdesk-usm)

Aplikasi web dan API helpdesk kampus berbasis Laravel 13, PHP 8.5, dan SQLite untuk latihan MVC, autentikasi, otorisasi policy, dan pengujian otomatis.

## Fitur Utama
- Daftar & filter tiket: pencarian judul (q), filter kategori (category_id), filter status (status), dan paginasi.
- CRUD tiket: buat tiket baru (open), lihat detail, edit/update, dan hapus tiket.
- Autentikasi & otorisasi: login/logout berbasis sesi serta TicketPolicy untuk pembatasan hak akses pemilik tiket.
- Endpoint API: rute /api/tickets (index, store, show) dengan autentikasi dan validasi.

## Menjalankan Proyek
1. php artisan migrate
2. php artisan serve
3. php artisan test

## Akun Uji Coba
- Email: alya@example.test atau bima@example.test
- Password: Latihan-123!
