Laravel Multi-Vendor Checkout & Order Engine

“This project implements a service-based, event-driven multi-vendor checkout engine in Laravel where a single cart is split into multiple vendor orders, with proper stock handling, admin management, and scalable architecture.”

A modular, scalable multi-vendor marketplace backend built with Laravel.

This system allows customers to add products from multiple vendors to a cart and, during checkout, splits the cart into multiple vendor-specific orders, simulating a real-world marketplace like Amazon/Flipkart.


<!-- Features -->

<!-- Customer Features -->

Browse products from multiple vendors

Add products to cart (multi-vendor supported)

Cart is grouped by vendor

Quantity cannot exceed available stock

Checkout:

Validates stock

Splits cart into vendor-wise orders

Creates Order, OrderItems, Payment

Deducts inventory

Marks payment as paid (simulated)

<!-- Admin Features -->

View all orders

<!-- Architecture Highlights -->

Service layer for business logic (CartService, CheckoutService)

Event-driven design:

OrderPlaced

PaymentSucceeded

Role-based access (admin/customer)

Laravel middleware system

Clean, modular folder structure

<!-- Tech Stack -->

Laravel 12

PHP 8.2+

MySQL

Blade (for demo UI)

Eloquent ORM

<!-- Installation -->

<!-- Clone Repository -->

git clone https://github.com/Vighnesh0107/laravel-multi-vendor-marketplace.git
cd laravel-multi-vendor-marketplace

<!-- Install Dependencies -->
composer install

<!-- Setup Environment -->
cp .env.example .env

<!-- Update your .env -->
DB_DATABASE=laravel_marketplace
DB_USERNAME=root
DB_PASSWORD=

<!-- NOTE -->
Also Attaching the SQL file in the below mentioned folder structure
public/sql


<!-- Run Migrations -->
php artisan migrate

<!-- Seed Database -->
php artisan db:seed

<!-- Run server -->
php artisan serve

<!-- Sample Credentials -->
<!-- Admin -->

Email: admin@test.com
Password: password

<!-- Customer -->
Email: hahaba4054@atinjo.com
Password: Test@123

<!-- Author -->
Vighnesh Ingavale