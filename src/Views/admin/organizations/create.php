<?php
/**
 * Admin Organization Management - Create Organization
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
            <a href="/admin/organizations" style="color: var(--primary-blue); text-decoration: none;">Organizations</a>
            <span>/</span>
            <span>Create Organization</span>
        </div>
        <h1 class="ds-section-title">Create New Organization</h1>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <div class="card">
            <div class="card-content">
                <form method="POST" action="<?= url('/admin/organizations') ?>">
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
                                   value="<?= htmlspecialchars($old['code'] ?? '') ?>"
                                   placeholder="ORG001"
                                   required>
                            <?php if (isset($errors['code'])): ?>
                                <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['code'] ?></p>
                            <?php else: ?>
                                <p class="card-desc" style="margin-top: var(--space-1);">Unique organization identifier</p>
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
                                   value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                                   required>
                            <?php if (isset($errors['name'])): ?>
                                <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['name'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-6);">
                        <label for="type" class="form-label">
                            Organization Type <span style="color: var(--secondary-red);">*</span>
                        </label>
                        <select class="form-input form-select <?= isset($errors['type']) ? 'is-invalid' : '' ?>"
                                id="type"
                                name="type"
                                required>
                            <option value="">Select Type</option>
                            <?php foreach ($types as $key => $label): ?>
                                <option value="<?= $key ?>" <?= ($old['type'] ?? '') === $key ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['type'])): ?>
                            <p class="card-desc" style="color: var(--secondary-red); margin-top: var(--space-1);"><?= $errors['type'] ?></p>
                        <?php endif; ?>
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
                               value="<?= htmlspecialchars($old['contact_person'] ?? '') ?>">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                        <div class="form-group">
                            <label for="contact_email" class="form-label">Contact Email</label>
                            <input type="email"
                                   class="form-input <?= isset($errors['contact_email']) ? 'is-invalid' : '' ?>"
                                   id="contact_email"
                                   name="contact_email"
                                   value="<?= htmlspecialchars($old['contact_email'] ?? '') ?>">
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
                                   value="<?= htmlspecialchars($old['contact_phone'] ?? '') ?>"
                                   placeholder="+27 11 123 4567">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-6);">
                        <label for="website" class="form-label">Website</label>
                        <input type="url"
                               class="form-input <?= isset($errors['website']) ? 'is-invalid' : '' ?>"
                               id="website"
                               name="website"
                               value="<?= htmlspecialchars($old['website'] ?? '') ?>"
                               placeholder="https://example.com">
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
                                  rows="2"><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                        <div class="form-group">
                            <label for="city" class="form-label">City</label>
                            <input type="text"
                                   class="form-input"
                                   id="city"
                                   name="city"
                                   value="<?= htmlspecialchars($old['city'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="province" class="form-label">Province</label>
                            <select class="form-input form-select" id="province" name="province">
                                <option value="">Select Province</option>
                                <option value="Gauteng" <?= ($old['province'] ?? '') === 'Gauteng' ? 'selected' : '' ?>>Gauteng</option>
                                <option value="Western Cape" <?= ($old['province'] ?? '') === 'Western Cape' ? 'selected' : '' ?>>Western Cape</option>
                                <option value="KwaZulu-Natal" <?= ($old['province'] ?? '') === 'KwaZulu-Natal' ? 'selected' : '' ?>>KwaZulu-Natal</option>
                                <option value="Eastern Cape" <?= ($old['province'] ?? '') === 'Eastern Cape' ? 'selected' : '' ?>>Eastern Cape</option>
                                <option value="Limpopo" <?= ($old['province'] ?? '') === 'Limpopo' ? 'selected' : '' ?>>Limpopo</option>
                                <option value="Mpumalanga" <?= ($old['province'] ?? '') === 'Mpumalanga' ? 'selected' : '' ?>>Mpumalanga</option>
                                <option value="North West" <?= ($old['province'] ?? '') === 'North West' ? 'selected' : '' ?>>North West</option>
                                <option value="Free State" <?= ($old['province'] ?? '') === 'Free State' ? 'selected' : '' ?>>Free State</option>
                                <option value="Northern Cape" <?= ($old['province'] ?? '') === 'Northern Cape' ? 'selected' : '' ?>>Northern Cape</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text"
                                   class="form-input"
                                   id="postal_code"
                                   name="postal_code"
                                   value="<?= htmlspecialchars($old['postal_code'] ?? '') ?>"
                                   placeholder="2000">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-6);">
                        <label for="country" class="form-label">Country</label>
                        <input type="text"
                               class="form-input"
                               id="country"
                               name="country"
                               value="<?= htmlspecialchars($old['country'] ?? 'South Africa') ?>"
                               readonly>
                    </div>

                    <hr style="border-color: var(--neutral-200); margin: var(--space-6) 0;">

                    <!-- Actions -->
                    <div style="display: flex; justify-content: space-between;">
                        <a href="/admin/organizations" class="btn btn-secondary">
                            ← Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            ✓ Create Organization
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Sidebar -->
        <div style="display: flex; flex-direction: column; gap: var(--space-6);">
            <div class="card">
                <div class="card-content">
                    <h5 class="card-title">
                        💡 Organization Types
                    </h5>
                    <dl class="card-desc" style="margin-top: var(--space-4); display: flex; flex-direction: column; gap: var(--space-2);">
                        <dt>Internal</dt>
                        <dd>Sci-Bono internal departments</dd>

                        <dt>School</dt>
                        <dd>Educational institutions</dd>

                        <dt>Corporate</dt>
                        <dd>Private sector companies</dd>

                        <dt>NGO</dt>
                        <dd>Non-profit organizations</dd>

                        <dt>Government</dt>
                        <dd>Government departments and agencies</dd>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <h5 class="card-title">
                        ✨ Tips
                    </h5>
                    <ul class="card-desc" style="list-style-position: inside; padding-left: 0; margin-top: var(--space-4);">
                        <li style="margin-bottom: var(--space-2);">Organization code must be unique</li>
                        <li style="margin-bottom: var(--space-2);">Use a consistent naming convention for codes</li>
                        <li style="margin-bottom: var(--space-2);">All fields marked with <span style="color: var(--secondary-red);">*</span> are required</li>
                        <li>Contact information helps with communication</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
