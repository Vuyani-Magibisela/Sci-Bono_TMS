<?php
/**
 * Admin Reports & Analytics - Dashboard
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h3 mb-0">Reports & Analytics</h1>
        <p class="text-muted mb-0">Comprehensive reporting and data analysis</p>
    </div>

    <!-- Report Categories -->
    <div class="row g-4">
        <!-- User Activity Report -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-0">User Activity</h5>
                            <small class="text-muted">Registration & engagement trends</small>
                        </div>
                    </div>
                    <p class="card-text small text-muted">
                        View user registration trends, active users by role, and login activity patterns.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="/admin/reports/user-activity" class="btn btn-outline-primary">
                            <i class="bi bi-graph-up"></i> View Report
                        </a>
                        <a href="/admin/reports/export?type=users" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download"></i> Export CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Performance Report -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-book text-success" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-0">Course Performance</h5>
                            <small class="text-muted">Enrollment & completion rates</small>
                        </div>
                    </div>
                    <p class="card-text small text-muted">
                        Analyze course enrollment statistics, completion rates, and average scores.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="/admin/reports/course-performance" class="btn btn-outline-success">
                            <i class="bi bi-bar-chart"></i> View Report
                        </a>
                        <a href="/admin/reports/export?type=courses" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download"></i> Export CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollment Trends Report -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-person-check text-info" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-0">Enrollment Trends</h5>
                            <small class="text-muted">Growth patterns & insights</small>
                        </div>
                    </div>
                    <p class="card-text small text-muted">
                        Track enrollment trends over time, status distribution, and top courses.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="/admin/reports/enrollment-trends" class="btn btn-outline-info">
                            <i class="bi bi-graph-up-arrow"></i> View Report
                        </a>
                        <a href="/admin/reports/export?type=enrollments" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download"></i> Export CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assessment Analytics Report -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-clipboard-check text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-0">Assessment Analytics</h5>
                            <small class="text-muted">Performance & statistics</small>
                        </div>
                    </div>
                    <p class="card-text small text-muted">
                        Examine assessment submissions, scores, passing rates, and question types.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="/admin/reports/assessment-analytics" class="btn btn-outline-warning">
                            <i class="bi bi-clipboard-data"></i> View Report
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organization Report -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="bi bi-building text-danger" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-0">Organization Report</h5>
                            <small class="text-muted">Client & partner analytics</small>
                        </div>
                    </div>
                    <p class="card-text small text-muted">
                        View organization statistics, user counts, and enrollment metrics by organization.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="/admin/reports/organization-report" class="btn btn-outline-danger">
                            <i class="bi bi-building"></i> View Report
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Report Builder (Coming Soon) -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm bg-light">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-secondary bg-opacity-10 p-3">
                            <i class="bi bi-tools text-secondary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-0">Custom Reports</h5>
                            <small class="text-muted">Build your own reports</small>
                        </div>
                    </div>
                    <p class="card-text small text-muted">
                        Create custom reports with flexible filters and data visualization.
                    </p>
                    <div class="d-grid">
                        <button class="btn btn-outline-secondary" disabled>
                            <i class="bi bi-wrench"></i> Coming Soon
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-speedometer2"></i> Quick Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 border-end">
                            <h3 class="text-primary mb-1">
                                <i class="bi bi-people"></i> Users
                            </h3>
                            <p class="text-muted small mb-0">Total active users in system</p>
                        </div>
                        <div class="col-md-3 border-end">
                            <h3 class="text-success mb-1">
                                <i class="bi bi-book"></i> Courses
                            </h3>
                            <p class="text-muted small mb-0">Published training courses</p>
                        </div>
                        <div class="col-md-3 border-end">
                            <h3 class="text-info mb-1">
                                <i class="bi bi-person-check"></i> Enrollments
                            </h3>
                            <p class="text-muted small mb-0">Active learner enrollments</p>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-warning mb-1">
                                <i class="bi bi-clipboard-check"></i> Assessments
                            </h3>
                            <p class="text-muted small mb-0">Total assessment submissions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Tips -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info">
                <h6 class="alert-heading">
                    <i class="bi bi-info-circle"></i> Report Tips
                </h6>
                <ul class="mb-0 small">
                    <li>All reports can be filtered by date range where applicable</li>
                    <li>Use the CSV export feature to analyze data in spreadsheet applications</li>
                    <li>Reports are generated in real-time from the live database</li>
                    <li>Large date ranges may take longer to process</li>
                </ul>
            </div>
        </div>
    </div>
</div>
