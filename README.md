# Cata-app 💬

**Cata-app** adalah platform diskusi berbasis web yang terinspirasi dari fungsionalitas pesan instan (WhatsApp). Proyek ini merupakan proyek pertama saya yang dibangun menggunakan framework **Laravel**.

## 🚀 Tentang Proyek
Aplikasi ini dirancang sebagai sarana belajar untuk mengimplementasikan sistem autentikasi, manajemen database, dan *user role* dalam lingkungan pengembangan web modern. Meskipun masih dalam tahap pengembangan dan memiliki banyak kekurangan dibandingkan aplikasi chat populer, proyek ini adalah langkah awal saya dalam menguasai Laravel.

### Fitur Utama:
* **Sistem Diskusi:** Ruang untuk berinteraksi antar pengguna (konsep pesan/diskusi).
* **Multi-Role Access:** * **Admin:** Memiliki akses khusus untuk manajemen sistem.
    * **User:** Pengguna umum yang mendaftar melalui sistem registrasi.
* **Autentikasi:** Sistem Login dan Registrasi yang aman untuk setiap pengguna baru.

### Tech Stack:
* **Backend:** Laravel (PHP)
* **Frontend:** Blade Templating & Tailwind CSS
* **Database:** MySQL
* **Build Tool:** Vite

## 🛠️ Cara Menjalankan Proyek di Lokal

1.  **Clone repositori:**
    ```bash
    git clone [https://github.com/LeniComelll-coder/Cata-app.git](https://github.com/LeniComelll-coder/Cata-app.git)
    cd Cata-app
    ```

2.  **Instalasi dependensi:**
    ```bash
    composer install
    npm install && npm run dev
    ```

3.  **Setup Environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Sesuaikan konfigurasi database di file `.env`.*

4.  **Migrasi Database:**
    ```bash
    php artisan migrate
    ```

5.  **Jalankan Server:**
    ```bash
    php artisan serve
    ```

## ✍️ Catatan Penulis
"Project pertama kali bangettt, plus pertama kali pakai Laravel. Niatnya pengen buat kayak WhatsApp, meski belum mirip 100% dan masih banyak minusnya, tapi saya bangga bisa menyelesaikan sistem diskusi dengan 2 role ini. Semangat belajar!" — **Leni Wahyuni**

---
Dibuat dengan ❤️ oleh [LeniComelll-coder](https://github.com/LeniComelll-coder)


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

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
