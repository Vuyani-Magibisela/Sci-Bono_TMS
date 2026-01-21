<?php
/**
 * Admin User Management - Create User
 */
$layout = 'layouts/main';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8);">
        <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
            <a href="/Sci-Bono_TrainingSys/public/admin/users" style="color: var(--primary-blue); text-decoration: none;">Users</a>
            <span>/</span>
            <span>Create User</span>
        </div>
        <h1 class="ds-section-title">Create New User</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <div class="card card-content">
            <form method="POST" action="/Sci-Bono_TrainingSys/public/admin/users">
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
                               value="<?= htmlspecialchars($old['first_name'] ?? '') ?>"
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
                               value="<?= htmlspecialchars($old['last_name'] ?? '') ?>"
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
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                           required>
                    <?php if (isset($errors['email'])): ?>
                        <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['email'] ?></p>
                    <?php else: ?>
                        <p class="card-desc" style="margin-top: var(--space-1);">User will receive login credentials at this email</p>
                    <?php endif; ?>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Security -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Security</h5>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <input type="password"
                               class="form-input <?= isset($errors['password']) ? 'input-error' : '' ?>"
                               id="password"
                               name="password"
                               required>
                        <?php if (isset($errors['password'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['password'] ?></p>
                        <?php else: ?>
                            <p class="card-desc" style="margin-top: var(--space-1);">Minimum 8 characters</p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">
                            Confirm Password <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <input type="password"
                               class="form-input <?= isset($errors['confirm_password']) ? 'input-error' : '' ?>"
                               id="confirm_password"
                               name="confirm_password"
                               required>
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
                        <?php foreach ($roles as $roleKey => $roleName): ?>
                            <option value="<?= $roleKey ?>" <?= ($old['role'] ?? 'learner') === $roleKey ? 'selected' : '' ?>>
                                <?= htmlspecialchars($roleName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="card-desc" style="margin-top: var(--space-2);">
                        <strong>Role Descriptions:</strong><br>
                        <small>
                            <strong>Super Admin:</strong> Full system access<br>
                            <strong>Admin:</strong> Manage all organizations<br>
                            <strong>Organization Manager:</strong> Manage own organization<br>
                            <strong>Trainer:</strong> Create and deliver courses<br>
                            <strong>Learner:</strong> Enroll in and complete courses
                        </small>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="organization_id" class="form-label">Organization</label>
                    <select class="form-input form-select" id="organization_id" name="organization_id">
                        <option value="">No Organization</option>
                        <?php foreach ($organizations as $org): ?>
                            <option value="<?= $org['id'] ?>" <?= ($old['organization_id'] ?? '') == $org['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($org['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="card-desc" style="margin-top: var(--space-1);">Optional - Assign user to an organization</p>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Actions -->
                <div style="display: flex; justify-content: space-between;">
                    <a href="/Sci-Bono_TrainingSys/public/admin/users" class="btn btn-secondary">
                        ← Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        ✓ Create User
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Sidebar -->
        <div style="display: flex; flex-direction: column; gap: var(--space-6);">
            <div class="card card-content">
                <h5 class="card-title">
                    💡 Quick Tips
                </h5>
                <ul class="card-desc" style="list-style-position: inside; padding-left: 0; margin-top: var(--space-4);">
                    <li style="margin-bottom: var(--space-2);">All fields marked with <span style="color: var(--secondary-red);">*</span> are required</li>
                    <li style="margin-bottom: var(--space-2);">Passwords must be at least 8 characters long</li>
                    <li style="margin-bottom: var(--space-2);">Email address must be unique in the system</li>
                    <li>User will be able to log in immediately after creation</li>
                </ul>
            </div>

            <div class="card card-content">
                <h5 class="card-title">
                    👥 Bulk Import
                </h5>
                <p class="card-desc" style="margin-top: var(--space-4);">
                    Need to create multiple users at once?
                </p>
                <a href="/Sci-Bono_TrainingSys/public/admin/users/bulk-import" class="btn btn-secondary" style="margin-top: var(--space-4); width: 100%;">
                    📤 Bulk Import Users
                </a>
            </div>
        </div>
    </div>
</div>
