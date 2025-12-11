<?php
/**
 * Admin User Management - Create User
 */
$layout = 'layouts/main';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/users">Users</a></li>
                <li class="breadcrumb-item active">Create User</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0">Create New User</h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="/admin/users">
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
                                       value="<?= htmlspecialchars($old['first_name'] ?? '') ?>"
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
                                       value="<?= htmlspecialchars($old['last_name'] ?? '') ?>"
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
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= $errors['email'] ?></div>
                            <?php endif; ?>
                            <div class="form-text">User will receive login credentials at this email</div>
                        </div>

                        <hr class="my-4">

                        <!-- Security -->
                        <h5 class="card-title mb-3">Security</h5>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">
                                    Password <span class="text-danger">*</span>
                                </label>
                                <input type="password"
                                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                       id="password"
                                       name="password"
                                       required>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= $errors['password'] ?></div>
                                <?php else: ?>
                                    <div class="form-text">Minimum 8 characters</div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">
                                    Confirm Password <span class="text-danger">*</span>
                                </label>
                                <input type="password"
                                       class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                       id="confirm_password"
                                       name="confirm_password"
                                       required>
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
                                <?php foreach ($roles as $roleKey => $roleName): ?>
                                    <option value="<?= $roleKey ?>" <?= ($old['role'] ?? 'learner') === $roleKey ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($roleName) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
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

                        <div class="mb-3">
                            <label for="organization_id" class="form-label">Organization</label>
                            <select class="form-select" id="organization_id" name="organization_id">
                                <option value="">No Organization</option>
                                <?php foreach ($organizations as $org): ?>
                                    <option value="<?= $org['id'] ?>" <?= ($old['organization_id'] ?? '') == $org['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($org['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Optional - Assign user to an organization</div>
                        </div>

                        <hr class="my-4">

                        <!-- Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="/admin/users" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-info-circle text-primary"></i> Quick Tips
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            All fields marked with <span class="text-danger">*</span> are required
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            Passwords must be at least 8 characters long
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            Email address must be unique in the system
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            User will be able to log in immediately after creation
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-people text-info"></i> Bulk Import
                    </h5>
                    <p class="card-text">
                        Need to create multiple users at once?
                    </p>
                    <a href="/admin/users/bulk-import" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-upload"></i> Bulk Import Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
