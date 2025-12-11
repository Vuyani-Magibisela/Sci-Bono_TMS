<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= e($title ?? 'Sci-Bono TMS') ?> - Sci-Bono Training Management System</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= asset('images/favicon.ico') ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">

    <?php if (isset($additionalStyles)): ?>
        <?= $additionalStyles ?>
    <?php endif; ?>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1 class="logo-text">
                        <span class="logo-sci">SCI</span><span class="logo-bono">-BONO</span>
                        <span class="logo-subtitle">TMS</span>
                    </h1>
                </div>

                <nav class="nav">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="<?= url('/') ?>" class="nav-link <?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">
                                Home
                            </a>
                        </li>

                        <?php if (auth()->check()): ?>
                            <!-- Authenticated User Navigation -->
                            <li class="nav-item">
                                <a href="<?= url('/dashboard') ?>" class="nav-link <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                                    Dashboard
                                </a>
                            </li>

                            <?php if (auth()->hasRole(['super_admin', 'admin'])): ?>
                                <li class="nav-item">
                                    <a href="<?= url('/admin/users') ?>" class="nav-link <?= ($currentPage ?? '') === 'admin-users' ? 'active' : '' ?>">
                                        Users
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= url('/admin/organizations') ?>" class="nav-link <?= ($currentPage ?? '') === 'admin-orgs' ? 'active' : '' ?>">
                                        Organizations
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= url('/admin/reports') ?>" class="nav-link <?= ($currentPage ?? '') === 'admin-reports' ? 'active' : '' ?>">
                                        Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= url('/admin/system-health') ?>" class="nav-link <?= ($currentPage ?? '') === 'admin-health' ? 'active' : '' ?>">
                                        System Health
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a href="<?= url('/courses') ?>" class="nav-link <?= ($currentPage ?? '') === 'courses' ? 'active' : '' ?>">
                                    Courses
                                </a>
                            </li>

                            <!-- User Dropdown -->
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle">
                                    <?= e(auth()->user()['first_name'] ?? 'User') ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="<?= url('/profile') ?>" class="dropdown-item">Profile</a></li>
                                    <li><a href="<?= url('/settings') ?>" class="dropdown-item">Settings</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="<?= url('/auth/logout') ?>" style="display: inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="dropdown-item text-danger">
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <!-- Guest Navigation -->
                            <li class="nav-item">
                                <a href="<?= url('/auth/login') ?>" class="nav-link <?= ($currentPage ?? '') === 'login' ? 'active' : '' ?>">
                                    Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= url('/auth/register') ?>" class="nav-link <?= ($currentPage ?? '') === 'register' ? 'active' : '' ?>">
                                    Register
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="container">
            <!-- Flash Messages (for future use) -->
            <?php if (isset($_SESSION['_flash']['success'])): ?>
                <div class="alert alert-success">
                    <?= e($_SESSION['_flash']['success']['value']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['_flash']['error'])): ?>
                <div class="alert alert-error">
                    <?= e($_SESSION['_flash']['error']['value']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['_flash']['warning'])): ?>
                <div class="alert alert-warning">
                    <?= e($_SESSION['_flash']['warning']['value']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['_flash']['info'])): ?>
                <div class="alert alert-info">
                    <?= e($_SESSION['_flash']['info']['value']) ?>
                </div>
            <?php endif; ?>

            <!-- Page Content -->
            <?= $content ?? '' ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p class="footer-text">
                    &copy; <?= date('Y') ?> Sci-Bono Discovery Centre. All rights reserved.
                </p>
                <p class="footer-version">
                    Version <?= APP_VERSION ?> - Build <?= APP_BUILD ?>
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= asset('js/app.js') ?>"></script>

    <?php if (isset($additionalScripts)): ?>
        <?= $additionalScripts ?>
    <?php endif; ?>
</body>
</html>
