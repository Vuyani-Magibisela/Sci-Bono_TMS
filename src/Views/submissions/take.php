<?php
/**
 * Quiz Taking View
 * Main interface for students to take assessments
 */
$pageTitle = 'Take Assessment - ' . htmlspecialchars($submission['assessment_title']);
$hasTimeLimit = !empty($time_data['has_time_limit']);
?>

<?php ob_start(); ?>

<div style="background-color: var(--neutral-50);">
    <!-- Timer Bar (if timed) -->
    <?php if ($hasTimeLimit): ?>
        <div style="background-color: var(--primary-navy); color: var(--white); padding: var(--space-3) var(--space-6); position: sticky; top: 0; z-index: 50; box-shadow: var(--shadow-soft);">
            <div class="ds-container" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="font-weight: var(--font-semibold);">Time Remaining:</span>
                    <span id="timerDisplay" style="font-size: var(--text-lg); margin-left: var(--space-2);">--:--</span>
                </div>
                <button type="button" class="btn btn-sm btn-primary" onclick="confirmSubmit()">
                    Submit Assessment
                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
        <div style="display: grid; grid-template-columns: 1fr 3fr; gap: var(--space-8);">
            <!-- Question Navigation Sidebar -->
            <div style="position: sticky; top: var(--space-20);">
                <div class="card card-content" style="margin-bottom: var(--space-4);">
                    <h6 class="card-title" style="margin-bottom: var(--space-4);">Question Navigator</h6>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(40px, 1fr)); gap: var(--space-2);">
                        <?php foreach ($questions as $index => $question): ?>
                            <button type="button"
                                    class="btn btn-sm btn-secondary question-nav-btn"
                                    data-question-index="<?= $index ?>"
                                    data-question-id="<?= $question['id'] ?>">
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top: var(--space-4); font-size: var(--text-xs); color: var(--neutral-600);">
                        <span class="badge badge-success" style="margin-right: var(--space-1);"></span> Answered
                        <span class="badge badge-warning" style="margin-left: var(--space-2); margin-right: var(--space-1);"></span> Current
                        <span class="badge badge-default" style="margin-left: var(--space-2); margin-right: var(--space-1);"></span> Not Answered
                    </div>
                </div>

                <!-- Progress Summary -->
                <div class="card card-content">
                    <h6 class="card-title">Progress</h6>
                    <div class="progress-bar" style="height: var(--space-4); margin-bottom: var(--space-2);">
                        <div class="progress-fill" id="progressBar" role="progressbar" style="width: 0%">
                            <span id="progressText" style="color: var(--white); font-size: var(--text-sm); font-weight: var(--font-semibold); text-align: center; width: 100%; display: block;">0 / <?= count($questions) ?></span>
                        </div>
                    </div>
                    <small style="color: var(--neutral-600);" id="autoSaveStatus">
                        ✅ Auto-save enabled
                    </small>
                </div>
            </div>

            <!-- Question Display Area -->
            <div>
                <div id="questionContainer">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="card card-content" style="margin-bottom: var(--space-4); display: <?= $index === 0 ? 'block' : 'none' ?>;" data-question-index="<?= $index ?>"
                             data-question-id="<?= $question['id'] ?>"
                             data-question-type="<?= $question['type'] ?>">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4); padding-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                                <h5 class="card-title">Question <?= $index + 1 ?> of <?= count($questions) ?></h5>
                                <span class="badge badge-info"><?= $question['points'] ?> point(s)</span>
                            </div>
                            <div class="card-desc" style="margin-bottom: var(--space-4);">
                                <?= $question['question_text'] ?>
                            </div>

                            <?php if (!empty($question['question_image'])): ?>
                                <div style="margin-bottom: var(--space-4);">
                                    <img src="<?= htmlspecialchars($question['question_image']) ?>"
                                         style="max-width: 100%; height: auto; border-radius: var(--radius-md);" alt="Question image">
                                </div>
                            <?php endif; ?>

                            <!-- Answer Input (type-specific) -->
                            <div class="answer-area">
                                <?php
                                $existingAnswer = null;
                                foreach ($answers as $answer) {
                                    if ($answer['question_id'] == $question['id']) {
                                        $existingAnswer = $answer;
                                        break;
                                    }
                                }

                                switch ($question['type']):
                                    case 'multiple_choice':
                                    case 'true_false':
                                        ?>
                                        <?php foreach ($question['options'] as $option): ?>
                                            <label class="form-checkbox-group" style="margin-bottom: var(--space-2);">
                                                <input class="form-checkbox" type="radio"
                                                       name="question_<?= $question['id'] ?>"
                                                       id="option_<?= $option['id'] ?>"
                                                       value="<?= $option['id'] ?>"
                                                       <?= $existingAnswer && in_array($option['id'], json_decode($existingAnswer['selected_option_ids'] ?? '[]', true)) ? 'checked' : '' ?>>
                                                <span><?= htmlspecialchars($option['option_text']) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                        <?php break;

                                    case 'multiple_select':
                                        ?>
                                        <?php foreach ($question['options'] as $option): ?>
                                            <label class="form-checkbox-group" style="margin-bottom: var(--space-2);">
                                                <input class="form-checkbox" type="checkbox"
                                                       name="question_<?= $question['id'] ?>[]"
                                                       id="option_<?= $option['id'] ?>"
                                                       value="<?= $option['id'] ?>"
                                                       <?= $existingAnswer && in_array($option['id'], json_decode($existingAnswer['selected_option_ids'] ?? '[]', true)) ? 'checked' : '' ?>>
                                                <span><?= htmlspecialchars($option['option_text']) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                        <?php break;

                                    case 'short_answer':
                                    case 'fill_blank':
                                        ?>
                                        <textarea class="form-input form-textarea" name="question_<?= $question['id'] ?>"
                                                  rows="3" placeholder="Enter your answer here..."><?= htmlspecialchars($existingAnswer['answer_text'] ?? '') ?></textarea>
                                        <?php break;

                                    case 'essay':
                                        ?>
                                        <textarea class="form-input form-textarea" name="question_<?= $question['id'] ?>"
                                                  rows="10" placeholder="Write your essay here..."><?= htmlspecialchars($existingAnswer['answer_text'] ?? '') ?></textarea>
                                        <?php break;

                                    case 'file_upload':
                                        ?>
                                        <div class="form-group">
                                            <input type="file" class="form-input" id="file_<?= $question['id'] ?>"
                                                   data-question-id="<?= $question['id'] ?>">
                                            <?php if (!empty($existingAnswer['uploaded_file_path'])): ?>
                                                <div class="card card-content" style="background-color: var(--secondary-green); color: var(--white); margin-top: var(--space-4);">
                                                    ✅ File uploaded: <?= basename($existingAnswer['uploaded_file_path']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php break;

                                    case 'matching':
                                        ?>
                                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                                            <?php
                                            $leftItems = array_filter($question['options'], fn($o) => $o['match_pair'] === 'left');
                                            $rightItems = array_filter($question['options'], fn($o) => $o['match_pair'] === 'right');
                                            ?>
                                            <?php foreach ($leftItems as $left): ?>
                                                <div style="display: flex; flex-direction: column; gap: var(--space-2);">
                                                    <label class="form-label"><?= htmlspecialchars($left['option_text']) ?></label>
                                                    <select class="form-input form-select matching-select"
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
                                            <?php endforeach; ?>
                                        </div>
                                        <?php break;
                                endswitch;
                                ?>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: var(--space-6); padding-top: var(--space-4); border-top: 1px solid var(--neutral-200);">
                                <button type="button" class="btn btn-secondary prev-question"
                                        <?= $index === 0 ? 'disabled' : '' ?>>
                                    ← Previous
                                </button>
                                <?php if ($index < count($questions) - 1): ?>
                                    <button type="button" class="btn btn-primary next-question">
                                        Next →
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-success" onclick="confirmSubmit()">
                                        ✅ Submit Assessment
                                    </button>
                                <?php endif; ?>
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
$additionalScripts = '<script src="' . asset('js/quiz-taker.js') . '"></script>';
$additionalStyles = ''; // quiz-taking.css removed
require __DIR__ . '/../layouts/main.php';
?>
