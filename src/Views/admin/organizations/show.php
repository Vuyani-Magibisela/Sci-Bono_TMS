<?php
/**
 * Admin Organization Management - View Organization Details
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8);">
        <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
            <a href="/admin/organizations" style="color: var(--primary-blue); text-decoration: none;">Organizations</a>
            <span>/</span>
            <span><?= htmlspecialchars($organization['name']) ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1 class="ds-section-title"><?= htmlspecialchars($organization['name']) ?></h1>
                <div class="ds-section-desc" style="display: flex; align-items: center; gap: var(--space-3);">
                    <code><?= htmlspecialchars($organization['code']) ?></code>
                    •
                    <?php
                    $statusColors = [
                        'active' => 'badge-success',
                        'inactive' => 'badge-warning',
                        'suspended' => 'badge-error'
                    ];
                    $colorClass = $statusColors[$organization['status']] ?? 'badge-default';
                    ?>
                    <span class="badge <?= $colorClass ?>"><?= htmlspecialchars(ucfirst($organization['status'])) ?></span>
                </div>
            </div>
            <div>
                <a href="/admin/organizations/<?= $organization['id'] ?>/edit" class="btn btn-primary">
                    ✏️ Edit Organization
                </a>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <!-- Main Content -->
        <div style="display: flex; flex-direction: column; gap: var(--space-8);">
            <!-- Basic Information Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">🏢 Organization Details</h5>
                <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-2);">
                    <dt>Code:</dt>
                    <dd><code><?= htmlspecialchars($organization['code']) ?></code></dd>

                    <dt>Name:</dt>
                    <dd><?= htmlspecialchars($organization['name']) ?></dd>

                    <dt>Type:</dt>
                    <dd><span class="badge badge-default"><?= htmlspecialchars(ucfirst($organization['type'])) ?></span></dd>

                    <dt>Status:</dt>
                    <dd><span class="badge <?= $colorClass ?>"><?= htmlspecialchars(ucfirst($organization['status'])) ?></span></dd>
                </dl>
            </div>

            <!-- Contact Information Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">📞 Contact Information</h5>
                <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-2);">
                    <dt>Contact Person:</dt>
                    <dd><?= $organization['contact_person'] ? htmlspecialchars($organization['contact_person']) : '<span class="text-muted">Not specified</span>' ?></dd>

                    <dt>Email:</dt>
                    <dd>
                        <?php if ($organization['contact_email']): ?>
                            <a href="mailto:<?= htmlspecialchars($organization['contact_email']) ?>" style="color: var(--primary-blue); text-decoration: none;">
                                <?= htmlspecialchars($organization['contact_email']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Phone:</dt>
                    <dd>
                        <?php if ($organization['contact_phone']): ?>
                            <a href="tel:<?= htmlspecialchars($organization['contact_phone']) ?>" style="color: var(--primary-blue); text-decoration: none;">
                                <?= htmlspecialchars($organization['contact_phone']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Website:</dt>
                    <dd>
                        <?php if ($organization['website']): ?>
                            <a href="<?= htmlspecialchars($organization['website']) ?>" target="_blank" rel="noopener" style="color: var(--primary-blue); text-decoration: none;">
                                <?= htmlspecialchars($organization['website']) ?> 🔗
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </dd>
                </dl>
            </div>

            <!-- Address Information Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">📍 Address Information</h5>
                <?php if ($organization['address'] || $organization['city'] || $organization['province']): ?>
                    <address class="card-desc" style="font-style: normal;">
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
                    <p class="card-desc">No address information available</p>
                <?php endif; ?>
            </div>

            <!-- Organization Users Card -->
            <div class="card card-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
                    <h5 class="card-title">👥 Users (<?= count($users) ?>)</h5>
                    <a href="/admin/users/create?organization_id=<?= $organization['id'] ?>" class="btn btn-sm btn-primary">
                        ➕ Add User
                    </a>
                </div>
                <?php if (empty($users)): ?>
                    <div style="text-align: center; padding: var(--space-6);">
                        <p class="card-desc">No users in this organization</p>
                        <a href="/admin/users/create?organization_id=<?= $organization['id'] ?>" class="btn btn-sm btn-primary" style="margin-top: var(--space-4);">
                            Add First User
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="ds-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Actions</th>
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
                                            $roleNames = ['Learner']; // Simplified
                                            ?>
                                            <span class="badge badge-primary"><?= implode(', ', $roleNames) ?></span>
                                        </td>
                                        <td>
                                            <?php if ($user['deleted_at']): ?>
                                                <span class="badge badge-error">Inactive</span>
                                            <?php else: ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <a href="/admin/users/<?= $user['id'] ?>" class="btn btn-sm btn-secondary">
                                                👁️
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

        <!-- Sidebar -->
        <div style="display: flex; flex-direction: column; gap: var(--space-8);">
            <!-- Statistics Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">📈 Statistics</h5>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                    <h6 class="card-desc">Total Users</h6>
                    <h3 class="stat-value"><?= $user_counts['total'] ?></h3>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--neutral-200);">
                    <h6 class="card-desc" style="color: var(--secondary-green);">Active Users</h6>
                    <h3 class="stat-value" style="color: var(--secondary-green);"><?= $user_counts['active'] ?></h3>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: var(--space-3);">
                    <h6 class="card-desc" style="color: var(--secondary-red);">Inactive Users</h6>
                    <h3 class="stat-value" style="color: var(--secondary-red);"><?= $user_counts['inactive'] ?></h3>
                </div>
            </div>

            <!-- Metadata Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">ℹ️ Metadata</h5>
                <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-2);">
                    <dt>ID:</dt>
                    <dd>#<?= $organization['id'] ?></dd>

                    <dt>Created:</dt>
                    <dd><?= date('M d, Y', strtotime($organization['created_at'])) ?></dd>

                    <dt>Updated:</dt>
                    <dd><?= date('M d, Y', strtotime($organization['updated_at'])) ?></dd>
                </dl>
            </div>

            <!-- Quick Actions Card -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">⚡ Quick Actions</h5>
                <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                    <a href="/admin/organizations/<?= $organization['id'] ?>/edit" class="btn btn-secondary">
                        ✏️ Edit Organization
                    </a>
                    <a href="/admin/users/create?organization_id=<?= $organization['id'] ?>" class="btn btn-secondary">
                        ➕ Add User
                    </a>
                    <a href="/admin/users?organization=<?= $organization['id'] ?>" class="btn btn-secondary">
                        👥 View All Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
