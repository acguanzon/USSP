<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Benefits - USSP Portal</title>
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
                <li><a href="/admin/announcements" class="nav-link">Announcements</a></li>
                <li><a href="/admin/benefits" class="nav-link active">Benefits</a></li>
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
                                    <a href="/admin/delete-benefit/<?php echo $benefit['id']; ?>" 
                                       onclick="return confirmDelete('Delete this benefit?')" 
                                       class="btn btn-danger" style="padding: 0.5rem 1rem;">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div id="createBenefitModal" class="modal">
        <div class="modal-content">
            <h2>Add New Benefit</h2>
            <form action="/admin/create-benefit" method="POST">
                <div class="form-group">
                    <label for="title" class="form-label">Benefit Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Available to Membership Tiers</label>
                    <div style="padding: 1rem; background: var(--bg-card); border-radius: var(--radius-sm);">
                        <div style="margin-bottom: 0.5rem;">
                            <input type="checkbox" id="tier_all" name="allowed_tiers" value="all" onchange="toggleTierCheckboxes(this)">
                            <label for="tier_all" style="margin-left: 0.5rem;">All Tiers</label>
                        </div>
                        <div style="margin-bottom: 0.5rem;">
                            <input type="checkbox" class="tier-checkbox" id="tier_gold" name="allowed_tiers[]" value="gold">
                            <label for="tier_gold" style="margin-left: 0.5rem;">Gold Membership</label>
                        </div>
                        <div style="margin-bottom: 0.5rem;">
                            <input type="checkbox" class="tier-checkbox" id="tier_blue" name="allowed_tiers[]" value="blue">
                            <label for="tier_blue" style="margin-left: 0.5rem;">Blue Membership</label>
                        </div>
                        <div>
                            <input type="checkbox" class="tier-checkbox" id="tier_academic" name="allowed_tiers[]" value="academic_beneficiary">
                            <label for="tier_academic" style="margin-left: 0.5rem;">Academic Beneficiary</label>
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Add Benefit</button>
                    <button type="button" onclick="closeModal('createBenefitModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
    <script>
        function toggleTierCheckboxes(checkbox) {
            const tierCheckboxes = document.querySelectorAll('.tier-checkbox');
            tierCheckboxes.forEach(cb => {
                cb.disabled = checkbox.checked;
                if (checkbox.checked) cb.checked = false;
            });
        }
    </script>
</body>
</html>
