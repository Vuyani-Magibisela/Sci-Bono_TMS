<?php
/**
 * Admin Organization Management - Create Organization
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
                <li class="breadcrumb-item"><a href="/admin/organizations">Organizations</a></li>
                <li class="breadcrumb-item active">Create Organization</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0">Create New Organization</h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="/admin/organizations">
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
                                       value="<?= htmlspecialchars($old['code'] ?? '') ?>"
                                       placeholder="ORG001"
                                       required>
                                <?php if (isset($errors['code'])): ?>
                                    <div class="invalid-feedback"><?= $errors['code'] ?></div>
                                <?php else: ?>
                                    <div class="form-text">Unique organization identifier</div>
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
                                       value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['name'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">
                                Organization Type <span class="text-danger">*</span>
                            </label>
                            <select class="form-select <?= isset($errors['type']) ? 'is-invalid' : '' ?>"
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
                                <div class="invalid-feedback"><?= $errors['type'] ?></div>
                            <?php endif; ?>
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
                                   value="<?= htmlspecialchars($old['contact_person'] ?? '') ?>">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="contact_email" class="form-label">Contact Email</label>
                                <input type="email"
                                       class="form-control <?= isset($errors['contact_email']) ? 'is-invalid' : '' ?>"
                                       id="contact_email"
                                       name="contact_email"
                                       value="<?= htmlspecialchars($old['contact_email'] ?? '') ?>">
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
                                       value="<?= htmlspecialchars($old['contact_phone'] ?? '') ?>"
                                       placeholder="+27 11 123 4567">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url"
                                   class="form-control <?= isset($errors['website']) ? 'is-invalid' : '' ?>"
                                   id="website"
                                   name="website"
                                   value="<?= htmlspecialchars($old['website'] ?? '') ?>"
                                   placeholder="https://example.com">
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
                                      rows="2"><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="city" class="form-label">City</label>
                                <input type="text"
                                       class="form-control"
                                       id="city"
                                       name="city"
                                       value="<?= htmlspecialchars($old['city'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="province" class="form-label">Province</label>
                                <select class="form-select" id="province" name="province">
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

                            <div class="col-md-4">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text"
                                       class="form-control"
                                       id="postal_code"
                                       name="postal_code"
                                       value="<?= htmlspecialchars($old['postal_code'] ?? '') ?>"
                                       placeholder="2000">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text"
                                   class="form-control"
                                   id="country"
                                   name="country"
                                   value="<?= htmlspecialchars($old['country'] ?? 'South Africa') ?>"
                                   readonly>
                        </div>

                        <hr class="my-4">

                        <!-- Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="/admin/organizations" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Create Organization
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
                        <i class="bi bi-info-circle text-primary"></i> Organization Types
                    </h5>
                    <dl class="small mb-0">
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

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-lightbulb text-warning"></i> Tips
                    </h5>
                    <ul class="small mb-0">
                        <li class="mb-2">Organization code must be unique</li>
                        <li class="mb-2">Use a consistent naming convention for codes</li>
                        <li class="mb-2">All fields marked with <span class="text-danger">*</span> are required</li>
                        <li>Contact information helps with communication</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
