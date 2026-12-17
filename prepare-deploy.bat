@echo off
echo ========================================
echo   RumahPeduli - Persiapan Deploy
echo ========================================
echo.

echo [1/5] Clearing cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo [2/5] Optimizing aplikasi...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo [3/5] Building assets...
call npm run build

echo.
echo [4/5] Optimizing composer autoload...
composer install --optimize-autoloader --no-dev

echo.
echo [5/5] Setting permissions...
attrib +r .env

echo.
echo ========================================
echo   SELESAI! Aplikasi siap di-deploy
echo ========================================
echo.
echo Langkah selanjutnya:
echo 1. Upload semua file ke hosting
echo 2. Edit .env di server dengan kredensial production
echo 3. Import database: rumahpeduli_production.sql
echo 4. Set permission storage/ dan bootstrap/cache/ ke 755
echo.
pause
