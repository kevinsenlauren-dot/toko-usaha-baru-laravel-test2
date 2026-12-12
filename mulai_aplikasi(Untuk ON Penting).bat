@echo off
title Toko Usaha Baru - Server Laravel
cd /d "%~dp0"

rem Ubah baris di bawah bila XAMPP Anda tidak di C:\xampp
set "PHP=C:\xampp\php\php.exe"

if not exist "%PHP%" (
  echo [GALAT] PHP XAMPP tidak ditemukan di %PHP%
  echo Buka file ini dengan Notepad lalu ubah baris: set "PHP=..."
  pause
  exit /b 1
)

echo ============================================
echo   TOKO USAHA BARU - Aplikasi Laravel
echo ============================================
echo Pastikan MySQL di XAMPP Control Panel sudah START.
echo Login awal  admin / admin123   atau   kasir1 / kasir123
echo Tutup jendela ini untuk menghentikan aplikasi.
echo.

"%PHP%" artisan optimize:clear >nul 2>&1
start "" "http://127.0.0.1:8000"
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
pause
