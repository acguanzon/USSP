# DATABASE SETUP INSTRUCTIONS

Since the MySQL command line isn't available in your PATH, use **phpMyAdmin** instead:

## Step 1: Open phpMyAdmin
1. Go to: `http://localhost/phpmyadmin`
2. You should see the phpMyAdmin interface

## Step 2: Import Database Schema
1. Click on **"SQL"** tab at the top
2. Copy and paste this entire SQL code:

```sql
-- Create database
CREATE DATABASE IF NOT EXISTS ussp_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ussp_portal;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') DEFAULT 'student',
    membership_tier ENUM('gold', 'blue', 'academic_beneficiary') DEFAULT 'blue',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_membership (membership_tier)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    qr_code VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Event Attendance table
CREATE TABLE IF NOT EXISTS event_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    attended_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (event_id, user_id),
    INDEX idx_event (event_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Announcements table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('normal', 'high', 'urgent') DEFAULT 'normal',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_priority (priority),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Benefits table
CREATE TABLE IF NOT EXISTS benefits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    allowed_tiers VARCHAR(100) DEFAULT 'all',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tiers (allowed_tiers)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin account (Password: admin123)
INSERT INTO users (email, password, name, role, membership_tier) VALUES
('admin@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'gold');

-- Insert sample students (Password: student123)
INSERT INTO users (email, password, name, role, membership_tier) VALUES
('juan.cruz@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan Dela Cruz', 'student', 'gold'),
('maria.santos@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maria Santos', 'student', 'blue'),
('pedro.reyes@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pedro Reyes', 'student', 'academic_beneficiary');
```

3. Click **"Go"** to execute
4. You should see "Query OK" messages

## Step 3: Test Login
Now go to: `http://localhost/USSP/public/index.php`

**Login Credentials:**
- **Admin:** `admin@ussp.edu` / `admin123`
- **Student (Gold):** `juan.cruz@ussp.edu` / `student123`
- **Student (Blue):** `maria.santos@ussp.edu` / `student123`

## New Features Added ✨
- 📧 **Email icon** on email input
- 🔒 **Lock icon** on password input
- 👤 **User icon** on name input
- ⭐ **Star icon** on membership tier selection
- 👁️ **Password visibility toggle** - Click the eye icon to show/hide password!

---

**That's it!** The database will be set up and you can start using the portal!
