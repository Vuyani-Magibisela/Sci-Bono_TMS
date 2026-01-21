<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Course Complete') ?> - Sci-Bono TMS</title>

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">
    <style>
        .completion-page {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem;
            text-align: center;
        }

        .celebration-icon {
            font-size: 8rem;
            margin-bottom: 1rem;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .completion-title {
            font-size: 3rem;
            font-family: 'Orbitron', sans-serif;
            color: var(--sb-primary, #1a2332);
            margin-bottom: 1rem;
        }

        .completion-message {
            font-size: 1.25rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .completion-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .stat-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            border: 2px solid #e9ecef;
        }

        .stat-value {
            display: block;
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--sb-accent, #ff6b35);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            display: block;
            font-size: 1rem;
            color: #666;
        }

        .completion-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 3rem;
        }

        .btn {
            padding: 0.75rem 2rem;
            font-size: 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--sb-primary, #1a2332);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn-accent {
            background: var(--sb-accent, #ff6b35);
            color: white;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.4);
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

        .course-details {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
        }

        .module-completion-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0;
        }

        .module-completion-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .module-completion-item:last-child {
            border-bottom: none;
        }

        .check-icon {
            color: #28a745;
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        .next-steps {
            background: #e3f2fd;
            border-left: 4px solid var(--sb-secondary, #00b5e2);
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }

        .next-steps h3 {
            color: var(--sb-primary, #1a2332);
            margin-top: 0;
        }

        .next-steps ul {
            margin: 1rem 0;
            padding-left: 1.5rem;
        }

        .next-steps li {
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
        <!-- Celebration Header -->
        <div style="text-align: center; margin-bottom: var(--space-8);">
            <div style="font-size: 8rem; margin-bottom: var(--space-4); animation: bounce 1s ease-in-out infinite;">🎓</div>
            <h1 class="ds-section-title" style="margin-bottom: var(--space-4);">Congratulations!</h1>
            <p class="ds-section-desc">
                You've successfully completed <strong><?= e($course['title']) ?></strong>
            </p>
        </div>

        <!-- Completion Statistics -->
        <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
            <div class="stat-card">
                <span class="stat-value"><?= (int)$progress['statistics']['total_lessons'] ?></span>
                <span class="stat-label">Lessons Completed</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?= count($modules) ?></span>
                <span class="stat-label">Modules Mastered</span>
            </div>
            <div class="stat-card">
                <span class="stat-value">
                    <?php
                        $hours = floor($progress['statistics']['total_time_spent'] / 3600);
                        $minutes = floor(($progress['statistics']['total_time_spent'] % 3600) / 60);
                        echo $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                    ?>
                </span>
                <span class="stat-label">Time Invested</span>
            </div>
            <div class="stat-card">
                <span class="stat-value">100%</span>
                <span class="stat-label">Course Progress</span>
            </div>
        </div>

        <!-- Course Details -->
        <div class="card card-content" style="margin-bottom: var(--space-8); text-align: left;">
            <h2 class="card-title" style="margin-bottom: var(--space-4);">Course Completion Summary</h2>
            <p style="margin-bottom: var(--space-2);"><strong>Course:</strong> <?= e($course['title']) ?></p>
            <p style="margin-bottom: var(--space-2);"><strong>Completed on:</strong> <?= date('d F Y') ?></p>
            <p style="margin-bottom: var(--space-4);"><strong>Enrollment Date:</strong> <?= date('d F Y', strtotime($enrollment['enrolled_at'])) ?></p>

            <h3 class="ds-subsection-title" style="margin-top: var(--space-6); margin-bottom: var(--space-4);">Modules Completed</h3>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($modules as $module): ?>
                    <li style="display: flex; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--neutral-200);">
                        <span style="color: var(--secondary-green); font-size: var(--text-xl); margin-right: var(--space-3);">✓</span>
                        <div>
                            <strong style="font-size: var(--text-base); color: var(--neutral-800);"><?= e($module['title']) ?></strong>
                            <br>
                            <small style="font-size: var(--text-sm); color: var(--neutral-600);"><?= count($module['lessons']) ?> lessons</small>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Next Steps -->
        <div class="card card-content" style="margin-bottom: var(--space-8); text-align: left; background-color: var(--neutral-100); border-left: 4px solid var(--primary-blue);">
            <h3 class="card-title" style="margin-top: 0; margin-bottom: var(--space-4);">🚀 What's Next?</h3>
            <ul style="margin: var(--space-4) 0; padding-left: var(--space-5);">
                <li style="margin-bottom: var(--space-2);">Download your completion certificate (if available)</li>
                <li style="margin-bottom: var(--space-2);">Share your achievement on social media</li>
                <li style="margin-bottom: var(--space-2);">Apply your new skills in real-world projects</li>
                <li style="margin-bottom: var(--space-2);">Explore more courses to continue learning</li>
                <li>Review course materials anytime from your dashboard</li>
            </ul>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap; margin-top: var(--space-8);">
            <a href="<?= url("/progress/report/{$enrollment['id']}") ?>" class="btn btn-primary">
                📊 View Progress Report
            </a>
            <a href="<?= url("/learn/overview/{$course['id']}") ?>" class="btn btn-secondary">
                📚 Review Course Content
            </a>
            <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-primary">
                ← Back to My Courses
            </a>
        </div>

        <!-- Motivational Message -->
        <div class="card card-dark" style="margin-top: var(--space-8); padding: var(--space-6); text-align: center;">
            <h3 class="card-title" style="font-size: var(--text-xl); margin-top: 0; margin-bottom: var(--space-2);">"Learning is the beginning of wealth. Learning is the beginning of health. Learning is the beginning of spirituality."</h3>
            <p class="card-desc" style="margin-bottom: 0; opacity: 0.9;">— Jim Rohn</p>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Confetti effect (optional - if you want to add celebration animation)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Course completion page loaded!');
        });
    </script>
</body>
</html>
