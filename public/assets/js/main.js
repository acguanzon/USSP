// QR Code Library - using qrcode.js
// Include via CDN: <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

// Toggle Password Visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (!input || !input.parentElement) return;

    const toggle = input.parentElement.querySelector('.password-toggle-premium') ||
        input.parentElement.querySelector('.password-toggle');
    if (!toggle) return;

    if (input.type === 'password') {
        input.type = 'text';
        // For emoji-based toggles
        if (!toggle.querySelector('.input-icon-eye')) {
            toggle.textContent = '🙈'; // Hidden eye
        }
        // For icon-based toggles
        const iconSpan = toggle.querySelector('.input-icon-eye');
        if (iconSpan) {
            iconSpan.classList.add('eye-closed');
        }
    } else {
        input.type = 'password';
        // For emoji-based toggles
        if (!toggle.querySelector('.input-icon-eye')) {
            toggle.textContent = '👁️'; // Open eye
        }
        // For icon-based toggles
        const iconSpan = toggle.querySelector('.input-icon-eye');
        if (iconSpan) {
            iconSpan.classList.remove('eye-closed');
        }
    }
}

// Generate QR Code
function generateQRCode(elementId, data) {
    const element = document.getElementById(elementId);
    if (element && typeof QRCode !== 'undefined') {
        element.innerHTML = '';
        new QRCode(element, {
            text: data,
            width: 256,
            height: 256,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    }
}

// QR Code Scanner using device camera
class QRScanner {
    constructor(videoElementId, canvasElementId, onScan) {
        this.video = document.getElementById(videoElementId);
        this.canvas = document.getElementById(canvasElementId);
        this.onScan = onScan;
        this.scanning = false;
    }

    async start() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'environment' }
            });
            this.video.srcObject = stream;
            this.video.play();
            this.scanning = true;
            this.scan();
        } catch (err) {
            console.error('Error accessing camera:', err);
            alert('Unable to access camera. Please check permissions.');
        }
    }

    scan() {
        if (!this.scanning) return;

        // Check if video has enough data
        if (this.video.readyState === this.video.HAVE_ENOUGH_DATA) {
            this.canvas.width = this.video.videoWidth;
            this.canvas.height = this.video.videoHeight;

            const context = this.canvas.getContext('2d');
            context.drawImage(this.video, 0, 0, this.canvas.width, this.canvas.height);

            const imageData = context.getImageData(0, 0, this.canvas.width, this.canvas.height);

            if (typeof jsQR !== 'undefined') {
                // Attempt to find QR code
                const code = jsQR(imageData.data, imageData.width, imageData.height, {
                    inversionAttempts: "dontInvert",
                });

                if (code) {
                    console.log("QR Code found:", code.data);
                    this.onScan(code.data);
                    return; // Stop scanning loop if found (callback usually stops scanner)
                }
            } else {
                console.error("jsQR library is not loaded");
            }
        }

        requestAnimationFrame(() => this.scan());
    }

    stop() {
        this.scanning = false;
        if (this.video.srcObject) {
            this.video.srcObject.getTracks().forEach(track => track.stop());
        }
    }
}

// Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// Close modal on outside click
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
    }
});

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('error');
        } else {
            input.classList.remove('error');
        }
    });

    return isValid;
}

// Alert Functions
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} fade-in`;
    alertDiv.textContent = message;

    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);

        setTimeout(() => {
            alertDiv.style.opacity = '0';
            setTimeout(() => alertDiv.remove(), 300);
        }, 5000);
    }
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Confirm Delete
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// AJAX Helper
async function apiRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (data) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(url, options);
        return await response.json();
    } catch (error) {
        console.error('API Request failed:', error);
        return { success: false, error: error.message };
    }
}

// Attendance Scanner Handler
async function scanForAttendance(qrData) {
    const result = await apiRequest('/admin/scan-attendance', 'POST', { qr_data: qrData });

    if (result.success) {
        showAlert(result.message, 'success');
    } else {
        showAlert(result.message || 'Scan failed', 'error');
    }
}

// Format Date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Format Time
function formatTime(dateString) {
    const options = { hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleTimeString('en-US', options);
}

// Initialize tooltips and animations on page load
document.addEventListener('DOMContentLoaded', () => {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in');
        }, index * 100);
    });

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

    // Navbar Scroll Behavior - Auto-hide on scroll down
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');
    const scrollThreshold = 10; // Minimum scroll distance to trigger hide/show

    if (navbar) {
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            // Only hide after scrolling past a certain point
            if (scrollTop > 100) {
                if (scrollTop > lastScrollTop && scrollTop - lastScrollTop > scrollThreshold) {
                    // Scrolling down - hide navbar with smooth fade
                    navbar.style.transform = 'translateY(-100%)';
                    navbar.style.opacity = '0';
                } else if (lastScrollTop - scrollTop > scrollThreshold) {
                    // Scrolling up - show navbar with smooth fade
                    navbar.style.transform = 'translateY(0)';
                    navbar.style.opacity = '1';
                }
            } else {
                // Always show navbar at the top of the page
                navbar.style.transform = 'translateY(0)';
                navbar.style.opacity = '1';
            }

            lastScrollTop = scrollTop;
        }, { passive: true });
    }
});
