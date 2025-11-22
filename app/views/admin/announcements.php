<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements - USSP Portal</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="/admin/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="/admin/events" class="nav-link">Events</a></li>
                <li><a href="/admin/announcements" class="nav-link active">Announcements</a></li>
                <li><a href="/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/admin/students" class="nav-link">Students</a></li>
                <li><a href="/admin/students" class="nav-link">Students</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Announcements</h1>
            <button onclick="openModal('createAnnouncementModal')" class="btn btn-primary">+ Create Announcement</button>
        </div>
        
        <div class="grid">
            <?php if (empty($announcements)): ?>
                <div class="card text-center">
                    <p style="color: var(--text-muted); padding: 2rem;">No announcements found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                            <span class="badge-<?php echo $announcement['priority']; ?>" style="padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                <?php echo strtoupper($announcement['priority']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
                            <small style="color: var(--text-muted);">
                                Posted: <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                            </small>
                        </div>
                        <div class="card-footer">
                            <a href="/admin/delete-announcement/<?php echo $announcement['id']; ?>" 
                               onclick="return confirmDelete('Delete this announcement?')" 
                               class="btn btn-danger">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <div id="createAnnouncementModal" class="modal">
        <div class="modal-content">
            <h2>Create New Announcement</h2>
            <form action="/admin/create-announcement" method="POST">
                <div class="form-group">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="content" class="form-label">Content</label>
                    <textarea id="content" name="content" class="form-control" rows="6" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="priority" class="form-label">Priority</label>
                    <select id="priority" name="priority" class="form-control" style="background: rgba(30, 27, 43, 0.8); color: white;">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements - USSP Portal</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="/admin/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="/admin/events" class="nav-link">Events</a></li>
                <li><a href="/admin/announcements" class="nav-link active">Announcements</a></li>
                <li><a href="/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Announcements</h1>
            <button onclick="openModal('createAnnouncementModal')" class="btn btn-primary">+ Create Announcement</button>
        </div>
        
        <div class="grid">
            <?php if (empty($announcements)): ?>
                <div class="card text-center">
                    <p style="color: var(--text-muted); padding: 2rem;">No announcements found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                            <span class="badge-<?php echo $announcement['priority']; ?>" style="padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                <?php echo strtoupper($announcement['priority']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
                            <small style="color: var(--text-muted);">
                                Posted: <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                            </small>
                        </div>
                        <div class="card-footer">
                            <a href="/admin/delete-announcement/<?php echo $announcement['id']; ?>" 
                               onclick="return confirmDelete('Delete this announcement?')" 
                               class="btn btn-danger">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <div id="createAnnouncementModal" class="modal">
        <div class="modal-content">
            <h2>Create New Announcement</h2>
            <form action="/admin/create-announcement" method="POST">
                <div class="form-group">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="content" class="form-label">Content</label>
                    <textarea id="content" name="content" class="form-control" rows="6" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="priority" class="form-label">Priority</label>
                    <select id="priority" name="priority" class="form-control" style="background: rgba(30, 27, 43, 0.8); color: white;">
                        <option value="normal" style="background: rgba(30, 27, 43, 0.95); color: white;">Normal</option>
                        <option value="high" style="background: rgba(30, 27, 43, 0.95); color: white;">High</option>
                        <option value="urgent" style="background: rgba(30, 27, 43, 0.95); color: white;">Urgent</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Allowed Membership Tiers</label>
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="allowed_tiers[]" value="gold" checked>
                            <span class="membership-badge badge-gold" style="font-size: 0.875rem;">🟡 Gold</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="allowed_tiers[]" value="blue" checked>
                            <span class="membership-badge badge-blue" style="font-size: 0.875rem;">🔵 Blue</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="allowed_tiers[]" value="academic_beneficiary" checked>
                            <span class="membership-badge badge-academic" style="font-size: 0.875rem;">🟢 Academic</span>
                        </label>
                    </div>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Select all tiers to show announcement to everyone</small>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Post Announcement</button>
                    <button type="button" onclick="closeModal('createAnnouncementModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
