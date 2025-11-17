# STUDI KASUS: SISTEM ANTRIAN RUMAH SAKIT DI VPS
## Deployment dan Monitoring Aplikasi Web di Cloud Infrastructure

---

## 1. LATAR BELAKANG STUDI KASUS

### 1.1 Deskripsi Proyek
- **Nama Aplikasi**: Sistem Antrian Rumah Sakit (Hospital Queue Management System)
- **Tujuan**: Mengelola antrian pasien, pemeriksaan dokter, dan distribusi resep obat secara real-time
- **Pengguna**: Admin, Petugas Loket, Dokter, Petugas Resep
- **Teknologi Stack**: 
  - Frontend: Next.js, React, Tailwind CSS
  - Backend: PHP (Legacy), Node.js (API)
  - Database: MySQL
  - Server: Nginx, Docker

### 1.2 Alasan Penggunaan VPS
1. **Skalabilitas**: Mampu menangani traffic tinggi saat jam-jam sibuk rumah sakit
2. **Reliability**: Uptime 99.9% untuk layanan kesehatan yang kritis
3. **Kontrol Penuh**: Administrasi server dan konfigurasi custom sesuai kebutuhan
4. **Cost Efficiency**: Biaya lebih ekonomis dibanding dedicated server untuk aplikasi menengah
5. **Monitoring Real-time**: Kemampuan monitoring komprehensif menggunakan Wireshark dan tools lainnya

---

## 2. ARSITEKTUR SISTEM

### 2.1 Diagram Arsitektur

\`\`\`
┌─────────────────────────────────────────────────────────────┐
│                      USER LAYER                              │
│  (Admin | Petugas Loket | Dokter | Petugas Resep)          │
└────────────────────┬────────────────────────────────────────┘
                     │ HTTPS/SSL
┌────────────────────▼────────────────────────────────────────┐
│              EDGE SECURITY LAYER                             │
│  - DDoS Protection - Firewall - Rate Limiting                │
└────────────────────┬────────────────────────────────────────┘
                     │ HTTP/1.1
┌────────────────────▼────────────────────────────────────────┐
│              NGINX (REVERSE PROXY)                           │
│  - Load Balancing - SSL Termination - Compression            │
│  - Server: 80 (HTTP) → 443 (HTTPS)                          │
└────────────┬──────────────────────┬─────────────────────────┘
             │                      │
      ┌──────▼──────┐        ┌──────▼──────┐
      │  Container  │        │  Container  │
      │   Next.js   │        │    PHP      │
      │   (Port 3000)        │  (Port 9000)
      └──────┬──────┘        └──────┬──────┘
             │                      │
             └──────────┬───────────┘
                        │
              ┌─────────▼──────────┐
              │   MySQL Database   │
              │   (Port 3306)      │
              │   - Persistence    │
              │   - Backup         │
              └────────────────────┘
\`\`\`

### 2.2 Spesifikasi VPS

**Recommended Specifications:**
- CPU: 2-4 vCores
- RAM: 4-8 GB
- Storage: 50-100 GB SSD
- Bandwidth: Unlimited / 5 TB/month
- OS: Ubuntu 22.04 LTS / CentOS 8+

**Providers** (Cloud/VPS):
- Google Cloud Platform (GCP)
- Microsoft Azure
- Amazon AWS (EC2)
- DigitalOcean
- Alibaba Cloud
- Linode

---

## 3. KOMPONEN UTAMA DEPLOYMENT

### 3.1 Teknologi yang Digunakan

| Komponen | Teknologi | Port | Fungsi |
|----------|-----------|------|--------|
| Web Server | Nginx | 80, 443 | Reverse Proxy, SSL/TLS |
| Frontend | Next.js | 3000 | React Application |
| Backend | PHP-FPM | 9000 | API Endpoint |
| Database | MySQL | 3306 | Data Persistence |
| Container | Docker | - | Virtualisasi |
| Orchestration | Docker Compose | - | Multi-container Management |
| Monitoring | Wireshark | - | Network Traffic Analysis |
| Logging | ELK Stack | - | Centralized Logging |

### 3.2 Flow Data dalam Sistem

1. **User Registration & Login**
   - User mengakses aplikasi via HTTPS (port 443)
   - Request sampai ke Nginx (reverse proxy)
   - Nginx forward ke Next.js container (port 3000)
   - Authentication dibuat di PHP backend (port 9000)
   - Session disimpan di MySQL

2. **Registrasi Pasien (Petugas Loket)**
   - Petugas input data pasien di frontend
   - Next.js mengirim request ke PHP API
   - PHP API melakukan validasi dan insert ke MySQL
   - Database generate nomor antrian otomatis
   - Response dikirim kembali ke frontend

3. **Pemeriksaan Dokter**
   - Dokter melihat list pasien yang menunggu
   - Dokter pilih pasien dan input hasil pemeriksaan
   - Data disimpan ke tabel `pemeriksaan`
   - Status pasien di-update dari 'menunggu' ke 'sedang_diperiksa' ke 'selesai_diperiksa'

4. **Pemberian Resep**
   - Petugas Resep melihat list resep yang belum diberikan
   - Resep diberikan kepada pasien
   - Status di-update ke 'sudah_diberikan'

---

## 4. MONITORING DENGAN WIRESHARK

### 4.1 Tujuan Monitoring

1. **Network Traffic Analysis**
   - Analisa paket data yang melewati network
   - Identifikasi bottleneck dan latency
   - Deteksi anomali dan security threats

2. **Protocol Analysis**
   - HTTP/HTTPS traffic monitoring
   - MySQL protocol analysis
   - Diagnosis komunikasi inter-container

3. **Performance Monitoring**
   - Response time analysis
   - Bandwidth usage
   - Connection tracking

### 4.2 Setup Wireshark di VPS

**Instalasi:**
\`\`\`bash
# Update package manager
sudo apt-get update

# Install Wireshark
sudo apt-get install -y wireshark wireshark-qt

# Install TShark (command line version)
sudo apt-get install -y tshark

# Configure untuk non-root user (optional)
sudo usermod -aG wireshark $USER
sudo setcap cap_net_raw,cap_net_admin=eip /usr/bin/dumpcap
\`\`\`

### 4.3 Capture Network Traffic

**Basic Commands:**
\`\`\`bash
# Capture traffic pada interface eth0
sudo tshark -i eth0

# Capture dengan filter HTTP
sudo tshark -i eth0 -f "tcp port 80 or tcp port 443"

# Capture dengan filter MySQL
sudo tshark -i eth0 -f "tcp port 3306"

# Save ke file untuk analisis
sudo tshark -i eth0 -w traffic.pcap

# Filter berdasarkan protokol
sudo tshark -i eth0 -f "ip.addr == 10.0.0.5"

# Capture dengan detailed output
sudo tshark -i eth0 -V
\`\`\`

### 4.4 Analisis dengan Wireshark GUI

**Setup Remote Capture:**
\`\`\`bash
# Di VPS
sudo apt-get install -y rpcapd

# Configure rpcapd
sudo nano /etc/rpcapd/rpcapd.conf
# Uncomment: ! all

# Start rpcapd
sudo systemctl start rpcapd
sudo systemctl enable rpcapd
\`\`\`

**Di Local Machine:**
\`\`\`bash
# Install Wireshark GUI
# macOS
brew install wireshark

# Ubuntu/Debian
sudo apt-get install wireshark-qt

# Buka Wireshark → Capture → Options
# Masukkan remote interface: rpcapd://[VPS_IP]
\`\`\`

### 4.5 Key Metrics to Monitor

| Metrik | Deskripsi | Target |
|--------|-----------|--------|
| **Response Time** | Waktu respon dari request sampai response | < 500ms |
| **Packet Loss** | Persentase packet yang hilang | < 0.1% |
| **Bandwidth Usage** | Jumlah data yang ditransmisikan | Monitor trend |
| **Latency** | Delay dalam transmisi data | < 100ms |
| **Connections/sec** | Jumlah koneksi baru per detik | Monitor peak hours |
| **Error Rate** | HTTP errors (4xx, 5xx) | < 1% |

---

## 5. SECURITY IMPLEMENTATION

### 5.1 SSL/TLS Certificate

**Menggunakan Let's Encrypt (Free)**
\`\`\`bash
# Install Certbot
sudo apt-get install -y certbot python3-certbot-nginx

# Generate certificate
sudo certbot certonly --standalone -d yourdomain.com

# Auto-renewal
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
\`\`\`

### 5.2 Firewall Configuration

**UFW (Ubuntu Firewall)**
\`\`\`bash
# Enable UFW
sudo ufw enable

# Allow SSH, HTTP, HTTPS
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Block MySQL dari internet
sudo ufw deny 3306/tcp
\`\`\`

### 5.3 Database Security

- Username dan password strong (>12 karakter)
- Create dedicated user dengan minimal privileges
- Backup regular ke lokasi aman
- Enable binary logging untuk recovery

---

## 6. PERFORMANCE OPTIMIZATION

### 6.1 Nginx Optimization

- Gzip compression untuk CSS, JS, HTML
- Browser caching dengan proper headers
- Connection pooling
- Rate limiting untuk prevent abuse

### 6.2 Database Optimization

- Index pada foreign keys dan frequently queried columns
- Query optimization dan explain plan analysis
- Connection pooling (max_connections = 100-200)
- Regular vacuum dan optimization

### 6.3 Application Optimization

- Lazy loading untuk data besar
- Pagination pada list data
- Caching strategy (Redis optional)
- CDN untuk static assets

---

## 7. DISASTER RECOVERY & BACKUP

### 7.1 Backup Strategy

**Daily Database Backup:**
\`\`\`bash
# Backup MySQL
mysqldump -u root -p db_antrian_rs > backup_$(date +%Y%m%d).sql

# Compressed backup
mysqldump -u root -p db_antrian_rs | gzip > backup_$(date +%Y%m%d).sql.gz

# Upload ke cloud storage
gsutil cp backup_*.sql.gz gs://your-backup-bucket/
\`\`\`

### 7.2 Recovery Procedure

\`\`\`bash
# Restore dari backup
mysql -u root -p db_antrian_rs < backup_20240101.sql

# Restore dari compressed file
gunzip < backup_20240101.sql.gz | mysql -u root -p db_antrian_rs
\`\`\`

---

## 8. DEPLOYMENT PROCEDURE

### 8.1 Pre-Deployment Checklist

- [ ] VPS sudah di-provision dan accessible
- [ ] OS sudah updated ke versi terbaru
- [ ] Docker dan Docker Compose sudah installed
- [ ] SSL certificate sudah ready
- [ ] Database backup sudah di-test
- [ ] Firewall rules sudah configured
- [ ] Monitoring tools sudah installed

### 8.2 Deployment Steps

1. Clone repository ke VPS
2. Copy environment files dan configure secrets
3. Build Docker images
4. Deploy menggunakan Docker Compose
5. Verify semua containers running
6. Test konektivitas dan functionality
7. Monitor logs dan metrics

### 8.3 Health Checks

- [ ] Nginx reverse proxy working
- [ ] Next.js frontend accessible
- [ ] PHP API endpoints responding
- [ ] MySQL database connected
- [ ] SSL certificate valid
- [ ] Database queries executing properly
- [ ] Logging berfungsi normal
- [ ] Monitoring tools collecting data

---

## 9. COST ANALYSIS

### 9.1 Monthly Operational Cost

| Item | Provider | Cost |
|------|----------|------|
| **VPS 2vCPU, 4GB RAM** | GCP / AWS / Azure | $10-20 |
| **Domain Name** | Namecheap / Route53 | $1-5 |
| **SSL Certificate** | Let's Encrypt | FREE |
| **Backup Storage** | Google Cloud Storage | $0.5-2 |
| **Bandwidth (over 5TB)** | Per provider | $0.05-0.10 per GB |
| **Monitoring Tools** | Open Source (free) | FREE |
| **TOTAL** | | **$11.5-27/month** |

### 9.2 ROI Analysis

- Investment terjustifikasi untuk rumah sakit dengan 100+ pasien/hari
- Mengurangi paper work dan manual processes
- Meningkatkan efisiensi sampai 40%
- Mengurangi waktu tunggu rata-rata 30-50%

---

## 10. KESIMPULAN

Deployment Sistem Antrian Rumah Sakit di VPS dengan Docker containerization memberikan:

1. **Scalability**: Mudah di-scale horizontal dengan menambah containers
2. **Reliability**: High availability dengan automatic restart
3. **Security**: Isolated containers dan network segmentation
4. **Monitoring**: Real-time visibility dengan Wireshark dan tools lainnya
5. **Cost-Effectiveness**: Optimal resource utilization dan transparent pricing

Dengan monitoring yang tepat menggunakan Wireshark, administrator dapat memastikan performance optimal dan quick troubleshooting untuk setiap isu yang timbul.

---

## Lampiran A: Perintah-Perintah Penting

\`\`\`bash
# Docker commands
docker ps                           # List running containers
docker logs <container_id>          # View container logs
docker exec -it <container> bash    # Access container shell
docker-compose up -d                # Start all services
docker-compose down                 # Stop all services
docker-compose logs -f              # Follow logs

# Wireshark commands
tshark -i eth0                      # Live capture
tshark -r file.pcap | grep HTTP    # Offline analysis
tshark -i eth0 -w file.pcap        # Save capture
\`\`\`

---

**Document Version**: 1.0
**Last Updated**: 2024
**Author**: IT Department - Hospital System
