<?php
/**
 * My Courses - Learner's enrolled courses dashboard
 */
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">My Courses</h1>
            <p class="text-muted">Track your learning progress and access enrolled courses</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Enrollments</p>
                            <h3 class="mb-0"><?= $statistics['total_enrollments'] ?? 0 ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-book fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">In Progress</p>
                            <h3 class="mb-0"><?= $statistics['active_count'] ?? 0 ?></h3>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-hourglass-split fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Completed</p>
                            <h3 class="mb-0"><?= $statistics['completed_count'] ?? 0 ?></h3>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-check-circle fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Certificates Earned</p>
                            <h3 class="mb-0"><?= $statistics['certificates_earned'] ?? 0 ?></h3>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-award fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav nav-tabs mb-3" id="courseTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                All Courses
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button">
                In Progress
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button">
                Completed
            </button>
        </li>
    </ul>

    <!-- Courses Content -->
    <div class="tab-content" id="courseTabContent">
        <!-- All Courses -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            <?php if (empty($enrollments)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-3">You are not enrolled in any courses yet.</p>
                        <a href="/courses" class="btn btn-primary">Browse Courses</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($enrollments as $enrollment): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm h-100">
                                <?php if (!empty($enrollment['thumbnail'])): ?>
                                    <img src="<?= e($enrollment['thumbnail']) ?>" class="card-img-top" alt="<?= e($enrollment['title']) ?>" style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi bi-book fs-1 text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-<?= getStatusBadgeClass($enrollment['status']) ?>">
                                            <?= e(ucfirst($enrollment['status'])) ?>
                                        </span>
                                    </div>
                                    
                                    <h5 class="card-title"><?= e($enrollment['title']) ?></h5>
                                    <p class="card-text text-muted small"><?= e($enrollment['code']) ?></p>
                                    
                                    <?php if (!empty($enrollment['description'])): ?>
                                        <p class="card-text text-muted small">
                                            <?= e(substr($enrollment['description'], 0, 100)) ?><?= strlen($enrollment['description']) > 100 ? '...' : '' ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <!-- Progress Bar -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="text-muted">Progress</small>
                                            <small class="text-muted"><?= number_format($enrollment['progress_percentage'], 0) ?>%</small>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: <?= $enrollment['progress_percentage'] ?>%"
                                                 aria-valuenow="<?= $enrollment['progress_percentage'] ?>" 
                                                 aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-auto">
                                        <?php if ($enrollment['status'] === 'active'): ?>
                                            <a href="/learn/course/<?= $enrollment['course_id'] ?>" class="btn btn-primary w-100 mb-2">
                                                <i class="bi bi-play-circle me-1"></i>
                                                <?= $enrollment['progress_percentage'] > 0 ? 'Continue Learning' : 'Start Course' ?>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm w-100" 
                                                    onclick="confirmUnenroll(<?= $enrollment['course_id'] ?>, '<?= e($enrollment['title']) ?>')">
                                                <i class="bi bi-x-circle me-1"></i> Unenroll
                                            </button>
                                        <?php elseif ($enrollment['status'] === 'completed'): ?>
                                            <a href="/learn/course/<?= $enrollment['course_id'] ?>" class="btn btn-outline-primary w-100 mb-2">
                                                <i class="bi bi-eye me-1"></i> Review Course
                                            </a>
                                            <?php if ($enrollment['certificate_issued']): ?>
                                                <a href="/certificates/download/<?= $enrollment['id'] ?>" class="btn btn-success btn-sm w-100">
                                                    <i class="bi bi-download me-1"></i> Download Certificate
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="card-footer bg-transparent border-top-0">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar me-1"></i>
                                        Enrolled: <?= date('M d, Y', strtotime($enrollment['enrolled_at'])) ?>
                                    </small>
                                    <?php if (!empty($enrollment['last_accessed_at'])): ?>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            Last accessed: <?= date('M d, Y', strtotime($enrollment['last_accessed_at'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Active Courses -->
        <div class="tab-pane fade" id="active" role="tabpanel">
            <div class="row">
                <?php
                $activeEnrollments = array_filter($enrollments, fn($e) => $e['status'] === 'active');
                if (empty($activeEnrollments)):
                ?>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-3">No courses in progress.</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($activeEnrollments as $enrollment): ?>
                        <!-- Same card structure as above -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm h-100">
                                <!-- Card content same as above -->
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Completed Courses -->
        <div class="tab-pane fade" id="completed" role="tabpanel">
            <div class="row">
                <?php
                $completedEnrollments = array_filter($enrollments, fn($e) => $e['status'] === 'completed');
                if (empty($completedEnrollments)):
                ?>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-3">No completed courses yet.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Unenroll Confirmation Modal -->
<div class="modal fade" id="unenrollModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Unenrollment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to unenroll from <strong id="unenrollCourseName"></strong>?</p>
                <p class="text-warning">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Your progress will be saved, but you will lose access to course materials.
                </p>
            </div>
            <div class="modal-footer">
                <form id="unenrollForm" method="POST" action="<?= url('/enrollments/unenroll') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="course_id" id="unenrollCourseId">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Unenroll</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmUnenroll(courseId, courseName) {
    document.getElementById('unenrollCourseId').value = courseId;
    document.getElementById('unenrollCourseName').textContent = courseName;
    new bootstrap.Modal(document.getElementById('unenrollModal')).show();
}

function getStatusBadgeClass(status) {
    const badges = {
        'active': 'primary',
        'completed': 'success',
        'dropped': 'secondary',
        'suspended': 'warning'
    };
    return badges[status] || 'secondary';
}
</script>

<?php
// Helper function for status badge
function getStatusBadgeClass($status) {
    $badges = [
        'active' => 'primary',
        'completed' => 'success',
        'dropped' => 'secondary',
        'suspended' => 'warning'
    ];
    return $badges[$status] ?? 'secondary';
}
?>
