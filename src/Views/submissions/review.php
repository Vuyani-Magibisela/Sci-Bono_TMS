<?php
/**
 * Submission Review View
 * Shows results and answers after submission
 */
$pageTitle = 'Assessment Results';
$showCorrect = !empty($assessment['show_correct_answers']);
?>

<?php ob_start(); ?>

<div class="container py-4">
    <!-- Results Header -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <h2><?= htmlspecialchars($assessment['title']) ?></h2>
            <p class="text-muted"><?= htmlspecialchars($assessment['course_title'] ?? '') ?></p>

            <?php if ($submission['status'] === 'graded' || $submission['status'] === 'returned'): ?>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-8">
                        <div class="score-display p-4 bg-light rounded">
                            <h1 class="display-3 mb-0">
                                <?= number_format($submission['percentage'], 1) ?>%
                            </h1>
                            <p class="lead">
                                <?= $submission['score_earned'] ?> / <?= $submission['total_points'] ?> points
                            </p>
                            <?php if ($submission['passed']): ?>
                                <span class="badge bg-success fs-5">PASSED</span>
                            <?php else: ?>
                                <span class="badge bg-danger fs-5">NOT PASSED</span>
                            <?php endif; ?>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted">
                                Submitted: <?= date('F j, Y g:i A', strtotime($submission['submitted_at'])) ?>
                            </small>
                            <?php if (!empty($submission['time_spent_seconds'])): ?>
                                <br>
                                <small class="text-muted">
                                    Time Taken: <?= gmdate('H:i:s', $submission['time_spent_seconds']) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-4">
                    <i class="bi bi-clock-history"></i>
                    Your submission has been received and is being graded.
                    You will be notified when your results are available.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Question-by-Question Review -->
    <?php if ($submission['status'] === 'graded' || $submission['status'] === 'returned'): ?>
        <h4 class="mb-3">Detailed Review</h4>

        <?php foreach ($answers as $index => $answer): ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Question <?= $index + 1 ?></h6>
                    <div>
                        <?php if ($answer['is_correct']): ?>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Correct
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle"></i> Incorrect
                            </span>
                        <?php endif; ?>
                        <span class="badge bg-secondary ms-2">
                            <?= $answer['points_earned'] ?> / <?= $answer['question_points'] ?> pts
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Question Text -->
                    <div class="mb-3">
                        <strong>Question:</strong>
                        <div><?= $answer['question_text'] ?></div>
                    </div>

                    <!-- Student Answer -->
                    <div class="mb-3">
                        <strong>Your Answer:</strong>
                        <div class="p-2 bg-light rounded">
                            <?php
                            switch ($answer['question_type']):
                                case 'multiple_choice':
                                case 'multiple_select':
                                case 'true_false':
                                    $selectedIds = json_decode($answer['selected_option_ids'] ?? '[]', true);
                                    foreach ($answer['options'] as $option):
                                        if (in_array($option['id'], $selectedIds)):
                                            ?>
                                            <div>
                                                <?= htmlspecialchars($option['option_text']) ?>
                                                <?php if ($showCorrect && $option['is_correct']): ?>
                                                    <i class="bi bi-check-circle text-success"></i>
                                                <?php endif; ?>
                                            </div>
                                            <?php
                                        endif;
                                    endforeach;
                                    break;

                                case 'short_answer':
                                case 'essay':
                                case 'fill_blank':
                                    echo htmlspecialchars($answer['answer_text'] ?? 'No answer provided');
                                    break;

                                case 'file_upload':
                                    if (!empty($answer['uploaded_file_path'])):
                                        ?>
                                        <a href="/<?= htmlspecialchars($answer['uploaded_file_path']) ?>" target="_blank">
                                            <i class="bi bi-file-earmark"></i> View Uploaded File
                                        </a>
                                        <?php
                                    else:
                                        echo 'No file uploaded';
                                    endif;
                                    break;

                                case 'matching':
                                    $pairs = json_decode($answer['matching_pairs'] ?? '{}', true);
                                    if (!empty($pairs)):
                                        foreach ($pairs as $leftId => $rightId):
                                            $leftOption = null;
                                            $rightOption = null;
                                            foreach ($answer['options'] as $opt) {
                                                if ($opt['id'] == $leftId) $leftOption = $opt;
                                                if ($opt['id'] == $rightId) $rightOption = $opt;
                                            }
                                            if ($leftOption && $rightOption):
                                                ?>
                                                <div>
                                                    <?= htmlspecialchars($leftOption['option_text']) ?>
                                                    →
                                                    <?= htmlspecialchars($rightOption['option_text']) ?>
                                                </div>
                                                <?php
                                            endif;
                                        endforeach;
                                    endif;
                                    break;
                            endswitch;
                            ?>
                        </div>
                    </div>

                    <!-- Correct Answer (if shown) -->
                    <?php if ($showCorrect && !$answer['is_correct']): ?>
                        <div class="mb-3">
                            <strong class="text-success">Correct Answer:</strong>
                            <div class="p-2 bg-success bg-opacity-10 rounded">
                                <?php
                                foreach ($answer['options'] as $option):
                                    if ($option['is_correct']):
                                        echo '<div>' . htmlspecialchars($option['option_text']) . '</div>';
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Explanation -->
                    <?php if (!empty($answer['explanation'])): ?>
                        <div class="alert alert-info mb-0">
                            <strong>Explanation:</strong>
                            <div><?= $answer['explanation'] ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Instructor Feedback -->
                    <?php if (!empty($answer['instructor_feedback'])): ?>
                        <div class="alert alert-warning mb-0">
                            <strong>Instructor Feedback:</strong>
                            <div><?= htmlspecialchars($answer['instructor_feedback']) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="/dashboard" class="btn btn-primary">Return to Dashboard</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
