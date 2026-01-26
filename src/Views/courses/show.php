<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-8);">
        <!-- Main Content -->
        <div>
            <!-- Course Header -->
            <div style="margin-bottom: var(--space-8);">
                <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-2);">
                    <a href="<?= url('/courses') ?>" style="color: var(--primary-blue); text-decoration: none;">Courses</a>
                    <span>/</span>
                    <span><?= e($course->title) ?></span>
                </div>
                <h1 class="ds-section-title" style="margin-bottom: var(--space-3);"><?= e($course->title) ?></h1>
                <div style="display: flex; align-items: center; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <span class="badge badge-<?= $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'default') ?>">
                        <?= ucfirst(e($course->status)) ?>
                    </span>
                    <?php if ($course->category_name): ?>
                        <span class="card-desc">
                            📁 <?= e($course->category_name) ?>
                        </span>
                    <?php endif; ?>
                    <?php if (isset($course->duration) && $course->duration): ?>
                        <span class="card-desc">
                            ⏰ <?= e($course->duration) ?> hours
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($course->description): ?>
                    <div class="card card-content">
                        <h5 class="card-title">About This Course</h5>
                        <p class="card-desc"><?= nl2br(e($course->description)) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Course Content -->
            <div class="card card-content">
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Course Content</h5>
                <?php if (empty($modules)): ?>
                    <div style="text-align: center; padding: var(--space-8); color: var(--neutral-600);">
                        <span style="font-size: var(--text-5xl); color: var(--neutral-400);">📚</span>
                        <p style="margin-top: var(--space-4); margin-bottom: var(--space-4);">No modules have been added to this course yet.</p>
                        <?php
                        $session = \App\Core\Application::getInstance()->getSession();
                        $db = \App\Core\Application::getInstance()->getDatabase();
                        $auth = new \App\Core\Auth($session, $db);
                        if ($auth->hasRole(['admin', 'trainer'])):
                        ?>
                            <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="btn btn-primary">
                                Add Content
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <?php foreach ($modules as $index => $module): ?>
                            <div class="card card-content">
                                <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="this.nextElementSibling.classList.toggle('hidden')">
                                    <div style="flex-grow: 1;">
                                        <h3 class="card-title">Module <?= $module->order_index ?>: <?= e($module->title) ?></h3>
                                    </div>
                                    <div class="card-desc" style="margin-left: var(--space-4);">
                                        <?= count($module->lessons ?? []) ?> lesson<?= count($module->lessons ?? []) !== 1 ? 's' : '' ?>
                                    </div>
                                    <span style="margin-left: var(--space-2);"><?= $index === 0 ? '▲' : '▼' ?></span>
                                </div>
                                <div class="<?= $index === 0 ? '' : 'hidden' ?>" style="padding-top: var(--space-4);">
                                    <?php if (!empty($module->description)): ?>
                                        <p class="card-desc" style="margin-bottom: var(--space-4);"><?= e($module->description) ?></p>
                                    <?php endif; ?>

                                    <?php if (empty($module->lessons)): ?>
                                        <p class="card-desc" style="margin-bottom: 0;">No lessons in this module yet.</p>
                                    <?php else: ?>
                                        <ul style="list-style: none; padding: 0;">
                                            <?php foreach ($module->lessons as $lesson): ?>
                                                <li style="display: flex; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--neutral-200);">
                                                    <div style="flex-grow: 1;">
                                                        <span class="card-desc">📄 <?= e($lesson->title) ?></span>
                                                    </div>
                                                    <?php if (isset($lesson->duration) && $lesson->duration): ?>
                                                        <span class="badge badge-default">
                                                            <?= e($lesson->duration) ?> min
                                                        </span>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="card card-content" style="margin-bottom: var(--space-8);">
                <?php if ($course->thumbnail): ?>
                    <img src="<?= url($course->thumbnail) ?>" alt="<?= e($course->title) ?>" style="width: 100%; height: auto; border-radius: var(--radius-lg); margin-bottom: var(--space-4);">
                <?php endif; ?>
                
                <?php
                $session = \App\Core\Application::getInstance()->getSession();
                $db = \App\Core\Application::getInstance()->getDatabase();
                $auth = new \App\Core\Auth($session, $db);

                // Check user role
                $isInstructor = $auth->hasRole(['super_admin', 'admin', 'program_manager', 'trainer']);
                $isLearner = $auth->hasRole(['learner']);
                ?>

                <?php if ($isInstructor): ?>
                    <!-- Instructor/Admin Actions -->
                    <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                        <a href="<?= url('/courses/' . $course->id . '/edit') ?>" class="btn btn-secondary">
                            ✏️ Edit Course
                        </a>
                        <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="btn btn-secondary">
                            🏗️ Course Builder
                        </a>
                        <?php if ($course->status === 'draft'): ?>
                            <form action="<?= url('/courses/' . $course->id . '/publish') ?>" method="POST" style="margin: 0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">
                                    🚀 Publish Course
                                </button>
                            </form>
                        <?php endif; ?>
                        <a href="<?= url('/enrollments/bulk-enroll/' . $course->id) ?>" class="btn btn-primary">
                            👥 Manage Enrollments
                        </a>
                    </div>
                <?php elseif ($isLearner): ?>
                    <!-- Learner Actions -->
                    <?php if ($isEnrolled): ?>
                        <a href="<?= url('/learn/course/' . $course->id) ?>" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-3);">
                            ▶️ Continue Learning
                        </a>
                    <?php elseif ($canEnroll && $course->status === 'published'): ?>
                        <form action="<?= url('/enrollments/enroll') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="course_id" value="<?= $course->id ?>">
                            <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-3);">
                                ➕ Enroll in Course
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Course Stats -->
            <div class="card card-content">
                <h6 class="card-title" style="margin-bottom: var(--space-4);">Course Information</h6>
                <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: var(--space-3);">
                    <li class="card-desc">
                        📚 <strong><?= count($modules) ?></strong> Module<?= count($modules) !== 1 ? 's' : '' ?>
                    </li>
                    <li class="card-desc">
                        📄 <strong><?= array_sum(array_map(fn($m) => count($m->lessons ?? []), $modules)) ?></strong> Lesson<?= array_sum(array_map(fn($m) => count($m->lessons ?? []), $modules)) !== 1 ? 's' : '' ?>
                    </li>
                    <?php if ($course->created_at): ?>
                        <li class="card-desc">
                            📅 Created: <?= date('M d, Y', strtotime($course->created_at)) ?>
                        </li>
                    <?php endif; ?>
                    <?php if ($course->updated_at && $course->updated_at !== $course->created_at): ?>
                        <li class="card-desc">
                            🔄 Updated: <?= date('M d, Y', strtotime($course->updated_at)) ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
