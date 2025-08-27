# 🛒 Mini Multi-Vendor Product Management (Laravel)
 
## ⚙️ Requirements

- PHP >= 8.1  
- Composer latest
- MySQL  
- Laravel 12

---

## 🚀 Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

## 🗄️ Database Setup

Run migrations and notifications table:

php artisan migrate
php artisan notifications:table
php artisan migrate


php artisan db:seed --class=Database\\Seeders\\UserSeeder
php artisan db:seed --class=Database\\Seeders\\ProductSeeder

php artisan serve



Demo users:

Admin: admin@example.com / password

Vendor: vendor@example.com / password

