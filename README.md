# 🎨 Digital Creative Value - Laravel Web App

Full-stack Laravel application dengan Filament Admin Panel untuk solusi kreatif digital (Animasi 2D/3D, Motion Graphics, Website Development, Game Edukasi).

## ⚙️ Requirements

- **PHP** 8.1 atau lebih tinggi
- **Composer** (versi terbaru)
- **Node.js** 18+ & npm
- **MySQL** 8+ (atau SQLite untuk development)

## 🚀 Quick Start (5 Menit)

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Database
```bash
# Migrasi database + seeding data contoh
php artisan migrate --seed
```

### 3. Setup Filament Admin
```bash
php artisan filament:install --panels
php artisan make:filament-user
```

### 4. Build Frontend Assets
```bash
npm run build
```

### 5. Jalankan Development Server
```bash
php artisan serve
```

**Aplikasi siap di**: http://localhost:8000  
**Admin panel di**: http://localhost:8000/admin

---

## 📁 Project Structure

```
app/
├── Models/              → Database models (Service, Package, Portfolio, etc)
├── Http/Controllers/    → Web controllers
├── Filament/            → Admin panel resources
├── Helpers/             → Helper functions (WhatsAppHelper)
└── Providers/           → Service providers

database/
├── migrations/          → Database schema
└── seeders/             → Sample data

resources/
├── views/               → Blade templates
├── css/                 → Tailwind CSS
└── js/                  → Alpine.js & AOS

routes/
├── web.php              → Frontend routes
└── api.php              → API routes

config/                  → Configuration files
public/                  → Public assets
```

---

## 📝 Environment Setup

File `.env` sudah dibuat. Sesuaikan jika diperlukan:

```env
APP_NAME=Digital Creative Value
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_creative_value
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🗄️ Database

### Tables yang Tersedia:
- **services** - Daftar layanan
- **packages** - Paket harga per layanan
- **portfolios** - Project portfolio
- **testimonials** - Testimoni klien
- **leads** - Lead dari contact form
- **users** - Admin users

### Sample Data
Seeders otomatis membuat:
- 4 Services (Animasi 2D, Motion Graphics, Animasi 3D, Website Development)
- 12 Packages (3 per service)
- 3 Testimonials

---

## 👤 Admin User

Buat user admin dengan:
```bash
php artisan make:filament-user
```

Admin panel: `http://localhost:8000/admin`

---

## 🎨 Frontend Development

### Watch Mode (Auto-refresh)
```bash
npm run dev
```

### Production Build
```bash
npm run build
```

## 📦 Included Technologies

- **Laravel 11** - PHP framework
- **Filament 3** - Admin panel builder
- **Tailwind CSS** - Utility-first CSS
- **Alpine.js** - Lightweight JavaScript
- **Vite** - Modern build tool
- **AOS** - Scroll animation library

---

## 🔗 Routes

### Frontend
| Path | Deskripsi |
|------|-----------|
| `/` | Homepage |
| `/kontak` | Contact form |
| `/portofolio` | Portfolio listing |
| `/portofolio/{slug}` | Portfolio detail |

### Admin
| Path | Deskripsi |
|------|-----------|
| `/admin` | Dashboard |
| `/admin/layanan` | Manage services |
| `/admin/lead` | Manage leads |

---

## 🛠️ Common Commands

```bash
# Database
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed

# Cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Storage
php artisan storage:link

# Assets
npm run dev                # Watch mode
npm run build              # Production build
```

---

## 📱 WhatsApp Integration

Aplikasi menggunakan WhatsApp Business API untuk mengirim prospek langsung ke nomor yang ditentukan di `app/Helpers/WhatsAppHelper.php`.

Update nomor WhatsApp:
```php
// app/Helpers/WhatsAppHelper.php
const PHONE = '62895343346237';  // Update nomor Anda
```

---

## 🚀 Deployment

1. Set `.env` ke production:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Build frontend:
```bash
npm run build
```

4. Run migrations:
```bash
php artisan migrate --force
```

---

## ⚠️ Troubleshooting

| Error | Solusi |
|-------|--------|
| Database connection error | Pastikan MySQL running atau gunakan SQLite |
| Command not found | Install Composer, Node.js, atau PHP |
| View not found | `php artisan view:clear` |
| Asset not loading | `npm run build` |

---

## 📄 Dokumentasi

- Laravel: https://laravel.com/docs
- Filament: https://filamentphp.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Alpine.js: https://alpinejs.dev/

---

## 📞 Kontak

- 📱 WhatsApp: 0895-343-346-237
- 📧 Email: hello@dcv.id
- 📍 Lokasi: Muntilan, Magelang

---

**Status**: ✅ Setup Lengkap - Siap Dijalankan!  
Lihat [SETUP.md](SETUP.md) untuk panduan lengkap.

Happy Coding! 🚀
