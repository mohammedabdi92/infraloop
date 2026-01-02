#!/bin/bash

# Laravel Deployment Script
# Run this on your VPS server after setup is complete

set -e

echo "🚀 Deploying Laravel Application"
echo "================================"
echo ""

# Configuration
APP_DIR="/var/www/infraloop"
GITHUB_REPO="https://github.com/YOUR_USERNAME/infraloop.git"  # UPDATE THIS!

# Check if running as root
if [ "$EUID" -ne 0 ]; then
    echo "❌ Please run as root (use: sudo bash deploy-to-server.sh)"
    exit 1
fi

# Clone or update repository
if [ -d "$APP_DIR/.git" ]; then
    echo "📥 Pulling latest changes..."
    cd $APP_DIR
    git pull origin master
else
    echo "📥 Cloning repository..."
    git clone $GITHUB_REPO $APP_DIR
    cd $APP_DIR
fi

# Copy environment file if it doesn't exist
if [ ! -f "$APP_DIR/.env" ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env

    # Update database credentials in .env
    sed -i "s/DB_DATABASE=.*/DB_DATABASE=infraloop/" .env
    sed -i "s/DB_USERNAME=.*/DB_USERNAME=infraloop_user/" .env
    sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=InfraLoop@2026#Secure/" .env
    sed -i "s/APP_ENV=.*/APP_ENV=production/" .env
    sed -i "s/APP_DEBUG=.*/APP_DEBUG=false/" .env
fi

# Install Composer dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# Generate application key if not set
echo "🔑 Generating application key..."
php artisan key:generate --force

# Install NPM dependencies and build assets
echo "🎨 Building frontend assets..."
npm install
npm run build

# Run database migrations
echo "🗄️  Running database migrations..."
php artisan migrate --force

# Clear and optimize caches
echo "⚡ Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Set proper permissions
echo "🔐 Setting proper permissions..."
chown -R www-data:www-data $APP_DIR
chmod -R 755 $APP_DIR
chmod -R 775 $APP_DIR/storage
chmod -R 775 $APP_DIR/bootstrap/cache

# Setup Nginx configuration
echo "🌐 Setting up Nginx configuration..."
cp $APP_DIR/nginx-config.conf /etc/nginx/sites-available/infraloop
ln -sf /etc/nginx/sites-available/infraloop /etc/nginx/sites-enabled/infraloop

# Remove default Nginx site
rm -f /etc/nginx/sites-enabled/default

# Test Nginx configuration
echo "🧪 Testing Nginx configuration..."
nginx -t

# Restart services
echo "🔄 Restarting services..."
systemctl restart php8.2-fpm
systemctl restart nginx

echo ""
echo "✅ Deployment completed successfully!"
echo ""
echo "🌐 Your application should now be accessible at:"
echo "   http://172.110.221.8"
echo ""
echo "📋 Next steps:"
echo "   1. Update .env file with your actual settings"
echo "   2. Set up SSL certificate (Let's Encrypt)"
echo "   3. Configure your domain DNS if you have one"
echo ""