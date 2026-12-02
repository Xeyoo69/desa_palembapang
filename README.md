# Website Desa Palembapang

Website profil dan layanan Desa Palembapang berbasis Laravel. Project ini menyediakan halaman publik untuk informasi desa serta panel administrator untuk mengelola data penduduk, keluarga, layanan, berita, galeri, perangkat desa, pengguna, dan pengaturan website.

## Fitur

### Website Publik

- Profil desa
- Informasi layanan desa
- Daftar dan detail berita
- Galeri publik
- Statistik penduduk dan keluarga

### Panel Administrator

- Login administrator dengan pembatasan percobaan login
- Dashboard ringkasan data dan aktivitas
- Pengelolaan penduduk
- Pengelolaan keluarga dan anggota keluarga
- Pengelolaan layanan
- Pengelolaan berita dan kategori berita
- Pengelolaan galeri
- Pengelolaan perangkat desa
- Pengelolaan akun administrator
- Pengaturan identitas dan tampilan website

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- MariaDB/MySQL
- Vite 8
- Tailwind CSS 4
- Pest 5

## Persyaratan

- XAMPP atau lingkungan PHP yang menyediakan:
  - PHP 8.3+
  - Ekstensi `pdo_mysql`
  - Ekstensi `mbstring`
  - Ekstensi `intl`
- Composer
- Node.js dan npm
- MariaDB/MySQL

## Instalasi

1. Masuk ke direktori project:

   ```powershell
   cd D:\xampp\htdocs\desa_palembapang
   ```

2. Pasang dependency PHP:

   ```powershell
   composer install
   ```

3. Pasang dependency frontend:

   ```powershell
   npm install
   ```

4. Salin file konfigurasi apabila belum tersedia:

   ```powershell
   copy .env.example .env
   ```

5. Generate application key:

   ```powershell
   php artisan key:generate
   ```

6. Buat database MySQL/MariaDB yang akan digunakan, misalnya `desa_palembapang`.

7. Sesuaikan bagian database pada `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=desa_palembapang
   DB_USERNAME=root
   DB_PASSWORD=
   ```

8. Jalankan migrasi dan seeder:

   ```powershell
   php artisan migrate --seed
   ```

9. Buat tautan penyimpanan publik:

   ```powershell
   php artisan storage:link
   ```

10. Build aset frontend:

    ```powershell
    npm run build
    ```

## Menjalankan Project

Mode development dapat dijalankan dengan dua terminal.

Terminal pertama:

```powershell
php artisan serve
```

Terminal kedua:

```powershell
npm run dev
```

Website dapat dibuka melalui `http://127.0.0.1:8000`.

## Login Administrator

Setelah menjalankan seeder, akun contoh tersedia:

- Email: `admin@desa.test`
- Password: `AdminDesa2026`

Password dapat diatur melalui variabel `ADMIN_PASSWORD` pada `.env` sebelum menjalankan seeder.

```env
ADMIN_PASSWORD=PasswordBaruYangKuat
```

Halaman login:

```text
http://127.0.0.1:8000/admin/login
```

## Perintah Pengujian

Menjalankan seluruh test:

```powershell
php artisan test
```

Menjalankan test dalam format ringkas:

```powershell
php artisan test --compact
```

## Perintah Perawatan

Membersihkan dan membangun ulang cache Laravel:

```powershell
php artisan optimize:clear
php artisan optimize
```

Memformat file PHP yang berubah:

```powershell
vendor\bin\pint --dirty --format agent
```

## Struktur Utama

- `app/Http/Controllers` - Controller website publik dan panel administrator
- `app/Http/Middleware` - Middleware otentikasi administrator
- `app/Models` - Model data aplikasi
- `database/migrations` - Struktur database
- `database/seeders` - Data awal dan akun administrator
- `resources/views/public` - Tampilan website publik
- `resources/views/admin` - Tampilan panel administrator
- `routes/web.php` - Route aplikasi
- `tests/Feature` - Pengujian fitur dengan Pest
