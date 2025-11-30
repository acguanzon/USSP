<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Benefits - Unor SSG Portal</title>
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
                <li><a href="/student/announcements" class="nav-link">Announcements</a></li>
                <li><a href="/student/benefits" class="nav-link active">Benefits</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <div style="margin-bottom: 2rem;">
            <h1>My Student Benefits</h1>
            <p style="color: var(--text-secondary);">
                Benefits available for your 
                <?php 
                $tierName = 'Blue Membership';
                $tierBadgeClass = 'badge-blue';
                if (User::getMembershipTier() === 'gold') {
                    $tierName = 'Gold Membership';
                    $tierBadgeClass = 'badge-gold';
                } elseif (User::getMembershipTier() === 'academic_beneficiary') {
                    $tierName = 'Academic Beneficiary';
                    $tierBadgeClass = 'badge-academic';
                }
                ?>
                <span class="membership-badge <?php echo $tierBadgeClass; ?>" style="font-size: 0.875rem;">
                    <?php echo $tierName; ?>
                </span>
                membership
            </p>
        </div>
        
        <div class="grid grid-2">
            <?php if (empty($benefits)): ?>
                <div class="card">
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">
                        No benefits available for your membership tier
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($benefits as $benefit): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3><span class="icon icon-gift icon-sm" style="margin-right: 0.5rem;"></span><?php echo htmlspecialchars($benefit['title']); ?></h3>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars($benefit['description'])); ?></p>
                        </div>
                        <div class="card-footer">
                            <?php if ($benefit['allowed_tiers'] === 'all'): ?>
                                <span style="color: var(--accent-cyan); font-size: 0.875rem;"><span class="icon-checkmark">✓</span> Available to all members</span>
                            <?php else: ?>
                                <?php 
                                $allowedTiers = explode(',', $benefit['allowed_tiers']);
                                foreach ($allowedTiers as $tier): 
                                    $badgeClass = '';
                                    if ($tier === 'gold') $badgeClass = 'badge-gold';
                                    elseif ($tier === 'blue') $badgeClass = 'badge-blue';
                                    elseif ($tier === 'academic_beneficiary') $badgeClass = 'badge-academic';
                                ?>
                                    <span class="membership-badge <?php echo $badgeClass; ?>" style="margin-right: 0.5rem; font-size: 0.75rem;">
                                        <?php echo ucfirst(str_replace('_', ' ', $tier)); ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
