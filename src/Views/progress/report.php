<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Progress Report') ?> - Sci-Bono TMS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/learn.css') ?>">
    <style>
        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .report-header {
            background: linear-gradient(135deg, var(--sb-primary, #1a2332) 0%, var(--sb-secondary, #00b5e2) 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .report-title {
            font-size: 2rem;
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 0.5rem;
        }

        .report-meta {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .summary-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }

        .summary-value {
            display: block;
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--sb-accent, #ff6b35);
            margin-bottom: 0.5rem;
        }

        .summary-label {
            display: block;
            color: #666;
            font-size: 0.9rem;
        }

        .module-report {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .module-report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--sb-light, #f8f9fa);
        }

        .module-name {
            font-size: 1.5rem;
            color: var(--sb-primary, #1a2332);
            font-weight: 600;
        }

        .module-completion {
            font-size: 1.25rem;
            font-weight: bold;
            color: var(--sb-accent, #ff6b35);
        }

        .lessons-table {
            width: 100%;
            border-collapse: collapse;
        }

        .lessons-table th {
            text-align: left;
            padding: 0.75rem;
            background: var(--sb-light, #f8f9fa);
            font-weight: 600;
            color: var(--sb-primary, #1a2332);
        }

        .lessons-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .lessons-table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-complete {
            background: #28a745;
            color: white;
        }

        .status-incomplete {
            background: #ffc107;
            color: #333;
        }

        .report-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--sb-primary, #1a2332);
            color: white;
        }

        .btn-primary:hover {
            background: #0f1722;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--sb-primary, #1a2332);
            color: var(--sb-primary, #1a2332);
        }

        .btn-outline:hover {
            background: var(--sb-primary, #1a2332);
            color: white;
        }

        .progress-indicator {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            transition: width 0.5s ease;
        }

        @media print {
            .report-actions {
                display: none;
            }
            .btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="report-container">
        <!-- Header -->
        <div class="report-header">
            <h1 class="report-title">Progress Report</h1>
            <div class="report-meta">
                <p><strong>Course:</strong> <?= e($enrollment['course_title']) ?></p>
                <p><strong>Learner:</strong> <?= e($enrollment['user_name']) ?></p>
                <p><strong>Enrolled:</strong> <?= date('d F Y', strtotime($enrollment['enrolled_at'])) ?></p>
                <p><strong>Report Generated:</strong> <?= date('d F Y H:i') ?></p>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="summary-grid">
            <div class="summary-card">
                <span class="summary-value"><?= number_format($report['statistics']['completion_percentage'], 1) ?>%</span>
                <span class="summary-label">Overall Completion</span>
                <div class="progress-indicator">
                    <div class="progress-fill" style="width: <?= $report['statistics']['completion_percentage'] ?>%"></div>
                </div>
            </div>

            <div class="summary-card">
                <span class="summary-value"><?= (int)$report['statistics']['completed_lessons'] ?></span>
                <span class="summary-label">Lessons Completed</span>
                <small style="color: #999; display: block; margin-top: 0.5rem;">
                    of <?= (int)$report['statistics']['total_lessons'] ?> total
                </small>
            </div>

            <div class="summary-card">
                <span class="summary-value">
                    <?php
                        $hours = floor($report['statistics']['total_time_spent'] / 3600);
                        $minutes = floor(($report['statistics']['total_time_spent'] % 3600) / 60);
                        echo $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                    ?>
                </span>
                <span class="summary-label">Time Invested</span>
            </div>

            <div class="summary-card">
                <span class="summary-value"><?= count($report['modules']) ?></span>
                <span class="summary-label">Modules</span>
            </div>
        </div>

        <!-- Detailed Progress by Module -->
        <h2 style="color: var(--sb-primary, #1a2332); margin-bottom: 1.5rem; font-family: 'Orbitron', sans-serif;">
            Detailed Progress
        </h2>

        <?php foreach ($report['modules'] as $module): ?>
            <div class="module-report">
                <div class="module-report-header">
                    <h3 class="module-name"><?= e($module['title']) ?></h3>
                    <span class="module-completion">
                        <?= number_format($module['completion_percentage'], 0) ?>%
                    </span>
                </div>

                <div class="progress-indicator" style="margin-bottom: 1.5rem;">
                    <div class="progress-fill" style="width: <?= $module['completion_percentage'] ?>%"></div>
                </div>

                <p style="margin-bottom: 1rem; color: #666;">
                    <strong><?= $module['completed_lessons'] ?></strong> of <strong><?= $module['total_lessons'] ?></strong> lessons completed
                </p>

                <table class="lessons-table">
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
                                        <span class="status-badge status-complete">✓ Complete</span>
                                    <?php else: ?>
                                        <span class="status-badge status-incomplete">⊙ Incomplete</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($lesson['completed_at']): ?>
                                        <?= date('d/m/Y', strtotime($lesson['completed_at'])) ?>
                                    <?php else: ?>
                                        <span style="color: #999;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>

        <!-- Actions -->
        <div class="report-actions">
            <a href="<?= url("/learn/overview/{$enrollment['course_id']}") ?>" class="btn btn-primary">
                ← Back to Course
            </a>
            <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-outline">
                My Courses
            </a>
            <button onclick="window.print()" class="btn btn-outline">
                🖨 Print Report
            </button>
        </div>
    </div>
</body>
</html>
