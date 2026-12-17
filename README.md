# 🏠 Rumah Peduli

Aplikasi Laravel untuk menghubungkan donatur dengan panti asuhan melalui kampanye, donasi, verifikasi, dan laporan penyaluran yang transparan.

---

## 🚀 Deploy Gratis Sekarang!

**Lihat:** [`QUICK_START.md`](QUICK_START.md) untuk deploy dalam 15 menit!

**Hosting gratis yang didukung:**
- ✅ **InfinityFree** - Unlimited, subdomain gratis (RECOMMENDED)
- ✅ **Railway.app** - Auto deploy dari GitHub
- ✅ **000webhost** - 300MB storage gratis

---

## 📋 Fitur Utama

- 🏢 **Direktori Panti Asuhan** - Daftar panti terverifikasi
- 💰 **Kampanye Donasi** - Galang dana untuk kebutuhan panti
- ✅ **Verifikasi Admin** - Transparansi panti dan donasi
- 📊 **Laporan Transparan** - Tracking donasi dan pengeluaran
- 👥 **Multi Role** - Admin, Donatur, Pengelola Panti

---

## 🛠️ Setup Lokal (Development)

### Requirements
- PHP 8.1+
- Composer
- MySQL
- Node.js & npm

### Quick Setup

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
# Buat database 'rumah_peduli' di MySQL
php artisan migrate --seed
php artisan storage:link

# Build assets
npm run build

# Run aplikasi
php artisan serve
```

Akses: http://localhost:8000

---

## 👤 Akun Demo (Local Development)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@rumahpeduli.test | password |
| Donatur | budi@example.test | password |
| Pengelola Panti | ratna@harapanibu.test | password |

---

## 📦 Deploy ke Production

### Persiapan:

```bash
# Jalankan script persiapan
prepare-deploy.bat
```

### Langkah Deploy:

1. Upload semua file ke hosting
2. Import database: `rumahpeduli_production.sql`
3. Edit `.env` di server (copy dari `.env.production.example`)
4. Set permission `storage/` dan `bootstrap/cache/` ke 755

**Panduan lengkap:** Lihat [`DEPLOYMENT.md`](DEPLOYMENT.md)

---

## 🔧 Troubleshooting

**Error 500?**
- Cek `.env` sudah benar
- Pastikan `APP_KEY` sudah di-generate
- Cek permission folder `storage/`

**Database error?**
- Verifikasi kredensial di `.env`
- Pastikan database sudah di-import

**Assets tidak muncul?**
- Cek `APP_URL` di `.env`
- Jalankan `npm run build`

---

## 📄 License

MIT License

---

## 🤝 Contributing

Pull requests are welcome! Silakan buka issue untuk diskusi fitur baru.

---

**Made with ❤️ for Indonesian Orphanages**