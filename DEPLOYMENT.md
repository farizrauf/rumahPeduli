# 🚀 Panduan Deployment RumahPeduli - FREE HOSTING

## Platform Hosting Gratis yang Direkomendasikan

### 1. **InfinityFree** (RECOMMENDED - Paling Mudah)
- ✅ Hosting gratis selamanya
- ✅ Support PHP & MySQL
- ✅ Unlimited bandwidth
- ✅ Subdomain gratis (.rf.gd, .wuaze.com, etc)
- ✅ cPanel akses
- ⚠️ Batasan: eksekusi maksimal 60 detik

#### Langkah Deploy ke InfinityFree:

1. **Daftar di InfinityFree**
   - Kunjungi: https://www.infinityfree.net/
   - Buat akun gratis
   - Buat website baru dan pilih subdomain gratis

2. **Setup Database**
   - Di cPanel, buat database MySQL baru
   - Import file `rumahpeduli_production.sql` via phpMyAdmin

3. **Upload File**
   - Upload semua file di folder `public/` ke `htdocs/`
   - Upload folder lainnya (app, bootstrap, config, dll) ke `htdocs/`
   
4. **Konfigurasi .env**
   - Edit file `.env` di server:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yoursite.rf.gd
   
   DB_CONNECTION=mysql
   DB_HOST=sql123.infinityfree.com
   DB_PORT=3306
   DB_DATABASE=epiz_123456_rumahpeduli
   DB_USERNAME=epiz_123456
   DB_PASSWORD=your_password
   ```

5. **Set Permissions**
   - Folder `storage/` dan `bootstrap/cache/` harus writable (755)

6. **Akses Website**
   - Buka: https://yoursite.rf.gd

---

### 2. **Railway.app** (Alternatif Modern)
- ✅ Deploy langsung dari GitHub
- ✅ Support PostgreSQL gratis
- ✅ Auto SSL
- ⚠️ Trial $5 credit (cukup untuk 1-2 bulan)

#### Langkah Deploy ke Railway:

1. Push code ke GitHub
2. Daftar di https://railway.app/
3. Create New Project → Deploy from GitHub
4. Pilih repository RumahPeduli
5. Railway otomatis detect Laravel dan deploy

---

### 3. **000webhost** (Alternatif Lain)
- ✅ 300MB storage
- ✅ Support PHP & MySQL
- ✅ Subdomain gratis
- ⚠️ Ada ads di footer

---

## 📦 Persiapan Sebelum Deploy

```bash
# 1. Optimize aplikasi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 2. Build assets (jika pakai Vite/Mix)
npm run build

# 3. Export database
# Sudah tersedia di: rumahpeduli_production.sql
```

---

## 🔧 Troubleshooting

### Error "500 Internal Server Error"
- Cek file `.env` sudah benar
- Pastikan `APP_KEY` sudah di-generate
- Cek permission folder `storage/` dan `bootstrap/cache/`

### Database connection error
- Pastikan kredensial database di `.env` benar
- Cek apakah database sudah di-import

### Assets tidak muncul
- Pastikan `APP_URL` di `.env` sudah benar
- Cek path di `config/app.php`

---

## 📞 Support
Jika ada masalah, silakan buka issue di repository ini.
