<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Course Complete') ?> - Sci-Bono TMS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/learn.css') ?>">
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
    <div class="completion-page">
        <!-- Celebration Header -->
        <div class="celebration-icon">🎓</div>
        <h1 class="completion-title">Congratulations!</h1>
        <p class="completion-message">
            You've successfully completed <strong><?= e($course['title']) ?></strong>
        </p>

        <!-- Completion Statistics -->
        <div class="completion-stats">
            <div class="stat-box">
                <span class="stat-value"><?= (int)$progress['statistics']['total_lessons'] ?></span>
                <span class="stat-label">Lessons Completed</span>
            </div>
            <div class="stat-box">
                <span class="stat-value"><?= count($modules) ?></span>
                <span class="stat-label">Modules Mastered</span>
            </div>
            <div class="stat-box">
                <span class="stat-value">
                    <?php
                        $hours = floor($progress['statistics']['total_time_spent'] / 3600);
                        $minutes = floor(($progress['statistics']['total_time_spent'] % 3600) / 60);
                        echo $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                    ?>
                </span>
                <span class="stat-label">Time Invested</span>
            </div>
            <div class="stat-box">
                <span class="stat-value">100%</span>
                <span class="stat-label">Course Progress</span>
            </div>
        </div>

        <!-- Course Details -->
        <div class="course-details">
            <h2>Course Completion Summary</h2>
            <p><strong>Course:</strong> <?= e($course['title']) ?></p>
            <p><strong>Completed on:</strong> <?= date('d F Y') ?></p>
            <p><strong>Enrollment Date:</strong> <?= date('d F Y', strtotime($enrollment['enrolled_at'])) ?></p>

            <h3 style="margin-top: 2rem;">Modules Completed</h3>
            <ul class="module-completion-list">
                <?php foreach ($modules as $module): ?>
                    <li class="module-completion-item">
                        <span class="check-icon">✓</span>
                        <div>
                            <strong><?= e($module['title']) ?></strong>
                            <br>
                            <small><?= count($module['lessons']) ?> lessons</small>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Next Steps -->
        <div class="next-steps">
            <h3>🚀 What's Next?</h3>
            <ul>
                <li>Download your completion certificate (if available)</li>
                <li>Share your achievement on social media</li>
                <li>Apply your new skills in real-world projects</li>
                <li>Explore more courses to continue learning</li>
                <li>Review course materials anytime from your dashboard</li>
            </ul>
        </div>

        <!-- Action Buttons -->
        <div class="completion-actions">
            <a href="<?= url("/progress/report/{$enrollment['id']}") ?>" class="btn btn-primary">
                📊 View Progress Report
            </a>
            <a href="<?= url("/learn/overview/{$course['id']}") ?>" class="btn btn-outline">
                📚 Review Course Content
            </a>
            <a href="<?= url('/enrollments/my-courses') ?>" class="btn btn-accent">
                ← Back to My Courses
            </a>
        </div>

        <!-- Motivational Message -->
        <div style="margin-top: 3rem; padding: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; color: white;">
            <h3 style="margin-top: 0; font-size: 1.5rem;">"Learning is the beginning of wealth. Learning is the beginning of health. Learning is the beginning of spirituality."</h3>
            <p style="margin-bottom: 0; opacity: 0.9;">— Jim Rohn</p>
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
