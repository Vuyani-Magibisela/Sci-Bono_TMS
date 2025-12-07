/**
 * Quiz Taker JavaScript
 * Handles quiz-taking interface, timer, auto-save, navigation
 */

class QuizTaker {
    constructor() {
        this.submissionId = window.SUBMISSION_ID;
        this.totalQuestions = window.TOTAL_QUESTIONS;
        this.hasTimeLimit = window.HAS_TIME_LIMIT;
        this.currentQuestionIndex = 0;
        this.answers = {};
        this.timer = null;
        this.timeRemaining = 0;
        this.autoSaveInterval = null;

        this.init();
    }

    init() {
        // Initialize timer if needed
        if (this.hasTimeLimit) {
            this.timeRemaining = window.TIME_LIMIT_SECONDS - window.TIME_ELAPSED_SECONDS;
            this.startTimer();
        }

        // Set up event listeners
        this.setupEventListeners();

        // Start auto-save
        this.startAutoSave();

        // Prevent accidental navigation
        this.preventAccidentalExit();

        // Update navigation
        this.updateNavigation();
    }

    setupEventListeners() {
        // Question navigation buttons
        document.querySelectorAll('.question-nav-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.questionIndex);
                this.showQuestion(index);
            });
        });

        // Previous/Next buttons
        document.querySelectorAll('.prev-question').forEach(btn => {
            btn.addEventListener('click', () => this.previousQuestion());
        });

        document.querySelectorAll('.next-question').forEach(btn => {
            btn.addEventListener('click', () => this.nextQuestion());
        });

        // Answer input changes
        document.querySelectorAll('input[type="radio"], input[type="checkbox"], textarea, select').forEach(input => {
            input.addEventListener('change', () => this.captureCurrentAnswer());
        });

        // File upload handling
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', (e) => this.handleFileUpload(e));
        });
    }

    startTimer() {
        this.updateTimerDisplay();

        this.timer = setInterval(() => {
            this.timeRemaining--;
            this.updateTimerDisplay();

            // Warning at 5 minutes
            if (this.timeRemaining === 300) {
                this.showTimeWarning();
            }

            // Time's up
            if (this.timeRemaining <= 0) {
                clearInterval(this.timer);
                this.autoSubmit();
            }
        }, 1000);
    }

    updateTimerDisplay() {
        const hours = Math.floor(this.timeRemaining / 3600);
        const minutes = Math.floor((this.timeRemaining % 3600) / 60);
        const seconds = this.timeRemaining % 60;

        let display = '';
        if (hours > 0) {
            display = `${hours}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        } else {
            display = `${minutes}:${String(seconds).padStart(2, '0')}`;
        }

        const timerDisplay = document.getElementById('timerDisplay');
        if (timerDisplay) {
            timerDisplay.textContent = display;

            // Change color when low
            if (this.timeRemaining <= 300) {
                timerDisplay.classList.add('text-warning');
            }
            if (this.timeRemaining <= 60) {
                timerDisplay.classList.remove('text-warning');
                timerDisplay.classList.add('text-danger');
            }
        }
    }

    showTimeWarning() {
        alert('⏰ Warning: 5 minutes remaining!');
    }

    showQuestion(index) {
        // Save current answer
        this.captureCurrentAnswer();

        // Hide all questions
        document.querySelectorAll('.question-card').forEach(card => {
            card.style.display = 'none';
        });

        // Show target question
        const targetCard = document.querySelector(`.question-card[data-question-index="${index}"]`);
        if (targetCard) {
            targetCard.style.display = 'block';
            this.currentQuestionIndex = index;
            this.updateNavigation();

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    previousQuestion() {
        if (this.currentQuestionIndex > 0) {
            this.showQuestion(this.currentQuestionIndex - 1);
        }
    }

    nextQuestion() {
        if (this.currentQuestionIndex < this.totalQuestions - 1) {
            this.showQuestion(this.currentQuestionIndex + 1);
        }
    }

    updateNavigation() {
        // Update navigation buttons
        document.querySelectorAll('.question-nav-btn').forEach((btn, index) => {
            btn.classList.remove('btn-warning', 'btn-success');
            btn.classList.add('btn-outline-secondary');

            if (index === this.currentQuestionIndex) {
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-warning');
            } else if (this.isQuestionAnswered(index)) {
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-success');
            }
        });

        // Update progress bar
        const answeredCount = Object.keys(this.answers).length;
        const percentage = (answeredCount / this.totalQuestions) * 100;
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');

        if (progressBar) {
            progressBar.style.width = percentage + '%';
        }
        if (progressText) {
            progressText.textContent = `${answeredCount} / ${this.totalQuestions}`;
        }
    }

    isQuestionAnswered(index) {
        const card = document.querySelector(`.question-card[data-question-index="${index}"]`);
        if (!card) return false;

        const questionId = card.dataset.questionId;
        return this.answers.hasOwnProperty(questionId);
    }

    captureCurrentAnswer() {
        const currentCard = document.querySelector(`.question-card[data-question-index="${this.currentQuestionIndex}"]`);
        if (!currentCard) return;

        const questionId = currentCard.dataset.questionId;
        const questionType = currentCard.dataset.questionType;
        const answerData = {};

        switch (questionType) {
            case 'multiple_choice':
            case 'true_false':
                const selectedRadio = currentCard.querySelector('input[type="radio"]:checked');
                if (selectedRadio) {
                    answerData.selected_option_ids = [selectedRadio.value];
                }
                break;

            case 'multiple_select':
                const selectedCheckboxes = currentCard.querySelectorAll('input[type="checkbox"]:checked');
                answerData.selected_option_ids = Array.from(selectedCheckboxes).map(cb => cb.value);
                break;

            case 'short_answer':
            case 'essay':
            case 'fill_blank':
                const textarea = currentCard.querySelector('textarea');
                if (textarea && textarea.value.trim()) {
                    answerData.answer_text = textarea.value;
                }
                break;

            case 'matching':
                const matchingPairs = {};
                currentCard.querySelectorAll('.matching-select').forEach(select => {
                    if (select.value) {
                        matchingPairs[select.dataset.leftId] = select.value;
                    }
                });
                if (Object.keys(matchingPairs).length > 0) {
                    answerData.matching_pairs = matchingPairs;
                }
                break;
        }

        // Only store if there's an answer
        if (Object.keys(answerData).length > 0) {
            this.answers[questionId] = answerData;
        } else {
            delete this.answers[questionId];
        }

        this.updateNavigation();
    }

    startAutoSave() {
        // Auto-save every 30 seconds
        this.autoSaveInterval = setInterval(() => {
            this.autoSave();
        }, 30000);
    }

    async autoSave() {
        const status = document.getElementById('autoSaveStatus');
        if (status) {
            status.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Saving...';
        }

        try {
            const response = await fetch(`/submissions/${this.submissionId}/save`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    answers: this.answers
                })
            });

            const result = await response.json();

            if (status) {
                if (result.success) {
                    status.innerHTML = '<i class="bi bi-check-circle text-success"></i> Auto-saved';
                } else {
                    status.innerHTML = '<i class="bi bi-exclamation-circle text-warning"></i> Save failed';
                }
            }
        } catch (error) {
            console.error('Auto-save failed:', error);
            if (status) {
                status.innerHTML = '<i class="bi bi-exclamation-circle text-danger"></i> Save error';
            }
        }
    }

    async handleFileUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        const questionId = e.target.dataset.questionId;
        const formData = new FormData();
        formData.append('file', file);
        formData.append('question_id', questionId);

        try {
            const response = await fetch(`/submissions/${this.submissionId}/upload-file`, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                // Show success message
                const container = e.target.closest('.file-upload-area');
                const successDiv = document.createElement('div');
                successDiv.className = 'alert alert-success mt-2';
                successDiv.innerHTML = '<i class="bi bi-check-circle"></i> File uploaded successfully';
                container.appendChild(successDiv);

                // Store in answers
                this.answers[questionId] = { uploaded_file_path: result.data.file_path };
                this.updateNavigation();
            } else {
                alert('File upload failed: ' + result.message);
            }
        } catch (error) {
            console.error('File upload error:', error);
            alert('File upload failed');
        }
    }

    preventAccidentalExit() {
        window.addEventListener('beforeunload', (e) => {
            e.preventDefault();
            e.returnValue = '';
            return '';
        });
    }

    async autoSubmit() {
        alert('Time is up! Your assessment will be submitted automatically.');
        await this.submit();
    }

    async submit() {
        // Capture final answer
        this.captureCurrentAnswer();

        // Final auto-save
        await this.autoSave();

        // Clear intervals
        if (this.timer) clearInterval(this.timer);
        if (this.autoSaveInterval) clearInterval(this.autoSaveInterval);

        try {
            const response = await fetch(`/submissions/${this.submissionId}/submit`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            });

            const result = await response.json();

            if (result.success && result.redirect) {
                // Remove beforeunload listener
                window.removeEventListener('beforeunload', this.preventAccidentalExit);
                window.location.href = result.redirect;
            } else {
                alert(result.message || 'Failed to submit assessment');
            }
        } catch (error) {
            console.error('Submission error:', error);
            alert('Failed to submit assessment');
        }
    }
}

// Confirm submission function (called from HTML)
function confirmSubmit() {
    const answeredCount = Object.keys(quizTaker.answers).length;
    const unanswered = quizTaker.totalQuestions - answeredCount;

    let message = 'Are you sure you want to submit your assessment?';
    if (unanswered > 0) {
        message += `\n\nYou have ${unanswered} unanswered question(s).`;
    }

    if (confirm(message)) {
        quizTaker.submit();
    }
}

// Initialize when DOM is ready
let quizTaker;
document.addEventListener('DOMContentLoaded', () => {
    quizTaker = new QuizTaker();
});
