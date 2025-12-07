<?php
/**
 * Quiz Taking View
 * Main interface for students to take assessments
 */
$pageTitle = 'Take Assessment - ' . htmlspecialchars($submission['assessment_title']);
$hasTimeLimit = !empty($time_data['has_time_limit']);
?>

<?php ob_start(); ?>

<div class="quiz-taking-container">
    <!-- Timer Bar (if timed) -->
    <?php if ($hasTimeLimit): ?>
        <div class="timer-bar bg-primary text-white py-2 px-3 sticky-top shadow" id="timerBar">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-clock"></i>
                    <span class="fw-bold">Time Remaining:</span>
                    <span id="timerDisplay" class="fs-5 ms-2">--:--</span>
                </div>
                <button type="button" class="btn btn-sm btn-light" onclick="confirmSubmit()">
                    Submit Assessment
                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Question Navigation Sidebar -->
            <div class="col-lg-3">
                <div class="card sticky-sidebar">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">Question Navigator</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="question-nav-grid">
                            <?php foreach ($questions as $index => $question): ?>
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary question-nav-btn"
                                        data-question-index="<?= $index ?>"
                                        data-question-id="<?= $question['id'] ?>">
                                    <?= $index + 1 ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="small">
                            <span class="badge bg-success me-1"></span> Answered
                            <span class="badge bg-warning text-dark ms-2 me-1"></span> Current
                            <span class="badge bg-secondary ms-2 me-1"></span> Not Answered
                        </div>
                    </div>
                </div>

                <!-- Progress Summary -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">Progress</h6>
                        <div class="progress mb-2" style="height: 25px;">
                            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 0%">
                                <span id="progressText">0 / <?= count($questions) ?></span>
                            </div>
                        </div>
                        <small class="text-muted" id="autoSaveStatus">
                            <i class="bi bi-check-circle text-success"></i> Auto-save enabled
                        </small>
                    </div>
                </div>
            </div>

            <!-- Question Display Area -->
            <div class="col-lg-9">
                <div id="questionContainer">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-card card mb-4" data-question-index="<?= $index ?>"
                             data-question-id="<?= $question['id'] ?>"
                             data-question-type="<?= $question['type'] ?>"
                             style="display: <?= $index === 0 ? 'block' : 'none' ?>;">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Question <?= $index + 1 ?> of <?= count($questions) ?></h5>
                                    <span class="badge bg-info"><?= $question['points'] ?> point(s)</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Question Text -->
                                <div class="question-text mb-4">
                                    <?= $question['question_text'] ?>
                                </div>

                                <?php if (!empty($question['question_image'])): ?>
                                    <div class="mb-4">
                                        <img src="<?= htmlspecialchars($question['question_image']) ?>"
                                             class="img-fluid rounded" alt="Question image">
                                    </div>
                                <?php endif; ?>

                                <!-- Answer Input (type-specific) -->
                                <div class="answer-area">
                                    <?php
                                    // Get existing answer if any
                                    $existingAnswer = null;
                                    foreach ($answers as $answer) {
                                        if ($answer['question_id'] == $question['id']) {
                                            $existingAnswer = $answer;
                                            break;
                                        }
                                    }

                                    // Render based on question type
                                    switch ($question['type']):
                                        case 'multiple_choice':
                                        case 'true_false':
                                            ?>
                                            <?php foreach ($question['options'] as $option): ?>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio"
                                                           name="question_<?= $question['id'] ?>"
                                                           id="option_<?= $option['id'] ?>"
                                                           value="<?= $option['id'] ?>"
                                                           <?= $existingAnswer && in_array($option['id'], json_decode($existingAnswer['selected_option_ids'] ?? '[]', true)) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="option_<?= $option['id'] ?>">
                                                        <?= htmlspecialchars($option['option_text']) ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php break;

                                        case 'multiple_select':
                                            ?>
                                            <?php foreach ($question['options'] as $option): ?>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="question_<?= $question['id'] ?>[]"
                                                           id="option_<?= $option['id'] ?>"
                                                           value="<?= $option['id'] ?>"
                                                           <?= $existingAnswer && in_array($option['id'], json_decode($existingAnswer['selected_option_ids'] ?? '[]', true)) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="option_<?= $option['id'] ?>">
                                                        <?= htmlspecialchars($option['option_text']) ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php break;

                                        case 'short_answer':
                                        case 'fill_blank':
                                            ?>
                                            <textarea class="form-control" name="question_<?= $question['id'] ?>"
                                                      rows="3" placeholder="Enter your answer here..."><?= htmlspecialchars($existingAnswer['answer_text'] ?? '') ?></textarea>
                                            <?php break;

                                        case 'essay':
                                            ?>
                                            <textarea class="form-control" name="question_<?= $question['id'] ?>"
                                                      rows="10" placeholder="Write your essay here..."><?= htmlspecialchars($existingAnswer['answer_text'] ?? '') ?></textarea>
                                            <?php break;

                                        case 'file_upload':
                                            ?>
                                            <div class="file-upload-area">
                                                <input type="file" class="form-control" id="file_<?= $question['id'] ?>"
                                                       data-question-id="<?= $question['id'] ?>">
                                                <?php if (!empty($existingAnswer['uploaded_file_path'])): ?>
                                                    <div class="alert alert-success mt-2">
                                                        <i class="bi bi-check-circle"></i>
                                                        File uploaded: <?= basename($existingAnswer['uploaded_file_path']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <?php break;

                                        case 'matching':
                                            ?>
                                            <div class="matching-area">
                                                <?php
                                                $leftItems = array_filter($question['options'], fn($o) => $o['match_pair'] === 'left');
                                                $rightItems = array_filter($question['options'], fn($o) => $o['match_pair'] === 'right');
                                                ?>
                                                <?php foreach ($leftItems as $left): ?>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label><?= htmlspecialchars($left['option_text']) ?></label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <select class="form-select matching-select"
                                                                    data-left-id="<?= $left['id'] ?>"
                                                                    name="matching_<?= $question['id'] ?>[<?= $left['id'] ?>]">
                                                                <option value="">-- Select match --</option>
                                                                <?php foreach ($rightItems as $right): ?>
                                                                    <option value="<?= $right['id'] ?>">
                                                                        <?= htmlspecialchars($right['option_text']) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php break;
                                    endswitch;
                                    ?>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary prev-question"
                                            <?= $index === 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-arrow-left"></i> Previous
                                    </button>
                                    <?php if ($index < count($questions) - 1): ?>
                                        <button type="button" class="btn btn-primary next-question">
                                            Next <i class="bi bi-arrow-right"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-success" onclick="confirmSubmit()">
                                            <i class="bi bi-check-circle"></i> Submit Assessment
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Configuration
const SUBMISSION_ID = <?= $submission['id'] ?>;
const TOTAL_QUESTIONS = <?= count($questions) ?>;
const HAS_TIME_LIMIT = <?= $hasTimeLimit ? 'true' : 'false' ?>;
<?php if ($hasTimeLimit): ?>
const TIME_LIMIT_SECONDS = <?= $time_data['time_limit_seconds'] ?>;
const TIME_ELAPSED_SECONDS = <?= $time_data['time_elapsed_seconds'] ?>;
<?php endif; ?>
</script>

<?php
$content = ob_get_clean();
$additionalScripts = '<script src="/assets/js/quiz-taker.js"></script>';
$additionalStyles = '<link rel="stylesheet" href="/assets/css/quiz-taking.css">';
require __DIR__ . '/../layouts/main.php';
?>
