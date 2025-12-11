# Deployment Guide - Sci-Bono Training Management System

## Table of Contents

1. [Overview](#overview)
2. [Server Requirements](#server-requirements)
3. [Pre-Deployment Checklist](#pre-deployment-checklist)
4. [Installation Steps](#installation-steps)
5. [Configuration](#configuration)
6. [Database Setup](#database-setup)
7. [Security Hardening](#security-hardening)
8. [Performance Optimization](#performance-optimization)
9. [Backup and Recovery](#backup-and-recovery)
10. [Monitoring and Maintenance](#monitoring-and-maintenance)
11. [Troubleshooting](#troubleshooting)
12. [Post-Deployment Checklist](#post-deployment-checklist)

---

## Overview

This guide provides step-by-step instructions for deploying the Sci-Bono Training Management System to a production environment using a traditional LAMP stack.

**Target Environment:** Apache/Nginx on Ubuntu 20.04+ or CentOS 8+

**Deployment Time:** ~2-4 hours (experienced administrator)

---

## Server Requirements

### Minimum Hardware Requirements

- **CPU:** 2 cores (4 cores recommended)
- **RAM:** 4GB (8GB recommended for 100+ concurrent users)
- **Storage:** 40GB SSD (100GB+ for media files and growth)
- **Network:** 100 Mbps uplink

### Software Requirements

| Component | Minimum Version | Recommended |
|-----------|----------------|-------------|
| **OS** | Ubuntu 20.04 / CentOS 8 | Ubuntu 22.04 LTS |
| **PHP** | 8.0 | 8.2 |
| **MySQL/MariaDB** | MySQL 8.0 / MariaDB 10.5 | MySQL 8.0 |
| **Web Server** | Apache 2.4 / Nginx 1.18 | Apache 2.4 |
| **Composer** | 2.0+ | Latest |

### PHP Extensions Required

```bash
php-cli
php-fpm
php-mysql
php-mbstring
php-xml
php-curl
php-zip
php-gd
php-intl
php-bcmath
php-json
```

---

## Pre-Deployment Checklist

Before beginning deployment, ensure you have:

- [ ] Root or sudo access to the server
- [ ] Domain name configured (DNS A record pointing to server IP)
- [ ] SSL certificate (Let's Encrypt or commercial)
- [ ] SMTP credentials for email notifications
- [ ] Database credentials planned (username, password, database name)
- [ ] Backup of any existing data
- [ ] Firewall rules planned
- [ ] Server timezone set to Africa/Johannesburg

---

## Installation Steps

### Step 1: Update System Packages

```bash
# Ubuntu/Debian
sudo apt update && sudo apt upgrade -y

# CentOS/RHEL
sudo yum update -y
```

### Step 2: Install Apache Web Server

```bash
# Ubuntu/Debian
sudo apt install apache2 -y
sudo systemctl enable apache2
sudo systemctl start apache2

# CentOS/RHEL
sudo yum install httpd -y
sudo systemctl enable httpd
sudo systemctl start httpd
```

**Verify Apache is running:**
```bash
sudo systemctl status apache2
# or
sudo systemctl status httpd
```

### Step 3: Install PHP 8.2

```bash
# Ubuntu/Debian - Add PPA repository
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring \
  php8.2-xml php8.2-curl php8.2-zip php8.2-gd php8.2-intl \
  php8.2-bcmath -y

# CentOS/RHEL - Add Remi repository
sudo yum install epel-release yum-utils -y
sudo yum install https://rpms.remirepo.net/enterprise/remi-release-8.rpm -y
sudo yum module reset php
sudo yum module enable php:remi-8.2 -y
sudo yum install php php-mysqlnd php-mbstring php-xml php-curl \
  php-zip php-gd php-intl php-bcmath php-json -y
```

**Verify PHP installation:**
```bash
php -v
# Should show: PHP 8.2.x
```

### Step 4: Install MySQL/MariaDB

```bash
# Ubuntu/Debian - MySQL 8.0
sudo apt install mysql-server -y
sudo systemctl enable mysql
sudo systemctl start mysql

# CentOS/RHEL - MariaDB
sudo yum install mariadb-server -y
sudo systemctl enable mariadb
sudo systemctl start mariadb
```

**Secure MySQL installation:**
```bash
sudo mysql_secure_installation
```

Answer prompts:
- Set root password: **Yes** (use strong password)
- Remove anonymous users: **Yes**
- Disallow root login remotely: **Yes**
- Remove test database: **Yes**
- Reload privilege tables: **Yes**

### Step 5: Install Composer

```bash
# Download and install Composer globally
cd /tmp
curl -sS https://getcomposer.org/installer -o composer-setup.php
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer

# Verify installation
composer --version
```

### Step 6: Clone Application Repository

```bash
# Create web directory
sudo mkdir -p /var/www/html
cd /var/www/html

# Clone repository (replace with actual repository URL)
sudo git clone https://github.com/sci-bono/training-system.git Sci-Bono_TrainingSys

# Or upload files via SCP/SFTP if using manual transfer
```

### Step 7: Set File Permissions

```bash
cd /var/www/html/Sci-Bono_TrainingSys

# Set ownership to web server user
sudo chown -R www-data:www-data /var/www/html/Sci-Bono_TrainingSys
# For CentOS: sudo chown -R apache:apache /var/www/html/Sci-Bono_TrainingSys

# Set directory permissions
sudo find . -type d -exec chmod 755 {} \;

# Set file permissions
sudo find . -type f -exec chmod 644 {} \;

# Make storage writable
sudo chmod -R 775 storage/
sudo chmod -R 775 public/uploads/

# Make scripts executable
sudo chmod +x scripts/*.sh
```

### Step 8: Install Dependencies

```bash
cd /var/www/html/Sci-Bono_TrainingSys

# Install PHP dependencies
sudo -u www-data composer install --optimize-autoloader --no-dev
```

### Step 9: Configure Environment Variables

```bash
# Copy environment template
cp .env.example .env

# Edit configuration
nano .env
```

**Required `.env` settings:**

```ini
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://training.sci-bono.co.za

# Database
DB_HOST=localhost
DB_NAME=sci_bono_tms
DB_USER=scibono_user
DB_PASS=STRONG_PASSWORD_HERE

# Email (SMTP)
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@sci-bono.co.za
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sci-bono.co.za
MAIL_FROM_NAME="Sci-Bono Training System"

# Session
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

# File Upload
MAX_UPLOAD_SIZE=104857600
ALLOWED_FILE_TYPES=pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,mp4,mp3,zip

# Security
CSRF_ENABLED=true
RATE_LIMIT_ENABLED=true
```

**Save and secure the file:**
```bash
sudo chmod 600 .env
sudo chown www-data:www-data .env
```

### Step 10: Configure Apache Virtual Host

Create virtual host configuration:

```bash
sudo nano /etc/apache2/sites-available/sci-bono-tms.conf
```

**Apache VirtualHost configuration:**

```apache
<VirtualHost *:80>
    ServerName training.sci-bono.co.za
    ServerAdmin webmaster@sci-bono.co.za

    DocumentRoot /var/www/html/Sci-Bono_TrainingSys/public

    <Directory /var/www/html/Sci-Bono_TrainingSys/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/sci-bono-tms-error.log
    CustomLog ${APACHE_LOG_DIR}/sci-bono-tms-access.log combined

    # Security headers
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
</VirtualHost>
```

**Enable site and modules:**

```bash
# Enable required Apache modules
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod ssl

# Enable site
sudo a2ensite sci-bono-tms.conf

# Disable default site
sudo a2dissite 000-default.conf

# Test configuration
sudo apache2ctl configtest

# Restart Apache
sudo systemctl restart apache2
```

---

## Configuration

### Database Setup

**Step 1: Create Database and User**

```bash
sudo mysql -u root -p
```

```sql
-- Create database
CREATE DATABASE sci_bono_tms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user
CREATE USER 'scibono_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';

-- Grant privileges
GRANT ALL PRIVILEGES ON sci_bono_tms.* TO 'scibono_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Exit
EXIT;
```

**Step 2: Run Database Migrations**

```bash
cd /var/www/html/Sci-Bono_TrainingSys

# Import schema
mysql -u scibono_user -p sci_bono_tms < database/schema.sql

# Run migrations
php database/migrations/run_migrations.php
```

**Step 3: Seed Initial Data (Optional)**

```bash
# Create admin user
php database/seeds/001_create_admin.php

# Load demo content (if desired)
php database/seeds/004_dell_solar_lab_program.php
php database/seeds/005_demo_enrollments_progress.php
```

**Verify database setup:**
```bash
mysql -u scibono_user -p sci_bono_tms -e "SHOW TABLES;"
```

Should show ~30+ tables.

---

## Security Hardening

### 1. SSL/TLS Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Obtain certificate
sudo certbot --apache -d training.sci-bono.co.za

# Auto-renewal test
sudo certbot renew --dry-run
```

**Update VirtualHost for HTTPS:**

Certbot should auto-configure, but verify:

```bash
sudo nano /etc/apache2/sites-available/sci-bono-tms-le-ssl.conf
```

Ensure these directives are present:

```apache
<VirtualHost *:443>
    ServerName training.sci-bono.co.za
    DocumentRoot /var/www/html/Sci-Bono_TrainingSys/public

    # SSL Configuration
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/training.sci-bono.co.za/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/training.sci-bono.co.za/privkey.pem

    # Strong SSL Configuration
    SSLProtocol all -SSLv3 -TLSv1 -TLSv1.1
    SSLCipherSuite HIGH:!aNULL:!MD5
    SSLHonorCipherOrder on

    # HSTS Header (Force HTTPS)
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
</VirtualHost>
```

### 2. Firewall Configuration (UFW)

```bash
# Enable firewall
sudo ufw enable

# Allow SSH (important!)
sudo ufw allow 22/tcp

# Allow HTTP and HTTPS
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Check status
sudo ufw status verbose
```

### 3. Disable Directory Listing

Already configured in VirtualHost with `Options -Indexes`.

Verify:
```bash
grep -r "Indexes" /etc/apache2/sites-enabled/
```

### 4. Hide PHP Version

```bash
sudo nano /etc/php/8.2/apache2/php.ini
```

Set:
```ini
expose_php = Off
```

Restart Apache:
```bash
sudo systemctl restart apache2
```

### 5. Secure File Permissions

```bash
# Prevent execution in upload directories
sudo nano /var/www/html/Sci-Bono_TrainingSys/storage/.htaccess
```

Add:
```apache
<FilesMatch "\.(php|php3|php4|php5|phtml|pl|py|jsp|asp|sh|cgi)$">
    Require all denied
</FilesMatch>
```

### 6. Database Security

```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

Ensure:
```ini
[mysqld]
# Bind to localhost only
bind-address = 127.0.0.1

# Disable remote root login
skip-networking = 0

# Enable binary logging for backups
log_bin = /var/log/mysql/mysql-bin.log
expire_logs_days = 7
```

Restart MySQL:
```bash
sudo systemctl restart mysql
```

---

## Performance Optimization

### 1. Enable OPcache

```bash
sudo nano /etc/php/8.2/apache2/php.ini
```

Configure OPcache:
```ini
[opcache]
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
opcache.validate_timestamps=0
```

### 2. Enable Gzip Compression

```bash
sudo a2enmod deflate
```

Add to VirtualHost:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>
```

### 3. Browser Caching

Add to `.htaccess` in `/public`:

```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
</IfModule>
```

### 4. MySQL Optimization

```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

Tune for performance:
```ini
[mysqld]
# InnoDB Settings
innodb_buffer_pool_size = 2G
innodb_log_file_size = 512M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT

# Query Cache (MySQL 5.7 and below)
query_cache_type = 1
query_cache_size = 64M

# Connections
max_connections = 200
max_allowed_packet = 64M

# Temp Tables
tmp_table_size = 64M
max_heap_table_size = 64M
```

Restart MySQL:
```bash
sudo systemctl restart mysql
```

---

## Backup and Recovery

### Automated Backup Script

Create backup script:

```bash
sudo nano /usr/local/bin/backup-scibono-tms.sh
```

```bash
#!/bin/bash
# Sci-Bono TMS Backup Script

BACKUP_DIR="/var/backups/sci-bono-tms"
DATE=$(date +%Y%m%d-%H%M%S)
DB_NAME="sci_bono_tms"
DB_USER="scibono_user"
DB_PASS="YOUR_PASSWORD"
APP_DIR="/var/www/html/Sci-Bono_TrainingSys"

mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db-$DATE.sql.gz

# Backup uploads and storage
tar -czf $BACKUP_DIR/files-$DATE.tar.gz $APP_DIR/storage $APP_DIR/public/uploads

# Keep only last 30 days
find $BACKUP_DIR -type f -mtime +30 -delete

echo "Backup completed: $DATE"
```

Make executable:
```bash
sudo chmod +x /usr/local/bin/backup-scibono-tms.sh
```

**Schedule daily backups via cron:**

```bash
sudo crontab -e
```

Add:
```cron
# Daily backup at 2 AM
0 2 * * * /usr/local/bin/backup-scibono-tms.sh >> /var/log/sci-bono-backup.log 2>&1
```

---

## Monitoring and Maintenance

### 1. Log Rotation

```bash
sudo nano /etc/logrotate.d/sci-bono-tms
```

```
/var/www/html/Sci-Bono_TrainingSys/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

### 2. Health Check Script

Create monitoring script:

```bash
nano /usr/local/bin/health-check-scibono.sh
```

```bash
#!/bin/bash

# Check Apache
systemctl is-active --quiet apache2 || echo "Apache is down!"

# Check MySQL
systemctl is-active --quiet mysql || echo "MySQL is down!"

# Check disk space
DISK_USAGE=$(df -h / | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 80 ]; then
    echo "Disk usage critical: ${DISK_USAGE}%"
fi

# Check database connectivity
mysql -u scibono_user -pYOUR_PASSWORD sci_bono_tms -e "SELECT 1" > /dev/null 2>&1 || echo "Database connection failed!"
```

### 3. Application Logs

Monitor logs regularly:

```bash
# Application logs
tail -f /var/www/html/Sci-Bono_TrainingSys/storage/logs/app.log

# Apache error logs
tail -f /var/log/apache2/sci-bono-tms-error.log

# MySQL slow query log
tail -f /var/log/mysql/mysql-slow.log
```

---

## Troubleshooting

### Issue: 500 Internal Server Error

**Check:**
```bash
# Apache error logs
sudo tail -50 /var/log/apache2/sci-bono-tms-error.log

# PHP error logs
sudo tail -50 /var/log/apache2/error.log

# Application logs
tail -50 /var/www/html/Sci-Bono_TrainingSys/storage/logs/app.log
```

**Common Causes:**
- Incorrect file permissions
- PHP syntax error
- Missing `.env` configuration
- Database connection failure

### Issue: Database Connection Failed

**Test connection:**
```bash
mysql -u scibono_user -p sci_bono_tms
```

**Check credentials in `.env`**

### Issue: Uploads Not Working

**Check permissions:**
```bash
ls -la /var/www/html/Sci-Bono_TrainingSys/storage
ls -la /var/www/html/Sci-Bono_TrainingSys/public/uploads
```

**Fix permissions:**
```bash
sudo chown -R www-data:www-data storage/ public/uploads/
sudo chmod -R 775 storage/ public/uploads/
```

### Issue: Slow Performance

**Check:**
- OPcache enabled (`php -i | grep opcache.enable`)
- MySQL query performance (`SHOW PROCESSLIST;`)
- Disk I/O (`iostat -x 1`)
- Server load (`htop`)

---

## Post-Deployment Checklist

After deployment, verify:

- [ ] Application loads at https://training.sci-bono.co.za
- [ ] SSL certificate is valid (green padlock)
- [ ] Login page accessible
- [ ] Admin login works
- [ ] Course creation works
- [ ] File upload works
- [ ] Email sending works (test password reset)
- [ ] Database backups scheduled
- [ ] Firewall configured
- [ ] Monitoring in place
- [ ] Documentation updated with server details

---

## Support and Contacts

**Technical Support:**
- Email: support@sci-bono.co.za
- Phone: +27 11 639 8400

**Emergency Contacts:**
- System Administrator: [Name/Contact]
- Database Administrator: [Name/Contact]
- Hosting Provider: [Provider/Contact]

---

**Document Version:** 1.0
**Last Updated:** Sprint 6 - 2024
**Author:** Sci-Bono IT Team
