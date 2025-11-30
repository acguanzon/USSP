# USSP Portal - Setup Guide

## Quick Start Guide for XAMPP

Follow these steps to get the USSP Portal running on your local XAMPP server.

### Step 1: Prepare the Project

1. Make sure your project is located at:
   ```
   C:\Users\HOME\Desktop\CODING\USSP
   ```

2. Verify all files are in place (check the directory structure in README.md)

### Step 2: Start XAMPP Services

1. Open XAMPP Control Panel
2. Start **Apache** service
3. Start **MySQL** service
4. Make sure both show green "Running" status

### Step 3: Create the Database

**Option A: Using phpMyAdmin (Recommended)**

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on "New" in the left sidebar to create a new database
3. Or simply click on "SQL" tab at the top
4. Copy and paste the contents of `database/schema.sql`
5. Click "Go" to execute
6. Then copy and paste the contents of `database/seed.sql`
7. Click "Go" again to populate with sample data

**Option B: Using MySQL Command Line**

```bash
# Navigate to MySQL bin directory
cd C:\xampp\mysql\bin

# Login to MySQL
mysql -u root -p
# (Press Enter when asked for password - default is empty)

# Run the schema
source C:/Users/HOME/Desktop/CODING/USSP/database/schema.sql

# Run the seed data
source C:/Users/HOME/Desktop/CODING/USSP/database/seed.sql
```

### Step 4: Verify Apache mod_rewrite

1. Open `C:\xampp\apache\conf\httpd.conf`
2. Find the line: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Remove the `#` at the beginning to uncomment it
4. Save the file
5. Restart Apache in XAMPP Control Panel

### Step 5: Configure Virtual Host (Optional but Recommended)

1. Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add this configuration at the end:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/Users/HOME/Desktop/CODING/USSP/public"
    ServerName ussp.local
    <Directory "C:/Users/HOME/Desktop/CODING/USSP/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Open `C:\Windows\System32\drivers\etc\hosts` as Administrator
4. Add this line:
   ```
   127.0.0.1 ussp.local
   ```
5. Save and restart Apache

Now you can access the site at `http://ussp.local`

### Step 6: Access the Application

**If you set up virtual host:**
- Go to: `http://ussp.local`

**If not using virtual host:**
- Go tot: `http://localhost/USSP/public`

### Step 7: Login

Use these default credentials to test:

**Admin Account:**
- Email: `admin@ussp.edu`
- Password: `admin123`

**Student Accounts:**
- Gold: `juan.cruz@ussp.edu` / `student123`
- Blue: `maria.santos@ussp.edu` / `student123`
- Academic: `pedro.reyes@ussp.edu` / `student123`

## Troubleshooting

### Issue: "Database connection failed"
- Check if MySQL is running in XAMPP
- Verify database name is `ussp_portal`
- Check `config/database.php` has correct credentials

### Issue: "404 Page Not Found" for all pages
- Make sure mod_rewrite is enabled in Apache
- Check that .htaccess files are present
- Verify AllowOverride is set to "All" in httpd.conf

### Issue: CSS/JS not loading
- Clear your browser cache
- Check file paths in view files
- Verify assets folder exists in public directory

### Issue: QR Code not generating
- Make sure the QRCode.js library CDN is accessible
- Check browser console for JavaScript errors
- Verify internet connection (for CDN resources)

### Issue: Can't scan QR codes
- Use Chrome or Edge browser (best camera support)
- Allow camera permissions when prompted
- Make sure you're using HTTPS or localhost

## File Permissions

Make sure these directories are writable:
- `public/assets/qrcodes/` (for generated QR codes)

## Next Steps

1. Explore the admin dashboard
2. Create a test event with QR code
3. Try logging in as different students
4. Customize the design colors in `public/assets/css/style.css`
5. Add your own content!

## Support

For issues or questions, refer to the README.md file for more detailed information.

---

**Congratulations!** Your USSP Portal is now ready to use! 🎉
