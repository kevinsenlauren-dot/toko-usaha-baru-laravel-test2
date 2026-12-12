@echo off
title Instal Database - Toko Usaha Baru
cd /d "%~dp0"

rem Ubah baris di bawah bila XAMPP Anda tidak di C:\xampp
set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
set "DB=dbs_toko_usaha_baru"
set "SQLDIR=database\sql"

if not exist "%MYSQL%" (
  echo [GALAT] mysql.exe tidak ditemukan di %MYSQL%
  echo Buka file ini dengan Notepad lalu ubah baris: set "MYSQL=..."
  pause
  exit /b 1
)

"%MYSQL%" -u root -e "SELECT 1" >nul 2>&1
if errorlevel 1 (
  echo [GALAT] Tidak bisa terhubung ke MySQL.
  echo Buka XAMPP Control Panel lalu klik START pada MySQL.
  echo Bila user root memakai password, jalankan import lewat phpMyAdmin.
  pause
  exit /b 1
)

"%MYSQL%" -u root -N -e "SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name='%DB%'" > "%TEMP%\tk_db.txt"
set /p ADA_DB=<"%TEMP%\tk_db.txt"
if "%ADA_DB%"=="0" goto BARU

echo Database %DB% sudah ada.
echo   [1] Perbarui database lama - DATA TETAP
echo   [2] Instal ulang dari nol - SEMUA DATA DIHAPUS
echo   [3] Batal
choice /c 123 /n /m "Pilih 1, 2, atau 3: "
if errorlevel 3 goto SELESAI
if errorlevel 2 goto ULANG
goto UPDATE

:ULANG
"%MYSQL%" -u root -e "DROP DATABASE %DB%"
:BARU
"%MYSQL%" -u root -e "CREATE DATABASE %DB% CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
"%MYSQL%" -u root --default-character-set=utf8mb4 %DB% < "%SQLDIR%\dbs_toko_usaha_baru_v3.sql"
if errorlevel 1 goto GAGAL
goto OK

:UPDATE
"%MYSQL%" -u root -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='%DB%' AND table_name='log_opname'" > "%TEMP%\tk_a.txt"
set /p ADA_V3=<"%TEMP%\tk_a.txt"
if not "%ADA_V3%"=="0" goto SUDAH
"%MYSQL%" -u root -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='%DB%' AND table_name='distributor'" > "%TEMP%\tk_b.txt"
set /p ADA_V2=<"%TEMP%\tk_b.txt"
if "%ADA_V2%"=="0" "%MYSQL%" -u root --default-character-set=utf8mb4 %DB% < "%SQLDIR%\update_v2_tabel_baru.sql"
if errorlevel 1 goto GAGAL
"%MYSQL%" -u root --default-character-set=utf8mb4 %DB% < "%SQLDIR%\update_v3_sesuai_erd.sql"
if errorlevel 1 goto GAGAL
goto OK

:SUDAH
echo Database sudah versi terbaru. Tidak ada yang perlu diubah.
goto SELESAI

:GAGAL
echo.
echo [GALAT] Proses SQL gagal. Lihat pesan di atas, atau import manual lewat phpMyAdmin.
pause
exit /b 1

:OK
echo.
echo Database siap dipakai. Jalankan mulai_aplikasi.bat
:SELESAI
pause
