# Sistem Inventory Laravel 12

Sistem manajemen inventory yang dirancang untuk mengelola daftar produk, stok masuk/keluar, dan laporan dengan two-role user system (Admin dan Warehouse/Kasir).

## Fitur Utama

### 1. **Manajemen Produk**
- Tambah, edit, dan hapus produk
- Kategori produk yang terorganisir
- Pencatatan harga dan unit produk
- Tracking stok real-time

### 2. **Stok Masuk**
- Pencatatan barang masuk dengan referensi unik
- Automatis update stok produk
- Catatan untuk setiap transaksi stok masuk

### 3. **Stok Keluar**
- Pencatatan barang keluar dengan alasan (Penjualan, Retur, Kerusakan, Lain-lain)
- Validasi ketersediaan stok sebelum pengurangan
- Pencatatan user yang melakukan transaksi

### 4. **Laporan Komprehensif**
- **Laporan Stok**: Lihat pergerakan stok per produk
- **Laporan Transaksi**: Detail stok masuk dan keluar
- **Laporan Per Kategori**: Analisis stok berdasarkan kategori
- Filter tanggal untuk analisis periode tertentu

### 5. **Sistem User dengan Role**
- **Admin**: Akses penuh ke semua fitur termasuk laporan
- **Warehouse/Kasir**: Akses ke daftar produk, stok masuk, dan stok keluar

## Requirement

- PHP 8.2 atau lebih tinggi
- Composer
- SQLite atau database lain

## Instalasi

### 1. Masuk ke Project
```bash
cd sistem_inventory
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate:fresh --seed
```

Ini akan membuat database dengan data awal termasuk:
- 2 user (Admin dan Warehouse)
- 4 kategori produk (Elektronik, Pakaian, Makanan, Furniture)

### 5. Jalankan Server
```bash
php artisan serve
```

Server akan berjalan di `http://127.0.0.1:8000`

## Login Default

### Admin User
- Email: `admin@inventory.local`
- Password: `password`

### Warehouse User
- Email: `warehouse@inventory.local`
- Password: `password`

## Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── StockInController.php
│   │   ├── StockOutController.php
│   │   └── ReportController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Product.php
│   ├── Category.php
│   ├── StockIn.php
│   └── StockOut.php
database/
├── migrations/
└── seeders/
    └── DatabaseSeeder.php
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── dashboard/
    ├── products/
    ├── stock-in/
    ├── stock-out/
    └── reports/
routes/
├── web.php
└── auth.php
```

## Database Schema

### Users Table
- id
- name
- email
- password
- role (admin/warehouse)
- phone
- address
- timestamps

### Products Table
- id
- code (unik)
- name
- category_id
- description
- price
- stock
- unit
- timestamps

### Categories Table
- id
- name
- description
- timestamps

### Stock Ins Table
- id
- reference (unik)
- product_id
- user_id
- quantity
- notes
- timestamps

### Stock Outs Table
- id
- reference (unik)
- product_id
- user_id
- quantity
- reason
- notes
- timestamps

## Fitur Role-Based Access

### Admin User Bisa:
- Melihat Dashboard
- Mengelola Produk (CRUD)
- Melihat Stok Masuk
- Mengelola Stok Keluar (Create, Read, Delete)
- Mengakses semua Laporan
- Menghapus transaksi

### Warehouse/Kasir User Bisa:
- Melihat Dashboard
- Melihat Daftar Produk
- Membuat & Melihat Stok Masuk
- Membuat & Melihat Stok Keluar
- Tidak bisa mengakses Laporan
- Tidak bisa menghapus transaksi

## Teknologi yang Digunakan

- **Framework**: Laravel 12
- **Database**: SQLite (bisa diganti dengan MySQL/PostgreSQL)
- **Frontend**: Bootstrap 5
- **UI Icons**: Bootstrap Icons
- **Authentication**: Laravel Built-in Auth

## API Routes

```
GET    / → Redirect ke Login
GET    /dashboard → Dashboard
GET    /products → Daftar Produk
POST   /products → Tambah Produk
GET    /products/{id} → Detail Produk
PUT    /products/{id} → Update Produk
DELETE /products/{id} → Hapus Produk
GET    /stock-in → Daftar Stok Masuk
POST   /stock-in → Tambah Stok Masuk
GET    /stock-in/{id} → Detail Stok Masuk
DELETE /stock-in/{id} → Hapus Stok Masuk
GET    /stock-out → Daftar Stok Keluar
POST   /stock-out → Tambah Stok Keluar
GET    /stock-out/{id} → Detail Stok Keluar
DELETE /stock-out/{id} → Hapus Stok Keluar
GET    /reports → Menu Laporan (Admin only)
GET    /reports/stock → Laporan Stok (Admin only)
GET    /reports/transactions → Laporan Transaksi (Admin only)
GET    /reports/category → Laporan Kategori (Admin only)
```

## Troubleshooting

### Database Error
```bash
# Reset database
php artisan migrate:fresh --seed
```

### Session Issue
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
```

### Permission Issue
Pastikan folder `storage` dan `bootstrap/cache` memiliki write permission.

## Support & Development

Untuk pengembangan lebih lanjut, Anda dapat:
- Menambah fitur laporan lebih detail
- Export laporan ke PDF
- Implementasi barcode scanning untuk stok
- Dashboard analytics yang lebih canggih
- Mobile app dengan Laravel API

## License

Sistem ini dibuat untuk kebutuhan internal. Anda bebas untuk mengmodifikasi sesuai kebutuhan.

---

**Dibuat dengan ❤️ menggunakan Laravel 12**

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
