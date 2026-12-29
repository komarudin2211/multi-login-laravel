# Multi Login Dashboard

Aplikasi Laravel dengan multi login 2 peran (**admin** dan **user biasa**) dan dashboard yang mendukung chart (Chart.js).

## Fitur

- **Login multi peran** — admin dan user biasa diarahkan ke dashboard masing-masing setelah login.
- **Dashboard Admin** (`/admin/dashboard`):
  - Kartu statistik: total pengguna, total transaksi, total pendapatan, pendapatan bulan ini.
  - Chart batang pendapatan bulanan, doughnut komposisi kategori, pie distribusi peran pengguna.
  - **Kelola Pengguna** (`/admin/users`): tambah dan hapus akun (admin/user). Tidak bisa menghapus akun sendiri.
- **Dashboard User** (`/dashboard`):
  - Kartu statistik penjualan + chart garis pendapatan bulanan dan doughnut kategori (read-only).
- Proteksi role via middleware `admin` (user biasa mendapat 403 di halaman admin).
- Password di-hash (`hashed` cast), CSRF protection, session regeneration saat login/logout.
- Database **SQLite** (bawaan Laravel, tanpa perlu server database terpisah).

## Akun Demo

| Peran | Email               | Password   |
|-------|---------------------|------------|
| Admin | admin@example.com   | password   |
| User  | user@example.com    | password   |

## Menjalankan

PHP terpasang via Homebrew di `/opt/homebrew/bin` (belum ada di PATH default shell):

```bash
export PATH="/opt/homebrew/bin:$PATH"
cd multi-login-dashboard

# siapkan database + akun demo + data penjualan contoh
php artisan migrate:fresh --seed

# jalankan server
php artisan serve
```

Buka http://127.0.0.1:8000 — halaman login menampilkan akun demo.

> Tailwind CSS dan Chart.js dimuat via CDN, jadi butuh koneksi internet saat membuka halaman.

## Testing

```bash
php artisan test
```

15 feature tests mencakup: login/logout, redirect per peran, proteksi halaman admin (403), render chart, dan CRUD pengguna.

## Pindah ke MySQL (opsional)

Ubah `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multi_login
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan `php artisan migrate:fresh --seed`.

## Struktur Penting

```
app/Http/Controllers/AuthController.php        # login, logout, redirect per peran
app/Http/Controllers/DashboardController.php   # data statistik + chart
app/Http/Controllers/Admin/UserController.php  # kelola pengguna (khusus admin)
app/Http/Middleware/EnsureUserIsAdmin.php      # proteksi role admin
app/Models/{User,Sale}.php
database/migrations/*_add_role_to_users_table.php
database/migrations/*_create_sales_table.php
database/seeders/DatabaseSeeder.php            # akun demo + data penjualan 12 bulan
resources/views/auth/login.blade.php
resources/views/admin/{dashboard,users/index}.blade.php
resources/views/user/dashboard.blade.php
resources/views/partials/sales-charts.blade.php
tests/Feature/{AuthTest,DashboardTest}.php
```
