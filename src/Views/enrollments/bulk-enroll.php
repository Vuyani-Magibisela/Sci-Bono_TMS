<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Breadcrumb -->
    <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-4);">
        <a href="<?= url('/courses') ?>" style="color: var(--primary-blue); text-decoration: none;">Courses</a>
        <span> / </span>
        <a href="<?= url('/courses/' . $course->id) ?>" style="color: var(--primary-blue); text-decoration: none;"><?= e($course->title) ?></a>
        <span> / </span>
        <span>Bulk Enrollment</span>
    </div>

    <h1 class="ds-section-title" style="margin-bottom: var(--space-6);">Enroll Students: <?= e($course->title) ?></h1>

    <!-- Flash Messages -->
    <?php $session = \App\Core\Application::getInstance()->getSession(); ?>
    <?php if ($session->has('success')): ?>
        <div class="alert alert-success" style="margin-bottom: var(--space-4);">
            <?= e($session->get('success')) ?>
        </div>
    <?php endif; ?>
    <?php if ($session->has('error')): ?>
        <div class="alert alert-danger" style="margin-bottom: var(--space-4);">
            <?= e($session->get('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Tab Navigation -->
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); border-bottom: 2px solid var(--neutral-200);">
        <button type="button" class="tab-btn active" onclick="switchTab('select-users')" id="tab-select-users" style="padding: var(--space-3) var(--space-4); background: none; border: none; border-bottom: 2px solid var(--primary-blue); color: var(--primary-blue); font-weight: var(--font-semibold); cursor: pointer; margin-bottom: -2px;">
            👥 Select Users
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('csv-upload')" id="tab-csv-upload" style="padding: var(--space-3) var(--space-4); background: none; border: none; border-bottom: 2px solid transparent; color: var(--neutral-600); cursor: pointer; margin-bottom: -2px;">
            📄 CSV Upload
        </button>
    </div>

    <!-- Select Users Tab -->
    <div id="content-select-users" class="tab-content">
        <div class="card card-content">
            <h3 class="card-title" style="margin-bottom: var(--space-2);">Select Students to Enroll</h3>
            <p class="card-desc" style="margin-bottom: var(--space-6);">Choose existing users from the list below to enroll them in this course.</p>

            <form action="<?= url('/enrollments/bulk-enroll') ?>" method="POST" id="multiSelectForm">
                <?= csrf_field() ?>
                <input type="hidden" name="course_id" value="<?= $course->id ?>">
                <input type="hidden" name="method" value="select">

                <!-- Search -->
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label class="form-label">Search Users</label>
                    <input type="text" id="userSearch" class="form-input" placeholder="Search by name or email...">
                </div>

                <!-- User List -->
                <div style="border: 1px solid var(--neutral-200); border-radius: var(--radius-md); padding: var(--space-4); max-height: 400px; overflow-y: auto; margin-bottom: var(--space-4); background: var(--neutral-50);">
                    <label class="form-checkbox-group" style="margin-bottom: var(--space-3); padding-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                        <input type="checkbox" class="form-checkbox" id="selectAll">
                        <span style="font-weight: var(--font-semibold);">Select All</span>
                    </label>

                    <div id="userList">
                        <?php if (empty($users)): ?>
                            <div style="text-align: center; padding: var(--space-6); color: var(--neutral-600);">
                                No users available to enroll.
                            </div>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <?php if (!in_array($user['id'], $enrolledUserIds)): ?>
                                    <label class="form-checkbox-group user-item" style="margin-bottom: var(--space-2);" data-email="<?= e($user['email']) ?>" data-name="<?= e($user['first_name'] . ' ' . $user['last_name']) ?>">
                                        <input type="checkbox" name="user_ids[]" value="<?= $user['id'] ?>" class="form-checkbox user-checkbox">
                                        <span>
                                            <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
                                            <span style="color: var(--neutral-500); font-size: var(--text-sm);">(<?= e($user['email']) ?>)</span>
                                        </span>
                                    </label>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="color: var(--neutral-600);">
                        <span id="selectedCount" style="font-weight: var(--font-semibold); color: var(--primary-blue);">0</span> student(s) selected
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Enroll Selected Users
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- CSV Upload Tab -->
    <div id="content-csv-upload" class="tab-content" style="display: none;">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-6);">
            <!-- Upload Form -->
            <div>
                <div class="card card-content" style="margin-bottom: var(--space-4);">
                    <h3 class="card-title" style="margin-bottom: var(--space-2);">Upload CSV File</h3>
                    <p class="card-desc" style="margin-bottom: var(--space-6);">Upload a CSV file containing student information to enroll multiple students at once.</p>

                    <form action="<?= url('/enrollments/bulk-enroll') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="course_id" value="<?= $course->id ?>">
                        <input type="hidden" name="method" value="csv">

                        <div class="form-group" style="margin-bottom: var(--space-4);">
                            <label class="form-label">CSV File</label>
                            <input type="file" name="csv_file" class="form-input" accept=".csv" required>
                            <p class="card-desc" style="margin-top: var(--space-2);">
                                Required columns: email, first_name, last_name
                            </p>
                        </div>

                        <div class="form-group" style="margin-bottom: var(--space-4);">
                            <label class="form-checkbox-group">
                                <input type="checkbox" name="create_accounts" value="1" class="form-checkbox" id="createAccounts">
                                <span>Create accounts for users that don't exist</span>
                            </label>
                            <p class="card-desc" style="margin-top: var(--space-2); margin-left: var(--space-6);">
                                If checked, new user accounts will be created and welcome emails sent.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Upload and Enroll
                        </button>
                    </form>
                </div>

                <!-- CSV Template -->
                <div class="card card-content">
                    <h5 class="card-title" style="margin-bottom: var(--space-2);">CSV Template</h5>
                    <p class="card-desc" style="margin-bottom: var(--space-3);">Download a sample CSV template to see the required format.</p>
                    <a href="<?= url('/enrollments/csv-template') ?>" class="btn btn-secondary">
                        📥 Download Template
                    </a>
                </div>
            </div>

            <!-- Format Guide -->
            <div class="card card-content" style="background: var(--neutral-50);">
                <h5 class="card-title" style="margin-bottom: var(--space-3);">CSV Format Guide</h5>
                <p class="card-desc" style="margin-bottom: var(--space-3);">Your CSV file should have the following columns:</p>
                <ul style="list-style: none; padding: 0; margin-bottom: var(--space-4);">
                    <li style="padding: var(--space-2); background: white; border-radius: var(--radius-sm); margin-bottom: var(--space-2);">
                        <strong>email</strong> <span style="color: var(--danger-red);">*</span><br>
                        <span style="font-size: var(--text-sm); color: var(--neutral-600);">User's email address</span>
                    </li>
                    <li style="padding: var(--space-2); background: white; border-radius: var(--radius-sm); margin-bottom: var(--space-2);">
                        <strong>first_name</strong> <span style="color: var(--danger-red);">*</span><br>
                        <span style="font-size: var(--text-sm); color: var(--neutral-600);">First name</span>
                    </li>
                    <li style="padding: var(--space-2); background: white; border-radius: var(--radius-sm);">
                        <strong>last_name</strong> <span style="color: var(--danger-red);">*</span><br>
                        <span style="font-size: var(--text-sm); color: var(--neutral-600);">Last name</span>
                    </li>
                </ul>
                <div style="padding: var(--space-3); background: var(--neutral-700); color: white; border-radius: var(--radius-md); font-family: 'Courier New', monospace; font-size: var(--text-sm); overflow-x: auto;">
                    <div style="margin-bottom: var(--space-2); color: var(--neutral-400);">Example:</div>
                    <div>email,first_name,last_name</div>
                    <div>john@example.com,John,Doe</div>
                    <div>jane@example.com,Jane,Smith</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Tab switching
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
    });

    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.borderBottomColor = 'transparent';
        btn.style.color = 'var(--neutral-600)';
    });

    // Show selected tab content
    document.getElementById('content-' + tabName).style.display = 'block';

    // Add active class to clicked tab button
    const activeBtn = document.getElementById('tab-' + tabName);
    activeBtn.style.borderBottomColor = 'var(--primary-blue)';
    activeBtn.style.color = 'var(--primary-blue)';
}

// Select All functionality
const selectAllCheckbox = document.getElementById('selectAll');
if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', function() {
        const visibleCheckboxes = Array.from(document.querySelectorAll('.user-checkbox'))
            .filter(cb => cb.closest('.user-item').style.display !== 'none');

        visibleCheckboxes.forEach(cb => cb.checked = this.checked);
        updateSelectedCount();
    });
}

// User search
const userSearchInput = document.getElementById('userSearch');
if (userSearchInput) {
    userSearchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const items = document.querySelectorAll('.user-item');

        items.forEach(item => {
            const email = item.dataset.email.toLowerCase();
            const name = item.dataset.name.toLowerCase();

            if (email.includes(query) || name.includes(query)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });

        updateSelectedCount();
    });
}

// Update selected count
function updateSelectedCount() {
    const count = document.querySelectorAll('.user-checkbox:checked').length;
    const countElement = document.getElementById('selectedCount');
    if (countElement) {
        countElement.textContent = count;
    }
}

// Add change listeners to checkboxes
document.querySelectorAll('.user-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});
</script>

<style>
.tab-btn:hover {
    color: var(--primary-blue) !important;
}

.alert {
    padding: var(--space-4);
    border-radius: var(--radius-md);
    margin-bottom: var(--space-4);
}

.alert-success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.alert-danger {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}
</style>
