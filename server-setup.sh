#!/bin/bash

# Laravel Server Setup Script for Ubuntu
# Run this on your VPS as root: sudo bash server-setup.sh

set -e

echo "🚀 Laravel Server Setup Script"
echo "=============================="
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then
    echo "❌ Please run as root (use: sudo bash server-setup.sh)"
    exit 1
fi

# Update system packages
echo "📦 Updating system packages..."
apt update && apt upgrade -y

# Install basic utilities
echo "🔧 Installing basic utilities..."
apt install -y software-properties-common curl git unzip

# Add PHP repository
echo "📦 Adding PHP repository..."
add-apt-repository -y ppa:ondrej/php
apt update

# Install PHP 8.2 and required extensions
echo "🐘 Installing PHP 8.2 and extensions..."
apt install -y php8.2-fpm php8.2-cli php8.2-common \
    php8.2-mysql php8.2-zip php8.2-gd php8.2-mbstring \
    php8.2-curl php8.2-xml php8.2-bcmath php8.2-intl \
    php8.2-redis php8.2-opcache

# Install Nginx
echo "🌐 Installing Nginx..."
apt install -y nginx

# Install MySQL
echo "🗄️  Installing MySQL..."
apt install -y mysql-server

# Install Composer
echo "🎼 Installing Composer..."
cd /tmp
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php --install-dir=/usr/local/bin --filename=composer
php -r "unlink('composer-setup.php');"

# Install Node.js and npm (version 20.x)
echo "📦 Installing Node.js and npm..."
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt install -y nodejs

# Install Supervisor (for queue workers)
echo "👷 Installing Supervisor..."
apt install -y supervisor

# Configure PHP
echo "⚙️  Configuring PHP..."
sed -i "s/upload_max_filesize = .*/upload_max_filesize = 100M/" /etc/php/8.2/fpm/php.ini
sed -i "s/post_max_size = .*/post_max_size = 100M/" /etc/php/8.2/fpm/php.ini
sed -i "s/memory_limit = .*/memory_limit = 512M/" /etc/php/8.2/fpm/php.ini

# Enable and start services
echo "🔄 Enabling and starting services..."
systemctl enable php8.2-fpm
systemctl start php8.2-fpm
systemctl enable nginx
systemctl start nginx
systemctl enable mysql
systemctl start mysql
systemctl enable supervisor
systemctl start supervisor

# Configure firewall
echo "🔥 Configuring firewall..."
ufw allow 'Nginx Full'
ufw allow OpenSSH
ufw --force enable

# Create web directory
echo "📁 Creating web directory..."
mkdir -p /var/www/infraloop
chown -R www-data:www-data /var/www/infraloop
chmod -R 755 /var/www

# Setup MySQL database
echo "🗄️  Setting up MySQL database..."
mysql -e "CREATE DATABASE IF NOT EXISTS infraloop;"
mysql -e "CREATE USER IF NOT EXISTS 'infraloop_user'@'localhost' IDENTIFIED BY 'InfraLoop@2026#Secure';"
mysql -e "GRANT ALL PRIVILEGES ON infraloop.* TO 'infraloop_user'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

echo ""
echo "✅ Server setup completed!"
echo ""
echo "📋 Database credentials created:"
echo "   Database: infraloop"
echo "   Username: infraloop_user"
echo "   Password: InfraLoop@2026#Secure"
echo ""
echo "⚠️  IMPORTANT: Change the database password after deployment!"
echo ""
echo "🎉 Ready for application deployment!"