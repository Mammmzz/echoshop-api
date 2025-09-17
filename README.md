# 🌱 EcoShop API - Eco-Friendly E-Commerce Backend

<p align="center">
<img src="https://img.shields.io/badge/Laravel-10.x-red.svg" alt="Laravel Version">
<img src="https://img.shields.io/badge/PHP-8.1+-blue.svg" alt="PHP Version">
<img src="https://img.shields.io/badge/MySQL-8.0+-orange.svg" alt="MySQL Version">
<img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
</p>

## About EcoShop API

EcoShop adalah REST API backend untuk aplikasi e-commerce ramah lingkungan yang dibangun dengan Laravel 10. API ini menyediakan sistem manajemen produk eco-friendly, pemesanan, dan ulasan dengan autentikasi berbasis token menggunakan Laravel Sanctum.

### ✨ Fitur Utama

- 🔐 **Sistem Autentikasi** - Register, Login, Logout dengan Bearer Token
- 👥 **Role-Based Access** - Admin dan User dengan permission berbeda
- 🛍️ **Manajemen Produk** - CRUD produk eco-friendly dengan validasi stok
- 📦 **Sistem Pemesanan** - Order multi-item dengan pengurangan stok otomatis
- ⭐ **Review System** - Rating dan komentar untuk produk (hanya untuk pembeli)
- 🔒 **Security First** - Middleware protection dan Form Request validation
- 📊 **API Resources** - Structured JSON responses dengan data transformation

### 🛠️ Tech Stack

- **Backend Framework:** Laravel 10.x
- **Authentication:** Laravel Sanctum
- **Database:** MySQL 8.0+
- **PHP Version:** 8.1+
- **API Documentation:** Markdown + Postman Collection

## 🚀 Instalasi

### Persyaratan Sistem

- **PHP:** 8.1 atau lebih tinggi
- **Composer:** 2.x
- **MySQL:** 8.0 atau lebih tinggi
- **Git:** Untuk clone repository

### 📋 Instalasi di Windows

#### 1. Instalasi Prerequisites

**Install XAMPP (Recommended):**
- Download XAMPP dari [https://www.apachefriends.org](https://www.apachefriends.org)
- Install XAMPP dengan PHP 8.1+
- Start Apache dan MySQL dari XAMPP Control Panel

**Install Composer:**
- Download dari [https://getcomposer.org](https://getcomposer.org)
- Install dengan menjalankan installer
- Verify: `composer --version`

#### 2. Clone & Setup Project

```bash
# Clone repository
git clone https://github.com/Mammmz/echoshop-api.git
cd echoshop-api

# Install dependencies
composer install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Install Laravel Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

#### 3. Database Configuration

**Buat Database MySQL:**
- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Buat database baru bernama `echoshop`

**Update .env file:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=echoshop
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Migration & Seeding

```bash
# Run migrations
php artisan migrate

# Seed data
php artisan db:seed

# Start development server
php artisan serve
```

### 🐧 Instalasi di Linux (Ubuntu/Debian)

#### 1. Update System & Install Prerequisites

```bash
# Update package list
sudo apt update

# Install PHP and extensions
sudo apt install php8.1 php8.1-cli php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-zip php8.1-mbstring php8.1-tokenizer php8.1-bcmath

# Install MySQL
sudo apt install mysql-server

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Verify installations
php --version
composer --version
mysql --version
```

#### 2. MySQL Setup

```bash
# Secure MySQL installation
sudo mysql_secure_installation

# Login to MySQL
sudo mysql -u root -p

# Create database
CREATE DATABASE echoshop;
CREATE USER 'echoshop_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON echoshop.* TO 'echoshop_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 3. Clone & Setup Project

```bash
# Clone repository
git clone https://github.com/Mammmzz/echoshop-api.git
cd echoshop-api

# Set permissions
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Install Laravel Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

#### 4. Environment Configuration

Edit file `.env`:
```bash
nano .env
```

Update database configuration:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=echoshop
DB_USERNAME=echoshop_user
DB_PASSWORD=your_password
```

#### 5. Migration & Start Server

```bash
# Run migrations
php artisan migrate

# Seed data
php artisan db:seed

# Start development server
php artisan serve --host=0.0.0.0 --port=8000
```

## 📊 Data Sample

Setelah menjalankan `php artisan db:seed`, Anda akan memiliki:

### 👥 Users:
- **Admin:** admin@ecoshop.com (Password: password123)
- **User 1:** john@example.com (Password: password123)
- **User 2:** jane@example.com (Password: password123)
- **User 3:** bob@example.com (Password: password123)

### 🛍️ Products:
10 produk eco-friendly dengan data lengkap (nama, deskripsi, harga, stok)

## 🔗 API Endpoints

Base URL: `http://localhost:8000/api/v1`

### Authentication
- `POST /register` - Registrasi user baru
- `POST /login` - Login user
- `POST /logout` - Logout user (Auth required)
- `GET /user` - Profile user (Auth required)

### Products
- `GET /products` - List produk (Public)
- `GET /products/{id}` - Detail produk (Public)
- `POST /admin/products` - Buat produk (Admin only)
- `PUT /admin/products/{id}` - Update produk (Admin only)
- `DELETE /admin/products/{id}` - Hapus produk (Admin only)

### Orders
- `GET /orders` - List order user (Auth required)
- `POST /orders` - Buat order (Auth required)
- `GET /orders/{id}` - Detail order (Auth required)
- `PUT /admin/orders/{id}` - Update status order (Admin only)
- `DELETE /admin/orders/{id}` - Hapus order (Admin only)

### Reviews
- `GET /reviews` - List review (Public)
- `POST /reviews` - Buat review (Auth required)
- `PUT /reviews/{id}` - Update review (Auth required)
- `DELETE /reviews/{id}` - Hapus review (Auth required)

## 📖 Dokumentasi & Testing

- **API Documentation:** `EcoShop_API_Documentation.md`
- **Postman Collection:** `EcoShop_Postman_Collection.json`

### Testing dengan Postman:
1. Import collection `EcoShop_Postman_Collection.json`
2. Login dengan salah satu user sample
3. Token akan otomatis diset untuk request selanjutnya
4. Test semua endpoint sesuai dokumentasi

## 🔧 Development Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Generate API documentation
php artisan route:list

# Run tests (jika ada)
php artisan test

# Fresh migration dengan seeder
php artisan migrate:fresh --seed
```

## 🚦 Troubleshooting

### Error Permission (Linux)
```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Error Database Connection
- Pastikan MySQL service berjalan
- Cek kredential database di file `.env`
- Pastikan database sudah dibuat

### Error Composer Dependencies
```bash
composer update
composer install --no-dev --optimize-autoloader
```

### Error Laravel Key
```bash
php artisan key:generate
```

## 📝 License

Proyek ini menggunakan lisensi [MIT License](https://opensource.org/licenses/MIT).
