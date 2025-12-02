<?php $layout = 'layouts/main'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Courses</h1>
            <p class="text-muted">Manage your training courses</p>
        </div>
        <a href="<?= url('/courses/create') ?>" class="btn btn-primary">
            <svg class="icon" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create New Course
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= url('/courses') ?>" method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Search courses..." value="<?= e($filters['search']) ?>">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= $filters['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="draft" <?= $filters['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Course Grid -->
    <?php if (empty($courses)): ?>
        <div class="text-center py-5">
            <div class="text-muted mb-3">
                <svg class="icon" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h3>No courses found</h3>
            <p class="text-muted">Try adjusting your filters or create a new course.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-4">
                    <div class="card h-100 course-card">
                        <div class="course-thumbnail">
                            <img src="<?= $course->getThumbnailUrl() ?>" alt="<?= e($course->title) ?>" class="card-img-top">
                            <span class="badge bg-<?= $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'secondary') ?> course-status">
                                <?= ucfirst($course->status) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-info text-dark"><?= e($course->category_name ?? 'Uncategorized') ?></span>
                                <small class="text-muted"><?= e($course->code) ?></small>
                            </div>
                            <h5 class="card-title text-truncate" title="<?= e($course->title) ?>">
                                <a href="<?= url('/courses/' . $course->id . '/edit') ?>" class="text-decoration-none text-dark">
                                    <?= e($course->title) ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted small text-truncate-2">
                                <?= e(str_limit($course->description ?? 'No description provided.', 100)) ?>
                            </p>
                            
                            <div class="course-meta d-flex justify-content-between text-muted small mt-3">
                                <span>
                                    <svg class="icon icon-sm" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    <?= $course->modules_count ?> Modules
                                </span>
                                <span>
                                    <svg class="icon icon-sm" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    <?= $course->lessons_count ?> Lessons
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">By <?= e($course->instructor_name) ?></small>
                                <div class="btn-group">
                                    <a href="<?= url('/courses/' . $course->id . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="<?= url('/courses/' . $course->id) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">Preview</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                            <a class="page-link" href="<?= url('/courses?page=' . $i . '&' . http_build_query($filters)) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
.course-thumbnail {
    height: 160px;
    overflow: hidden;
    position: relative;
    background-color: #f8f9fa;
}
.course-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.course-status {
    position: absolute;
    top: 10px;
    right: 10px;
}
.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
