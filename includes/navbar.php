<?php
$navItems = $navigation->getMenuItems();
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary fs-3" href="index.php">
            <img src="assets/img/logo.png" alt="MyOrmawa" height="40" class="me-2">
            MyOrmawa
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <?php foreach ($navItems as $key => $item): ?>
                <li class="nav-item">
                    <a class="nav-link fw-medium <?php echo $navigation->isActive($key); ?>" 
                        href="<?php echo $item['url']; ?>">
                        <?php echo $item['label']; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            
            <div class="d-flex align-items-center">
                <a href="login.php" class="btn btn-primary px-4 py-2 fw-medium">
                    <i class="bi bi-person-circle me-2"></i>Login
                </a>
            </div>
        </div>
    </div>
</nav>