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

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8);">
        <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
            <a href="/admin/organizations" style="color: var(--primary-blue); text-decoration: none;">Organizations</a>
            <span>/</span>
            <a href="/admin/organizations/<?= $organization['id'] ?>" style="color: var(--primary-blue); text-decoration: none;"><?= htmlspecialchars($organization['name']) ?></a>
            <span>/</span>
            <span>Edit</span>
        </div>
        <h1 class="ds-section-title">Edit Organization</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <div class="card card-content">
            <form method="POST" action="<?= url('/admin/organizations/' . $organization['id']) ?>">
                <?= csrf_field() ?>

                <!-- Basic Information -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Basic Information</h5>

                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="code" class="form-label">
                            Organization Code <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <input type="text"
                               class="form-input <?= isset($errors['code']) ? 'input-error' : '' ?>"
                               id="code"
                               name="code"
                               value="<?= htmlspecialchars($formData['code'] ?? '') ?>"
                               required>
                        <?php if (isset($errors['code'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['code'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">
                            Organization Name <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <input type="text"
                               class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                               id="name"
                               name="name"
                               value="<?= htmlspecialchars($formData['name'] ?? '') ?>"
                               required>
                        <?php if (isset($errors['name'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['name'] ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label for="type" class="form-label">
                            Organization Type <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <select class="form-input form-select <?= isset($errors['type']) ? 'is-invalid' : '' ?>"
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
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['type'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">
                            Status <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <select class="form-input form-select" id="status" name="status" required>
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>" <?= ($formData['status'] ?? 'active') === $key ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Contact Information -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Contact Information</h5>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="contact_person" class="form-label">Contact Person</label>
                    <input type="text"
                           class="form-input"
                           id="contact_person"
                           name="contact_person"
                           value="<?= htmlspecialchars($formData['contact_person'] ?? '') ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email"
                               class="form-input <?= isset($errors['contact_email']) ? 'is-invalid' : '' ?>"
                               id="contact_email"
                               name="contact_email"
                               value="<?= htmlspecialchars($formData['contact_email'] ?? '') ?>">
                        <?php if (isset($errors['contact_email'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['contact_email'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="contact_phone" class="form-label">Contact Phone</label>
                        <input type="tel"
                               class="form-input"
                               id="contact_phone"
                               name="contact_phone"
                               value="<?= htmlspecialchars($formData['contact_phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="website" class="form-label">Website</label>
                    <input type="url"
                           class="form-input <?= isset($errors['website']) ? 'is-invalid' : '' ?>"
                           id="website"
                           name="website"
                           value="<?= htmlspecialchars($formData['website'] ?? '') ?>">
                    <?php if (isset($errors['website'])): ?>
                        <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['website'] ?></p>
                    <?php endif; ?>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Address Information -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Address Information</h5>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="address" class="form-label">Street Address</label>
                    <textarea class="form-input form-textarea"
                              id="address"
                              name="address"
                              rows="2"><?= htmlspecialchars($formData['address'] ?? '') ?></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="city" class="form-label">City</label>
                        <input type="text"
                               class="form-input"
                               id="city"
                               name="city"
                               value="<?= htmlspecialchars($formData['city'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="province" class="form-label">Province</label>
                        <select class="form-input form-select" id="province" name="province">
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

                    <div class="form-group">
                        <label for="postal_code" class="form-label">Postal Code</label>
                        <input type="text"
                               class="form-input"
                               id="postal_code"
                               name="postal_code"
                               value="<?= htmlspecialchars($formData['postal_code'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="country" class="form-label">Country</label>
                    <input type="text"
                           class="form-input"
                           id="country"
                           name="country"
                           value="<?= htmlspecialchars($formData['country'] ?? 'South Africa') ?>"
                           readonly>
                </div>

                <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                <!-- Actions -->
                <div style="display: flex; justify-content: space-between;">
                    <a href="/admin/organizations/<?= $organization['id'] ?>" class="btn btn-secondary">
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
                <h5 class="card-title">Organization Information</h5>
                <dl class="card-desc" style="margin-top: var(--space-4); display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-2);">
                    <dt>ID:</dt>
                    <dd>#<?= $organization['id'] ?></dd>

                    <dt>Created:</dt>
                    <dd><?= date('M d, Y', strtotime($organization['created_at'])) ?></dd>

                    <dt>Last Updated:</dt>
                    <dd><?= date('M d, Y', strtotime($organization['updated_at'])) ?></dd>
                </dl>
            </div>

            <div class="card card-content" style="background-color: var(--secondary-red); color: var(--white);">
                <h5 class="card-title" style="color: var(--white);">
                    <i class="bi bi-exclamation-triangle"></i> Danger Zone
                </h5>
                <p class="card-desc">Deleting an organization is permanent and cannot be undone.</p>
                <form method="POST" action="<?= url('/admin/organizations/' . $organization['id'] . '/delete') ?>" onsubmit="return confirm('Are you sure you want to delete this organization? This action cannot be undone.')" style="margin-top: var(--space-4);">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger" style="width: 100%;">
                        🗑️ Delete Organization
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
