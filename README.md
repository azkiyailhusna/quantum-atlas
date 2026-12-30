# latihan_uts_pws

# Quantum Atlas

Quantum Atlas adalah aplikasi pembelajaran quantum computing berbasis Laravel dengan fitur pencarian, filter, dan CRUD materi.

Materi mencakup konsep dasar, algoritma, hardware, matematika kuantum, sampai topik lanjutan.

## Struktur proyek

- `backend/`: Laravel, database, route, controller, model, dan test.
- `frontend/`: Blade views, CSS, JavaScript, dan aset Vite.

## Menjalankan aplikasi

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Untuk pengembangan aset frontend:

```bash
cd frontend
npm install
npm run dev
```

Untuk build produksi:

```bash
cd frontend
npm run build
```

## Kualitas

```bash
cd backend
vendor/bin/pint
php artisan test
```
