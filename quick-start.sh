#!/bin/bash

# Quick start script untuk deployment

echo "=================================================="
echo "Hospital Queue System - Quick Start"
echo "=================================================="
echo ""

# Check prerequisites
echo "[*] Checking prerequisites..."

if ! command -v docker &> /dev/null; then
    echo "[-] Docker not found! Please install Docker first."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "[-] Docker Compose not found! Please install Docker Compose first."
    exit 1
fi

echo "[+] Docker OK"
echo "[+] Docker Compose OK"
echo ""

# Check environment file
echo "[*] Checking environment configuration..."

if [ ! -f ".env" ]; then
    echo "[-] .env file not found!"
    echo "[*] Creating .env from template..."
    cp .env.example .env
    echo "[!] Please edit .env file with your configuration"
    echo "[!] Then run this script again"
    exit 1
fi

echo "[+] .env file found"
echo ""

echo "[*] Building Docker images..."
docker-compose build

if [ $? -ne 0 ]; then
    echo "[-] Build failed!"
    exit 1
fi

echo "[+] Build successful"
echo ""

# Start services
echo "[*] Starting services..."
docker-compose up -d

if [ $? -ne 0 ]; then
    echo "[-] Failed to start services!"
    exit 1
fi

echo "[+] Services started"
echo ""

# Wait for MySQL to be ready
echo "[*] Waiting for database to be ready..."
for i in {1..30}; do
    if docker-compose exec -T mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "SELECT 1" > /dev/null 2>&1; then
        echo "[+] Database ready"
        break
    fi
    echo -n "."
    sleep 2
done

echo ""

# Verify services
echo "[*] Verifying services..."
docker-compose ps

echo ""
echo "=================================================="
echo "Setup Complete!"
echo "=================================================="
echo ""
echo "Access your application:"
echo "  Frontend: http://localhost"
echo "  PHPMyAdmin: http://localhost:8080"
echo "  Monitoring: http://localhost:3000 (Grafana)"
echo ""
echo "Default credentials:"
echo "  Username: admin"
echo "  Password: admin123"
echo ""
echo "Next steps:"
echo "  1. View logs: docker-compose logs -f"
echo "  2. Access containers: docker-compose exec <service> bash"
echo "  3. Stop services: docker-compose down"
echo ""
