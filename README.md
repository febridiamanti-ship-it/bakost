# 🏠 Bakost – Cari kost Tanpa Ribet
**Platform cari kost di Manado & Sulawesi Utara**
*Laravel 11 + Tailwind CSS + Alpine.js + Leaflet.js*

---

## 🚀 Setup Lengkap

### 1. Buat Project Laravel 11
```bash
cd C:\xampp\htdocs
composer create-project laravel/laravel Bakost
cd Bakost
```

### 2. Copy Semua File dari Zip Ini
Extract zip → copy semua isi folder ke `C:\xampp\htdocs\Bakost\`
Pilih **Replace** jika ada konfirmasi overwrite.

### 3. Taruh Logo Bakost
Copy file logo (gambar yang sudah ada) ke:
```
C:\xampp\htdocs\Bakost\public\images\logo-bakost.png
```
Rename file logo menjadi `logo-bakost.png`

### 4. Setup Database
Buka phpMyAdmin → buat database `bakost`

Edit file `.env`:
```env
APP_NAME=Bakost
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bakost
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Semua Command (berurutan)
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run dev
```

### 6. Jalankan Server
Buka terminal baru:
```bash
php artisan serve
```
Buka browser: **http://localhost:8000**

---

## 📁 File yang Disertakan

```
Bakost/
├── app/Http/Controllers/kostController.php
├── app/Models/kost.php
├── database/migrations/..._create_kost_table.php
├── database/seeders/kostSeeder.php
├── resources/css/app.css
├── resources/js/app.js
├── resources/js/bootstrap.js
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── components/kost-card.blade.php
│   ├── vendor/pagination/tailwind.blade.php
│   ├── home.blade.php
│   └── kost/
│       ├── index.blade.php
│       ├── show.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── routes/web.php
├── tailwind.config.js
├── vite.config.js
└── package.json
```

---

## 📍 Data Dummy – Manado (10 kost)

6 kost di Kec. Bunaken, Kel. Pandu + 4 area Manado lainnya.

---

© 2025 Bakost – Cari kost Tanpa Ribet 🌊
