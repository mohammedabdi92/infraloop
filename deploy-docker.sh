#!/bin/bash

# Docker Laravel Run Script
# Run this script in your application directory on the server

set -e

echo "🐋 Starting Laravel Application with Docker"
echo "==========================================="
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "⚠️  Docker is not installed. Installing Docker..."

    # Update package index
    apt-get update

    # Install prerequisites
    apt-get install -y ca-certificates curl gnupg lsb-release

    # Add Docker's official GPG key
    mkdir -p /etc/apt/keyrings
    curl -fsSL https://download.docker.com/linux/ubuntu/gpg | gpg --dearmor -o /etc/apt/keyrings/docker.gpg

    # Set up the repository
    echo \
      "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
      $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null

    # Install Docker
    apt-get update
    apt-get install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin

    echo "✅ Docker installed successfully!"
fi

# Check if Docker Compose is installed
if ! command -v docker compose &> /dev/null; then
    echo "❌ Docker Compose is not installed!"
    exit 1
fi

# Create .env file if it doesn't exist
if [ ! -f ".env" ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env

    # Update environment variables for Docker
    sed -i "s/APP_ENV=.*/APP_ENV=production/" .env
    sed -i "s/APP_DEBUG=.*/APP_DEBUG=false/" .env
    sed -i "s/DB_CONNECTION=.*/DB_CONNECTION=mysql/" .env
    sed -i "s/DB_HOST=.*/DB_HOST=mysql/" .env
    sed -i "s/DB_PORT=.*/DB_PORT=3306/" .env
    sed -i "s/DB_DATABASE=.*/DB_DATABASE=infraloop/" .env
    sed -i "s/DB_USERNAME=.*/DB_USERNAME=infraloop_user/" .env
    sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=InfraLoop@2026#Secure/" .env
    sed -i "s/CACHE_DRIVER=.*/CACHE_DRIVER=redis/" .env
    sed -i "s/QUEUE_CONNECTION=.*/QUEUE_CONNECTION=redis/" .env
    sed -i "s/REDIS_HOST=.*/REDIS_HOST=redis/" .env
fi

# Stop existing containers
echo "🛑 Stopping existing containers..."
docker compose down || true

# Build and start containers
echo "🏗️  Building and starting Docker containers..."
docker compose up -d --build

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL to be ready..."
sleep 15

# Run Laravel setup commands
echo "🔧 Running Laravel setup..."
docker compose exec -T app php artisan key:generate --force
docker compose exec -T app php artisan migrate --force
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache
docker compose exec -T app php artisan optimize

# Set proper permissions
echo "🔐 Setting proper permissions..."
docker compose exec -T app chown -R www-data:www-data /var/www/html/storage
docker compose exec -T app chown -R www-data:www-data /var/www/html/bootstrap/cache
docker compose exec -T app chmod -R 775 /var/www/html/storage
docker compose exec -T app chmod -R 775 /var/www/html/bootstrap/cache

echo ""
echo "✅ Application started successfully!"
echo ""
echo "🌐 Your application is now running at:"
echo "   http://172.110.221.8"
echo ""
echo "📋 Useful commands:"
echo "   View logs:     docker compose logs -f"
echo "   Restart:       docker compose restart"
echo "   Stop:          docker compose down"
echo "   Shell access:  docker compose exec app bash"
echo ""
