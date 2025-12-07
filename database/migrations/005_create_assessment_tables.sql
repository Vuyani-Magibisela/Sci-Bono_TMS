-- =====================================================
-- Sprint 5: Assessment System Tables
-- =====================================================

-- Assessments table: quizzes, assignments, exams
CREATE TABLE IF NOT EXISTS assessments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    module_id INT UNSIGNED NULL,
    lesson_id INT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    instructions TEXT,
    type ENUM('quiz', 'assignment', 'exam', 'survey') NOT NULL DEFAULT 'quiz',

    -- Timing settings
    duration_minutes INT UNSIGNED NULL COMMENT 'Time limit in minutes (NULL = no limit)',
    available_from TIMESTAMP NULL,
    available_until TIMESTAMP NULL,

    -- Attempt settings
    max_attempts INT UNSIGNED DEFAULT 1,

    -- Scoring settings
    pass_percentage DECIMAL(5,2) DEFAULT 50.00,
    total_points DECIMAL(8,2) DEFAULT 0.00,

    -- Display settings
    shuffle_questions BOOLEAN DEFAULT FALSE,
    shuffle_answers BOOLEAN DEFAULT FALSE,
    show_results ENUM('immediately', 'after_submit', 'after_due', 'manual', 'never') DEFAULT 'after_submit',
    show_correct_answers BOOLEAN DEFAULT TRUE,
    show_score BOOLEAN DEFAULT TRUE,

    -- Submission settings
    late_submission_allowed BOOLEAN DEFAULT FALSE,
    late_penalty_percent DECIMAL(5,2) DEFAULT 0.00,
    require_all_questions BOOLEAN DEFAULT TRUE,

    -- Status
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',

    -- Audit fields
    created_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE SET NULL,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_course_id (course_id),
    INDEX idx_module_id (module_id),
    INDEX idx_lesson_id (lesson_id),
    INDEX idx_type (type),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Questions table: individual questions within assessments
CREATE TABLE IF NOT EXISTS questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_id INT UNSIGNED NOT NULL,

    -- Question content
    question_text LONGTEXT NOT NULL,
    question_image VARCHAR(500) NULL,
    explanation TEXT NULL COMMENT 'Shown after answer or on review',

    -- Question type
    type ENUM(
        'multiple_choice',
        'multiple_select',
        'true_false',
        'short_answer',
        'essay',
        'file_upload',
        'matching',
        'fill_blank'
    ) NOT NULL,

    -- Scoring
    points DECIMAL(6,2) DEFAULT 1.00,

    -- Settings (JSON for type-specific configuration)
    settings JSON NULL COMMENT 'Type-specific settings like case_sensitive, partial_credit, etc.',

    -- Ordering
    order_index INT UNSIGNED DEFAULT 0,
    is_required BOOLEAN DEFAULT TRUE,

    -- Audit
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,

    INDEX idx_assessment_order (assessment_id, order_index),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Question options: answer choices for MCQ, matching pairs, etc.
CREATE TABLE IF NOT EXISTS question_options (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id INT UNSIGNED NOT NULL,

    -- Option content
    option_text TEXT NOT NULL,
    option_image VARCHAR(500) NULL,

    -- For multiple choice/select
    is_correct BOOLEAN DEFAULT FALSE,

    -- For matching questions
    match_pair VARCHAR(255) NULL COMMENT 'Left or Right side identifier',
    match_position INT UNSIGNED NULL,

    -- Feedback
    feedback TEXT NULL COMMENT 'Shown when this option is selected',

    -- Ordering
    order_index INT UNSIGNED DEFAULT 0,

    -- Audit
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,

    INDEX idx_question_id (question_id),
    INDEX idx_order (question_id, order_index)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Assessment submissions: student attempts
CREATE TABLE IF NOT EXISTS assessment_submissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    enrollment_id INT UNSIGNED NOT NULL,

    -- Attempt tracking
    attempt_number INT UNSIGNED DEFAULT 1,

    -- Status
    status ENUM('not_started', 'in_progress', 'submitted', 'graded', 'returned') DEFAULT 'in_progress',

    -- Timing
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    submitted_at TIMESTAMP NULL,
    time_spent_seconds INT UNSIGNED DEFAULT 0,
    is_late BOOLEAN DEFAULT FALSE,

    -- Grading
    graded_at TIMESTAMP NULL,
    graded_by INT UNSIGNED NULL,
    score DECIMAL(8,2) NULL COMMENT 'Total points earned',
    max_score DECIMAL(8,2) NULL COMMENT 'Total points possible',
    percentage DECIMAL(5,2) NULL,
    passed BOOLEAN NULL,

    -- Feedback
    instructor_feedback TEXT NULL,

    -- Questions answered/required tracking
    questions_answered INT UNSIGNED DEFAULT 0,
    questions_required INT UNSIGNED DEFAULT 0,

    -- Audit
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (graded_by) REFERENCES users(id) ON DELETE SET NULL,

    UNIQUE KEY unique_user_assessment_attempt (user_id, assessment_id, attempt_number),
    INDEX idx_user_assessment (user_id, assessment_id),
    INDEX idx_assessment_id (assessment_id),
    INDEX idx_enrollment_id (enrollment_id),
    INDEX idx_status (status),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Question answers: individual question responses
CREATE TABLE IF NOT EXISTS question_answers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    submission_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,

    -- Answer data (different types use different fields)
    answer_text LONGTEXT NULL COMMENT 'For text-based answers',
    selected_option_ids JSON NULL COMMENT 'Array of option IDs for MCQ/MSQ',
    matching_pairs JSON NULL COMMENT 'For matching questions: {"option_id": "matched_id"}',
    uploaded_file_path VARCHAR(500) NULL,
    uploaded_file_name VARCHAR(255) NULL,
    uploaded_file_size INT UNSIGNED NULL,

    -- Auto-grading results
    is_correct BOOLEAN NULL COMMENT 'NULL for manual grading types',
    points_earned DECIMAL(6,2) NULL,
    points_possible DECIMAL(6,2) NULL,

    -- Manual grading
    instructor_feedback TEXT NULL,
    manually_graded BOOLEAN DEFAULT FALSE,

    -- Timestamps
    answered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    graded_at TIMESTAMP NULL,

    FOREIGN KEY (submission_id) REFERENCES assessment_submissions(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,

    UNIQUE KEY unique_submission_question (submission_id, question_id),
    INDEX idx_submission_id (submission_id),
    INDEX idx_question_id (question_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Question bank: reusable questions across assessments
CREATE TABLE IF NOT EXISTS question_bank (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,

    -- Question content
    question_text LONGTEXT NOT NULL,
    question_image VARCHAR(500) NULL,
    explanation TEXT NULL,

    -- Question type
    type ENUM(
        'multiple_choice',
        'multiple_select',
        'true_false',
        'short_answer',
        'essay',
        'file_upload',
        'matching',
        'fill_blank'
    ) NOT NULL,

    -- Default points
    default_points DECIMAL(6,2) DEFAULT 1.00,

    -- Settings
    settings JSON NULL,

    -- Categorization
    category VARCHAR(100) NULL,
    tags JSON NULL,
    difficulty ENUM('easy', 'medium', 'hard') NULL,

    -- Usage tracking
    times_used INT UNSIGNED DEFAULT 0,

    -- Audit
    created_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_course_id (course_id),
    INDEX idx_type (type),
    INDEX idx_category (category),
    INDEX idx_difficulty (difficulty)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Question bank options: answer choices for banked questions
CREATE TABLE IF NOT EXISTS question_bank_options (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_bank_id INT UNSIGNED NOT NULL,

    option_text TEXT NOT NULL,
    option_image VARCHAR(500) NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    match_pair VARCHAR(255) NULL,
    match_position INT UNSIGNED NULL,
    feedback TEXT NULL,
    order_index INT UNSIGNED DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (question_bank_id) REFERENCES question_bank(id) ON DELETE CASCADE,

    INDEX idx_question_bank_id (question_bank_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Performance indexes (created after all tables exist)
-- CREATE INDEX idx_assessments_course_status ON assessments(course_id, status);
-- CREATE INDEX idx_submissions_user_status ON assessment_submissions(user_id, status);
