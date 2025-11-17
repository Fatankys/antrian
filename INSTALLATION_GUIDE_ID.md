# PANDUAN INSTALASI LENGKAP - SISTEM ANTRIAN RUMAH SAKIT DI VPS

## Ringkasan Singkat

Panduan ini akan memandu Anda step-by-step untuk menginstall dan men-deploy Sistem Antrian Rumah Sakit di VPS (Virtual Private Server) dari berbagai provider seperti Google Cloud, Azure, AWS, dll.

Total waktu instalasi: **30-60 menit**

---

## Prerequisite

Sebelum memulai, pastikan Anda memiliki:

1. **VPS sudah active** dengan OS Ubuntu 22.04 LTS atau CentOS 8+
2. **Access SSH** ke VPS (username/password atau SSH key)
3. **Domain name** yang sudah dikonfigurasi (optional tapi recommended untuk SSL)
4. **Basic Linux knowledge** - familiar dengan terminal commands
5. **Text editor** - untuk edit configuration files

---

## Step 1: Persiapan Awal VPS (10 menit)

### 1.1 SSH ke VPS

Buka terminal di komputer Anda dan connect ke VPS:

\`\`\`bash
ssh root@111.222.333.444
# Ganti 111.222.333.444 dengan IP address VPS Anda
\`\`\`

Jika diminta password, masukkan password yang diberikan oleh provider VPS.

### 1.2 Update System

\`\`\`bash
# Update package manager
sudo apt-get update

# Upgrade installed packages
sudo apt-get upgrade -y

# Install necessary tools
sudo apt-get install -y curl wget git vim
\`\`\`

Proses ini akan memakan waktu 5-10 menit tergantung kecepatan internet.

### 1.3 Setup Timezone

\`\`\`bash
# Set timezone ke Asia/Jakarta (sesuaikan dengan lokasi Anda)
sudo timedatectl set-timezone Asia/Jakarta

# Verify
date
\`\`\`

### 1.4 Create Non-Root User (Recommended)

Untuk keamanan, jangan gunakan root untuk operasi sehari-hari:

\`\`\`bash
# Create user baru
sudo adduser deploy

# Add user ke sudoers group
sudo usermod -aG sudo deploy

# Switch ke user baru
su - deploy
\`\`\`

### 1.5 Setup SSH Access (Opsional tapi Recommended)

Jika Anda memiliki SSH key di lokal machine:

\`\`\`bash
# Dari local machine Anda:
ssh-copy-id -i ~/.ssh/id_rsa.pub deploy@111.222.333.444

# Sekarang bisa connect tanpa password
ssh deploy@111.222.333.444
\`\`\`

---

## Step 2: Install Docker & Docker Compose (15 menit)

### 2.1 Install Docker

\`\`\`bash
# Remove old Docker if exists
sudo apt-get remove -y docker docker-engine docker.io containerd runc

# Install dependencies
sudo apt-get install -y \
    ca-certificates \
    curl \
    gnupg \
    lsb-release \
    apt-transport-https

# Add Docker GPG key
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Add Docker repository
echo \
  "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu \
  $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker CE
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io

# Verify installation
docker --version
\`\`\`

Expected output: `Docker version 20.10.x, build xxxxx`

### 2.2 Setup Docker Permissions

\`\`\`bash
# Add user ke docker group (agar tidak perlu sudo)
sudo usermod -aG docker $USER

# Apply group membership
newgrp docker

# Test docker tanpa sudo
docker run hello-world
\`\`\`

Jika berhasil, Anda akan melihat pesan "Hello from Docker!"

### 2.3 Install Docker Compose

\`\`\`bash
# Install Docker Compose v2 (sudah included dengan Docker)
docker compose version

# Jika belum ada, install standalone
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose

# Verify
docker-compose --version
\`\`\`

Expected output: `Docker Compose version 2.x.x`

---

## Step 3: Clone Aplikasi (5 menit)

### 3.1 Clone Repository

\`\`\`bash
# Create project directory
mkdir -p ~/projects
cd ~/projects

# Clone repository (sesuaikan URL dengan repository Anda)
git clone https://github.com/your-username/antrian-rumah-sakit.git
cd antrian-rumah-sakit

# Verify struktur file
ls -la
\`\`\`

Struktur yang benar:
\`\`\`
docker-compose.yml
Dockerfile.php
Dockerfile.nextjs
.env.example
nginx/
scripts/
config.php
database.sql
\`\`\`

### 3.2 Verify Prerequisites

\`\`\`bash
# Check Docker
docker --version

# Check Docker Compose
docker-compose --version

# Check Git
git --version

# Check Node installed
node --version
npm --version
\`\`\`

---

## Step 4: Configure Environment (10 menit)

### 4.1 Create Environment File

\`\`\`bash
# Copy template
cp .env.example .env

# Edit dengan text editor
nano .env
\`\`\`

### 4.2 Configure Values

Edit file `.env` dan sesuaikan nilai-nilai berikut:

\`\`\`ini
# Database
DB_HOST=mysql
DB_PORT=3306
DB_NAME=db_antrian_rs
DB_USER=antrian_user
DB_PASSWORD=MySecurePassword123!  # Ganti dengan password kuat

# MySQL Root
MYSQL_ROOT_PASSWORD=RootPassword456!  # Ganti dengan password kuat

# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com  # Atau gunakan IP jika belum ada domain

# API Configuration
NEXT_PUBLIC_API_URL=http://php:9000

# Timezone
TZ=Asia/Jakarta
\`\`\`

**Tips untuk password kuat:**
- Minimal 12 karakter
- Mix huruf besar, kecil, angka, dan simbol
- Jangan gunakan kata-kata umum

Simpan file dengan: `Ctrl+X` → `Y` → `Enter`

### 4.3 Verify Configuration

\`\`\`bash
# Check environment file
cat .env

# Pastikan tidak ada error
echo $DB_PASSWORD
\`\`\`

---

## Step 5: Setup SSL Certificate (Optional tapi Recommended)

Jika Anda memiliki domain name, setup SSL certificate gratis dari Let's Encrypt:

### 5.1 Generate Certificate

\`\`\`bash
# Setup SSL menggunakan script
chmod +x scripts/generate-ssl-cert.sh
bash scripts/generate-ssl-cert.sh your-domain.com admin@your-domain.com
\`\`\`

Contoh:
\`\`\`bash
bash scripts/generate-ssl-cert.sh hospital.example.com admin@hospital.example.com
\`\`\`

Jika menggunakan IP address, skip step ini.

---

## Step 6: Deploy Aplikasi (10 menit)

### 6.1 Build Docker Images

\`\`\`bash
# Build semua images
docker-compose build

# Proses ini memakan waktu 5-10 menit tergantung internet speed

# Verify images
docker images | grep antrian
\`\`\`

### 6.2 Start Services

\`\`\`bash
# Start all containers
docker-compose up -d

# Check status
docker-compose ps
\`\`\`

Expected output:
\`\`\`
NAME                 SERVICE         STATUS
antrian-nginx        nginx           Up
antrian-nextjs       nextjs          Up
antrian-php          php             Up (healthy)
antrian-mysql        mysql           Up
antrian-redis        redis           Up
antrian-phpmyadmin   phpmyadmin      Up
\`\`\`

Jika ada container yang `Down`, lihat log:
\`\`\`bash
docker-compose logs mysql
docker-compose logs php
\`\`\`

### 6.3 Verify Database

\`\`\`bash
# Check database created
docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "SHOW DATABASES;"

# Expected output includes: db_antrian_rs
\`\`\`

---

## Step 7: Test Aplikasi (5 menit)

### 7.1 Check Application Health

\`\`\`bash
# Test health endpoint
curl http://localhost/health

# Expected output: healthy
\`\`\`

### 7.2 Access Aplikasi

Gunakan browser Anda:

**Frontend (Next.js):**
\`\`\`
https://your-domain.com
atau
http://your-vps-ip
\`\`\`

**PHPMyAdmin (Database Management):**
\`\`\`
http://your-vps-ip:8080
Username: antrian_user
Password: (gunakan DB_PASSWORD dari .env)
\`\`\`

### 7.3 Login ke Aplikasi

Gunakan credentials default:

\`\`\`
Username: admin
Password: admin123
atau
Username: loket1
Password: loket123
\`\`\`

---

## Step 8: Setup Monitoring (Optional)

Untuk monitoring performance dan network traffic:

### 8.1 Setup Monitoring Tools

\`\`\`bash
# Run monitoring setup
chmod +x scripts/setup-monitoring.sh
bash scripts/setup-monitoring.sh

# Proses ini memakan waktu 10-15 menit
\`\`\`

### 8.2 Access Monitoring

\`\`\`
Grafana (Visualization):
http://your-vps-ip:3000
Username: admin
Password: admin

Prometheus (Metrics):
http://your-vps-ip:9090

Netdata (Real-time):
http://your-vps-ip:19999
\`\`\`

### 8.3 Capture Network Traffic (Wireshark)

\`\`\`bash
# Capture HTTP/HTTPS traffic
bash scripts/wireshark-capture.sh eth0 capture.pcap

# Analisis traffic
tshark -r capture.pcap | head -20

# Lihat HTTP requests
tshark -r capture.pcap -Y 'http.request' -T fields -e http.request_uri
\`\`\`

---

## Step 9: Security Hardening (5 menit)

### 9.1 Setup Firewall

\`\`\`bash
# Enable UFW firewall
sudo ufw enable

# Allow SSH, HTTP, HTTPS
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Verify
sudo ufw status
\`\`\`

### 9.2 Run Security Hardening Script

\`\`\`bash
chmod +x scripts/security-hardening.sh
bash scripts/security-hardening.sh

# Proses ini memakan waktu 10-15 menit
\`\`\`

---

## Step 10: Setup Backups

### 10.1 Manual Backup

\`\`\`bash
# Backup database
docker-compose exec mysql mysqldump \
    -u antrian_user \
    -pMySecurePassword123! \
    db_antrian_rs > backup_$(date +%Y%m%d).sql

# Backup with compression
docker-compose exec mysql mysqldump \
    -u antrian_user \
    -pMySecurePassword123! \
    db_antrian_rs | gzip > backup_$(date +%Y%m%d).sql.gz
\`\`\`

### 10.2 Automated Backup (Cron)

\`\`\`bash
# Edit crontab
crontab -e

# Tambahkan line berikut (backup setiap hari jam 2 pagi):
0 2 * * * /home/deploy/projects/antrian-rumah-sakit/scripts/backup-database.sh

# Verify
crontab -l
\`\`\`

---

## Troubleshooting

### Problem: Connection refused saat akses aplikasi

**Solusi:**
\`\`\`bash
# Check containers running
docker-compose ps

# Lihat logs
docker-compose logs nginx

# Restart containers
docker-compose restart
\`\`\`

### Problem: Database not initializing

**Solusi:**
\`\`\`bash
# Check MySQL logs
docker-compose logs mysql

# Verify environment variables
echo $DB_PASSWORD

# Restart MySQL
docker-compose restart mysql
docker-compose logs -f mysql
\`\`\`

### Problem: High CPU/Memory usage

**Solusi:**
\`\`\`bash
# Monitor resource usage
docker stats

# Reduce container resources di docker-compose.yml
# Restart containers
docker-compose up -d
\`\`\`

### Problem: SSL certificate error

**Solusi:**
\`\`\`bash
# Verify certificate
ls -la nginx/ssl/

# Check Nginx config
docker-compose exec nginx nginx -t

# Reload Nginx
docker-compose exec nginx nginx -s reload
\`\`\`

---

## Post-Installation Checklist

- [ ] Semua containers running: `docker-compose ps`
- [ ] Database initialized: `docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "SHOW DATABASES;"`
- [ ] Frontend accessible: `curl http://localhost`
- [ ] API working: `curl http://localhost/api/`
- [ ] Login berfungsi
- [ ] Monitoring tools accessible (jika di-setup)
- [ ] Firewall configured: `sudo ufw status`
- [ ] Backup script configured: `crontab -l`
- [ ] SSL working (jika menggunakan domain): `curl https://your-domain.com`

---

## Next Steps

1. **Kustomisasi Aplikasi**
   - Edit config sesuai kebutuhan rumah sakit
   - Add user accounts untuk staff
   - Customize branding/logo

2. **Test Functionality**
   - Registrasi pasien
   - Proses pemeriksaan dokter
   - Pemberian resep
   - Laporan

3. **Monitoring & Maintenance**
   - Monitor Grafana dashboard
   - Review logs regularly
   - Perform backups verification
   - Update aplikasi secara berkala

---

## Support & Resources

**Dokumentasi:**
- VPS Case Study: `VPS_CASE_STUDY.md`
- Deployment Guide: `DEPLOYMENT_GUIDE.md`
- Docker Documentation: https://docs.docker.com
- Nginx Documentation: https://nginx.org

**Emergency Commands:**

\`\`\`bash
# Emergency stop
docker-compose down

# View all logs
docker-compose logs

# Reset everything (hati-hati!)
docker-compose down -v
docker-compose up -d
\`\`\`

---

**Installation Guide Version**: 1.0
**Last Updated**: 2024
**Language**: Bahasa Indonesia
\`\`\`
