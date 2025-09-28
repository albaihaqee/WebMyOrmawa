<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="mobile-preview-container" data-aos="fade-up" data-aos-delay="200">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="phone-mockup-slider position-relative text-center">
                        <!-- Slider Container -->
                        <div class="slider-wrapper position-relative">
                            <!-- Navigation Arrows -->
                            <button class="slider-btn slider-btn-prev position-absolute" onclick="previousSlide()">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button class="slider-btn slider-btn-next position-absolute" onclick="nextSlide()">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                            
                            <!-- Slides -->
                            <div class="slides-container">
                                <!-- Slide 1: Dashboard -->
                                <div class="slide active" data-slide="0">
                                    <?php if (file_exists('assets/img/screenshots/dashboard.png')): ?>
                                        <img src="assets/img/screenshots/dashboard.png" alt="Dashboard" 
                                            class="img-fluid rounded-4 shadow-lg">
                                    <?php else: ?>
                                        <div class="placeholder-preview bg-gradient-primary rounded-4 d-flex align-items-center justify-content-center text-white" 
                                            style="height: 500px; max-width: 300px; margin: 0 auto;">
                                            <div class="text-center">
                                                <i class="bi bi-speedometer2 display-1 mb-3"></i>
                                                <h5>Dashboard Utama</h5>
                                                <p class="mb-0">Letakkan dashboard.jpg di<br>assets/img/screenshots/</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Slide 2: QR Scanner -->
                                <div class="slide" data-slide="1">
                                    <?php if (file_exists('assets/img/screenshots/qr-scanner.jpg')): ?>
                                        <img src="assets/img/screenshots/qr-scanner.jpg" alt="QR Scanner" 
                                            class="img-fluid rounded-4 shadow-lg">
                                    <?php else: ?>
                                        <div class="placeholder-preview bg-gradient-secondary rounded-4 d-flex align-items-center justify-content-center text-white" 
                                            style="height: 500px; max-width: 300px; margin: 0 auto;">
                                            <div class="text-center">
                                                <i class="bi bi-qr-code-scan display-1 mb-3"></i>
                                                <h5>QR Code Scanner</h5>
                                                <p class="mb-0">Letakkan qr-scanner.jpg di<br>assets/img/screenshots/</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Slide 3: Profile -->
                                <div class="slide" data-slide="2">
                                    <?php if (file_exists('assets/img/screenshots/profile.jpg')): ?>
                                        <img src="assets/img/screenshots/profile.jpg" alt="Profile" 
                                            class="img-fluid rounded-4 shadow-lg">
                                    <?php else: ?>
                                        <div class="placeholder-preview bg-gradient-primary rounded-4 d-flex align-items-center justify-content-center text-white" 
                                            style="height: 500px; max-width: 300px; margin: 0 auto; background: linear-gradient(135deg, #00d7ff, #5800ff);">
                                            <div class="text-center">
                                                <i class="bi bi-person-circle display-1 mb-3"></i>
                                                <h5>Profil Pengguna</h5>
                                                <p class="mb-0">Letakkan profile.jpg di<br>assets/img/screenshots/</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Dots Indicator -->
                            <div class="slider-dots d-flex justify-content-center mt-3">
                                <button class="dot active" onclick="currentSlide(0)" data-slide="0"></button>
                                <button class="dot" onclick="currentSlide(1)" data-slide="1"></button>
                                <button class="dot" onclick="currentSlide(2)" data-slide="2"></button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="preview-content ps-md-4 mt-4 mt-md-0">
                        <!-- Dynamic Content Based on Active Slide -->
                        <div class="slide-content" id="slide-content-0">
                            <h3 class="fw-bold mb-4">Dashboard Organisasi</h3>
                            <p class="text-muted mb-4">
                                Interface utama untuk mengelola organisasi dan melihat aktivitas terkini
                            </p>
                        </div>
                        
                        <div class="slide-content d-none" id="slide-content-1">
                            <h3 class="fw-bold mb-4">QR Code Scanner</h3>
                            <p class="text-muted mb-4">
                                Sistem absensi otomatis dengan teknologi QR code yang akurat dan cepat
                            </p>
                        </div>
                        
                        <div class="slide-content d-none" id="slide-content-2">
                            <h3 class="fw-bold mb-4">Profil Pengguna</h3>
                            <p class="text-muted mb-4">
                                Kelola informasi personal dan riwayat aktivitas dalam organisasi
                            </p>
                        </div>
                        
                        <div class="feature-list">
                            <div class="d-flex align-items-center mb-3">
                                <div class="feature-bullet dot-primary rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Interface Intuitif</h6>
                                    <small class="text-muted">Desain yang mudah dipahami dan user-friendly</small>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="feature-bullet dot-secondary rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Responsive Design</h6>
                                    <small class="text-muted">Optimal di semua ukuran layar dan perangkat</small>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-4">
                                <div class="feature-bullet dot-tertiary rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Real-time Updates</h6>
                                    <small class="text-muted">Data terupdate secara langsung dan akurat</small>
                                </div>
                            </div>
                        </div>
                        
                        <a href="#download" class="btn btn-gradient-primary btn-lg">
                            <i class="bi bi-download me-2"></i>Download Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Mobile Preview Slider Styles */
.phone-mockup-slider {
    position: relative;
    max-width: 350px;
    margin: 0 auto;
}

.slider-wrapper {
    position: relative;
}

.slides-container {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
}

.slide {
    display: none;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
}

.slide.active {
    display: block;
    opacity: 1;
}

.slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.9);
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #5800ff;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.slider-btn:hover {
    background: white;
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.slider-btn-prev {
    left: -20px;
}

.slider-btn-next {
    right: -20px;
}

.slider-dots {
    gap: 8px;
    margin-top: 20px;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: none;
    background: #dee2e6;
    cursor: pointer;
    transition: all 0.3s ease;
}

.dot.active {
    background: #5800ff;
    transform: scale(1.2);
}

.dot:hover {
    background: #5800ff;
    opacity: 0.7;
}

.slide-content {
    transition: opacity 0.3s ease;
}

.slide-content.d-none {
    display: none !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .slider-btn {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .slider-btn-prev {
        left: -15px;
    }
    
    .slider-btn-next {
        right: -15px;
    }
}
</style>

<script>
let currentSlideIndex = 0;
const totalSlides = 3;
let autoSlideInterval;

// Auto slide functionality
function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
        nextSlide();
    }, 4000); // Change slide every 4 seconds
}

function stopAutoSlide() {
    if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
    }
}

function nextSlide() {
    currentSlideIndex = (currentSlideIndex + 1) % totalSlides;
    updateSlide();
}

function previousSlide() {
    currentSlideIndex = (currentSlideIndex - 1 + totalSlides) % totalSlides;
    updateSlide();
}

function currentSlide(index) {
    currentSlideIndex = index;
    updateSlide();
    stopAutoSlide();
    setTimeout(startAutoSlide, 2000); // Restart auto slide after 2 seconds
}

function updateSlide() {
    // Update slides
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const slideContents = document.querySelectorAll('.slide-content');
    
    slides.forEach((slide, index) => {
        slide.classList.toggle('active', index === currentSlideIndex);
    });
    
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentSlideIndex);
    });
    
    slideContents.forEach((content, index) => {
        content.classList.toggle('d-none', index !== currentSlideIndex);
    });
}

// Initialize slider when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Start auto slide
    startAutoSlide();
    
    // Pause auto slide on hover
    const sliderWrapper = document.querySelector('.slider-wrapper');
    if (sliderWrapper) {
        sliderWrapper.addEventListener('mouseenter', stopAutoSlide);
        sliderWrapper.addEventListener('mouseleave', startAutoSlide);
    }
});
</script>