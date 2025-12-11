<?php
/**
 * Admin User Management - User Listing
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">User Management</h1>
            <p class="text-muted mb-0">Manage system users, roles, and permissions</p>
        </div>
        <div>
            <a href="/admin/users/bulk-import" class="btn btn-outline-primary me-2">
                <i class="bi bi-upload"></i> Bulk Import
            </a>
            <a href="/admin/users/export" class="btn btn-outline-secondary me-2">
                <i class="bi bi-download"></i> Export
            </a>
            <a href="/admin/users/create" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add User
            </a>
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

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['warning'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['warning']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['warning']); ?>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/users" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text"
                           class="form-control"
                           id="search"
                           name="search"
                           placeholder="Name or email..."
                           value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" id="role" name="role">
                        <option value="">All Roles</option>
                        <?php foreach ($roles as $roleKey => $roleName): ?>
                            <option value="<?= $roleKey ?>" <?= ($filters['role'] ?? '') === $roleKey ? 'selected' : '' ?>>
                                <?= htmlspecialchars($roleName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="organization" class="form-label">Organization</label>
                    <select class="form-select" id="organization" name="organization">
                        <option value="">All Organizations</option>
                        <?php foreach ($organizations as $org): ?>
                            <option value="<?= $org['id'] ?>" <?= ($filters['organization'] ?? '') == $org['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($org['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All</option>
                        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span>
                <strong><?= number_format($pagination['total_users']) ?></strong> users found
            </span>
            <div>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectAll()">
                    Select All
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">
                    Deselect All
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($users)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-people" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">No users found</p>
                    <a href="/admin/users/create" class="btn btn-primary">Create First User</a>
                </div>
            <?php else: ?>
                <form id="bulkActionForm" method="POST" action="/admin/users/bulk-action">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" id="bulkActionType">

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="40">
                                        <input type="checkbox" id="selectAllCheckbox" onclick="toggleAll(this)">
                                    </th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Organization</th>
                                    <th>Roles</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                   name="user_ids[]"
                                                   value="<?= $user['id'] ?>"
                                                   class="user-checkbox">
                                        </td>
                                        <td>
                                            <a href="/admin/users/<?= $user['id'] ?>" class="text-decoration-none">
                                                <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td>
                                            <?php if (!empty($user['organization_name'])): ?>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($user['organization_name']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            if (!empty($user['roles'])):
                                                foreach ($user['roles'] as $role):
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
                                                <?php endforeach;
                                            else: ?>
                                                <span class="text-muted">No role</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($user['deleted_at']): ?>
                                                <span class="badge bg-danger">Inactive</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('M d, Y', strtotime($user['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="/admin/users/<?= $user['id'] ?>"
                                                   class="btn btn-outline-primary"
                                                   title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="/admin/users/<?= $user['id'] ?>/edit"
                                                   class="btn btn-outline-secondary"
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($user['deleted_at']): ?>
                                                    <button type="button"
                                                            class="btn btn-outline-success"
                                                            onclick="activateUser(<?= $user['id'] ?>)"
                                                            title="Activate">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button"
                                                            class="btn btn-outline-danger"
                                                            onclick="deleteUser(<?= $user['id'] ?>)"
                                                            title="Deactivate">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <!-- Bulk Actions -->
        <?php if (!empty($users)): ?>
            <div class="card-footer bg-white border-top">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <label class="form-label mb-0 me-2">With selected:</label>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('activate')">
                                Activate
                            </button>
                            <button type="button" class="btn btn-sm btn-warning" onclick="bulkAction('deactivate')">
                                Deactivate
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="bulkAction('delete')">
                                Delete
                            </button>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <!-- Pagination -->
                        <?php if ($pagination['total_pages'] > 1): ?>
                            <nav aria-label="User pagination">
                                <ul class="pagination pagination-sm justify-content-end mb-0">
                                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                        <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $i ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['role']) ? '&role=' . urlencode($filters['role']) : '' ?><?= !empty($filters['organization']) ? '&organization=' . urlencode($filters['organization']) : '' ?><?= !empty($filters['status']) ? '&status=' . urlencode($filters['status']) : '' ?>">
                                                <?= $i ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Forms -->
<?php foreach ($users as $user): ?>
    <form id="deleteForm<?= $user['id'] ?>" method="POST" action="/admin/users/<?= $user['id'] ?>/delete" style="display: none;">
        <?= csrf_field() ?>
    </form>
    <form id="activateForm<?= $user['id'] ?>" method="POST" action="/admin/users/<?= $user['id'] ?>/activate" style="display: none;">
        <?= csrf_field() ?>
    </form>
<?php endforeach; ?>

<script>
function deleteUser(userId) {
    if (confirm('Are you sure you want to deactivate this user?')) {
        document.getElementById('deleteForm' + userId).submit();
    }
}

function activateUser(userId) {
    if (confirm('Are you sure you want to activate this user?')) {
        document.getElementById('activateForm' + userId).submit();
    }
}

function toggleAll(checkbox) {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = true);
    document.getElementById('selectAllCheckbox').checked = true;
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    document.getElementById('selectAllCheckbox').checked = false;
}

function bulkAction(action) {
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one user');
        return;
    }

    let message = '';
    switch(action) {
        case 'activate':
            message = `Activate ${checkboxes.length} user(s)?`;
            break;
        case 'deactivate':
            message = `Deactivate ${checkboxes.length} user(s)?`;
            break;
        case 'delete':
            message = `Delete ${checkboxes.length} user(s)? This action cannot be undone.`;
            break;
    }

    if (confirm(message)) {
        document.getElementById('bulkActionType').value = action;
        document.getElementById('bulkActionForm').submit();
    }
}
</script>
