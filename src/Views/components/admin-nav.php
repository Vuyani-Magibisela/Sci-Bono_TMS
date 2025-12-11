<?php
/**
 * Admin Navigation Component
 * Provides consistent navigation across admin pages
 */
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= url('/dashboard') ?>">
            <strong>Sci-Bono TMS</strong> Admin
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/dashboard') ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <?php if (auth()->hasRole(['super_admin', 'admin'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/admin/users') ?>">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/admin/organizations') ?>">
                            <i class="bi bi-building"></i> Organizations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/admin/reports') ?>">
                            <i class="bi bi-graph-up"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/admin/system-health') ?>">
                            <i class="bi bi-heart-pulse"></i> System Health
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/admin/dev-status') ?>">
                            <i class="bi bi-info-circle"></i> Dev Status
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/courses') ?>">
                        <i class="bi bi-book"></i> Courses
                    </a>
                </li>
            </ul>

            <!-- User Info & Logout -->
            <div class="d-flex align-items-center">
                <span class="text-light me-3">
                    <i class="bi bi-person-circle"></i>
                    <?= e(auth()->user()['first_name'] ?? 'User') ?>
                    <?= e(auth()->user()['last_name'] ?? '') ?>
                </span>

                <form method="POST" action="<?= url('/auth/logout') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
.navbar-dark .nav-link:hover {
    color: #00b5e2 !important;
}

.navbar-dark .nav-link.active {
    color: #00b5e2 !important;
    font-weight: 600;
}

.navbar-brand {
    font-family: 'Orbitron', sans-serif;
}
</style>
