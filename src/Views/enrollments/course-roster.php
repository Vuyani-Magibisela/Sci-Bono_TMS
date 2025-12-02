<?php
/**
 * Course Roster - View enrolled learners
 */
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/courses">Courses</a></li>
                    <li class="breadcrumb-item"><a href="/courses/<?= $course['id'] ?>"><?= e($course['title']) ?></a></li>
                    <li class="breadcrumb-item active">Roster</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0"><?= e($course['title']) ?> - Roster</h1>
            <p class="text-muted">Manage enrolled learners and track progress</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="/enrollments/bulk-enroll/<?= $course['id'] ?>" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i> Bulk Enroll
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Enrolled</p>
                            <h3 class="mb-0"><?= $statistics['total_enrollments'] ?? 0 ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-people fs-2"></i>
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
                            <p class="text-muted mb-1 small">Active</p>
                            <h3 class="mb-0"><?= $statistics['active_count'] ?? 0 ?></h3>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-person-check fs-2"></i>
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
                            <i class="bi bi-trophy fs-2"></i>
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
                            <p class="text-muted mb-1 small">Avg. Progress</p>
                            <h3 class="mb-0"><?= number_format($statistics['average_progress'] ?? 0, 0) ?>%</h3>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-graph-up fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrolled Learners Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Enrolled Learners</h5>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" 
                               id="searchInput" placeholder="Search learners...">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($enrollments)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">No learners enrolled yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="rosterTable">
                        <thead class="table-light">
                            <tr>
                                <th>Learner</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Enrolled Date</th>
                                <th>Last Accessed</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($enrollment['profile_photo'])): ?>
                                                <img src="<?= e($enrollment['profile_photo']) ?>" 
                                                     class="rounded-circle me-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-light me-2 d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-semibold">
                                                    <?= e($enrollment['first_name'] . ' ' . $enrollment['last_name']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= e($enrollment['email']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= getEnrollmentStatusBadge($enrollment['status']) ?>">
                                            <?= e(ucfirst($enrollment['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="width: 120px;">
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" 
                                                     role="progressbar" 
                                                     style="width: <?= $enrollment['progress_percentage'] ?>%"
                                                     aria-valuenow="<?= $enrollment['progress_percentage'] ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <?= number_format($enrollment['progress_percentage'], 0) ?>%
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y', strtotime($enrollment['enrolled_at'])) ?></small>
                                    </td>
                                    <td>
                                        <?php if (!empty($enrollment['last_accessed_at'])): ?>
                                            <small><?= date('M d, Y', strtotime($enrollment['last_accessed_at'])) ?></small>
                                        <?php else: ?>
                                            <small class="text-muted">Never</small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="/users/<?= $enrollment['user_id'] ?>" 
                                               class="btn btn-outline-primary" 
                                               title="View Profile">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-info" 
                                                    onclick="viewProgress(<?= $enrollment['id'] ?>)" 
                                                    title="View Progress">
                                                <i class="bi bi-graph-up"></i>
                                            </button>
                                            <?php if ($enrollment['status'] === 'active'): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="removeEnrollment(<?= $enrollment['id'] ?>, '<?= e($enrollment['first_name'] . ' ' . $enrollment['last_name']) ?>')" 
                                                        title="Remove">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div class="modal fade" id="progressModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Learner Progress</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="progressContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#rosterTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// View progress
function viewProgress(enrollmentId) {
    const modal = new bootstrap.Modal(document.getElementById('progressModal'));
    modal.show();
    
    // TODO: Fetch progress details via AJAX
    document.getElementById('progressContent').innerHTML = `
        <div class="alert alert-info">
            Progress tracking details will be displayed here once the Progress API is implemented.
        </div>
    `;
}

// Remove enrollment
function removeEnrollment(enrollmentId, learnerName) {
    if (confirm(`Remove ${learnerName} from this course?`)) {
        // TODO: Implement removal via AJAX
        console.log('Remove enrollment:', enrollmentId);
    }
}
</script>

<?php
// Helper function for status badges
function getEnrollmentStatusBadge($status) {
    $badges = [
        'active' => 'primary',
        'completed' => 'success',
        'dropped' => 'secondary',
        'suspended' => 'warning'
    ];
    return $badges[$status] ?? 'secondary';
}
?>
