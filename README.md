# Laravel POS & Invoice System

A complete Point of Sale (POS) and Invoice Management System built with Laravel 12, designed for businesses to manage products, sales, customers, and invoices efficiently.

## 🚀 Features
- **Product Management** – Add, edit, delete, and categorize products.
- **Category & Brand Management**
- **POS Sales Interface** – Fast product search, barcode support, and cart management.
- **Customer Management**
- **Invoice Generation** – Auto-calculations for tax, discount, and shipping.
- **Payment Support** – Cash, Card, PayPal, and Stripe integration.
- **Reports & Analytics**
- **Responsive Dashboard**

## 🛠 Tech Stack
- Laravel 12
- MySQL
- Bootstrap 5
- jQuery / AJAX
- Stripe & PayPal SDK

## 📦 Installation
```bash
# Clone the repository
git clone https://github.com/Sheryar830/laravel-pos-invoice-system.git

# Navigate into the project
cd laravel-pos-invoice-system

# Install dependencies
composer install
npm install
npm run build

# Set up environment file
cp .env.example .env
php artisan key:generate

# Configure database in .env, then run:
php artisan migrate
php artisan serve
