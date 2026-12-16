# Rumah Peduli

Aplikasi Laravel untuk menghubungkan donatur dengan panti asuhan melalui kampanye, donasi, verifikasi, dan laporan penyaluran yang transparan.

## Kebutuhan

- PHP 8.1+
- Composer
- MySQL 8+ (atau SQLite untuk pengembangan dan pengujian)
- Node.js dan npm

## Setup Windows (Laragon)

Setelah clone atau download repo, buka PowerShell di folder project dan jalankan:

```powershell
.\setup.bat
```

Script ini memasang dependency Composer dan npm, membuat `.env` jika belum ada, membuat application key jika masih kosong, lalu membangun aset frontend. Setelah selesai, atur koneksi database di `.env`, buat database MySQL `rumah_peduli`, lalu jalankan:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Jika muncul error `vendor/autoload.php`, jalankan `composer install` dari folder project. Folder `vendor` memang tidak disimpan di Git; Composer membuatnya dari `composer.lock`.

## Menjalankan aplikasi

1. Pasang dependensi PHP dan salin konfigurasi lokal:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. Buat database MySQL `rumah_peduli`, lalu atur `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

3. Buat tabel dan data contoh:

   ```sh
   php artisan migrate --seed
   php artisan storage:link
   ```

4. Pasang dependensi frontend dan buat aset:

   ```sh
   npm install
   npm run build
   ```

5. Jalankan server:

   ```sh
   php artisan serve
   ```

Untuk kerja frontend dengan hot reload, gunakan `npm run dev` di terminal terpisah.

## Akun demo

Seeder menyediakan akun admin, donatur, dan pengelola panti. Di lingkungan lokal/testing, kata sandi semua akun demo adalah `password`.

Untuk demo hosted, password admin dan akun non-admin harus diatur terpisah melalui secret `DEMO_ADMIN_PASSWORD` dan `DEMO_USER_PASSWORD`. Keduanya wajib minimal 16 karakter. Jangan gunakan password lokal di hosting.

| Peran | Email |
|---|---|
| Admin | `admin@rumahpeduli.test` |
| Donatur | `budi@example.test` |
| Donatur | `siti@example.test` |
| Pengelola panti terverifikasi | `ratna@harapanibu.test` |
| Pengelola panti menunggu verifikasi | `hasan@cahayakasih.test` |

Gunakan akun demo hanya untuk pengujian. Jangan gunakan data demo atau password bersama untuk donasi sungguhan.

## Alur utama

- Pengunjung dapat melihat direktori panti terverifikasi, kampanye aktif, dan laporan publik.
- Donatur membuat akun, mengirim donasi beserta metode/bukti pembayaran, lalu memantau status verifikasi.
- Pengelola mendaftarkan panti (status awal `pending`), mengelola profil, kebutuhan, kegiatan, kampanye, dan pengeluaran.
- Admin memverifikasi panti, donasi, dan bukti pengeluaran; perubahan verifikasi dan status pengguna tercatat di audit aktivitas.
- Laporan hanya menjumlahkan donasi dan pengeluaran yang sudah diverifikasi.

## Demo gratis di Render

Konfigurasi `render.yaml` menyiapkan Laravel di Render Free. Database PostgreSQL disediakan terpisah melalui Neon Free:

1. Hubungkan repository GitHub ini ke Render dan buat Blueprint dari `render.yaml`.
2. Buat project PostgreSQL di Neon, lalu isi secret `DATABASE_URL` di Render dengan connection string Neon yang memakai SSL (`sslmode=require`).
3. Isi `DEMO_ADMIN_PASSWORD` dan `DEMO_USER_PASSWORD` dengan password berbeda, masing-masing minimal 16 karakter. `APP_KEY` dibuat otomatis oleh Render.
4. Deploy service. Migrasi dan data contoh dijalankan saat service mulai.

Ini hanya untuk demo: Render Free dapat tidur setelah 15 menit tanpa trafik dan butuh waktu untuk aktif kembali. Filesystem service bersifat sementara, sehingga file unggahan dan data donasi barang berbasis JSON dapat hilang saat restart/deploy. Jangan mengumpulkan bukti transfer atau data donatur sungguhan. Neon Free memiliki batas pemakaian dan bukan pengganti backup produksi.

## Pengujian

```sh
php artisan test
php vendor/bin/pint --test
npm run build
``