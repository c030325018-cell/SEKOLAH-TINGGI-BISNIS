@echo off
cd /d "%~dp0"
echo Menjalankan Portal STBN (Laravel 13 + MySQL XAMPP) di http://127.0.0.1:8000 ...
"C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe" artisan serve --host=127.0.0.1 --port=8000
pause
