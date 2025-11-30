<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Unor SSG Portal</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="/admin/dashboard" class="nav-link active">Dashboard</a></li>
                <li><a href="/admin/events" class="nav-link">Events</a></li>
                <li><a href="/admin/announcements" class="nav-link">Announcements</a></li>
                <li><a href="/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/admin/students" class="nav-link">Students</a></li>
                <li><a href="/admin/carousel" class="nav-link">Homepage Banner</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="zigzag-pattern" style="top: 80px;"></div>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        ?>
        
        <div style="margin-bottom: 2rem;">
            <h1>Admin Dashboard</h1>
            <p style="color: var(--text-secondary);">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_events']; ?></div>
                <div class="stat-label">Total Events</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_announcements']; ?></div>
                <div class="stat-label">Announcements</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_benefits']; ?></div>
                <div class="stat-label">Student Benefits</div>
            </div>
        </div>
        
        <!-- Upcoming Events -->
        <div class="grid grid-2" style="margin-top: 2rem;">
            <div class="card">
                <div class="card-header">
                    <h3>Upcoming Events</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($stats['upcoming_events'])): ?>
                        <p style="color: var(--text-muted);">No upcoming events</p>
                    <?php else: ?>
                        <?php foreach ($stats['upcoming_events'] as $event): ?>
                            <div style="padding: 1rem 0; border-bottom: 1px solid var(--glass-border);">
                                <h4 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($event['title']); ?></h4>
                                <p style="color: var(--text-secondary); font-size: 0.875rem;">
                                    📅 <?php echo date('F j, Y', strtotime($event['event_date'])); ?> | 
                                    📍 <?php echo htmlspecialchars($event['location']); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="/admin/events" class="btn btn-secondary">Manage Events</a>
                </div>
            </div>
            
            <!-- Recent Announcements -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Announcements</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($stats['recent_announcements'])): ?>
                        <p style="color: var(--text-muted);">No recent announcements</p>
                    <?php else: ?>
                        <?php foreach ($stats['recent_announcements'] as $announcement): ?>
                            <div style="padding: 1rem 0; border-bottom: 1px solid var(--glass-border);">
                                <h4 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($announcement['title']); ?></h4>
                                <p style="color: var(--text-secondary); font-size: 0.875rem;">
                                    <?php echo substr(htmlspecialchars($announcement['content']), 0, 100); ?>...
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="/admin/announcements" class="btn btn-secondary">Manage Announcements</a>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card" style="margin-top: 2rem; background: transparent; border: none; box-shadow: none; padding: 0;">
            <div class="card-header" style="background: var(--glass-bg); border-radius: 16px 16px 0 0; padding: 1rem 1.5rem; margin-bottom: 1rem; border: 1px solid var(--glass-border);">
                <h3 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">⚡ Quick Actions</h3>
            </div>
            
            <div class="grid grid-2" style="gap: 1.5rem;">
                <!-- Create Event (Purple) -->
                <a href="<?= SITE_URL ?>/admin/events" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem; border-radius: 12px; color: white; text-align: center; transition: transform 0.2s;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📅</div>
                        <h3 style="margin: 0;">Create Event</h3>
                    </div>
                </a>
                
                <!-- Add Student (Green) -->
                <a href="<?= SITE_URL ?>/admin/add-student" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #0ba360 0%, #3cba92 100%); padding: 2rem; border-radius: 12px; color: white; text-align: center; transition: transform 0.2s;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">👤+</div>
                        <h3 style="margin: 0;">Add Student</h3>
                    </div>
                </a>
                
                <!-- Post Announcement (Cyan/Blue) -->
                <a href="<?= SITE_URL ?>/admin/announcements" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #00c6fb 0%, #005bea 100%); padding: 2rem; border-radius: 12px; color: white; text-align: center; transition: transform 0.2s;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📢</div>
                        <h3 style="margin: 0;">Post Announcement</h3>
                    </div>
                </a>
                
                <!-- QR Scanner (Yellow/Orange) -->
                <a href="<?= SITE_URL ?>/admin/qr-scanner" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); padding: 2rem; border-radius: 12px; color: white; text-align: center; transition: transform 0.2s;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📷</div>
                        <h3 style="margin: 0;">QR Scanner</h3>
                    </div>
                </a>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
