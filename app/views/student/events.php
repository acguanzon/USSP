<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Unor SSG Portal</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">Unor SSG Portal</div>
            <ul class="navbar-nav">
                <li><a href="<?php echo SITE_URL; ?>/student/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="<?php echo SITE_URL; ?>/student/events" class="nav-link active">Events</a></li>
                <li><a href="<?php echo SITE_URL; ?>/student/announcements" class="nav-link">Announcements</a></li>
                <li><a href="<?php echo SITE_URL; ?>/student/benefits" class="nav-link">Benefits</a></li>
                <li><a href="<?php echo SITE_URL; ?>/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <h1 style="margin-bottom: 2rem;">Upcoming Events</h1>
        
        <div class="grid grid-2">
            <?php if (empty($events)): ?>
                <div class="card">
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No upcoming events</p>
                </div>
            <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                                    <strong><span class="icon icon-calendar icon-sm" style="margin-right: 0.5rem;"></span>Date:</strong> <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                                </p>
                                <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                                    <strong><span class="icon icon-location icon-sm" style="margin-right: 0.5rem;"></span>Location:</strong> <?php echo htmlspecialchars($event['location']); ?>
                                </p>
                                <?php 
                                // Check if student has already applied
                                $hasApplied = isset($event['has_attended']) && $event['has_attended'];
                                ?>
                                <?php if ($hasApplied): ?>
                                    <button class="btn btn-outline" style="width: 100%; cursor: not-allowed; opacity: 0.6;" disabled>
                                        <span class="icon-checkmark">✓</span> Already Applied
                                    </button>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/student/apply-event/<?php echo $event['id']; ?>" 
                                       class="btn btn-primary" 
                                       style="width: 100%; display: block; text-align: center;">
                                        Apply Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/../assets/js/main.js"></script>
</body>
</html>
