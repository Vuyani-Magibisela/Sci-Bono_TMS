<?php $layout = 'layouts/main'; ?>

<div class="container py-4">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-1">Welcome back, <?= e($user['first_name']) ?>!</h1>
            <p class="text-muted">
                <?php if ($isAdmin): ?>
                    Administrator Dashboard - Manage your training platform
                <?php elseif ($isTrainer): ?>
                    Trainer Dashboard - Manage your courses and learners
                <?php else: ?>
                    Your Learning Dashboard - Track your progress
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <?php if ($isAdmin): ?>
            <!-- Admin Statistics -->
            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Users</h6>
                                <h2 class="mb-0"><?= number_format($stats['total_users']) ?></h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Courses</h6>
                                <h2 class="mb-0"><?= number_format($stats['total_courses']) ?></h2>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-book fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Enrollments</h6>
                                <h2 class="mb-0"><?= number_format($stats['total_enrollments']) ?></h2>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-user-graduate fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Active Learners</h6>
                                <h2 class="mb-0"><?= number_format($stats['active_learners']) ?></h2>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-chart-line fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($isTrainer): ?>
            <!-- Trainer Statistics -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">My Courses</h6>
                                <h2 class="mb-0"><?= number_format($stats['my_courses']) ?></h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-book fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Enrollments</h6>
                                <h2 class="mb-0"><?= number_format($stats['total_enrollments']) ?></h2>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-user-graduate fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Completion Rate</h6>
                                <h2 class="mb-0"><?= $stats['completion_rate'] ?>%</h2>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-chart-pie fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Learner Statistics -->
            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Enrolled</h6>
                                <h2 class="mb-0"><?= number_format($stats['enrolled_courses']) ?></h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-book-open fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">In Progress</h6>
                                <h2 class="mb-0"><?= number_format($stats['in_progress']) ?></h2>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-spinner fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Completed</h6>
                                <h2 class="mb-0"><?= number_format($stats['completed_courses']) ?></h2>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Progress</h6>
                                <h2 class="mb-0"><?= $stats['completion_rate'] ?>%</h2>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-chart-line fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <!-- Quick Actions -->
        <div class="col-lg-<?= $isAdmin ? '8' : '12' ?>">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if ($isAdmin): ?>
                            <!-- Admin Actions -->
                            <div class="col-md-4">
                                <a href="<?= url('/courses') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-book fa-2x text-primary me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Manage Courses</h6>
                                            <small class="text-muted">View & edit all courses</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/courses/create') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-plus-circle fa-2x text-success me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Create Course</h6>
                                            <small class="text-muted">Add new training course</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/admin/users') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-users fa-2x text-info me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Manage Users</h6>
                                            <small class="text-muted">User management</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/admin/enrollments') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-user-graduate fa-2x text-warning me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Enrollments</h6>
                                            <small class="text-muted">Manage enrollments</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/admin/reports') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-chart-bar fa-2x text-danger me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Reports</h6>
                                            <small class="text-muted">Analytics & insights</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/admin/dev_status') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-cog fa-2x text-secondary me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Dev Status</h6>
                                            <small class="text-muted">System information</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                        <?php elseif ($isTrainer): ?>
                            <!-- Trainer Actions -->
                            <div class="col-md-4">
                                <a href="<?= url('/courses') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-book fa-2x text-primary me-3"></i>
                                        <div>
                                            <h6 class="mb-0">My Courses</h6>
                                            <small class="text-muted">Manage your courses</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/courses/create') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-plus-circle fa-2x text-success me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Create Course</h6>
                                            <small class="text-muted">Add new course</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="<?= url('/trainer/students') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-user-graduate fa-2x text-info me-3"></i>
                                        <div>
                                            <h6 class="mb-0">My Students</h6>
                                            <small class="text-muted">View enrolled learners</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                        <?php else: ?>
                            <!-- Learner Actions -->
                            <div class="col-md-6">
                                <a href="<?= url('/courses') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-book-open fa-2x text-primary me-3"></i>
                                        <div>
                                            <h6 class="mb-0">Browse Courses</h6>
                                            <small class="text-muted">Discover new learning</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-6">
                                <a href="<?= url('/enrollments/my-courses') ?>" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded hover-shadow">
                                        <i class="fas fa-graduation-cap fa-2x text-success me-3"></i>
                                        <div>
                                            <h6 class="mb-0">My Learning</h6>
                                            <small class="text-muted">Continue your courses</small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Courses (Admin/Trainer only) -->
            <?php if (($isAdmin || $isTrainer) && !empty($recentCourses)): ?>
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Courses</h5>
                        <a href="<?= url('/courses') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentCourses as $course): ?>
                                        <tr>
                                            <td>
                                                <strong><?= e($course['title']) ?></strong>
                                            </td>
                                            <td><?= e($course['category_name'] ?? 'N/A') ?></td>
                                            <td>
                                                <span class="badge bg-<?= $course['status'] === 'published' ? 'success' : ($course['status'] === 'draft' ? 'warning' : 'secondary') ?>">
                                                    <?= ucfirst(e($course['status'])) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($course['created_at'])) ?></td>
                                            <td>
                                                <a href="<?= url('/courses/' . $course['id']) ?>" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= url('/courses/' . $course['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- My Enrollments (Learner) -->
            <?php if (!$isAdmin && !$isTrainer && !empty($myEnrollments)): ?>
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">My Courses</h5>
                        <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($myEnrollments as $enrollment): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= e($enrollment['course_title']) ?></h6>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar" role="progressbar"
                                                     style="width: <?= $enrollment['progress_percentage'] ?? 0 ?>%"
                                                     aria-valuenow="<?= $enrollment['progress_percentage'] ?? 0 ?>"
                                                     aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                            <small class="text-muted"><?= $enrollment['progress_percentage'] ?? 0 ?>% complete</small>
                                        </div>
                                        <a href="<?= url('/learn/course/' . $enrollment['course_id']) ?>" class="btn btn-sm btn-primary ms-3">
                                            Continue
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Admin Sidebar -->
        <?php if ($isAdmin): ?>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">System Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Platform</span>
                                <span class="badge bg-success">Online</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Version</span>
                                <span class="text-dark">1.4.0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Sprint</span>
                                <span class="text-dark">Sprint 4 Complete</span>
                            </div>
                        </div>
                        <a href="<?= url('/admin/dev_status') ?>" class="btn btn-outline-secondary w-100">
                            View Full Status
                        </a>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Admin Tools</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="<?= url('/admin/settings') ?>" class="btn btn-outline-primary text-start">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a>
                            <a href="<?= url('/admin/categories') ?>" class="btn btn-outline-primary text-start">
                                <i class="fas fa-folder me-2"></i>Categories
                            </a>
                            <a href="<?= url('/admin/logs') ?>" class="btn btn-outline-primary text-start">
                                <i class="fas fa-file-alt me-2"></i>System Logs
                            </a>
                            <a href="<?= url('/admin/backup') ?>" class="btn btn-outline-primary text-start">
                                <i class="fas fa-database me-2"></i>Backup
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.hover-shadow {
    transition: all 0.3s ease;
    cursor: pointer;
}

.hover-shadow:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}
</style>
