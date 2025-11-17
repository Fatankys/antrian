# Panduan Setup Git & Push ke GitHub

## Solusi Error yang Anda Hadapi

### Error 1: "pathspec 'README.md' did not match any files"

**Penyebab:** File README.md belum ada

**Solusi:** File README.md sudah kami buat di project ini.

---

### Error 2: "Author identity unknown"

**Penyebab:** Git belum tahu email dan nama user Anda

**Solusi:** Jalankan command di PowerShell:

\`\`\`powershell
git config --global user.email "your-email@gmail.com"
git config --global user.name "Your Full Name"
\`\`\`

**Contoh:**
\`\`\`powershell
git config --global user.email "budi@gmail.com"
git config --global user.name "Budi Santoso"
\`\`\`

---

## Step-by-Step Git Setup untuk Windows

### Step 1: Konfigurasi Git Global

Buka PowerShell/Command Prompt dan jalankan:

\`\`\`powershell
git config --global user.email "your-email@gmail.com"
git config --global user.name "Your Full Name"
\`\`\`

Verifikasi konfigurasi:
\`\`\`powershell
git config --global user.email
git config --global user.name
\`\`\`

### Step 2: Initialize Git Repository (Jika Belum)

\`\`\`powershell
cd C:\xampp\htdocs\antrianrumahsakit
git init
\`\`\`

Output: `Initialized empty Git repository in C:/xampp/htdocs/antrianrumahsakit/.git/`

### Step 3: Add Files ke Git

\`\`\`powershell
git add .
\`\`\`

Cek status:
\`\`\`powershell
git status
\`\`\`

### Step 4: Buat Commit Pertama

\`\`\`powershell
git commit -m "first commit: antrian rumah sakit application"
\`\`\`

### Step 5: Buat Repository di GitHub

1. Buka https://github.com/new
2. Repository name: `antrianrumahsakit`
3. Description: `Sistem Antrian Rumah Sakit - Aplikasi PHP`
4. Pilih "Public"
5. JANGAN centang "Add a README file" (sudah ada)
6. Klik "Create repository"

### Step 6: Hubungkan Local ke GitHub

Setelah membuat repository, akan melihat petunjuk. Jalankan di PowerShell:

\`\`\`powershell
git remote add origin https://github.com/USERNAME/antrianrumahsakit.git
git branch -M main
git push -u origin main
\`\`\`

**Ganti USERNAME dengan username GitHub Anda**

### Step 7: Masukkan Credentials GitHub

Pilih salah satu cara:

#### Cara 1: Personal Access Token (Recommended)

1. GitHub Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Generate new token
3. Scope: repo (Full control of private repositories)
4. Copy token
5. Saat git minta password, paste token tersebut

#### Cara 2: GitHub CLI (Lebih Mudah)

\`\`\`powershell
# Install GitHub CLI dari https://cli.github.com/
winget install GitHub.cli

# Login
gh auth login

# Setelah itu, git push otomatis terautentikasi
git push -u origin main
\`\`\`

---

## Automated Scripts

Saya sudah buat 2 script untuk memudahkan:

### Windows Users:

**1. Setup Git sekali saja:**
\`\`\`powershell
.\git-setup.bat
\`\`\`

**2. Push ke GitHub:**
\`\`\`powershell
.\github-push.bat
\`\`\`

### Linux/Mac Users:

**1. Setup Git sekali saja:**
\`\`\`bash
chmod +x git-setup.sh
./git-setup.sh
\`\`\`

**2. Push ke GitHub:**
\`\`\`bash
chmod +x github-push.sh
./github-push.sh
\`\`\`

---

## Verifikasi Successful Push

1. Buka browser: https://github.com/USERNAME/antrianrumahsakit
2. Lihat semua file sudah ada
3. Bisa mulai development dan push selanjutnya

---

## Commands Git Harian

### Melihat status perubahan
\`\`\`powershell
git status
\`\`\`

### Lihat history commit
\`\`\`powershell
git log --oneline
\`\`\`

### Setelah update file, push ke GitHub
\`\`\`powershell
git add .
git commit -m "Deskripsi perubahan"
git push
\`\`\`

### Update local dari GitHub (jika ada update di server)
\`\`\`powershell
git pull origin main
\`\`\`

### Membuat branch baru
\`\`\`powershell
git checkout -b feature/nama-fitur
\`\`\`

### Merge branch ke main
\`\`\`powershell
git checkout main
git merge feature/nama-fitur
git push origin main
\`\`\`

---

## Troubleshooting

### Error: "fatal: 'origin' does not appear to be a 'git' repository"

**Solusi:**
\`\`\`powershell
git remote -v  # Lihat remote saat ini
git remote add origin https://github.com/USERNAME/antrianrumahsakit.git
\`\`\`

### Error: "fatal: You are not currently on a branch"

**Solusi:**
\`\`\`powershell
git checkout -b main
git push -u origin main
\`\`\`

### Error: "failed to push some refs"

**Solusi:**
\`\`\`powershell
git pull origin main --allow-unrelated-histories
git push -u origin main
\`\`\`

### Error: "authentication failed"

**Solusi:**
\`\`\`powershell
# Windows: Buka Credential Manager
# Control Panel → User Accounts → Credential Manager → Windows Credentials
# Hapus git credentials lama, login ulang

# Atau gunakan GitHub CLI
gh auth login
\`\`\`

---

## Next Steps

Setelah berhasil push ke GitHub:

1. ✅ **Development:** Lanjut develop fitur di branch
2. ✅ **Testing:** Test di XAMPP localhost
3. ✅ **Push:** Push ke GitHub regularly
4. ✅ **Production:** Deploy ke VPS Biznet (lihat BIZNET_VPS_SETUP_ID.md)
5. ✅ **Monitoring:** Setup monitoring dengan Wireshark (lihat VPS_CASE_STUDY.md)
