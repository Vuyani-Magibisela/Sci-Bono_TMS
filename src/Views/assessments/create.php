<?php
/**
 * Create Assessment View
 */
$pageTitle = 'Create Assessment';
$formData = $_SESSION['form_data'] ?? [];
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_data'], $_SESSION['form_errors']);
?>

<?php ob_start(); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create New Assessment</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= url('/courses/' . $course_id . '/assessments') ?>">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                                   id="title" name="title" value="<?= htmlspecialchars($formData['title'] ?? '') ?>" required>
                            <?php if (isset($errors['title'])): ?>
                                <div class="invalid-feedback"><?= $errors['title'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Type -->
                        <div class="mb-3">
                            <label for="type" class="form-label">Type *</label>
                            <select class="form-select <?= isset($errors['type']) ? 'is-invalid' : '' ?>"
                                    id="type" name="type" required>
                                <option value="quiz" <?= ($formData['type'] ?? 'quiz') === 'quiz' ? 'selected' : '' ?>>Quiz</option>
                                <option value="assignment" <?= ($formData['type'] ?? '') === 'assignment' ? 'selected' : '' ?>>Assignment</option>
                                <option value="exam" <?= ($formData['type'] ?? '') === 'exam' ? 'selected' : '' ?>>Exam</option>
                                <option value="survey" <?= ($formData['type'] ?? '') === 'survey' ? 'selected' : '' ?>>Survey</option>
                            </select>
                            <?php if (isset($errors['type'])): ?>
                                <div class="invalid-feedback"><?= $errors['type'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($formData['description'] ?? '') ?></textarea>
                        </div>

                        <!-- Instructions -->
                        <div class="mb-3">
                            <label for="instructions" class="form-label">Instructions</label>
                            <textarea class="form-control" id="instructions" name="instructions" rows="4"><?= htmlspecialchars($formData['instructions'] ?? '') ?></textarea>
                            <small class="text-muted">Instructions shown to students before starting the assessment</small>
                        </div>

                        <hr>

                        <h5 class="mb-3">Settings</h5>

                        <div class="row">
                            <!-- Duration -->
                            <div class="col-md-6 mb-3">
                                <label for="duration_minutes" class="form-label">Time Limit (minutes)</label>
                                <input type="number" class="form-control" id="duration_minutes" name="duration_minutes"
                                       value="<?= htmlspecialchars($formData['duration_minutes'] ?? '') ?>" min="1">
                                <small class="text-muted">Leave empty for no time limit</small>
                            </div>

                            <!-- Max Attempts -->
                            <div class="col-md-6 mb-3">
                                <label for="max_attempts" class="form-label">Maximum Attempts *</label>
                                <input type="number" class="form-control" id="max_attempts" name="max_attempts"
                                       value="<?= htmlspecialchars($formData['max_attempts'] ?? '1') ?>" min="1" required>
                            </div>
                        </div>

                        <!-- Pass Percentage -->
                        <div class="mb-3">
                            <label for="pass_percentage" class="form-label">Pass Percentage *</label>
                            <input type="number" class="form-control" id="pass_percentage" name="pass_percentage"
                                   value="<?= htmlspecialchars($formData['pass_percentage'] ?? '50') ?>"
                                   min="0" max="100" step="0.01" required>
                        </div>

                        <!-- Availability Dates -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="available_from" class="form-label">Available From</label>
                                <input type="datetime-local" class="form-control" id="available_from" name="available_from"
                                       value="<?= htmlspecialchars($formData['available_from'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="available_until" class="form-label">Available Until</label>
                                <input type="datetime-local" class="form-control" id="available_until" name="available_until"
                                       value="<?= htmlspecialchars($formData['available_until'] ?? '') ?>">
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3">Display Options</h5>

                        <!-- Checkboxes -->
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="shuffle_questions" name="shuffle_questions"
                                   <?= !empty($formData['shuffle_questions']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="shuffle_questions">
                                Shuffle questions for each student
                            </label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="shuffle_options" name="shuffle_options"
                                   <?= !empty($formData['shuffle_options']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="shuffle_options">
                                Shuffle answer options
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="show_correct_answers" name="show_correct_answers"
                                   <?= !empty($formData['show_correct_answers']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="show_correct_answers">
                                Show correct answers in review
                            </label>
                        </div>

                        <!-- Show Results -->
                        <div class="mb-3">
                            <label for="show_results" class="form-label">Show Results</label>
                            <select class="form-select" id="show_results" name="show_results">
                                <option value="after_submit" <?= ($formData['show_results'] ?? 'after_submit') === 'after_submit' ? 'selected' : '' ?>>
                                    Immediately after submission
                                </option>
                                <option value="after_deadline" <?= ($formData['show_results'] ?? '') === 'after_deadline' ? 'selected' : '' ?>>
                                    After deadline
                                </option>
                                <option value="never" <?= ($formData['show_results'] ?? '') === 'never' ? 'selected' : '' ?>>
                                    Never (instructor only)
                                </option>
                            </select>
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <a href="/courses/<?= $course_id ?>/assessments" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Assessment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
