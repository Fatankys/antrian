#!/bin/bash

# Setup Wireshark dan monitoring tools di VPS

echo "================================"
echo "Setup Monitoring Tools"
echo "================================"

# Update system
echo "[*] Updating system packages..."
sudo apt-get update
sudo apt-get upgrade -y

# Install Wireshark dan TShark
echo "[*] Installing Wireshark..."
sudo apt-get install -y wireshark wireshark-qt tshark

# Configure untuk non-root user
echo "[*] Configuring Wireshark untuk non-root users..."
sudo usermod -aG wireshark $USER
sudo setcap cap_net_raw,cap_net_admin=eip /usr/bin/dumpcap
sudo setcap cap_net_raw,cap_net_admin=eip /usr/sbin/dumpcap

# Install Prometheus (metrics collection)
echo "[*] Installing Prometheus..."
sudo apt-get install -y prometheus

# Create Prometheus config
sudo tee /etc/prometheus/prometheus.yml > /dev/null <<EOF
global:
  scrape_interval: 15s
  evaluation_interval: 15s

scrape_configs:
  - job_name: 'prometheus'
    static_configs:
      - targets: ['localhost:9090']
  
  - job_name: 'node'
    static_configs:
      - targets: ['localhost:9100']
  
  - job_name: 'docker'
    static_configs:
      - targets: ['localhost:9323']
  
  - job_name: 'mysql'
    static_configs:
      - targets: ['localhost:9104']
  
  - job_name: 'nginx'
    static_configs:
      - targets: ['localhost:9113']
EOF

# Install Node Exporter (system metrics)
echo "[*] Installing Node Exporter..."
NODE_VERSION="1.6.1"
wget https://github.com/prometheus/node_exporter/releases/download/v${NODE_VERSION}/node_exporter-${NODE_VERSION}.linux-amd64.tar.gz
tar xvfz node_exporter-${NODE_VERSION}.linux-amd64.tar.gz
sudo mv node_exporter-${NODE_VERSION}.linux-amd64/node_exporter /usr/local/bin/
sudo useradd --no-create-home --shell /bin/false node_exporter || true

sudo tee /etc/systemd/system/node_exporter.service > /dev/null <<EOF
[Unit]
Description=Node Exporter
After=network.target

[Service]
User=node_exporter
Group=node_exporter
Type=simple
ExecStart=/usr/local/bin/node_exporter

[Install]
WantedBy=multi-user.target
EOF

sudo systemctl daemon-reload
sudo systemctl enable node_exporter
sudo systemctl start node_exporter

# Install Grafana (visualization)
echo "[*] Installing Grafana..."
sudo apt-get install -y software-properties-common
sudo add-apt-repository "deb https://packages.grafana.com/oss/deb stable main"
wget -q -O - https://packages.grafana.com/gpg.key | sudo apt-key add -
sudo apt-get update
sudo apt-get install -y grafana-server

sudo systemctl enable grafana-server
sudo systemctl start grafana-server

# Install Netdata (real-time monitoring)
echo "[*] Installing Netdata..."
curl https://get.netdata.cloud/kickstart.sh > /tmp/netdata-kickstart.sh
sh /tmp/netdata-kickstart.sh --stable-channel --disable-telemetry

# Install Fail2ban (security)
echo "[*] Installing Fail2ban..."
sudo apt-get install -y fail2ban

# Configure Fail2ban
sudo tee /etc/fail2ban/jail.local > /dev/null <<EOF
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 5

[sshd]
enabled = true
port = ssh
logpath = /var/log/auth.log

[nginx-http-auth]
enabled = true
port = http,https
logpath = /var/log/nginx/error.log

[nginx-noscript]
enabled = true
port = http,https
logpath = /var/log/nginx/access.log

[nginx-badbots]
enabled = true
port = http,https
logpath = /var/log/nginx/access.log
EOF

sudo systemctl enable fail2ban
sudo systemctl restart fail2ban

# Install auditd (audit logging)
echo "[*] Installing auditd..."
sudo apt-get install -y auditd audispd-plugins

# Configure audit rules
sudo tee /etc/audit/rules.d/audit.rules > /dev/null <<EOF
# Remove any existing rules
-D

# Buffer Size
-b 2048

# Failure handling
-f 2

# Monitor system calls for suspicious activity
-a always,exit -F arch=b64 -S adjtimex -S settimeofday -k time-change
-a always,exit -F arch=b32 -S adjtimex -S settimeofday -S stime -k time-change
-a always,exit -F arch=b64 -S clock_settime -k time-change
-a always,exit -F arch=b32 -S clock_settime -k time-change

# Monitor user/group changes
-w /etc/group -p wa -k identity
-w /etc/passwd -p wa -k identity
-w /etc/gshadow -p wa -k identity
-w /etc/shadow -p wa -k identity
-w /etc/security/opasswd -p wa -k identity

# Monitor database directory
-w /var/lib/mysql/ -p wa -k mysql_changes

# Make config immutable
-e 2
EOF

sudo systemctl enable auditd
sudo systemctl restart auditd

# Setup log aggregation
echo "[*] Setting up centralized logging..."
sudo apt-get install -y rsyslog

# Create rsyslog config untuk hospital app
sudo tee /etc/rsyslog.d/40-hospital-app.conf > /dev/null <<EOF
# Hospital App Logging
:programname, isequal, "php" /var/log/hospital/php.log
:programname, isequal, "nginx" /var/log/hospital/nginx.log
:programname, isequal, "mysql" /var/log/hospital/mysql.log
& stop
EOF

sudo mkdir -p /var/log/hospital
sudo chown syslog:adm /var/log/hospital
sudo systemctl restart rsyslog

echo "================================"
echo "Monitoring Setup Complete!"
echo "================================"
echo ""
echo "Access points:"
echo "- Prometheus: http://localhost:9090"
echo "- Grafana: http://localhost:3000 (admin/admin)"
echo "- Netdata: http://localhost:19999"
echo "- Wireshark GUI: $USER@your-vps-ip"
echo ""
echo "Wireshark commands:"
echo "  tshark -i eth0                    # Live capture"
echo "  tshark -i eth0 -w capture.pcap    # Save to file"
echo "  sudo wireshark &                  # GUI (if X11 available)"
