<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - USSP Portal</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Portal</div>
            <ul class="navbar-nav">
                <li><a href="/student/dashboard" class="nav-link active">Dashboard</a></li>
                <li><a href="/student/events" class="nav-link">Events</a></li>
                <li><a href="/student/announcements" class="nav-link">Announcements</a></li>
                <li><a href="/student/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="zigzag-pattern" style="top: 80px;"></div>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <!-- Welcome Section with Membership Badge -->
        <div class="card" style="background: var(--gradient-primary); margin-bottom: 2rem;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="margin-bottom: 0.5rem;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
                        <p style="opacity: 0.9;">Explore events, announcements, and benefits tailored for you</p>
                    </div>
                    <div>
                        <?php 
                        $tierBadgeClass = 'badge-blue';
                        $tierName = 'Blue Membership';
                        if ($membershipTier === 'gold') {
                            $tierBadgeClass = 'badge-gold';
                            $tierName = 'Gold Membership';
                        } elseif ($membershipTier === 'academic_beneficiary') {
                            $tierBadgeClass = 'badge-academic';
                            $tierName = 'Academic Beneficiary';
                        }
                        ?>
                        <div class="membership-badge <?php echo $tierBadgeClass; ?>" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                            ⭐ <?php echo $tierName; ?>
                        </div>
                        <button onclick="showMyQRCode()" class="btn btn-outline" style="margin-top: 1rem; width: 100%;">
                            View My QR Code
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Upcoming Events -->
        <div class="mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2>Upcoming Events</h2>
                <a href="/student/events" class="btn btn-secondary">View All</a>
            </div>
            
            <div class="grid grid-3">
                <?php if (empty($upcomingEvents)): ?>
                    <div class="card">
                        <p style="color: var(--text-muted); text-align: center;">No upcoming events</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($upcomingEvents, 0, 3) as $event): ?>
                        <div class="card">
                            <div class="card-header">
                                <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                            </div>
                            <div class="card-body">
                                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    📅 <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                                </p>
                                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 1rem;">
                                    📍 <?php echo htmlspecialchars($event['location']); ?>
                                </p>
                                <?php 
                                // Check if student has already applied
                                $hasApplied = isset($event['has_attended']) && $event['has_attended'];
                                ?>
                                <?php if ($hasApplied): ?>
                                    <button class="btn btn-outline" style="width: 100%; cursor: not-allowed; opacity: 0.6;" disabled>
                                        ✓ Already Applied
                                    </button>
                                <?php else: ?>
                                    <a href="/student/apply-event/<?php echo $event['id']; ?>" 
                                       class="btn btn-primary" 
                                       style="width: 100%; display: block; text-align: center;"
                                       onclick="return confirm('Apply for this event?')">
                                        Apply Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Announcements -->
        <div class="mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2>Recent Announcements</h2>
                <a href="/student/announcements" class="btn btn-secondary">View All</a>
            </div>
            
            <div class="grid">
                <?php foreach ($recentAnnouncements as $announcement): ?>
                    <div class="card">
                        <div class="card-header">
                            <h4><?php echo htmlspecialchars($announcement['title']); ?></h4>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 150))); ?>...</p>
                            <small style="color: var(--text-muted);">
                                <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Your Benefits -->
        <div class="mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2>Your Benefits</h2>
                <a href="/student/benefits" class="btn btn-secondary">View All</a>
            </div>
            
            <div class="grid grid-2">
                <?php if (empty($benefits)): ?>
                    <div class="card">
                        <p style="color: var(--text-muted); text-align: center;">No benefits available</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($benefits, 0, 4) as $benefit): ?>
                        <div class="card">
                            <div class="card-header">
                                <h4><?php echo htmlspecialchars($benefit['title']); ?></h4>
                            </div>
                            <div class="card-body">
                                <p><?php echo htmlspecialchars($benefit['description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Student QR Code Modal -->
    <div id="studentQRModal" class="modal">
        <div class="modal-content">
            <h2 class="text-center">My Student QR Code</h2>
            <div class="qr-code-container">
                <div id="studentQRcode"></div>
            </div>
            <p class="text-center" style="color: var(--text-muted); margin-top: 1rem;">
                Show this QR code to mark your attendance at events
            </p>
            <div class="text-center">
                <button onclick="closeModal('studentQRModal')" class="btn btn-primary">Close</button>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
    <script>
        function showMyQRCode() {
            const qrData = JSON.stringify({
                user_id: <?php echo $_SESSION['user_id']; ?>,
                name: '<?php echo addslashes($_SESSION['user_name']); ?>',
                membership_tier: '<?php echo $membershipTier; ?>'
            });
            generateQRCode('studentQRcode', qrData);
            openModal('studentQRModal');
        }
    </script>
</body>
</html>
