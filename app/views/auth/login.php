<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Unor SSG Sectoral Program</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            position: relative;
            overflow-x: hidden;
        }
        
        /* Floating orbs background */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: float 20s infinite ease-in-out;
            pointer-events: none;
        }
        
        .orb-1 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            top: -200px;
            left: -200px;
            animation-delay: 0s;
        }
        
        .orb-2 {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            bottom: -150px;
            right: -150px;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(50px, -50px) scale(1.1); }
            50% { transform: translate(-30px, 30px) scale(0.9); }
            75% { transform: translate(30px, 50px) scale(1.05); }
        }
        
        /* Premium card styling */
        .login-card {
            max-width: 480px;
            width: 100%;
            background: rgba(20, 17, 35, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05) inset;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Logo animation */
        .logo-container {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .logo-container img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.5));
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Enhanced form inputs */
        .premium-input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .premium-input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .premium-input-wrapper {
            position: relative;
        }
        
        .premium-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .premium-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.6);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1), 0 4px 12px rgba(99, 102, 241, 0.2);
        }
        
        .premium-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }
        
        .input-icon-premium {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: rgba(168, 85, 247, 0.7);
            transition: color 0.3s ease;
            pointer-events: none;
        }
        
        .premium-input:focus + .input-icon-premium {
            color: rgba(168, 85, 247, 1);
        }
        
        /* Premium button */
        .btn-premium {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            background-size: 200% 200%;
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.6);
            background-position: 100% 0;
        }
        
        .btn-premium:hover::before {
            left: 100%;
        }
        
        .btn-premium:active {
            transform: translateY(0);
        }
        
        /* Password toggle */
        .password-toggle-premium {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.7);
            transition: color 0.3s ease;
            z-index: 10;
            font-size: 1.1rem;
        }
        
        .password-toggle-premium:hover {
            color: rgba(99, 102, 241, 1);
        }
        
        /* Back to home link */
        .back-home-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 1);
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="zigzag-pattern" style="top: 0;"></div>
    
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; z-index: 1;">
        <div class="login-card">
            <a href="<?= SITE_URL ?>/" class="back-home-link" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 1rem 1.5rem; color: rgba(255, 255, 255, 0.7); text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: all 0.3s ease; border-radius: 8px; margin: 1rem 0 0 1rem;">
                <span style="font-size: 1.2rem;">←</span> Back to Home
            </a>
            <div class="card-header text-center" style="padding: 1rem 1.5rem 0.75rem;">
                <div class="logo-container">
                    <img src="/assets/images/logo.png" alt="Unor SSG Logo" style="width: 120px; height: 120px; object-fit: contain;">
                </div>
                <h1 style="font-size: 2rem; margin-bottom: 0.5rem; background: linear-gradient(135deg, #6366f1, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700;">Welcome Back!</h1>
                <p style="color: rgba(255, 255, 255, 0.7); font-size: 1rem; margin-bottom: 0.25rem;">Sign in to your account</p>
                <p style="color: rgba(255, 255, 255, 0.5); font-size: 0.85rem;">Unor SSG Sectoral Program</p>
            </div>
            
            <div class="card-body" style="padding: 0 1.5rem 1.5rem;">
                <?php
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-error" style="border-radius: 12px; margin-bottom: 1.5rem;">' . htmlspecialchars($_SESSION['error']) . '</div>';
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo '<div class="alert alert-success" style="border-radius: 12px; margin-bottom: 1.5rem;">' . htmlspecialchars($_SESSION['success']) . '</div>';
                    unset($_SESSION['success']);
                }
                ?>
                
                <form action="<?= SITE_URL ?>/login" method="POST">
                    <div class="premium-input-group">
                        <label for="email">Email Address</label>
                        <div class="premium-input-wrapper">
                            <input type="email" id="email" name="email" class="premium-input" placeholder="your.email@university.edu" required>
                            <span class="input-icon-premium">✉</span>
                        </div>
                    </div>
                    
                    <div class="premium-input-group">
                        <label for="password">Password</label>
                        <div class="premium-input-wrapper">
                            <input type="password" id="password" name="password" class="premium-input has-toggle" style="padding-right: 3rem;" placeholder="Enter your password" required>
                            <span class="input-icon-premium">🔒</span>
                            <span class="password-toggle-premium" onclick="togglePassword('password')">
                                <span class="input-icon-eye"></span>
                            </span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-premium">Sign In</button>
                </form>

            </div>
            
            <div class="card-footer text-center" style="padding: 1.5rem 2.5rem; background: rgba(0, 0, 0, 0.2); border-top: 1px solid rgba(255, 255, 255, 0.05);">
                <p style="color: rgba(255, 255, 255, 0.6); margin: 0; font-size: 0.9rem;">
                    Don't have an account? 
                    <a href="<?= SITE_URL ?>/register" style="color: #a855f7; font-weight: 600; text-decoration: none; transition: color 0.3s;">Register here</a>
                </p>
            </div>
        </div>
    </div>
    
    <div class="zigzag-pattern" style="bottom: 0;"></div>
    
    <script src="<?= ROOT_URL ?>/assets/js/main.js"></script>
</body>
</html>
