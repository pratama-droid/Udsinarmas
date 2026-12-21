# Sinar Mas POS — Digitalisasi Stok Sparepart Motor (Laravel)

Implementasi inovasi "Digitalisasi Pengelolaan Stok Sparepart Motor Menggunakan POS" untuk UD. Sinar Mas.

## Fitur (sesuai dokumen)
| Komponen inovasi | Halaman |
|---|---|
| 1. Input barang masuk & scan kode | `/stok-masuk/create` |
| 2. Dashboard stok real-time | `/` |
| 3. Pencatatan barang terjual (stok otomatis berkurang) | `/pos` |
| 4. Notifikasi stok minimum | ikon lonceng di navbar + dashboard |
| 5. Laporan stok, penjualan, barang masuk | `/laporan/*` |
| Pendukung: master data sparepart, login | `/products`, `/login` |

## Instalasi
Syarat: PHP >= 8.2, Composer.

```bash
composer create-project laravel/laravel sinarmas-pos
cd sinarmas-pos
```

Salin isi folder ini (`app/`, `database/`, `resources/`, `routes/`) ke dalam project, **timpa** file yang sama
(`routes/web.php`, `database/seeders/DatabaseSeeder.php`).

```bash
php artisan migrate --seed     # default Laravel memakai SQLite, tidak perlu setting DB
php artisan serve
```

Buka http://127.0.0.1:8000 lalu login:

- Pemilik: `admin@sinarmas.test` / `password`
- Kasir: `kasir@sinarmas.test` / `password`

Untuk MySQL, ubah `DB_CONNECTION` dan kredensial di `.env` sebelum `migrate`.

## Cara pakai scanner barcode
Scanner USB bekerja seperti keyboard: ia mengetik kode lalu menekan Enter. Cukup klik kolom scan
(otomatis fokus) lalu scan. Tanpa scanner, ketik kode manual atau cari berdasarkan nama di kasir.
Kode sample: `8991001000011` (Kampas Rem Beat), `8991001000066` (stok habis, untuk uji notifikasi).

## Alur
Barang datang → scan di *Barang Masuk* → stok bertambah → Dashboard →
Barang terjual → scan di *Kasir* → stok otomatis berkurang → Laporan.

## Catatan teknis
- Transaksi kasir dan barang masuk memakai `DB::transaction` + `lockForUpdate` agar stok tidak minus / balapan.
- Stok minimum diatur per sparepart (`stok_minimum`); status: Aman / Menipis (≤ min) / Habis (0).
- Tampilan memakai Bootstrap 5 via CDN (butuh internet saat dijalankan, tidak perlu `npm`).
