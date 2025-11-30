<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Applicants - <?php echo htmlspecialchars($event['title']); ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Compact Table Styling */
        .table {
            border-collapse: collapse;
        }
        .table td, .table th {
            padding: 0.5rem 0.75rem !important;
            font-size: 0.875rem;
            vertical-align: middle;
            line-height: 1.3;
        }
        .table th {
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.6rem 0.75rem !important;
        }
        .table tbody tr {
            height: auto;
        }
        .btn {
            padding: 0.4rem 0.75rem !important;
            font-size: 0.8rem !important;
            line-height: 1.2;
        }
        .membership-badge {
            font-size: 0.7rem !important;
            padding: 0.2rem 0.5rem !important;
            line-height: 1;
        }
        .status-badge {
            font-size: 0.7rem !important;
            padding: 0.2rem 0.6rem !important;
            line-height: 1;
        }
        .action-buttons {
            display: flex;
            gap: 0.4rem;
        }
        .tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--glass-border);
        }
        .tab {
            padding: 0.75rem 1.5rem;
            background: transparent;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: var(--transition-fast);
            font-weight: 600;
        }
        .tab:hover {
            color: var(--text-primary);
        }
        .tab.active {
            color: var(--primary-violet);
            border-bottom-color: var(--primary-violet);
        }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-xl);
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #FCD34D;
        }
        .status-accepted {
            background: rgba(16, 185, 129, 0.2);
            color: #6EE7B7;
        }
        .status-rejected {
            background: rgba(239, 68, 68, 0.2);
            color: #FCA5A5;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="<?php echo SITE_URL; ?>/admin/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/events" class="nav-link active">Events</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/announcements" class="nav-link">Announcements</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/students"  class="nav-link">Students</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/carousel" class="nav-link">Homepage Banner</a></li>
                <li><a href="<?php echo SITE_URL; ?>/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div style="margin-bottom: 2rem;">
            <a href="<?php echo SITE_URL; ?>/admin/events" class="btn btn-outline" style="margin-bottom: 1rem;">← Back to Events</a>
            <h1>Event Applicants</h1>
            <div class="card" style="margin-top: 1rem;">
                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                <p style="color: var(--text-secondary);">
                    <strong>Date:</strong> <?php echo date('F j, Y', strtotime($event['event_date'])); ?><br>
                    <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?>
                </p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="filterByStatus('all', this)">All (<?php echo count($attendance); ?>)</button>
            <button class="tab" onclick="filterByStatus('pending', this)">Pending (<?php echo count(array_filter($attendance, fn($a) => ($a['status'] ?? 'pending') === 'pending')); ?>)</button>
            <button class="tab" onclick="filterByStatus('accepted', this)">Registered (<?php echo count(array_filter($attendance, fn($a) => ($a['status'] ?? 'pending') === 'accepted')); ?>)</button>
            <button class="tab" onclick="filterByStatus('rejected', this)">Rejected (<?php echo count(array_filter($attendance, fn($a) => ($a['status'] ?? 'pending') === 'rejected')); ?>)</button>
        </div>

        <!-- Search and Sort Controls -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 250px; margin: 0;">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email..." onkeyup="filterTable()">
                </div>
                <div class="form-group" style="min-width: 150px; margin: 0;">
                    <select id="sortSelect" class="form-control" onchange="sortTable()" style="background: rgba(30, 27, 43, 0.8); color: white;">
                        <option value="name-asc" style="background: rgba(30, 27, 43, 0.95); color: white;">Name (A-Z)</option>
                        <option value="name-desc" style="background: rgba(30, 27, 43, 0.95); color: white;">Name (Z-A)</option>
                        <option value="date-desc" style="background: rgba(30, 27, 43, 0.95); color: white;" selected>Latest First</option>
                        <option value="date-asc" style="background: rgba(30, 27, 43, 0.95); color: white;">Oldest First</option>
                        <option value="status" style="background: rgba(30, 27, 43, 0.95); color: white;">Status</option>
                        <option value="tier" style="background: rgba(30, 27, 43, 0.95); color: white;">Membership Tier</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Applicants Table -->
        <div class="card">
            <?php if (empty($attendance)): ?>
                <div class="text-center" style="padding: 3rem; color: var(--text-muted);">
                    <h3>No applicants yet</h3>
                    <p>When students register for this event, they will appear here.</p>
                </div>
            <?php else: ?>
                <table class="table" id="applicantsTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Membership Tier</th>
                            <th>Status</th>
                            <th>Applied At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance as $applicant): ?>
                            <?php $status = $applicant['status'] ?? 'pending'; ?>
                            <tr data-status="<?php echo $status; ?>">
                                <td><strong><?php echo htmlspecialchars($applicant['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($applicant['email']); ?></td>
                                <td>
                                    <?php 
                                    $tier = $applicant['membership_tier'];
                                    $badgeClass = $tier === 'gold' ? 'badge-gold' : ($tier === 'blue' ? 'badge-blue' : 'badge-academic');
                                    $tierName = $tier === 'academic_beneficiary' ? 'Academic' : ucfirst($tier);
                                    ?>
                                    <span class="membership-badge <?php echo $badgeClass; ?>" style="font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                                        <?php echo $tierName; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($status === 'pending'): ?>
                                        <span class="status-badge status-pending">🟡 Pending</span>
                                    <?php elseif ($status === 'accepted'): ?>
                                        <span class="status-badge status-accepted">✅ Registered</span>
                                    <?php else: ?>
                                        <span class="status-badge status-rejected">❌ Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($applicant['attended_at'])); ?></td>
                                <td>
                                    <?php if ($status === 'pending'): ?>
                                        <div class="action-buttons">
                                            <button onclick="confirmAccept(<?php echo $event['id']; ?>, <?php echo $applicant['user_id']; ?>, '<?php echo htmlspecialchars($applicant['name']); ?>')" 
                                               class="btn btn-primary">
                                                Accept
                                            </button>
                                            <button onclick="confirmReject(<?php echo $event['id']; ?>, <?php echo $applicant['user_id']; ?>, '<?php echo htmlspecialchars($applicant['name']); ?>')" 
                                               class="btn btn-danger">
                                                Reject
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.875rem;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                    <p class="text-center" style="color: var(--text-muted);">
                        Showing <span id="visibleCount"><?php echo count($attendance); ?></span> of <?php echo count($attendance); ?> applicants
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Accept Confirmation Modal -->
    <div id="acceptModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <h2>Confirm Accept</h2>
            <p id="acceptMessage">Are you sure you want to accept this applicant?</p>
            <div style="display: flex; margin-top: 1.5rem; justify-content: space-between;">
                <button onclick="closeModal('acceptModal')" class="btn btn-outline">Cancel</button>
                <a id="acceptLink" href="" class="btn btn-primary">Accept Applicant</a>
            </div>
        </div>
    </div>
    
    <!-- Reject Confirmation Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <h2>Confirm Reject</h2>
            <p id="rejectMessage">Are you sure you want to reject this applicant?</p>
            <div style="display: flex; margin-top: 1.5rem; justify-content: space-between;">
                <button onclick="closeModal('rejectModal')" class="btn btn-outline">Cancel</button>
                <a id="rejectLink" href="" class="btn btn-danger">Reject Applicant</a>
            </div>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/../assets/js/main.js"></script>
    <script>
        let currentStatusFilter = 'all';
        
        // Confirmation functions
        function confirmAccept(eventId, userId, userName) {
            const acceptLink = document.getElementById('acceptLink');
            const acceptMessage = document.getElementById('acceptMessage');
            acceptLink.href = `<?php echo SITE_URL; ?>/admin/accept-applicant/${eventId}/${userId}`;
            acceptMessage.textContent = `Accept "${userName}" for this event?`;
            openModal('acceptModal');
        }
        
        function confirmReject(eventId, userId, userName) {
            const rejectLink = document.getElementById('rejectLink');
            const rejectMessage = document.getElementById('rejectMessage');
            rejectLink.href = `<?php echo SITE_URL; ?>/admin/reject-applicant/${eventId}/${userId}`;
            rejectMessage.textContent = `Reject "${userName}" from this event?`;
            openModal('rejectModal');
        }
        
        // Tab filtering
        function filterByStatus(status, clickedElement) {
            currentStatusFilter = status;
            
            // Update active tab
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            clickedElement.classList.add('active');
            
            filterTable();
        }
        
        // Search and filter function
        function filterTable() {
            const searchInput = document.getElementById('searchInput');
            const filter = searchInput.value.toLowerCase();
            const table = document.getElementById('applicantsTable');
            const rows = table.getElementsByTagName('tr');
            let visibleCount = 0;
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const status = row.getAttribute('data-status');
                const name = row.cells[0].textContent.toLowerCase();
                const email = row.cells[1].textContent.toLowerCase();
                
                // Check status filter
                let statusMatch = currentStatusFilter === 'all' || status === currentStatusFilter;
                
                // Check search filter
                let searchMatch = name.includes(filter) || email.includes(filter);
                
                if (statusMatch && searchMatch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            }
            
            document.getElementById('visibleCount').textContent = visibleCount;
        }
        
        // Sort functionality
        function sortTable() {
            const sortSelect = document.getElementById('sortSelect');
            const sortValue = sortSelect.value;
            const table = document.getElementById('applicantsTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                let aValue, bValue;
                
                switch(sortValue) {
                    case 'name-asc':
                        aValue = a.cells[0].textContent.toLowerCase();
                        bValue = b.cells[0].textContent.toLowerCase();
                        return aValue.localeCompare(bValue);
                        
                    case 'name-desc':
                        aValue = a.cells[0].textContent.toLowerCase();
                        bValue = b.cells[0].textContent.toLowerCase();
                        return bValue.localeCompare(aValue);
                        
                    case 'date-asc':
                        aValue = a.cells[4].textContent;
                        bValue = b.cells[4].textContent;
                        return new Date(aValue) - new Date(bValue);
                        
                    case 'date-desc':
                        aValue = a.cells[4].textContent;
                        bValue = b.cells[4].textContent;
                        return new Date(bValue) - new Date(aValue);
                    
                    case 'status':
                        aValue = a.getAttribute('data-status');
                        bValue = b.getAttribute('data-status');
                        const statusOrder = {pending: 1, accepted: 2, rejected: 3};
                        return (statusOrder[aValue] || 0) - (statusOrder[bValue] || 0);
                        
                    case 'tier':
                        aValue = a.cells[2].textContent.toLowerCase();
                        bValue = b.cells[2].textContent.toLowerCase();
                        return aValue.localeCompare(bValue);
                        
                    default:
                        return 0;
                }
            });
            
            // Re-append sorted rows
            rows.forEach(row => tbody.appendChild(row));
        }
        
        // Initialize with default sort (latest first)
        document.addEventListener('DOMContentLoaded', () => {
            sortTable();
        });
    </script>
</body>
</html>
