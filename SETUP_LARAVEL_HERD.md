# 🚀 Setup Laravel Herd - Digital Creative Value

Panduan lengkap setup menggunakan **Laravel Herd** (yang include PHP, MySQL, Composer).

---

## 📥 Step 1: Download & Install Laravel Herd

### 1.1 Buka website Laravel Herd
👉 **https://herd.laravel.com/**

### 1.2 Download untuk Windows
- Klik tombol **"Download for Windows"**
- File akan didownload: `Herd-`.exe

### 1.3 Install Laravel Herd
1. Double-click file `Herd-*.exe`
2. Ikuti wizard setup:
   - Accept license agreement
   - Pilih lokasi install (default: `C:\Users\{YourUsername}\.herd`)
   - Klik **Install**
3. Tunggu sampai selesai (±5 menit)
4. **Restart komputer Anda** setelah instalasi selesai

### 1.4 Verifikasi Instalasi
Buka PowerShell baru dan cek:

```powershell
php -v
```

Harusnya muncul versi PHP (contoh: `PHP 8.2.0`).

---

## 📦 Step 2: Install Node.js

### 2.1 Download Node.js
👉 **https://nodejs.org/**

- Klik **LTS** (Long Term Support) - yang besar/hijau
- Pilih yang sesuai OS Anda (Windows 64-bit atau 32-bit)

### 2.2 Install Node.js
1. Double-click installer
2. Klik **Next** sampai selesai
3. **Pilih opsi "Add to PATH"** (penting!)
4. Finish

### 2.3 Verify Instalasi
Buka PowerShell baru dan cek:

```powershell
node -v
npm -v
```

Harusnya muncul versi Node.js dan npm.

---

## 🔧 Step 3: Verify Semua Tools

Buka **PowerShell baru** (penting: PowerShell baru, bukan yang lama):

```powershell
php -v
composer -v
node -v
npm -v
```

**Semuanya harus muncul versi-nya.** Jika ada yang error, restart PC dan coba lagi.

---

## ⚙️ Step 4: Setup Database

### 4.1 Pastikan MySQL Running
Laravel Herd sudah include MySQL dan otomatis running.

### 4.2 Konfigurasi `.env`
Buka file `d:\DIGREVA\.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_creative_value
DB_USERNAME=root
DB_PASSWORD=
```

**Untuk Laravel Herd default:**
- Username: `root`
- Password: (kosong)

---

## 🎯 Step 5: Jalankan Setup Commands

Buka **PowerShell** dan jalankan perintah berikut satu-satu:

```powershell
cd d:\DIGREVA
```

### Command 1: Install PHP Dependencies
```powershell
composer install
```
Tunggu sampai selesai (±2-3 menit).

### Command 2: Install Node Dependencies
```powershell
npm install
```
Tunggu sampai selesai (±1-2 menit).

### Command 3: Generate APP_KEY
```powershell
php artisan key:generate
```

### Command 4: Migrate Database
```powershell
php artisan migrate --seed
```

Output akan menunjukkan migration dan seeding berhasil.

### Command 5: Build Frontend Assets
```powershell
npm run build
```

### Command 6: Create Admin User
```powershell
php artisan make:filament-user
```

Ikuti prompt:
```
What is the admin's name?
> admin

What is the admin's email?
> admin@example.com

What is the admin's password?
> (ketik password kamu)
```

---

## 🚀 Step 6: Jalankan Project

### Buka **2 PowerShell terminals:**

**Terminal 1 - Backend Server:**
```powershell
cd d:\DIGREVA
php artisan serve
```

Output akan menunjukkan:
```
Starting Laravel development server: http://127.0.0.1:8000
```

**Terminal 2 - Frontend Development (Optional, untuk auto-refresh):**
```powershell
cd d:\DIGREVA
npm run dev
```

---

## 📱 Akses Aplikasi

Buka browser dan akses:

### Frontend
👉 **http://localhost:8000**

### Admin Panel
👉 **http://localhost:8000/admin**

Login dengan:
- Email: `admin@example.com`
- Password: yang Anda buat di Step 6

---

## ✅ Checklist

- [ ] Laravel Herd terinstall
- [ ] Node.js terinstall
- [ ] `php -v`, `composer -v`, `node -v` semua work
- [ ] `composer install` selesai
- [ ] `npm install` selesai
- [ ] `php artisan migrate --seed` selesai
- [ ] Admin user created
- [ ] `php artisan serve` running
- [ ] Bisa akses http://localhost:8000
- [ ] Bisa login ke admin panel

---

## 🆘 Troubleshooting

### Error: "composer: command not found"
- Restart PC after Laravel Herd installation
- Buka PowerShell baru

### Error: "npm: command not found"
- Restart PC after Node.js installation
- Pastikan Anda pilih "Add to PATH" saat install Node.js

### Error: "SQLSTATE[HY000]"
```powershell
php artisan migrate:fresh --seed
```

### Error saat `npm install`
```powershell
npm cache clean --force
npm install
```

### Port 8000 sudah terpakai
```powershell
php artisan serve --port=8001
```

---

## 🎉 Done!

Project Anda sudah siap digunakan! Enjoy coding! 🚀
