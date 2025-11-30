<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Unor SSG Portal</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">Unor SSG Portal</div>
            <ul class="navbar-nav">
                <li><a href="<?php echo SITE_URL; ?>/student/dashboard" class="nav-link active">Dashboard</a></li>
                <li><a href="<?php echo SITE_URL; ?>/student/events" class="nav-link">Events</a></li>
                <li><a href="<?php echo SITE_URL; ?>/student/announcements" class="nav-link">Announcements</a></li>
                <li><a href="<?php echo SITE_URL; ?>/student/benefits" class="nav-link">Benefits</a></li>
                <li><a href="<?php echo SITE_URL; ?>/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="zigzag-pattern" style="top: 80px;"></div>
    
    <div class="container" style="padding: 2rem 1rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <!-- Welcome Section with Membership Badge -->
        <div class="card" style="background: var(--gradient-primary); margin-bottom: 2rem;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="margin-bottom: 0.5rem;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
                        <p style="opacity: 0.9;">Explore events, announcements, and benefits tailored for you</p>
                    </div>
                    <div>
                        <?php 
                        $tierBadgeClass = 'badge-blue';
                        $tierName = 'Blue Membership';
                        if ($membershipTier === 'gold') {
                            $tierBadgeClass = 'badge-gold';
                            $tierName = 'Gold Membership';
                        } elseif ($membershipTier === 'academic_beneficiary') {
                            $tierBadgeClass = 'badge-academic';
                            $tierName = 'Academic Beneficiary';
                        }
                        ?>
                        <div class="membership-badge <?php echo $tierBadgeClass; ?>" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                            <span class="icon icon-star icon-sm" style="margin-right: 0.5rem;"></span><?php echo $tierName; ?>
                        </div>
                        <button onclick="showMyQRCode()" class="btn btn-primary" style="margin-top: 1rem; width: 100%; font-size: 0.95rem; padding: 0.75rem;">
                            📱 View My QR Code
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Image Carousel -->
        <style>
            .carousel-container {
                position: relative;
                width: 100%;
                height: 350px;
                margin: 0 auto 2rem;
                border-radius: var(--radius-lg);
                overflow: hidden;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            }
            .carousel-slides {
                position: relative;
                width: 100%;
                height: 100%;
            }
            .carousel-slide {
                position: absolute;
                width: 100%;
                height: 100%;
                opacity: 0;
                transition: opacity 1s ease-in-out;
            }
            .carousel-slide.active {
                opacity: 1;
            }
            .carousel-slide img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .carousel-dots {
                position: absolute;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                gap: 10px;
                z-index: 10;
            }
            .carousel-dot {
                width: 12px;
                height: 12px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.5);
                border: 2px solid rgba(255, 255, 255, 0.8);
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .carousel-dot.active {
                background: rgba(124, 58, 237, 1);
                border-color: white;
                transform: scale(1.2);
            }
            .carousel-arrow {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: rgba(255, 255, 255, 0.3);
                border: none;
                color: white;
                font-size: 24px;
                padding: 15px 20px;
                cursor: pointer;
                transition: all 0.3s ease;
                z-index: 10;
                backdrop-filter: blur(5px);
            }
            .carousel-arrow:hover {
                background: rgba(124, 58, 237, 0.8);
            }
            .carousel-arrow.prev {
                left: 10px;
                border-radius: 0 var(--radius-md) var(--radius-md) 0;
            }
            .carousel-arrow.next {
                right: 10px;
                border-radius: var(--radius-md) 0 0 var(--radius-md);
            }
            @media (max-width: 768px) {
                .carousel-container { height: 200px; }
                .carousel-arrow { padding: 10px 15px; font-size: 18px; }
            }
        </style>
        
        <div class="carousel-container">
            <div class="carousel-slides">
                <?php if (!empty($slides)): ?>
                    <?php foreach ($slides as $index => $slide): ?>
                        <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                            <img src="<?php echo htmlspecialchars($slide['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($slide['title']); ?>">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback to default images if no slides exist -->
                    <div class="carousel-slide active">
                        <img src="/assets/images/carousel1.png" alt="Campus Life">
                    </div>
                    <div class="carousel-slide">
                        <img src="/assets/images/carousel2.png" alt="Events & Activities">
                    </div>
                    <div class="carousel-slide">
                        <img src="/assets/images/carousel3.png" alt="Student Benefits">
                    </div>
                <?php endif; ?>
            </div>
            <button class="carousel-arrow prev" onclick="changeSlide(-1)">&#10094;</button>
            <button class="carousel-arrow next" onclick="changeSlide(1)">&#10095;</button>
            <div class="carousel-dots">
                <?php 
                $slideCount = !empty($slides) ? count($slides) : 3;
                for ($i = 0; $i < $slideCount; $i++): 
                ?>
                    <span class="carousel-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $i; ?>)"></span>
                <?php endfor; ?>
            </div>
        </div>
        
        <!-- Upcoming Events -->
        <div class="mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2>Upcoming Events</h2>
                <a href="<?php echo SITE_URL; ?>/student/events" class="btn btn-secondary">View All</a>
            </div>
            
            <div class="grid grid-3">
                <?php if (empty($upcomingEvents)): ?>
                    <div class="card">
                        <p style="color: var(--text-muted); text-align: center;">No upcoming events</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($upcomingEvents, 0, 3) as $event): ?>
                        <div class="card">
                            <div class="card-header">
                                <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                            </div>
                            <div class="card-body">
                                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <span class="icon icon-calendar icon-sm" style="margin-right: 0.5rem;"></span><?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                                </p>
                                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 1rem;">
                                    <span class="icon icon-location icon-sm" style="margin-right: 0.5rem;"></span><?php echo htmlspecialchars($event['location']); ?>
                                </p>
                                <?php 
                                // Check if student has already applied
                                $hasApplied = isset($event['has_attended']) && $event['has_attended'];
                                ?>
                                <?php if ($hasApplied): ?>
                                    <button class="btn btn-outline" style="width: 100%; cursor: not-allowed; opacity: 0.6;" disabled>
                                        <span class="icon-checkmark">✓</span> Already Applied
                                    </button>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/student/apply-event/<?php echo $event['id']; ?>" 
                                       class="btn btn-primary" 
                                       style="width: 100%; display: block; text-align: center;">
                                        Apply Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Announcements -->
        <div class="mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2>Recent Announcements</h2>
                <a href="<?php echo SITE_URL; ?>/student/announcements" class="btn btn-secondary">View All</a>
            </div>
            
            <div class="grid">
                <?php foreach ($recentAnnouncements as $announcement): ?>
                    <div class="card">
                        <div class="card-header">
                            <h4><?php echo htmlspecialchars($announcement['title']); ?></h4>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 150))); ?>...</p>
                            <small style="color: var(--text-muted);">
                                <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Your Benefits -->
        <div class="mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2>Your Benefits</h2>
                <a href="<?php echo SITE_URL; ?>/student/benefits" class="btn btn-secondary">View All</a>
            </div>
            
            <div class="grid grid-2">
                <?php if (empty($benefits)): ?>
                    <div class="card">
                        <p style="color: var(--text-muted); text-align: center;">No benefits available</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($benefits, 0, 4) as $benefit): ?>
                        <div class="card">
                            <div class="card-header">
                                <h4><?php echo htmlspecialchars($benefit['title']); ?></h4>
                            </div>
                            <div class="card-body">
                                <p><?php echo htmlspecialchars($benefit['description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Student QR Code Modal -->
    <div id="studentQRModal" class="modal">
        <div class="modal-content">
            <h2 class="text-center">My Student QR Code</h2>
            <div class="qr-code-container">
                <div id="studentQRcode"></div>
            </div>
            <p class="text-center" style="color: var(--text-muted); margin-top: 1rem;">
                Show this QR code to mark your attendance at events
            </p>
            <div class="text-center">
                <button onclick="closeModal('studentQRModal')" class="btn btn-primary">Close</button>
            </div>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/../assets/js/main.js"></script>
    <script>
        // Carousel Functionality
        let currentSlideIndex = 0;
        let autoSlideInterval;

        function showSlide(index) {
            const slides = document.querySelectorAll('.carousel-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            
            if (index >= slides.length) currentSlideIndex = 0;
            if (index < 0) currentSlideIndex = slides.length - 1;
            
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            slides[currentSlideIndex].classList.add('active');
            dots[currentSlideIndex].classList.add('active');
        }

        function changeSlide(direction) {
            currentSlideIndex += direction;
            showSlide(currentSlideIndex);
            resetAutoSlide();
        }

        function currentSlide(index) {
            currentSlideIndex = index;
            showSlide(currentSlideIndex);
            resetAutoSlide();
        }

        function autoSlide() {
            currentSlideIndex++;
            showSlide(currentSlideIndex);
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            autoSlideInterval = setInterval(autoSlide, 5000);
        }

        // Start auto sliding
        autoSlideInterval = setInterval(autoSlide, 5000);
        
        // Pause on hover
        document.querySelector('.carousel-container').addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });
        
        document.querySelector('.carousel-container').addEventListener('mouseleave', () => {
            autoSlideInterval = setInterval(autoSlide, 5000);
        });

        // QR Code Function
        function showMyQRCode() {
            const qrData = JSON.stringify({
                user_id: <?php echo $_SESSION['user_id']; ?>,
                name: '<?php echo addslashes($_SESSION['user_name']); ?>',
                membership_tier: '<?php echo $membershipTier; ?>'
            });
            generateQRCode('studentQRcode', qrData);
            openModal('studentQRModal');
        }
    </script>
</body>
</html>
