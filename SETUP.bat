@echo off
echo ==========================================
echo  Spare Parts Dealers - Setup Script
echo ==========================================
echo.

echo [1/7] Installing PHP dependencies...
call composer install
if errorlevel 1 (echo FAILED: composer install & pause & exit /b 1)

echo.
echo [2/7] Copying environment file...
if not exist .env copy .env.example .env

echo.
echo [3/7] Generating application key...
call php artisan key:generate

echo.
echo [4/7] Creating database (make sure MySQL is running)...
echo Please create the database manually if it doesn't exist:
echo   CREATE DATABASE spare_parts_dealers;
echo.
pause

echo.
echo [5/7] Running migrations...
call php artisan migrate
if errorlevel 1 (echo FAILED: migrations & pause & exit /b 1)

echo.
echo [6/7] Seeding database...
call php artisan db:seed

echo.
echo [7/7] Creating storage link...
call php artisan storage:link

echo.
echo ==========================================
echo  Setup complete!
echo  
echo  Now run:
echo    npm install
echo    npm run build
echo    php artisan serve
echo  
echo  Then visit: http://localhost:8000
echo  
echo  Admin login:
echo    Email: admin@example.com
echo    Password: password
echo ==========================================
pause
