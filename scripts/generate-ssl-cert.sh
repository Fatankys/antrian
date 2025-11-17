#!/bin/bash

# Script untuk generate SSL certificate menggunakan Let's Encrypt

echo "Generate SSL Certificate untuk Hospital Queue System"

# Variables
DOMAIN="${1:-yourdomain.com}"
EMAIL="${2:-admin@yourdomain.com}"
SSL_DIR="./nginx/ssl"

# Create SSL directory
mkdir -p $SSL_DIR

# Check if domain provided
if [ -z "$DOMAIN" ]; then
    echo "Usage: ./scripts/generate-ssl-cert.sh yourdomain.com admin@yourdomain.com"
    exit 1
fi

echo "Domain: $DOMAIN"
echo "Email: $EMAIL"
echo "SSL Directory: $SSL_DIR"

# Install certbot jika belum ada
if ! command -v certbot &> /dev/null; then
    echo "Installing certbot..."
    sudo apt-get update
    sudo apt-get install -y certbot python3-certbot-nginx
fi

echo "Generating SSL certificate..."
sudo certbot certonly \
    --standalone \
    --agree-tos \
    --no-eff-email \
    --email "$EMAIL" \
    -d "$DOMAIN" \
    -d "www.$DOMAIN"

# Copy certificates ke SSL directory
sudo cp /etc/letsencrypt/live/$DOMAIN/fullchain.pem $SSL_DIR/cert.pem
sudo cp /etc/letsencrypt/live/$DOMAIN/privkey.pem $SSL_DIR/key.pem
sudo cp /etc/letsencrypt/live/$DOMAIN/chain.pem $SSL_DIR/chain.pem

# Set permissions
sudo chown $USER:$USER $SSL_DIR/*
chmod 600 $SSL_DIR/key.pem
chmod 644 $SSL_DIR/cert.pem

echo "SSL certificate generated successfully!"
echo "Certificates location: $SSL_DIR"

# Create renewal script
echo "Creating auto-renewal script..."
cat > ./scripts/renew-ssl-cert.sh << 'EOF'
#!/bin/bash
certbot renew --quiet
if [ $? -eq 0 ]; then
    # Copy renewed certificates
    cp /etc/letsencrypt/live/*/fullchain.pem ./nginx/ssl/cert.pem
    cp /etc/letsencrypt/live/*/privkey.pem ./nginx/ssl/key.pem
    cp /etc/letsencrypt/live/*/chain.pem ./nginx/ssl/chain.pem
    
    # Reload Nginx
    docker exec antrian-nginx nginx -s reload
    echo "SSL certificate renewed and Nginx reloaded"
fi
EOF

chmod +x ./scripts/renew-ssl-cert.sh
echo "Auto-renewal script created at ./scripts/renew-ssl-cert.sh"
