# LayTech E-commerce

Full-featured e-commerce web application built with Laravel 10.

## 🚀 Features

- User authentication (Laravel Breeze)
- Product management
- Shopping cart
- Order processing
- Admin back-office dashboard
- Role-based access

## 🛠 Tech Stack

- Laravel 10
- PHP 8.x
- MySQL
- Bootstrap 5
- Breeze Authentication

## ⚙️ Installation

```bash
git clone https://github.com/larsMolten/laytech-ecommerce.git
cd laytech-ecommerce
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run dev
php artisan serve
