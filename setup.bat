@echo off
title Setup crud_uas_251011700637
echo ============================================================
echo  Warisan Rasa - UAS Rekayasa Web (Muhammad Adam - 251011700637)
echo ============================================================
echo.
echo [1/4] Membuat database db_uas_251011700637 (pastikan MySQL menyala)...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_uas_251011700637 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 echo     Gagal otomatis. Buat database db_uas_251011700637 secara manual lewat phpMyAdmin, lalu lanjutkan.
echo.
echo [2/4] Menginstal dependensi (composer install)...
call composer install
echo.
echo [3/4] Migrasi dan data contoh...
php artisan migrate:fresh --seed --force
echo.
echo [4/4] Menjalankan server di http://localhost:8000  (login: admin / admin123)
php artisan serve
pause
