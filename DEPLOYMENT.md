# Deployment Guide

## Issues Fixed

### 1. Storage/Logs Permission Error
**Problem**: `Permission denied` on `/var/www/storage/logs/laravel.log`

**Solution**: Updated Dockerfile to:
- Ensure storage/logs directory exists before setting permissions
- Use `mkdir -p` to create directories recursively
- Set proper permissions (775) and ownership (www-data)

### 2. Database Connection Error
**Problem**: `php_network_getaddresses: getaddrinfo for your_mysql_host failed`

**Solution**: 
- Changed to use environment variables for database configuration
- Database credentials are now passed at runtime via environment variables

## Deployment on Render.com

### Step 1: Set Environment Variables
In your Render service, add the following environment variables:

```
APP_URL=https://your-app.onrender.com
APP_KEY=base64:9cJ2Wkc7ztk5U75tD42IsYU0oYijwQi3ouhcvgxoLT0=
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=your-mysql-host
DB_PORT=3306
DB_DATABASE=CreatorBridge
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 2: Render Database Setup
- If using Render MySQL: Connect a Render PostgreSQL/MySQL service
- If using external DB: Get the connection string from your database provider

### Common Issues & Solutions

#### Storage Directory Permissions
The Dockerfile now automatically:
1. Creates `/var/www/storage` directory
2. Creates `/var/www/storage/logs` directory
3. Sets permissions to 775
4. Sets ownership to www-data

#### Log File Not Found
After deployment, run:
```bash
php artisan storage:link
php artisan config:cache
```

#### Database Connection Issues
Verify:
1. DB_HOST is correct (not localhost/127.0.0.1)
2. DB credentials match your database service
3. Database and user exist
4. Firewall rules allow connection from Render IP

## Local Development
For local development:
```bash
cp .env.example .env
# Update .env with your local database settings
php artisan migrate
php artisan serve
```

## Production Checklist
- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] Valid APP_KEY set
- [ ] Database credentials configured
- [ ] APP_URL set to production domain
- [ ] MAIL configuration updated
- [ ] Session/Cache drivers configured
