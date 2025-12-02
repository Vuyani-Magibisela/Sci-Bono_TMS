<?php $layout = 'layouts/main'; ?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-3">Sci-Bono TMS</h1>
            <p class="lead text-muted">Training Management System - Development Status</p>
            <div class="badge bg-warning text-dark fs-6">Sprint 3: Course Management</div>
        </div>
    </div>

    <div class="row g-4">
        <!-- System Status -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary">
                        <i class="fas fa-server me-2"></i>System Status
                    </h5>
                    <hr>
                    <div id="db-status" class="alert alert-secondary mb-3">
                        Checking database connection...
                    </div>
                    <ul class="list-group list-group-flush small" id="system-stats">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Environment
                            <span class="badge bg-info rounded-pill"><?= e($environment) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Version
                            <span class="badge bg-secondary rounded-pill"><?= e($version) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            PHP Version
                            <span class="text-muted"><?= phpversion() ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-success">
                        <i class="fas fa-link me-2"></i>Quick Links
                    </h5>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="<?= url('/auth/login') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Page
                        </a>
                        <a href="<?= url('/auth/register') ?>" class="btn btn-outline-success">
                            <i class="fas fa-user-plus me-2"></i>Registration Page
                        </a>
                        <a href="<?= url('/courses') ?>" class="btn btn-outline-info">
                            <i class="fas fa-book me-2"></i>Course Catalog
                        </a>
                        <a href="<?= url('/dashboard') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Updates -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-info">
                        <i class="fas fa-history me-2"></i>Recent Updates
                    </h5>
                    <hr>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Course Management:</strong> CRUD, Builder, Content Blocks
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>File Uploads:</strong> Service & Helper implemented
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Database:</strong> Schema migration complete
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Auth:</strong> Login/Register flows working
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('<?= url('/test-db') ?>')
        .then(response => response.json())
        .then(data => {
            const statusDiv = document.getElementById('db-status');
            if (data.success) {
                statusDiv.className = 'alert alert-success';
                statusDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Database Connected';
                
                // Add stats if available
                if (data.data && data.data.stats) {
                    const stats = data.data.stats;
                    const list = document.getElementById('system-stats');
                    
                    for (const [key, value] of Object.entries(stats)) {
                        const li = document.createElement('li');
                        li.className = 'list-group-item d-flex justify-content-between align-items-center';
                        li.innerHTML = `${key.charAt(0).toUpperCase() + key.slice(1)} <span class="badge bg-primary rounded-pill">${value}</span>`;
                        list.appendChild(li);
                    }
                }
            } else {
                statusDiv.className = 'alert alert-danger';
                statusDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Connection Failed: ' + (data.message || 'Unknown error');
            }
        })
        .catch(error => {
            const statusDiv = document.getElementById('db-status');
            statusDiv.className = 'alert alert-danger';
            statusDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Connection Error';
            console.error('Error:', error);
        });
});
</script>
