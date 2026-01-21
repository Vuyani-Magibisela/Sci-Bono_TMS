<?php
/**
 * Submission Review View
 * Shows results and answers after submission
 */
$pageTitle = 'Assessment Results';
$showCorrect = !empty($assessment['show_correct_answers']);
?>

<?php ob_start(); ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Results Header -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <div style="text-align: center;">
            <h2 class="ds-section-title"><?= htmlspecialchars($assessment['title']) ?></h2>
            <p class="ds-section-desc"><?= htmlspecialchars($assessment['course_title'] ?? '') ?></p>

            <?php if ($submission['status'] === 'graded' || $submission['status'] === 'returned'): ?>
                <div style="margin-top: var(--space-6);">
                    <div class="card card-content" style="padding: var(--space-6); background-color: var(--neutral-50);">
                        <h1 style="font-size: var(--text-5xl); font-weight: var(--font-extrabold); margin-bottom: var(--space-2);">
                            <?= number_format($submission['percentage'], 1) ?>%
                        </h1>
                        <p style="font-size: var(--text-lg); margin-bottom: var(--space-3);">
                            <?= $submission['score_earned'] ?> / <?= $submission['total_points'] ?> points
                        </p>
                        <?php if ($submission['passed']): ?>
                            <span class="badge badge-success" style="font-size: var(--text-xl);">PASSED</span>
                        <?php else: ?>
                            <span class="badge badge-error" style="font-size: var(--text-xl);">NOT PASSED</span>
                        <?php endif; ?>
                    </div>

                    <div style="margin-top: var(--space-4);">
                        <small class="card-desc">
                            Submitted: <?= date('F j, Y g:i A', strtotime($submission['submitted_at'])) ?>
                        </small>
                        <?php if (!empty($submission['time_spent_seconds'])): ?>
                            <br>
                            <small class="card-desc">
                                Time Taken: <?= gmdate('H:i:s', $submission['time_spent_seconds']) ?>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card card-content" style="background-color: var(--neutral-100); border-left: 4px solid var(--primary-blue); margin-top: var(--space-6);">
                    <p class="card-desc">
                        ℹ️ Your submission has been received and is being graded.
                        You will be notified when your results are available.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Question-by-Question Review -->
    <?php if ($submission['status'] === 'graded' || $submission['status'] === 'returned'): ?>
        <h4 class="ds-section-title" style="margin-bottom: var(--space-6);">Detailed Review</h4>

        <?php foreach ($answers as $index => $answer): ?>
            <div class="card card-content" style="margin-bottom: var(--space-4);">
                <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: var(--space-3); margin-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                    <h6 class="card-title">Question <?= $index + 1 ?></h6>
                    <div>
                        <?php if ($answer['is_correct']): ?>
                            <span class="badge badge-success">
                                ✅ Correct
                            </span>
                        <?php else: ?>
                            <span class="badge badge-error">
                                ❌ Incorrect
                            </span>
                        <?php endif; ?>
                        <span class="badge badge-default" style="margin-left: var(--space-2);">
                            <?= $answer['points_earned'] ?> / <?= $answer['question_points'] ?> pts
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Question Text -->
                    <div style="margin-bottom: var(--space-4);">
                        <strong>Question:</strong>
                        <p class="card-desc"><?= $answer['question_text'] ?></p>
                    </div>

                    <!-- Student Answer -->
                    <div style="margin-bottom: var(--space-4);">
                        <strong>Your Answer:</strong>
                        <div class="card card-content" style="background-color: var(--neutral-50); padding: var(--space-3); margin-top: var(--space-2);">
                            <?php
                            switch ($answer['question_type']):
                                case 'multiple_choice':
                                case 'multiple_select':
                                case 'true_false':
                                    $selectedIds = json_decode($answer['selected_option_ids'] ?? '[]', true);
                                    foreach ($answer['options'] as $option):
                                        if (in_array($option['id'], $selectedIds)):
                                            ?>
                                            <div class="card-desc">
                                                <?= htmlspecialchars($option['option_text']) ?>
                                                <?php if ($showCorrect && $option['is_correct']): ?>
                                                    ✅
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
                                        <a href="/<?= htmlspecialchars($answer['uploaded_file_path']) ?>" target="_blank" style="color: var(--primary-blue); text-decoration: none;">
                                            📄 View Uploaded File
                                        </a>
                                        <?php
                                    else:
                                        echo '<span class="card-desc">No file uploaded</span>';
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
                                                <div class="card-desc">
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
                        <div style="margin-bottom: var(--space-4);">
                            <strong class="card-desc" style="color: var(--secondary-green);">Correct Answer:</strong>
                            <div class="card card-content" style="background-color: var(--neutral-50); padding: var(--space-3); margin-top: var(--space-2);">
                                <?php
                                foreach ($answer['options'] as $option):
                                    if ($option['is_correct']):
                                        echo '<div class="card-desc">' . htmlspecialchars($option['option_text']) . '</div>';
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Explanation -->
                    <?php if (!empty($answer['explanation'])): ?>
                        <div class="card card-content" style="background-color: var(--neutral-100); border-left: 4px solid var(--primary-blue); margin-bottom: var(--space-4);">
                            <strong class="card-desc">Explanation:</strong>
                            <p class="card-desc"><?= $answer['explanation'] ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Instructor Feedback -->
                    <?php if (!empty($answer['instructor_feedback'])): ?>
                        <div class="card card-content" style="background-color: var(--secondary-warm); color: var(--neutral-900); border-left: 4px solid var(--secondary-warm);">
                            <strong class="card-desc">Instructor Feedback:</strong>
                            <p class="card-desc"><?= htmlspecialchars($answer['instructor_feedback']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div style="text-align: center; margin-top: var(--space-8);">
        <a href="/dashboard" class="btn btn-primary">Return to Dashboard</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
