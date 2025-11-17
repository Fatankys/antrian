#!/bin/bash

# Script untuk push ke GitHub

echo "===================================="
echo "GitHub Push Script"
echo "===================================="
echo

echo "User Git saat ini:"
git config user.email
git config user.name

echo
echo "Menambahkan semua file..."
git add .

echo
read -p "Masukkan commit message (default: 'first commit'): " message
message=${message:-"first commit"}

echo "Melakukan commit..."
git commit -m "$message"

echo
read -p "Masukkan URL GitHub repository: " remote

echo "Menambahkan remote repository..."
git remote add origin $remote

echo
echo "Pushing ke GitHub..."
git branch -M main
git push -u origin main

echo
echo "Selesai! Cek https://github.com/USERNAME/antrianrumahsakit"
