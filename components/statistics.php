<div class="row g-4 text-center">
    <?php foreach ($statistics->getStats() as $index => $stat): ?>
    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="<?php echo $index * 100; ?>">
        <div class="stat-card p-4">
            <div class="stat-number text-gradient-primary display-4 fw-bold mb-2" 
                    data-target="<?php echo $stat['number']; ?>">
                <?php echo $stat['number']; ?>
            </div>
            <h5 class="fw-semibold mb-2"><?php echo $stat['label']; ?></h5>
            <p class="text-muted small mb-0"><?php echo $stat['description']; ?></p>
            
            <!-- Progress indicator for visual appeal -->
            <div class="progress mt-3" style="height: 4px;">
                <div class="progress-bar bg-gradient-primary" 
                    role="progressbar" 
                    style="width: <?php echo ($index + 1) * 25; ?>%"
                    aria-valuenow="<?php echo ($index + 1) * 25; ?>" 
                    aria-valuemin="0" 
                    aria-valuemax="100">
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row mt-4">
    <div class="col-12 text-center">
        <div class="statistics-note bg-light rounded-4 p-4">
            <h6 class="fw-semibold mb-2 text-primary">
                Informasi Statistik
            </h6>
            <p class="mb-0 text-muted"><?php echo $statistics->getNote(); ?></p>
            <small class="text-muted">Terakhir diperbarui: <?php echo date('d F Y, H:i'); ?> WIB</small>
        </div>
    </div>
</div>