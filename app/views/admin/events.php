<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - USSP Portal</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="/admin/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="/admin/events" class="nav-link active">Events</a></li>
                <li><a href="/admin/announcements" class="nav-link">Announcements</a></li>
                <li><a href="/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/admin/students" class="nav-link">Students</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        ?>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Events</h1>
            <button onclick="openModal('createEventModal')" class="btn btn-primary">+ Create Event</button>
        </div>
        
        <!-- Events Table -->
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Allowed Tiers</th>
                        <th>QR Code</th>
                        <th>Applicants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($events)): ?>
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 2rem; color: var(--text-muted);">
                                No events found. Create your first event!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($events as $event): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($event['title']); ?></strong></td>
                                <td><?php echo date('M j, Y', strtotime($event['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars($event['location']); ?></td>
                                <td>
                                    <?php 
                                    $allowedTiers = $event['allowed_tiers'] ?? 'all';
                                    if ($allowedTiers === 'all' || empty($allowedTiers)) {
                                        echo '<span style="color: var(--text-muted); font-size: 0.875rem;">All Members</span>';
                                    } else {
                                        $tiers = explode(',', $allowedTiers);
                                        foreach ($tiers as $tier) {
                                            $tier = trim($tier);
                                            $badgeClass = $tier === 'gold' ? 'badge-gold' : ($tier === 'blue' ? 'badge-blue' : 'badge-academic');
                                            $tierName = $tier === 'academic_beneficiary' ? 'Academic' : ucfirst($tier);
                                            echo '<span class="membership-badge ' . $badgeClass . '" style="margin-right: 0.25rem; font-size: 0.75rem; padding: 0.25rem 0.5rem;">' . $tierName . '</span>';
                                        }
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button onclick="showQRCode(<?php echo $event['id']; ?>)" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                                        View QR
                                    </button>
                                </td>
                                <td>
                                    <a href="/admin/event-attendance/<?php echo $event['id']; ?>" class="btn btn-outline" style="padding: 0.5rem 1rem;">
                                        View
                                    </a>
                                </td>
                                <td>
                                    <a href="/admin/delete-event/<?php echo $event['id']; ?>" 
                                       onclick="return confirmDelete('Delete this event?')" 
                                       class="btn btn-danger" style="padding: 0.5rem 1rem;">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Create Event Modal -->
    <div id="createEventModal" class="modal">
        <div class="modal-content">
            <h2>Create New Event</h2>
            <form action="/admin/create-event" method="POST">
                <div class="form-group">
                    <label for="title" class="form-label">Event Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="event_date" class="form-label">Event Date</label>
                    <input type="date" id="event_date" name="event_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Allowed Membership Tiers</label>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.5rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="gold" checked style="cursor: pointer;">
                            <span class="membership-badge badge-gold" style="margin: 0;">Gold Membership</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="blue" checked style="cursor: pointer;">
                            <span class="membership-badge badge-blue" style="margin: 0;">Blue Membership</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="academic_beneficiary" checked style="cursor: pointer;">
                            <span class="membership-badge badge-academic" style="margin: 0;">Academic Beneficiary</span>
                        </label>
                    </div>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                        Select which membership tiers can access this event. All are selected by default.
                    </small>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Create Event</button>
                    <button type="button" onclick="closeModal('createEventModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- QR Code Modal -->
    <div id="qrCodeModal" class="modal">
        <div class="modal-content">
            <h2 class="text-center">Event QR Code</h2>
            <div class="qr-code-container">
                <div id="qrcode"></div>
            </div>
            <p class="text-center" style="color: var(--text-muted); margin-top: 1rem;">
                Scan this QR code to mark attendance
            </p>
            <div class="text-center">
                <button onclick="closeModal('qrCodeModal')" class="btn btn-primary">Close</button>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
    <script>
        function showQRCode(eventId) {
            const qrData = JSON.stringify({ event_id: eventId, type: 'event_attendance' });
            generateQRCode('qrcode', qrData);
            openModal('qrCodeModal');
        }
    </script>
</body>
</html>
