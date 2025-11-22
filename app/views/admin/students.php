<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - USSP Portal</title>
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
                <li><a href="/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="/admin/students" class="nav-link active">Students</a></li>
                <li><a href="/logout" class="nav-link">Logout</a></li>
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
        <div class="card" style="margin-bottom: 1.5rem;">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email..." onkeyup="filterTable()">
        </div>
        
        <!-- Students Table -->
        <div class="card">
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
                                                class="btn btn-outline" 
                                                style="padding: 0.5rem 1rem; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                                            <span>✏️</span> Edit
                                        </button>
                                        <a href="/admin/delete-student/<?php echo $student['id']; ?>" 
                                           onclick="return confirmDelete('Delete student: <?php echo htmlspecialchars($student['name']); ?>?')" 
                                           class="btn btn-danger" 
                                           style="padding: 0.5rem 1rem; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                                            <span>🗑️</span> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                <p class="text-center" style="color: var(--text-muted);">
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
            <form action="/admin/create-student" method="POST">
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
                    <select id="membership_tier" name="membership_tier" class="form-control" style="background: rgba(30, 27, 43, 0.8); color: white;">
                        <option value="blue" style="background: rgba(30, 27, 43, 0.95); color: white;" selected>🔵 Blue Membership</option>
                        <option value="gold" style="background: rgba(30, 27, 43, 0.95); color: white;">🟡 Gold Membership</option>
                        <option value="academic_beneficiary" style="background: rgba(30, 27, 43, 0.95); color: white;">🟢 Academic Beneficiary</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="membership_expiry" class="form-label">Membership Expiry Date</label>
                    <input type="date" id="membership_expiry" name="membership_expiry" class="form-control">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Leave blank for no expiration</small>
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
            <h2>Edit Student Details</h2>
            <form action="/admin/update-student" method="POST">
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
                    <input type="text" id="edit_contact_number" name="contact_number" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="edit_membership_tier" class="form-label">Membership Tier</label>
                    <select id="edit_membership_tier" name="membership_tier" class="form-control" style="background: rgba(30, 27, 43, 0.8); color: white;">
                        <option value="blue" style="background: rgba(30, 27, 43, 0.95); color: white;">🔵 Blue Membership</option>
                        <option value="gold" style="background: rgba(30, 27, 43, 0.95); color: white;">🟡 Gold Membership</option>
                        <option value="academic_beneficiary" style="background: rgba(30, 27, 43, 0.95); color: white;">🟢 Academic Beneficiary</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit_membership_expiry" class="form-label">Membership Expiry Date</label>
                    <input type="date" id="edit_membership_expiry" name="membership_expiry" class="form-control">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Leave blank for no expiration</small>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <button type="button" onclick="closeModal('editStudentModal')" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    
    <script src="/assets/js/main.js"></script>
    <script>
        // Search functionality
        function filterTable() {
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
    </script>
</body>
</html>
