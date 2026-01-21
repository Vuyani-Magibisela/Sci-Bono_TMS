<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Course Overview') ?> - Sci-Bono TMS</title>

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">
</head>
<body>
    <div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
        <!-- Header -->
        <div style="margin-bottom: var(--space-8);">
            <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
                <a href="<?= url('/enrollments/my-courses') ?>" style="color: var(--primary-blue); text-decoration: none;">My Courses</a>
                <span>/</span>
                <span><?= e($course['title']) ?></span>
            </div>

            <h1 class="ds-section-title"><?= e($course['title']) ?></h1>

            <?php if ($course['description']): ?>
                <p class="ds-section-desc"><?= nl2br(e($course['description'])) ?></p>
            <?php endif; ?>

            <div style="display: flex; gap: var(--space-4); margin-top: var(--space-4); font-size: var(--text-sm); color: var(--neutral-600);">
                <span>📅 Enrolled: <?= date('d/m/Y', strtotime($enrollment['enrolled_at'])) ?></span>
                <span class="badge badge-default">
                    Status: <?= ucfirst($enrollment['status']) ?>
                </span>
            </div>
        </div>

        <!-- Progress Overview -->
        <div class="card card-content" style="margin-bottom: var(--space-8);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
                <h2 class="card-title">Your Progress</h2>
                <span class="stat-value"><?= number_format($progressData['statistics']['completion_percentage'], 1) ?>%</span>
            </div>
            <div class="progress-bar" style="height: var(--space-2); margin-bottom: var(--space-4);">
                <div class="progress-fill" style="width: <?= $progressData['statistics']['completion_percentage'] ?>%;"></div>
            </div>
            <div class="ds-stat-grid">
                <div class="stat-card" style="padding: var(--space-4); text-align: left;">
                    <span class="stat-value" style="font-size: var(--text-2xl);"><?= (int)$progressData['statistics']['completed_lessons'] ?></span>
                    <span class="stat-label">Lessons Completed</span>
                </div>
                <div class="stat-card" style="padding: var(--space-4); text-align: left;">
                    <span class="stat-value" style="font-size: var(--text-2xl);"><?= (int)$progressData['statistics']['total_lessons'] ?></span>
                    <span class="stat-label">Total Lessons</span>
                </div>
                <div class="stat-card" style="padding: var(--space-4); text-align: left;">
                    <span class="stat-value" style="font-size: var(--text-2xl);">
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
                <div style="text-align: center; margin-top: var(--space-8);">
                    <p style="font-size: var(--text-lg); color: var(--neutral-700); margin-bottom: var(--space-4);">Ready to continue?</p>
                    <a href="<?= url("/learn/lesson/{$progressData['next_lesson']['id']}") ?>" class="btn btn-primary btn-lg">
                        Continue Learning →
                    </a>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin-top: var(--space-8);">
                    <p class="ds-section-desc" style="color: var(--secondary-green); margin-bottom: var(--space-4);">🎉 Congratulations! You've completed all lessons!</p>
                    <a href="<?= url("/progress/report/{$enrollment['id']}") ?>" class="btn btn-primary">
                        View Completion Report
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Course Content - Modules and Lessons -->
        <div style="margin-bottom: var(--space-8);">
            <h2 class="ds-section-title" style="margin-bottom: var(--space-6);">Course Content</h2>

            <?php if (empty($modules)): ?>
                <div class="card card-content">
                    <p style="text-align: center; color: var(--neutral-600);">No modules available yet.</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                    <?php foreach ($completionReport['modules'] as $moduleReport): ?>
                        <?php
                            $moduleData = null;
                            foreach ($modules as $m) {
                                if ($m['id'] === $moduleReport['id']) {
                                    $moduleData = $m;
                                    break;
                                }
                            }
                        ?>
                        <div class="card card-content">
                            <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="this.nextElementSibling.classList.toggle('hidden')">
                                <div style="flex-grow: 1;">
                                    <h3 class="card-title"><?= e($moduleReport['title']) ?></h3>
                                    <?php if ($moduleData && $moduleData['description']): ?>
                                        <p class="card-desc"><?= e($moduleData['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div style="text-align: right;">
                                    <div class="progress-ring" style="width: 50px; height: 50px;">
                                        <svg class="progress-ring-svg" width="50" height="50">
                                            <circle class="progress-ring-bg" stroke-width="4" fill="transparent" r="23" cx="25" cy="25"/>
                                            <circle class="progress-ring-fill" stroke-width="4" fill="transparent" r="23" cx="25" cy="25"
                                                stroke-dasharray="<?= 2 * M_PI * 23 ?>"
                                                stroke-dashoffset="<?= (2 * M_PI * 23) - (2 * M_PI * 23 * ($moduleReport['completion_percentage'] / 100)) ?>">
                                            </circle>
                                        </svg>
                                        <span class="progress-ring-value" style="font-size: var(--text-xs); color: var(--neutral-800);"><?= number_format($moduleReport['completion_percentage'], 0) ?>%</span>
                                    </div>
                                    <p style="font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-1);"><?= $moduleReport['completed_lessons'] ?> / <?= $moduleReport['total_lessons'] ?> lessons</p>
                                </div>
                            </div>
                            <div class="hidden" style="padding-top: var(--space-4);">
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--space-4);">
                                    <?php foreach ($moduleReport['lessons'] as $lessonProg): ?>
                                        <div class="card card-content <?= $lessonProg['completed'] ? 'card-dark' : '' ?>" style="padding: var(--space-4);">
                                            <div style="display: flex; align-items: center; margin-bottom: var(--space-2);">
                                                <span style="font-size: var(--text-lg); margin-right: var(--space-2); color: <?= $lessonProg['completed'] ? 'var(--secondary-green)' : 'var(--neutral-400)' ?>;">
                                                    <?= $lessonProg['completed'] ? '✓' : '○' ?>
                                                </span>
                                                <h4 style="font-size: var(--text-base); font-weight: var(--font-semibold); color: <?= $lessonProg['completed'] ? 'var(--white)' : 'var(--neutral-800)' ?>;"><?= e($lessonProg['lesson_title']) ?></h4>
                                            </div>
                                            <div style="display: flex; gap: var(--space-3); font-size: var(--text-sm); color: <?= $lessonProg['completed'] ? 'var(--neutral-400)' : 'var(--neutral-500)' ?>; margin-bottom: var(--space-3);">
                                                <?php if ($lessonProg['lesson_duration']): ?>
                                                    <span>⏱ <?= (int)$lessonProg['lesson_duration'] ?> min</span>
                                                <?php endif; ?>
                                                <span>📝 <?= ucfirst($lessonProg['lesson_type']) ?></span>
                                            </div>
                                            <?php if ($lessonProg['completed'] && $lessonProg['completed_at']): ?>
                                                <div style="font-size: var(--text-xs); color: <?= $lessonProg['completed'] ? 'var(--neutral-500)' : 'var(--neutral-600)' ?>; margin-bottom: var(--space-3);">
                                                    Completed: <?= date('d/m/Y', strtotime($lessonProg['completed_at'])) ?>
                                                </div>
                                            <?php endif; ?>
                                            <a href="<?= url("/learn/lesson/{$lessonProg['lesson_id']}") ?>" class="btn btn-sm <?= $lessonProg['completed'] ? 'btn-primary' : 'btn-secondary' ?>" style="width: 100%;">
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
            <div style="margin-bottom: var(--space-8);">
                <h2 class="ds-section-title" style="margin-bottom: var(--space-6);">📚 Course Resources</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-4);">
                    <?php foreach ($courseResources as $resource): ?>
                        <div class="card card-content" style="display: flex; align-items: center; gap: var(--space-4); padding: var(--space-4);">
                            <span style="font-size: var(--text-2xl);">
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
                            <div style="flex-grow: 1;">
                                <h4 style="font-size: var(--text-base); font-weight: var(--font-semibold); margin-bottom: var(--space-1);"><?= e($resource['title']) ?></h4>
                                <?php if ($resource['description']): ?>
                                    <p style="font-size: var(--text-sm); color: var(--neutral-600);"><?= e($resource['description']) ?></p>
                                <?php endif; ?>
                                <span class="badge badge-default" style="margin-top: var(--space-1);"><?= ucfirst($resource['type']) ?></span>
                            </div>
                            <a href="<?= url("/resources/{$resource['id']}/download") ?>" class="btn btn-sm btn-secondary">Download</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
            <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-secondary">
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
    <script>
        // Toggle accordion for modules
        document.addEventListener('DOMContentLoaded', function() {
            const moduleHeaders = document.querySelectorAll('.card-content div[onclick]');
            moduleHeaders.forEach(header => {
                header.nextElementSibling.classList.add('hidden'); // Initially hide all content
            });
        });
    </script>
</body>
</html>
