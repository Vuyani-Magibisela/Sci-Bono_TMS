<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Course Overview') ?> - Sci-Bono TMS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/learn.css') ?>">
</head>
<body>
    <div class="container overview-container">
        <!-- Header -->
        <div class="overview-header">
            <div class="breadcrumb">
                <a href="<?= url('/enrollments/my-courses') ?>">My Courses</a>
                <span>/</span>
                <span><?= e($course['title']) ?></span>
            </div>

            <h1 class="course-title"><?= e($course['title']) ?></h1>

            <?php if ($course['description']): ?>
                <p class="course-description"><?= nl2br(e($course['description'])) ?></p>
            <?php endif; ?>

            <div class="course-meta">
                <span class="meta-item">📅 Enrolled: <?= date('d/m/Y', strtotime($enrollment['enrolled_at'])) ?></span>
                <span class="meta-item status-<?= $enrollment['status'] ?>">
                    Status: <?= ucfirst($enrollment['status']) ?>
                </span>
            </div>
        </div>

        <!-- Progress Overview -->
        <div class="progress-overview">
            <div class="progress-card">
                <div class="progress-header">
                    <h2>Your Progress</h2>
                    <span class="progress-percentage"><?= number_format($progressData['statistics']['completion_percentage'], 1) ?>%</span>
                </div>
                <div class="progress-bar large">
                    <div class="progress-fill" style="width: <?= $progressData['statistics']['completion_percentage'] ?>%"></div>
                </div>
                <div class="progress-stats">
                    <div class="stat-item">
                        <span class="stat-value"><?= (int)$progressData['statistics']['completed_lessons'] ?></span>
                        <span class="stat-label">Lessons Completed</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?= (int)$progressData['statistics']['total_lessons'] ?></span>
                        <span class="stat-label">Total Lessons</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">
                            <?php
                                $hours = floor($progressData['statistics']['total_time_spent'] / 3600);
                                $minutes = floor(($progressData['statistics']['total_time_spent'] % 3600) / 60);
                                echo $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                            ?>
                        </span>
                        <span class="stat-label">Time Spent</span>
                    </div>
                </div>

                <?php if ($progressData['next_lesson']): ?>
                    <div class="next-lesson-cta">
                        <p>Ready to continue?</p>
                        <a href="<?= url("/learn/lesson/{$progressData['next_lesson']['id']}") ?>" class="btn btn-primary btn-lg">
                            Continue Learning →
                        </a>
                    </div>
                <?php else: ?>
                    <div class="completion-message">
                        <p class="congratulations">🎉 Congratulations! You've completed all lessons!</p>
                        <a href="<?= url("/progress/report/{$enrollment['id']}") ?>" class="btn btn-accent">
                            View Completion Report
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Course Content - Modules and Lessons -->
        <div class="course-content">
            <h2 class="section-title">Course Content</h2>

            <?php if (empty($modules)): ?>
                <div class="empty-state">
                    <p>No modules available yet.</p>
                </div>
            <?php else: ?>
                <div class="modules-accordion">
                    <?php foreach ($completionReport['modules'] as $moduleReport): ?>
                        <?php
                            // Find the full module data
                            $moduleData = null;
                            foreach ($modules as $m) {
                                if ($m['id'] === $moduleReport['id']) {
                                    $moduleData = $m;
                                    break;
                                }
                            }
                        ?>
                        <div class="module-accordion-item">
                            <div class="module-accordion-header">
                                <div class="module-info">
                                    <h3 class="module-title"><?= e($moduleReport['title']) ?></h3>
                                    <?php if ($moduleData && $moduleData['description']): ?>
                                        <p class="module-description"><?= e($moduleData['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="module-progress">
                                    <div class="progress-circle">
                                        <span><?= number_format($moduleReport['completion_percentage'], 0) ?>%</span>
                                    </div>
                                    <span class="lessons-count">
                                        <?= $moduleReport['completed_lessons'] ?> / <?= $moduleReport['total_lessons'] ?> lessons
                                    </span>
                                </div>
                            </div>
                            <div class="module-accordion-content">
                                <div class="lessons-grid">
                                    <?php foreach ($moduleReport['lessons'] as $lessonProg): ?>
                                        <div class="lesson-card <?= $lessonProg['completed'] ? 'completed' : 'incomplete' ?>">
                                            <div class="lesson-card-header">
                                                <span class="lesson-status-icon">
                                                    <?= $lessonProg['completed'] ? '✓' : '○' ?>
                                                </span>
                                                <h4 class="lesson-card-title"><?= e($lessonProg['lesson_title']) ?></h4>
                                            </div>
                                            <div class="lesson-card-meta">
                                                <?php if ($lessonProg['lesson_duration']): ?>
                                                    <span class="meta-item">⏱ <?= (int)$lessonProg['lesson_duration'] ?> min</span>
                                                <?php endif; ?>
                                                <span class="meta-item">📝 <?= ucfirst($lessonProg['lesson_type']) ?></span>
                                            </div>
                                            <?php if ($lessonProg['completed'] && $lessonProg['completed_at']): ?>
                                                <div class="lesson-card-footer">
                                                    <small>Completed: <?= date('d/m/Y', strtotime($lessonProg['completed_at'])) ?></small>
                                                </div>
                                            <?php endif; ?>
                                            <a href="<?= url("/learn/lesson/{$lessonProg['lesson_id']}") ?>" class="lesson-card-link">
                                                <?= $lessonProg['completed'] ? 'Review Lesson' : 'Start Lesson' ?>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Course Resources -->
        <?php if (!empty($courseResources)): ?>
            <div class="course-resources">
                <h2 class="section-title">📚 Course Resources</h2>
                <div class="resources-grid">
                    <?php foreach ($courseResources as $resource): ?>
                        <div class="resource-card">
                            <span class="resource-icon">
                                <?php
                                    $ext = strtolower(pathinfo($resource['file_path'], PATHINFO_EXTENSION));
                                    echo match($ext) {
                                        'pdf' => '📕',
                                        'doc', 'docx' => '📘',
                                        'ppt', 'pptx' => '📙',
                                        'xls', 'xlsx' => '📗',
                                        default => '📄'
                                    };
                                ?>
                            </span>
                            <div class="resource-info">
                                <h4><?= e($resource['title']) ?></h4>
                                <?php if ($resource['description']): ?>
                                    <p><?= e($resource['description']) ?></p>
                                <?php endif; ?>
                                <span class="resource-type"><?= ucfirst($resource['type']) ?></span>
                            </div>
                            <a href="<?= url("/resources/{$resource['id']}/download") ?>" class="btn btn-sm btn-outline">Download</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="overview-actions">
            <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-outline">
                ← Back to My Courses
            </a>
            <?php if ($progressData['next_lesson']): ?>
                <a href="<?= url("/learn/lesson/{$progressData['next_lesson']['id']}") ?>" class="btn btn-primary">
                    Continue Learning →
                </a>
            <?php endif; ?>
            <a href="<?= url("/progress/report/{$enrollment['id']}") ?>" class="btn btn-secondary">
                View Progress Report
            </a>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="<?= asset('js/learn.js') ?>"></script>
</body>
</html>
