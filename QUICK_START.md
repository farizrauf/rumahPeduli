# 🚀 Quick Start - Deploy RumahPeduli Gratis

## Pilihan Hosting Gratis Tercepat

### Option 1: InfinityFree (RECOMMENDED) ⭐
**Waktu setup: ~15 menit**

1. **Daftar gratis di** https://www.infinityfree.net/
2. **Buat website baru**, pilih subdomain gratis (.rf.gd)
3. **Upload files:**
   - Jalankan `prepare-deploy.bat` di komputer Anda
   - Upload semua file via File Manager atau FTP
4. **Setup database:**
   - Buat database MySQL di cPanel
   - Import `rumahpeduli_production.sql` via phpMyAdmin
5. **Edit .env:**
   - Copy isi dari `.env.production.example`
   - Sesuaikan DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
6. **Done!** Akses website Anda di subdomain yang dipilih

---

### Option 2: Railway.app (Auto Deploy dari GitHub)
**Waktu setup: ~5 menit**

1. Push code ke GitHub
2. Daftar di https://railway.app/
3. Klik "New Project" → "Deploy from GitHub"
4. Pilih repository ini
5. Railway otomatis deploy! ✨

---

### Option 3: 000webhost
**Waktu setup: ~20 menit**

1. Daftar di https://www.000webhost.com/
2. Buat website baru
3. Upload files via File Manager
4. Setup database dan import SQL
5. Edit .env
6. Done!

---

## 📋 Checklist Before Deploy

- [ ] Jalankan `prepare-deploy.bat`
- [ ] Database sudah ready (`rumahpeduli_production.sql`)
- [ ] `.env.production.example` sudah disiapkan
- [ ] Assets sudah di-build (`npm run build`)
- [ ] Composer dependencies sudah optimized

---

## 🆘 Butuh Bantuan?

Lihat `DEPLOYMENT.md` untuk panduan lengkap dan troubleshooting.
