# 🎓 USSP Portal (University Student Service Portal)

A comprehensive web-based platform designed to streamline student services, event management, and administrative tasks for university organizations.

![USSP Portal Banner](public/assets/images/banner_placeholder.png)
*(Note: Replace with actual screenshot)*

## 🚀 Features

### 👨‍💼 Admin Dashboard
- **User Management**: 
  - Add, edit, and delete student accounts.
  - Manage membership tiers (Blue, Gold, Academic Beneficiary).
  - Track membership expiration dates.
- **Event Management**:
  - Create and manage events with specific membership tier requirements.
  - Generate QR codes for events.
  - Track attendance and manage applicants.
- **QR Code Scanner**:
  - Built-in camera scanner for event attendance.
  - Support for manual ID entry.
  - Automatic validation of membership tiers and expiration status.
  - "Scan Next" workflow for rapid processing.
- **Announcements & Benefits**:
  - Post announcements visible to specific membership tiers.
  - Manage student benefits and perks.

### 👨‍🎓 Student Portal
- **Dashboard**: View membership status, upcoming events, and announcements.
- **Event Registration**: Browse and register for eligible events.
- **Digital ID**: View personal QR code for event scanning.
- **Profile Management**: Update personal details and view membership validity.

## 🛠️ Tech Stack
- **Backend**: PHP 8+ (Custom MVC Framework)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Glassmorphism Design), JavaScript
- **Libraries**: 
  - `jsQR` for QR code scanning.
  - `qrcode.js` for QR code generation.

## ⚙️ Installation & Setup

### Prerequisites
- PHP 8.0 or higher
- MySQL Database
- Web Server (Apache/Nginx) or PHP built-in server

### 1. Clone the Repository
```bash
git clone https://github.com/acguanzon/USSP.git
cd USSP
```

### 2. Database Setup
1. Create a new MySQL database named `ussp_portal`.
2. Import the schema and seed data:
   ```bash
   # Using command line
   mysql -u root -p ussp_portal < database/schema.sql
   mysql -u root -p ussp_portal < database/seed.sql
   ```
   *Alternatively, use a tool like phpMyAdmin to import `database/schema.sql` and `database/seed.sql`.*

### 3. Configuration
1. Configure your database connection in `app/models/Database.php` if your credentials differ from the default (root/empty password).

### 4. Run the Application
You can use the built-in PHP server for development:
```bash
php -S localhost:8000 -t public
```
Access the application at `http://localhost:8000`.

## 📖 Usage Guide

### Admin Login
- **URL**: `/login`
- **Default Admin Credentials**:
  - Email: `admin@ussp.com`
  - Password: `admin123` (or check `database/seed.sql` for initial data)

### QR Scanner
1. Navigate to **Dashboard > QR Scanner**.
2. Select the **Event** you are scanning for.
3. Click **Start Scanner** to activate the camera.
4. Scan a student's QR code or enter their User ID manually.
5. The system will automatically validate their membership tier and register them if eligible.

## 🤝 Contributing
1. Fork the repository.
2. Create a feature branch (`git checkout -b feature/NewFeature`).
3. Commit your changes (`git commit -m 'Add some NewFeature'`).
4. Push to the branch (`git push origin feature/NewFeature`).
5. Open a Pull Request.

## 📄 License
This project is licensed under the MIT License - see the LICENSE file for details.
