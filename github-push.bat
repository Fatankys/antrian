@echo off
REM Script untuk push ke GitHub

echo ====================================
echo GitHub Push Script
echo ====================================
echo.

REM Set git user (jika belum)
git config user.email
git config user.name

echo.
echo Menambahkan semua file...
git add .

echo.
set /p message="Masukkan commit message (default: 'first commit'): "
if "%message%"=="" set message=first commit

echo Melakukan commit...
git commit -m "%message%"

echo.
set /p remote="Masukkan URL GitHub repository: "

echo Menambahkan remote repository...
git remote add origin %remote%

echo.
echo Pushing ke GitHub...
git branch -M main
git push -u origin main

echo.
echo Selesai! Cek https://github.com/USERNAME/atrianrumahsakit
echo.
pause
