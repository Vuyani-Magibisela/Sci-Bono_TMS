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
                        <li class="nav-item">
                            <a href="<?= url('/test-db') ?>" class="nav-link <?= ($currentPage ?? '') === 'test-db' ? 'active' : '' ?>">
                                Test Database
                            </a>
                        </li>
                        <!-- More navigation items will be added when authentication is implemented -->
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
