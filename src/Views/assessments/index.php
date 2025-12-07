<?php
/**
 * Assessment List View
 * Shows all assessments for a course
 */
$pageTitle = 'Assessments';
$isTrainer = in_array($user['role'] ?? '', ['Super Admin', 'Admin', 'Trainer']);
?>

<?php ob_start(); ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Assessments</h1>
            <p class="text-muted">Quizzes, exams, and assignments for this course</p>
        </div>
        <div class="col-md-4 text-end">
            <?php if ($isTrainer): ?>
                <a href="/courses/<?= $course_id ?>/assessments/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Assessment
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($assessments)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            <?php if ($isTrainer): ?>
                No assessments created yet. Click "Create Assessment" to add one.
            <?php else: ?>
                No assessments are currently available for this course.
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($assessments as $assessment): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title"><?= htmlspecialchars($assessment['title']) ?></h5>
                                <span class="badge bg-<?= $assessment['type'] === 'quiz' ? 'primary' : ($assessment['type'] === 'exam' ? 'danger' : 'info') ?>">
                                    <?= ucfirst($assessment['type']) ?>
                                </span>
                            </div>

                            <?php if (!empty($assessment['description'])): ?>
                                <p class="card-text text-muted small">
                                    <?= htmlspecialchars(substr($assessment['description'], 0, 100)) ?>
                                    <?= strlen($assessment['description']) > 100 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>

                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-clock"></i>
                                    <?php if ($assessment['duration_minutes']): ?>
                                        <?= $assessment['duration_minutes'] ?> minutes
                                    <?php else: ?>
                                        No time limit
                                    <?php endif; ?>
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-question-circle"></i>
                                    <?= $assessment['questions_count'] ?? 0 ?> questions
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-percent"></i>
                                    Pass: <?= $assessment['pass_percentage'] ?>%
                                </small>
                            </div>

                            <?php if ($isTrainer): ?>
                                <div class="mb-2">
                                    <span class="badge bg-<?= $assessment['status'] === 'published' ? 'success' : ($assessment['status'] === 'draft' ? 'warning' : 'secondary') ?>">
                                        <?= ucfirst($assessment['status']) ?>
                                    </span>
                                    <?php if (!empty($assessment['submissions_count'])): ?>
                                        <small class="text-muted ms-2">
                                            <?= $assessment['submissions_count'] ?> submissions
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <?php if (isset($assessment['user_attempts'])): ?>
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            Attempts: <?= $assessment['user_attempts'] ?> / <?= $assessment['max_attempts'] ?>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>

                            <div class="d-flex gap-2 mt-3">
                                <?php if ($isTrainer): ?>
                                    <a href="/assessments/<?= $assessment['id'] ?>/builder" class="btn btn-sm btn-outline-primary flex-fill">
                                        <i class="bi bi-gear"></i> Manage
                                    </a>
                                    <a href="/assessments/<?= $assessment['id'] ?>/gradebook" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-table"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="/assessments/<?= $assessment['id'] ?>/instructions" class="btn btn-sm btn-primary flex-fill">
                                        <i class="bi bi-play-circle"></i> View Details
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
