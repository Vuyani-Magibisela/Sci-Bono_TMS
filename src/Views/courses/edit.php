<?php $layout = 'layouts/main'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Course Settings</span>
                </h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <svg class="feather feather-settings" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                            General Details
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/courses/' . $course->id . '/builder') ?>">
                            <svg class="feather feather-layers" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                            Curriculum Builder
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <svg class="feather feather-users" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            Students
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Course: <?= e($course->title) ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="<?= url('/courses/' . $course->id) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">Preview</a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="<?= url('/courses/' . $course->id) ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PUT">

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" value="<?= e(old('title', $course->title)) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="code" class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="code" name="code" value="<?= e(old('code', $course->code)) ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>" <?= old('category_id', $course->category_id) == $category['id'] ? 'selected' : '' ?>>
                                            <?= e($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="draft" <?= old('status', $course->status) === 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="published" <?= old('status', $course->status) === 'published' ? 'selected' : '' ?>>Published</option>
                                    <option value="archived" <?= old('status', $course->status) === 'archived' ? 'selected' : '' ?>>Archived</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="6"><?= e(old('description', $course->description)) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Course Thumbnail</label>
                            <?php if (!empty($course->thumbnail)): ?>
                                <div class="mb-2">
                                    <img src="<?= e($course->thumbnail) ?>" alt="Current thumbnail" style="max-width: 200px; max-height: 150px;" class="img-thumbnail">
                                    <p class="text-muted small mt-1">Current thumbnail</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            <div class="form-text">Recommended: 800x600px, JPG or PNG, max 5MB. Leave empty to keep current thumbnail.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Visibility <span class="text-danger">*</span></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibility" id="vis_private" value="private" <?= old('visibility', $course->visibility) === 'private' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vis_private">
                                    Private (Only enrolled users)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibility" id="vis_public" value="public" <?= old('visibility', $course->visibility) === 'public' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vis_public">
                                    Public (Visible to everyone)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibility" id="vis_org" value="organization" <?= old('visibility', $course->visibility) === 'organization' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vis_org">
                                    Organization (Visible to organization members)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-3">
                            <button type="button" class="btn btn-outline-danger" onclick="if(confirm('Are you sure you want to delete this course? This action cannot be undone.')) document.getElementById('delete-form').submit();">Delete Course</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>

                    <form id="delete-form" action="<?= url('/courses/' . $course->id) ?>" method="POST" style="display: none;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
