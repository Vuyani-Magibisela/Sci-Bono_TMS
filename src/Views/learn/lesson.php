<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title><?= e($page_title ?? 'Lesson') ?> - Sci-Bono TMS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/learn.css') ?>">
</head>
<body class="learn-layout">
    <!-- Course Navigation Sidebar -->
    <aside class="learn-sidebar" id="learnSidebar">
        <div class="sidebar-header">
            <div class="course-info">
                <h2 class="course-title"><?= e($course['title']) ?></h2>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $progressData['statistics']['completion_percentage'] ?>%"></div>
                </div>
                <p class="progress-text">
                    <?= (int)$progressData['statistics']['completed_lessons'] ?> / <?= (int)$progressData['statistics']['total_lessons'] ?> lessons complete
                </p>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle">
                <span class="toggle-icon">×</span>
            </button>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= url("/learn/overview/{$course['id']}") ?>" class="sidebar-link">
                <span>📊</span> Course Overview
            </a>
            <a href="<?= url("/enrollments/my-courses") ?>" class="sidebar-link">
                <span>←</span> My Courses
            </a>
        </nav>

        <div class="modules-list">
            <?php foreach ($modules as $module): ?>
                <div class="module-item <?= $module['id'] === $lesson['module_id'] ? 'active' : '' ?>">
                    <div class="module-header">
                        <h3 class="module-title"><?= e($module['title']) ?></h3>
                    </div>
                    <div class="lessons-list">
                        <?php foreach ($module['lessons'] as $les): ?>
                            <?php
                                $isActive = ($les['id'] === $lesson['id']);
                                $lesProgress = null;
                                foreach ($progressData['lessons'] as $p) {
                                    if ($p['lesson_id'] === $les['id']) {
                                        $lesProgress = $p;
                                        break;
                                    }
                                }
                                $isCompleted = $lesProgress && $lesProgress['completed'];
                            ?>
                            <a href="<?= url("/learn/lesson/{$les['id']}") ?>"
                               class="lesson-item <?= $isActive ? 'active' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                                <span class="lesson-icon">
                                    <?= $isCompleted ? '✓' : '○' ?>
                                </span>
                                <span class="lesson-name"><?= e($les['title']) ?></span>
                                <?php if ($les['duration']): ?>
                                    <span class="lesson-duration"><?= (int)$les['duration'] ?>min</span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="learn-main">
        <!-- Top Navigation Bar -->
        <div class="learn-topbar">
            <button class="sidebar-toggle-mobile" id="sidebarToggleMobile">
                <span>☰</span> Course Menu
            </button>

            <div class="lesson-navigation">
                <?php if ($navigation['previous']): ?>
                    <a href="<?= url("/learn/lesson/{$navigation['previous']['id']}") ?>" class="nav-btn prev-btn">
                        <span>← Previous</span>
                        <small><?= e($navigation['previous']['title']) ?></small>
                    </a>
                <?php endif; ?>

                <div class="lesson-position">
                    Lesson <?= $navigation['current_position'] ?> of <?= $navigation['total_lessons'] ?>
                </div>

                <?php if ($navigation['next']): ?>
                    <a href="<?= url("/learn/lesson/{$navigation['next']['id']}") ?>" class="nav-btn next-btn">
                        <span>Next →</span>
                        <small><?= e($navigation['next']['title']) ?></small>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lesson Content -->
        <div class="lesson-content">
            <div class="lesson-header">
                <div class="breadcrumb">
                    <a href="<?= url("/learn/overview/{$course['id']}") ?>"><?= e($course['title']) ?></a>
                    <span>/</span>
                    <span><?= e($module['title']) ?></span>
                </div>
                <h1 class="lesson-title"><?= e($lesson['title']) ?></h1>

                <?php if ($lesson['description']): ?>
                    <p class="lesson-description"><?= e($lesson['description']) ?></p>
                <?php endif; ?>

                <div class="lesson-meta">
                    <?php if ($lesson['duration']): ?>
                        <span class="meta-item">⏱ <?= (int)$lesson['duration'] ?> minutes</span>
                    <?php endif; ?>
                    <span class="meta-item">📝 <?= ucfirst($lesson['type']) ?></span>
                    <?php if ($lessonProgress && $lessonProgress['completed']): ?>
                        <span class="meta-item completed-badge">✓ Completed</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Content Blocks -->
            <div class="content-blocks">
                <?php if (empty($contentBlocks)): ?>
                    <div class="empty-state">
                        <p>No content available for this lesson yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($contentBlocks as $block): ?>
                        <div class="content-block content-block-<?= e($block['type']) ?>" data-block-id="<?= $block['id'] ?>">
                            <?php if ($block['type'] === 'text'): ?>
                                <div class="text-content">
                                    <?= $block['content'] ?>
                                </div>

                            <?php elseif ($block['type'] === 'heading'): ?>
                                <h2 class="content-heading"><?= e($block['content']) ?></h2>

                            <?php elseif ($block['type'] === 'video'): ?>
                                <div class="video-container">
                                    <?php if (strpos($block['content'], 'youtube.com') !== false || strpos($block['content'], 'youtu.be') !== false): ?>
                                        <?php
                                            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/', $block['content'], $matches);
                                            $videoId = $matches[1] ?? '';
                                        ?>
                                        <iframe src="https://www.youtube.com/embed/<?= e($videoId) ?>"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    <?php else: ?>
                                        <video controls>
                                            <source src="<?= e($block['content']) ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($block['type'] === 'image'): ?>
                                <div class="image-container">
                                    <img src="<?= e($block['content']) ?>" alt="Lesson content">
                                    <?php if ($block['metadata']): ?>
                                        <?php $meta = json_decode($block['metadata'], true); ?>
                                        <?php if (isset($meta['caption'])): ?>
                                            <p class="image-caption"><?= e($meta['caption']) ?></p>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($block['type'] === 'file'): ?>
                                <div class="file-block">
                                    <div class="file-info">
                                        <span class="file-icon">📄</span>
                                        <div class="file-details">
                                            <p class="file-name"><?= e(basename($block['content'])) ?></p>
                                            <?php if ($block['metadata']): ?>
                                                <?php $meta = json_decode($block['metadata'], true); ?>
                                                <?php if (isset($meta['size'])): ?>
                                                    <p class="file-size"><?= e($meta['size']) ?></p>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <a href="<?= e($block['content']) ?>" download class="btn btn-sm btn-primary">Download</a>
                                </div>

                            <?php elseif ($block['type'] === 'code'): ?>
                                <pre class="code-block"><code><?= e($block['content']) ?></code></pre>

                            <?php elseif ($block['type'] === 'quiz'): ?>
                                <div class="quiz-block">
                                    <div class="quiz-header">
                                        <h3>📝 Knowledge Check</h3>
                                    </div>
                                    <?php $quizData = json_decode($block['content'], true); ?>
                                    <?php if ($quizData && isset($quizData['question'])): ?>
                                        <p class="quiz-question"><?= e($quizData['question']) ?></p>
                                        <?php if (isset($quizData['options'])): ?>
                                            <div class="quiz-options">
                                                <?php foreach ($quizData['options'] as $idx => $option): ?>
                                                    <label class="quiz-option">
                                                        <input type="radio" name="quiz_<?= $block['id'] ?>" value="<?= $idx ?>">
                                                        <span><?= e($option) ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Lesson Resources -->
            <?php if (!empty($lessonResources) || !empty($courseResources)): ?>
                <div class="lesson-resources">
                    <h2 class="resources-title">📚 Resources</h2>
                    <div class="resources-grid">
                        <?php foreach ($lessonResources as $resource): ?>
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

            <!-- Lesson Actions -->
            <div class="lesson-actions">
                <?php if ($lessonProgress && $lessonProgress['completed']): ?>
                    <button type="button" class="btn btn-secondary mark-incomplete-btn" data-enrollment-id="<?= $enrollment['id'] ?>" data-lesson-id="<?= $lesson['id'] ?>">
                        Mark as Incomplete
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-primary mark-complete-btn" data-enrollment-id="<?= $enrollment['id'] ?>" data-lesson-id="<?= $lesson['id'] ?>">
                        ✓ Mark as Complete
                    </button>
                <?php endif; ?>

                <?php if ($navigation['next']): ?>
                    <a href="<?= url("/learn/lesson/{$navigation['next']['id']}") ?>" class="btn btn-accent">
                        Continue to Next Lesson →
                    </a>
                <?php else: ?>
                    <a href="<?= url("/learn/overview/{$course['id']}") ?>" class="btn btn-accent">
                        View Course Overview →
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notes Section -->
        <div class="lesson-notes">
            <h3 class="notes-title">📝 My Notes</h3>
            <textarea class="notes-textarea" id="lessonNotes" placeholder="Take notes while learning..."><?= e($lessonProgress['notes'] ?? '') ?></textarea>
            <button type="button" class="btn btn-sm btn-primary save-notes-btn" data-enrollment-id="<?= $enrollment['id'] ?>" data-lesson-id="<?= $lesson['id'] ?>">
                Save Notes
            </button>
        </div>
    </main>

    <!-- Time Tracker -->
    <div id="lesson-tracker"
         data-enrollment-id="<?= $enrollment['id'] ?>"
         data-lesson-id="<?= $lesson['id'] ?>"
         style="display: none;">
    </div>

    <!-- JavaScript -->
    <script>
        const enrollmentId = <?= $enrollment['id'] ?>;
        const lessonId = <?= $lesson['id'] ?>;
        const apiBase = '<?= url('/api') ?>';
    </script>
    <script src="<?= asset('js/learn.js') ?>"></script>
    <script src="<?= asset('js/lesson-tracker.js') ?>"></script>
</body>
</html>
