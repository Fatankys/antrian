@echo off
REM Script untuk setup Git di Windows

echo ====================================
echo Git Configuration Setup
echo ====================================
echo.

REM Minta input user
set /p email="Masukkan email GitHub Anda: "
set /p name="Masukkan nama lengkap Anda: "

REM Set git config global
git config --global user.email "%email%"
git config --global user.name "%name%"

echo.
echo ====================================
echo Verifikasi Konfigurasi
echo ====================================
git config --global user.email
git config --global user.name

echo.
echo Konfigurasi Git selesai!
echo.
pause
