<?php
/**
 * Course Roster - View enrolled learners
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Breadcrumb -->
    <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-4);">
        <a href="<?= url('/courses') ?>" style="color: var(--primary-blue); text-decoration: none;">Courses</a>
        <span> / </span>
        <a href="<?= url('/courses/' . $course['id']) ?>" style="color: var(--primary-blue); text-decoration: none;"><?= e($course['title']) ?></a>
        <span> / </span>
        <span>Roster</span>
    </div>

    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6);">
        <div>
            <h1 class="ds-section-title" style="margin-bottom: var(--space-2);"><?= e($course['title']) ?> - Roster</h1>
            <p class="card-desc">Manage enrolled learners and track progress</p>
        </div>
        <a href="<?= url('/enrollments/bulk-enroll/' . $course['id']) ?>" class="btn btn-primary">
            👥 Bulk Enroll
        </a>
    </div>

    <!-- CSV Errors (if any) -->
    <?php
    $session = \App\Core\Application::getInstance()->getSession();
    if ($session->has('csv_errors')):
        $errors = $session->get('csv_errors');
        $session->remove('csv_errors');
    ?>
        <div class="card card-content" style="margin-bottom: var(--space-6); background: #fff3cd; border-left: 4px solid #ffc107;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-3);">
                <h5 style="margin: 0; color: #856404;">⚠️ CSV Import Errors</h5>
                <button onclick="this.closest('.card').remove()" style="background: none; border: none; font-size: var(--text-xl); cursor: pointer; color: #856404;">×</button>
            </div>
            <p style="margin-bottom: var(--space-3); color: #856404; font-size: var(--text-sm);">
                The following rows had errors and were not processed:
            </p>
            <div style="max-height: 200px; overflow-y: auto; background: white; padding: var(--space-3); border-radius: var(--radius-sm);">
                <ul style="margin: 0; padding-left: var(--space-5); color: #856404; font-size: var(--text-sm);">
                    <?php foreach ($errors as $error): ?>
                        <li style="margin-bottom: var(--space-1);"><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        <!-- Total Enrolled -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Total Enrolled</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['total_enrollments'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--primary-blue);">
                    👥
                </div>
            </div>
        </div>

        <!-- Active -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Active</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['active_count'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--info-blue);">
                    ✅
                </div>
            </div>
        </div>

        <!-- Completed -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Completed</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['completed_count'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--success-green);">
                    🏆
                </div>
            </div>
        </div>

        <!-- Avg. Progress -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Avg. Progress</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= number_format($statistics['average_progress'] ?? 0, 0) ?>%</h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--warning-orange);">
                    📊
                </div>
            </div>
        </div>
    </div>

    <!-- Enrolled Learners Table -->
    <div class="card card-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6); padding-bottom: var(--space-4); border-bottom: 1px solid var(--neutral-200);">
            <h5 class="card-title" style="margin: 0;">Enrolled Learners</h5>
            <div style="position: relative; width: 300px;">
                <input type="text" class="form-input" id="searchInput" placeholder="🔍 Search learners..." style="padding-left: var(--space-3);">
            </div>
        </div>

        <?php if (empty($enrollments)): ?>
            <div style="text-align: center; padding: var(--space-12); color: var(--neutral-600);">
                <div style="font-size: var(--text-6xl); margin-bottom: var(--space-4);">📭</div>
                <p class="card-desc">No learners enrolled yet.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;" id="rosterTable">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--neutral-200);">
                            <th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Learner</th>
                            <th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Email</th>
                            <th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Status</th>
                            <th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Progress</th>
                            <th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Enrolled Date</th>
                            <th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Last Accessed</th>
                            <th style="padding: var(--space-3); text-align: right; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enrollments as $enrollment): ?>
                            <tr style="border-bottom: 1px solid var(--neutral-200); transition: background-color 0.2s;">
                                <td style="padding: var(--space-3);">
                                    <div style="display: flex; align-items: center; gap: var(--space-2);">
                                        <?php if (!empty($enrollment['profile_photo'])): ?>
                                            <img src="<?= e($enrollment['profile_photo']) ?>"
                                                 style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <?php else: ?>
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--neutral-200); display: flex; align-items: center; justify-content: center; color: var(--neutral-600);">
                                                👤
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div style="font-weight: var(--font-semibold);">
                                                <?= e($enrollment['first_name'] . ' ' . $enrollment['last_name']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: var(--space-3); color: var(--neutral-600); font-size: var(--text-sm);">
                                    <?= e($enrollment['email']) ?>
                                </td>
                                <td style="padding: var(--space-3);">
                                    <span class="badge badge-<?= getEnrollmentStatusBadge($enrollment['status']) ?>">
                                        <?= e(ucfirst($enrollment['status'])) ?>
                                    </span>
                                </td>
                                <td style="padding: var(--space-3);">
                                    <div style="width: 120px;">
                                        <div style="height: 8px; background: var(--neutral-200); border-radius: var(--radius-full); overflow: hidden; margin-bottom: var(--space-1);">
                                            <div style="height: 100%; width: <?= $enrollment['progress_percentage'] ?>%; background: linear-gradient(90deg, var(--primary-blue), var(--secondary-cyan)); border-radius: var(--radius-full); transition: width 0.3s;"></div>
                                        </div>
                                        <small style="color: var(--neutral-600); font-size: var(--text-xs);">
                                            <?= number_format($enrollment['progress_percentage'], 0) ?>%
                                        </small>
                                    </div>
                                </td>
                                <td style="padding: var(--space-3); color: var(--neutral-600); font-size: var(--text-sm);">
                                    <?= date('M d, Y', strtotime($enrollment['enrolled_at'])) ?>
                                </td>
                                <td style="padding: var(--space-3); color: var(--neutral-600); font-size: var(--text-sm);">
                                    <?php if (!empty($enrollment['last_accessed_at'])): ?>
                                        <?= date('M d, Y', strtotime($enrollment['last_accessed_at'])) ?>
                                    <?php else: ?>
                                        <span style="color: var(--neutral-400);">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: var(--space-3); text-align: right;">
                                    <div style="display: inline-flex; gap: var(--space-2);">
                                        <a href="<?= url('/users/' . $enrollment['user_id']) ?>"
                                           class="btn btn-secondary"
                                           style="padding: var(--space-2) var(--space-3); font-size: var(--text-sm);"
                                           title="View Profile">
                                            👁️
                                        </a>
                                        <button type="button"
                                                class="btn btn-secondary"
                                                style="padding: var(--space-2) var(--space-3); font-size: var(--text-sm);"
                                                onclick="viewProgress(<?= $enrollment['id'] ?>)"
                                                title="View Progress">
                                            📊
                                        </button>
                                        <?php if ($enrollment['status'] === 'active'): ?>
                                            <button type="button"
                                                    class="btn btn-danger"
                                                    style="padding: var(--space-2) var(--space-3); font-size: var(--text-sm);"
                                                    onclick="removeEnrollment(<?= $enrollment['id'] ?>, '<?= e($enrollment['first_name'] . ' ' . $enrollment['last_name']) ?>')"
                                                    title="Remove">
                                                🗑️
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

<!-- Progress Modal -->
<div id="progressModal" class="modal-overlay" style="display: none;">
    <div class="modal-dialog">
        <div class="card card-content" style="max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6); padding-bottom: var(--space-4); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin: 0;">Learner Progress</h5>
                <button type="button" class="btn btn-secondary" onclick="closeProgressModal()" style="padding: var(--space-2);">✕</button>
            </div>
            <div id="progressContent">
                <div style="text-align: center; padding: var(--space-8);">
                    <div style="font-size: var(--text-4xl); margin-bottom: var(--space-2);">⏳</div>
                    <p class="card-desc">Loading...</p>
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

// Table row hover effect
document.querySelectorAll('#rosterTable tbody tr').forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.backgroundColor = 'var(--neutral-50)';
    });
    row.addEventListener('mouseleave', function() {
        this.style.backgroundColor = 'transparent';
    });
});

// Show progress modal
function showProgressModal() {
    document.getElementById('progressModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

// Close progress modal
function closeProgressModal() {
    document.getElementById('progressModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal on overlay click
document.getElementById('progressModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeProgressModal();
    }
});

// View progress
async function viewProgress(enrollmentId) {
    showProgressModal();

    // Show loading state
    document.getElementById('progressContent').innerHTML = `
        <div style="text-align: center; padding: var(--space-8);">
            <div style="font-size: var(--text-4xl); margin-bottom: var(--space-2);">⏳</div>
            <p class="card-desc">Loading progress details...</p>
        </div>
    `;

    try {
        const response = await fetch(`<?= url('/api/enrollments/') ?>${enrollmentId}/progress`);
        const result = await response.json();

        if (result.success) {
            const data = result.data;

            // Build progress details HTML
            let html = `
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="card card-content" style="background: var(--neutral-50);">
                        <div style="text-align: center;">
                            <h6 class="card-desc" style="margin-bottom: var(--space-2);">Overall Progress</h6>
                            <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;">${data.progress_percentage}%</h3>
                        </div>
                    </div>
                    <div class="card card-content" style="background: var(--neutral-50);">
                        <div style="text-align: center;">
                            <h6 class="card-desc" style="margin-bottom: var(--space-2);">Time Spent</h6>
                            <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;">${data.total_time_hours}h</h3>
                        </div>
                    </div>
                    <div class="card card-content" style="background: var(--neutral-50);">
                        <div style="text-align: center;">
                            <h6 class="card-desc" style="margin-bottom: var(--space-2);">Last Activity</h6>
                            <p style="margin: 0; font-size: var(--text-base);">${data.last_activity ? new Date(data.last_activity).toLocaleDateString() : 'Never'}</p>
                        </div>
                    </div>
                </div>

                <h6 class="card-title" style="margin-bottom: var(--space-4);">Module Progress</h6>
                <div style="margin-bottom: var(--space-6);">
            `;

            if (data.module_progress && data.module_progress.length > 0) {
                data.module_progress.forEach(module => {
                    const percentage = module.total_lessons > 0
                        ? Math.round((module.completed_lessons / module.total_lessons) * 100)
                        : 0;

                    html += `
                        <div style="margin-bottom: var(--space-4);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                                <span style="font-weight: var(--font-medium);">${module.module_title}</span>
                                <span class="card-desc">${module.completed_lessons}/${module.total_lessons} lessons</span>
                            </div>
                            <div style="height: 8px; background: var(--neutral-200); border-radius: var(--radius-full); overflow: hidden;">
                                <div style="height: 100%; width: ${percentage}%; background: linear-gradient(90deg, var(--primary-blue), var(--secondary-cyan)); border-radius: var(--radius-full); transition: width 0.3s;"></div>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += '<p class="card-desc">No progress recorded yet.</p>';
            }

            html += '</div>';

            // Assessment scores
            if (data.assessments && data.assessments.length > 0) {
                html += '<h6 class="card-title" style="margin-bottom: var(--space-4);">Assessment Scores</h6>';
                html += '<div style="overflow-x: auto;"><table style="width: 100%; border-collapse: collapse;">';
                html += '<thead><tr style="border-bottom: 2px solid var(--neutral-200);">';
                html += '<th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Assessment</th>';
                html += '<th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Score</th>';
                html += '<th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Status</th>';
                html += '<th style="padding: var(--space-3); text-align: left; font-weight: var(--font-semibold); color: var(--neutral-700); font-size: var(--text-sm);">Submitted</th>';
                html += '</tr></thead><tbody>';

                data.assessments.forEach(assessment => {
                    const statusBadge = assessment.status === 'graded' ? 'success' :
                                       assessment.status === 'submitted' ? 'warning' : 'default';
                    const scoreDisplay = assessment.score !== null
                        ? `${assessment.score}/${assessment.max_score} (${assessment.percentage}%)`
                        : '-';
                    const submittedDate = assessment.submitted_at
                        ? new Date(assessment.submitted_at).toLocaleDateString()
                        : '-';

                    html += `
                        <tr style="border-bottom: 1px solid var(--neutral-200);">
                            <td style="padding: var(--space-3);">${assessment.title}</td>
                            <td style="padding: var(--space-3);">${scoreDisplay}</td>
                            <td style="padding: var(--space-3);"><span class="badge badge-${statusBadge}">${assessment.status || 'Not Started'}</span></td>
                            <td style="padding: var(--space-3);">${submittedDate}</td>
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
            <div style="padding: var(--space-4); background: #fee; border: 1px solid #fcc; border-radius: var(--radius-md); color: #c33;">
                <strong>⚠️ Error</strong><br>
                Failed to load progress details: ${error.message}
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
        const response = await fetch(`<?= url('/api/enrollments/') ?>${enrollmentId}/delete`, {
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
            alertDiv.style.cssText = 'padding: var(--space-4); background: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: var(--radius-md); margin-bottom: var(--space-4);';
            alertDiv.innerHTML = `✅ ${result.message}`;
            document.querySelector('.ds-container').insertBefore(alertDiv, document.querySelector('.ds-container').firstChild);

            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 300);
            }, 5000);
        } else {
            throw new Error(result.message || 'Failed to remove enrollment');
        }
    } catch (error) {
        console.error('Error removing enrollment:', error);
        alert('Failed to remove enrollment: ' + error.message);
    }
}
</script>

<style>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    backdrop-filter: blur(4px);
}

.modal-dialog {
    animation: modalFadeIn 0.3s ease-out;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.btn-danger {
    background: var(--danger-red);
    color: white;
    border: none;
    padding: var(--space-2) var(--space-4);
    border-radius: var(--radius-md);
    cursor: pointer;
    font-weight: var(--font-medium);
    transition: all 0.2s;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-1px);
}
</style>

<?php
// Helper function for status badges
function getEnrollmentStatusBadge($status) {
    $badges = [
        'active' => 'primary',
        'completed' => 'success',
        'dropped' => 'default',
        'suspended' => 'warning'
    ];
    return $badges[$status] ?? 'default';
}
?>
