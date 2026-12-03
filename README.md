# PPID Bappeda

Aplikasi layanan informasi publik PPID Bappeda yang dibangun menggunakan Laravel.

## Persyaratan

- PHP 8.3 atau lebih baru beserta ekstensi PHP yang dibutuhkan Laravel (termasuk PDO SQLite)
- Composer
- Node.js dan npm
- Git

## Clone dan instalasi

```bash
git clone https://github.com/RafaXzaviero/PROJECT-1.git
cd PROJECT-1

composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed

npm install
```

Konfigurasi `.env.example` menggunakan SQLite secara default. Jika ingin menggunakan database lain, ubah `DB_CONNECTION` beserta kredensial database di file `.env` sebelum menjalankan migrasi.

## Menjalankan aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Pada terminal lain, jalankan Vite untuk aset frontend:

```bash
npm run dev
```

Buka URL yang ditampilkan oleh `php artisan serve` (biasanya <http://127.0.0.1:8000>). Biarkan kedua proses tetap berjalan selama pengembangan.

Untuk membuat aset frontend siap produksi, jalankan:

```bash
npm run build
```

## Struktur aplikasi

- `routes/web.php` — rute halaman publik dan panel admin.
- `app/Http/Controllers` — logika permintaan dan alur aplikasi.
- `app/Models` — model Eloquent untuk data aplikasi.
- `resources/views` — template halaman.
- `database/migrations` — definisi perubahan skema database.
- `database/seeders` — data awal/demo untuk pengembangan lokal.
- `resources/` dan `vite.config.js` — aset frontend yang diproses dengan Vite.

## Catatan

- Jalankan `php artisan migrate` setiap kali ada migrasi baru.
- `php artisan migrate --seed` mengisi database lokal dengan data contoh yang disediakan seeder.
- Jangan membagikan file `.env`; file tersebut berisi konfigurasi lokal dan tidak ikut disimpan ke Git.
