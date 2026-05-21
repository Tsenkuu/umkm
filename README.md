# Crispy Fried Chicken POS & Keuangan UMKM

Aplikasi web kasir dan manajemen keuangan UMKM berbasis Laravel 12, MySQL, Blade, dan Bootstrap.

## Fitur

- Login dengan role `owner` dan `kasir`
- Dashboard kasir
- Transaksi kasir dengan hitung total dan kembalian otomatis
- Cetak struk dengan `window.print()`
- Riwayat transaksi harian kasir
- Dashboard owner
- CRUD menu
- CRUD pengeluaran
- Laporan harian
- Laporan bulanan

## Instalasi

1. Install dependency:

```bash
composer install
```

2. Copy environment lalu sesuaikan database MySQL:

```bash
copy .env.example .env
```

3. Pastikan database MySQL sudah dibuat, misalnya:

```sql
CREATE DATABASE crispy_fried_chicken;
```

4. Atur `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crispy_fried_chicken
DB_USERNAME=root
DB_PASSWORD=
```

5. Generate app key, migrasi, dan seeder:

```bash
php artisan key:generate
php artisan migrate --seed
```

6. Jalankan server:

```bash
php artisan serve
```

7. Buka aplikasi di browser:

`http://127.0.0.1:8000`

## Akun Login

- Owner
  - Email: `owner@crispychicken.com`
  - Password: `password`
- Kasir
  - Email: `kasir@crispychicken.com`
  - Password: `password`

## Struktur Route Utama

- `/login`
- `/kasir/dashboard`
- `/kasir/transaksi`
- `/kasir/riwayat`
- `/owner/dashboard`
- `/owner/menu`
- `/owner/pengeluaran`
- `/owner/laporan/harian`
- `/owner/laporan/bulanan`
