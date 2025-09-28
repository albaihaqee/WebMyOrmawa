<div class="row g-4">
    <?php 
    $featureIcons = [
        'person-plus-fill',      // Pendaftaran Dinamis
        'calendar-event-fill',   // Manajemen Event & Absensi QR
        'people-fill',           // Manajemen Ormawa
        'qr-code-scan',          // QR Code Technology
        'shield-fill-check',     // Keamanan Data
        'bar-chart-fill'         // Analytics & Reporting
    ];
    
    foreach ($features->getFeatures() as $index => $feature): ?>
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
        <div class="feature-card h-100 p-4 rounded-4 border-0 shadow-sm bg-white">
            <div class="feature-icon text-center mb-4">
                <div class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-circle" 
                        style="width: 80px; height: 80px; background: #f8f9fa;">
                    <i class="bi bi-<?php echo $featureIcons[$index]; ?> fs-1 feature-icon-<?php echo $index + 1; ?>"></i>
                </div>
            </div>
            <div class="text-center">
                <h4 class="fw-bold mb-3 text-dark"><?php echo $feature['title']; ?></h4>
                <p class="text-muted mb-0"><?php echo $feature['description']; ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if ($features->getFeatureCount() > 6): ?>
<div class="row mt-5">
    <div class="col-12 text-center">
        <button class="btn btn-outline-primary" id="showMoreFeatures">
            <i class="bi bi-plus-circle me-2"></i>Lihat Fitur Lainnya
        </button>
    </div>
</div>
<?php endif; ?>