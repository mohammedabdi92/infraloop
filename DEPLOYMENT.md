# Docker Deployment Guide for InfraLoop

This guide will help you deploy your Laravel application to your VPS using Docker.

## Prerequisites

- VPS with Ubuntu (you have this)
- SSH access to your server
- GitHub repository with your code

## Step 1: Push Code to GitHub

First, commit and push all your code to GitHub:

```bash
git add .
git commit -m "Initial commit - ready for deployment"
git push origin master
```

## Step 2: Update Deployment Script

Before deploying, update the GitHub repository URL in `deploy-docker.sh`:

1. Open `deploy-docker.sh`
2. Find this line: `GITHUB_REPO="https://github.com/YOUR_USERNAME/infraloop.git"`
3. Replace `YOUR_USERNAME` with your actual GitHub username

## Step 3: Upload Deployment Script to Server

Upload the `deploy-docker.sh` script to your server:

```bash
scp deploy-docker.sh root@172.110.221.8:/root/
```

## Step 4: Run Deployment on Server

SSH into your server and run the deployment script:

```bash
# SSH into your server
ssh root@172.110.221.8

# Make the script executable
chmod +x /root/deploy-docker.sh

# Run the deployment script
bash /root/deploy-docker.sh
```

The script will:
- ✅ Install Docker and Docker Compose
- ✅ Clone your repository
- ✅ Build Docker containers
- ✅ Set up the database
- ✅ Run migrations
- ✅ Configure everything automatically

## Step 5: Access Your Application

Once deployment is complete, visit:
- **http://172.110.221.8**

Your Laravel application should be running!

## Useful Docker Commands

### View Application Logs
```bash
cd /var/www/infraloop
docker compose logs -f
```

### Restart Application
```bash
cd /var/www/infraloop
docker compose restart
```

### Stop Application
```bash
cd /var/www/infraloop
docker compose down
```

### Access Application Shell
```bash
cd /var/www/infraloop
docker compose exec app bash
```

### Run Artisan Commands
```bash
cd /var/www/infraloop
docker compose exec app php artisan <command>
```

### View Running Containers
```bash
docker ps
```

## Updating Your Application

When you make changes and want to deploy updates:

1. Push changes to GitHub:
```bash
git add .
git commit -m "Your changes"
git push origin master
```

2. On the server, run:
```bash
cd /var/www/infraloop
git pull origin master
docker compose down
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

## Security Notes

### After Deployment, You Should:

1. **Change database passwords** in both `.env` and `docker-compose.yml`
2. **Set up SSL/HTTPS** using Let's Encrypt
3. **Configure firewall** to only allow ports 80, 443, and SSH
4. **Disable root login** and use SSH keys
5. **Set APP_DEBUG=false** in production

### Set Up Firewall
```bash
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 22/tcp
ufw enable
```

## Troubleshooting

### Application Not Accessible
```bash
# Check if containers are running
docker ps

# Check logs
cd /var/www/infraloop
docker compose logs -f
```

### Database Connection Issues
```bash
# Restart database container
cd /var/www/infraloop
docker compose restart mysql

# Check database logs
docker compose logs mysql
```

### Permission Issues
```bash
cd /var/www/infraloop
docker compose exec app chown -R www-data:www-data /var/www/html/storage
docker compose exec app chmod -R 775 /var/www/html/storage
```

## Support

If you encounter any issues, check:
1. Docker logs: `docker compose logs -f`
2. Laravel logs: `storage/logs/laravel.log`
3. Nginx logs: `docker compose logs app`

---

**Your application is now deployed and running with Docker! 🎉**
