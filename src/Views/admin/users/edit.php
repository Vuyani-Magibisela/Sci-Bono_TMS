<?php
/**
 * Admin User Management - Edit User
 */
$layout = 'layouts/main';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Use old values if available, otherwise use existing user data
$formData = !empty($old) ? $old : $user;
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8);">
        <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
            <a href="/admin/users" style="color: var(--primary-blue); text-decoration: none;">Users</a>
            <span>/</span>
            <a href="/admin/users/<?= $user['id'] ?>" style="color: var(--primary-blue); text-decoration: none;"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></a>
            <span>/</span>
            <span>Edit</span>
        </div>
        <h1 class="ds-section-title">Edit User</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <div class="card card-content">
            <form method="POST" action="<?= url('/admin/users/' . $user['id']) ?>">
                <?= csrf_field() ?>

                <!-- Personal Information -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Personal Information</h5>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="first_name" class="form-label">
                            First Name <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <input type="text"
                               class="form-input <?= isset($errors['first_name']) ? 'input-error' : '' ?>"
                               id="first_name"
                               name="first_name"
                               value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>"
                               required>
                        <?php if (isset($errors['first_name'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['first_name'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="form-label">
                            Last Name <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <input type="text"
                               class="form-input <?= isset($errors['last_name']) ? 'input-error' : '' ?>"
                               id="last_name"
                               name="last_name"
                               value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>"
                               required>
                        <?php if (isset($errors['last_name'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['last_name'] ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="email" class="form-label">
                        Email Address <span style="color: var(--secondary-red);">*</span>
                    </label>
                    <input type="email"
                           class="form-input <?= isset($errors['email']) ? 'input-error' : '' ?>"
                           id="email"
                           name="email"
                           value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                           required>
                    <?php if (isset($errors['email'])): ?>
                        <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['email'] ?></p>
                    <?php endif; ?>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Security -->
                <h5 class="card-title" style="margin-bottom: var(--space-2);">Change Password (Optional)</h5>
                <p class="card-desc" style="margin-bottom: var(--space-4);">Leave blank to keep current password</p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password"
                               class="form-input <?= isset($errors['password']) ? 'input-error' : '' ?>"
                               id="password"
                               name="password"
                               placeholder="Leave blank to keep current">
                        <?php if (isset($errors['password'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['password'] ?></p>
                        <?php else: ?>
                            <p class="card-desc" style="margin-top: var(--space-1);">Minimum 8 characters</p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password"
                               class="form-input <?= isset($errors['confirm_password']) ? 'input-error' : '' ?>"
                               id="confirm_password"
                               name="confirm_password"
                               placeholder="Confirm new password">
                        <?php if (isset($errors['confirm_password'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['confirm_password'] ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Role and Organization -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Role & Organization</h5>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="role" class="form-label">
                        Role <span style="color: var(--secondary-red);">*</span>
                    </label>
                    <select class="form-input form-select" id="role" name="role" required>
                        <?php
                        $currentRole = !empty($old['role']) ? $old['role'] : ($user_roles[0]['name'] ?? 'learner');
                        foreach ($roles as $roleKey => $roleName):
                        ?>
                            <option value="<?= $roleKey ?>" <?= $currentRole === $roleKey ? 'selected' : '' ?>>
                                <?= htmlspecialchars($roleName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="organization_id" class="form-label">Organization</label>
                    <select class="form-input form-select" id="organization_id" name="organization_id">
                        <option value="">No Organization</option>
                        <?php foreach ($organizations as $org): ?>
                            <option value="<?= $org['id'] ?>" <?= ($formData['organization_id'] ?? '') == $org['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($org['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Actions -->
                <div style="display: flex; justify-content: space-between;">
                    <a href="/admin/users/<?= $user['id'] ?>" class="btn btn-secondary">
                        ← Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        ✓ Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Sidebar -->
        <div style="display: flex; flex-direction: column; gap: var(--space-6);">
            <div class="card card-content">
                <h5 class="card-title">User Information</h5>
                <dl class="card-desc" style="margin-top: var(--space-4); display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-3);">
                    <dt>User ID:</dt>
                    <dd>#<?= $user['id'] ?></dd>

                    <dt>Created:</dt>
                    <dd><?= date('M d, Y', strtotime($user['created_at'])) ?></dd>

                    <dt>Last Updated:</dt>
                    <dd><?= date('M d, Y', strtotime($user['updated_at'])) ?></dd>

                    <dt>Status:</dt>
                    <dd>
                        <?php if ($user['deleted_at']): ?>
                            <span class="badge badge-error">Inactive</span>
                        <?php else: ?>
                            <span class="badge badge-success">Active</span>
                        <?php endif; ?>
                    </dd>

                    <?php if ($user['email_verified_at']): ?>
                        <dt>Email:</dt>
                        <dd>
                            <span class="badge badge-success">Verified</span>
                        </dd>
                    <?php endif; ?>
                </dl>
            </div>

            <div class="card card-content" style="border-left: 4px solid var(--secondary-red);">
                <h5 class="card-title" style="color: var(--secondary-red);">
                    <i class="bi bi-exclamation-triangle"></i> Danger Zone
                </h5>
                <div style="margin-top: var(--space-4);">
                <?php if ($user['deleted_at']): ?>
                    <p class="card-desc">This user account is currently inactive.</p>
                    <form method="POST" action="<?= url('/admin/users/' . $user['id'] . '/activate') ?>" style="margin-top: var(--space-4);">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success" style="width: 100%;">
                            ✅ Activate User
                        </button>
                    </form>
                <?php else: ?>
                    <p class="card-desc">Deactivating a user will prevent them from logging in.</p>
                    <form method="POST" action="<?= url('/admin/users/' . $user['id'] . '/delete') ?>" onsubmit="return confirm('Are you sure you want to deactivate this user?')" style="margin-top: var(--space-4);">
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
