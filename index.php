<?php
// Start session and set error reporting for debugging
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include all necessary classes
require_once 'classes/Page.php';
require_once 'classes/Navigation.php';
require_once 'classes/Hero.php';
require_once 'classes/Features.php';
require_once 'classes/Statistics.php';
require_once 'classes/ContactForm.php';

// Initialize page and components
$page = new Page('MyOrmawa - Revolusi Digital Organisasi Mahasiswa Polije');
$navigation = new Navigation('beranda');
$hero = new Hero();
$features = new Features();
$statistics = new Statistics();
$contactForm = new ContactForm();

// Handle contact form submission
$formMessage = '';
if ($_POST && isset($_POST['contact_submit'])) {
    $result = $contactForm->processForm($_POST);
    $formMessage = $result['message'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page->getTitle(); ?></title>
    <meta name="description" content="<?php echo $page->getDescription(); ?>">
    <meta name="keywords" content="<?php echo $page->getKeywords(); ?>">
    <meta name="author" content="<?php echo $page->getAuthor(); ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient-secondary" href="#home">
                <?php echo $navigation->getBrandName(); ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <?php foreach ($navigation->getMenuItems() as $key => $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $navigation->isActive($key); ?>" href="<?php echo $item['url']; ?>">
                            <?php echo $item['label']; ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="navbar-nav">
                    <button class="btn btn-gradient-secondary" onclick="openLoginModal()">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <?php include 'components/hero.php'; ?>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold">
                        <span class="text-dark">Fitur</span> 
                        <span class="text-gradient-secondary">Unggulan</span>
                    </h2>
                    <p class="lead text-muted"><?php echo $features->getSectionDescription(); ?></p>
                </div>
            </div>
            <?php include 'components/features.php'; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-light-purple">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-4">Siap untuk Digitalisasi Organisasi Anda?</h2>
                    <p class="lead mb-4">Bergabunglah dengan revolusi digital untuk organisasi mahasiswa yang lebih efisien dan modern</p>
                    <a href="#download" class="btn btn-gradient-primary btn-lg me-3">
                        <i class="bi bi-download me-2"></i>Download Sekarang
                    </a>
                    <a href="#contact" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-envelope me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics-section py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold">
                        <span class="text-dark">Statistik</span> 
                        <span class="text-gradient-secondary">Platform</span>
                    </h2>
                    <p class="lead text-muted"><?php echo $statistics->getSectionDescription(); ?></p>
                </div>
            </div>
            <?php include 'components/statistics.php'; ?>
        </div>
    </section>

    <!-- Mobile Preview Section -->
    <section id="about" class="mobile-preview-section py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold">
                        <span class="text-dark">Preview</span> 
                        <span class="text-gradient-secondary">Aplikasi Mobile</span>
                    </h2>
                    <p class="lead text-muted">Jelajahi antarmuka yang intuitif dan fitur-fitur canggih dalam aplikasi MyOrmawa</p>
                </div>
            </div>
            <?php include 'components/mobile-preview.php'; ?>
        </div>
    </section>

    <!-- Download Section -->
    <section id="download" class="download-section py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold">
                        <span class="text-dark">Download</span> 
                        <span class="text-gradient-secondary">MyOrmawa</span>
                    </h2>
                    <p class="lead text-muted">Dapatkan aplikasi MyOrmawa sekarang juga dan mulai revolusi digital organisasi mahasiswa Anda</p>
                </div>
            </div>
            <?php include 'components/download.php'; ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold">
                        <span class="text-dark">Hubungi</span> 
                        <span class="text-gradient-secondary">Kami</span>
                    </h2>
                    <p class="lead text-muted"><?php echo $contactForm->getSectionDescription(); ?></p>
                </div>
            </div>
            <?php include 'components/contact.php'; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Brand Section - 3 columns -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-brand">
                        <h5 class="fw-bold mb-3" style="color: #00D7FF;">MyOrmawa</h5>
                        <p class="text-light mb-4">Platform digital terdepan untuk revolusi pengelolaan organisasi mahasiswa di Politeknik Negeri Jember.</p>
                        <div class="social-links">
                            <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
                            <a href="#" class="text-light me-3"><i class="bi bi-twitter fs-5"></i></a>
                            <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
                            <a href="#" class="text-light"><i class="bi bi-youtube fs-5"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Menu Utama - 2 columns -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-semibold mb-3">Menu Utama</h6>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-light text-decoration-none">Beranda</a></li>
                        <li><a href="#features" class="text-light text-decoration-none">Fitur</a></li>
                        <li><a href="#about" class="text-light text-decoration-none">Tentang</a></li>
                        <li><a href="#download" class="text-light text-decoration-none">Download</a></li>
                        <li><a href="#contact" class="text-light text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Dukungan - 2 columns -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-semibold mb-3">Dukungan</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Panduan Pengguna</a></li>
                        <li><a href="#" class="text-light text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Dukungan Teknis</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                
                <!-- Kontak Kami - 4 columns with offset -->
                <div class="col-lg-4 col-md-6 offset-lg-1">
                    <h6 class="fw-semibold mb-3">Kontak Kami</h6>
                    <div class="contact-info">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-geo-alt footer-icon me-3"></i>
                            <div>
                                <div>Politeknik Negeri Jember</div>
                                <small class="text-light">Jl. Mastrip 164, Jember 68121</small><br>
                                <small class="text-light">Jawa Timur, Indonesia</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-telephone footer-icon me-3"></i>
                            <span>+62 331 123 4567</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-envelope footer-icon me-3"></i>
                            <span>hello@myormawa.com</span>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 MyOrmawa. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light text-decoration-none me-3">Kebijakan Privasi</a>
                    <a href="#" class="text-light text-decoration-none me-3">Syarat Layanan</a>
                    <a href="#" class="text-light text-decoration-none">Cookie Policy</a>
                </div>
            </div>
            <div class="text-center mt-3">
                <small class="text-muted">Dikembangkan dengan ❤️ untuk kemajuan organisasi mahasiswa Indonesia</small>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0 pb-1">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-2">
                    <div class="mb-5">
                        <h5 class="fw-bold text-gradient-secondary mb-2" id="loginModalLabel">Login Admin</h5>
                        <p class="text-muted mb-0">Masuk ke dashboard administrasi MyOrmawa</p>
                    </div>
                    
                    <div id="loginAlert" class="alert alert-danger d-none" role="alert">
                        Email atau password salah!
                    </div>

                    <form id="loginForm">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" 
                                    class="contact-form form-control form-control-lg" 
                                    name="email" 
                                    placeholder="admin@myormawa.com" 
                                    value="admin@myormawa.com" 
                                    required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="position-relative">
                                <input type="password" 
                                        class="contact-form form-control form-control-lg pe-5" 
                                        name="password" 
                                        placeholder="Masukkan password" 
                                        value="admin123" 
                                        required 
                                        id="passwordInput">
                                <button class="btn position-absolute top-50 end-0 translate-middle-y me-2" 
                                        type="button" 
                                        id="togglePassword"
                                        style="border: none; background: transparent; color: #6c757d;">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gradient-primary btn-lg w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p class="text-muted small">
                            Sistem ini khusus untuk administrator organisasi mahasiswa.<br>
                            Hubungi IT Support jika mengalami kesulitan login.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Message Modal -->
    <?php if ($formMessage): ?>
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Notifikasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php echo htmlspecialchars($formMessage); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

    <script>
        // Initialize AOS
        AOS.init();
        
        <?php if ($formMessage): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
            messageModal.show();
        });
        <?php endif; ?>

        // Login Modal Functions
        function openLoginModal() {
            const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        }

        // Login Form Handler
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[name="email"]').value;
            const password = this.querySelector('input[name="password"]').value;
            const alertDiv = document.getElementById('loginAlert');
            
            if (email === 'admin@myormawa.com' && password === 'admin123') {
                alertDiv.classList.add('d-none');
                alert('Login berhasil! Redirect ke dashboard...');
                // Here you would redirect to admin dashboard
                // window.location.href = 'admin/dashboard.php';
            } else {
                alertDiv.classList.remove('d-none');
            }
        });

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('passwordInput');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>