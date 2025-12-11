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

        // Bank modal filters
        document.getElementById('applyBankFilters')?.addEventListener('click', () => {
            this.loadBankQuestions();
        });

        document.getElementById('clearBankFilters')?.addEventListener('click', () => {
            document.getElementById('bankFilterType').value = '';
            document.getElementById('bankFilterCategory').value = '';
            document.getElementById('bankFilterDifficulty').value = '';
            document.getElementById('bankFilterSearch').value = '';
            this.loadBankQuestions();
        });

        document.getElementById('selectAllBank')?.addEventListener('click', () => {
            document.querySelectorAll('.bank-question-checkbox').forEach(cb => {
                cb.checked = true;
            });
            this.updateSelectedCount();
        });

        document.getElementById('deselectAllBank')?.addEventListener('click', () => {
            document.querySelectorAll('.bank-question-checkbox').forEach(cb => {
                cb.checked = false;
            });
            this.updateSelectedCount();
        });

        // Load bank questions when modal opens
        const importModal = document.getElementById('importBankModal');
        if (importModal) {
            importModal.addEventListener('shown.bs.modal', () => {
                this.loadBankQuestions();
            });
        }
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
        try {
            const response = await fetch(`/questions/${questionId}/edit`);
            const result = await response.json();

            if (result.success) {
                const question = result.question;
                this.showQuestionEditor(questionId, question.type);
                this.populateQuestionForm(question);
            } else {
                alert('Failed to load question: ' + (result.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Load question error:', error);
            alert('Failed to load question');
        }
    }

    populateQuestionForm(question) {
        // Populate basic fields
        const form = document.getElementById('questionForm');
        if (!form) return;

        form.querySelector('[name="question_text"]').value = question.question_text || '';
        form.querySelector('[name="points"]').value = question.points || 1;
        if (form.querySelector('[name="explanation"]')) {
            form.querySelector('[name="explanation"]').value = question.explanation || '';
        }

        // Parse settings
        let settings = {};
        try {
            settings = question.settings ? JSON.parse(question.settings) : {};
        } catch (e) {
            settings = {};
        }

        // Populate type-specific fields
        switch (question.type) {
            case 'multiple_choice':
            case 'multiple_select':
                this.populateOptionsFields(question.options, question.type);
                break;

            case 'true_false':
                if (form.querySelector('[name="correct_answer"]')) {
                    form.querySelector('[name="correct_answer"]').value = settings.correct_answer || 'true';
                }
                break;

            case 'short_answer':
                if (form.querySelector('[name="accepted_answers"]')) {
                    form.querySelector('[name="accepted_answers"]').value =
                        (settings.accepted_answers || []).join(', ');
                }
                if (form.querySelector('[name="case_sensitive"]')) {
                    form.querySelector('[name="case_sensitive"]').checked = settings.case_sensitive || false;
                }
                break;

            case 'essay':
                if (form.querySelector('[name="min_words"]')) {
                    form.querySelector('[name="min_words"]').value = settings.min_words || 0;
                }
                if (form.querySelector('[name="max_words"]')) {
                    form.querySelector('[name="max_words"]').value = settings.max_words || 0;
                }
                break;

            case 'file_upload':
                if (form.querySelector('[name="allowed_types"]')) {
                    form.querySelector('[name="allowed_types"]').value =
                        (settings.allowed_types || ['pdf', 'doc', 'docx']).join(', ');
                }
                if (form.querySelector('[name="max_size"]')) {
                    form.querySelector('[name="max_size"]').value = settings.max_size || 10;
                }
                break;

            case 'matching':
                this.populateMatchingFields(question.options);
                break;

            case 'fill_blank':
                this.populateBlanksFields(settings.blanks || []);
                break;
        }
    }

    populateOptionsFields(options, type) {
        const container = document.getElementById('optionsContainer');
        if (!container) return;

        // Clear existing options
        container.innerHTML = '';

        options.forEach((option, index) => {
            this.addOption(option.option_text, option.is_correct, index);
        });
    }

    populateMatchingFields(options) {
        const leftContainer = document.getElementById('leftItemsContainer');
        const rightContainer = document.getElementById('rightItemsContainer');
        if (!leftContainer || !rightContainer) return;

        leftContainer.innerHTML = '';
        rightContainer.innerHTML = '';

        const leftItems = options.filter(opt => opt.match_pair === 'left');
        const rightItems = options.filter(opt => opt.match_pair === 'right');

        leftItems.forEach(item => {
            this.addMatchingItem('left', item.option_text);
        });

        rightItems.forEach(item => {
            this.addMatchingItem('right', item.option_text);
        });
    }

    populateBlanksFields(blanks) {
        const container = document.getElementById('blanksContainer');
        if (!container) return;

        container.innerHTML = '';

        blanks.forEach(blank => {
            this.addBlank(blank.accepted_answers.join(', '), blank.case_sensitive);
        });
    }

    async importFromBank() {
        // Get selected question IDs
        const selectedCheckboxes = document.querySelectorAll('.bank-question-checkbox:checked');
        const questionIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));

        if (questionIds.length === 0) {
            alert('Please select at least one question to import');
            return;
        }

        if (!confirm(`Import ${questionIds.length} question(s) to this assessment?`)) {
            return;
        }

        try {
            const response = await fetch(`/assessments/${this.assessmentId}/import-from-bank`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    question_ids: questionIds
                })
            });

            const result = await response.json();

            if (result.success) {
                alert(result.message);
                location.reload();
            } else {
                alert('Error: ' + (result.message || 'Failed to import questions'));
            }
        } catch (error) {
            console.error('Import error:', error);
            alert('Failed to import questions');
        }
    }

    async loadBankQuestions() {
        // Load questions from bank for import modal
        try {
            const filterType = document.getElementById('bankFilterType')?.value || '';
            const filterCategory = document.getElementById('bankFilterCategory')?.value || '';
            const filterDifficulty = document.getElementById('bankFilterDifficulty')?.value || '';
            const filterSearch = document.getElementById('bankFilterSearch')?.value || '';

            const params = new URLSearchParams();
            if (filterType) params.append('type', filterType);
            if (filterCategory) params.append('category', filterCategory);
            if (filterDifficulty) params.append('difficulty', filterDifficulty);
            if (filterSearch) params.append('search', filterSearch);

            const response = await fetch(`/courses/${this.courseId}/question-bank/api?${params}`);
            const result = await response.json();

            if (result.success) {
                this.renderBankQuestions(result.data);
            } else {
                document.getElementById('bankQuestionsList').innerHTML =
                    '<div class="alert alert-warning">Failed to load questions from bank</div>';
            }
        } catch (error) {
            console.error('Load bank questions error:', error);
            document.getElementById('bankQuestionsList').innerHTML =
                '<div class="alert alert-danger">Error loading questions</div>';
        }
    }

    renderBankQuestions(questions) {
        const container = document.getElementById('bankQuestionsList');
        const countEl = document.getElementById('bankQuestionCount');

        if (!questions || questions.length === 0) {
            container.innerHTML = '<div class="text-center py-5 text-muted">No questions found in bank</div>';
            countEl.textContent = '0 questions found';
            return;
        }

        countEl.textContent = `${questions.length} question(s) found`;

        let html = '';
        questions.forEach(question => {
            const typeLabel = this.getTypeLabel(question.type);
            const excerpt = question.question_text.substring(0, 100) + (question.question_text.length > 100 ? '...' : '');

            html += `
                <div class="bank-question-item" data-question-id="${question.id}">
                    <div class="d-flex align-items-start">
                        <div class="form-check me-3">
                            <input class="form-check-input bank-question-checkbox" type="checkbox" value="${question.id}" id="bankQ${question.id}">
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <label class="form-check-label fw-bold" for="bankQ${question.id}" style="cursor: pointer;">
                                    ${excerpt}
                                </label>
                                <span class="badge bg-secondary question-type-badge">${typeLabel}</span>
                            </div>
                            <div class="question-meta">
                                <span class="me-3"><i class="bi bi-star"></i> ${question.points} pts</span>
                                ${question.category ? `<span class="me-3"><i class="bi bi-tag"></i> ${question.category}</span>` : ''}
                                ${question.difficulty ? `<span class="me-3"><i class="bi bi-speedometer"></i> ${question.difficulty}</span>` : ''}
                                <span class="me-3"><i class="bi bi-clock-history"></i> Used ${question.times_used || 0} times</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;

        // Update selected count when checkboxes change
        container.querySelectorAll('.bank-question-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateSelectedCount();
            });
        });

        // Click on item to toggle checkbox
        container.querySelectorAll('.bank-question-item').forEach(item => {
            item.addEventListener('click', (e) => {
                if (e.target.type !== 'checkbox') {
                    const checkbox = item.querySelector('.bank-question-checkbox');
                    checkbox.checked = !checkbox.checked;
                    item.classList.toggle('selected', checkbox.checked);
                    this.updateSelectedCount();
                }
            });
        });
    }

    updateSelectedCount() {
        const selectedCheckboxes = document.querySelectorAll('.bank-question-checkbox:checked');
        const count = selectedCheckboxes.length;
        document.getElementById('selectedCount').textContent = `${count} question(s) selected`;

        // Toggle selected class on items
        document.querySelectorAll('.bank-question-item').forEach(item => {
            const checkbox = item.querySelector('.bank-question-checkbox');
            item.classList.toggle('selected', checkbox.checked);
        });
    }
}

// Initialize
let assessmentBuilder;
document.addEventListener('DOMContentLoaded', () => {
    if (typeof ASSESSMENT_ID !== 'undefined') {
        assessmentBuilder = new AssessmentBuilder();
    }
});
