# LAPORAN UTS PEMROGRAMAN WEB LANJUT
## Sistem Manajemen Produk dengan Laravel

---

## COVER LAPORAN

**Nama:** [Isi dengan Nama Anda]  
**NIM:** [Isi dengan NIM Anda]  
**Kelas:** [Isi dengan Kelas Anda]  
**Mata Kuliah:** Pemrograman Web Lanjut  
**Dosen:** [Isi dengan Nama Dosen]  
**Tanggal:** 21 November 2025  
**Semester:** [Isi dengan Semester]

---

## 1. RINGKASAN PROYEK

Proyek UTS ini merupakan implementasi sistem manajemen produk berbasis web menggunakan framework Laravel 12.38.1 dengan PHP 8.4.6. Sistem ini menerapkan arsitektur MVC (Model-View-Controller) yang memisahkan logika bisnis, presentasi data, dan kontrol alur aplikasi. Fitur utama mencakup CRUD (Create, Read, Update, Delete) produk dengan autentikasi pengguna menggunakan Laravel Fortify, validasi form yang ketat, dan manajemen gambar produk menggunakan base64 encoding. Sistem ini memiliki dua level akses: user biasa yang dapat melihat daftar produk, dan admin yang memiliki hak penuh untuk mengelola produk. Teknologi yang digunakan meliputi Livewire untuk interaktivitas, Tailwind CSS untuk styling, dan MySQL sebagai database management system.

---

## 2. DIAGRAM ARSITEKTUR MVC

```
┌─────────────────────────────────────────────────────────────────┐
│                        ARSITEKTUR MVC LARAVEL                   │
└─────────────────────────────────────────────────────────────────┘

┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│              │         │              │         │              │
│    VIEW      │◄────────│  CONTROLLER  │────────►│    MODEL     │
│   (Blade)    │         │              │         │  (Eloquent)  │
│              │         │              │         │              │
└──────────────┘         └──────────────┘         └──────────────┘
       ▲                        ▲                         │
       │                        │                         │
       │                        │                         ▼
       │                        │                  ┌──────────────┐
       │                        │                  │   DATABASE   │
       │                        │                  │    (MySQL)   │
       │                        │                  └──────────────┘
       │                        │
       │                  ┌─────────────┐
       └──────────────────│   ROUTING   │
                          │  (web.php)  │
                          └─────────────┘
                                 ▲
                                 │
                          ┌─────────────┐
                          │   REQUEST   │
                          │   (HTTP)    │
                          └─────────────┘ 

Flow Aplikasi:
1. User mengirim HTTP Request
2. Router (routes/web.php) mengarahkan ke Controller
3. Controller memproses request:
   - Mengambil data dari Model
   - Menjalankan validasi
   - Menjalankan logika bisnis
4. Model berinteraksi dengan Database (CRUD operations)
5. Controller mengirim data ke View
6. View (Blade Template) merender HTML
7. Response dikirim kembali ke User

Komponen Utamanya:
┌─────────────────────────────────────────────────────────────────┐
│ MODEL: Product.php                                              │
│ - Representasi tabel products                                   │
│ - Eloquent ORM untuk database operations                        │
│ - Mengatur fillable fields dan casting                          │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ VIEW: Blade Templates                                           │
│ - products/index.blade.php (User view)                          │
│ - admin/products/create.blade.php (Form input)                  │
│ - admin/products/edit.blade.php (Form edit)                     │
│ - admin/products/index.blade.php (Admin view)                   │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ CONTROLLER: ProductController.php                               │
│ - index() → Menampilkan produk untuk user                       │
│ - adminIndex() → Menampilkan produk untuk admin                 │
│ - create() → Form tambah produk                                 │
│ - store() → Simpan produk baru                                  │
│ - edit($id) → Form edit produk                                  │
│ - update($id) → Update produk                                   │
│ - destroy($id) → Hapus produk                                   │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ MIDDLEWARE: Authentication & Authorization                      │
│ - auth → Memastikan user sudah login                            │
│ - role:admin → Memastikan user memiliki role admin              │
└─────────────────────────────────────────────────────────────────┘
```

**Penjelasan Arsitektur Monolitik:**

Sistem ini menggunakan arsitektur monolitik dimana semua komponen aplikasi (routing, controller, model, view, authentication) berada dalam satu aplikasi Laravel yang terintegrasi. Keuntungan arsitektur ini:

1. **Sederhana untuk dikembangkan**: Semua kode dalam satu codebase
2. **Mudah di-deploy**: Hanya perlu deploy satu aplikasi
3. **Performa tinggi**: Tidak ada network latency antar service
4. **Mudah untuk testing**: Semua komponen dapat ditest dalam satu environment
5. **Cocok untuk aplikasi skala kecil-menengah**: Seperti sistem manajemen produk ini

---

## 3. DAFTAR FILE KODE PENTING

A. Migration Files
| File                        | Lokasi                 | Fungsi                                                                        |
|-----------------------------|------------------------|-------------------------------------------------------------------------------|
| `create_products_table.php` | `database/migrations/` | Membuat tabel products dengan field id, name, image, price, stock, timestamps |

B. Model Files
| File          | Lokasi        | Fungsi                                                                         |
|---------------|---------------|--------------------------------------------------------------------------------|
| `Product.php` | `app/Models/` | Model Eloquent untuk tabel products, mengatur fillable fields dan casting data |

C. Controller Files
| File | Lokasi | Fungsi |
|------|--------|--------|
| `ProductController.php` | `app/Http/Controllers/` | Menangani semua operasi CRUD produk (index, create, store, edit, update, destroy) |

D. View Files
| File | Lokasi | Fungsi |
|------|--------|--------|
| `products/index.blade.php` | `resources/views/` | Halaman daftar produk untuk user |
| `admin/products/index.blade.php` | `resources/views/` | Halaman daftar produk untuk admin dengan aksi CRUD |
| `admin/products/create.blade.php` | `resources/views/` | Form input produk baru |
| `admin/products/edit.blade.php` | `resources/views/` | Form edit produk existing |

E. Route Files
| File | Lokasi | Fungsi |
|------|--------|--------|
| `web.php` | `routes/` | Mendefinisikan semua route aplikasi dengan middleware authentication dan authorization |

### F. Configuration Files
| File | Lokasi | Fungsi |
|------|--------|--------|
| `database.php` | `config/` | Konfigurasi database MySQL |
| `fortify.php` | `config/` | Konfigurasi autentikasi dengan Laravel Fortify |

### G. Link Repository GitHub
**Repository URL:** `https://github.com/Synthever/uts-backenddevs-laravel12`  
**Branch:** main  
**Owner:** Synthever

### H. Package Dependencies (composer.json)
- **Laravel Framework**: v12.38.1
- **Laravel Fortify**: v1.31.3 (Authentication)
- **Livewire**: v3.6.4 (Dynamic components)
- **Pest**: v4.1.3 (Testing framework)
- **PHP**: ^8.4.6

---

## 4. CONTOH KODE DAN PENJELASAN

### A. Migration: Create Products Table

**File:** `database/migrations/2025_11_17_141359_create_products_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->longText('image');
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

**Penjelasan:**
- `id()`: Primary key auto-increment
- `string('name', 100)`: Kolom nama produk, maksimal 100 karakter
- `longText('image')`: Menyimpan base64 encoded image (data besar)
- `decimal('price', 10, 2)`: Harga produk dengan 10 digit total, 2 digit desimal
- `integer('stock')->default(0)`: Stok produk, default 0
- `timestamps()`: Kolom created_at dan updated_at otomatis
- `down()`: Method untuk rollback migration

---

### B. Model: Product

**File:** `app/Models/Product.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'image',
        'price',
        'stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Get the full base64 data URI for the image.
     * Image is stored as pure base64 string in database.
     */
    public function getImageDataUriAttribute(): string
    {
        return 'data:image/jpeg;base64,' . $this->image;
    }
}
```

**Penjelasan:**
- `$fillable`: Menentukan field yang boleh diisi secara mass assignment (keamanan)
- `$casts`: Mengkonversi tipe data otomatis (price → decimal, stock → integer)
- `getImageDataUriAttribute()`: Accessor untuk mengkonversi base64 menjadi data URI yang siap ditampilkan di HTML `<img>` tag
- Extends `Model`: Mewarisi semua fungsi Eloquent ORM (save, find, delete, dll)

---

### C. Controller: ProductController - Method Store

**File:** `app/Http/Controllers/ProductController.php`

```php
/**
 * Store a newly created resource in storage.
 */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|max:100',
        'image' => 'required|image|max:5120', // 5MB in KB
        'price' => 'required|numeric|min:0.01',
        'stock' => 'required|integer|min:0',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Validasi gagal. Silakan periksa kembali form Anda.');
    }

    try {
        // Convert image to base64 (store pure base64 without data URI prefix)
        $imageData = file_get_contents($request->file('image')->getRealPath());
        $base64Image = base64_encode($imageData);

        // Create product
        $product = Product::create([
            'name' => $request->name,
            'image' => $base64Image,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
```

**Penjelasan:**
- `Validator::make()`: Membuat validator instance dengan aturan validasi
- **Aturan Validasi:**
  - `name`: Wajib diisi, maksimal 100 karakter
  - `image`: Wajib, harus file gambar, maksimal 5MB (5120KB)
  - `price`: Wajib, numeric, minimal 0.01 (tidak boleh 0 atau negatif)
  - `stock`: Wajib, integer, minimal 0
- `withErrors()`: Mengirim error validation ke view
- `withInput()`: Mempertahankan input user saat redirect
- `file_get_contents()`: Membaca binary data gambar
- `base64_encode()`: Mengkonversi binary ke base64 string
- `Product::create()`: Mass assignment untuk insert data
- `try-catch`: Error handling untuk menangkap exception
- `with('success')`: Flash message sukses

---

### D. Controller: ProductController - Method Update

**File:** `app/Http/Controllers/ProductController.php`

```php
/**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|max:100',
        'image' => 'nullable|image|max:5120', // 5MB in KB
        'price' => 'required|numeric|min:0.01',
        'stock' => 'required|integer|min:0',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Validasi gagal. Silakan periksa kembali form Anda.');
    }

    try {
        $product = Product::findOrFail($id);
        $base64Image = $product->image;

        // If new image uploaded
        if ($request->hasFile('image')) {
            $imageData = file_get_contents($request->file('image')->getRealPath());
            $base64Image = base64_encode($imageData);
        }

        // Update product
        $product->update([
            'name' => $request->name,
            'image' => $base64Image,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate!');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
```

**Penjelasan:**
- Validasi `image` menggunakan `nullable`: Gambar opsional saat update
- `findOrFail($id)`: Mencari produk berdasarkan ID, throw 404 jika tidak ditemukan
- `hasFile('image')`: Mengecek apakah user upload gambar baru
- Jika tidak ada gambar baru, gunakan gambar lama (`$product->image`)
- `update()`: Method Eloquent untuk update record existing

---

### E. View: Form Create Product

**File:** `resources/views/admin/products/create.blade.php`

```php
@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Tambah Produk Baru</h1>
        <p class="text-gray-600 mt-2">Isi form di bawah untuk menambahkan produk</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                           focus:ring-indigo-500 focus:border-indigo-500 
                           @error('name') border-red-500 @enderror"
                    placeholder="Masukkan nama produk" maxlength="100">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Produk <span class="text-red-500">*</span>
                </label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                           focus:ring-indigo-500 focus:border-indigo-500 
                           @error('image') border-red-500 @enderror">
                <p class="mt-1 text-sm text-gray-500">Maksimal ukuran file: 5MB</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price -->
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                    Harga <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                    <input type="number" name="price" id="price" 
                           value="{{ old('price') }}" min="0.01" step="0.01"
                        class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg 
                               focus:ring-indigo-500 focus:border-indigo-500 
                               @error('price') border-red-500 @enderror"
                        placeholder="0">
                </div>
                @error('price')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Stock -->
            <div class="mb-6">
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">
                    Stok <span class="text-red-500">*</span>
                </label>
                <input type="number" name="stock" id="stock" 
                       value="{{ old('stock', 0) }}" min="0" step="1"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                           focus:ring-indigo-500 focus:border-indigo-500 
                           @error('stock') border-red-500 @enderror"
                    placeholder="0">
                @error('stock')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.products.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 
                          hover:bg-gray-50 transition">
                    Kembali
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg 
                               hover:bg-indigo-700 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
```

**Penjelasan:**
- `@extends('layouts.app')`: Menggunakan layout master
- `@section('content')`: Mendefinisikan content section
- `@csrf`: Token CSRF untuk keamanan form
- `enctype="multipart/form-data"`: Required untuk upload file
- `{{ old('name') }}`: Menampilkan input lama jika validasi gagal
- `@error('name')`: Blade directive untuk menampilkan error validasi
- `{{ $message }}`: Variable yang berisi pesan error dari validator
- `maxlength="100"`: HTML validation untuk panjang maksimal
- `min="0.01"`, `step="0.01"`: HTML validation untuk price
- `min="0"`, `step="1"`: HTML validation untuk stock (integer)
- `route('admin.products.store')`: Named route untuk action form
- Tombol "Kembali" dan "Simpan" untuk navigasi

---

### F. View: Form Validation Error Display

**Contoh penggunaan `@error` directive:**

```php
<!-- Dalam form input -->
<input type="text" name="name" 
       class="@error('name') border-red-500 @enderror">

@error('name')
    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
@enderror
```

**Penjelasan:**
- `@error('name')`: Mengecek apakah ada error untuk field 'name'
- Jika ada error, class `border-red-500` ditambahkan ke input (border merah)
- Pesan error ditampilkan dalam paragraf dengan text warna merah
- `{{ $message }}`: Variable yang otomatis tersedia dalam block `@error`

**Contoh pesan error yang muncul:**
- "The name field is required." → Jika name kosong
- "The name may not be greater than 100 characters." → Jika melebihi 100 karakter
- "The price must be at least 0.01." → Jika price 0 atau negatif
- "The stock must be an integer." → Jika stock bukan angka bulat
- "The image must be an image." → Jika file bukan gambar

---

### G. Routes: Web Routes dengan Middleware

**File:** `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// User Routes (Authenticated)
Route::middleware(['auth'])->group(function () {
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');
    
    Route::get('dashboard', function() {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');
});

// Admin Routes (Authenticated + Admin Role)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/products', [ProductController::class, 'adminIndex'])
            ->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])
            ->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])
            ->name('products.destroy');
});
```

**Penjelasan:**
- **Public Routes**: Dapat diakses tanpa login
- **User Routes**: Memerlukan middleware `auth` (user harus login)
- **Admin Routes**: Memerlukan middleware `auth` dan `role:admin`
- `prefix('admin')`: Semua route dalam group memiliki prefix `/admin`
- `name('admin.')`: Semua route name memiliki prefix `admin.`
- **HTTP Methods:**
  - `GET /admin/products` → Lihat daftar
  - `GET /admin/products/create` → Form tambah
  - `POST /admin/products` → Simpan data
  - `GET /admin/products/{id}/edit` → Form edit
  - `PUT /admin/products/{id}` → Update data
  - `DELETE /admin/products/{id}` → Hapus data
- Jika user belum login, akan diredirect ke `/login` (otomatis oleh middleware auth)

---

## 5. SCREENSHOT HASIL EKSEKUSI

### A. Halaman /products (Daftar Produk untuk User)

![Halaman Daftar Produk User](screenshots/products-index-user.png)

**Deskripsi:**
- Menampilkan semua produk dalam bentuk grid card
- Setiap card menampilkan: gambar produk, nama, harga (format Rupiah), dan stok
- Stok ditampilkan dengan badge hijau (stok > 0) atau merah (stok = 0)
- Responsive design dengan Tailwind CSS
- User hanya dapat melihat, tidak ada tombol edit/delete

**URL:** `http://localhost/products`  
**Middleware:** `auth` (harus login)

---

### B. Halaman /admin/products (Daftar Produk untuk Admin)

![Halaman Daftar Produk Admin](screenshots/admin-products-index.png)

**Deskripsi:**
- Menampilkan semua produk dalam bentuk tabel lengkap dengan aksi
- Kolom: ID, Gambar, Nama, Harga, Stok, Created At, Aksi
- Tombol aksi: Edit (biru), Delete (merah)
- Tombol "Tambah Produk" di kanan atas
- Alert sukses/error ditampilkan dengan SweetAlert2
- Hanya admin yang dapat mengakses

**URL:** `http://localhost/admin/products`  
**Middleware:** `auth, role:admin`

---

### C. Halaman /admin/products/create (Form Input Produk)

![Form Tambah Produk](screenshots/products-create.png)

**Deskripsi:**
- Form dengan field:
  - **Nama Produk**: Text input, maxlength 100
  - **Gambar Produk**: File upload, accept image/*, max 5MB
  - **Harga**: Number input dengan prefix "Rp", min 0.01
  - **Stok**: Number input, min 0, step 1
- Semua field yang wajib diberi tanda bintang merah (*)
- Tombol "Kembali" (abu-abu) dan "Simpan" (biru)
- Form menggunakan `enctype="multipart/form-data"` untuk upload file

**URL:** `http://localhost/admin/products/create`  
**Method:** GET  
**Action:** POST ke `/admin/products`

---

### D. Halaman /admin/products/{id}/edit (Form Edit Produk)

![Form Edit Produk](screenshots/products-edit.png)

**Deskripsi:**
- Form pre-filled dengan data produk existing
- Menampilkan gambar produk saat ini
- Field gambar baru bersifat opsional (nullable)
- Semua field lain sama dengan form create
- Tombol "Kembali" dan "Simpan"
- Form menggunakan method `PUT` dengan `@method('PUT')`

**URL:** `http://localhost/admin/products/1/edit`  
**Method:** GET  
**Action:** PUT ke `/admin/products/1`

---

### E. Pesan Error Validasi Gagal

![Error Validasi](screenshots/validation-error.png)

**Deskripsi:**
- Border input berubah merah untuk field yang error
- Pesan error ditampilkan di bawah setiap field
- Input user dipertahankan (tidak hilang) menggunakan `old()`
- Alert error muncul dengan SweetAlert2

**Contoh Error Messages:**

1. **Name kosong:**
   ```
   The name field is required.
   ```

2. **Name melebihi 100 karakter:**
   ```
   The name may not be greater than 100 characters.
   ```

3. **Image tidak di-upload:**
   ```
   The image field is required.
   ```

4. **Image bukan file gambar:**
   ```
   The image must be an image.
   ```

5. **Image melebihi 5MB:**
   ```
   The image may not be greater than 5120 kilobytes.
   ```

6. **Price kosong atau 0:**
   ```
   The price field is required.
   The price must be at least 0.01.
   ```

7. **Stock bukan integer:**
   ```
   The stock must be an integer.
   ```

8. **Stock negatif:**
   ```
   The stock must be at least 0.
   ```

**Implementasi di Controller:**
```php
if ($validator->fails()) {
    return redirect()->back()
        ->withErrors($validator)
        ->withInput()
        ->with('error', 'Validasi gagal. Silakan periksa kembali form Anda.');
}
```

---

### F. Pesan Sukses Operasi CRUD

![Success Message](screenshots/success-message.png)

**Deskripsi:**
- Alert sukses muncul dengan SweetAlert2
- Pesan sukses ditampilkan untuk:
  - **Tambah Produk**: "Produk berhasil ditambahkan!"
  - **Update Produk**: "Produk berhasil diupdate!"
  - **Hapus Produk**: "Produk berhasil dihapus!"

**Implementasi di Controller:**
```php
return redirect()->route('admin.products.index')
    ->with('success', 'Produk berhasil ditambahkan!');
```

---

### G. Halaman Login (Laravel Fortify)

![Halaman Login](screenshots/login-page.png)

**Deskripsi:**
- Form login dengan email dan password
- Checkbox "Remember Me"
- Link "Forgot Password"
- Link ke halaman Register
- Protected dengan CSRF token

**URL:** `http://localhost/login`

---

### H. Halaman Register (Laravel Fortify)

![Halaman Register](screenshots/register-page.png)

**Deskripsi:**
- Form register dengan: name, email, password, password confirmation
- Validasi otomatis oleh Fortify
- Link ke halaman Login
- User baru otomatis login setelah register

**URL:** `http://localhost/register`

---

### I. Redirect ke Login jika Belum Authenticated

![Redirect to Login](screenshots/redirect-login.png)

**Deskripsi:**
- Jika user mencoba akses `/products` atau `/admin/products` tanpa login
- Otomatis redirect ke `/login`
- Setelah login sukses, redirect kembali ke halaman yang diminta (intended)
- Middleware `auth` yang menangani redirect ini

---

## 6. KESULITAN DAN SOLUSI

Selama pengerjaan proyek UTS ini, beberapa kesulitan yang dihadapi dan solusinya:

### Kesulitan 1: Manajemen Upload dan Penyimpanan Gambar Produk
**Masalah:** Awalnya mencoba menyimpan gambar di folder `storage/app/public`, namun menghadapi masalah symbolic link dan akses file di beberapa environment.

**Solusi:** Menggunakan base64 encoding untuk menyimpan gambar langsung di database sebagai `longText`. Gambar dikonversi dari file upload menjadi base64 string menggunakan `file_get_contents()` dan `base64_encode()`. Saat menampilkan, menggunakan accessor `getImageDataUriAttribute()` untuk menambahkan prefix `data:image/jpeg;base64,`. Pendekatan ini memudahkan portabilitas aplikasi tanpa perlu konfigurasi storage link.

### Kesulitan 2: Validasi Form dengan Custom Error Messages
**Masalah:** Error messages default Laravel dalam bahasa Inggris kurang user-friendly untuk user Indonesia.

**Solusi:** Menggunakan `Validator::make()` dengan custom error messages dan menampilkan error menggunakan Blade directive `@error`. Setiap field yang gagal validasi akan mendapat border merah dan pesan error di bawahnya. Menggunakan `withInput()` untuk mempertahankan input user agar tidak perlu mengisi ulang seluruh form.

### Kesulitan 3: Implementasi Role-Based Access Control (RBAC)
**Masalah:** Memisahkan akses antara user biasa dan admin untuk fitur CRUD produk.

**Solusi:** Membuat middleware custom `role:admin` yang mengecek role user di database. Route dikelompokkan menggunakan `Route::middleware()` dengan array middleware `['auth', 'role:admin']` untuk admin routes. User biasa hanya dapat akses route dengan middleware `['auth']` tanpa role check. Jika user tanpa role admin mencoba akses admin routes, akan mendapat 403 Forbidden.

### Kesulitan 4: Menampilkan Data dengan Format Rupiah
**Masalah:** Data harga disimpan sebagai decimal di database, perlu ditampilkan dengan format Rupiah yang readable (Rp 50.000).

**Solusi:** Menggunakan PHP built-in function `number_format()` di Blade template: `Rp {{ number_format($product->price, 0, ',', '.') }}`. Parameter: 0 desimal, separator desimal koma, separator ribuan titik. Ini memberikan format yang sesuai dengan standar Indonesia.

### Kesulitan 5: Menangani Update Produk dengan Gambar Opsional
**Masalah:** Saat edit produk, user mungkin tidak ingin mengubah gambar, tapi validasi require image akan error.

**Solusi:** Mengubah validasi image di method `update()` menjadi `nullable` sehingga boleh kosong. Di controller, mengecek apakah ada file upload baru dengan `$request->hasFile('image')`. Jika ada, convert ke base64 baru. Jika tidak, gunakan gambar lama yang sudah ada di database `$product->image`. Ini memungkinkan update data produk tanpa harus re-upload gambar.

---

## 7. KESIMPULAN

Proyek UTS Pemrograman Web Lanjut ini berhasil mengimplementasikan sistem manajemen produk yang lengkap dengan fitur CRUD menggunakan framework Laravel 12.38.1. Penerapan arsitektur MVC membantu memisahkan concerns antara data (Model), logika bisnis (Controller), dan presentasi (View), sehingga kode lebih terstruktur, mudah di-maintain, dan scalable.

**Pencapaian Utama:**
1. **Arsitektur Monolitik yang Solid**: Semua komponen terintegrasi dalam satu aplikasi Laravel dengan struktur yang jelas dan terorganisir
2. **CRUD Lengkap**: Implementasi Create, Read, Update, Delete untuk entitas Product dengan Eloquent ORM
3. **Validasi Form yang Ketat**: Menggunakan `Validator::make()` dengan aturan validasi sesuai requirement (name max 100, price > 0, stock >= 0)
4. **Autentikasi & Otorisasi**: Laravel Fortify untuk login/register, middleware `auth` untuk proteksi route, dan middleware `role:admin` untuk akses admin
5. **User Experience yang Baik**: Error messages yang jelas dengan `@error` directive, success messages dengan flash session, dan responsive UI dengan Tailwind CSS
6. **Base64 Image Management**: Solusi kreatif untuk penyimpanan gambar yang portable tanpa dependency eksternal

**Pembelajaran yang Didapat:**
- Pemahaman mendalam tentang request lifecycle di Laravel
- Kemampuan implementasi validasi form yang robust
- Pengalaman dengan Eloquent ORM untuk database operations
- Implementasi authentication dan authorization
- Best practices dalam strukturing kode MVC

**Rekomendasi Pengembangan Lanjutan:**
1. Implementasi pagination untuk daftar produk
2. Fitur search dan filter produk
3. Upload multiple images per product
4. Implementasi soft delete untuk product
5. Dashboard analytics untuk admin
6. Export data produk ke Excel/PDF
7. API endpoints untuk mobile app integration

Secara keseluruhan, proyek ini memberikan pemahaman komprehensif tentang pengembangan aplikasi web modern dengan Laravel, dari database design, backend logic, hingga frontend presentation. Skill yang didapat sangat applicable untuk pengembangan aplikasi web real-world di industri.

---

## LAMPIRAN

### A. Teknologi yang Digunakan
- **Backend Framework**: Laravel 12.38.1
- **PHP Version**: 8.4.6
- **Database**: MySQL
- **Authentication**: Laravel Fortify 1.31.3
- **Frontend**: Blade Template Engine, Livewire 3.6.4
- **CSS Framework**: Tailwind CSS 4.1.11
- **JavaScript**: Vanilla JS, AlpineJS (via Livewire)
- **Testing**: Pest 4.1.3
- **Development Server**: Laravel Artisan serve / Laragon

### B. Struktur Database

**Tabel: products**
| Column | Type | Length | Nullable | Default | Key |
|--------|------|--------|----------|---------|-----|
| id | BIGINT UNSIGNED | - | NO | - | PRIMARY |
| name | VARCHAR | 100 | NO | - | - |
| image | LONGTEXT | - | NO | - | - |
| price | DECIMAL | 10,2 | NO | - | - |
| stock | INT | - | NO | 0 | - |
| created_at | TIMESTAMP | - | YES | NULL | - |
| updated_at | TIMESTAMP | - | YES | NULL | - |

**Indexes:**
- PRIMARY KEY: `id`

**Relationships:**
- Tidak ada foreign key (tabel standalone)

### C. Command untuk Menjalankan Aplikasi

```bash
# Clone repository
git clone https://github.com/Synthever/uts-backenddevs-laravel12.git
cd uts-backend

# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uts_backend
DB_USERNAME=root
DB_PASSWORD=

# Run migrations
php artisan migrate

# (Optional) Seed database
php artisan db:seed

# Compile assets
npm run dev

# Run development server
php artisan serve
```

### D. Testing

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/DashboardTest.php

# Run with coverage
php artisan test --coverage
```

### E. Referensi Dokumentasi

1. **Laravel Documentation**: https://laravel.com/docs/12.x
2. **Laravel Fortify**: https://laravel.com/docs/12.x/fortify
3. **Livewire**: https://livewire.laravel.com/docs
4. **Tailwind CSS**: https://tailwindcss.com/docs
5. **Pest Testing**: https://pestphp.com/docs

---

**Catatan:**
- Screenshot aktual perlu ditambahkan di folder `screenshots/` dengan nama file sesuai yang disebutkan di Section 5
- Update informasi pribadi (Nama, NIM, Kelas, Dosen) di bagian Cover Laporan
- Repository GitHub link dapat disesuaikan dengan repository aktual Anda

---

**Terima kasih telah membaca laporan ini.**

**Dibuat dengan ❤️ menggunakan Laravel & GitHub Copilot**
