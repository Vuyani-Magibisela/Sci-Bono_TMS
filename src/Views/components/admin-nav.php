<?php
/**
 * Admin Navigation Component
 * Provides consistent navigation across admin pages
 */
?>

<nav class="nav-dark-demo" style="margin-bottom: var(--space-8);">
    <div class="ds-container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <a class="nav-logo" href="<?= url('/dashboard') ?>">
            <strong>Sci-Bono TMS</strong> Admin
        </a>

        <!-- Toggler for mobile (if needed, this would require JS to function) -->
        <button class="btn btn-icon btn-ghost" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation" style="display: none;">
            ☰
        </button>

        <div style="display: flex; gap: var(--space-2);" id="adminNavbar">
            <ul class="nav-menu">
                <li>
                    <a class="nav-item" href="<?= url('/dashboard') ?>">
                        📊 Dashboard
                    </a>
                </li>

                <?php if (auth()->hasRole(['super_admin', 'admin'])): ?>
                    <li>
                        <a class="nav-item" href="<?= url('/admin/users') ?>">
                            🧑‍💻 Users
                        </a>
                    </li>
                    <li>
                        <a class="nav-item" href="<?= url('/admin/organizations') ?>">
                            🏢 Organizations
                        </a>
                    </li>
                    <li>
                        <a class="nav-item" href="<?= url('/admin/reports') ?>">
                            📈 Reports
                        </a>
                    </li>
                    <li>
                        <a class="nav-item" href="<?= url('/admin/system-health') ?>">
                            ❤️ System Health
                        </a>
                    </li>
                    <li>
                        <a class="nav-item" href="<?= url('/admin/dev-status') ?>">
                            ℹ️ Dev Status
                        </a>
                    </li>
                <?php endif; ?>

                <li>
                    <a class="nav-item" href="<?= url('/courses') ?>">
                        📚 Courses
                    </a>
                </li>
            </ul>

            <!-- User Info & Logout -->
            <div style="display: flex; align-items: center; gap: var(--space-3); color: var(--neutral-300);">
                <span>
                    👤
                    <?= e(auth()->user()['first_name'] ?? 'User') ?>
                    <?= e(auth()->user()['last_name'] ?? '') ?>
                </span>

                <form method="POST" action="<?= url('/auth/logout') ?>" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-secondary btn-sm">
                        ➡️ Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
