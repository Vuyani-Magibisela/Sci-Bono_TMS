<?php
/**
 * Lesson Viewer - Standalone Page (No Layout)
 * This page should NOT be wrapped in the main layout
 */
$layout = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title><?= e($page_title ?? 'Lesson') ?> - Sci-Bono TMS</title>

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">

    <!-- Debug: Check if CSS is loading -->
    <!-- CSS URL: <?= asset('css/design-system.css') ?> -->

    <style>
        /* Temporary inline styles to ensure basic layout works */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 16px;
            line-height: 1.5;
            color: #333;
            display: flex;
            min-height: 100vh;
            background-color: #f9fafb;
        }

        #learnSidebar {
            width: 320px;
            flex-shrink: 0;
            background: white;
            border-right: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        #learnSidebar.hidden-sidebar {
            transform: translateX(-100%);
        }

        main {
            flex-grow: 1;
            padding: 2rem;
            overflow-y: auto;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .hidden {
            display: none !important;
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }

        .card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-success {
            background-color: #10b981;
            color: white;
        }

        .badge-default {
            background-color: #e5e7eb;
            color: #374151;
        }

        .form-textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            min-height: 120px;
        }

        .ds-nav-link {
            display: block;
            padding: 0.5rem 1rem;
            text-decoration: none;
            color: #374151;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .ds-nav-link:hover {
            background-color: #f3f4f6;
        }

        .ds-section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .ds-section-desc {
            font-size: 1.125rem;
            color: #6b7280;
        }

        .ds-subsection-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 1.5rem 0 1rem;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 9999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #06b6d4);
            border-radius: 9999px;
            transition: width 0.3s;
        }

        .ds-code-block {
            background: #1f2937;
            border-radius: 0.5rem;
            overflow: hidden;
            margin: 1rem 0;
        }

        .ds-code-header {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background: #111827;
            color: #9ca3af;
            font-size: 0.75rem;
        }

        .ds-code-copy {
            background: transparent;
            border: 1px solid #374151;
            color: #9ca3af;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            cursor: pointer;
        }

        .ds-code-content {
            padding: 1rem;
            overflow-x: auto;
        }

        .ds-code-content pre {
            margin: 0;
            color: #e5e7eb;
            font-family: 'Courier New', monospace;
        }

        .form-checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .form-checkbox {
            width: 1rem;
            height: 1rem;
        }

        /* Top navigation bar styling */
        main > div:first-child {
            background: white;
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* Sidebar header */
        #learnSidebar > div:first-child {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            position: relative;
        }

        /* Sidebar toggle button */
        #sidebarToggle {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #6b7280;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
        }

        #sidebarToggle:hover {
            background: #f3f4f6;
        }

        /* Mobile toggle button */
        #sidebarToggleMobile {
            display: none;
        }

        /* Lesson content area */
        main > .card {
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            #learnSidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: 280px;
                z-index: 1000;
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            }

            #learnSidebar.hidden-sidebar {
                transform: translateX(-100%);
            }

            main {
                padding: 1rem;
            }

            #sidebarToggleMobile {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }
        }

        /* Navigation arrows styling */
        .btn small {
            display: block;
            font-size: 0.75rem;
            opacity: 0.8;
            margin-top: 0.25rem;
        }

        /* Lesson position indicator */
        main > div:first-child > div {
            font-size: 0.875rem;
            color: #4b5563;
            font-weight: 500;
        }

        /* Breadcrumb styling */
        .card-content > div:first-child > div:first-child {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .card-content > div:first-child > div:first-child a {
            color: #3b82f6;
            text-decoration: none;
        }

        .card-content > div:first-child > div:first-child a:hover {
            text-decoration: underline;
        }

        /* Module/Lesson navigation in sidebar */
        #learnSidebar nav {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        #learnSidebar nav a {
            margin-bottom: 0.5rem;
        }

        /* Module cards in sidebar */
        #learnSidebar > div:last-child {
            padding: 1rem;
        }

        #learnSidebar > div:last-child > .card {
            margin-bottom: 1rem;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        #learnSidebar > div:last-child > .card > div:first-child {
            padding: 0.75rem 1rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #learnSidebar > div:last-child > .card > div:first-child h3 {
            font-size: 0.875rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }

        #learnSidebar > div:last-child > .card > div:last-child {
            padding-bottom: 0.5rem;
        }

        /* Active lesson indicator */
        .ds-nav-link[style*="background-color: var(--primary-blue)"] {
            background-color: #3b82f6 !important;
            color: white !important;
        }

        /* Completed lesson indicator */
        .ds-nav-link[style*="color: var(--secondary-green)"] {
            color: #10b981 !important;
        }
    </style>
</head>
<body style="display: flex; min-height: 100vh; background-color: var(--neutral-50);">
    <!-- Course Navigation Sidebar -->
    <aside class="card card-content" id="learnSidebar" style="width: 280px; flex-shrink: 0; border-radius: 0 var(--radius-xl) var(--radius-xl) 0; position: sticky; top: 0; height: 100vh; overflow-y: auto;">
        <div style="padding: var(--space-4);">
            <div style="margin-bottom: var(--space-6);">
                <h2 class="card-title"><?= e($course['title']) ?></h2>
                <div class="progress-bar" style="margin-top: var(--space-2);">
                    <div class="progress-fill" style="width: <?= $progressData['statistics']['completion_percentage'] ?>%;"></div>
                </div>
                <p style="font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-1);">
                    <?= (int)$progressData['statistics']['completed_lessons'] ?> / <?= (int)$progressData['statistics']['total_lessons'] ?> lessons complete
                </p>
            </div>
            <button class="btn btn-icon btn-ghost" id="sidebarToggle" style="position: absolute; top: var(--space-4); right: var(--space-4);">
                <span style="font-size: var(--text-xl);">×</span>
            </button>
        </div>

        <nav style="margin-bottom: var(--space-6);">
            <a href="<?= url("/learn/overview/{$course['id']}") ?>" class="ds-nav-link" style="padding: var(--space-2) var(--space-4); display: flex; align-items: center; gap: var(--space-2);">
                <span>📊</span> Course Overview
            </a>
            <a href="<?= url("/enrollments/my-courses") ?>" class="ds-nav-link" style="padding: var(--space-2) var(--space-4); display: flex; align-items: center; gap: var(--space-2);">
                <span>←</span> My Courses
            </a>
        </nav>

        <div style="padding: var(--space-4);">
            <?php foreach ($modules as $module): ?>
                <div class="card" style="margin-bottom: var(--space-4); background-color: var(--neutral-100); border-radius: var(--radius-lg);">
                    <div style="padding: var(--space-3) var(--space-4); cursor: pointer; display: flex; justify-content: space-between; align-items: center;" onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <h3 style="font-size: var(--text-base); font-weight: var(--font-semibold); color: var(--neutral-800);"><?= e($module['title']) ?></h3>
                        <span><?= $module['id'] === $lesson['module_id'] ? '▲' : '▼' ?></span>
                    </div>
                    <div class="<?= $module['id'] === $lesson['module_id'] ? '' : 'hidden' ?>" style="padding-bottom: var(--space-2);">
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
                               class="ds-nav-link"
                               style="padding: var(--space-2) var(--space-4); display: flex; align-items: center; gap: var(--space-2); <?= $isActive ? 'background-color: var(--primary-blue); color: var(--white);' : '' ?> <?= $isCompleted ? 'color: var(--secondary-green);' : '' ?>">
                                <span style="font-size: var(--text-sm);"><?= $isCompleted ? '✓' : '○' ?></span>
                                <span style="flex-grow: 1;"><?= e($les['title']) ?></span>
                                <?php if (!empty($les['duration'])): ?>
                                    <span style="font-size: var(--text-xs); color: <?= $isActive ? 'var(--white)' : 'var(--neutral-500)' ?>;"><?= (int)$les['duration'] ?>min</span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main style="flex-grow: 1; padding: var(--space-8);">
        <!-- Flash Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background-color: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background-color: #ef4444; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Top Navigation Bar -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8); background-color: var(--white); padding: var(--space-4); border-radius: var(--radius-lg); box-shadow: var(--shadow-soft);">
            <button class="btn btn-secondary" id="sidebarToggleMobile">
                <span>☰</span> Course Menu
            </button>

            <div style="display: flex; gap: var(--space-4); align-items: center;">
                <?php if ($navigation['previous']): ?>
                    <a href="<?= url("/learn/lesson/{$navigation['previous']['id']}") ?>" class="btn btn-secondary">
                        <span>← Previous</span>
                        <small style="display: block; font-size: var(--text-xs);"><?= e($navigation['previous']['title']) ?></small>
                    </a>
                <?php endif; ?>

                <div style="font-size: var(--text-sm); color: var(--neutral-700); font-weight: var(--font-medium);">
                    Lesson <?= $navigation['current_position'] ?> of <?= $navigation['total_lessons'] ?>
                </div>

                <?php if ($navigation['next']): ?>
                    <a href="<?= url("/learn/lesson/{$navigation['next']['id']}") ?>" class="btn btn-primary">
                        <span>Next →</span>
                        <small style="display: block; font-size: var(--text-xs);"><?= e($navigation['next']['title']) ?></small>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lesson Content -->
        <div class="card card-content" style="padding: var(--space-8);">
            <div style="margin-bottom: var(--space-8);">
                <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
                    <a href="<?= url("/learn/overview/{$course['id']}") ?>" style="color: var(--primary-blue); text-decoration: none;"><?= e($course['title']) ?></a>
                    <span>/</span>
                    <span><?= e($module['title']) ?></span>
                </div>
                <h1 class="ds-section-title"><?= e($lesson['title']) ?></h1>

                <?php if (!empty($lesson['description'])): ?>
                    <p class="ds-section-desc"><?= e($lesson['description']) ?></p>
                <?php endif; ?>

                <div style="display: flex; gap: var(--space-4); margin-top: var(--space-4); font-size: var(--text-sm); color: var(--neutral-600);">
                    <?php if (!empty($lesson['duration'])): ?>
                        <span>⏱ <?= (int)$lesson['duration'] ?> minutes</span>
                    <?php endif; ?>
                    <span>📝 <?= ucfirst($lesson['type']) ?></span>
                    <?php if ($lessonProgress && !empty($lessonProgress['completed'])): ?>
                        <span class="badge badge-success">✓ Completed</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Content Blocks -->
            <div style="margin-bottom: var(--space-8);">
                <?php if (empty($contentBlocks)): ?>
                    <div class="card card-content">
                        <p style="text-align: center; color: var(--neutral-600);">No content available for this lesson yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($contentBlocks as $block): ?>
                        <div style="margin-bottom: var(--space-6);">
                            <?php if ($block['type'] === 'text'): ?>
                                <div style="font-size: var(--text-base); line-height: var(--leading-relaxed); color: var(--neutral-700);">
                                    <?= $block['content'] ?>
                                </div>

                            <?php elseif ($block['type'] === 'heading'): ?>
                                <h2 class="ds-subsection-title"><?= e($block['content']) ?></h2>

                            <?php elseif ($block['type'] === 'video'): ?>
                                <div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: var(--radius-lg);">
                                    <?php if (strpos($block['content'], 'youtube.com') !== false || strpos($block['content'], 'youtu.be') !== false): ?>
                                        <?php
                                            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/', $block['content'], $matches);
                                            $videoId = $matches[1] ?? '';
                                        ?>
                                        <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" src="https://www.youtube.com/embed/<?= e($videoId) ?>"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    <?php else: ?>
                                        <video controls style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: var(--radius-lg);">
                                            <source src="<?= e($block['content']) ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($block['type'] === 'image'): ?>
                                <div style="text-align: center;">
                                    <img src="<?= e($block['content']) ?>" alt="Lesson content" style="max-width: 100%; height: auto; border-radius: var(--radius-lg);">
                                    <?php if (!empty($block['metadata'])): ?>
                                        <?php $meta = json_decode($block['metadata'], true); ?>
                                        <?php if (!empty($meta['caption'])): ?>
                                            <p style="font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-2);"><?= e($meta['caption']) ?></p>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($block['type'] === 'file'): ?>
                                <div class="card card-content" style="display: flex; align-items: center; gap: var(--space-4); padding: var(--space-4);">
                                    <span style="font-size: var(--text-2xl);">📄</span>
                                    <div style="flex-grow: 1;">
                                        <h4 style="font-size: var(--text-base); font-weight: var(--font-semibold); margin-bottom: var(--space-1);"><?= e(basename($block['content'])) ?></h4>
                                        <?php if (!empty($block['metadata'])): ?>
                                            <?php $meta = json_decode($block['metadata'], true); ?>
                                            <?php if (!empty($meta['size'])): ?>
                                                <p style="font-size: var(--text-sm); color: var(--neutral-600);"><?= e($meta['size']) ?></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= e($block['content']) ?>" download class="btn btn-sm btn-secondary">Download</a>
                                </div>

                            <?php elseif ($block['type'] === 'code'): ?>
                                <div class="ds-code-block">
                                    <div class="ds-code-header">
                                        <span class="ds-code-lang">CODE</span>
                                        <button class="ds-code-copy" onclick="copyCode(this)">Copy</button>
                                    </div>
                                    <div class="ds-code-content">
                                        <pre><code><?= e($block['content']) ?></code></pre>
                                    </div>
                                </div>

                            <?php elseif ($block['type'] === 'quiz'): ?>
                                <div class="card card-content">
                                    <h3 class="card-title">📝 Knowledge Check</h3>
                                    <?php $quizData = json_decode($block['content'], true); ?>
                                    <?php if ($quizData && isset($quizData['question'])): ?>
                                        <p style="font-size: var(--text-base); color: var(--neutral-700); margin-bottom: var(--space-4);"><?= e($quizData['question']) ?></p>
                                        <?php if (isset($quizData['options'])): ?>
                                            <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                                                <?php foreach ($quizData['options'] as $idx => $option): ?>
                                                    <label class="form-checkbox-group">
                                                        <input type="radio" name="quiz_<?= $block['id'] ?>" value="<?= $idx ?>" class="form-checkbox">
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
                <div style="margin-bottom: var(--space-8);">
                    <h2 class="ds-section-title" style="margin-bottom: var(--space-6);">📚 Resources</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-4);">
                        <?php foreach ($lessonResources as $resource): ?>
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
                                    <?php if (!empty($resource['description'])): ?>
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

            <!-- Lesson Actions -->
            <div style="display: flex; justify-content: flex-end; gap: var(--space-4); margin-bottom: var(--space-8);">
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
                    <a href="<?= url("/learn/lesson/{$navigation['next']['id']}") ?>" class="btn btn-primary">
                        Continue to Next Lesson →
                    </a>
                <?php else: ?>
                    <a href="<?= url("/learn/overview/{$course['id']}") ?>" class="btn btn-primary">
                        View Course Overview →
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notes Section -->
        <div class="card card-content">
            <h3 class="card-title">📝 My Notes</h3>
            <form method="POST" action="<?= url('/progress/save-notes') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="enrollment_id" value="<?= $enrollment['id'] ?>">
                <input type="hidden" name="lesson_id" value="<?= $lesson['id'] ?>">
                <textarea name="notes" class="form-textarea" id="lessonNotes" placeholder="Take notes while learning..." style="margin-top: var(--space-4); margin-bottom: var(--space-4);"><?= e($lessonProgress['notes'] ?? '') ?></textarea>
                <button type="submit" class="btn btn-primary btn-sm">
                    Save Notes
                </button>
            </form>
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
        // Sidebar Toggle
        const sidebar = document.getElementById('learnSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('hidden-sidebar');
        });

        sidebarToggleMobile.addEventListener('click', () => {
            sidebar.classList.toggle('hidden-sidebar');
        });
        
        // Copy Code Block (from design system)
        function copyCode(button) {
            const codeBlock = button.closest('.ds-code-block').querySelector('code');
            const textarea = document.createElement('textarea');
            textarea.value = codeBlock.innerText;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            textarea.remove();
            button.textContent = 'Copied!';
            setTimeout(() => {
                button.textContent = 'Copy';
            }, 2000);
        }

        // Set global variables for learn.js
        window.enrollmentId = <?= $enrollment['id'] ?>;
        window.lessonId = <?= $lesson['id'] ?>;
        window.apiBase = '<?= url('/api') ?>';
    </script>
    <script src="<?= asset('js/learn.js') ?>"></script>
    <script src="<?= asset('js/lesson-tracker.js') ?>"></script>
</body>
</html>
