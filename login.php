<?php
// File ini opsional karena login sudah diintegrasikan ke modal di index.php
// Tetapi tetap disediakan untuk akses langsung jika diperlukan
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'classes/Page.php';

$page = new Page('Login Admin - MyOrmawa');

// Demo credentials
$demoCredentials = [
    'email' => 'admin@myormawa.com',
    'password' => 'admin123'
];

$loginMessage = '';
if ($_POST && isset($_POST['login_submit'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email === $demoCredentials['email'] && $password === $demoCredentials['password']) {
        $loginMessage = ['type' => 'success', 'message' => 'Login berhasil! Redirect ke dashboard...'];
        // Here you would redirect to admin dashboard
        // header('Location: admin/dashboard.php');
    } else {
        $loginMessage = ['type' => 'error', 'message' => 'Email atau password salah!'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page->getTitle(); ?></title>
    <meta name="description" content="<?php echo $page->getDescription(); ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <style>
        .login-form-field {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
            width: 100%;
        }
        
        .login-form-field:focus {
            outline: none;
            border-color: #5800ff;
            box-shadow: 0 0 0 0.2rem rgba(88, 0, 255, 0.1);
        }
        
        .login-form-field::placeholder {
            color: #6c757d;
            opacity: 0.8;
        }
    </style>
</head>

<body class="login-page">
    <div class="container-fluid vh-100">
        <div class="row h-100">
            <!-- Left Side - Login Form -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                <div class="login-form-container p-4" style="max-width: 400px; width: 100%;">
                    <div class="mb-5">
                        <h2 class="fw-bold text-gradient-secondary mb-2">Login Admin</h2>
                        <p class="text-muted">Masuk ke dashboard administrasi MyOrmawa</p>
                    </div>

                    <?php if ($loginMessage): ?>
                    <div class="alert alert-<?php echo $loginMessage['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                        <?php echo htmlspecialchars($loginMessage['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="login-form">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" 
                                    class="login-form-field" 
                                    name="email" 
                                    placeholder="admin@myormawa.com" 
                                    value="admin@myormawa.com" 
                                    required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="position-relative">
                                <input type="password" 
                                        class="login-form-field pe-5" 
                                        name="password" 
                                        placeholder="Masukkan password" 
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

                        <button type="submit" name="login_submit" class="btn btn-gradient-primary btn-lg w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small">
                            Sistem ini khusus untuk administrator organisasi mahasiswa.<br>
                            Hubungi IT Support jika mengalami kesulitan login.
                        </p>
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Side - Hero Image -->
            <div class="col-lg-6 d-none d-lg-block position-relative overflow-hidden bg-gradient-primary">
                <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                    <div class="mb-4">
                        <div class="mb-3">
                            <i class="bi bi-shield-check display-1 text-white"></i>
                        </div>
                        <h3 class="fw-bold mb-3">MyOrmawa</h3>
                        <h4 class="fw-light mb-4">Admin Dashboard</h4>
                    </div>
                    <div class="feature-highlights">
                        <div class="d-flex align-items-center mb-3 justify-content-center">
                            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                            <span>Manajemen Organisasi Terintegrasi</span>
                        </div>
                        <div class="d-flex align-items-center mb-3 justify-content-center">
                            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                            <span>Sistem Absensi QR Code</span>
                        </div>
                        <div class="d-flex align-items-center mb-3 justify-content-center">
                            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                            <span>Analytics & Reporting</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                            <span>Real-time Monitoring</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <script>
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

        // Auto-fill demo password for convenience
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('passwordInput');
            passwordInput.value = 'admin123';
        });
    </script>
</body>
</html>