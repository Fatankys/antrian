#!/bin/bash

# Script untuk setup Git di Linux/Mac

echo "===================================="
echo "Git Configuration Setup"
echo "===================================="
echo

read -p "Masukkan email GitHub Anda: " email
read -p "Masukkan nama lengkap Anda: " name

git config --global user.email "$email"
git config --global user.name "$name"

echo
echo "===================================="
echo "Verifikasi Konfigurasi"
echo "===================================="
git config --global user.email
git config --global user.name

echo
echo "Konfigurasi Git selesai!"
