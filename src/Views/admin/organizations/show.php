<?php
/**
 * Admin Organization Management - View Organization Details
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/organizations">Organizations</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($organization['name']) ?></li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="h3 mb-1"><?= htmlspecialchars($organization['name']) ?></h1>
                <p class="text-muted mb-0">
                    <code><?= htmlspecialchars($organization['code']) ?></code>
                    •
                    <?php
                    $statusColors = [
                        'active' => 'success',
                        'inactive' => 'warning',
                        'suspended' => 'danger'
                    ];
                    $color = $statusColors[$organization['status']] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?= $color ?>"><?= htmlspecialchars(ucfirst($organization['status'])) ?></span>
                </p>
            </div>
            <div>
                <a href="/admin/organizations/<?= $organization['id'] ?>/edit" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Edit Organization
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Organization Details -->
        <div class="col-lg-8">
            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-building"></i> Organization Details
                    </h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Organization Code:</dt>
                        <dd class="col-sm-9"><code><?= htmlspecialchars($organization['code']) ?></code></dd>

                        <dt class="col-sm-3">Name:</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($organization['name']) ?></dd>

                        <dt class="col-sm-3">Type:</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($organization['type'])) ?></span>
                        </dd>

                        <dt class="col-sm-3">Status:</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-<?= $color ?>"><?= htmlspecialchars(ucfirst($organization['status'])) ?></span>
                        </dd>
                    </dl>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-lines-fill"></i> Contact Information
                    </h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Contact Person:</dt>
                        <dd class="col-sm-9"><?= $organization['contact_person'] ? htmlspecialchars($organization['contact_person']) : '<span class="text-muted">Not specified</span>' ?></dd>

                        <dt class="col-sm-3">Email:</dt>
                        <dd class="col-sm-9">
                            <?php if ($organization['contact_email']): ?>
                                <a href="mailto:<?= htmlspecialchars($organization['contact_email']) ?>">
                                    <?= htmlspecialchars($organization['contact_email']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Not specified</span>
                            <?php endif; ?>
                        </dd>

                        <dt class="col-sm-3">Phone:</dt>
                        <dd class="col-sm-9">
                            <?php if ($organization['contact_phone']): ?>
                                <a href="tel:<?= htmlspecialchars($organization['contact_phone']) ?>">
                                    <?= htmlspecialchars($organization['contact_phone']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Not specified</span>
                            <?php endif; ?>
                        </dd>

                        <dt class="col-sm-3">Website:</dt>
                        <dd class="col-sm-9">
                            <?php if ($organization['website']): ?>
                                <a href="<?= htmlspecialchars($organization['website']) ?>" target="_blank" rel="noopener">
                                    <?= htmlspecialchars($organization['website']) ?>
                                    <i class="bi bi-box-arrow-up-right small"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Not specified</span>
                            <?php endif; ?>
                        </dd>
                    </dl>
                </div>
            </div>

            <!-- Address Information Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-geo-alt"></i> Address Information
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($organization['address'] || $organization['city'] || $organization['province']): ?>
                        <address class="mb-0">
                            <?php if ($organization['address']): ?>
                                <?= nl2br(htmlspecialchars($organization['address'])) ?><br>
                            <?php endif; ?>
                            <?php if ($organization['city']): ?>
                                <?= htmlspecialchars($organization['city']) ?>
                            <?php endif; ?>
                            <?php if ($organization['province']): ?>
                                <?= $organization['city'] ? ', ' : '' ?><?= htmlspecialchars($organization['province']) ?>
                            <?php endif; ?>
                            <?php if ($organization['postal_code']): ?>
                                <br><?= htmlspecialchars($organization['postal_code']) ?>
                            <?php endif; ?>
                            <?php if ($organization['country']): ?>
                                <br><?= htmlspecialchars($organization['country']) ?>
                            <?php endif; ?>
                        </address>
                    <?php else: ?>
                        <p class="text-muted mb-0">No address information available</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Organization Users Card -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people"></i> Users (<?= count($users) ?>)
                    </h5>
                    <a href="/admin/users/create?organization_id=<?= $organization['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg"></i> Add User
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($users)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-people text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-3 mb-3">No users in this organization</p>
                            <a href="/admin/users/create?organization_id=<?= $organization['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-lg"></i> Add First User
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                            </td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td>
                                                <?php
                                                // Get user roles (simplified for display)
                                                $roleNames = ['Learner']; // Default
                                                ?>
                                                <span class="badge bg-info"><?= implode(', ', $roleNames) ?></span>
                                            </td>
                                            <td>
                                                <?php if ($user['deleted_at']): ?>
                                                    <span class="badge bg-danger">Inactive</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="/admin/users/<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Statistics Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up"></i> Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="text-muted mb-0">Total Users</h6>
                            <h3 class="mb-0"><?= $user_counts['total'] ?></h3>
                        </div>
                        <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="text-muted mb-0">Active Users</h6>
                            <h3 class="mb-0 text-success"><?= $user_counts['active'] ?></h3>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Inactive Users</h6>
                            <h3 class="mb-0 text-danger"><?= $user_counts['inactive'] ?></h3>
                        </div>
                        <i class="bi bi-x-circle text-danger" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>

            <!-- Metadata Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle"></i> Metadata
                    </h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5">Organization ID:</dt>
                        <dd class="col-sm-7">#<?= $organization['id'] ?></dd>

                        <dt class="col-sm-5">Created:</dt>
                        <dd class="col-sm-7"><?= date('M d, Y g:i A', strtotime($organization['created_at'])) ?></dd>

                        <dt class="col-sm-5">Last Updated:</dt>
                        <dd class="col-sm-7"><?= date('M d, Y g:i A', strtotime($organization['updated_at'])) ?></dd>
                    </dl>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/admin/organizations/<?= $organization['id'] ?>/edit" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit Organization
                        </a>
                        <a href="/admin/users/create?organization_id=<?= $organization['id'] ?>" class="btn btn-outline-success">
                            <i class="bi bi-person-plus"></i> Add User
                        </a>
                        <a href="/admin/users?organization=<?= $organization['id'] ?>" class="btn btn-outline-info">
                            <i class="bi bi-people"></i> View All Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
