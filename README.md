# E-Commerce Backend Monolitik - Laravel 12

Aplikasi backend monolitik e-commerce yang dibangun menggunakan Laravel 12 dengan fitur CRUD produk dan autentikasi pengguna berbasis role (Admin & User).

## 📋 Fitur Utama

- **Autentikasi Pengguna**: Login dan Register menggunakan Laravel Breeze/Fortify
- **Manajemen Produk (CRUD)**: Create, Read, Update, Delete produk (khusus Admin)
- **Role-based Access Control**: Middleware untuk memfilter akses Admin dan User
- **Upload Image**: Sistem upload gambar produk ke folder `public/temp/image`
- **Validasi Form**: Validasi komprehensif dengan error handling
- **SweetAlert2**: Notifikasi interaktif untuk feedback user
- **Responsive Design**: Tampilan yang user-friendly menggunakan Tailwind CSS

## 🏗️ Alasan Pemilihan Arsitektur Monolitik

### 1. **Kesederhanaan Pengembangan**
Arsitektur monolitik memungkinkan pengembangan yang lebih cepat dan sederhana untuk aplikasi e-commerce skala kecil hingga menengah. Semua komponen (controller, model, view) berada dalam satu codebase yang mudah dikelola.

### 2. **Kemudahan Deployment**
Dengan arsitektur monolitik, deployment menjadi lebih mudah karena hanya perlu mendeploy satu aplikasi. Tidak perlu mengatur komunikasi antar service seperti pada arsitektur microservices.

### 3. **Performa Optimal untuk Skala Kecil-Menengah**
Untuk aplikasi dengan traffic moderat, monolitik memberikan performa yang sangat baik karena tidak ada overhead komunikasi antar service. Semua proses berjalan dalam satu aplikasi.

### 4. **Debugging dan Testing Lebih Mudah**
Debugging menjadi lebih straightforward karena semua kode berada dalam satu aplikasi. Testing juga lebih mudah karena tidak perlu mengatur mock service atau komunikasi antar microservices.

### 5. **Konsistensi Data**
Dengan menggunakan satu database, konsistensi data lebih mudah dijaga. Transaction handling lebih sederhana tanpa perlu distributed transactions.

### 6. **Biaya Infrastruktur Lebih Rendah**
Monolitik membutuhkan resources server yang lebih sedikit dibandingkan microservices yang membutuhkan multiple containers/servers untuk setiap service.

### 7. **Learning Curve Lebih Rendah**
Untuk tim yang baru memulai atau aplikasi yang tidak terlalu kompleks, monolitik lebih mudah dipahami dan dipelajari.

## 🚀 Instalasi

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- MySQL/PostgreSQL

### Langkah Instalasi

1. **Clone Repository**
```bash
git clone <repository-url>
cd uts-backenddevs-laravel12
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecoms_backend_devs
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan Migration & Seeder**
```bash
php artisan migrate --seed
```

6. **Buat Storage Link**
```bash
php artisan storage:link
```

7. **Build Assets**
```bash
npm run build
```

8. **Jalankan Aplikasi**
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 👥 Default User Credentials

### Admin
- **Username**: admin
- **Email**: admin@example.com
- **Password**: password

### Regular User
- **Username**: user
- **Email**: user@example.com
- **Password**: password

## 📁 Struktur Database

### Table: users
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary Key |
| name | varchar(255) | Nama lengkap user |
| username | varchar(255) | Username (unique) |
| email | varchar(255) | Email (unique) |
| password | varchar(255) | Password (hashed) |
| role | enum('admin','user') | Role user |
| created_at | timestamp | Tanggal dibuat |
| updated_at | timestamp | Tanggal diupdate |

### Table: products
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary Key |
| name | varchar(100) | Nama produk |
| image | varchar(255) | Nama file gambar |
| price | decimal(10,2) | Harga produk |
| stock | integer | Jumlah stok |
| created_at | timestamp | Tanggal dibuat |
| updated_at | timestamp | Tanggal diupdate |

## 🛣️ Route List

### Public Routes
- `GET /` - Halaman home
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `GET /register` - Halaman register
- `POST /register` - Proses register

### User Routes (Auth Required)
- `GET /products` - List produk untuk user

### Admin Routes (Auth + Admin Role Required)
- `GET /admin/products` - List produk (admin)
- `GET /admin/products/create` - Form tambah produk
- `POST /admin/products` - Simpan produk baru
- `GET /admin/products/{id}/edit` - Form edit produk
- `PUT /admin/products/{id}` - Update produk
- `DELETE /admin/products/{id}` - Hapus produk

## 🎨 Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Frontend**: Blade Template, Tailwind CSS
- **Authentication**: Laravel Fortify
- **Validation**: Laravel Validator
- **Notification**: SweetAlert2
- **Database**: MySQL
- **File Upload**: Laravel File Storage

## 📝 Validasi Form

### Produk (Create & Update)
- **Name**: Required, maksimal 100 karakter
- **Image**: Required (create), optional (update), max 5MB, harus berupa image
- **Price**: Required, numeric, minimal 0.01
- **Stock**: Required, integer, minimal 0

## 🔒 Security Features

- CSRF Protection pada semua form
- Password hashing menggunakan bcrypt
- Role-based middleware untuk proteksi route
- Validasi input di sisi server
- File upload validation

## 📱 Responsive Design

Aplikasi menggunakan Tailwind CSS dengan desain yang responsive dan mobile-friendly, dengan warna-warna soft dan interface yang user-friendly.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
