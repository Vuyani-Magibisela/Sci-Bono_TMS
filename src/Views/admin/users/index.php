<?php
/**
 * Admin User Management - User Listing
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title">User Management</h1>
            <p class="ds-section-desc">Manage system users, roles, and permissions</p>
        </div>
        <div style="display: flex; gap: var(--space-3);">
            <a href="/Sci-Bono_TrainingSys/public/admin/users/bulk-import" class="btn btn-secondary">
                📤 Bulk Import
            </a>
            <a href="/Sci-Bono_TrainingSys/public/admin/users/export" class="btn btn-secondary">
                📥 Export
            </a>
            <a href="/Sci-Bono_TrainingSys/public/admin/users/create" class="btn btn-primary">
                ➕ Add User
            </a>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="card card-content" style="background-color: var(--secondary-green); color: var(--white); margin-bottom: var(--space-4);">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="card card-content" style="background-color: var(--secondary-red); color: var(--white); margin-bottom: var(--space-4);">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['warning'])): ?>
        <div class="card card-content" style="background-color: var(--secondary-warm); color: var(--neutral-900); margin-bottom: var(--space-4);">
            <?= htmlspecialchars($_SESSION['warning']) ?>
        </div>
        <?php unset($_SESSION['warning']); ?>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <form method="GET" action="/Sci-Bono_TrainingSys/public/admin/users" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-4);">
            <div class="form-group">
                <label for="search" class="form-label">Search</label>
                <input type="text"
                       class="form-input"
                       id="search"
                       name="search"
                       placeholder="Name or email..."
                       value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="role" class="form-label">Role</label>
                <select class="form-input form-select" id="role" name="role">
                    <option value="">All Roles</option>
                    <?php foreach ($roles as $roleKey => $roleName): ?>
                        <option value="<?= $roleKey ?>" <?= ($filters['role'] ?? '') === $roleKey ? 'selected' : '' ?>>
                            <?= htmlspecialchars($roleName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="organization" class="form-label">Organization</label>
                <select class="form-input form-select" id="organization" name="organization">
                    <option value="">All Organizations</option>
                    <?php foreach ($organizations as $org): ?>
                        <option value="<?= $org['id'] ?>" <?= ($filters['organization'] ?? '') == $org['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($org['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select class="form-input form-select" id="status" name="status">
                    <option value="">All</option>
                    <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    🔍 Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="card card-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
            <span class="card-desc">
                <strong><?= number_format($pagination['total_users']) ?></strong> users found
            </span>
            <div>
                <button type="button" class="btn btn-sm btn-secondary" onclick="selectAll()">
                    Select All
                </button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="deselectAll()">
                    Deselect All
                </button>
            </div>
        </div>
        <?php if (empty($users)): ?>
            <div style="text-align: center; padding: var(--space-8);">
                <span style="font-size: var(--text-5xl); color: var(--neutral-400);">👥</span>
                <p class="card-desc" style="margin-top: var(--space-4);">No users found</p>
                <a href="/Sci-Bono_TrainingSys/public/admin/users/create" class="btn btn-primary" style="margin-top: var(--space-4);">Create First User</a>
            </div>
        <?php else: ?>
            <form id="bulkActionForm" method="POST" action="/Sci-Bono_TrainingSys/public/admin/users/bulk-action">
                <?= csrf_field() ?>
                <input type="hidden" name="action" id="bulkActionType">

                <div class="table-responsive">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <input type="checkbox" id="selectAllCheckbox" class="form-checkbox" onclick="toggleAll(this)">
                                </th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Organization</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox"
                                               name="user_ids[]"
                                               value="<?= $user['id'] ?>"
                                               class="form-checkbox user-checkbox">
                                    </td>
                                    <td>
                                        <a href="/Sci-Bono_TrainingSys/public/admin/users/<?= $user['id'] ?>" style="text-decoration: none; color: inherit;">
                                            <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td>
                                        <?php if (!empty($user['organization_name'])): ?>
                                            <span class="badge badge-default"><?= htmlspecialchars($user['organization_name']) ?></span>
                                        <?php else: ?>
                                            <span class="card-desc">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        if (!empty($user['roles'])):
                                            foreach ($user['roles'] as $role):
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
                                                <span class="badge <?= $badgeClass ?>" style="margin-right: var(--space-1);"><?= htmlspecialchars($role['display_name']) ?></span>
                                            <?php endforeach;
                                        else: ?>
                                            <span class="card-desc">No role</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['deleted_at']): ?>
                                            <span class="badge badge-error">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="card-desc">
                                            <?= date('M d, Y', strtotime($user['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: var(--space-2);">
                                            <a href="/Sci-Bono_TrainingSys/public/admin/users/<?= $user['id'] ?>"
                                               class="btn btn-sm btn-secondary"
                                               title="View">
                                                View
                                            </a>
                                            <a href="/Sci-Bono_TrainingSys/public/admin/users/<?= $user['id'] ?>/edit"
                                               class="btn btn-sm btn-secondary"
                                               title="Edit">
                                                Edit
                                            </a>
                                            <?php if ($user['deleted_at']): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-success"
                                                        onclick="activateUser(<?= $user['id'] ?>)"
                                                        title="Activate">
                                                    Activate
                                                </button>
                                            <?php else: ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="deleteUser(<?= $user['id'] ?>)"
                                                        title="Deactivate">
                                                    Deactivate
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
        
        <?php if (!empty($users)): ?>
            <div style="border-top: 1px solid var(--neutral-200); padding-top: var(--space-4); margin-top: var(--space-4);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <label class="form-label" style="margin-right: var(--space-2);">With selected:</label>
                        <div style="display: inline-flex; gap: var(--space-3);">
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
                    <!-- Pagination -->
                    <?php if ($pagination['total_pages'] > 1): ?>
                        <nav>
                            <ul style="display: flex; list-style: none; padding: 0; margin: 0; gap: var(--space-1);">
                                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                    <li>
                                        <a class="ds-nav-link <?= $i === $pagination['current_page'] ? 'active' : '' ?>" href="?page=<?= $i ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['role']) ? '&role=' . urlencode($filters['role']) : '' ?><?= !empty($filters['organization']) ? '&organization=' . urlencode($filters['organization']) : '' ?><?= !empty($filters['status']) ? '&status=' . urlencode($filters['status']) : '' ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Forms -->
<?php foreach ($users as $user): ?>
    <form id="deleteForm<?= $user['id'] ?>" method="POST" action="/Sci-Bono_TrainingSys/public/admin/users/<?= $user['id'] ?>/delete" style="display: none;">
        <?= csrf_field() ?>
    </form>
    <form id="activateForm<?= $user['id'] ?>" method="POST" action="/Sci-Bono_TrainingSys/public/admin/users/<?= $user['id'] ?>/activate" style="display: none;">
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
