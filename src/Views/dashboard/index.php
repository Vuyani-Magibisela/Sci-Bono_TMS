<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Welcome Header -->
    <div style="margin-bottom: var(--space-8);">
        <h1 class="ds-section-title">Welcome back, <?= e($user['first_name']) ?>!</h1>
        <p class="ds-section-desc">
            <?php if ($isAdmin): ?>
                Administrator Dashboard - Manage your training platform
            <?php elseif ($isTrainer): ?>
                Trainer Dashboard - Manage your courses and learners
            <?php else: ?>
                Your Learning Dashboard - Track your progress
            <?php endif; ?>
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
        <?php if ($isAdmin): ?>
            <!-- Admin Statistics -->
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['total_users']) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['total_courses']) ?></div>
                <div class="stat-label">Total Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['total_enrollments']) ?></div>
                <div class="stat-label">Enrollments</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['active_learners']) ?></div>
                <div class="stat-label">Active Learners</div>
            </div>

        <?php elseif ($isTrainer): ?>
            <!-- Trainer Statistics -->
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['my_courses']) ?></div>
                <div class="stat-label">My Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['total_enrollments']) ?></div>
                <div class="stat-label">Total Enrollments</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['completion_rate'] ?>%</div>
                <div class="stat-label">Completion Rate</div>
            </div>

        <?php else: ?>
            <!-- Learner Statistics -->
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['enrolled_courses']) ?></div>
                <div class="stat-label">Enrolled</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['in_progress']) ?></div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['completed_courses']) ?></div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['completion_rate'] ?>%</div>
                <div class="stat-label">Progress</div>
            </div>
        <?php endif; ?>
    </div>

    <div style="display: grid; grid-template-columns: <?= $isAdmin ? '1fr 300px' : '1fr' ?>; gap: var(--space-8); padding-bottom: var(--space-8);">
        <!-- Main Content Area -->
        <div>
            <!-- Quick Actions -->
            <div class="card card-content" style="margin-bottom: var(--space-8);">
                <h2 class="card-title">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-top: var(--space-6);">
                    <?php if ($isAdmin): ?>
                        <!-- Admin Actions -->
                        <a href="<?= url('/courses') ?>" class="btn btn-secondary">Manage Courses</a>
                        <a href="<?= url('/courses/create') ?>" class="btn btn-secondary">Create Course</a>
                        <a href="<?= url('/admin/users') ?>" class="btn btn-secondary">Manage Users</a>
                        <a href="<?= url('/admin/enrollments') ?>" class="btn btn-secondary">Enrollments</a>
                        <a href="<?= url('/admin/reports') ?>" class="btn btn-secondary">Reports</a>
                        <a href="<?= url('/admin/dev_status') ?>" class="btn btn-secondary">Dev Status</a>

                    <?php elseif ($isTrainer): ?>
                        <!-- Trainer Actions -->
                        <a href="<?= url('/courses') ?>" class="btn btn-secondary">My Courses</a>
                        <a href="<?= url('/courses/create') ?>" class="btn btn-secondary">Create Course</a>
                        <a href="<?= url('/trainer/students') ?>" class="btn btn-secondary">My Students</a>

                    <?php else: ?>
                        <!-- Learner Actions -->
                        <a href="<?= url('/courses') ?>" class="btn btn-primary">Browse Courses</a>
                        <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-secondary">My Learning</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Courses (Admin/Trainer only) -->
            <?php if (($isAdmin || $isTrainer) && !empty($recentCourses)): ?>
                <div class="card card-content" style="margin-bottom: var(--space-8);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
                        <h2 class="card-title">Recent Courses</h2>
                        <a href="<?= url('/courses') ?>" class="btn btn-sm btn-secondary">View All</a>
                    </div>
                    <table class="ds-table">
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
                                    <td><strong><?= e($course['title']) ?></strong></td>
                                    <td><?= e($course['category_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <span class="badge badge-<?= $course['status'] === 'published' ? 'success' : ($course['status'] === 'draft' ? 'warning' : 'default') ?>">
                                            <?= ucfirst(e($course['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($course['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= url('/courses/' . $course['id']) ?>" class="btn btn-icon btn-ghost" title="View">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        </a>
                                        <a href="<?= url('/courses/' . $course['id'] . '/edit') ?>" class="btn btn-icon btn-ghost" title="Edit">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- My Enrollments (Learner) -->
            <?php if (!$isAdmin && !$isTrainer && !empty($myEnrollments)): ?>
                <div class="card card-content">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
                        <h2 class="card-title">My Courses</h2>
                        <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-sm btn-secondary">View All</a>
                    </div>
                    <div>
                        <?php foreach ($myEnrollments as $enrollment): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) 0; border-bottom: 1px solid var(--neutral-200);">
                                <div>
                                    <h3 style="font-size: var(--text-lg); font-weight: var(--font-semibold);"><?= e($enrollment['course_title']) ?></h3>
                                    <div class="progress-bar" style="margin-top: var(--space-2);">
                                        <div class="progress-fill" style="width: <?= $enrollment['progress_percentage'] ?? 0 ?>%;"></div>
                                    </div>
                                    <p style="font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-1);"><?= $enrollment['progress_percentage'] ?? 0 ?>% complete</p>
                                </div>
                                <a href="<?= url('/learn/course/' . $enrollment['course_id']) ?>" class="btn btn-sm btn-primary">
                                    Continue
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Admin Sidebar -->
        <?php if ($isAdmin): ?>
            <div>
                <div class="card card-content" style="margin-bottom: var(--space-8);">
                    <h2 class="card-title" style="margin-bottom: var(--space-6);">System Status</h2>
                    <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: var(--neutral-600);">Platform</span>
                            <span class="badge badge-success">Online</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: var(--neutral-600);">Version</span>
                            <span style="font-weight: var(--font-semibold);">1.4.0</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: var(--neutral-600);">Sprint</span>
                            <span style="font-weight: var(--font-semibold);">Sprint 4 Complete</span>
                        </div>
                    </div>
                    <a href="<?= url('/admin/dev_status') ?>" class="btn btn-secondary" style="width: 100%; margin-top: var(--space-6);">
                        View Full Status
                    </a>
                </div>

                <div class="card card-content">
                    <h2 class="card-title" style="margin-bottom: var(--space-6);">Admin Tools</h2>
                    <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                        <a href="<?= url('/admin/settings') ?>" class="btn btn-secondary">Settings</a>
                        <a href="<?= url('/admin/categories') ?>" class="btn btn-secondary">Categories</a>
                        <a href="<?= url('/admin/logs') ?>" class="btn btn-secondary">System Logs</a>
                        <a href="<?= url('/admin/backup') ?>" class="btn btn-secondary">Backup</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.ds-table {
    width: 100%;
    border-collapse: collapse;
}
.ds-table th, .ds-table td {
    padding: var(--space-3) var(--space-4);
    text-align: left;
    border-bottom: 1px solid var(--neutral-200);
}
.ds-table th {
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    color: var(--neutral-600);
    background-color: var(--neutral-50);
}
.ds-table tbody tr:hover {
    background-color: var(--neutral-100);
}
</style>
