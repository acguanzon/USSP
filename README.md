# 🎓 USSP Portal - University Student Service Portal

<div align="center">

![USSP Portal](https://img.shields.io/badge/USSP-Portal-blue?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**A modern, comprehensive web-based platform for streamlining university student services, event management, and administrative operations.**

[Features](#-features) • [Installation](#️-installation--setup) • [Usage](#-usage-guide) • [Contributing](#-contributing) • [Support](#-support)

</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Tech Stack](#️-tech-stack)
- [Project Structure](#-project-structure)
- [Installation & Setup](#️-installation--setup)
- [Usage Guide](#-usage-guide)
- [Development Guidelines](#-development-guidelines)
- [Security](#-security)
- [Troubleshooting](#-troubleshooting)
- [FAQ](#-faq)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🌟 Overview

The **USSP Portal** is a full-featured student service management system designed for university organizations. It provides a seamless experience for both administrators and students, featuring membership management, event coordination, QR code-based attendance tracking, and real-time announcements.

### 🎯 Key Highlights

✨ **Modern UI/UX** - Beautiful glassmorphism design with smooth animations  
🔐 **Secure Authentication** - Role-based access control for admins and students  
📱 **Responsive Design** - Works flawlessly on desktop, tablet, and mobile  
📊 **Admin Dashboard** - Comprehensive management interface  
🎟️ **QR Code System** - Contactless event check-in with camera scanning  
🔔 **Real-time Notifications** - Keep students informed with announcements  

---

## ✨ Features

### 👨‍💼 Admin Dashboard

#### 📊 **User Management**
- ➕ Add, edit, and delete student accounts
- 🎖️ Manage membership tiers (Blue, Gold, Academic Beneficiary)
- 📅 Track membership expiration dates
- 🔍 Search and filter students by various criteria
- 📧 Bulk email notifications to students

#### 🎉 **Event Management**
- ✍️ Create and manage university events
- 🎫 Set membership tier requirements for events
- 🔢 Generate unique QR codes for each event
- 👥 Track attendance and manage applicants
- 📊 View event statistics and reports
- ⏰ Schedule events with date/time management

#### 📸 **QR Code Scanner**
- 📷 Built-in camera scanner for real-time attendance
- ⌨️ Manual student ID entry fallback
- ✅ Automatic validation of membership tiers
- 🚫 Expiration status checking
- ⚡ "Scan Next" workflow for rapid processing
- 📱 Mobile-friendly scanning interface

#### 📢 **Announcements & Benefits**
- 📝 Create targeted announcements for specific tiers
- 🎁 Manage student benefits and perks
- 🖼️ Rich text editor for formatted content
- 📌 Pin important announcements
- 🗓️ Schedule announcement expiration

#### 🎠 **Homepage Carousel Management**
- 🖼️ Upload and manage carousel slides
- ↕️ Reorder slides with drag-and-drop
- 🗑️ Add/remove slides dynamically
- 📐 Automatic image optimization

### 👨‍🎓 Student Portal

#### 🏠 **Dashboard**
- 📊 View membership status and tier
- 📅 See upcoming events you can attend
- 📢 Read latest announcements
- 🎯 Quick access to all features

#### 🎪 **Event Registration**
- 📋 Browse available events
- ✅ Register for eligible events based on tier
- ❌ Cancel registrations if needed
- 🎟️ View registration status

#### 🆔 **Digital ID**
- 🔲 Personal QR code for event scanning
- 📱 Always accessible from dashboard
- 🔄 Unique identifier per student

#### ⚙️ **Profile Management**
- ✏️ Update personal details
- 📧 Change email and contact info
- 🔑 Change password securely
- 👁️ View membership validity status

---

## 🛠️ Tech Stack

### Backend
- **PHP** `8.0+` - Server-side scripting
- **Custom MVC Framework** - Clean architecture pattern
- **MySQL** `5.7+` - Relational database
- **PDO** - Secure database access layer

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with glassmorphism
- **JavaScript (ES6+)** - Interactive functionality
- **Responsive Design** - Mobile-first approach

### Libraries & Tools
- **jsQR** - Client-side QR code scanning
- **QRCode.js** - QR code generation
- **Font Awesome** - Icon library
- **Google Fonts** - Typography

### Server Requirements
- PHP `8.0` or higher
- MySQL `5.7` or higher
- Apache `2.4+` with `mod_rewrite` enabled
- Or Nginx with proper configuration

---

## 📁 Project Structure

```
USSP/
├── 📂 app/                          # Application core
│   ├── 📂 controllers/              # MVC Controllers
│   │   ├── AdminController.php      # Admin operations
│   │   ├── AuthController.php       # Authentication
│   │   ├── StudentController.php    # Student operations
│   │   └── HomeController.php       # Homepage/carousel
│   ├── 📂 models/                   # Data models
│   │   ├── Database.php             # Database connection
│   │   ├── User.php                 # User model
│   │   ├── Event.php                # Event model
│   │   ├── Announcement.php         # Announcement model
│   │   ├── Benefit.php              # Benefit model
│   │   └── Carousel.php             # Carousel model
│   ├── 📂 views/                    # View templates
│   │   ├── 📂 admin/                # Admin views
│   │   ├── 📂 student/              # Student views
│   │   ├── 📂 auth/                 # Login/Register views
│   │   └── 📂 home/                 # Homepage views
│   └── 📂 core/                     # Core framework files
│       └── Router.php               # URL routing
├── 📂 config/                       # Configuration files
│   └── database.php                 # DB config
├── 📂 database/                     # Database files
│   ├── 📂 migrations/               # Migration files
│   ├── schema.sql                   # Database schema
│   └── seed.sql                     # Sample data
├── 📂 public/                       # Public web root
│   ├── 📂 assets/                   # Static assets
│   │   ├── 📂 css/                  # Stylesheets
│   │   ├── 📂 js/                   # JavaScript files
│   │   ├── 📂 images/               # Images
│   │   ├── 📂 qrcodes/              # Generated QR codes
│   │   └── 📂 uploads/              # User uploads
│   ├── index.php                    # Front controller
│   └── .htaccess                    # Apache rewrite rules
├── .htaccess                        # Root htaccess
├── README.md                        # This file
├── SETUP.md                         # Detailed setup guide
└── DATABASE_QUICK_SETUP.md          # Quick DB setup
```

---

## ⚙️ Installation & Setup

### 📋 Prerequisites

Before you begin, ensure you have the following installed:

- ✅ PHP `8.0` or higher
- ✅ MySQL `5.7` or higher
- ✅ Apache with `mod_rewrite` enabled (or Nginx)
- ✅ Composer (optional, for future dependencies)
- ✅ Modern web browser (Chrome, Firefox, Edge, Safari)

### 🚀 Quick Start (XAMPP)

#### Step 1️⃣: Clone the Repository

```bash
git clone https://github.com/acguanzon/USSP_PART2.git
cd USSP_PART2
```

#### Step 2️⃣: Start Services

1. Open **XAMPP Control Panel**
2. Start **Apache** ✅
3. Start **MySQL** ✅
4. Verify both show green "Running" status

#### Step 3️⃣: Create Database

**Option A: Using phpMyAdmin** (Recommended)

1. Navigate to `http://localhost/phpmyadmin`
2. Click **"SQL"** tab
3. Copy and paste contents from `database/schema.sql`
4. Click **"Go"** to execute
5. Repeat with `database/seed.sql` for sample data

**Option B: Command Line**

```bash
# Navigate to MySQL bin
cd C:\xampp\mysql\bin

# Login to MySQL (press Enter for password if empty)
mysql -u root -p

# Import schema
source C:/path/to/USSP_PART2/database/schema.sql

# Import seed data
source C:/path/to/USSP_PART2/database/seed.sql
```

#### Step 4️⃣: Enable mod_rewrite

1. Open `C:\xampp\apache\conf\httpd.conf`
2. Find: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Remove the `#` to uncomment
4. Save and restart Apache

#### Step 5️⃣: Configure Virtual Host (Optional)

**Edit `httpd-vhosts.conf`:**

```apache
<VirtualHost *:80>
    DocumentRoot "C:/path/to/USSP_PART2/public"
    ServerName ussp.local
    <Directory "C:/path/to/USSP_PART2/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Edit hosts file** (`C:\Windows\System32\drivers\etc\hosts` as Administrator):

```
127.0.0.1 ussp.local
```

Restart Apache and access at: `http://ussp.local`

#### Step 6️⃣: Access Application

- **With virtual host:** `http://ussp.local`
- **Without virtual host:** `http://localhost/USSP_PART2/public`

### 🐧 Linux/Mac Setup

```bash
# Using PHP built-in server
php -S localhost:8000 -t public

# Access at: http://localhost:8000
```

### 🔧 Configuration

Edit `config/database.php` if needed:

```php
<?php
return [
    'host' => 'localhost',
    'dbname' => 'ussp_portal',
    'username' => 'root',
    'password' => '',  // Change if needed
    'charset' => 'utf8mb4'
];
```

---

## 📖 Usage Guide

### 🔑 Default Credentials

#### 👨‍💼 Admin Account
- **Email:** `admin@ussp.edu`
- **Password:** `admin123`

#### 👨‍🎓 Student Accounts
- **Gold Tier:** `juan.cruz@ussp.edu` / `student123`
- **Blue Tier:** `maria.santos@ussp.edu` / `student123`
- **Academic Tier:** `pedro.reyes@ussp.edu` / `student123`

> ⚠️ **Security Tip:** Change default passwords immediately in production!

### 📸 Using the QR Scanner

1. Login as admin
2. Navigate to **Dashboard → QR Scanner**
3. Select the event you're scanning for
4. Click **"Start Scanner"** to activate camera
5. Point camera at student's QR code
6. System validates membership automatically
7. Click **"Scan Next"** to continue

**Manual Entry:**
- Enter student User ID if camera unavailable
- Click **"Verify"** to check eligibility

### 🎪 Creating Events

1. Go to **Dashboard → Events**
2. Click **"Create Event"**
3. Fill in event details:
   - Event name
   - Description
   - Date and time
   - Required membership tier
4. Click **"Save"**
5. QR code is automatically generated

### 📢 Managing Announcements

1. Navigate to **Dashboard → Announcements**
2. Click **"Create Announcement"**
3. Enter title and content
4. Select target membership tier (or "All")
5. Click **"Publish"**

### 🎠 Managing Homepage Carousel

1. Go to **Dashboard → Homepage Banner**
2. **Upload New Slide:**
   - Click **"Upload Image"**
   - Select image file
   - Add caption (optional)
3. **Reorder Slides:** Drag and drop
4. **Delete Slides:** Click trash icon

---

## 💻 Development Guidelines

### 🏗️ Architecture

The application follows the **MVC (Model-View-Controller)** pattern:

- **Models** (`app/models/`) - Database interactions and business logic
- **Views** (`app/views/`) - HTML templates and UI
- **Controllers** (`app/controllers/`) - Request handling and routing

### 📝 Coding Standards

- Follow **PSR-12** coding style for PHP
- Use **camelCase** for variables and methods
- Use **PascalCase** for class names
- Comment complex logic
- Keep functions small and focused

### 🔄 Adding New Features

1. Create model in `app/models/` if needed
2. Add controller methods in appropriate controller
3. Create view in `app/views/`
4. Update router in `app/core/Router.php`
5. Add database migrations if needed

### 🗄️ Database Migrations

Create migration files in `database/migrations/`:

```php
<?php
// Example: create_new_table.sql
CREATE TABLE IF NOT EXISTS new_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 🧪 Testing

- Test all features in different browsers
- Verify responsive design on mobile devices
- Test QR scanner with real camera
- Validate form inputs
- Check security (SQL injection, XSS)

---

## 🔒 Security

### 🛡️ Best Practices

- ✅ **Password Hashing** - All passwords use `password_hash()`
- ✅ **SQL Injection Prevention** - PDO prepared statements
- ✅ **XSS Protection** - Output escaping with `htmlspecialchars()`
- ✅ **CSRF Protection** - Session-based tokens
- ✅ **Input Validation** - Server-side validation
- ✅ **Secure Sessions** - HTTP-only cookies

### 🔐 Production Checklist

- [ ] Change all default passwords
- [ ] Update database credentials
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set `display_errors = Off` in php.ini
- [ ] Configure proper file permissions
- [ ] Enable firewall rules
- [ ] Regular backups
- [ ] Keep PHP and MySQL updated

---

## 🔧 Troubleshooting

### ❌ Database Connection Failed

**Symptoms:** "Database connection failed" error

**Solutions:**
- ✅ Verify MySQL is running in XAMPP
- ✅ Check database name is `ussp_portal`
- ✅ Verify credentials in `config/database.php`
- ✅ Ensure database exists and is populated

### 404 Page Not Found

**Symptoms:** All pages show 404 error

**Solutions:**
- ✅ Enable `mod_rewrite` in Apache
- ✅ Check `.htaccess` files exist
- ✅ Verify `AllowOverride All` in httpd.conf
- ✅ Restart Apache after changes

### 🎨 CSS/JS Not Loading

**Symptoms:** Page appears unstyled or without functionality

**Solutions:**
- ✅ Clear browser cache (Ctrl+F5)
- ✅ Check file paths in view files
- ✅ Verify `public/assets/` folder exists
- ✅ Check browser console for errors
- ✅ Ensure proper file permissions

### 📷 QR Scanner Not Working

**Symptoms:** Camera doesn't activate or scan fails

**Solutions:**
- ✅ Use Chrome, Edge, or Safari (best camera support)
- ✅ Allow camera permissions when prompted
- ✅ Use HTTPS or localhost (camera requires secure context)
- ✅ Check camera is not being used by another app
- ✅ Verify jsQR library loads (check browser console)

### 🔲 QR Code Not Generating

**Symptoms:** QR code doesn't appear for events

**Solutions:**
- ✅ Check QRCode.js CDN is accessible
- ✅ Verify internet connection
- ✅ Check browser console for JavaScript errors
- ✅ Ensure `public/assets/qrcodes/` is writable

### 🔑 Login Issues

**Symptoms:** Can't log in with correct credentials

**Solutions:**
- ✅ Verify email/password are correct
- ✅ Check database has user records
- ✅ Clear browser cookies and sessions
- ✅ Verify `sessions` table exists
- ✅ Check PHP session configuration

---

## ❓ FAQ

### Q: Can I change the membership tier names?

**A:** Yes! Edit the database `users` table and update the tier dropdown in admin views.

### Q: How do I add more admin accounts?

**A:** Log in as an existing admin, go to Students, and create a new user with role set to "admin".

### Q: Can students register themselves?

**A:** Yes, the registration page allows self-registration. Admins can approve/modify accounts.

### Q: How many events can I create?

**A:** Unlimited! The system can handle as many events as your database storage allows.

### Q: Does the QR scanner work offline?

**A:** The scanner works offline, but QR code generation requires internet (CDN dependency).

### Q: Can I customize the UI colors?

**A:** Yes! Edit `public/assets/css/style.css` to change colors, fonts, and styling.

### Q: Is the system mobile-responsive?

**A:** Absolutely! The entire system is designed mobile-first and works on all devices.

### Q: How do I backup the database?

**A:** Use phpMyAdmin to export, or command line:
```bash
mysqldump -u root -p ussp_portal > backup.sql
```

---

## 🤝 Contributing

We welcome contributions! Here's how you can help:

### 🌟 Ways to Contribute

- 🐛 Report bugs and issues
- 💡 Suggest new features
- 📝 Improve documentation
- 🔧 Submit pull requests
- ⭐ Star the repository

### 📤 Submission Process

1. **Fork** the repository
2. **Clone** your fork:
   ```bash
   git clone https://github.com/YOUR_USERNAME/USSP_PART2.git
   ```
3. **Create** a feature branch:
   ```bash
   git checkout -b feature/AmazingFeature
   ```
4. **Commit** your changes:
   ```bash
   git commit -m 'Add some AmazingFeature'
   ```
5. **Push** to the branch:
   ```bash
   git push origin feature/AmazingFeature
   ```
6. **Open** a Pull Request

### ✅ Pull Request Guidelines

- Follow the existing code style
- Write clear, descriptive commit messages
- Include comments for complex logic
- Test your changes thoroughly
- Update documentation if needed
- Keep PRs focused on a single feature/fix

---

## 📞 Support

Need help? Here are your options:

- 📧 **Email:** support@ussp.edu (example)
- 🐛 **Issues:** [GitHub Issues](https://github.com/acguanzon/USSP_PART2/issues)
- 📖 **Docs:** See [SETUP.md](SETUP.md) for detailed setup
- 💬 **Discussions:** [GitHub Discussions](https://github.com/acguanzon/USSP_PART2/discussions)

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

```
MIT License

Copyright (c) 2024 USSP Portal

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
```

---

## 🙏 Acknowledgments

- Font Awesome for beautiful icons
- jsQR library for QR code scanning
- QRCode.js for QR code generation
- All contributors and testers

---

## 🎉 Ready to Get Started?

Follow the [Installation Guide](#️-installation--setup) above and you'll be up and running in minutes!

**Happy coding!** 💻✨

---

<div align="center">

Made with ❤️ by the USSP Team

⭐ Star us on GitHub if you find this helpful!

</div>
