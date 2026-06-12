@echo off
title A3 Meuble - Laravel Server
cd /d "%~dp0"

:: Pakai PHP Laragon jika ada, fallback ke php di PATH
set "PHP_EXE="
if exist "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" set "PHP_EXE=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"
if not defined PHP_EXE if exist "C:\laragon\bin\php\php-8.1.25-Win32-vs16-x64\php.exe" set "PHP_EXE=C:\laragon\bin\php\php-8.1.25-Win32-vs16-x64\php.exe"
if not defined PHP_EXE set "PHP_EXE=php"

if not exist "artisan" (
    echo [ERROR] File artisan tidak ditemukan.
    echo Pastikan Anda menjalankan file ini dari folder: %~dp0
    pause
    exit /b 1
)

echo.
echo  ========================================
echo   A3 Meuble - Server Development
echo  ========================================
echo   URL: http://127.0.0.1:8000
echo   Folder: %cd%
echo.
echo   Tekan Ctrl+C untuk berhenti.
echo  ========================================
echo.

"%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000
if errorlevel 1 (
    echo.
    echo [ERROR] Gagal menjalankan server.
    echo Coba jalankan manual di terminal:
    echo   cd /d C:\laragon\www\webkelompok
    echo   php artisan serve
    echo.
    pause
)
