<?php $layout = 'layouts/main'; ?>

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url('/courses') ?>">Courses</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/courses/' . $course->id) ?>"><?= e($course->title) ?></a></li>
            <li class="breadcrumb-item active">Bulk Enrollment</li>
        </ol>
    </nav>

    <h1 class="h2 mb-4">Bulk Enrollment: <?= e($course->title) ?></h1>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#csv-upload">
                <i class="fas fa-file-csv me-2"></i>CSV Upload
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#multi-select">
                <i class="fas fa-users me-2"></i>Select Users
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- CSV Upload Tab -->
        <div class="tab-pane fade show active" id="csv-upload">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Upload CSV File</h5>
                            <p class="text-muted">Upload a CSV file containing user information to enroll multiple users at once.</p>

                            <form action="<?= url('/enrollments/bulk-enroll') ?>" method="POST" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="hidden" name="course_id" value="<?= $course->id ?>">
                                <input type="hidden" name="method" value="csv">

                                <div class="mb-3">
                                    <label class="form-label">CSV File</label>
                                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                                    <small class="text-muted">
                                        Required columns: email, first_name, last_name
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="create_accounts" value="1" class="form-check-input" id="createAccounts">
                                        <label class="form-check-label" for="createAccounts">
                                            Create accounts for users that don't exist
                                        </label>
                                    </div>
                                    <small class="text-muted">
                                        If checked, new user accounts will be created and welcome emails sent.
                                    </small>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-2"></i>Upload and Enroll
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- CSV Template Download -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="card-title">CSV Template</h6>
                            <p class="text-muted mb-2">Download a sample CSV template to see the required format.</p>
                            <a href="<?= url('/enrollments/csv-template') ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download me-2"></i>Download Template
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title">CSV Format Guide</h6>
                            <p class="small">Your CSV file should have the following columns:</p>
                            <ul class="small mb-0">
                                <li><strong>email</strong> (required) - User's email address</li>
                                <li><strong>first_name</strong> (required) - First name</li>
                                <li><strong>last_name</strong> (required) - Last name</li>
                            </ul>
                            <hr>
                            <p class="small mb-0"><strong>Example:</strong></p>
                            <pre class="small mb-0" style="font-size: 0.75rem;">email,first_name,last_name
john@example.com,John,Doe
jane@example.com,Jane,Smith</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Multi-Select Tab -->
        <div class="tab-pane fade" id="multi-select">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Select Users to Enroll</h5>
                    <p class="text-muted">Choose existing users from the list below.</p>

                    <form action="<?= url('/enrollments/bulk-enroll') ?>" method="POST" id="multiSelectForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="course_id" value="<?= $course->id ?>">
                        <input type="hidden" name="method" value="select">

                        <!-- Search -->
                        <div class="mb-3">
                            <input type="text" id="userSearch" class="form-control" placeholder="Search users...">
                        </div>

                        <!-- User List -->
                        <div class="border rounded p-3 mb-3" style="max-height: 400px; overflow-y: auto;">
                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                                <label class="form-check-label fw-bold" for="selectAll">
                                    Select All
                                </label>
                            </div>
                            <hr>
                            <div id="userList">
                                <?php foreach ($users as $user): ?>
                                    <?php if (!in_array($user['id'], $enrolledUserIds)): ?>
                                        <div class="form-check user-item" data-email="<?= e($user['email']) ?>" data-name="<?= e($user['first_name'] . ' ' . $user['last_name']) ?>">
                                            <input type="checkbox" name="user_ids[]" value="<?= $user['id'] ?>" class="form-check-input user-checkbox">
                                            <label class="form-check-label">
                                                <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
                                                <small class="text-muted">(<?= e($user['email']) ?>)</small>
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span id="selectedCount">0</span> user(s) selected
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus me-2"></i>Enroll Selected Users
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Select All functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

// User search
document.getElementById('userSearch').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const items = document.querySelectorAll('.user-item');

    items.forEach(item => {
        const email = item.dataset.email.toLowerCase();
        const name = item.dataset.name.toLowerCase();

        if (email.includes(query) || name.includes(query)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});

// Update selected count
function updateSelectedCount() {
    const count = document.querySelectorAll('.user-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = count;
}

document.querySelectorAll('.user-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});
</script>
