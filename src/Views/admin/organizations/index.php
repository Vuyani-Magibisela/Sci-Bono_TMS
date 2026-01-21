<?php
/**
 * Admin Organization Management - List Organizations
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title">Organization Management</h1>
            <p class="ds-section-desc">Manage client organizations and schools</p>
        </div>
        <div>
            <a href="/admin/organizations/create" class="btn btn-primary">
                ➕ Add Organization
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <form method="GET" action="<?= url('/admin/organizations') ?>" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4);">
            <div class="form-group">
                <label for="search" class="form-label">Search</label>
                <input type="text"
                       class="form-input"
                       id="search"
                       name="search"
                       placeholder="Name, code, or contact person..."
                       value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Type</label>
                <select class="form-input form-select" id="type" name="type">
                    <option value="">All Types</option>
                    <?php foreach ($types as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($filters['type'] ?? '') === $key ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select class="form-input form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($filters['status'] ?? '') === $key ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn btn-secondary" style="width: 100%;">
                    🔍 Filter
                </button>
            </div>
        </form>

        <?php if (!empty($filters['search']) || !empty($filters['type']) || !empty($filters['status'])): ?>
            <div style="margin-top: var(--space-4);">
                <a href="/admin/organizations" class="btn btn-sm btn-secondary">
                    ❌ Clear Filters
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Statistics -->
    <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
        <div class="stat-card">
            <div class="stat-label">Total Organizations</div>
            <div class="stat-value"><?= $pagination['total_organizations'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active</div>
            <div class="stat-value" style="color: var(--secondary-green);"><?= count(array_filter($organizations, fn($o) => $o['status'] === 'active')) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Inactive</div>
            <div class="stat-value" style="color: var(--secondary-warm);"><?= count(array_filter($organizations, fn($o) => $o['status'] === 'inactive')) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Suspended</div>
            <div class="stat-value" style="color: var(--secondary-red);"><?= count(array_filter($organizations, fn($o) => $o['status'] === 'suspended')) ?></div>
        </div>
    </div>

    <!-- Organizations Table -->
    <div class="card card-content">
        <?php if (empty($organizations)): ?>
            <div style="text-align: center; padding: var(--space-8);">
                <span style="font-size: var(--text-5xl); color: var(--neutral-400);">🏢</span>
                <p class="card-desc" style="margin-top: var(--space-4); margin-bottom: var(--space-4);">No organizations found</p>
                <?php if (!empty($filters['search']) || !empty($filters['type']) || !empty($filters['status'])): ?>
                    <p class="card-desc">Try adjusting your filters</p>
                <?php else: ?>
                    <a href="/admin/organizations/create" class="btn btn-primary">
                        ➕ Add First Organization
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Contact Person</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($organizations as $org): ?>
                            <tr>
                                <td>
                                    <code><?= htmlspecialchars($org['code']) ?></code>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($org['name']) ?></strong>
                                    <?php if ($org['city']): ?>
                                        <br><small class="card-desc"><?= htmlspecialchars($org['city']) ?>, <?= htmlspecialchars($org['province'] ?? '') ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-default">
                                        <?= htmlspecialchars(ucfirst($org['type'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($org['contact_person']): ?>
                                        <?= htmlspecialchars($org['contact_person']) ?>
                                        <?php if ($org['contact_email']): ?>
                                            <br><small class="card-desc"><?= htmlspecialchars($org['contact_email']) ?></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="card-desc">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-primary"><?= $org['user_count'] ?? 0 ?> users</span>
                                </td>
                                <td>
                                    <?php
                                    $statusBadges = [
                                        'active' => 'badge-success',
                                        'inactive' => 'badge-warning',
                                        'suspended' => 'badge-error'
                                    ];
                                    $badgeClass = $statusBadges[$org['status']] ?? 'badge-default';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars(ucfirst($org['status'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="card-desc">
                                        <?= date('M d, Y', strtotime($org['created_at'])) ?>
                                    </small>
                                </td>
                                <td style="text-align: right;">
                                    <a href="/admin/organizations/<?= $org['id'] ?>"
                                       class="btn btn-sm btn-secondary"
                                       title="View Details">
                                        👁️
                                    </a>
                                    <a href="/admin/organizations/<?= $org['id'] ?>/edit"
                                       class="btn btn-sm btn-secondary"
                                       title="Edit">
                                        ✏️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <nav style="margin-top: var(--space-8);">
                    <ul style="display: flex; justify-content: center; list-style: none; padding: 0;">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li style="margin: 0 var(--space-1);">
                                <a class="ds-nav-link" href="?page=<?= $pagination['current_page'] - 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&type=<?= urlencode($filters['type'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>">
                                    Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <?php if ($i == 1 || $i == $pagination['total_pages'] || abs($i - $pagination['current_page']) <= 2): ?>
                                <li style="margin: 0 var(--space-1);">
                                    <a class="ds-nav-link <?= $i == $pagination['current_page'] ? 'active' : '' ?>" href="?page=<?= $i ?>&search=<?= urlencode($filters['search'] ?? '') ?>&type=<?= urlencode($filters['type'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php elseif (abs($i - $pagination['current_page']) == 3): ?>
                                <li style="margin: 0 var(--space-1);">
                                    <span class="ds-nav-link">...</span>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <li style="margin: 0 var(--space-1);">
                                <a class="ds-nav-link" href="?page=<?= $pagination['current_page'] + 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&type=<?= urlencode($filters['type'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>">
                                    Next
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
