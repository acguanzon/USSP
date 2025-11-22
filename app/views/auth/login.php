<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - USSP Portal</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="zigzag-pattern" style="top: 0;"></div>
    
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="card" style="max-width: 450px; width: 100%;">
            <div class="card-header text-center">
                <h1>USSP Portal</h1>
                <p style="color: var(--text-secondary);">University Student Service Portal</p>
            </div>
            
            <div class="card-body">
                <?php
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
                    unset($_SESSION['success']);
                }
                ?>
                
                <form action="<?= SITE_URL ?>/login" method="POST">
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📧</span>
                            <input type="email" id="email" name="email" class="form-control" placeholder="your.email@university.edu" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="password" name="password" class="form-control has-toggle" placeholder="Enter your password" required>
                            <span class="password-toggle" onclick="togglePassword('password')">👁️</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                </form>

            </div>
            
            <div class="card-footer text-center">
                <p style="color: var(--text-muted);">
                    Don't have an account? 
                    <a href="<?= SITE_URL ?>/register" style="color: var(--accent-cyan); font-weight: 600;">Register here</a>
                </p>
            </div>
        </div>
    </div>
    
    <div class="zigzag-pattern" style="bottom: 0;"></div>
    
    <script src="<?= ROOT_URL ?>/assets/js/main.js"></script>
</body>
</html>
