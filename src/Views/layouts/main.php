<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Sci-Bono TMS') ?> - Sci-Bono Training Management System</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= asset('images/favicon.ico') ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">

    <?php if (isset($additionalStyles)): ?>
        <?= $additionalStyles ?>
    <?php endif; ?>
</head>
<body>
    <!-- Header -->
    <header class="nav-dark-demo">
        <div class="ds-container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <a href="<?= url('/') ?>" class="nav-logo">Sci-Bono TMS</a>

            <nav>
                <ul class="nav-menu">
                    <li><a href="<?= url('/') ?>" class="nav-item <?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">Home</a></li>

                    <?php if (auth()->check()): ?>
                        <!-- Authenticated User Navigation -->
                        <li><a href="<?= url('/dashboard') ?>" class="nav-item <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>

                        <?php if (auth()->hasRole(['super_admin', 'admin'])): ?>
                            <li><a href="<?= url('/admin/users') ?>" class="nav-item <?= ($currentPage ?? '') === 'admin-users' ? 'active' : '' ?>">Users</a></li>
                            <li><a href="<?= url('/admin/organizations') ?>" class="nav-item <?= ($currentPage ?? '') === 'admin-orgs' ? 'active' : '' ?>">Organizations</a></li>
                            <li><a href="<?= url('/admin/reports') ?>" class="nav-item <?= ($currentPage ?? '') === 'admin-reports' ? 'active' : '' ?>">Reports</a></li>
                            <li><a href="<?= url('/admin/system-health') ?>" class="nav-item <?= ($currentPage ?? '') === 'admin-health' ? 'active' : '' ?>">System Health</a></li>
                        <?php endif; ?>

                        <li><a href="<?= url('/courses') ?>" class="nav-item <?= ($currentPage ?? '') === 'courses' ? 'active' : '' ?>">Courses</a></li>

                        <!-- User Dropdown -->
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-item dropdown-toggle">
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
                        <li><a href="<?= url('/auth/login') ?>" class="nav-item <?= ($currentPage ?? '') === 'login' ? 'active' : '' ?>">Login</a></li>
                        <li><a href="<?= url('/auth/register') ?>" class="btn btn-primary" style="margin-left: 1rem;">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="ds-container">
            <!-- Flash Messages -->
            <?php if (isset($_SESSION['_flash']['success'])): ?>
                <div class="card card-content" style="background-color: var(--secondary-green); color: var(--white); margin-bottom: var(--space-4);">
                    <?= e($_SESSION['_flash']['success']['value']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['_flash']['error'])): ?>
                <div class="card card-content" style="background-color: var(--secondary-red); color: var(--white); margin-bottom: var(--space-4);">
                    <?= e($_SESSION['_flash']['error']['value']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['_flash']['warning'])): ?>
                <div class="card card-content" style="background-color: var(--secondary-warm); color: var(--neutral-900); margin-bottom: var(--space-4);">
                    <?= e($_SESSION['_flash']['warning']['value']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['_flash']['info'])): ?>
                <div class="card card-content" style="background-color: var(--primary-accent); color: var(--white); margin-bottom: var(--space-4);">
                    <?= e($_SESSION['_flash']['info']['value']) ?>
                </div>
            <?php endif; ?>

            <!-- Page Content -->
            <?= $content ?? '' ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="ds-footer">
        <div class="ds-container">
            <p>
                &copy; <?= date('Y') ?> Sci-Bono Discovery Centre. All rights reserved.
                <br>
                Version <?= APP_VERSION ?> - Build <?= APP_BUILD ?>
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= asset('js/app.js') ?>"></script>

    <?php if (isset($additionalScripts)): ?>
        <?= $additionalScripts ?>
    <?php endif; ?>
</body>
</html>
