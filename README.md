# latihan_uts_pws

# Quantum Atlas

Quantum Atlas adalah aplikasi pembelajaran quantum computing berbasis Laravel dengan fitur pencarian, filter, jalur belajar terstruktur, kuis latihan, catatan belajar, dan CRUD materi.

Materi mencakup konsep dasar, algoritma, hardware, matematika kuantum, sampai topik lanjutan.

## Fitur utama

- **Katalog & Filter Materi**: Pencarian kata kunci, filter kategori/tingkat kesulitan, filter materi tersimpan, serta pengurutan (`latest`, `popular`, `shortest`).
- **Jalur Belajar (`/learning-paths`)**: Kurikulum berurutan dengan estimasi total waktu belajar.
- **Latihan & Catatan**: Kuis pilihan ganda per materi lengkap dengan umpan balik jawaban dan catatan belajar kolaboratif.
- **Progres & Ekspor**: Penanda selesai, bookmark materi, penghitung kunjungan, ekspor JSON per materi (`/quantum-topics/{slug}/export`), dan endpoint ringkasan `/api/quantum-topics`.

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
