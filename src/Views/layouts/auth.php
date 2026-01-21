<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Authentication') ?> - Sci-Bono TMS</title>
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body style="background-color: var(--neutral-100);">
    <div class="ds-container" style="display: flex; flex-direction: column; justify-content: center; min-height: 100vh;">
        <div style="max-width: 400px; margin: auto; width: 100%;">
            <!-- Logo Header -->
            <div style="text-align: center; margin-bottom: var(--space-8);">
                <a href="<?= url('/') ?>" class="nav-logo" style="font-size: var(--text-3xl);">Sci-Bono TMS</a>
            </div>

            <!-- Flash Messages -->
            <?php if ($this->session()->hasFlash('success')): ?>
                <div class="card card-content" style="margin-bottom: var(--space-4); background-color: var(--secondary-green); color: white;">
                    <?= e($this->session()->getFlash('success')) ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session()->hasFlash('error')): ?>
                <div class="card card-content" style="margin-bottom: var(--space-4); background-color: var(--secondary-red); color: white;">
                    <?= e($this->session()->getFlash('error')) ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session()->hasFlash('warning')): ?>
                <div class="card card-content" style="margin-bottom: var(--space-4); background-color: var(--secondary-warm); color: white;">
                    <?= e($this->session()->getFlash('warning')) ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session()->hasFlash('info')): ?>
                <div class="card card-content" style="margin-bottom: var(--space-4); background-color: var(--primary-accent); color: white;">
                    <?= e($this->session()->getFlash('info')) ?>
                </div>
            <?php endif; ?>

            <!-- Main Content -->
            <div class="card card-content">
                <?= $content ?? '' ?>
            </div>

            <!-- Footer -->
            <div style="text-align: center; margin-top: var(--space-8); color: var(--neutral-500);">
                <p>&copy; <?= date('Y') ?> Sci-Bono Discovery Centre. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
