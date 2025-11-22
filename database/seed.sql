-- USSP Portal - Sample Data
-- Seed database with initial data for testing

USE ussp_portal;

-- Insert default admin account
-- Password: admin123
INSERT INTO users (email, password, name, role, membership_tier) VALUES
('admin@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'gold');

-- Insert sample students with different membership tiers
-- Password for all: student123
INSERT INTO users (email, password, name, role, membership_tier) VALUES
('juan.cruz@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan Dela Cruz', 'student', 'gold'),
('maria.santos@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maria Santos', 'student', 'blue'),
('pedro.reyes@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pedro Reyes', 'student', 'academic_beneficiary'),
('ana.garcia@ussp.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana Garcia', 'student', 'gold');

-- Insert sample events
INSERT INTO events (title, description, event_date, location, qr_code) VALUES
('University Foundation Day', 'Celebrate the founding anniversary of our university with cultural performances, exhibits, and activities.', '2025-12-15', 'University Quadrangle', '/assets/qrcodes/event_1.txt'),
('STEM Innovation Summit 2025', 'A gathering of students, educators, and industry leaders to showcase innovative STEM projects and research.', '2025-12-20', 'Science Building Auditorium', '/assets/qrcodes/event_2.txt'),
('Career Fair 2025', 'Meet potential employers and explore career opportunities in various industries.', '2025-12-28', 'Gymnasium', '/assets/qrcodes/event_3.txt');

-- Insert sample announcements
INSERT INTO announcements (title, content, priority) VALUES
('Holiday Break Schedule', 'The university will be closed from December 24-26 for the holiday break. Classes will resume on December 27. Have a safe and happy holiday!', 'normal'),
('Library Extended Hours', 'The library will be open until 10 PM starting next week to accommodate students preparing for final examinations.', 'high'),
('New WiFi Network Available', 'A new high-speed WiFi network "USSP-FastNet" is now available across campus. Use your student credentials to connect.', 'normal'),
('Scholarship Applications Open', 'Applications for the 2026 academic scholarship program are now open. Deadline: January 15, 2026. Visit the registrar''s office for more information.', 'urgent');

-- Insert sample benefits
INSERT INTO benefits (title, description, allowed_tiers) VALUES
('Free Campus WiFi', 'Unlimited high-speed internet access across all campus facilities.', 'all'),
('Library Access 24/7', 'Gold members get round-the-clock access to the university library and study rooms.', 'gold'),
('Free Printing Credits', 'Blue and Gold members receive 500 free printing credits per semester.', 'blue,gold'),
('Academic Support Tutoring', 'Academic Beneficiaries receive free one-on-one tutoring sessions in core subjects.', 'academic_beneficiary'),
('Exclusive Career Mentorship', 'Gold members are matched with industry professionals for career guidance and networking.', 'gold'),
('Transportation Subsidy', 'Academic Beneficiaries receive monthly transportation allowance.', 'academic_beneficiary'),
('Gym Membership', 'Full access to university sports facilities and fitness center for all Blue and Gold members.', 'blue,gold'),
('Research Grant Priority', 'Academic Beneficiaries and Gold members get priority consideration for research grant applications.', 'gold,academic_beneficiary');

-- Note: QR code data files
-- Event QR codes will be generated when events are created through the admin panel
-- For now, create placeholder files that will be replaced

-- Create sample attendance records (optional)
INSERT INTO event_attendance (event_id, user_id) VALUES
(1, 2), -- Juan attended Foundation Day
(1, 3), -- Maria attended Foundation Day
(2, 2), -- Juan attended STEM Summit
(2, 4); -- Pedro attended STEM Summit
