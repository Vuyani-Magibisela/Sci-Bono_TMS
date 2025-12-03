<?php $layout = 'layouts/main'; ?>

<div class="container py-4">
    <!-- Course Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= url('/courses') ?>">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($course->title) ?></li>
                </ol>
            </nav>

            <h1 class="h2 mb-3"><?= e($course->title) ?></h1>

            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge bg-<?= $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'secondary') ?>">
                    <?= ucfirst(e($course->status)) ?>
                </span>
                <?php if ($course->category_name): ?>
                    <span class="text-muted">
                        <i class="fas fa-folder me-1"></i>
                        <?= e($course->category_name) ?>
                    </span>
                <?php endif; ?>
                <?php if ($course->duration): ?>
                    <span class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        <?= e($course->duration) ?> hours
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($course->description): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">About This Course</h5>
                        <p class="card-text"><?= nl2br(e($course->description)) ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <?php if ($course->thumbnail): ?>
                    <img src="<?= url($course->thumbnail) ?>" class="card-img-top" alt="<?= e($course->title) ?>">
                <?php endif; ?>
                <div class="card-body">
                    <?php if ($isEnrolled): ?>
                        <a href="<?= url('/learn/course/' . $course->id) ?>" class="btn btn-success w-100 mb-2">
                            <i class="fas fa-play-circle me-2"></i>
                            Continue Learning
                        </a>
                    <?php elseif ($canEnroll): ?>
                        <form action="<?= url('/enrollments/enroll') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="course_id" value="<?= $course->id ?>">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-user-plus me-2"></i>
                                Enroll in Course
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php
                    // Check if user has admin or trainer role
                    $session = \App\Core\Application::getInstance()->getSession();
                    $db = \App\Core\Application::getInstance()->getDatabase();
                    $auth = new \App\Core\Auth($session, $db);
                    if ($auth->hasRole(['admin', 'trainer'])):
                    ?>
                        <div class="d-grid gap-2">
                            <a href="<?= url('/courses/' . $course->id . '/edit') ?>" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-2"></i>
                                Edit Course
                            </a>
                            <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-tools me-2"></i>
                                Course Builder
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Course Stats -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title mb-3">Course Information</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-book text-primary me-2"></i>
                            <strong><?= count($modules) ?></strong> Module<?= count($modules) !== 1 ? 's' : '' ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            <strong><?= array_sum(array_map(fn($m) => count($m->lessons ?? []), $modules)) ?></strong> Lesson<?= array_sum(array_map(fn($m) => count($m->lessons ?? []), $modules)) !== 1 ? 's' : '' ?>
                        </li>
                        <?php if ($course->created_at): ?>
                            <li class="mb-2">
                                <i class="fas fa-calendar text-primary me-2"></i>
                                Created: <?= date('M d, Y', strtotime($course->created_at)) ?>
                            </li>
                        <?php endif; ?>
                        <?php if ($course->updated_at && $course->updated_at !== $course->created_at): ?>
                            <li class="mb-0">
                                <i class="fas fa-sync text-primary me-2"></i>
                                Updated: <?= date('M d, Y', strtotime($course->updated_at)) ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Course Content</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($modules)): ?>
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <p class="mb-0">No modules have been added to this course yet.</p>
                            <?php
                            $session = \App\Core\Application::getInstance()->getSession();
                            $db = \App\Core\Application::getInstance()->getDatabase();
                            $auth = new \App\Core\Auth($session, $db);
                            if ($auth->hasRole(['admin', 'trainer'])):
                            ?>
                                <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="btn btn-primary mt-3">
                                    Add Content
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="accordion" id="courseModules">
                            <?php foreach ($modules as $index => $module): ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?= $module->id ?>">
                                        <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?>" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse<?= $module->id ?>"
                                                aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $module->id ?>">
                                            <div class="d-flex align-items-center w-100">
                                                <div class="flex-grow-1">
                                                    <strong>Module <?= $module->order_index ?>:</strong> <?= e($module->title) ?>
                                                </div>
                                                <div class="text-muted small me-3">
                                                    <?= count($module->lessons ?? []) ?> lesson<?= count($module->lessons ?? []) !== 1 ? 's' : '' ?>
                                                </div>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $module->id ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                                         aria-labelledby="heading<?= $module->id ?>" data-bs-parent="#courseModules">
                                        <div class="accordion-body">
                                            <?php if (!empty($module->description)): ?>
                                                <p class="text-muted mb-3"><?= e($module->description) ?></p>
                                            <?php endif; ?>

                                            <?php if (empty($module->lessons)): ?>
                                                <p class="text-muted small mb-0">No lessons in this module yet.</p>
                                            <?php else: ?>
                                                <ul class="list-group list-group-flush">
                                                    <?php foreach ($module->lessons as $lesson): ?>
                                                        <li class="list-group-item d-flex align-items-center">
                                                            <div class="flex-grow-1">
                                                                <i class="fas fa-file-alt text-muted me-2"></i>
                                                                <?= e($lesson->title) ?>
                                                            </div>
                                                            <?php if ($lesson->duration): ?>
                                                                <span class="badge bg-light text-dark">
                                                                    <?= e($lesson->duration) ?> min
                                                                </span>
                                                            <?php endif; ?>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
