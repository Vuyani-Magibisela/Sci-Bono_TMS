/**
 * Assessment Builder JavaScript
 * Handles question management interface
 */

class AssessmentBuilder {
    constructor() {
        this.assessmentId = window.ASSESSMENT_ID;
        this.courseId = window.COURSE_ID;
        this.currentQuestionId = null;

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeSortable();
    }

    setupEventListeners() {
        // Add question type buttons
        document.querySelectorAll('.add-question-type').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const type = e.target.dataset.type;
                this.showQuestionEditor(null, type);
                bootstrap.Modal.getInstance(document.getElementById('addQuestionModal')).hide();
            });
        });

        // Edit question buttons
        document.querySelectorAll('.edit-question').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const questionId = e.target.closest('.edit-question').dataset.questionId;
                this.loadQuestion(questionId);
            });
        });

        // Delete question buttons
        document.querySelectorAll('.delete-question').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const questionId = e.target.closest('.delete-question').dataset.questionId;
                this.deleteQuestion(questionId);
            });
        });

        // Publish button
        document.getElementById('publishBtn')?.addEventListener('click', () => {
            this.publishAssessment();
        });

        // Import from bank
        document.getElementById('importSelectedBtn')?.addEventListener('click', () => {
            this.importFromBank();
        });
    }

    initializeSortable() {
        const questionList = document.getElementById('questionList');
        if (questionList && typeof Sortable !== 'undefined') {
            Sortable.create(questionList, {
                handle: '.bi-grip-vertical',
                animation: 150,
                onEnd: (evt) => {
                    this.reorderQuestions();
                }
            });
        }
    }

    showQuestionEditor(questionId, type) {
        const editor = document.getElementById('questionEditor');
        this.currentQuestionId = questionId;

        // Generate form based on type
        let formHTML = this.generateQuestionForm(type, questionId);
        editor.innerHTML = formHTML;

        // Setup form submission
        const form = editor.querySelector('form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.saveQuestion(form, type);
            });
        }

        // Type-specific initialization
        this.initializeQuestionTypeFeatures(type);
    }

    generateQuestionForm(type, questionId) {
        const isEdit = questionId !== null;
        const title = isEdit ? 'Edit Question' : 'New Question';

        let html = `
            <h5>${title} - ${this.getTypeLabel(type)}</h5>
            <form id="questionForm">
                <input type="hidden" name="type" value="${type}">

                <div class="mb-3">
                    <label class="form-label">Question Text *</label>
                    <textarea class="form-control" name="question_text" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Points *</label>
                    <input type="number" class="form-control" name="points" value="1" step="0.01" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Explanation (shown after submission)</label>
                    <textarea class="form-control" name="explanation" rows="2"></textarea>
                </div>
        `;

        // Type-specific fields
        switch (type) {
            case 'multiple_choice':
            case 'multiple_select':
                html += this.generateOptionsFields(type);
                break;
            case 'true_false':
                html += this.generateTrueFalseFields();
                break;
            case 'short_answer':
                html += this.generateShortAnswerFields();
                break;
            case 'essay':
                html += this.generateEssayFields();
                break;
            case 'file_upload':
                html += this.generateFileUploadFields();
                break;
            case 'matching':
                html += this.generateMatchingFields();
                break;
            case 'fill_blank':
                html += this.generateFillBlankFields();
                break;
        }

        html += `
                <div class="d-flex gap-2 justify-content-end mt-4">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('questionEditor').innerHTML = '<div class=\\'text-center text-muted py-5\\'><i class=\\'bi bi-pencil-square fs-1\\'></i><p>Select a question from the list or add a new question to start editing</p></div>'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Question</button>
                </div>
            </form>
        `;

        return html;
    }

    generateOptionsFields(type) {
        const inputType = type === 'multiple_choice' ? 'radio' : 'checkbox';
        const label = type === 'multiple_choice' ? 'Answer Options (select one as correct)' : 'Answer Options (select all correct)';

        return `
            <div class="mb-3">
                <label class="form-label">${label} *</label>
                <div id="optionsContainer">
                    ${this.generateOptionRow(0, inputType)}
                    ${this.generateOptionRow(1, inputType)}
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="assessmentBuilder.addOption('${inputType}')">
                    <i class="bi bi-plus"></i> Add Option
                </button>
            </div>
        `;
    }

    generateOptionRow(index, inputType) {
        return `
            <div class="option-row mb-2" data-option-index="${index}">
                <div class="input-group">
                    <div class="input-group-text">
                        <input type="${inputType}" name="correct_option" value="${index}" ${index === 0 ? 'checked' : ''}>
                    </div>
                    <input type="text" class="form-control" name="options[${index}][option_text]" placeholder="Option text" required>
                    <button type="button" class="btn btn-outline-danger" onclick="this.closest('.option-row').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }

    addOption(inputType) {
        const container = document.getElementById('optionsContainer');
        const index = container.querySelectorAll('.option-row').length;
        const row = document.createElement('div');
        row.innerHTML = this.generateOptionRow(index, inputType);
        container.appendChild(row.firstElementChild);
    }

    generateTrueFalseFields() {
        return `
            <div class="mb-3">
                <label class="form-label">Correct Answer *</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="correct_answer" id="true" value="true" checked>
                    <label class="form-check-label" for="true">True</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="correct_answer" id="false" value="false">
                    <label class="form-check-label" for="false">False</label>
                </div>
            </div>
        `;
    }

    generateShortAnswerFields() {
        return `
            <div class="mb-3">
                <label class="form-label">Accepted Answers (one per line) *</label>
                <textarea class="form-control" name="accepted_answers" rows="3" required></textarea>
                <small class="text-muted">Enter all acceptable answers, one per line</small>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="case_sensitive" id="caseSensitive">
                <label class="form-check-label" for="caseSensitive">
                    Case sensitive
                </label>
            </div>
        `;
    }

    generateEssayFields() {
        return `
            <div class="mb-3">
                <label class="form-label">Maximum Words (optional)</label>
                <input type="number" class="form-control" name="max_words" min="1">
                <small class="text-muted">Leave empty for no limit</small>
            </div>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Essay questions require manual grading
            </div>
        `;
    }

    generateFileUploadFields() {
        return `
            <div class="mb-3">
                <label class="form-label">Allowed File Types (comma-separated)</label>
                <input type="text" class="form-control" name="allowed_types" value="pdf,doc,docx">
            </div>
            <div class="mb-3">
                <label class="form-label">Maximum File Size (MB)</label>
                <input type="number" class="form-control" name="max_size_mb" value="10" min="1">
            </div>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> File upload questions require manual grading
            </div>
        `;
    }

    generateMatchingFields() {
        return `
            <div class="mb-3">
                <label class="form-label">Left Items (one per line) *</label>
                <textarea class="form-control" name="left_items" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Right Items (one per line) *</label>
                <textarea class="form-control" name="right_items" rows="4" required></textarea>
                <small class="text-muted">Items will be matched by position (first with first, etc.)</small>
            </div>
        `;
    }

    generateFillBlankFields() {
        return `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Use <code>[blank]</code> markers in your question text where answers should go
            </div>
            <div id="blanksContainer">
                <!-- Will be populated dynamically based on [blank] markers -->
            </div>
        `;
    }

    getTypeLabel(type) {
        const labels = {
            'multiple_choice': 'Multiple Choice',
            'multiple_select': 'Multiple Select',
            'true_false': 'True/False',
            'short_answer': 'Short Answer',
            'essay': 'Essay',
            'file_upload': 'File Upload',
            'matching': 'Matching',
            'fill_blank': 'Fill in the Blank'
        };
        return labels[type] || type;
    }

    initializeQuestionTypeFeatures(type) {
        // Type-specific initialization
        // Add any dynamic features here
    }

    async saveQuestion(form, type) {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData);

        // Parse options for MCQ/MSQ
        if (['multiple_choice', 'multiple_select'].includes(type)) {
            data.options = this.parseOptions(formData, type);
        }

        try {
            const url = this.currentQuestionId
                ? `/questions/${this.currentQuestionId}`
                : `/assessments/${this.assessmentId}/questions`;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                alert('Question saved successfully!');
                location.reload();
            } else {
                alert('Error: ' + (result.message || 'Failed to save question'));
            }
        } catch (error) {
            console.error('Save error:', error);
            alert('Failed to save question');
        }
    }

    parseOptions(formData, type) {
        const options = [];
        const correctValues = type === 'multiple_choice'
            ? [formData.get('correct_option')]
            : formData.getAll('correct_option');

        let index = 0;
        while (formData.has(`options[${index}][option_text]`)) {
            options.push({
                option_text: formData.get(`options[${index}][option_text]`),
                is_correct: correctValues.includes(String(index)) ? 1 : 0
            });
            index++;
        }

        return options;
    }

    async deleteQuestion(questionId) {
        if (!confirm('Are you sure you want to delete this question?')) {
            return;
        }

        try {
            const response = await fetch(`/questions/${questionId}/delete`, {
                method: 'POST'
            });

            const result = await response.json();

            if (result.success) {
                location.reload();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Delete error:', error);
            alert('Failed to delete question');
        }
    }

    async reorderQuestions() {
        const questionIds = Array.from(document.querySelectorAll('.question-item'))
            .map(item => item.dataset.questionId);

        try {
            await fetch('/questions/reorder', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    assessment_id: this.assessmentId,
                    question_order: questionIds
                })
            });
        } catch (error) {
            console.error('Reorder error:', error);
        }
    }

    async publishAssessment() {
        if (!confirm('Are you sure you want to publish this assessment? Students will be able to access it.')) {
            return;
        }

        try {
            const response = await fetch(`/assessments/${this.assessmentId}/publish`, {
                method: 'POST'
            });

            const result = await response.json();

            if (result.success) {
                alert('Assessment published successfully!');
                location.reload();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Publish error:', error);
            alert('Failed to publish assessment');
        }
    }

    async loadQuestion(questionId) {
        // TODO: Implement question loading for editing
        alert('Edit functionality coming soon. For now, you can delete and recreate questions.');
    }

    async importFromBank() {
        // TODO: Implement import from question bank
        alert('Import from question bank functionality coming soon.');
    }
}

// Initialize
let assessmentBuilder;
document.addEventListener('DOMContentLoaded', () => {
    if (typeof ASSESSMENT_ID !== 'undefined') {
        assessmentBuilder = new AssessmentBuilder();
    }
});
