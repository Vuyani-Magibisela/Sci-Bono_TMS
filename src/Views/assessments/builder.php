<?php
/**
 * Assessment Builder View
 * Question management interface
 */
$pageTitle = 'Assessment Builder - ' . htmlspecialchars($assessment['title']);
?>

<?php ob_start(); ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><?= htmlspecialchars($assessment['title']) ?></h2>
            <p class="text-muted mb-0">
                Status: <span class="badge bg-<?= $assessment['status'] === 'published' ? 'success' : ($assessment['status'] === 'draft' ? 'warning' : 'secondary') ?>">
                    <?= ucfirst($assessment['status']) ?>
                </span>
            </p>
        </div>
        <div class="col-md-6 text-end">
            <a href="/assessments/<?= $assessment['id'] ?>/edit" class="btn btn-outline-secondary">
                <i class="bi bi-gear"></i> Settings
            </a>
            <?php if ($assessment['status'] === 'draft'): ?>
                <button type="button" class="btn btn-success" id="publishBtn">
                    <i class="bi bi-check-circle"></i> Publish
                </button>
            <?php endif; ?>
            <a href="/courses/<?= $assessment['course_id'] ?>/assessments" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Question List -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Questions (<?= count($questions) ?>)</h5>
                    <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="bi bi-plus"></i> Add
                    </button>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($questions)): ?>
                        <div class="p-3 text-center text-muted">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mb-0">No questions yet</p>
                            <small>Click "Add" to create a question</small>
                        </div>
                    <?php else: ?>
                        <div id="questionList" class="list-group list-group-flush">
                            <?php foreach ($questions as $index => $question): ?>
                                <div class="list-group-item question-item" data-question-id="<?= $question['id'] ?>">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-1">
                                                <i class="bi bi-grip-vertical text-muted me-2" style="cursor: move;"></i>
                                                <strong><?= $index + 1 ?>.</strong>
                                                <span class="badge bg-info ms-2 small">
                                                    <?= ucfirst(str_replace('_', ' ', $question['type'])) ?>
                                                </span>
                                            </div>
                                            <div class="small text-truncate">
                                                <?= htmlspecialchars(substr(strip_tags($question['question_text']), 0, 60)) ?>
                                            </div>
                                            <small class="text-muted"><?= $question['points'] ?> point(s)</small>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary btn-sm edit-question"
                                                    data-question-id="<?= $question['id'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm delete-question"
                                                    data-question-id="<?= $question['id'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <button type="button" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#importFromBankModal">
                        <i class="bi bi-box-arrow-in-down"></i> Import from Question Bank
                    </button>
                </div>
            </div>

            <!-- Assessment Summary -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6>Summary</h6>
                    <div class="d-flex justify-content-between">
                        <span>Total Questions:</span>
                        <strong><?= count($questions) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total Points:</span>
                        <strong id="totalPoints"><?= array_sum(array_column($questions, 'points')) ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Question Editor -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Question Editor</h5>
                </div>
                <div class="card-body" id="questionEditor">
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-pencil-square fs-1"></i>
                        <p>Select a question from the list or add a new question to start editing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Select question type:</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="multiple_choice">
                        <i class="bi bi-ui-radios"></i> Multiple Choice
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="multiple_select">
                        <i class="bi bi-ui-checks"></i> Multiple Select
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="true_false">
                        <i class="bi bi-toggle-on"></i> True/False
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="short_answer">
                        <i class="bi bi-input-cursor-text"></i> Short Answer
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="essay">
                        <i class="bi bi-file-text"></i> Essay
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="file_upload">
                        <i class="bi bi-file-earmark-arrow-up"></i> File Upload
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="matching">
                        <i class="bi bi-arrows-expand"></i> Matching
                    </button>
                    <button type="button" class="btn btn-outline-primary text-start add-question-type" data-type="fill_blank">
                        <i class="bi bi-dash-square"></i> Fill in the Blank
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import from Bank Modal -->
<div class="modal fade" id="importFromBankModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import from Question Bank</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="questionBankList">
                    <div class="text-center py-4">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="importSelectedBtn">Import Selected</button>
            </div>
        </div>
    </div>
</div>

<script>
// Store assessment ID for JavaScript
const ASSESSMENT_ID = <?= $assessment['id'] ?>;
const COURSE_ID = <?= $assessment['course_id'] ?>;
</script>

<?php
$content = ob_get_clean();
$additionalScripts = '<script src="/assets/js/assessment-builder.js"></script>';
require __DIR__ . '/../layouts/main.php';
?>
