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

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/users">Users</a></li>
                <li class="breadcrumb-item"><a href="/admin/users/<?= $user['id'] ?>"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0">Edit User</h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="/admin/users/<?= $user['id'] ?>">
                        <?= csrf_field() ?>

                        <!-- Personal Information -->
                        <h5 class="card-title mb-3">Personal Information</h5>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">
                                    First Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>"
                                       id="first_name"
                                       name="first_name"
                                       value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>"
                                       required>
                                <?php if (isset($errors['first_name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['first_name'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label">
                                    Last Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                                       id="last_name"
                                       name="last_name"
                                       value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>"
                                       required>
                                <?php if (isset($errors['last_name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['last_name'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   id="email"
                                   name="email"
                                   value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= $errors['email'] ?></div>
                            <?php endif; ?>
                        </div>

                        <hr class="my-4">

                        <!-- Security -->
                        <h5 class="card-title mb-3">Change Password (Optional)</h5>
                        <p class="text-muted small">Leave blank to keep current password</p>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password"
                                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                       id="password"
                                       name="password"
                                       placeholder="Leave blank to keep current">
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= $errors['password'] ?></div>
                                <?php else: ?>
                                    <div class="form-text">Minimum 8 characters</div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password"
                                       class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                       id="confirm_password"
                                       name="confirm_password"
                                       placeholder="Confirm new password">
                                <?php if (isset($errors['confirm_password'])): ?>
                                    <div class="invalid-feedback"><?= $errors['confirm_password'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Role and Organization -->
                        <h5 class="card-title mb-3">Role & Organization</h5>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Role <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="role" name="role" required>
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

                        <div class="mb-3">
                            <label for="organization_id" class="form-label">Organization</label>
                            <select class="form-select" id="organization_id" name="organization_id">
                                <option value="">No Organization</option>
                                <?php foreach ($organizations as $org): ?>
                                    <option value="<?= $org['id'] ?>" <?= ($formData['organization_id'] ?? '') == $org['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($org['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <hr class="my-4">

                        <!-- Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="/admin/users/<?= $user['id'] ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">User Information</h5>
                    <dl class="row mb-0">
                        <dt class="col-sm-5">User ID:</dt>
                        <dd class="col-sm-7">#<?= $user['id'] ?></dd>

                        <dt class="col-sm-5">Created:</dt>
                        <dd class="col-sm-7"><?= date('M d, Y', strtotime($user['created_at'])) ?></dd>

                        <dt class="col-sm-5">Last Updated:</dt>
                        <dd class="col-sm-7"><?= date('M d, Y', strtotime($user['updated_at'])) ?></dd>

                        <dt class="col-sm-5">Status:</dt>
                        <dd class="col-sm-7">
                            <?php if ($user['deleted_at']): ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php else: ?>
                                <span class="badge bg-success">Active</span>
                            <?php endif; ?>
                        </dd>

                        <?php if ($user['email_verified']): ?>
                            <dt class="col-sm-5">Email:</dt>
                            <dd class="col-sm-7">
                                <span class="badge bg-success">Verified</span>
                            </dd>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title text-danger">
                        <i class="bi bi-exclamation-triangle"></i> Danger Zone
                    </h5>
                    <?php if ($user['deleted_at']): ?>
                        <p class="card-text small">This user account is currently inactive.</p>
                        <form method="POST" action="/admin/users/<?= $user['id'] ?>/activate">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="bi bi-check-circle"></i> Activate User
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="card-text small">Deactivating a user will prevent them from logging in.</p>
                        <form method="POST" action="/admin/users/<?= $user['id'] ?>/delete" onsubmit="return confirm('Are you sure you want to deactivate this user?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-trash"></i> Deactivate User
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
