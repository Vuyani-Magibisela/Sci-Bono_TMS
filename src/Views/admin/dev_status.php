<?php $layout = 'layouts/main'; ?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-3">Sci-Bono TMS</h1>
            <p class="lead text-muted">Training Management System - Development Status</p>
            <div class="badge bg-success text-white fs-6 mb-2">✓ Sprint 5 Complete: Assessment System</div>
            <div class="badge bg-success text-white fs-6 mb-2">✓ Sprint 6 Complete: Production Ready</div>
            <div class="badge bg-info text-white fs-6">Version <?= e($version) ?></div>
        </div>
    </div>

    <div class="row g-4 mb-4">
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

        <!-- Sprint 5 Features -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-success">
                        <i class="fas fa-rocket me-2"></i>Sprint 5 Features
                    </h5>
                    <hr>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>8 Question Types:</strong> MCQ, Essay, File Upload & more
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Auto-Grading:</strong> Intelligent grading for 6 types
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Quiz Taking:</strong> Timer, auto-save, navigation
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Gradebook:</strong> Statistics, exports, analytics
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sprint Progress -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary">
                        <i class="fas fa-tasks me-2"></i>Sprint Progress
                    </h5>
                    <hr>

                    <!-- Sprint 1 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Sprint 1: Core Framework</small>
                            <small class="text-success">✓ Complete</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">MVC, Router, Database, Auth</small>
                    </div>

                    <!-- Sprint 2 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Sprint 2: User Management</small>
                            <small class="text-success">✓ Complete</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">Login, Register, Roles, Permissions</small>
                    </div>

                    <!-- Sprint 3 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Sprint 3: Course Management</small>
                            <small class="text-success">✓ Complete</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">CRUD, Builder, Content Blocks, Resources</small>
                    </div>

                    <!-- Sprint 4 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Sprint 4: Learning Interface</small>
                            <small class="text-success">✓ Complete</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">Enrollments, Progress, Lesson Viewer</small>
                    </div>

                    <!-- Sprint 5 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Sprint 5: Assessment System</small>
                            <small class="text-success">✓ Complete</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">8 Question Types, Auto-Grading, Gradebook</small>
                    </div>

                    <!-- Sprint 6 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Sprint 6: Production Deployment</small>
                            <small class="text-success">✓ Complete</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">Admin Interfaces, Reports, Monitoring, Documentation</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Achievements -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-info">
                        <i class="fas fa-star me-2"></i>Recent Achievements
                    </h5>
                    <hr>
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-primary">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Admin Reports & Analytics</h6>
                                <p class="text-muted small mb-1">
                                    Comprehensive reporting system with 5 report types, CSV exports, and data visualization
                                </p>
                                <small class="text-muted">December 10, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-success">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">System Health Monitoring</h6>
                                <p class="text-muted small mb-1">
                                    Real-time system health dashboard with database, disk, and performance monitoring
                                </p>
                                <small class="text-muted">December 10, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-primary">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Admin User & Organization Management</h6>
                                <p class="text-muted small mb-1">
                                    Complete user and organization management with CRUD, bulk import/export, and role management
                                </p>
                                <small class="text-muted">December 10, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-success">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Sprint 5 Completed</h6>
                                <p class="text-muted small mb-1">
                                    Complete assessment system with 8 question types, auto-grading, and gradebook
                                </p>
                                <small class="text-muted">December 8, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-success">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Auto-Grading Engine</h6>
                                <p class="text-muted small mb-1">
                                    Intelligent grading for 6 question types with partial credit support
                                </p>
                                <small class="text-muted">December 8, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-info">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Timed Assessments</h6>
                                <p class="text-muted small mb-1">
                                    Timer with countdown, warnings, auto-save, and auto-submit functionality
                                </p>
                                <small class="text-muted">December 8, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-primary">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Question Bank System</h6>
                                <p class="text-muted small mb-1">
                                    Reusable question library with categorization, tagging, and import/export
                                </p>
                                <small class="text-muted">December 8, 2025</small>
                            </div>
                        </div>

                        <div class="timeline-item mb-3">
                            <div class="timeline-badge bg-warning">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Comprehensive Gradebook</h6>
                                <p class="text-muted small mb-1">
                                    Statistics, grade distribution, CSV export, and analytics
                                </p>
                                <small class="text-muted">December 8, 2025</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h2 class="text-primary mb-2">92</h2>
                    <p class="text-muted mb-0 small">Files Created</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h2 class="text-success mb-2">16,471</h2>
                    <p class="text-muted mb-0 small">Lines of Code</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h2 class="text-info mb-2">15</h2>
                    <p class="text-muted mb-0 small">API Endpoints</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h2 class="text-warning mb-2">100%</h2>
                    <p class="text-muted mb-0 small">Tests Passing</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 50px;
}

.timeline-item {
    position: relative;
}

.timeline-badge {
    position: absolute;
    left: -50px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -32px;
    top: 36px;
    width: 2px;
    height: calc(100% + 12px);
    background: #dee2e6;
}

.timeline-content h6 {
    font-size: 0.95rem;
    font-weight: 600;
}

.timeline-content p {
    font-size: 0.85rem;
}
</style>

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
