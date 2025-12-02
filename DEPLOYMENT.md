# 🚀 USSP Portal - Web Deployment Guide

Complete step-by-step guide to deploy the USSP Portal to a live web server.

---

## 📋 Table of Contents

- [Prerequisites](#-prerequisites)
- [Method 1: Shared Hosting (cPanel)](#-method-1-shared-hosting-cpanel)
- [Method 2: VPS/Cloud Server](#-method-2-vpscloud-server)
- [Method 3: Free Hosting Options](#-method-3-free-hosting-options)
- [Post-Deployment Configuration](#-post-deployment-configuration)
- [Security Checklist](#-security-checklist)
- [Troubleshooting](#-troubleshooting)

---

## 📋 Prerequisites

Before deploying, ensure you have:

### ✅ Required Items
- [ ] A domain name (e.g., `yourdomain.com` or subdomain)
- [ ] Web hosting with:
  - PHP 8.0 or higher
  - MySQL 5.7 or higher
  - Apache with mod_rewrite (or Nginx)
  - At least 100MB storage
  - SSL certificate (free with Let's Encrypt)
- [ ] FTP/SFTP client (FileZilla recommended)
- [ ] Database access (phpMyAdmin or MySQL command line)
- [ ] Your project files ready

### 💰 Hosting Recommendations

**Budget Options:**
- **Hostinger** - $1.99/month (good for students)
- **Namecheap** - $1.44/month
- **Bluehost** - $2.95/month

**Free Options (for testing):**
- **InfinityFree** - Free with PHP & MySQL
- **000webhost** - Free with ads
- **Render** - Free tier available

---

## 🖥️ Method 1: Shared Hosting (cPanel)

**Best for:** Beginners, small to medium traffic

### Step 1️⃣: Upload Files via FTP

1. **Download FileZilla** from [filezilla-project.org](https://filezilla-project.org/)

2. **Connect to your server:**
   - Host: `ftp.yourdomain.com` (or provided by host)
   - Username: Your cPanel username
   - Password: Your cPanel password
   - Port: `21` (or `22` for SFTP)

3. **Upload files:**
   - Navigate to `public_html` (or `www` or `htdocs`) on remote side
   - Upload **ALL** project files to this directory
   - Make sure the structure is:
     ```
     public_html/
     ├── app/
     ├── config/
     ├── database/
     ├── public/
     ├── .htaccess
     └── ...
     ```

### Step 2️⃣: Create Database

1. **Login to cPanel** (`https://yourdomain.com/cpanel`)

2. **Create Database:**
   - Go to **MySQL Databases**
   - Create new database: `username_ussp_portal`
   - Note the full database name (usually `username_dbname`)

3. **Create Database User:**
   - Username: `username_ussp_user`
   - Password: Generate a strong password
   - **Save these credentials!**

4. **Assign User to Database:**
   - Select the user and database
   - Grant **ALL PRIVILEGES**
   - Click **Add**

### Step 3️⃣: Import Database

1. **Open phpMyAdmin** from cPanel

2. **Select your database** from left sidebar

3. **Click "Import" tab**

4. **Upload files in this order:**
   - First: `database/schema.sql`
   - Then: `database/seed.sql`
   - Click **Go** after each

### Step 4️⃣: Configure Application

1. **Edit `config/database.php`** via cPanel File Manager or FTP:

```php
<?php
return [
    'host' => 'localhost',  // Usually localhost
    'dbname' => 'username_ussp_portal',  // Your full DB name
    'username' => 'username_ussp_user',  // Your DB user
    'password' => 'your_strong_password',  // Your DB password
    'charset' => 'utf8mb4'
];
```

2. **Update `.htaccess`** in root (if needed):

```apache
# Make sure RewriteBase is correct
RewriteEngine On
RewriteBase /

# If in subdirectory, use:
# RewriteBase /subdirectory/

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ public/index.php?url=$1 [QSA,L]
```

### Step 5️⃣: Set File Permissions

Via cPanel File Manager:

1. **Right-click folders** → Permissions:
   - `public/assets/qrcodes/` → `755`
   - `public/assets/uploads/` → `755`
   - `public/uploads/` → `755`

2. **Files should be** `644`
3. **Folders should be** `755`

### Step 6️⃣: Enable SSL (HTTPS)

1. **In cPanel**, go to **SSL/TLS**
2. Click **Manage SSL Sites**
3. Select your domain
4. Click **Install SSL Certificate**
5. Use **Let's Encrypt** (free)

Or use **Really Simple SSL** plugin if available.

### Step 7️⃣: Test Your Site

Visit: `https://yourdomain.com`

**Login with default admin:**
- Email: `admin@ussp.edu`
- Password: `admin123`

**🎉 You're live!**

---

## 🌐 Method 2: VPS/Cloud Server

**Best for:** Full control, larger projects, custom configurations

### Recommended Providers
- **DigitalOcean** - $4/month
- **Linode** - $5/month
- **Vultr** - $2.50/month
- **AWS Lightsail** - $3.50/month

### Step 1️⃣: Setup Server

1. **Create a Ubuntu 22.04 LTS droplet/instance**

2. **SSH into your server:**
```bash
ssh root@your_server_ip
```

### Step 2️⃣: Install LAMP Stack

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Apache
sudo apt install apache2 -y
sudo systemctl start apache2
sudo systemctl enable apache2

# Install MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Install PHP 8.1
sudo apt install php8.1 php8.1-mysql php8.1-cli php8.1-common php8.1-mbstring php8.1-xml php8.1-curl -y

# Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### Step 3️⃣: Configure Apache

```bash
# Create virtual host
sudo nano /etc/apache2/sites-available/ussp.conf
```

Add this configuration:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/ussp/public

    <Directory /var/www/ussp/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/ussp_error.log
    CustomLog ${APACHE_LOG_DIR}/ussp_access.log combined
</VirtualHost>
```

Enable the site:

```bash
sudo a2ensite ussp.conf
sudo systemctl reload apache2
```

### Step 4️⃣: Upload Files

**Option A: Using Git**

```bash
cd /var/www
sudo git clone https://github.com/acguanzon/USSP_PART2.git ussp
sudo chown -R www-data:www-data /var/www/ussp
sudo chmod -R 755 /var/www/ussp
sudo chmod -R 775 /var/www/ussp/public/assets/qrcodes
sudo chmod -R 775 /var/www/ussp/public/uploads
```

**Option B: Using SCP/SFTP**

From your local machine:

```bash
scp -r /path/to/USSP root@your_server_ip:/var/www/ussp
```

### Step 5️⃣: Setup Database

```bash
# Login to MySQL
sudo mysql -u root -p

# Create database and user
CREATE DATABASE ussp_portal;
CREATE USER 'ussp_user'@'localhost' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON ussp_portal.* TO 'ussp_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Import database
sudo mysql -u root -p ussp_portal < /var/www/ussp/database/schema.sql
sudo mysql -u root -p ussp_portal < /var/www/ussp/database/seed.sql
```

### Step 6️⃣: Configure Application

```bash
sudo nano /var/www/ussp/config/database.php
```

Update with your database credentials.

### Step 7️⃣: Install SSL with Let's Encrypt

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get SSL certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Auto-renewal is setup automatically
```

### Step 8️⃣: Configure Firewall

```bash
# Allow web traffic
sudo ufw allow 'Apache Full'
sudo ufw allow OpenSSH
sudo ufw enable
```

### Step 9️⃣: Test

Visit: `https://yourdomain.com`

---

## 🆓 Method 3: Free Hosting Options

### Option A: InfinityFree

**Best free option for PHP projects**

1. **Sign up** at [infinityfree.net](https://infinityfree.net)

2. **Create account:**
   - Choose subdomain or use your domain
   - Wait for account activation (instant)

3. **Upload files:**
   - Login to control panel
   - Use **File Manager** or **FTP**
   - Upload to `htdocs` folder

4. **Create MySQL database:**
   - Go to **MySQL Databases**
   - Create database and user
   - Note credentials

5. **Import database:**
   - Use **phpMyAdmin**
   - Import `schema.sql` then `seed.sql`

6. **Update config:**
   - Edit `config/database.php` with your credentials

**Limitations:**
- 5GB storage
- Some file type restrictions
- May have ads
- Limited performance

### Option B: 000webhost

Similar to InfinityFree:
1. Sign up at [000webhost.com](https://000webhost.com)
2. Create website
3. Upload via File Manager
4. Create MySQL database
5. Configure and test

### Option C: Render (For Node.js/Docker)

If you want to containerize:
1. Create `Dockerfile`
2. Push to GitHub
3. Connect Render to GitHub
4. Deploy

---

## ⚙️ Post-Deployment Configuration

### 🔐 Security First!

1. **Change default passwords immediately:**
```sql
-- Login to phpMyAdmin and run:
UPDATE users SET password = '$2y$10$newhashedpassword' WHERE email = 'admin@ussp.edu';
```

Or login and change via admin panel.

2. **Update admin email:**
   - Login as admin
   - Go to Profile
   - Change email to your real email

3. **Create proper admin accounts:**
   - Add new admin with your email
   - Delete or disable default accounts

### 📧 Configure Email (Optional)

For sending notifications:

1. **Install PHPMailer:**
```bash
composer require phpmailer/phpmailer
```

2. **Configure SMTP** in application
   - Use Gmail, SendGrid, or hosting SMTP
   - Update email configuration

### 🎨 Customize Branding

1. **Update logo** in `public/assets/images/`
2. **Change colors** in `public/assets/css/style.css`
3. **Update site name** in views
4. **Add your university info** in footer

### 📊 Setup Analytics (Optional)

Add Google Analytics:

1. Get tracking code
2. Add to `app/views/layouts/header.php` (create if needed)

---

## 🔒 Security Checklist

Before going live, ensure:

### ✅ Essential Security

- [ ] Changed all default passwords
- [ ] Enabled HTTPS (SSL)
- [ ] Updated `config/database.php` with strong password
- [ ] Set proper file permissions (files: 644, folders: 755)
- [ ] Disabled PHP error display in production
- [ ] Removed test files (`diagnostic.php`, `test-rewrite.php`)
- [ ] Setup regular database backups
- [ ] Updated contact emails to real addresses

### ✅ PHP Configuration

Edit `php.ini` or `.user.ini`:

```ini
display_errors = Off
log_errors = On
error_log = /path/to/php-errors.log
upload_max_filesize = 10M
post_max_size = 10M
session.cookie_httponly = 1
session.cookie_secure = 1
```

### ✅ Apache/Nginx Security

Add to `.htaccess`:

```apache
# Prevent directory listing
Options -Indexes

# Protect config files
<FilesMatch "^(config|database)\.php$">
    Require all denied
</FilesMatch>

# Force HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### ✅ Database Security

```sql
-- Remove test accounts
DELETE FROM users WHERE email LIKE '%test%';

-- Create backup user with read-only access
CREATE USER 'backup_user'@'localhost' IDENTIFIED BY 'password';
GRANT SELECT ON ussp_portal.* TO 'backup_user'@'localhost';
```

---

## 🔍 Troubleshooting

### 500 Internal Server Error

**Causes:**
- `.htaccess` syntax error
- PHP version incompatibility
- File permissions issue

**Solutions:**
```bash
# Check Apache error log
tail -f /var/log/apache2/error.log

# Verify PHP version
php -v

# Fix permissions
chmod 755 /var/www/ussp
chmod 644 /var/www/ussp/.htaccess
```

### Database Connection Error

**Check:**
1. Database credentials in `config/database.php`
2. Database exists: `SHOW DATABASES;`
3. User has privileges: `SHOW GRANTS FOR 'user'@'localhost';`
4. MySQL is running: `sudo systemctl status mysql`

### CSS/JS Not Loading

**Fix path issues:**

In your views, ensure assets use absolute paths:

```php
<link rel="stylesheet" href="/assets/css/style.css">
<!-- Not relative: href="assets/css/style.css" -->
```

### QR Scanner Camera Error

**Requirements:**
- Must use HTTPS (not HTTP)
- Browser must support WebRTC
- User must grant camera permissions

### White Screen / Blank Page

**Enable error reporting temporarily:**

Create `debug.php`:
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
phpinfo();
```

Visit `yourdomain.com/debug.php` to see PHP info.
**Delete after debugging!**

---

## 📦 Backup Strategy

### Automated Daily Backups

**Database backup script:**

Create `/root/backup-ussp.sh`:

```bash
#!/bin/bash
BACKUP_DIR="/backups/ussp"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u ussp_user -p'password' ussp_portal > $BACKUP_DIR/db_$DATE.sql

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/ussp

# Keep only last 7 days
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete
```

Make executable and schedule:

```bash
chmod +x /root/backup-ussp.sh

# Add to crontab (daily at 2 AM)
crontab -e
# Add line:
0 2 * * * /root/backup-ussp.sh
```

---

## 🎯 Performance Optimization

### Enable Caching

**Apache mod_expires:**

```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### Enable Gzip Compression

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css application/javascript
</IfModule>
```

### PHP OpCache

In `php.ini`:

```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
```

---

## ✅ Final Checklist

Before announcing your site:

- [ ] All links work
- [ ] Forms submit correctly
- [ ] Login/logout functions properly
- [ ] QR scanner works on mobile
- [ ] Email notifications work (if enabled)
- [ ] Tested on mobile devices
- [ ] Tested on different browsers
- [ ] Backups are configured
- [ ] SSL certificate is valid
- [ ] Analytics is tracking (if enabled)
- [ ] Removed all test/debug files
- [ ] Updated README with live URL

---

## 🎉 Congratulations!

Your USSP Portal is now live and accessible worldwide! 

**Next Steps:**
1. Monitor error logs regularly
2. Setup monitoring (UpTimeRobot, etc.)
3. Announce to your users
4. Collect feedback
5. Plan updates and improvements

**Need Help?**
- Check logs: `/var/log/apache2/error.log`
- Review documentation
- Check GitHub issues
- Contact your hosting support

---

## 📞 Support Resources

- **Apache Docs:** [httpd.apache.org/docs](https://httpd.apache.org/docs/)
- **PHP Manual:** [php.net/manual](https://php.net/manual/)
- **MySQL Docs:** [dev.mysql.com/doc](https://dev.mysql.com/doc/)
- **Let's Encrypt:** [letsencrypt.org](https://letsencrypt.org/)
- **FileZilla Guide:** [wiki.filezilla-project.org](https://wiki.filezilla-project.org/)

---

**Good luck with your deployment! 🚀**
