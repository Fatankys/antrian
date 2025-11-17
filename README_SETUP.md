# Setup Sistem Antrian Rumah Sakit - Versi 2.0

Panduan lengkap untuk setup dan konfigurasi sistem antrian rumah sakit yang sudah diperbarui dengan desain modern dan fitur auto-reset.

## Fitur Baru

- **Desain Modern**: Interface hospital yang profesional dengan tema biru medis
- **Auto-Reset Data 24 Jam**: Data pasien otomatis direset setiap hari
- **Date Filter untuk Admin**: Admin dapat melihat laporan berdasarkan tanggal
- **Responsive Design**: Mobile-friendly interface untuk semua perangkat

## Setup Database

1. Buat database baru dengan menjalankan script `/database.sql`
2. Update konfigurasi di `config.php` sesuai dengan database Anda

## Auto-Reset Scheduler Setup

### Opsi 1: Linux/Unix Server (Menggunakan CRON)

1. Edit crontab:
   \`\`\`bash
   crontab -e
   \`\`\`

2. Tambahkan baris untuk reset otomatis setiap hari pukul 12 tengah malam (00:00):
   \`\`\`
   0 0 * * * /usr/bin/php /path/to/your/project/api/auto_reset_daily.php
   \`\`\`

3. Atau untuk reset setiap hari pukul 12 siang:
   \`\`\`
   0 12 * * * /usr/bin/php /path/to/your/project/api/auto_reset_daily.php
   \`\`\`

4. Simpan dan verifikasi:
   \`\`\`bash
   crontab -l
   \`\`\`

5. Pantau log reset:
   \`\`\`bash
   tail -f logs/reset_log.txt
   \`\`\`

### Opsi 2: Windows Server (Menggunakan Task Scheduler)

1. Buka Task Scheduler
2. Klik "Create Basic Task" di sidebar kanan
3. Isi detail:
   - Name: "Rumah Sakit Auto Reset"
   - Description: "Reset data pasien setiap 24 jam"
4. Trigger: Set untuk setiap hari pada jam yang diinginkan
5. Action:
   - Program: `C:\xampp\php\php.exe` (atau path PHP Anda)
   - Arguments: `"C:\xampp\htdocs\your_project\api\auto_reset_daily.php"`
6. Condition: Jangan centang "Start the task only if the computer is on AC power"
7. Klik Finish

### Opsi 3: Alternative - Manual Reset

Jika CRON atau Task Scheduler tidak tersedia, jalankan manual:

\`\`\`bash
php /path/to/api/auto_reset_daily.php
\`\`\`

Atau kunjungi URL:
\`\`\`
http://your-domain.com/api/auto_reset_daily.php
\`\`\`

## Manual Reset Data Pasien

Untuk menghapus data pasien secara manual tanpa auto-reset:

1. Import file `/reset_patient_data.sql` ke phpMyAdmin atau MySQL client
2. Atau jalankan perintah:
   \`\`\`bash
   mysql -u root -p db_antrian_rs < reset_patient_data.sql
   \`\`\`

## Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Petugas Loket | loket1 | loket123 |
| Dokter | dokter1 | dokter123 |
| Petugas Resep | resep1 | resep123 |

## Struktur Folder

\`\`\`
project-root/
├── admin/
│   ├── laporan_pasien.php
│   ├── laporan_pemeriksaan.php
│   ├── laporan_resep.php
│   └── laporan_petugas.php
├── api/
│   ├── auto_reset_daily.php
│   └── update_status.php
├── loket/
│   ├── pendaftaran.php
│   ├── panggil_pasien.php
│   └── riwayat.php
├── dokter/
│   ├── pasien_menunggu.php
│   ├── pemeriksaan.php
│   └── riwayat_pemeriksaan.php
├── resep/
│   ├── resep_menunggu.php
│   ├── berikan_resep.php
│   └── riwayat_resep.php
├── includes/
│   └── antrian_helper.php
├── logs/
│   └── reset_log.txt (auto-created)
├── config.php
├── login.php
├── dashboard.php
├── logout.php
├── database.sql
├── reset_patient_data.sql
└── README_SETUP.md
\`\`\`

## Color Scheme (Modern Medical)

- **Primary Blue**: #0066cc
- **Dark Blue**: #004d99
- **Neutral Light**: #f0f4f8
- **White**: #ffffff
- **Success Green**: #00aa66

## Troubleshooting

### CRON tidak jalan
- Pastikan path ke PHP benar
- Cek permissions folder
- Lihat log cron: `grep CRON /var/log/syslog`

### Error "Connection failed"
- Verifikasi database host, user, password di `config.php`
- Pastikan database server running

### Data tidak reset
- Check `logs/reset_log.txt`
- Verifikasi CRON/Task Scheduler settings
- Run manual command untuk test

### Tampilan tidak benar
- Clear browser cache (Ctrl+F5 atau Cmd+Shift+R)
- Pastikan menggunakan browser terbaru
- Check console browser untuk error JavaScript

## Support

Untuk pertanyaan atau masalah, silakan cek log files di folder `logs/`
