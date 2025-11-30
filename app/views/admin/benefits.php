<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Benefits - Unor SSG Portal</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .table td, .table th {
            padding: 0.75rem 1rem !important;
            font-size: 0.9rem;
            vertical-align: middle;
        }
        .table th {
            font-size: 0.875rem;
            font-weight: 600;
        }
        .btn {
            padding: 0.4rem 0.75rem !important;
            font-size: 0.875rem !important;
        }
        .membership-badge {
            font-size: 0.7rem !important;
            padding: 0.2rem 0.5rem !important;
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
                <li><a href="<?php echo SITE_URL; ?>/admin/benefits" class="nav-link active">Benefits</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/students" class="nav-link">Students</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/carousel" class="nav-link">Homepage Banner</a></li>
                <li><a href="<?php echo SITE_URL; ?>/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Student Benefits</h1>
            <button onclick="openModal('createBenefitModal')" class="btn btn-primary">+ Add Benefit</button>
        </div>
        
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Benefit Title</th>
                        <th>Description</th>
                        <th>Membership Tiers</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($benefits)): ?>
                        <tr>
                            <td colspan="4" class="text-center" style="padding: 2rem; color: var(--text-muted);">
                                No benefits found. Add your first benefit!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($benefits as $benefit): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($benefit['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($benefit['description'], 0, 100)); ?>...</td>
                                <td>
                                    <?php 
                                    $tiers = $benefit['allowed_tiers'] === 'all' ? ['All Members'] : explode(',', $benefit['allowed_tiers']);
                                    foreach ($tiers as $tier): 
                                        $badgeClass = '';
                                        if ($tier === 'gold') $badgeClass = 'badge-gold';
                                        elseif ($tier === 'blue') $badgeClass = 'badge-blue';
                                        elseif ($tier === 'academic_beneficiary') $badgeClass = 'badge-academic';
                                    ?>
                                        <span class="membership-badge <?php echo $badgeClass; ?>" style="margin-right: 0.5rem;">
                                            <?php echo ucfirst(str_replace('_', ' ', $tier)); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <button onclick="confirmDelete(<?php echo $benefit['id']; ?>)" class="btn btn-danger">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Create Benefit Modal -->
    <div id="createBenefitModal" class="modal">
        <div class="modal-content">
            <h2>Add New Benefit</h2>
            <form action="<?php echo SITE_URL; ?>/admin/create-benefit" method="POST">
                <div class="form-group">
                    <label for="title" class="form-label">Benefit Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" required></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Allowed Membership Tiers</label>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.5rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="all" onchange="toggleTierCheckboxes(this)" checked style="cursor: pointer;">
                            <span class="membership-badge" style="margin: 0; background: var(--text-muted);">All Members</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="gold" class="tier-checkbox" disabled style="cursor: pointer;">
                            <span class="membership-badge badge-gold" style="margin: 0;">Gold Membership</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="blue" class="tier-checkbox" disabled style="cursor: pointer;">
                            <span class="membership-badge badge-blue" style="margin: 0;">Blue Membership</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="allowed_tiers[]" value="academic_beneficiary" class="tier-checkbox" disabled style="cursor: pointer;">
                            <span class="membership-badge badge-academic" style="margin: 0;">Academic Beneficiary</span>
                        </label>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Add Benefit</button>
                    <button type="button" onclick="closeModal('createBenefitModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <h2>Confirm Deletion</h2>
            <p>Are you sure you want to delete this benefit? This action cannot be undone.</p>
            <div style="display: flex; margin-top: 1.5rem; justify-content: space-between;">
                <button onclick="closeModal('deleteModal')" class="btn btn-outline">Cancel</button>
                <form id="deleteForm" method="GET" action="" style="margin: 0;">
                    <button type="submit" class="btn btn-danger">Delete Benefit</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/../assets/js/main.js"></script>
    <script>
        function toggleTierCheckboxes(checkbox) {
            const tierCheckboxes = document.querySelectorAll('.tier-checkbox');
            tierCheckboxes.forEach(cb => {
                cb.disabled = checkbox.checked;
                if (checkbox.checked) cb.checked = false;
            });
        }

        function confirmDelete(id) {
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = `<?php echo SITE_URL; ?>/admin/delete-benefit/${id}`;
            openModal('deleteModal');
        }
    </script>
</body>
</html>
