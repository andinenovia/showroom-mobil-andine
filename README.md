<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Backend Admin (Project UAS)

Backend admin ditambahkan dengan autentikasi manual berbasis Session Laravel, middleware `admin`, CRUD mobil, CRUD artikel/berita, pengelolaan profil perusahaan, upload gambar, dashboard, dan laporan PDF.

### Instalasi / menjalankan project

1. Pastikan file `.env` tersedia. Jika belum, salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database.
2. Jalankan `composer install`.
3. Jalankan `php artisan key:generate` jika APP_KEY belum tersedia.
4. Jalankan `php artisan migrate` untuk membuat tabel baru (`artikels` dan `profils`) serta tabel Laravel lain yang belum ada.
5. Jalankan `php artisan storage:link` agar gambar upload dapat ditampilkan.
6. Pasang DomPDF dengan `composer require barryvdh/laravel-dompdf`.
7. Buat akun admin melalui `php artisan tinker`, kemudian jalankan:

```php
App\\Models\\User::create([
    'name' => 'Administrator',
    'email' => 'admin@andineshowroom.com',
    'password' => Illuminate\\Support\\Facades\\Hash::make('GantiPassword123!'),
]);
```

Ganti email dan password dengan milik sendiri. Jangan memakai password contoh untuk server publik.

8. Jalankan `php artisan serve`, lalu buka `/admin/login`.

### Menu admin

- Dashboard: ringkasan jumlah mobil, mobil tersedia, dan artikel.
- Data Mobil: tambah, lihat, ubah, hapus, dan upload foto mobil.
- Artikel/Berita: tambah, lihat, ubah, hapus, upload gambar, dan status draft/publikasi.
- Profil Perusahaan: simpan nama, deskripsi, alamat, telepon, dan email showroom.
- Laporan PDF: unduh laporan data mobil.

Autentikasi admin memakai session `admin_id` dan password diverifikasi menggunakan `Hash::check`, tanpa Laravel Breeze/UI/Jetstream/Fortify.
