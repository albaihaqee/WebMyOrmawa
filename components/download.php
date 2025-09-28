<div class="row g-4 align-items-center">
    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
        <div class="download-info text-lg-start">
            <h4 class="fw-bold mb-4">Tersedia di Platform Favorit Anda</h4>
            <p class="mb-4 text-muted">
                MyOrmawa dapat diunduh gratis di Google Play Store. 
                Kompatibel dengan Android 10.0+
            </p>

            <div class="download-buttons d-flex flex-column flex-sm-row gap-3 mb-4 justify-content-lg-start justify-content-center">
                <a href="#" class="btn btn-gradient-primary btn-lg px-4 py-3 d-flex align-items-center" 
                    onclick="trackDownload('google-play')">
                    <i class="bi bi-google-play me-3 fs-4"></i>
                    <div class="text-start">
                        <small class="d-block text-white">Download di</small>
                        <strong class="text-white">Google Play</strong>
                    </div>
                </a>
            </div>

            <div class="download-features">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-bullet dot-primary rounded-circle me-3" style="width: 8px; height: 8px;"></div>
                            <span>Gratis Selamanya</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-bullet dot-secondary rounded-circle me-3" style="width: 8px; height: 8px;"></div>
                            <span>Update Berkala</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-bullet dot-tertiary rounded-circle me-3" style="width: 8px; height: 8px;"></div>
                            <span>Support 24/7</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-bullet dot-primary rounded-circle me-3" style="width: 8px; height: 8px;"></div>
                            <span>Data Aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
        <div class="qr-section text-center">
            <div class="download-card">
                <div class="qr-container">
                    <div class="qr-code mb-3">
                        <?php if (file_exists('assets/img/qr-download.png')): ?>
                            <img src="assets/img/qr-download.png" alt="QR Code Download" 
                                class="img-fluid" style="max-width: 150px;">
                        <?php else: ?>
                            <div class="qr-placeholder">
                                <i class="bi bi-qr-code display-1 text-primary"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Scan QR Code</h5>
                    <p class="text-muted small mb-0">
                        Pindai kode QR ini dengan kamera ponsel Anda untuk langsung mengunduh aplikasi
                    </p>
                </div>

                <div class="download-note mt-3">
                    <p class="mb-3 text-muted">
                        QR Code ini akan mengarahkan Anda ke halaman download yang sesuai dengan perangkat Anda
                    </p>
                    
                    <!-- System Requirements -->
                    <div class="system-requirements bg-light rounded-3 p-3">
                        <h6 class="fw-semibold mb-2">
                            <i class="bi bi-gear me-2"></i>Persyaratan Sistem
                        </h6>
                        <div class="row text-sm">
                            <div class="col-12">
                                <i class="bi bi-android2 me-2 text-success"></i>Android 10.0+
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mt-5">
    <div class="col-lg-8">
        <div class="testimonial-card text-center" data-aos="zoom-in" data-aos-delay="400">
            <div class="d-flex justify-content-center mb-3">
                <div class="stars">
                    <?php for($i = 0; $i < 5; $i++): ?>
                    <i class="bi bi-star-fill text-warning"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <h5 class="fw-bold mb-3">Bergabung dengan 3,410+ Mahasiswa</h5>
            <p class="mb-0 text-muted">Yang telah merasakan kemudahan pengelolaan organisasi dengan MyOrmawa</p>
            <div class="rating-detail mt-2">
                <strong>4.9/5 Rating</strong>
            </div>
            
            <!-- Download Statistics -->
            <div class="download-stats mt-3 pt-3 border-top">
                <div class="row justify-content-center">
                    <div class="col-4">
                        <div class="stat-item text-center">
                            <h6 class="fw-bold mb-1">3,410+</h6>
                            <small class="text-muted">Downloads</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item text-center">
                            <h6 class="fw-bold mb-1">4.9★</h6>
                            <small class="text-muted">Rating</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item text-center">
                            <h6 class="fw-bold mb-1">27+</h6>
                            <small class="text-muted">Organisasi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function trackDownload(platform) {
    // Track download analytics
    console.log('Download tracked:', platform);
    
    // Show loading state
    event.target.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengalihkan...';
    
    // Simulate redirect delay
    setTimeout(() => {
        alert('Redirect ke Google Play Store');
        // In real implementation, redirect to actual store URLs
        // window.open('https://play.google.com/store');
        
        // Reset button
        event.target.innerHTML = '<i class="bi bi-google-play me-3 fs-4"></i><div class="text-start"><small class="d-block text-white">Download di</small><strong class="text-white">Google Play</strong></div>';
    }, 1500);
}
</script>