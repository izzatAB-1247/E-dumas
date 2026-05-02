# 🛡️ DUMAS – Sistem Pengaduan Masyarakat
**Laravel 12 | PHP 8.2+ | MySQL**

---

## ✅ Apa yang berubah dari Laravel 11 → 12 (di project ini)

| Hal | Laravel 11 | Laravel 12 (project ini) |
|---|---|---|
| Middleware alias | `AppServiceProvider` atau `Kernel` | **`bootstrap/app.php`** — `$middleware->alias(...)` |
| `$casts` di Model | `protected $casts = [...]` (array) | **`protected function casts(): array`** (method) |
| Seeder namespace | `App\Database\Seeds` | **`Database\Seeders`** |
| Migration files | `2024_…` prefix | **`0001_01_01_…`** untuk default Laravel tables |
| `$fillable` | `protected $fillable` | `protected array $fillable` (typed) |

---

## 📋 Fitur Lengkap

- Pengaduan publik (tanpa login)
- Lacak status dengan nomor kasus
- Login / Register (role: pengadu)
- **Admin / IRBAN V**: Verifikasi, Prioritas, Pemrosesan, Telaah, Audit, Laporan
- **Pimpinan**: Instruksi, Pengesahan (sahkan / kembalikan)
- Surat Tugas (cetak / print)
- Unduh Laporan (.txt)
- Progress stepper visual
- Responsive & mobile-friendly
- Tema merah & putih

---

## 🚀 Cara Setup

### 1. Buat project Laravel 12 baru (jika belum ada)
```bash
composer create-project laravel/laravel dumas
cd dumas
```

### 2. Copy file dari ZIP ini
Salin seluruh isi folder ZIP ke dalam folder `dumas/` Anda.
File yang ada akan **overwrite** file default Laravel — itu yang memang diinginkan.

### 3. Buat database
```sql
CREATE DATABASE dumas;
```

### 4. Atur `.env`
Buka `.env` (copy dari `.env.example`):
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dumas
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Install & migrate
```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link   # untuk file lampiran
```

### 6. Jalankan
```bash
php artisan serve
```
Buka: **http://127.0.0.1:8000**

---

## 🔑 Akun Default

| Role | Email | Password |
|---|---|---|
| **Admin / IRBAN V** | `admin@dumas.local` | `admin123` |
| **Pimpinan** | `pimpinan@dumas.local` | `pimpinan123` |
| **Pengadu** | `budi@example.com` | `pengadu123` |

---

## 📁 File yang Perlu Diperhatikan

```
bootstrap/app.php                              ← middleware alias 'role' didaftar DI SINI
app/Http/Middleware/RoleMiddleware.php          ← guard route per role
app/Models/User.php                            ← casts() as method
app/Models/Pengaduan.php                       ← casts() as method + accessors
database/migrations/
  0001_01_01_000000_create_users_table.php     ← users + sessions + password_reset_tokens
  0001_01_01_000001_create_cache_table.php     ← cache (Laravel default)
  0001_01_01_000002_create_jobs_table.php      ← jobs (Laravel default)
  2025_02_03_000000_create_pengaduans_table.php← tabel utama DUMAS
database/seeders/DatabaseSeeder.php            ← namespace Database\Seeders
resources/views/layouts/main.blade.php         ← master layout (CSS inline, no Vite needed)
```

---

## 🔄 Alur Pengaduan

```
Pengadu → Masuk → Verifikasi → Pemrosesan → Telaah → Audit → Laporan → Pengesahan → ✅ Selesai
```

Setiap tahap di-handle oleh **Admin**, kecuali **Instruksi** dan **Pengesahan** yang dilakukan oleh **Pimpinan**.
