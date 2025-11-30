<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Unor SSG Sectoral Program</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="zigzag-pattern" style="top: 0;"></div>
    
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
        <div class="card" style="max-width: 500px; width: 100%;">
            <div class="card-header text-center">
                <h1>Join USSP</h1>
                <p style="color: var(--text-secondary);">Create your student account</p>
            </div>
            
            <div class="card-body">
                <?php
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
                    unset($_SESSION['error']);
                }
                ?>
                
                <form action="<?= SITE_URL ?>/register" method="POST">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Juan Dela Cruz" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">✉</span>
                            <input type="email" id="email" name="email" class="form-control" placeholder="your.email@university.edu" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="membership_tier" class="form-label">Membership Tier</label>
                        <div class="input-wrapper">
                            <span class="input-icon">⭐</span>
                            <select id="membership_tier" name="membership_tier" class="form-control" required>
                                <option value="blue">Blue Membership</option>
                                <option value="gold">Gold Membership</option>
                                <option value="academic_beneficiary">Academic Beneficiary</option>
                            </select>
                        </div>
                        <small style="color: var(--text-muted); font-size: 0.875rem;">
                            Different tiers have access to specific benefits
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon input-icon-lock"></span>
                            <input type="password" id="password" name="password" class="form-control has-toggle" placeholder="At least 6 characters" required>
                            <span class="password-toggle" onclick="togglePassword('password')"><span class="input-icon-eye"></span></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon input-icon-lock"></span>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control has-toggle" placeholder="Re-enter your password" required>
                            <span class="password-toggle" onclick="togglePassword('confirm_password')"><span class="input-icon-eye"></span></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
                </form>
            </div>
            
            <div class="card-footer text-center">
                <p style="color: var(--text-muted);">
                    Already have an account? 
                    <a href="<?= SITE_URL ?>/login" style="color: var(--accent-cyan); font-weight: 600;">Login here</a>
                </p>
            </div>
        </div>
    </div>
    
    <div class="zigzag-pattern" style="bottom: 0;"></div>
    
    <script src="<?= ROOT_URL ?>/assets/js/main.js"></script>
</body>
</html>
