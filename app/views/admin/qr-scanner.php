<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scanner - USSP Admin</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
    <style>
        .scanner-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            height: 350px;
            background: #000;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .scanner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 2px solid var(--accent-cyan);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
            animation: scan 2s linear infinite;
            opacity: 0.5;
            pointer-events: none;
            display: none;
        }
        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }
        #qr-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        .scanner-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            height: 100%;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background: #1a1a1a;
            z-index: 10;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">USSP Admin</div>
            <ul class="navbar-nav">
                <li><a href="<?= SITE_URL ?>/admin/dashboard" class="nav-link">Dashboard</a></li>
                <li><a href="<?= SITE_URL ?>/admin/events" class="nav-link">Events</a></li>
                <li><a href="<?= SITE_URL ?>/admin/announcements" class="nav-link">Announcements</a></li>
                <li><a href="<?= SITE_URL ?>/admin/benefits" class="nav-link">Benefits</a></li>
                <li><a href="<?= SITE_URL ?>/admin/students" class="nav-link">Students</a></li>
                <li><a href="<?= SITE_URL ?>/admin/carousel" class="nav-link">Homepage Banner</a></li>
                <li><a href="<?= SITE_URL ?>/logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="zigzag-pattern" style="top: 80px;"></div>
    
    <div class="container" style="padding: 2rem 1rem;">
    <div class="container" style="padding: 1rem; height: calc(100vh - 80px); display: flex; flex-direction: column;">
        <div style="display: flex; gap: 1rem; flex: 1; min-height: 0;">
            
            <!-- Left Column: Scanner -->
            <div class="card" style="flex: 2; min-width: 350px; display: flex; flex-direction: column; margin-bottom: 0;">
                <div class="card-header text-center" style="padding: 1rem;">
                    <h2 style="margin: 0; font-size: 1.5rem;">QR Scanner</h2>
                </div>
                
                <div class="card-body" style="flex: 1; display: flex; flex-direction: column; padding: 1rem; overflow-y: auto;">
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <select id="event-select" class="form-control" style="background: rgba(30, 27, 43, 0.8); color: white; padding: 0.5rem;">
                            <option value="">-- Select Event --</option>
                            <?php foreach ($upcomingEvents as $event): ?>
                                <option value="<?= $event['id'] ?>">
                                    <?= htmlspecialchars($event['title']) ?> 
                                    (<?= date('M j', strtotime($event['event_date'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="scanner-container" style="flex: 1; min-height: 250px; max-height: none;">
                        <video id="qr-video" playsinline></video>
                        <canvas id="qr-canvas" style="display: none;"></canvas>
                        <div class="scanner-overlay" id="scanner-overlay"></div>
                        
                        <div id="scanner-placeholder" class="scanner-placeholder">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📷</div>
                            <p style="margin-bottom: 1rem;">Camera Off</p>
                            <button id="start-scan-btn" class="btn btn-primary btn-sm">
                                Start Scanner
                            </button>
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 0.5rem; display: none;" id="stop-btn-container">
                        <button id="stop-scan-btn" class="btn btn-danger btn-sm">Stop Scanner</button>
                    </div>
                </div>
                
                <div class="card-footer text-center" style="padding: 0.75rem;">
                    <a href="<?= SITE_URL ?>/admin/dashboard" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>

            <!-- Right Column: Results & Manual Entry -->
            <div class="card" style="flex: 1; min-width: 300px; display: flex; flex-direction: column; margin-bottom: 0;">
                <div class="card-header" style="padding: 1rem;">
                    <h3 style="margin: 0; font-size: 1.25rem;">Results</h3>
                </div>
                <div class="card-body" style="padding: 1rem; display: flex; flex-direction: column; gap: 1rem; overflow-y: auto;">
                    
                    <!-- Result Area -->
                    <div id="scan-result" class="scan-result" style="display: none; margin-top: 0; padding: 1rem;">
                        <h4 style="margin: 0 0 0.5rem 0;">Status</h4>
                        <p id="result-message" style="font-size: 1rem; margin: 0; line-height: 1.4;"></p>
                        <!-- Scan Next button will be injected here -->
                    </div>

                    <!-- Default State -->
                    <div id="scan-waiting" style="text-align: center; color: var(--text-muted); padding: 1rem 0; flex: 1; display: flex; flex-direction: column; justify-content: center;">
                        <div style="font-size: 1.5rem; margin-bottom: 0.5rem;">⏳</div>
                        <p>Ready to scan</p>
                    </div>

                    <hr style="border-color: var(--glass-border); width: 100%; margin: 0;">

                    <!-- Manual Entry -->
                    <div>
                        <p style="margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-secondary);">Manual Entry:</p>
                        <form id="manual-scan-form" style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <input type="text" id="qr-input" class="form-control" placeholder='{"user_id": 1}' style="width: 100%; padding: 0.5rem;">
                            <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">Process ID</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    
    <script src="<?= ROOT_URL ?>/assets/js/main.js"></script>
    <script>
        // Scanner Logic
        let scanner = null;
        const startBtn = document.getElementById('start-scan-btn');
        const stopBtn = document.getElementById('stop-scan-btn');
        const stopContainer = document.getElementById('stop-btn-container');
        const placeholder = document.getElementById('scanner-placeholder');
        const video = document.getElementById('qr-video');
        const overlay = document.getElementById('scanner-overlay');
        const eventSelect = document.getElementById('event-select');
        
        startBtn.addEventListener('click', async () => {
            if (!eventSelect.value) {
                alert('Please select an event first!');
                return;
            }

            // Initialize scanner if not already done
            if (!scanner) {
                scanner = new QRScanner('qr-video', 'qr-canvas', (data) => {
                    // Play beep sound
                    const audio = new Audio('/assets/sounds/beep.mp3'); // Optional
                    // audio.play().catch(e => {});
                    
                    handleScanResult(data);
                    // Don't stop scanner immediately for continuous scanning, 
                    // but maybe pause for a second? For now let's stop to show result clearly.
                    stopScanner();
                });
            }
            
            // UI Updates
            placeholder.style.display = 'none';
            video.style.display = 'block';
            overlay.style.display = 'block';
            stopContainer.style.display = 'block';
            
            // Start scanning
            await scanner.start();
        });
        
        stopBtn.addEventListener('click', stopScanner);
        
        function stopScanner() {
            if (scanner) {
                scanner.stop();
            }
            
            // UI Updates
            placeholder.style.display = 'flex';
            video.style.display = 'none';
            overlay.style.display = 'none';
            stopContainer.style.display = 'none';
        }
        
        function handleScanResult(qrData) {
            const eventId = eventSelect.value;
            if (!eventId) {
                alert('Please select an event!');
                return;
            }

            // Populate manual input for visibility
            document.getElementById('qr-input').value = qrData;
            
            // Send to backend
            fetch('<?= SITE_URL ?>/admin/scan-attendance', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    qr_data: qrData,
                    event_id: eventId
                })
            })
            .then(response => response.json())
            .then(data => {
                const resultDiv = document.getElementById('scan-result');
                const waitingDiv = document.getElementById('scan-waiting');
                const messageP = document.getElementById('result-message');
                
                waitingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                
                // Create or update Scan Next button
                let nextBtn = document.getElementById('scan-next-btn');
                if (!nextBtn) {
                    nextBtn = document.createElement('button');
                    nextBtn.id = 'scan-next-btn';
                    nextBtn.className = 'btn btn-primary';
                    nextBtn.style.marginTop = '1rem';
                    nextBtn.style.width = '100%';
                    nextBtn.textContent = 'Scan Next Student';
                    nextBtn.onclick = resetScanner;
                    resultDiv.appendChild(nextBtn);
                }
                
                if (data.success) {
                    resultDiv.style.borderLeft = '4px solid var(--success-color)';
                    messageP.style.color = 'var(--success-color)';
                    messageP.textContent = '✅ ' + data.message;
                } else {
                    resultDiv.style.borderLeft = '4px solid var(--error-color)';
                    messageP.style.color = 'var(--error-color)';
                    messageP.textContent = '❌ ' + data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
        
        async function resetScanner() {
            const resultDiv = document.getElementById('scan-result');
            const waitingDiv = document.getElementById('scan-waiting');
            
            resultDiv.style.display = 'none';
            waitingDiv.style.display = 'block';
            document.getElementById('qr-input').value = '';
            
            // Restart scanner
            if (!scanner) {
                scanner = new QRScanner('qr-video', 'qr-canvas', (data) => {
                    handleScanResult(data);
                    stopScanner();
                });
            }
            
            // UI Updates
            placeholder.style.display = 'none';
            video.style.display = 'block';
            overlay.style.display = 'block';
            stopContainer.style.display = 'block';
            
            await scanner.start();
        }

        document.getElementById('manual-scan-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const qrData = document.getElementById('qr-input').value;
            handleScanResult(qrData);
        });
    </script>
</body>
</html>
