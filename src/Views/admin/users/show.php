<?php
/**
 * Admin User Management - User Details
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8);">
        <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
            <a href="<?= url('/admin/users') ?>" style="color: var(--primary-blue); text-decoration: none;">Users</a>
            <span>/</span>
            <span><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1 class="ds-section-title"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h1>
                <p class="ds-section-desc"><?= htmlspecialchars($user['email']) ?></p>
            </div>
            <div>
                <a href="<?= url('/admin/users/' . $user['id'] . '/edit') ?>" class="btn btn-primary">
                    ✏️ Edit User
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="card card-content" style="background-color: var(--secondary-green); color: var(--white); margin-bottom: var(--space-4);">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <!-- User Information -->
        <div style="display: flex; flex-direction: column; gap: var(--space-8);">
            <!-- Basic Info Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Personal Information</h5>
                <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-4);">
                    <dt>Full Name:</dt>
                    <dd><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></dd>

                    <dt>Email Address:</dt>
                    <dd>
                        <?= htmlspecialchars($user['email']) ?>
                        <?php if ($user['email_verified_at']): ?>
                            <span class="badge badge-success" style="margin-left: var(--space-2);">Verified</span>
                        <?php else: ?>
                            <span class="badge badge-warning" style="margin-left: var(--space-2);">Unverified</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Organization:</dt>
                    <dd>
                        <?php if (!empty($user['organization_name'])): ?>
                            <?= htmlspecialchars($user['organization_name']) ?>
                        <?php else: ?>
                            <span style="color: var(--neutral-500);">Not assigned</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Roles:</dt>
                    <dd style="display: flex; flex-wrap: wrap; gap: var(--space-2);">
                        <?php if (!empty($roles)): ?>
                            <?php foreach ($roles as $role):
                                $badgeClass = match($role['name']) {
                                    'super_admin' => 'badge-error',
                                    'admin' => 'badge-warning',
                                    'organization_admin' => 'badge-info',
                                    'program_manager' => 'badge-info',
                                    'trainer' => 'badge-primary',
                                    'learner' => 'badge-success',
                                    default => 'badge-default'
                                };
                            ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($role['display_name']) ?>
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span style="color: var(--neutral-500);">No roles assigned</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Status:</dt>
                    <dd>
                        <?php if ($user['deleted_at']): ?>
                            <span class="badge badge-error">Inactive</span>
                            <small style="color: var(--neutral-500); margin-left: var(--space-2);">(Deactivated on <?= date('M d, Y', strtotime($user['deleted_at'])) ?>)</small>
                        <?php else: ?>
                            <span class="badge badge-success">Active</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Member Since:</dt>
                    <dd><?= date('F d, Y', strtotime($user['created_at'])) ?></dd>

                    <dt>Last Updated:</dt>
                    <dd><?= date('F d, Y g:i A', strtotime($user['updated_at'])) ?></dd>
                </dl>
            </div>

            <!-- Activity Statistics Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Activity Statistics</h5>
                <div class="ds-stat-grid">
                    <div class="stat-card">
                        <div class="stat-value"><?= $enrollments_count ?></div>
                        <div class="stat-label">Course Enrollments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $courses_created_count ?></div>
                        <div class="stat-label">Courses Created</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Certificates Earned</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div style="display: flex; flex-direction: column; gap: var(--space-8);">
            <!-- Quick Actions Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Quick Actions</h5>
                <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                    <a href="<?= url('/admin/users/' . $user['id'] . '/edit') ?>" class="btn btn-secondary">
                        ✏️ Edit User
                    </a>
                    <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-secondary">
                        📚 View Enrollments
                    </a>
                    <button type="button" class="btn btn-secondary" onclick="alert('Password reset functionality coming soon')">
                        🔑 Reset Password
                    </button>
                </div>
            </div>

            <!-- System Info Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">System Information</h5>
                <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3);">
                    <dt>User ID:</dt>
                    <dd>#<?= $user['id'] ?></dd>

                    <dt>Account Type:</dt>
                    <dd>
                        <?= !empty($user['organization_id']) ? 'Organization' : 'Individual' ?>
                    </dd>

                    <?php if ($user['email_verified_at']): ?>
                        <dt>Email Verified:</dt>
                        <dd><?= date('M d, Y', strtotime($user['email_verified_at'])) ?></dd>
                    <?php endif; ?>

                    <?php if (!empty($user['last_login_at'])): ?>
                        <dt>Last Login:</dt>
                        <dd><?= date('M d, Y', strtotime($user['last_login_at'])) ?></dd>
                    <?php endif; ?>

                    <?php if (!empty($user['last_login_ip'])): ?>
                        <dt>Last IP:</dt>
                        <dd><code><?= htmlspecialchars($user['last_login_ip']) ?></code></dd>
                    <?php endif; ?>
                </dl>
            </div>

            <!-- Danger Zone Card -->
            <div class="card card-content" style="border-left: 4px solid var(--secondary-red);">
                <h5 class="card-title" style="color: var(--secondary-red);">
                    <i class="bi bi-exclamation-triangle"></i> Danger Zone
                </h5>
                <div style="margin-top: var(--space-4);">
                    <?php if ($user['deleted_at']): ?>
                        <p class="card-desc">This user account is currently inactive and cannot log in.</p>
                        <form method="POST" action="<?= url('/admin/users/' . $user['id'] . '/activate') ?>" style="margin-top: var(--space-4);">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                ✅ Activate User
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="card-desc">Deactivating this user will prevent them from logging in. Their data will be preserved.</p>
                        <form method="POST" action="<?= url('/admin/users/' . $user['id'] . '/delete') ?>" onsubmit="return confirm('Are you sure you want to deactivate this user? They will not be able to log in.')" style="margin-top: var(--space-4);">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger" style="width: 100%;">
                                🗑️ Deactivate User
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
