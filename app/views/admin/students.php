<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Unor SSG Portal</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Premium Table Styles */
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .table thead th {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            padding: 1rem 1.25rem;
            border-bottom: 2px solid rgba(99, 102, 241, 0.3);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .table tbody tr {
            background: rgba(255, 255, 255, 0.02);
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .table tbody tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.04);
        }
        .table tbody tr:hover {
            background: rgba(99, 102, 241, 0.1);
            transform: scale(1.005);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .table td {
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            vertical-align: middle;
            color: rgba(255, 255, 255, 0.85);
        }
        .table td:first-child {
            font-weight: 600;
            color: #fff;
        }
        .btn {
            transition: all 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .membership-badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.03em;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        .search-box {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .search-box input {
            padding-left: 3rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .search-box input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.4);
        }
        .stats-footer {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(99, 102, 241, 0.05);
            border-top: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 0 0 12px 12px;
            text-align: center;
        }
        .stats-footer span {
            font-weight: 600;
            color: #6366f1;
        }
        
        /* Fix select dropdown colors */
        select.form-control {
            background-color: rgba(30, 30, 50, 0.8);
            color: #fff;
            cursor: pointer;
        }
        select.form-control option {
            background-color: #1e1e32;
            color: #fff;
            padding: 0.5rem;
        }
        select.form-control option:hover {
            background-color: #2d2d4a;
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
                <li><a href="<?php echo SITE_URL; ?>/admin/students" class="nav-link active">Students</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/carousel" class="nav-link">Homepage Banner</a></li>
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
            <h1>Manage Students</h1>
            <button onclick="openModal('addStudentModal')" class="btn btn-primary">+ Add Student</button>
        </div>
        
        <!-- Search Bar -->
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email..." onkeyup="filterStudents()">
        </div>
        
        <!-- Students Table -->
        <div class="card" style="overflow: hidden; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1);">
            <table class="table" id="studentsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Membership Tier</th>
                        <th>Expiry Date</th>
                        <th>Registered Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                No students found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($student['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['contact_number'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php 
                                    $tier = $student['membership_tier'];
                                    $badgeClass = $tier === 'gold' ? 'badge-gold' : ($tier === 'blue' ? 'badge-blue' : 'badge-academic');
                                    $tierName = $tier === 'academic_beneficiary' ? 'Academic Beneficiary' : ucfirst($tier) . ' Membership';
                                    ?>
                                    <span class="membership-badge <?php echo $badgeClass; ?>" style="font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                                        <?php echo $tierName; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $expiry = $student['membership_expiry'];
                                    if ($expiry) {
                                        $expiryDate = new DateTime($expiry);
                                        $today = new DateTime();
                                        $isExpired = $today > $expiryDate;
                                        echo '<span style="' . ($isExpired ? 'color: var(--error-color);' : '') . '">' . date('M j, Y', strtotime($expiry)) . '</span>';
                                        if ($isExpired) echo ' <span style="font-size: 0.75rem; color: var(--error-color);">(Expired)</span>';
                                    } else {
                                        echo '<span style="color: var(--text-muted);">Never</span>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($student['created_at'])); ?></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                                        <button onclick='openEditModal(<?php echo json_encode($student); ?>)' 
                                                class="btn btn-outline">
                                            <span>✏️</span> Edit
                                        </button>
                                        <button onclick="confirmDelete(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['name']); ?>')" 
                                                class="btn btn-danger">
                                            <span>🗑️</span> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="stats-footer">
                <p style="margin: 0; color: rgba(255, 255, 255, 0.7); font-size: 0.9rem;">
                    Total Students: <span id="totalCount"><?php echo count($students); ?></span> 
                    | Showing: <span id="visibleCount"><?php echo count($students); ?></span>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Add Student Modal -->
    <div id="addStudentModal" class="modal">
        <div class="modal-content">
            <h2>Add New Student</h2>
            <form action="<?php echo SITE_URL; ?>/admin/create-student" method="POST">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" class="form-control" placeholder="e.g. 09123456789">
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="password" name="password" class="form-control has-toggle" required minlength="6">
                        <span class="password-toggle" onclick="togglePassword('password')">👁️</span>
                    </div>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="membership_tier" class="form-label">Membership Tier</label>
                    <select id="membership_tier" name="membership_tier" class="form-control" required>
                        <option value="gold">Gold Membership</option>
                        <option value="blue">Blue Membership</option>
                        <option value="academic_beneficiary">Academic Beneficiary</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="membership_expiry" class="form-label">Membership Expiry</label>
                    <input type="date" id="membership_expiry" name="membership_expiry" class="form-control">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Leave empty for no expiry</small>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Add Student</button>
                    <button type="button" onclick="closeModal('addStudentModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editStudentModal" class="modal">
        <div class="modal-content">
            <h2>Edit Student</h2>
            <form action="<?php echo SITE_URL; ?>/admin/update-student" method="POST">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-group">
                    <label for="edit_name" class="form-label">Full Name</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_email" class="form-label">Email Address</label>
                    <input type="email" id="edit_email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="edit_contact_number" class="form-label">Contact Number</label>
                    <input type="text" id="edit_contact_number" name="contact_number" class="form-control" placeholder="e.g. 09123456789">
                </div>
                
                <div class="form-group">
                    <label for="edit_password" class="form-label">New Password (Optional)</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="edit_password" name="password" class="form-control has-toggle" minlength="6">
                        <span class="password-toggle" onclick="togglePassword('edit_password')">👁️</span>
                    </div>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Leave blank to keep current password</small>
                </div>
                
                <div class="form-group">
                    <label for="edit_membership_tier" class="form-label">Membership Tier</label>
                    <select id="edit_membership_tier" name="membership_tier" class="form-control" required>
                        <option value="gold">Gold Membership</option>
                        <option value="blue">Blue Membership</option>
                        <option value="academic_beneficiary">Academic Beneficiary</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_membership_expiry" class="form-label">Membership Expiry</label>
                    <input type="date" id="edit_membership_expiry" name="membership_expiry" class="form-control">
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Update Student</button>
                    <button type="button" onclick="closeModal('editStudentModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <h2>Confirm Deletion</h2>
            <p id="deleteMessage">Are you sure you want to delete this student? This action cannot be undone.</p>
            <div style="display: flex; margin-top: 1.5rem; justify-content: space-between;">
                <button type="button" onclick="closeModal('deleteModal')" class="btn btn-outline">Cancel</button>
                <form id="deleteForm" method="GET" action="" style="margin: 0;">
                    <button type="submit" class="btn btn-danger">Delete Student</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/../assets/js/main.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
        }

        // Search functionality
        function filterStudents() {
            const searchInput = document.getElementById('searchInput');
            const filter = searchInput.value.toLowerCase();
            const table = document.getElementById('studentsTable');
            const rows = table.getElementsByTagName('tr');
            let visibleCount = 0;
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const name = row.cells[0]?.textContent.toLowerCase() || '';
                const email = row.cells[1]?.textContent.toLowerCase() || '';
                
                if (name.includes(filter) || email.includes(filter)) {
                    row.style.display = '';
                    if (row.cells.length > 1) visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            }
            
            document.getElementById('visibleCount').textContent = visibleCount;
        }

        // Open Edit Modal and pre-fill data
        function openEditModal(student) {
            document.getElementById('edit_id').value = student.id;
            document.getElementById('edit_name').value = student.name;
            document.getElementById('edit_email').value = student.email;
            document.getElementById('edit_contact_number').value = student.contact_number || '';
            document.getElementById('edit_membership_tier').value = student.membership_tier;
            document.getElementById('edit_membership_expiry').value = student.membership_expiry || '';
            
            openModal('editStudentModal');
        }

        function confirmDelete(id, name) {
            const deleteForm = document.getElementById('deleteForm');
            const deleteMessage = document.getElementById('deleteMessage');
            deleteForm.action = `<?php echo SITE_URL; ?>/admin/delete-student/${id}`;
            deleteMessage.textContent = `Are you sure you want to delete student "${name}"? This action cannot be undone.`;
            openModal('deleteModal');
        }
    </script>
</body>
</html>
