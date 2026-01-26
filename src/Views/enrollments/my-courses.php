<?php
/**
 * My Courses - Learner's enrolled courses dashboard
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-6);">
        <h1 class="ds-section-title" style="margin-bottom: var(--space-2);">My Courses</h1>
        <p class="card-desc">Track your learning progress and access enrolled courses</p>
    </div>

    <!-- Flash Messages -->
    <?php $session = \App\Core\Application::getInstance()->getSession(); ?>
    <?php if ($session->has('success')): ?>
        <div style="padding: var(--space-4); background: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: var(--radius-md); margin-bottom: var(--space-4);">
            ✅ <?= e($session->get('success')) ?>
        </div>
        <?php $session->remove('success'); ?>
    <?php endif; ?>
    <?php if ($session->has('error')): ?>
        <div style="padding: var(--space-4); background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: var(--radius-md); margin-bottom: var(--space-4);">
            ⚠️ <?= e($session->get('error')) ?>
        </div>
        <?php $session->remove('error'); ?>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        <!-- Total Enrollments -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Total Enrollments</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['total_enrollments'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl);">📚</div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">In Progress</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['active_count'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--warning-orange);">⏳</div>
            </div>
        </div>

        <!-- Completed -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Completed</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['completed_count'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--success-green);">✅</div>
            </div>
        </div>

        <!-- Certificates Earned -->
        <div class="card card-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p class="card-desc" style="margin-bottom: var(--space-1); font-size: var(--text-sm);">Certificates Earned</p>
                    <h3 style="font-size: var(--text-3xl); font-weight: var(--font-bold); margin: 0;"><?= $statistics['certificates_earned'] ?? 0 ?></h3>
                </div>
                <div style="font-size: var(--text-4xl); color: var(--info-blue);">🏆</div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); border-bottom: 2px solid var(--neutral-200);">
        <button type="button" class="tab-btn active" onclick="switchTab('all')" id="tab-all" style="padding: var(--space-3) var(--space-4); background: none; border: none; border-bottom: 2px solid var(--primary-blue); color: var(--primary-blue); font-weight: var(--font-semibold); cursor: pointer; margin-bottom: -2px;">
            All Courses
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('active')" id="tab-active" style="padding: var(--space-3) var(--space-4); background: none; border: none; border-bottom: 2px solid transparent; color: var(--neutral-600); cursor: pointer; margin-bottom: -2px;">
            In Progress
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('completed')" id="tab-completed" style="padding: var(--space-3) var(--space-4); background: none; border: none; border-bottom: 2px solid transparent; color: var(--neutral-600); cursor: pointer; margin-bottom: -2px;">
            Completed
        </button>
    </div>

    <!-- All Courses Tab -->
    <div id="content-all" class="tab-content">
        <?php if (empty($enrollments)): ?>
            <div class="card card-content" style="text-align: center; padding: var(--space-12);">
                <div style="font-size: var(--text-6xl); margin-bottom: var(--space-4);">📭</div>
                <p class="card-desc" style="margin-bottom: var(--space-4);">You are not enrolled in any courses yet.</p>
                <a href="<?= url('/courses') ?>" class="btn btn-primary">Browse Courses</a>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: var(--space-6);">
                <?php foreach ($enrollments as $enrollment): ?>
                    <div class="card card-content" style="display: flex; flex-direction: column; height: 100%;">
                        <!-- Course Thumbnail -->
                        <?php if (!empty($enrollment['thumbnail'])): ?>
                            <img src="<?= e($enrollment['thumbnail']) ?>" alt="<?= e($enrollment['title']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-md) var(--radius-md) 0 0; margin: calc(var(--space-4) * -1) calc(var(--space-4) * -1) var(--space-4) calc(var(--space-4) * -1);">
                        <?php else: ?>
                            <div style="width: calc(100% + var(--space-8)); height: 200px; background: var(--neutral-100); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md) var(--radius-md) 0 0; margin: calc(var(--space-4) * -1) calc(var(--space-4) * -1) var(--space-4) calc(var(--space-4) * -1);">
                                <span style="font-size: var(--text-6xl);">📚</span>
                            </div>
                        <?php endif; ?>

                        <!-- Status Badge -->
                        <div style="margin-bottom: var(--space-3);">
                            <span class="badge badge-<?= getStatusBadgeClass($enrollment['status']) ?>">
                                <?= e(ucfirst($enrollment['status'])) ?>
                            </span>
                        </div>

                        <!-- Course Info -->
                        <h5 class="card-title" style="margin-bottom: var(--space-2);"><?= e($enrollment['title']) ?></h5>
                        <p class="card-desc" style="margin-bottom: var(--space-3); font-size: var(--text-sm); color: var(--neutral-500);">
                            <?= e($enrollment['code']) ?>
                        </p>

                        <?php if (!empty($enrollment['description'])): ?>
                            <p class="card-desc" style="margin-bottom: var(--space-4); font-size: var(--text-sm);">
                                <?= e(substr($enrollment['description'], 0, 100)) ?><?= strlen($enrollment['description']) > 100 ? '...' : '' ?>
                            </p>
                        <?php endif; ?>

                        <!-- Progress Bar -->
                        <div style="margin-bottom: var(--space-4);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                                <small class="card-desc">Progress</small>
                                <small class="card-desc" style="font-weight: var(--font-semibold);"><?= number_format($enrollment['progress_percentage'], 0) ?>%</small>
                            </div>
                            <div style="height: 8px; background: var(--neutral-200); border-radius: var(--radius-full); overflow: hidden;">
                                <div style="height: 100%; width: <?= $enrollment['progress_percentage'] ?>%; background: linear-gradient(90deg, var(--primary-blue), var(--secondary-cyan)); border-radius: var(--radius-full); transition: width 0.3s;"></div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="margin-top: auto;">
                            <?php if ($enrollment['status'] === 'active'): ?>
                                <a href="<?= url('/learn/course/' . $enrollment['course_id']) ?>" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-2);">
                                    ▶️ <?= $enrollment['progress_percentage'] > 0 ? 'Continue Learning' : 'Start Course' ?>
                                </a>
                                <button type="button" class="btn btn-secondary" style="width: 100%; font-size: var(--text-sm);"
                                        onclick="confirmUnenroll(<?= $enrollment['course_id'] ?>, '<?= e($enrollment['title']) ?>')">
                                    ✖️ Unenroll
                                </button>
                            <?php elseif ($enrollment['status'] === 'completed'): ?>
                                <a href="<?= url('/learn/course/' . $enrollment['course_id']) ?>" class="btn btn-secondary" style="width: 100%; margin-bottom: var(--space-2);">
                                    👁️ Review Course
                                </a>
                                <?php if ($enrollment['certificate_issued']): ?>
                                    <a href="<?= url('/certificates/download/' . $enrollment['id']) ?>" class="btn btn-primary" style="width: 100%;">
                                        📥 Download Certificate
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Footer Info -->
                        <div style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--neutral-200);">
                            <small class="card-desc" style="display: block; font-size: var(--text-xs);">
                                📅 Enrolled: <?= date('M d, Y', strtotime($enrollment['enrolled_at'])) ?>
                            </small>
                            <?php if (!empty($enrollment['last_accessed_at'])): ?>
                                <small class="card-desc" style="display: block; font-size: var(--text-xs); margin-top: var(--space-1);">
                                    🕐 Last accessed: <?= date('M d, Y', strtotime($enrollment['last_accessed_at'])) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Active Courses Tab -->
    <div id="content-active" class="tab-content" style="display: none;">
        <?php
        $activeEnrollments = array_filter($enrollments, fn($e) => $e['status'] === 'active');
        if (empty($activeEnrollments)):
        ?>
            <div class="card card-content" style="text-align: center; padding: var(--space-12);">
                <div style="font-size: var(--text-6xl); margin-bottom: var(--space-4);">📭</div>
                <p class="card-desc">No courses in progress.</p>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: var(--space-6);">
                <?php foreach ($activeEnrollments as $enrollment): ?>
                    <!-- Same card structure as "All Courses" -->
                    <div class="card card-content" style="display: flex; flex-direction: column; height: 100%;">
                        <?php if (!empty($enrollment['thumbnail'])): ?>
                            <img src="<?= e($enrollment['thumbnail']) ?>" alt="<?= e($enrollment['title']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-md) var(--radius-md) 0 0; margin: calc(var(--space-4) * -1) calc(var(--space-4) * -1) var(--space-4) calc(var(--space-4) * -1);">
                        <?php else: ?>
                            <div style="width: calc(100% + var(--space-8)); height: 200px; background: var(--neutral-100); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md) var(--radius-md) 0 0; margin: calc(var(--space-4) * -1) calc(var(--space-4) * -1) var(--space-4) calc(var(--space-4) * -1);">
                                <span style="font-size: var(--text-6xl);">📚</span>
                            </div>
                        <?php endif; ?>
                        <div style="margin-bottom: var(--space-3);">
                            <span class="badge badge-primary">Active</span>
                        </div>
                        <h5 class="card-title" style="margin-bottom: var(--space-2);"><?= e($enrollment['title']) ?></h5>
                        <p class="card-desc" style="margin-bottom: var(--space-3); font-size: var(--text-sm); color: var(--neutral-500);">
                            <?= e($enrollment['code']) ?>
                        </p>
                        <div style="margin-bottom: var(--space-4);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                                <small class="card-desc">Progress</small>
                                <small class="card-desc" style="font-weight: var(--font-semibold);"><?= number_format($enrollment['progress_percentage'], 0) ?>%</small>
                            </div>
                            <div style="height: 8px; background: var(--neutral-200); border-radius: var(--radius-full); overflow: hidden;">
                                <div style="height: 100%; width: <?= $enrollment['progress_percentage'] ?>%; background: linear-gradient(90deg, var(--primary-blue), var(--secondary-cyan)); border-radius: var(--radius-full);"></div>
                            </div>
                        </div>
                        <div style="margin-top: auto;">
                            <a href="<?= url('/learn/course/' . $enrollment['course_id']) ?>" class="btn btn-primary" style="width: 100%;">
                                ▶️ Continue Learning
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Completed Courses Tab -->
    <div id="content-completed" class="tab-content" style="display: none;">
        <?php
        $completedEnrollments = array_filter($enrollments, fn($e) => $e['status'] === 'completed');
        if (empty($completedEnrollments)):
        ?>
            <div class="card card-content" style="text-align: center; padding: var(--space-12);">
                <div style="font-size: var(--text-6xl); margin-bottom: var(--space-4);">📭</div>
                <p class="card-desc">No completed courses yet.</p>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: var(--space-6);">
                <?php foreach ($completedEnrollments as $enrollment): ?>
                    <div class="card card-content" style="display: flex; flex-direction: column; height: 100%;">
                        <?php if (!empty($enrollment['thumbnail'])): ?>
                            <img src="<?= e($enrollment['thumbnail']) ?>" alt="<?= e($enrollment['title']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-md) var(--radius-md) 0 0; margin: calc(var(--space-4) * -1) calc(var(--space-4) * -1) var(--space-4) calc(var(--space-4) * -1);">
                        <?php else: ?>
                            <div style="width: calc(100% + var(--space-8)); height: 200px; background: var(--neutral-100); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md) var(--radius-md) 0 0; margin: calc(var(--space-4) * -1) calc(var(--space-4) * -1) var(--space-4) calc(var(--space-4) * -1);">
                                <span style="font-size: var(--text-6xl);">📚</span>
                            </div>
                        <?php endif; ?>
                        <div style="margin-bottom: var(--space-3);">
                            <span class="badge badge-success">Completed</span>
                        </div>
                        <h5 class="card-title" style="margin-bottom: var(--space-2);"><?= e($enrollment['title']) ?></h5>
                        <p class="card-desc" style="margin-bottom: var(--space-4); font-size: var(--text-sm); color: var(--neutral-500);">
                            <?= e($enrollment['code']) ?>
                        </p>
                        <div style="margin-top: auto;">
                            <a href="<?= url('/learn/course/' . $enrollment['course_id']) ?>" class="btn btn-secondary" style="width: 100%; margin-bottom: var(--space-2);">
                                👁️ Review Course
                            </a>
                            <?php if ($enrollment['certificate_issued']): ?>
                                <a href="<?= url('/certificates/download/' . $enrollment['id']) ?>" class="btn btn-primary" style="width: 100%;">
                                    📥 Download Certificate
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Unenroll Confirmation Modal -->
<div id="unenrollModal" class="modal-overlay" style="display: none;">
    <div class="modal-dialog">
        <div class="card card-content" style="max-width: 500px; width: 90%;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4); padding-bottom: var(--space-4); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin: 0;">Confirm Unenrollment</h5>
                <button type="button" class="btn btn-secondary" onclick="closeUnenrollModal()" style="padding: var(--space-2);">✕</button>
            </div>
            <div style="margin-bottom: var(--space-4);">
                <p style="margin-bottom: var(--space-3);">Are you sure you want to unenroll from <strong id="unenrollCourseName"></strong>?</p>
                <p style="color: var(--warning-orange); padding: var(--space-3); background: #fff3cd; border-radius: var(--radius-sm); font-size: var(--text-sm);">
                    ⚠️ Your progress will be saved, but you will lose access to course materials.
                </p>
            </div>
            <form id="unenrollForm" method="POST" action="<?= url('/enrollments/unenroll') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="course_id" id="unenrollCourseId">
                <div style="display: flex; gap: var(--space-3); justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeUnenrollModal()">Cancel</button>
                    <button type="submit" class="btn btn-danger">Unenroll</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Tab switching
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.borderBottomColor = 'transparent';
        btn.style.color = 'var(--neutral-600)';
    });
    document.getElementById('content-' + tabName).style.display = 'block';
    const activeBtn = document.getElementById('tab-' + tabName);
    activeBtn.style.borderBottomColor = 'var(--primary-blue)';
    activeBtn.style.color = 'var(--primary-blue)';
}

// Unenroll modal
function confirmUnenroll(courseId, courseName) {
    document.getElementById('unenrollCourseId').value = courseId;
    document.getElementById('unenrollCourseName').textContent = courseName;
    document.getElementById('unenrollModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeUnenrollModal() {
    document.getElementById('unenrollModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal on overlay click
document.getElementById('unenrollModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeUnenrollModal();
    }
});

// Tab button hover effects
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('mouseenter', function() {
        if (!this.classList.contains('active')) {
            this.style.color = 'var(--primary-blue)';
        }
    });
    btn.addEventListener('mouseleave', function() {
        if (!this.classList.contains('active')) {
            this.style.color = 'var(--neutral-600)';
        }
    });
});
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
// Helper function for status badge
function getStatusBadgeClass($status) {
    $badges = [
        'active' => 'primary',
        'completed' => 'success',
        'dropped' => 'default',
        'suspended' => 'warning'
    ];
    return $badges[$status] ?? 'default';
}
?>
