# 🚀 RUNNING GUIDE - JALANKAN APLIKASI

Panduan lengkap langkah-demi-langkah untuk menjalankan Digital Creative Value.

---

## ✅ Prasyarat

Pastikan sudah terinstall:
- **PHP 8.1+** - Cek: `php -v`
- **Composer** - Cek: `composer -V`
- **Node.js & npm** - Cek: `node -v` & `npm -v`
- **MySQL/MariaDB** (atau gunakan SQLite)

---

## 📝 LANGKAH 1: Buka Terminal

1. Buka Command Prompt / PowerShell / Terminal
2. Navigasi ke folder project:
```bash
cd d:\DIGREVA
```

---

## 📦 LANGKAH 2: Install Dependencies

### Install PHP Dependencies dengan Composer
```bash
composer install
```

Tunggu sampai selesai (proses ini download ~300MB).

### Install JavaScript Dependencies
```bash
npm install
```

Tunggu sampai selesai.

---

## 🗄️ LANGKAH 3: Setup Database

### Pilihan A: SQLite (Tercepat - Recommended untuk Testing)

1. Terminal sudah di folder project, langsung jalankan:
```bash
php artisan migrate --seed
```

**Selesai!** Database sudah siap dengan sample data.

### Pilihan B: MySQL (Production-Ready)

1. Buka MySQL:
```bash
mysql -u root -p
```

2. Buat database:
```sql
CREATE DATABASE digital_creative_value;
EXIT;
```

3. Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_creative_value
DB_USERNAME=root
DB_PASSWORD=
```

4. Jalankan migrations:
```bash
php artisan migrate --seed
```

---

## 👤 LANGKAH 4: Buat Admin User

Jalankan command berikut dan ikuti prompt:
```bash
php artisan make:filament-user
```

Contoh:
```
Masukkan nama: Admin
Masukkan email: admin@example.com
Masukkan password: password123
```

---

## 🎨 LANGKAH 5: Build Frontend Assets

```bash
npm run build
```

Atau jika mau watch mode (auto-refresh saat edit):
```bash
npm run dev
```

---

## 🌐 LANGKAH 6: Jalankan Development Server

Di terminal yang sama, jalankan:
```bash
php artisan serve
```

Output akan terlihat seperti:
```
Laravel development server started: http://127.0.0.1:8000
```

---

## 🎉 SELESAI!

Buka browser dan kunjungi:

### 🏠 Frontend (Landing Page)
```
http://localhost:8000
```

### 🔐 Admin Panel
```
http://localhost:8000/admin
```

Login dengan email dan password yang dibuat di step 4.

---

## 📱 Fitur yang Available

### Frontend Pages:
- ✅ **Home** (`/`) - Landing page dengan hero section
- ✅ **Kontak** (`/kontak`) - Contact form
- ✅ **Portofolio** (`/portofolio`) - Portfolio listing
- ✅ **Detail Portofolio** (`/portofolio/{slug}`)

### Admin Panel:
- ✅ Dashboard (`/admin`)
- ✅ Manage Layanan (`/admin/layanan`)
- ✅ Manage Lead (`/admin/lead`)

---

## 🔧 Jika Ada Error

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "Database connection failed"
Pastikan:
- MySQL sudah running (Windows: Services → MySQL)
- Kredensial di `.env` cocok

### Error: "View [home] not found"
```bash
php artisan view:clear
php artisan cache:clear
```

### Error: "npm: command not found"
Install Node.js dari: https://nodejs.org

---

## 🛑 STOP RUNNING

Tekan `Ctrl + C` di terminal

---

## 📞 Tips & Tricks

### Melihat Routes yang Tersedia
```bash
php artisan route:list
```

### Reset Database
```bash
php artisan migrate:refresh --seed
```

### Clear All Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

### Cek Storage Link
```bash
php artisan storage:link
```

---

## 🌙 Night Mode Development

Edit `app.blade.php` untuk mengaktifkan dark mode.

---

## 🚀 Selanjutnya

Setelah aplikasi berjalan:

1. **Customize Data**
   - Edit services di Admin → Layanan
   - Upload portfolio di Admin → Portfolio
   - Manage leads di Admin → Lead

2. **Customize Tampilan**
   - Edit HTML di `/resources/views`
   - Edit CSS di `/resources/css/app.css`
   - Edit JavaScript di `/resources/js/app.js`

3. **Setup WhatsApp**
   - Update nomor di `/app/Helpers/WhatsAppHelper.php`

4. **Production Ready**
   - Lihat SETUP.md untuk deployment guide

---

## ❓ Pertanyaan Umum

**Q: Aplikasi lambat?**
A: Jalankan `php artisan optimize`

**Q: Mau restart dari awal?**
A: `php artisan migrate:refresh --seed`

**Q: Paket npm error?**
A: Delete `node_modules` & `package-lock.json`, lalu `npm install` ulang

**Q: Port 8000 sudah terpakai?**
A: `php artisan serve --port=8001`

---

**Selamat! Aplikasi Anda sudah siap digunakan! 🎉**

Happy Coding! 🚀
