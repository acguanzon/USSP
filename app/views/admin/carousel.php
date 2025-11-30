<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Homepage Banner - Unor SSG Portal</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .slide-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .slide-card:hover img {
            transform: scale(1.05);
        }
        .btn-danger:hover {
            background-color: #dc3545;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="<?php echo SITE_URL; ?>/admin/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/events" class="nav-link">Events</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/announcements" class="nav-link">Announcements</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/students"  class="nav-link">Students</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/carousel" class="nav-link active">Homepage Banner</a></li>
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
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Homepage Banners Slider</h1>
            <button onclick="openModal('uploadSlideModal')" class="btn btn-primary">+ Upload New Slide</button>
        </div>
        
        <!-- Current Slides -->
        <div class="card">
            <div class="card-header">
                <h3>Current Homepage Banners</h3>
            </div>
            <div class="card-body">
                <?php if (empty($slides)): ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">
                        No carousel slides found. Upload your first slide to get started.
                    </p>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem;">
                        <?php foreach ($slides as $slide): ?>
                            <div class="card slide-card" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); transition: transform 0.2s, box-shadow 0.2s; overflow: hidden;">
                                <div style="position: relative; width: 100%; height: 160px; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($slide['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($slide['title']); ?>"
                                         style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                                    <div class="slide-badge" style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; backdrop-filter: blur(4px);">
                                        #<?php echo $slide['display_order']; ?>
                                    </div>
                                </div>
                                <div class="card-body" style="padding: 1.25rem;">
                                    <h4 style="margin: 0 0 0.5rem 0; font-size: 1.1rem; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($slide['title']); ?></h4>
                                    <p style="color: rgba(255, 255, 255, 0.6); font-size: 0.85rem; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                                        <span style="display: inline-block; width: 8px; height: 8px; background: #4caf50; border-radius: 50%;"></span>
                                        Added <?php echo date('M j, Y', strtotime($slide['created_at'])); ?>
                                    </p>
                                </div>
                                <div class="card-footer" style="padding: 1rem; border-top: 1px solid rgba(255, 255, 255, 0.05); background: rgba(0, 0, 0, 0.2);">
                                    <button onclick="confirmDelete(<?php echo $slide['id']; ?>)" 
                                            class="btn btn-danger" 
                                            style="width: 100%; padding: 0.6rem; font-size: 0.9rem; border-radius: 6px; transition: all 0.2s;">
                                        Delete Banner
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Upload Slide Modal -->
    <div id="uploadSlideModal" class="modal">
        <div class="modal-content">
            <h2>Upload New Homepage Banner</h2>
            <form action="<?php echo SITE_URL; ?>/admin/carousel/upload" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title" class="form-label">Slide Title</label>
                    <input type="text" id="title" name="title" class="form-control" required 
                           placeholder="Enter a descriptive title">
                </div>
                
                <div class="form-group">
                    <label for="image" class="form-label">Image File</label>
                    <input type="file" id="image" name="image" class="form-control" 
                           accept="image/jpeg,image/jpg,image/png,image/gif" required>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                        Accepted formats: JPG, PNG, GIF. Maximum size: 5MB. Recommended dimensions: 1200x400px
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="display_order" class="form-label">Display Order</label>
                    <input type="number" id="display_order" name="display_order" class="form-control" 
                           min="0" value="<?php echo count($slides); ?>" 
                           placeholder="0">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                        Lower numbers appear first. Leave as-is to add to the end.
                    </small>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary">Upload Slide</button>
                    <button type="button" onclick="closeModal('uploadSlideModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <h2>Confirm Deletion</h2>
            <p>Are you sure you want to delete this slide? This action cannot be undone.</p>
            <div style="display: flex; margin-top: 1.5rem; justify-content: space-between;">
                <button onclick="closeModal('deleteModal')" class="btn btn-outline">Cancel</button>
                <form id="deleteForm" method="GET" action="" style="margin: 0;">
                    <button type="submit" class="btn btn-danger">Delete Slide</button>
                </form>
            </div>
        </div>
    </div>
    
    
    <script src="<?php echo SITE_URL; ?>/../assets/js/main.js"></script>
    <script>
        function confirmDelete(id) {
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = `<?php echo SITE_URL; ?>/admin/carousel/delete/${id}`;
            openModal('deleteModal');
        }
    </script>
</body>
</html>
