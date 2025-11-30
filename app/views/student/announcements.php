<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - Unor SSG Portal</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">Unor SSG Portal</div>
            <ul class="navbar-nav">
                <li><a href="/student/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="/student/events" class="nav-link">Events</a></li>
                <li><a href="/student/announcements" class="nav-link active">Announcements</a></li>
                <li><a href="/student/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <h1 style="margin-bottom: 2rem;">Campus Announcements</h1>
        
        <div class="grid">
            <?php if (empty($announcements)): ?>
                <div class="card">
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No announcements available</p>
                </div>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <div class="card">
                        <div class="card-header">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                                <?php if ($announcement['priority'] !== 'normal'): ?>
                                    <span class="alert alert-info" style="display: inline-block; padding: 0.25rem 0.75rem; margin: 0;">
                                        <?php echo strtoupper($announcement['priority']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
                        </div>
                        <div class="card-footer">
                            <small style="color: var(--text-muted);">
                                Posted on <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
