# PANDUAN DEPLOYMENT SISTEM ANTRIAN RUMAH SAKIT DI VPS

## Daftar Isi
1. [Persiapan VPS](#persiapan-vps)
2. [Instalasi Docker](#instalasi-docker)
3. [Setup Aplikasi](#setup-aplikasi)
4. [Deployment](#deployment)
5. [Post-Deployment](#post-deployment)
6. [Troubleshooting](#troubleshooting)

---

## Persiapan VPS

### 1. Pilih Provider & VPS Specs

**Supported Providers:**
- Google Cloud Platform (GCP)
- Microsoft Azure
- Amazon AWS (EC2)
- DigitalOcean
- Alibaba Cloud
- Linode

**Minimum Specs:**
- CPU: 2 vCores
- RAM: 4 GB
- Storage: 50 GB SSD
- Bandwidth: 5 TB/month
- OS: Ubuntu 22.04 LTS atau CentOS 8+

### 2. Initial VPS Setup

\`\`\`bash
# 1. SSH ke VPS
ssh root@your-vps-ip

# 2. Update system
sudo apt-get update
sudo apt-get upgrade -y
sudo apt-get install -y curl wget git vim

# 3. Set timezone
sudo timedatectl set-timezone Asia/Jakarta

# 4. Setup hostname
sudo hostnamectl set-hostname hospital-queue-system
echo "127.0.0.1 hospital-queue-system" | sudo tee -a /etc/hosts

# 5. Create non-root user
sudo adduser deploy
sudo usermod -aG sudo deploy
sudo usermod -aG docker deploy

# 6. Setup SSH key (dari local machine)
ssh-copy-id -i ~/.ssh/id_rsa.pub deploy@your-vps-ip
\`\`\`

### 3. Setup Firewall

\`\`\`bash
# Enable UFW
sudo ufw enable

# Allow SSH, HTTP, HTTPS
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Allow Nginx status
sudo ufw allow from 127.0.0.1 to any port 8080
\`\`\`

---

## Instalasi Docker

### 1. Install Docker Engine

\`\`\`bash
# Update package index
sudo apt-get update

# Install dependencies
sudo apt-get install -y \
    ca-certificates \
    curl \
    gnupg \
    lsb-release

# Add Docker GPG key
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Add Docker repository
echo \
  "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu \
  $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin

docker --version
docker run hello-world
\`\`\`

### 2. Install Docker Compose (v2)

\`\`\`bash
# Docker Compose biasanya sudah included, verify:
docker compose version

# Jika belum, install standalone version
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose
docker-compose --version
\`\`\`

### 3. Configure Docker Daemon

\`\`\`bash
# Create daemon configuration
sudo tee /etc/docker/daemon.json > /dev/null <<EOF
{
  "log-driver": "json-file",
  "log-opts": {
    "max-size": "10m",
    "max-file": "3"
  },
  "storage-driver": "overlay2",
  "storage-opts": [
    "overlay2.override_kernel_check=true"
  ]
}
EOF

# Restart Docker
sudo systemctl restart docker
\`\`\`

---

## Setup Aplikasi

### 1. Clone Repository

\`\`\`bash
# Login sebagai deploy user
su - deploy

# Clone aplikasi
git clone https://github.com/your-org/antrian-rumah-sakit.git
cd antrian-rumah-sakit

# Verify struktur
ls -la
\`\`\`

### 2. Configure Environment

\`\`\`bash
# Copy environment template
cp .env.example .env

# Edit environment
nano .env

# Configure dengan nilai-nilai berikut:
DB_HOST=mysql
DB_PORT=3306
DB_NAME=db_antrian_rs
DB_USER=antrian_user
DB_PASSWORD=your_secure_password_here
MYSQL_ROOT_PASSWORD=your_root_password_here
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
TZ=Asia/Jakarta
\`\`\`

### 3. Setup SSL Certificate

\`\`\`bash
# Generate SSL menggunakan script
bash scripts/generate-ssl-cert.sh yourdomain.com admin@yourdomain.com

# Verify certificates
ls -la nginx/ssl/
\`\`\`

### 4. Build Docker Images

\`\`\`bash
# Build semua images
docker-compose build

# Verify images
docker images | grep antrian
\`\`\`

---

## Deployment

### 1. Start Services

\`\`\`bash
# Deploy aplikasi
docker-compose up -d

# Verify containers running
docker-compose ps

# Expected output:
# NAME                 STATUS
# antrian-nginx        Up
# antrian-nextjs       Up
# antrian-php          Up
# antrian-mysql        Up
# antrian-redis        Up
# antrian-phpmyadmin   Up
\`\`\`

### 2. Initialize Database

\`\`\`bash
# Check MySQL logs
docker-compose logs mysql

# Verify database exists
docker-compose exec mysql mysql -u root -p$DB_PASSWORD -e "SHOW DATABASES;"

# Expected output mencakup: db_antrian_rs
\`\`\`

### 3. Verify Application

\`\`\`bash
# Check application health
curl http://localhost/health

# Test API endpoint
curl http://localhost/api/

# Check logs
docker-compose logs -f

# Access aplikasi
# Frontend: https://yourdomain.com
# PHPMyAdmin: https://yourdomain.com:8080
\`\`\`

---

## Post-Deployment

### 1. Setup Monitoring

\`\`\`bash
# Run monitoring setup script
bash scripts/setup-monitoring.sh

# Access monitoring tools:
# - Prometheus: http://your-vps-ip:9090
# - Grafana: http://your-vps-ip:3000 (admin/admin)
# - Netdata: http://your-vps-ip:19999
\`\`\`

### 2. Security Hardening

\`\`\`bash
# Run security hardening script
bash scripts/security-hardening.sh

# Verify firewall
sudo ufw status

# Check SSH hardening
sudo sshd -T | grep -E "permitrootlogin|passwordauthentication"
\`\`\`

### 3. Setup Backups

\`\`\`bash
# Add backup to cron
crontab -e

# Tambahkan line berikut (backup setiap hari jam 2 pagi):
0 2 * * * /home/deploy/antrian-rumah-sakit/scripts/backup-database.sh

# Verify cron
crontab -l
\`\`\`

### 4. Setup Log Rotation

\`\`\`bash
# Create logrotate configuration
sudo tee /etc/logrotate.d/hospital-app > /dev/null <<EOF
/var/log/hospital/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 root root
    sharedscripts
    postrotate
        docker-compose -f /home/deploy/antrian-rumah-sakit/docker-compose.yml restart nginx > /dev/null 2>&1 || true
    endscript
}
EOF

# Test logrotate
sudo logrotate -v /etc/logrotate.d/hospital-app
\`\`\`

---

## Troubleshooting

### 1. Container tidak start

\`\`\`bash
# Check logs
docker-compose logs

docker-compose restart nginx

# Rebuild image
docker-compose build --no-cache nginx

# Full reset (hati-hati dengan data!)
docker-compose down -v
docker-compose up -d
\`\`\`

### 2. Database connection error

\`\`\`bash
# Verify MySQL container
docker-compose ps mysql

# Test connection
docker-compose exec php mysql -h mysql -u antrian_user -p db_antrian_rs -e "SELECT 1;"

# Check MySQL logs
docker-compose logs mysql

# Restart MySQL
docker-compose restart mysql
\`\`\`

### 3. Nginx SSL error

\`\`\`bash
# Verify certificate
sudo certbot certificates

# Test SSL
openssl s_client -connect yourdomain.com:443

# Reload Nginx
docker-compose exec nginx nginx -s reload

# Check Nginx config
docker-compose exec nginx nginx -t
\`\`\`

### 4. High memory usage

\`\`\`bash
# Check memory
docker stats

# Limit container memory
# Edit docker-compose.yml dan tambahkan:
# services:
#   php:
#     deploy:
#       resources:
#         limits:
#           memory: 512M

docker-compose up -d
\`\`\`

### 5. Slow performance

\`\`\`bash
# Capture network traffic
bash scripts/wireshark-capture.sh eth0

# Monitor dengan Wireshark GUI
# Analisis latency dan packet loss

# Check MySQL query performance
docker-compose exec mysql mysql -u root -p -e "SET GLOBAL slow_query_log = 'ON';"
docker-compose exec mysql mysql -u root -p -e "SELECT * FROM mysql.slow_log;"

# View Docker resource usage
docker stats antrian-mysql
docker stats antrian-php
docker stats antrian-nextjs
\`\`\`

---

## Monitoring Network dengan Wireshark

### Basic Capture

\`\`\`bash
# Capture semua traffic HTTP/HTTPS
bash scripts/wireshark-capture.sh eth0 capture.pcap "tcp port 80 or tcp port 443"

# Capture MySQL traffic
bash scripts/wireshark-capture.sh eth0 capture.pcap "tcp port 3306"
\`\`\`

### Remote Capture

\`\`\`bash
# Di VPS - Setup rpcapd
sudo apt-get install wireshark-common
sudo mkdir -p /var/run/rpcapd
sudo rpcapd -n -l 0.0.0.0

# Di Local machine
# Buka Wireshark → Capture → Options
# Remote Interface: rpcapd://your-vps-ip
\`\`\`

### Analysis Commands

\`\`\`bash
# Filter HTTP requests
tshark -r capture.pcap -Y 'http.request.method'

# Show response times
tshark -r capture.pcap -Y 'http' -T fields -e frame.time_relative -e http.request_uri

# MySQL queries
tshark -r capture.pcap -Y 'mysql' -T fields -e mysql.query

# Statistics
tshark -r capture.pcap -q -z io,stat,1

# Bandwidth per minute
tshark -r capture.pcap -q -z io,stat,60
\`\`\`

---

## Maintenance

### Daily Tasks

- Monitor Grafana dashboard
- Check disk space: `df -h`
- Review logs: `docker-compose logs`
- Verify backups executed

### Weekly Tasks

- Review Wireshark captures untuk anomalies
- Check failed authentication attempts: `fail2ban-client status sshd`
- Test database restore procedure
- Update OS patches

### Monthly Tasks

- Security audit
- Performance analysis
- Capacity planning
- Test disaster recovery

---

## Quick Commands Reference

\`\`\`bash
# Container management
docker-compose ps                       # List containers
docker-compose logs -f <service>       # Follow logs
docker-compose exec <service> bash     # Access container
docker-compose restart <service>       # Restart service
docker-compose down                    # Stop all services

# Database
docker-compose exec mysql bash         # MySQL shell
docker-compose exec php php -v         # Check PHP version

# Monitoring
docker stats                           # Real-time resource usage
top                                    # System resources
netstat -tulpn | grep LISTEN          # Open ports

# Network
curl http://localhost/health           # Health check
tshark -i eth0                        # Packet capture
ss -tulpn                             # Socket statistics
\`\`\`

---

**Last Updated**: 2024
**Version**: 1.0
\`\`\`
