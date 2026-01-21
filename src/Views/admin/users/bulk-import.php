<?php
/**
 * Admin User Management - Bulk Import Users
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/Sci-Bono_TrainingSys/public/admin/users">Users</a></li>
                <li class="breadcrumb-item active">Bulk Import</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0">Bulk Import Users</h1>
        <p class="text-muted">Import multiple users from a CSV file</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Upload Form Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" action="<?= url('/admin/users/bulk-import') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <h5 class="card-title mb-3">Upload CSV File</h5>

                        <div class="mb-4">
                            <label for="csv_file" class="form-label">
                                CSV File <span class="text-danger">*</span>
                            </label>
                            <input type="file"
                                   class="form-control"
                                   id="csv_file"
                                   name="csv_file"
                                   accept=".csv"
                                   required>
                            <div class="form-text">
                                Upload a CSV file with user data. Maximum file size: 5MB
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title mb-3">Default Settings</h5>
                        <p class="text-muted small">These defaults will be used if the CSV doesn't specify values</p>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="default_role" class="form-label">Default Role</label>
                                <select class="form-select" id="default_role" name="default_role">
                                    <option value="learner" selected>Learner</option>
                                    <option value="trainer">Trainer</option>
                                    <option value="organization_manager">Organization Manager</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="default_organization_id" class="form-label">Default Organization</label>
                                <select class="form-select" id="default_organization_id" name="default_organization_id">
                                    <option value="">No Organization</option>
                                    <?php foreach ($organizations as $org): ?>
                                        <option value="<?= $org['id'] ?>">
                                            <?= htmlspecialchars($org['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Default Password:</strong> All imported users will receive the temporary password: <code>ChangeMe123!</code>
                            <br>
                            <small>Users should change this on first login.</small>
                        </div>

                        <hr class="my-4">

                        <!-- Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="/Sci-Bono_TrainingSys/public/admin/users" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Import Users
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Instructions Sidebar -->
        <div class="col-lg-4">
            <!-- CSV Format Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-spreadsheet"></i> CSV Format
                    </h5>
                </div>
                <div class="card-body">
                    <p class="small mb-2">Your CSV file should have the following columns:</p>

                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr class="table-light">
                                <th>Column</th>
                                <th>Required</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>first_name</code></td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><code>last_name</code></td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><code>email</code></td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><code>role</code></td>
                                <td><span class="badge bg-secondary">Optional</span></td>
                            </tr>
                            <tr>
                                <td><code>organization_id</code></td>
                                <td><span class="badge bg-secondary">Optional</span></td>
                            </tr>
                        </tbody>
                    </table>

                    <p class="small mb-2 mt-3"><strong>Valid Roles:</strong></p>
                    <ul class="small mb-0">
                        <li><code>super_admin</code></li>
                        <li><code>admin</code></li>
                        <li><code>organization_manager</code></li>
                        <li><code>trainer</code></li>
                        <li><code>learner</code> (default)</li>
                    </ul>
                </div>
            </div>

            <!-- Example CSV Card -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-text"></i> Example CSV
                    </h5>
                </div>
                <div class="card-body">
                    <p class="small mb-2">Here's an example CSV file:</p>
                    <pre class="bg-light p-2 rounded small"><code>first_name,last_name,email,role,organization_id
John,Doe,john@example.com,learner,1
Jane,Smith,jane@example.com,trainer,1
Bob,Johnson,bob@example.com,learner,</code></pre>

                    <a href="#" class="btn btn-sm btn-success w-100" onclick="downloadTemplate(); return false;">
                        <i class="bi bi-download"></i> Download Template
                    </a>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card">
                <div class="card-header bg-warning bg-opacity-25">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightbulb"></i> Tips
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li class="mb-2">Each email must be unique in the system</li>
                        <li class="mb-2">Duplicate emails will be skipped</li>
                        <li class="mb-2">Invalid rows will be reported after import</li>
                        <li class="mb-2">Users receive temporary password: <code>ChangeMe123!</code></li>
                        <li>Empty optional fields will use default values</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function downloadTemplate() {
    // Create CSV template
    const csv = `first_name,last_name,email,role,organization_id
John,Doe,john.doe@example.com,learner,
Jane,Smith,jane.smith@example.com,trainer,
Bob,Johnson,bob.johnson@example.com,learner,`;

    // Create blob and download
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.setAttribute('hidden', '');
    a.setAttribute('href', url);
    a.setAttribute('download', 'users_import_template.csv');
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

// Show file name when selected
document.getElementById('csv_file').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name;
    if (fileName) {
        console.log('Selected file:', fileName);
    }
});
</script>
