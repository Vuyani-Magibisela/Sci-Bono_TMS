<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title">Courses</h1>
            <p class="ds-section-desc">Manage your training courses</p>
        </div>
        <?php if (auth()->hasRole([ROLE_SUPER_ADMIN, ROLE_ADMIN, ROLE_TRAINER])): ?>
        <a href="<?= url('/courses/create') ?>" class="btn btn-primary">
            <svg class="icon" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create New Course
        </a>
        <?php endif; ?>
    </div>

    <!-- Filters -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <form action="<?= url('/courses') ?>" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4);">
            <div>
                <input type="text" name="q" class="form-input" placeholder="Search courses..." value="<?= e($filters['search']) ?>">
            </div>
            <div>
                <select name="category" class="form-input form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" <?= $filters['category_id'] == $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <select name="status" class="form-input form-select">
                    <option value="">All Statuses</option>
                    <option value="draft" <?= $filters['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-secondary" style="width: 100%;">Filter</button>
            </div>
        </form>
    </div>

    <!-- Course Grid -->
    <?php if (empty($courses)): ?>
        <div class="card card-content" style="text-align: center; padding: var(--space-8);">
            <div style="color: var(--neutral-400); margin-bottom: var(--space-4);">
                <svg class="icon" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h3 class="card-title">No courses found</h3>
            <p class="card-desc">Try adjusting your filters or create a new course.</p>
        </div>
    <?php else: ?>
        <div class="ds-card-grid">
            <?php foreach ($courses as $course): ?>
                <div class="card card-content">
                    <div style="height: 160px; overflow: hidden; position: relative; background-color: var(--neutral-100); border-radius: var(--radius-lg);">
                        <img src="<?= $course->getThumbnailUrl() ?>" alt="<?= e($course->title) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <span class="badge badge-<?= $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'default') ?>" style="position: absolute; top: var(--space-3); right: var(--space-3);">
                            <?= ucfirst($course->status) ?>
                        </span>
                    </div>
                    <div style="padding: var(--space-4) 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-2);">
                            <span class="badge badge-primary"><?= e($course->category_name ?? 'Uncategorized') ?></span>
                            <small style="color: var(--neutral-500); font-size: var(--text-xs);"><?= e($course->code) ?></small>
                        </div>
                        <h3 class="card-title" style="margin-bottom: var(--space-2);">
                            <a href="<?= url('/courses/' . $course->id . '/edit') ?>" style="text-decoration: none; color: inherit;">
                                <?= e($course->title) ?>
                            </a>
                        </h3>
                        <p class="card-desc" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= e(str_limit($course->description ?? 'No description provided.', 100)) ?>
                        </p>
                        
                        <div style="display: flex; justify-content: space-between; font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-4);">
                            <span>
                                <svg class="icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                <?= $course->modules_count ?> Modules
                            </span>
                            <span>
                                <svg class="icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <?= $course->lessons_count ?> Lessons
                            </span>
                        </div>
                    </div>
                    <div style="border-top: 1px solid var(--neutral-200); padding-top: var(--space-4); margin-top: var(--space-4); display: flex; justify-content: space-between; align-items: center;">
                        <small style="color: var(--neutral-600); font-size: var(--text-sm);">By <?= e($course->instructor_name) ?></small>
                        <div style="display: flex; gap: var(--space-2);">
                            <?php if (auth()->check()): ?>
                                <?php if (auth()->hasRole([ROLE_SUPER_ADMIN, ROLE_ADMIN, ROLE_TRAINER])): ?>
                                    <a href="<?= url('/courses/' . $course->id . '/edit') ?>" class="btn btn-sm btn-secondary">Edit</a>
                                    <a href="<?= url('/courses/' . $course->id) ?>" class="btn btn-sm btn-secondary" target="_blank">Preview</a>
                                <?php else: ?>
                                    <?php if ($course->is_enrolled): ?>
                                        <a href="<?= url('/learn/course/' . $course->id) ?>" class="btn btn-sm btn-primary">Go to Course</a>
                                    <?php else: ?>
                                        <a href="<?= url('/courses/' . $course->id) ?>" class="btn btn-sm btn-secondary">View Course</a>
                                        <form method="POST" action="<?= url('/enrollments/enroll') ?>" style="display: inline;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="course_id" value="<?= $course->id ?>">
                                            <button type="submit" class="btn btn-sm btn-primary">Enroll</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="<?= url('/courses/' . $course->id) ?>" class="btn btn-sm btn-secondary">View Details</a>
                                <a href="<?= url('/auth/login') ?>" class="btn btn-sm btn-primary">Login to Enroll</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <nav style="margin-top: var(--space-8);">
                <ul style="display: flex; justify-content: center; list-style: none; padding: 0;">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li style="margin: 0 var(--space-1);">
                            <a class="ds-nav-link <?= $i == $pagination['current_page'] ? 'active' : '' ?>" href="<?= url('/courses?page=' . $i . '&' . http_build_query($filters)) ?>" style="padding: var(--space-2) var(--space-3);">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
