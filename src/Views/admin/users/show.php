<?php
/**
 * Admin User Management - User Details
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/users">Users</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-1"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h1>
                <p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?></p>
            </div>
            <div>
                <a href="/admin/users/<?= $user['id'] ?>/edit" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Edit User
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="row">
        <!-- User Information -->
        <div class="col-lg-8">
            <!-- Basic Info Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Full Name:</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></dd>

                        <dt class="col-sm-3">Email Address:</dt>
                        <dd class="col-sm-9">
                            <?= htmlspecialchars($user['email']) ?>
                            <?php if ($user['email_verified']): ?>
                                <span class="badge bg-success ms-2">Verified</span>
                            <?php else: ?>
                                <span class="badge bg-warning ms-2">Unverified</span>
                            <?php endif; ?>
                        </dd>

                        <dt class="col-sm-3">Organization:</dt>
                        <dd class="col-sm-9">
                            <?php if (!empty($user['organization_name'])): ?>
                                <?= htmlspecialchars($user['organization_name']) ?>
                            <?php else: ?>
                                <span class="text-muted">Not assigned</span>
                            <?php endif; ?>
                        </dd>

                        <dt class="col-sm-3">Roles:</dt>
                        <dd class="col-sm-9">
                            <?php foreach ($roles as $role):
                                $badgeClass = match($role['name']) {
                                    'super_admin' => 'danger',
                                    'admin' => 'warning',
                                    'organization_manager' => 'info',
                                    'trainer' => 'primary',
                                    'learner' => 'success',
                                    default => 'secondary'
                                };
                            ?>
                                <span class="badge bg-<?= $badgeClass ?> me-1">
                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $role['name']))) ?>
                                </span>
                            <?php endforeach; ?>
                        </dd>

                        <dt class="col-sm-3">Status:</dt>
                        <dd class="col-sm-9">
                            <?php if ($user['deleted_at']): ?>
                                <span class="badge bg-danger">Inactive</span>
                                <small class="text-muted">(Deactivated on <?= date('M d, Y', strtotime($user['deleted_at'])) ?>)</small>
                            <?php else: ?>
                                <span class="badge bg-success">Active</span>
                            <?php endif; ?>
                        </dd>

                        <dt class="col-sm-3">Member Since:</dt>
                        <dd class="col-sm-9"><?= date('F d, Y', strtotime($user['created_at'])) ?></dd>

                        <dt class="col-sm-3">Last Updated:</dt>
                        <dd class="col-sm-9"><?= date('F d, Y g:i A', strtotime($user['updated_at'])) ?></dd>
                    </dl>
                </div>
            </div>

            <!-- Activity Statistics Card -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Activity Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-primary mb-1"><?= $enrollments_count ?></h3>
                                <p class="text-muted mb-0 small">Course Enrollments</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-success mb-1"><?= $courses_created_count ?></h3>
                                <p class="text-muted mb-0 small">Courses Created</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-info mb-1">0</h3>
                                <p class="text-muted mb-0 small">Certificates Earned</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/admin/users/<?= $user['id'] ?>/edit" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit User
                        </a>
                        <a href="/enrollments/course-roster/<?= $user['id'] ?>" class="btn btn-outline-info">
                            <i class="bi bi-book"></i> View Enrollments
                        </a>
                        <button type="button" class="btn btn-outline-warning" onclick="alert('Password reset functionality coming soon')">
                            <i class="bi bi-key"></i> Reset Password
                        </button>
                    </div>
                </div>
            </div>

            <!-- System Info Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">System Information</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-6">User ID:</dt>
                        <dd class="col-6">#<?= $user['id'] ?></dd>

                        <dt class="col-6">Account Type:</dt>
                        <dd class="col-6">
                            <?= !empty($user['organization_id']) ? 'Organization' : 'Individual' ?>
                        </dd>

                        <?php if ($user['email_verified_at']): ?>
                            <dt class="col-6">Email Verified:</dt>
                            <dd class="col-6"><?= date('M d, Y', strtotime($user['email_verified_at'])) ?></dd>
                        <?php endif; ?>

                        <?php if (!empty($user['last_login_at'])): ?>
                            <dt class="col-6">Last Login:</dt>
                            <dd class="col-6"><?= date('M d, Y g:i A', strtotime($user['last_login_at'])) ?></dd>
                        <?php endif; ?>

                        <?php if (!empty($user['last_login_ip'])): ?>
                            <dt class="col-6">Last IP:</dt>
                            <dd class="col-6"><code><?= htmlspecialchars($user['last_login_ip']) ?></code></dd>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <!-- Danger Zone Card -->
            <div class="card border-danger">
                <div class="card-header bg-danger bg-opacity-10 border-danger">
                    <h5 class="card-title mb-0 text-danger">
                        <i class="bi bi-exclamation-triangle"></i> Danger Zone
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($user['deleted_at']): ?>
                        <p class="card-text small">This user account is currently inactive and cannot log in.</p>
                        <form method="POST" action="/admin/users/<?= $user['id'] ?>/activate">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Activate User
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="card-text small">Deactivating this user will prevent them from logging in. Their data will be preserved.</p>
                        <form method="POST" action="/admin/users/<?= $user['id'] ?>/delete" onsubmit="return confirm('Are you sure you want to deactivate this user? They will not be able to log in.')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash"></i> Deactivate User
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
