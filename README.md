# Task Management Application - Laravel

Aplikasi manajemen tugas (To-Do List) dengan fitur autentikasi menggunakan Laravel.

## ✨ Fitur Aplikasi

### CRUD Task
- ✅ Create: Menambahkan task baru dengan nama dan deskripsi
- ✅ Read: Menampilkan semua task yang telah ditambahkan
- ✅ Update: Mengubah nama, deskripsi, dan status task
- ✅ Delete: Menghapus task

### Autentikasi & Authorization
- ✅ Login - User harus login untuk mengakses aplikasi
- ✅ Register - User baru dapat mendaftar
- ✅ Logout - User dapat keluar dari aplikasi
- ✅ Middleware Auth - Semua route CRUD dilindungi dengan middleware `auth`

### Status Task
- **Pending** - Task yang belum selesai (default)
- **Completed** - Task yang sudah selesai

## 📋 Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Node.js & NPM (optional, untuk asset compilation)

## 🚀 Cara Instalasi

### 1. Clone atau Download Repository

```bash
git clone https://github.com/7ofuuu/TP_Modul13.git
cd TP_Modul13.git
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Copy file `.env.example` menjadi `.env`:
```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buat database baru bernama `task_management` di phpMyAdmin atau MySQL:
```sql
CREATE DATABASE task_management;
```

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Jalankan Seeder (Optional)

Untuk membuat user default untuk testing:
```bash
php artisan db:seed
```

User default:
- Email: `admin@example.com`
- Password: `password`

### 8. Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://127.0.0.1:8000`

## 🛣️ Routes

### Public Routes (Tanpa Auth)
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `GET /register` - Halaman register
- `POST /register` - Proses register

### Protected Routes (Dengan Auth Middleware)
- `GET /` - Halaman utama (daftar task)
- `POST /tasks` - Menyimpan task baru
- `GET /tasks/{id}/edit` - Form edit task
- `PUT /tasks/{id}` - Update task
- `DELETE /tasks/{id}` - Hapus task
- `POST /logout` - Logout


## 📝 File Penting

### Controllers
- `app/Http/Controllers/TaskController.php` - Handle CRUD task
- `app/Http/Controllers/AuthController.php` - Handle autentikasi

### Models
- `app/Models/Task.php` - Model untuk tabel tasks
- `app/Models/User.php` - Model untuk tabel users

### Views
- `resources/views/index.blade.php` - Halaman utama
- `resources/views/edit.blade.php` - Form edit task
- `resources/views/login.blade.php` - Halaman login
- `resources/views/register.blade.php` - Halaman register

### Routes
- `routes/web.php` - Definisi semua routes

### Migrations
- `database/migrations/*_create_tasks_table.php` - Migration tasks
- `database/migrations/*_create_users_table.php` - Migration users

## 🎨 Teknologi yang Digunakan

- **Framework**: Laravel 11.x
- **Frontend**: Bootstrap 5.3
- **Database**: MySQL
- **Authentication**: Laravel Auth (Session-based)
