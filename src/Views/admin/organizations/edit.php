<?php
/**
 * Admin Organization Management - Edit Organization
 */
$layout = 'layouts/main';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Use old values if available, otherwise use existing organization data
$formData = !empty($old) ? $old : $organization;
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/organizations">Organizations</a></li>
                <li class="breadcrumb-item"><a href="/admin/organizations/<?= $organization['id'] ?>"><?= htmlspecialchars($organization['name']) ?></a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0">Edit Organization</h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="/admin/organizations/<?= $organization['id'] ?>">
                        <?= csrf_field() ?>

                        <!-- Basic Information -->
                        <h5 class="card-title mb-3">Basic Information</h5>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="code" class="form-label">
                                    Organization Code <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                                       id="code"
                                       name="code"
                                       value="<?= htmlspecialchars($formData['code'] ?? '') ?>"
                                       required>
                                <?php if (isset($errors['code'])): ?>
                                    <div class="invalid-feedback"><?= $errors['code'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-8">
                                <label for="name" class="form-label">
                                    Organization Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                       id="name"
                                       name="name"
                                       value="<?= htmlspecialchars($formData['name'] ?? '') ?>"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['name'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="type" class="form-label">
                                    Organization Type <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?= isset($errors['type']) ? 'is-invalid' : '' ?>"
                                        id="type"
                                        name="type"
                                        required>
                                    <?php foreach ($types as $key => $label): ?>
                                        <option value="<?= $key ?>" <?= ($formData['type'] ?? '') === $key ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['type'])): ?>
                                    <div class="invalid-feedback"><?= $errors['type'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <?php foreach ($statuses as $key => $label): ?>
                                        <option value="<?= $key ?>" <?= ($formData['status'] ?? 'active') === $key ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Contact Information -->
                        <h5 class="card-title mb-3">Contact Information</h5>

                        <div class="mb-3">
                            <label for="contact_person" class="form-label">Contact Person</label>
                            <input type="text"
                                   class="form-control"
                                   id="contact_person"
                                   name="contact_person"
                                   value="<?= htmlspecialchars($formData['contact_person'] ?? '') ?>">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="contact_email" class="form-label">Contact Email</label>
                                <input type="email"
                                       class="form-control <?= isset($errors['contact_email']) ? 'is-invalid' : '' ?>"
                                       id="contact_email"
                                       name="contact_email"
                                       value="<?= htmlspecialchars($formData['contact_email'] ?? '') ?>">
                                <?php if (isset($errors['contact_email'])): ?>
                                    <div class="invalid-feedback"><?= $errors['contact_email'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label">Contact Phone</label>
                                <input type="tel"
                                       class="form-control"
                                       id="contact_phone"
                                       name="contact_phone"
                                       value="<?= htmlspecialchars($formData['contact_phone'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url"
                                   class="form-control <?= isset($errors['website']) ? 'is-invalid' : '' ?>"
                                   id="website"
                                   name="website"
                                   value="<?= htmlspecialchars($formData['website'] ?? '') ?>">
                            <?php if (isset($errors['website'])): ?>
                                <div class="invalid-feedback"><?= $errors['website'] ?></div>
                            <?php endif; ?>
                        </div>

                        <hr class="my-4">

                        <!-- Address Information -->
                        <h5 class="card-title mb-3">Address Information</h5>

                        <div class="mb-3">
                            <label for="address" class="form-label">Street Address</label>
                            <textarea class="form-control"
                                      id="address"
                                      name="address"
                                      rows="2"><?= htmlspecialchars($formData['address'] ?? '') ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="city" class="form-label">City</label>
                                <input type="text"
                                       class="form-control"
                                       id="city"
                                       name="city"
                                       value="<?= htmlspecialchars($formData['city'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="province" class="form-label">Province</label>
                                <select class="form-select" id="province" name="province">
                                    <option value="">Select Province</option>
                                    <option value="Gauteng" <?= ($formData['province'] ?? '') === 'Gauteng' ? 'selected' : '' ?>>Gauteng</option>
                                    <option value="Western Cape" <?= ($formData['province'] ?? '') === 'Western Cape' ? 'selected' : '' ?>>Western Cape</option>
                                    <option value="KwaZulu-Natal" <?= ($formData['province'] ?? '') === 'KwaZulu-Natal' ? 'selected' : '' ?>>KwaZulu-Natal</option>
                                    <option value="Eastern Cape" <?= ($formData['province'] ?? '') === 'Eastern Cape' ? 'selected' : '' ?>>Eastern Cape</option>
                                    <option value="Limpopo" <?= ($formData['province'] ?? '') === 'Limpopo' ? 'selected' : '' ?>>Limpopo</option>
                                    <option value="Mpumalanga" <?= ($formData['province'] ?? '') === 'Mpumalanga' ? 'selected' : '' ?>>Mpumalanga</option>
                                    <option value="North West" <?= ($formData['province'] ?? '') === 'North West' ? 'selected' : '' ?>>North West</option>
                                    <option value="Free State" <?= ($formData['province'] ?? '') === 'Free State' ? 'selected' : '' ?>>Free State</option>
                                    <option value="Northern Cape" <?= ($formData['province'] ?? '') === 'Northern Cape' ? 'selected' : '' ?>>Northern Cape</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text"
                                       class="form-control"
                                       id="postal_code"
                                       name="postal_code"
                                       value="<?= htmlspecialchars($formData['postal_code'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text"
                                   class="form-control"
                                   id="country"
                                   name="country"
                                   value="<?= htmlspecialchars($formData['country'] ?? 'South Africa') ?>"
                                   readonly>
                        </div>

                        <hr class="my-4">

                        <!-- Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="/admin/organizations/<?= $organization['id'] ?>" class="btn btn-outline-secondary">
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
                    <h5 class="card-title">Organization Information</h5>
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Organization ID:</dt>
                        <dd class="col-sm-7">#<?= $organization['id'] ?></dd>

                        <dt class="col-sm-5">Created:</dt>
                        <dd class="col-sm-7"><?= date('M d, Y', strtotime($organization['created_at'])) ?></dd>

                        <dt class="col-sm-5">Last Updated:</dt>
                        <dd class="col-sm-7"><?= date('M d, Y', strtotime($organization['updated_at'])) ?></dd>
                    </dl>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title text-danger">
                        <i class="bi bi-exclamation-triangle"></i> Danger Zone
                    </h5>
                    <p class="card-text small">Deleting an organization is permanent and cannot be undone.</p>
                    <form method="POST" action="/admin/organizations/<?= $organization['id'] ?>/delete" onsubmit="return confirm('Are you sure you want to delete this organization? This action cannot be undone.')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-trash"></i> Delete Organization
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
