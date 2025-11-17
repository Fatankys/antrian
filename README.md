# Sistem Antrian Rumah Sakit

Aplikasi web untuk mengelola sistem antrian pasien di rumah sakit dengan fitur lengkap untuk petugas loket, dokter, petugas resep, dan admin.

## Fitur Utama

### 👥 Petugas Loket
- Mendaftarkan pasien baru ke sistem antrian
- Memanggil pasien dengan sistem suara
- Melihat riwayat antrian pasien
- Cetak nomor antrian

### 🩺 Dokter
- Melihat pasien yang menunggu pemeriksaan
- Melakukan pemeriksaan pasien
- Memberikan diagnosa dan resep
- Melihat riwayat pemeriksaan

### 💊 Petugas Resep
- Melihat resep yang menunggu diberikan
- Memberikan resep kepada pasien
- Melihat riwayat resep yang sudah diberikan
- Manajemen stok obat

### 📊 Admin
- Laporan lengkap data pasien
- Laporan hasil pemeriksaan
- Laporan resep yang diberikan
- Performa petugas loket
- Kelola user dan hak akses

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+
- **Database:** MySQL 8.0+
- **Frontend:** HTML5, CSS3, JavaScript
- **Web Server:** Apache 2.4+ atau Nginx
- **Sistem Operasi:** Linux (Ubuntu 20.04+) atau Windows (XAMPP)

## Requirements

### Untuk Development (XAMPP)
- XAMPP 8.2+ (Apache, PHP 8.2+, MySQL 8.0+)
- Git
- IDE/Text Editor (VS Code, PhpStorm, dll)

### Untuk Production (VPS)
- Ubuntu 20.04 LTS+
- Apache 2.4+ atau Nginx
- PHP 8.3+
- MySQL 8.0+

## Instalasi XAMPP (Development)

### Step 1: Setup Database

1. Buka XAMPP Control Panel
2. Start Apache dan MySQL
3. Buka http://localhost/phpmyadmin
4. Buat database baru:
   - Database name: `db_antrian_rs`
   - Collation: `utf8mb4_unicode_ci`

### Step 2: Import Database

1. Di phpmyadmin, pilih database `db_antrian_rs`
2. Tab "Import" → Pilih file `database.sql`
3. Klik "Go"

### Step 3: Setup Project

\`\`\`bash
cd C:\xampp\htdocs
git clone https://github.com/USERNAME/antrianrumahsakit.git
cd antrianrumahsakit
\`\`\`

### Step 4: Konfigurasi Database

1. Edit file `config.php`
2. Pastikan setting seperti ini:

\`\`\`php
$host = 'localhost';
$user = 'root';
$pass = '';  // Default XAMPP, tidak ada password
$db = 'db_antrian_rs';
\`\`\`

### Step 5: Akses Aplikasi

Buka browser ke: `http://localhost/antrianrumahsakit/`

## Akun Login Default

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Petugas Loket 1 | loket1 | loket123 |
| Petugas Loket 2 | loket2 | loket123 |
| Dokter 1 | dokter1 | dokter123 |
| Dokter 2 | dokter2 | dokter123 |
| Petugas Resep 1 | resep1 | resep123 |
| Petugas Resep 2 | resep2 | resep123 |

**⚠️ PENTING:** Ubah semua password setelah login pertama kali!

## Struktur Folder

\`\`\`
antrianrumahsakit/
├── admin/              # Pages untuk admin
│   ├── laporan_pasien.php
│   ├── laporan_pemeriksaan.php
│   ├── laporan_resep.php
│   └── laporan_petugas.php
├── loket/              # Pages untuk petugas loket
│   ├── pendaftaran.php
│   ├── panggil_pasien.php
│   └── riwayat.php
├── dokter/             # Pages untuk dokter
│   ├── pasien_menunggu.php
│   ├── pemeriksaan.php
│   └── riwayat_pemeriksaan.php
├── resep/              # Pages untuk petugas resep
│   ├── resep_menunggu.php
│   ├── berikan_resep.php
│   └── riwayat_resep.php
├── api/                # API endpoints
│   └── update_status.php
├── config.php          # Konfigurasi database
├── database.sql        # SQL dump database
├── login.php           # Halaman login
├── dashboard.php       # Dashboard setelah login
└── logout.php          # Logout
\`\`\`

## Deployment ke VPS Biznet Neolite

Untuk panduan lengkap deployment ke VPS, lihat file: `BIZNET_VPS_SETUP_ID.md`

### Quick Deploy:

\`\`\`bash
# Persiapan di localhost
git add .
git commit -m "deployment ready"
git push origin main

# Di VPS Biznet Neolite
ssh root@IP_VPS
cd /var/www/html
git clone https://github.com/USERNAME/antrianrumahsakit.git
cd antrianrumahsakit
# Ikuti panduan BIZNET_VPS_SETUP_ID.md untuk konfigurasi lanjutan
\`\`\`

## Troubleshooting

### Error: "Cannot connect to database"
\`\`\`bash
# Pastikan MySQL running
# Windows (XAMPP): Start MySQL di Control Panel
# VPS Linux: sudo systemctl start mysql

# Test koneksi
mysql -u root -p
\`\`\`

### Error: "Permission denied" atau "Cannot write file"
\`\`\`bash
# Di VPS, fix permission:
sudo chown -R www-data:www-data /var/www/html/antrianrumahsakit
sudo chmod -R 755 /var/www/html/antrianrumahsakit
sudo chmod -R 777 /var/www/html/antrianrumahsakit/uploads
\`\`\`

### Blank page atau error 500
\`\`\`bash
# Cek error log
# Windows (XAMPP): C:\xampp\apache\logs\error.log
# VPS: sudo tail -f /var/log/apache2/error.log

# Cek syntax PHP
php -l config.php
\`\`\`

## Kontribusi & Lisensi

Dibuat untuk studi kasus VPS dan networking. Bebas dimodifikasi untuk kebutuhan kampus.

## Tim Pengembang

- Sistem Antrian Rumah Sakit
- Untuk: Studi Kasus VPS & Networking
- Deployment: Biznet Neolite VPS

---

**Dokumentasi Lengkap:** 
- Development Setup: README.md (file ini)
- VPS Deployment: BIZNET_VPS_SETUP_ID.md
- Network Monitoring: VPS_CASE_STUDY.md
\`\`\`

Sekarang buat file untuk git config dan setup:
