<?php
/**
 * Assessment Instructions View
 * Pre-quiz page shown before starting
 */
$pageTitle = htmlspecialchars($assessment['title']);
?>

<?php ob_start(); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h2 class="mb-0"><?= htmlspecialchars($assessment['title']) ?></h2>
                    <p class="mb-0 mt-2"><?= htmlspecialchars($assessment['course_title'] ?? '') ?></p>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($assessment['description'])): ?>
                        <div class="mb-4">
                            <h5>Description</h5>
                            <p><?= nl2br(htmlspecialchars($assessment['description'])) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($assessment['instructions'])): ?>
                        <div class="mb-4">
                            <h5>Instructions</h5>
                            <div class="alert alert-info">
                                <?= nl2br(htmlspecialchars($assessment['instructions'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <h5>Assessment Details</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-question-circle text-primary"></i>
                            <strong>Questions:</strong> <?= $assessment['questions_count'] ?>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-clock text-primary"></i>
                            <strong>Time Limit:</strong>
                            <?= $assessment['duration_minutes'] ? $assessment['duration_minutes'] . ' minutes' : 'No time limit' ?>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-arrow-repeat text-primary"></i>
                            <strong>Attempts Allowed:</strong> <?= $assessment['max_attempts'] ?>
                            <?php if (isset($attempts_data)): ?>
                                <span class="text-muted">
                                    (You have used <?= $attempts_data['attempts_used'] ?>)
                                </span>
                            <?php endif; ?>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-percent text-primary"></i>
                            <strong>Passing Score:</strong> <?= $assessment['pass_percentage'] ?>%
                        </li>
                    </ul>

                    <?php if (!$can_start): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                            <?= htmlspecialchars($start_message) ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <h6 class="alert-heading">Ready to Start?</h6>
                            <p class="mb-0">
                                When you click "Start Assessment", the timer will begin
                                <?= $assessment['duration_minutes'] ? 'and you will have ' . $assessment['duration_minutes'] . ' minutes to complete it' : '' ?>.
                                Make sure you have a stable internet connection and won't be interrupted.
                            </p>
                        </div>

                        <form method="POST" action="<?= url('/assessments/' . $assessment['id'] . '/start') ?>" id="startAssessmentForm">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-play-circle"></i> Start Assessment
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="/courses/<?= $assessment['course_id'] ?>/assessments" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Assessments
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('startAssessmentForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const response = await fetch(this.action, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(new FormData(this))
    });

    const result = await response.json();

    if (result.success && result.redirect) {
        window.location.href = result.redirect;
    } else {
        alert(result.message || 'Failed to start assessment');
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
