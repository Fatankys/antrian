#!/bin/bash

# Security hardening script untuk VPS

echo "================================"
echo "Security Hardening"
echo "================================"

# Update system
echo "[*] Updating system..."
sudo apt-get update && sudo apt-get upgrade -y

# Configure UFW firewall
echo "[*] Configuring UFW firewall..."
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable

# Disable unnecessary services
echo "[*] Disabling unnecessary services..."
sudo systemctl disable avahi-daemon || true
sudo systemctl stop avahi-daemon || true

# SSH hardening
echo "[*] Hardening SSH..."
sudo sed -i 's/#PermitRootLogin yes/PermitRootLogin no/' /etc/ssh/sshd_config
sudo sed -i 's/#PasswordAuthentication yes/PasswordAuthentication no/' /etc/ssh/sshd_config
sudo sed -i 's/X11Forwarding yes/X11Forwarding no/' /etc/ssh/sshd_config
sudo systemctl restart ssh

echo "[*] Setting up automatic updates..."
sudo apt-get install -y unattended-upgrades apt-listchanges
sudo dpkg-reconfigure -plow unattended-upgrades

# Configure sysctl for security
echo "[*] Configuring kernel parameters..."
sudo tee -a /etc/sysctl.conf > /dev/null <<EOF

# IP forwarding
net.ipv4.ip_forward = 0

# Syn flood protection
net.ipv4.tcp_syncookies = 1
net.ipv4.tcp_max_syn_backlog = 2048
net.ipv4.tcp_synack_retries = 2
net.ipv4.tcp_syn_retries = 5

# Ignore ICMP ping requests (optional)
net.ipv4.icmp_echo_ignore_all = 0

# Ignore bogus error responses
net.ipv4.icmp_ignore_bogus_error_responses = 1

# Enable source packet routing filter
net.ipv4.conf.all.rp_filter = 1
net.ipv4.conf.default.rp_filter = 1

# Log Martians
net.ipv4.conf.all.log_martians = 1
net.ipv4.conf.default.log_martians = 1

# Increase the tcp-time-wait buckets pool size
net.ipv4.tcp_max_tw_buckets = 1440000
net.core.somaxconn = 1024
EOF

sudo sysctl -p

# File permission hardening
echo "[*] Hardening file permissions..."
sudo chmod 644 /etc/passwd
sudo chmod 644 /etc/group
sudo chmod 000 /etc/shadow
sudo chmod 000 /etc/gshadow

# Disable USB storage
echo "[*] Disabling USB storage..."
sudo echo "install usb-storage /bin/true" | sudo tee -a /etc/modprobe.d/disable-usb-storage.conf

# Install ClamAV (antivirus)
echo "[*] Installing ClamAV..."
sudo apt-get install -y clamav clamav-daemon

sudo systemctl enable clamav-daemon
sudo systemctl start clamav-daemon

# Setup daily virus scan
echo "[*] Setting up daily antivirus scan..."
sudo tee /etc/cron.daily/clamav-scan > /dev/null <<EOF
#!/bin/bash
/usr/bin/clamscan -r --max-filesize=25M --log=/var/log/clamav/scan.log /var/www/html
EOF

sudo chmod +x /etc/cron.daily/clamav-scan

# Docker security settings
echo "[*] Configuring Docker security..."
sudo tee /etc/docker/daemon.json > /dev/null <<EOF
{
  "log-driver": "json-file",
  "log-opts": {
    "max-size": "10m",
    "max-file": "3"
  },
  "default-runtime": "runc",
  "icc": false,
  "userns-remap": "default",
  "userland-proxy": false
}
EOF

sudo systemctl restart docker

echo "================================"
echo "Security Hardening Complete!"
echo "================================"
