<?php
/**
 * Admin Organization Management - List Organizations
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Organization Management</h1>
            <p class="text-muted mb-0">Manage client organizations and schools</p>
        </div>
        <div>
            <a href="/admin/organizations/create" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Organization
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/organizations" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <input type="text"
                           class="form-control"
                           id="search"
                           name="search"
                           placeholder="Name, code, or contact person..."
                           value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">All Types</option>
                        <?php foreach ($types as $key => $label): ?>
                            <option value="<?= $key ?>" <?= ($filters['type'] ?? '') === $key ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $key => $label): ?>
                            <option value="<?= $key ?>" <?= ($filters['status'] ?? '') === $key ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-secondary">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>

            <?php if (!empty($filters['search']) || !empty($filters['type']) || !empty($filters['status'])): ?>
                <div class="mt-3">
                    <a href="/admin/organizations" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Total Organizations</h6>
                    <h3 class="card-title mb-0"><?= $pagination['total_organizations'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Active</h6>
                    <h3 class="card-title mb-0 text-success">
                        <?= count(array_filter($organizations, fn($o) => $o['status'] === 'active')) ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Inactive</h6>
                    <h3 class="card-title mb-0 text-warning">
                        <?= count(array_filter($organizations, fn($o) => $o['status'] === 'inactive')) ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Suspended</h6>
                    <h3 class="card-title mb-0 text-danger">
                        <?= count(array_filter($organizations, fn($o) => $o['status'] === 'suspended')) ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Organizations Table -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($organizations)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-building text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No organizations found</p>
                    <?php if (!empty($filters['search']) || !empty($filters['type']) || !empty($filters['status'])): ?>
                        <p class="text-muted">Try adjusting your filters</p>
                    <?php else: ?>
                        <a href="/admin/organizations/create" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Add First Organization
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Contact Person</th>
                                <th>Users</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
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
                                            <br><small class="text-muted"><?= htmlspecialchars($org['city']) ?>, <?= htmlspecialchars($org['province'] ?? '') ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars(ucfirst($org['type'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($org['contact_person']): ?>
                                            <?= htmlspecialchars($org['contact_person']) ?>
                                            <?php if ($org['contact_email']): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($org['contact_email']) ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= $org['user_count'] ?? 0 ?> users</span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'active' => 'success',
                                            'inactive' => 'warning',
                                            'suspended' => 'danger'
                                        ];
                                        $color = $statusColors[$org['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $color ?>">
                                            <?= htmlspecialchars(ucfirst($org['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('M d, Y', strtotime($org['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td class="text-end">
                                        <a href="/admin/organizations/<?= $org['id'] ?>"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/admin/organizations/<?= $org['id'] ?>/edit"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <!-- Previous -->
                            <li class="page-item <?= $pagination['current_page'] <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&type=<?= urlencode($filters['type'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>">
                                    Previous
                                </a>
                            </li>

                            <!-- Page Numbers -->
                            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                <?php if ($i == 1 || $i == $pagination['total_pages'] || abs($i - $pagination['current_page']) <= 2): ?>
                                    <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($filters['search'] ?? '') ?>&type=<?= urlencode($filters['type'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php elseif (abs($i - $pagination['current_page']) == 3): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <!-- Next -->
                            <li class="page-item <?= $pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&type=<?= urlencode($filters['type'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>">
                                    Next
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
