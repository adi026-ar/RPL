# Sistem Informasi Puskesmas - Laravel

Aplikasi Sistem Informasi Puskesmas berbasis Laravel dengan 3 aktor:

- **Admin**: Mengelola data dokter, pasien, obat, dan laporan
- **Dokter**: Melihat antrian, memeriksa pasien, input rekam medis
- **Pasien**: Mendaftar berobat, melihat riwayat kunjungan dan rekam medis

## Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Node.js (opsional, untuk asset compilation)

## Instalasi

### 1. Clone/Download Project

```bash
cd puskesmas-laravel
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Setup Database

Edit file `.env` dan sesuaikan konfigurasi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=puskesmas_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database

Buat database `puskesmas_laravel` di MySQL/phpMyAdmin

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 7. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: http://localhost:8000

## Akun Default

### Admin

- Username: `admin`
- Password: `admin123`

### Dokter

- Username: `dokter1` atau `dokter2`
- Password: `dokter123`

### Pasien

- Username: `pasien1` atau `pasien2`
- Password: `pasien123`

## Fitur

### Admin

- Dashboard statistik
- CRUD Data Dokter
- Lihat Data Pasien
- CRUD Data Obat
- Laporan Pendaftaran

### Dokter

- Dashboard antrian hari ini
- Panggil & periksa pasien
- Input rekam medis
- Riwayat pemeriksaan

### Pasien

- Dashboard informasi pasien
- Pendaftaran berobat online
- Pilih dokter & tanggal kunjungan
- Lihat riwayat kunjungan
- Lihat rekam medis
- Update profil

## Struktur Folder

```
puskesmas-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Dokter/
│   │   │   └── Pasien/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── dokter/
│       ├── layouts/
│       └── pasien/
├── routes/
│   └── web.php
└── public/
```

## Teknologi

- Laravel 10
- Bootstrap 5
- Font Awesome 6
- MySQL
