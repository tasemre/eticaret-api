<<<<<<< HEAD
# eticaret-api
=======
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

-   **[Vehikl](https://vehikl.com)**
-   **[Tighten Co.](https://tighten.co)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel)**
-   **[DevSquad](https://devsquad.com/hire-laravel-developers)**
-   **[Redberry](https://redberry.international/laravel-development)**
-   **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# E-Ticaret API (Laravel + PostgreSQL)

Bu proje, PHP (Laravel) ve PostgreSQL kullanılarak geliştirilmiş basit bir e-ticaret API’sidir. Hem **admin** hem de **normal kullanıcı** rolleri desteklenir. Adminler ürün ve kategori yönetimi yapabilirken, kullanıcılar ürünleri görüntüleyip sepete ekleyebilir ve sipariş oluşturabilir.

---

## Temel Özellikler

### 1. Kullanıcı Yönetimi

-   **POST /api/register** - Kullanıcı kaydı
-   **POST /api/login** - Kullanıcı girişi
-   **GET /api/profile** - Kullanıcı profili görüntüleme
-   **PUT /api/profile** - Kullanıcı profili güncelleme

### 2. Kategori Yönetimi (Admin)

-   **GET /api/categories** - Tüm kategorileri listele
-   **POST /api/categories** - Yeni kategori oluştur
-   **PUT /api/categories/{id}** - Kategori güncelle
-   **DELETE /api/categories/{id}** - Kategori sil

### 3. Ürün Yönetimi

-   **GET /api/products** - Ürünleri listele (filtreleme ve sayfalama)
-   **GET /api/products/{id}** - Tek ürün detayı
-   **POST /api/products** - Yeni ürün ekle (Admin)
-   **PUT /api/products/{id}** - Ürün güncelle (Admin)
-   **DELETE /api/products/{id}** - Ürün sil (Admin)

### 4. Sepet Yönetimi

-   **GET /api/cart** - Sepeti görüntüle
-   **POST /api/cart/add** - Sepete ürün ekle
-   **PUT /api/cart/update** - Sepet ürün miktarı güncelle
-   **DELETE /api/cart/remove/{product_id}** - Sepetten ürün çıkar
-   **DELETE /api/cart/clear** - Sepeti temizle

### 5. Sipariş Yönetimi

-   **POST /api/orders** - Sipariş oluştur
-   **GET /api/orders** - Kullanıcının siparişlerini listele
-   **GET /api/orders/{id}** - Sipariş detayı

---

## Kurulum

### Gereksinimler

-   PHP 8.0+
-   Composer
-   PostgreSQL 13+
-   Laravel 12+

### Adımlar

1. Projeyi klonlayın:

```bash
git clone <repository-url>
cd eticaret-api
Bağımlılıkları yükleyin:

bash
Copy
Edit
composer install
.env dosyasını oluşturun ve veritabanı bilgilerini girin:

bash
Copy
Edit
cp .env.example .env
php artisan key:generate
Veritabanı migrasyonlarını çalıştırın:

bash
Copy
Edit
php artisan migrate
(Opsiyonel) Admin kullanıcı oluşturun:

bash
Copy
Edit
php artisan tinker
>>> \App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        'role' => 'admin'
    ]);
Sunucuyu başlatın:

bash
Copy
Edit
php artisan serve
Kullanım
Admin girişi yapıldığında /admin/dashboard sayfasına yönlendirilir.

Normal kullanıcı girişi yapıldığında /products sayfasına yönlendirilir.

Rol tabanlı erişim için AdminMiddleware kullanılmıştır.

Proje Yapısı
pgsql
Copy
Edit
app/
 ├─ Http/
 │   ├─ Controllers/
 │   │   └─ AuthController.php
 │   ├─ Middleware/
 │   │   └─ AdminMiddleware.php
 ├─ Models/
 │   └─ User.php
resources/
 ├─ views/
 │   ├─ auth/
 │   │   ├─ login.blade.php
 │   │   └─ register.blade.php
 │   └─ admin/
 │       └─ dashboard.blade.php
routes/
 └─ web.php
Notlar
Tüm API endpointleri JWT veya session ile çalışacak şekilde tasarlanmıştır.

Admin ve normal kullanıcı rolleri farklı sayfalara yönlendirilir.

Veritabanı olarak PostgreSQL kullanılmıştır.
```
>>>>>>> 23ba956 (İlk commit)
