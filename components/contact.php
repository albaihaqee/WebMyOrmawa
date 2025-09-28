<div class="row g-5">
    <div class="col-lg-8" data-aos="fade-right">
        <div class="contact-form-section">
            <h4 class="fw-bold mb-4"><?php echo $contactForm->getFormTitle(); ?></h4>
            <p class="text-muted mb-4"><?php echo $contactForm->getFormDescription(); ?></p>

            <form method="POST" class="contact-form needs-validation" id="contactForm" novalidate>
                <div class="row g-3">
                    <!-- Name field - full width -->
                    <div class="col-12">
                        <label for="name" class="form-label fw-medium">Nama Lengkap</label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               class="form-control form-control-lg" 
                               placeholder="Masukkan nama lengkap Anda" 
                               required>
                        <div class="invalid-feedback">
                            Nama lengkap wajib diisi.
                        </div>
                    </div>
                    
                    <!-- Email field - full width, below name -->
                    <div class="col-12">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" 
                               name="email" 
                               id="email"
                               class="form-control form-control-lg" 
                               placeholder="masukkan@email.anda" 
                               required>
                        <div class="invalid-feedback">
                            Format email tidak valid.
                        </div>
                    </div>
                    
                    <!-- Message field - full width -->
                    <div class="col-12">
                        <label for="message" class="form-label fw-medium">Pesan</label>
                        <textarea name="message" 
                                  id="message"
                                  class="form-control" 
                                  rows="5"
                                  placeholder="Tulis pesan Anda di sini..." 
                                  required></textarea>
                        <div class="invalid-feedback">
                            Pesan wajib diisi.
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="agree" required>
                            <label class="form-check-label" for="agree">
                                Saya setuju dengan <a href="#" class="text-primary">syarat dan ketentuan</a> yang berlaku
                            </label>
                            <div class="invalid-feedback">
                                Anda harus menyetujui syarat dan ketentuan.
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" name="contact_submit" class="btn btn-gradient-primary btn-lg px-5">
                            <i class="bi bi-send me-2"></i>Kirim Pesan
                        </button>
                        <button type="reset" class="btn btn-outline-primary btn-lg px-4 ms-3">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4" data-aos="fade-left" data-aos-delay="200">
        <div class="contact-info-section">
            <h4 class="fw-bold mb-4">Informasi Kontak</h4>
            <p class="text-muted mb-4">
                Kami berkomitmen memberikan layanan terbaik untuk mendukung kegiatan organisasi mahasiswa di Politeknik Negeri Jember.
            </p>

            <?php $contactInfo = $contactForm->getContactInfo(); ?>
            
            <div class="contact-info">
                <div class="info-item d-flex align-items-start mb-4">
                    <div class="info-icon email me-3">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold mb-1">Email</h6>
                        <p class="text-muted mb-1"><?php echo $contactInfo['email']; ?></p>
                        <small class="text-muted">Kirim email untuk pertanyaan umum</small>
                    </div>
                </div>

                <div class="info-item d-flex align-items-start mb-4">
                    <div class="info-icon phone me-3">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold mb-1">Telepon</h6>
                        <p class="text-muted mb-1"><?php echo $contactInfo['phone']; ?></p>
                        <small class="text-muted">Hubungi kami di jam kerja</small>
                    </div>
                </div>

                <div class="info-item d-flex align-items-start mb-4">
                    <div class="info-icon address me-3">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold mb-1">Alamat</h6>
                        <p class="text-muted mb-1"><?php echo $contactInfo['address']; ?></p>
                        <small class="text-muted"><?php echo $contactInfo['full_address']; ?></small><br>
                        <small class="text-muted"><?php echo $contactInfo['city']; ?>, <?php echo $contactInfo['province']; ?></small>
                    </div>
                </div>
            </div>

            <div class="operating-hours bg-light rounded-4 p-4 mt-4">
                <h6 class="fw-semibold mb-3 text-primary">
                    <i class="bi bi-clock me-2"></i>Jam Operasional
                </h6>
                <div class="hours-list">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Senin - Jumat</span>
                        <strong>08:00 - 17:00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sabtu</span>
                        <strong>08:00 - 12:00</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Minggu</span>
                        <span class="text-muted">Tutup</span>
                    </div>
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="social-media mt-4">
                <h6 class="fw-semibold mb-3">Ikuti Kami</h6>
                <div class="social-links d-flex gap-3">
                    <a href="#" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- FAQ Link -->
            <div class="faq-link mt-4 p-3 bg-primary bg-opacity-10 rounded-3">
                <h6 class="fw-semibold text-primary mb-2">
                    <i class="bi bi-question-circle me-2"></i>Pertanyaan Umum
                </h6>
                <p class="mb-2 small">Temukan jawaban untuk pertanyaan yang sering diajukan</p>
                <a href="#" class="btn btn-sm btn-primary">Lihat FAQ</a>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation and submission
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (this.checkValidity()) {
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
                
                // Simulate form processing
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    
                    // Show success message
                    showNotification('Pesan berhasil dikirim! Tim kami akan menghubungi Anda segera.', 'success');
                    this.reset();
                    this.classList.remove('was-validated');
                }, 2000);
            }
            
            this.classList.add('was-validated');
        });
    }

    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        `;

        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
});
</script>