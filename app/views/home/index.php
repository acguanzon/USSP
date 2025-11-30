<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Unor SSG Sectoral Program</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            overflow-x: hidden;
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 2rem 1rem;
        }
        
        /* Animated Background */
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            z-index: 0;
        }
        
        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            animation: float 25s infinite ease-in-out;
        }
        
        .orb-1 {
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            top: -250px;
            left: -250px;
            animation-delay: 0s;
        }
        
        .orb-2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            bottom: -200px;
            right: -200px;
            animation-delay: 12s;
        }
        
        .orb-3 {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            top: 50%;
            right: 10%;
            animation-delay: 6s;
        }
        
        
        /* Premium Hero Illustration Animations */
        @keyframes heroFadeIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes heroFloat {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(2deg);
            }
        }
        
        @keyframes subtleGlow {
            0%, 100% {
                filter: drop-shadow(0 20px 60px rgba(99, 102, 241, 0.4));
            }
            50% {
                filter: drop-shadow(0 25px 70px rgba(99, 102, 241, 0.6));
            }
        }
        
        .hero-illustration {
            width: 100%;
            max-width: 500px;
            animation: heroFadeIn 1.2s ease-out, heroFloat 6s ease-in-out infinite, subtleGlow 4s ease-in-out infinite;
        }
        
        /* Hero Content */
        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        
        .logo-hero {
            width: 280px;
            height: 280px;
            margin: 0 auto;
            filter: drop-shadow(0 15px 40px rgba(99, 102, 241, 0.5));
            animation: logoPulse 3s ease-in-out infinite;
            object-fit: contain;
        }
        
        @keyframes logoPulse {
            0%, 100% {
                transform: scale(1);
                filter: drop-shadow(0 15px 40px rgba(99, 102, 241, 0.5));
            }
            50% {
                transform: scale(1.05);
                filter: drop-shadow(0 20px 50px rgba(99, 102, 241, 0.7));
            }
        }
        
        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-top: 0.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }
        
        .hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .hero-description {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 3rem;
            line-height: 1.6;
        }
        
        /* CTA Buttons */
        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-hero-primary {
            padding: 1.2rem 3rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            background-size: 200% 200%;
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.5);
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }
        
        .btn-hero-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.7);
            background-position: 100% 0;
        }
        
        .btn-hero-primary:hover::before {
            left: 100%;
        }
        
        .btn-hero-secondary {
            padding: 1.2rem 3rem;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            backdrop-filter: blur(10px);
        }
        
        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-3px);
        }
        
        /* Features Section */
        .features-section {
            padding: 6rem 2rem;
            position: relative;
            z-index: 1;
        }
        
        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 3rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
        }
        
        .feature-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 2rem;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(168, 85, 247, 0.2));
            border: 2px solid rgba(99, 102, 241, 0.3);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .feature-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.4);
            border-color: rgba(99, 102, 241, 0.6);
        }
        
        .feature-card:hover .feature-icon::before {
            opacity: 0.3;
        }
        
        .feature-icon span {
            position: relative;
            z-index: 1;
        }
        
        .feature-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }
        
        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            opacity: 0.6;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(-10px); }
        }
    </style>
</head>
<body>
    <div class="zigzag-pattern" style="top: 0;"></div>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg">
            <div class="gradient-orb orb-1"></div>
            <div class="gradient-orb orb-2"></div>
            <div class="gradient-orb orb-3"></div>
        </div>
        
        <div class="hero-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; max-width: 1200px;">
            <div style="text-align: left;">
                <h1 class="hero-title">Unor SSG Sectoral Program</h1>
                <h2 class="hero-subtitle">Empowering Students, Building Communities</h2>
                <p class="hero-description">
                    Your comprehensive platform for student benefits, events, and sectoral activities. 
                    Join us in creating a vibrant and connected student community.
                </p>
                
                <div class="cta-buttons" style="justify-content: flex-start;">
                    <a href="<?= SITE_URL ?>/login" class="btn-hero-primary">Get Started →</a>
                    <a href="#features" class="btn-hero-secondary">Learn More</a>
                </div>
            </div>
            <div>
                <img src="/assets/images/hero-illustration.png" alt="Students Collaboration" class="hero-illustration">
            </div>
        </div>
        
        <style>
        @media (max-width: 968px) {
            .hero-content { grid-template-columns: 1fr !important; text-align: center !important; }
            .hero-content > div:first-child { text-align: center !important; }
            .hero-content img.logo-hero { margin: 0 auto 2rem !important; }
            .cta-buttons { justify-content: center !important; }
        }
        </style>
        
        <div class="scroll-indicator">
            <span style="font-size: 2rem; color: rgba(255, 255, 255, 0.5);">↓</span>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="features-container">
            <h2 class="section-title">What We Offer</h2>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><span>🎓</span></div>
                    <h3 class="feature-title">Academic Benefits</h3>
                    <p class="feature-description">
                        Access exclusive academic resources and opportunities tailored for student success.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><span>📅</span></div>
                    <h3 class="feature-title">Events & Activities</h3>
                    <p class="feature-description">
                        Stay updated with upcoming events, workshops, and community activities.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><span>🎁</span></div>
                    <h3 class="feature-title">Member Benefits</h3>
                    <p class="feature-description">
                        Enjoy exclusive perks and benefits designed specifically for our members.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><span>📢</span></div>
                    <h3 class="feature-title">Announcements</h3>
                    <p class="feature-description">
                        Never miss important updates and announcements from the SSG.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><span>👥</span></div>
                    <h3 class="feature-title">Community</h3>
                    <p class="feature-description">
                        Connect with fellow students and build lasting relationships.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon"><span>🔒</span></div>
                    <h3 class="feature-title">Secure Access</h3>
                    <p class="feature-description">
                        Your data is protected with industry-standard security measures.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <div class="zigzag-pattern" style="bottom: 0;"></div>
    
    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
