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
async function viewProgress(enrollmentId) {
    const modal = new bootstrap.Modal(document.getElementById('progressModal'));
    modal.show();

    // Show loading state
    document.getElementById('progressContent').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading progress details...</p>
        </div>
    `;

    try {
        const response = await fetch(`/api/enrollments/${enrollmentId}/progress`);
        const result = await response.json();

        if (result.success) {
            const data = result.data;

            // Build progress details HTML
            let html = `
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Overall Progress</h6>
                                <h3 class="mb-0">${data.progress_percentage}%</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Time Spent</h6>
                                <h3 class="mb-0">${data.total_time_hours}h</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Last Activity</h6>
                                <p class="mb-0">${data.last_activity ? new Date(data.last_activity).toLocaleDateString() : 'Never'}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="mb-3">Module Progress</h6>
                <div class="mb-4">
            `;

            if (data.module_progress && data.module_progress.length > 0) {
                data.module_progress.forEach(module => {
                    const percentage = module.total_lessons > 0
                        ? Math.round((module.completed_lessons / module.total_lessons) * 100)
                        : 0;

                    html += `
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>${module.module_title}</span>
                                <span class="text-muted">${module.completed_lessons}/${module.total_lessons} lessons</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar"
                                     style="width: ${percentage}%"
                                     aria-valuenow="${percentage}"
                                     aria-valuemin="0"
                                     aria-valuemax="100"></div>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += '<p class="text-muted">No progress recorded yet.</p>';
            }

            html += '</div>';

            // Assessment scores
            if (data.assessments && data.assessments.length > 0) {
                html += '<h6 class="mb-3">Assessment Scores</h6><div class="table-responsive"><table class="table table-sm">';
                html += '<thead><tr><th>Assessment</th><th>Score</th><th>Status</th><th>Submitted</th></tr></thead><tbody>';

                data.assessments.forEach(assessment => {
                    const statusBadge = assessment.status === 'graded' ? 'success' :
                                       assessment.status === 'submitted' ? 'warning' : 'secondary';
                    const scoreDisplay = assessment.score !== null
                        ? `${assessment.score}/${assessment.max_score} (${assessment.percentage}%)`
                        : '-';
                    const submittedDate = assessment.submitted_at
                        ? new Date(assessment.submitted_at).toLocaleDateString()
                        : '-';

                    html += `
                        <tr>
                            <td>${assessment.title}</td>
                            <td>${scoreDisplay}</td>
                            <td><span class="badge bg-${statusBadge}">${assessment.status || 'Not Started'}</span></td>
                            <td>${submittedDate}</td>
                        </tr>
                    `;
                });

                html += '</tbody></table></div>';
            }

            document.getElementById('progressContent').innerHTML = html;
        } else {
            throw new Error(result.message || 'Failed to load progress');
        }
    } catch (error) {
        console.error('Error loading progress:', error);
        document.getElementById('progressContent').innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> Failed to load progress details: ${error.message}
            </div>
        `;
    }
}

// Remove enrollment
async function removeEnrollment(enrollmentId, learnerName) {
    if (!confirm(`Remove ${learnerName} from this course?\n\nThis will remove their enrollment and all associated progress data.`)) {
        return;
    }

    try {
        const response = await fetch(`/api/enrollments/${enrollmentId}/delete`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success) {
            // Remove the row from the table
            const row = document.querySelector(`button[onclick*="${enrollmentId}"]`).closest('tr');
            if (row) {
                row.style.transition = 'opacity 0.3s';
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }

            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = `
                <i class="bi bi-check-circle"></i> ${result.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.row'));

            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 300);
            }, 5000);

            // Reload page to update statistics (optional)
            // location.reload();
        } else {
            throw new Error(result.message || 'Failed to remove enrollment');
        }
    } catch (error) {
        console.error('Error removing enrollment:', error);
        alert('Failed to remove enrollment: ' + error.message);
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
