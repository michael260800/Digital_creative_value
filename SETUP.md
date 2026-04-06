# Digital Creative Value - Setup Guide

Setup lengkap project sudah siap! Ikuti langkah-langkah di bawah untuk menjalankan aplikasi.

## ⚡ Quick Start (5 Menit)

### 1. **Install Dependencies**
```bash
composer install
npm install
```

### 2. **Setup Database**
Pastikan MySQL sudah berjalan, lalu:
```bash
php artisan migrate --seed
```

### 3. **Setup Filament Admin**
```bash
php artisan filament:install --panels
php artisan make:filament-user
```

Ikuti prompt untuk membuat user admin.

### 4. **Build Assets**
```bash
npm run build
```

### 5. **Run Development Server**
```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**
Admin panel di: **http://localhost:8000/admin**

---

## 📋 Struktur Project

```
d:\DIGREVA\
├── app/
│   ├── Models/              # Database models
│   ├── Http/Controllers/    # Controllers
│   ├── Filament/            # Admin panel resources
│   ├── Helpers/             # Helper functions
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Schema definitions
│   └── seeders/             # Sample data
├── resources/
│   ├── views/               # Blade templates
│   ├── css/                 # Tailwind CSS
│   └── js/                  # Alpine.js & AOS
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes
├── public/                  # Public assets
├── config/                  # Configuration files
└── bootstrap/               # Bootstrap files
```

---

## 🗄️ Database Setup

### Skip & Gunakan SQLite (Untuk Development Cepat)
Jika tidak ingin setup MySQL:

1. Buka `.env` dan ubah:
```env
DB_CONNECTION=sqlite
```

2. Jalankan:
```bash
php artisan migrate --seed
```

### Atau Setup MySQL (Recommended)

1. Buat database baru di MySQL:
```bash
mysql -u root -p
> CREATE DATABASE digital_creative_value;
> EXIT;
```

2. Update `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_creative_value
DB_USERNAME=root
DB_PASSWORD=
```

3. Jalankan migra dan seeding:
```bash
php artisan migrate --seed
```

---

## 👤 Create Admin User

```bash
php artisan make:filament-user
```

Atau langsung di database:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
]);
```

---

## 🎨 Frontend Development

### Watch Mode (Auto-refresh pada perubahan)
```bash
npm run dev
```

### Production Build
```bash
npm run build
```

---

## 📝 Environment Variables

File `.env` sudah dibuat. Edit jika diperlukan:

```env
APP_NAME=Digital Creative Value
APP_ENV=local
APP_KEY=base64:xxxxx          # Akan auto-generate
APP_URL=http://localhost:8000

DB_CONNECTION=mysql           # atau sqlite
DB_DATABASE=digital_creative_value
DB_USERNAME=root
DB_PASSWORD=

MAIL_DRIVER=log              # Untuk dev, ganti SMTP di production
```

---

## 🔧 Perintah Penting

```bash
# Generate app key
php artisan key:generate

# Database
php artisan migrate           # Jalankan migrations
php artisan migrate:refresh   # Rollback & re-run all
php artisan migrate:reset     # Rollback semua
php artisan seed:seed         # Jalankan seeders
php artisan db:seed           # Sama seperti di atas

# Filament
php artisan filament:install --panels
php artisan make:filament-resource Service
php artisan make:filament-page Dashboard

# Cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Storage
php artisan storage:link      # Link public storage

# Assets
npm run build                 # Build production
npm run dev                   # Watch mode
```

---

## 🌐 Routes

### Frontend Routes
| Route | Description |
|-------|-------------|
| `/` | Home page |
| `/kontak` | Contact form |
| `/portofolio` | Portfolio list |
| `/portofolio/{slug}` | Portfolio detail |

### Admin Routes
| Route | Description |
|-------|-------------|
| `/admin` | Admin dashboard |
| `/admin/layanan` | Manage services |
| `/admin/lead` | Manage leads |

---

## 🗃️ Database Tables

- `services` - Layanan (Animasi 2D, Motion Graphics, dll)
- `packages` - Paket per layanan
- `portfolios` - Project portfolio
- `testimonials` - Testimoni klien
- `leads` - Lead/prospek dari contact form
- `users` - Admin users

---

## 🚀 Deployment

### Siapkan untuk Production:

1. Update `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize Laravel:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

3. Build frontend:
```bash
npm run build
```

4. Jalankan migrations di server:
```bash
php artisan migrate --force
php artisan filament:install --panels
```

---

## ⚠️ Troubleshooting

### "SQLSTATE[HY000]: General error: 1030"
Gunakan SQLite atau pastikan MySQL running.

### "Access denied for user 'root'"
Cek kredensial database di `.env`

### Composer not found
Install Composer: https://getcomposer.org

### npm packages error
Coba delete `node_modules` & `package-lock.json`, lalu `npm install` ulang.

### View [home] not found
Pastikan cache sudah di-clear:
```bash
php artisan view:clear
```

---

## 📞 Support

- WhatsApp: 0895-343-346-237
- Email: hello@example.com
- Lokasi: Muntilan, Magelang

---

## 📄 License

MIT License - Lihat LICENSE file

---

**Status**: ✅ Setup Lengkap - Siap Dijalankan!

Happy Coding! 🚀
