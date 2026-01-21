<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Progress Report') ?> - Sci-Bono TMS</title>

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">
    <style>
        .ds-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ds-table th, .ds-table td {
            padding: var(--space-3) var(--space-4);
            text-align: left;
            border-bottom: 1px solid var(--neutral-200);
        }
        .ds-table th {
            font-size: var(--text-sm);
            font-weight: var(--font-semibold);
            color: var(--neutral-600);
            background-color: var(--neutral-50);
        }
        .ds-table tbody tr:hover {
            background-color: var(--neutral-100);
        }
        @media print {
            .report-actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
        <!-- Header -->
        <div class="card card-dark" style="margin-bottom: var(--space-8);">
            <h1 class="card-title">Progress Report</h1>
            <div class="card-desc">
                <p><strong>Course:</strong> <?= e($enrollment['course_title']) ?></p>
                <p><strong>Learner:</strong> <?= e($enrollment['user_name']) ?></p>
                <p><strong>Enrolled:</strong> <?= date('d F Y', strtotime($enrollment['enrolled_at'])) ?></p>
                <p><strong>Report Generated:</strong> <?= date('d F Y H:i') ?></p>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
            <div class="stat-card">
                <span class="stat-value"><?= number_format($report['statistics']['completion_percentage'], 1) ?>%</span>
                <span class="stat-label">Overall Completion</span>
                <div class="progress-bar" style="margin-top: var(--space-2);">
                    <div class="progress-fill" style="width: <?= $report['statistics']['completion_percentage'] ?>%;"></div>
                </div>
            </div>

            <div class="stat-card">
                <span class="stat-value"><?= (int)$report['statistics']['completed_lessons'] ?></span>
                <span class="stat-label">Lessons Completed</span>
                <small style="color: var(--neutral-500); display: block; margin-top: var(--space-1);">
                    of <?= (int)$report['statistics']['total_lessons'] ?> total
                </small>
            </div>

            <div class="stat-card">
                <span class="stat-value">
                    <?php
                        $hours = floor($report['statistics']['total_time_spent'] / 3600);
                        $minutes = floor(($report['statistics']['total_time_spent'] % 3600) / 60);
                        echo $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                    ?>
                </span>
                <span class="stat-label">Time Invested</span>
            </div>

            <div class="stat-card">
                <span class="stat-value"><?= count($report['modules']) ?></span>
                <span class="stat-label">Modules</span>
            </div>
        </div>

        <!-- Detailed Progress by Module -->
        <h2 class="ds-section-title" style="margin-bottom: var(--space-6);">Detailed Progress</h2>

        <?php foreach ($report['modules'] as $module): ?>
            <div class="card card-content" style="margin-bottom: var(--space-8);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4); padding-bottom: var(--space-4); border-bottom: 2px solid var(--neutral-200);">
                    <h3 class="card-title"><?= e($module['title']) ?></h3>
                    <span class="stat-value" style="font-size: var(--text-xl);"><?= number_format($module['completion_percentage'], 0) ?>%</span>
                </div>

                <div class="progress-bar" style="margin-bottom: var(--space-6);">
                    <div class="progress-fill" style="width: <?= $module['completion_percentage'] ?>%;"></div>
                </div>

                <p style="margin-bottom: var(--space-4); color: var(--neutral-600);">
                    <strong><?= $module['completed_lessons'] ?></strong> of <strong><?= $module['total_lessons'] ?></strong> lessons completed
                </p>

                <table class="ds-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Lesson</th>
                            <th style="width: 15%;">Type</th>
                            <th style="width: 15%;">Status</th>
                            <th style="width: 20%;">Completed Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($module['lessons'] as $lesson): ?>
                            <tr>
                                <td>
                                    <strong><?= e($lesson['lesson_title']) ?></strong>
                                </td>
                                <td><?= ucfirst($lesson['lesson_type']) ?></td>
                                <td>
                                    <?php if ($lesson['completed']): ?>
                                        <span class="badge badge-success">✓ Complete</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">⊙ Incomplete</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($lesson['completed_at']): ?>
                                        <?= date('d/m/Y', strtotime($lesson['completed_at'])) ?>
                                    <?php else: ?>
                                        <span style="color: var(--neutral-500);">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>

        <!-- Actions -->
        <div class="report-actions" style="display: flex; gap: var(--space-4); justify-content: center; margin-top: var(--space-8);">
            <a href="<?= url("/learn/overview/{$enrollment['course_id']}") ?>" class="btn btn-primary">
                ← Back to Course
            </a>
            <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-secondary">
                My Courses
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                🖨 Print Report
            </button>
        </div>
    </div>
</body>
</html>
