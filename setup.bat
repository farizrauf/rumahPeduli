@echo off
setlocal

for %%C in (php composer node npm) do (
    where %%C >nul 2>&1
    if errorlevel 1 (
        echo Required command not found: %%C
        echo Install PHP, Composer, Node.js, and npm, then run this script again.
        exit /b 1
    )
)

if not exist .env (
    if not exist .env.example (
        echo .env.example was not found. Run this script from the project root.
        exit /b 1
    )
    copy .env.example .env >nul
)

composer install --no-interaction
if errorlevel 1 exit /b 1

findstr /r /c:"^APP_KEY=base64:." .env >nul
if errorlevel 1 (
    php artisan key:generate
    if errorlevel 1 exit /b 1
)

npm ci
if errorlevel 1 exit /b 1

npm run build
if errorlevel 1 exit /b 1

echo.
echo Dependencies and frontend assets are ready.
echo Configure DB_* in .env, create the rumah_peduli database, then run:
echo   php artisan migrate --seed
echo   php artisan storage:link
echo   php artisan serve