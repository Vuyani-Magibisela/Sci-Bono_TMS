<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div style="display: flex; gap: var(--space-8);">
        <!-- Sidebar Navigation -->
        <aside class="card card-content" style="width: 280px; flex-shrink: 0;">
            <div style="position: sticky; top: var(--space-8);">
                <h6 style="font-size: var(--text-sm); font-weight: var(--font-semibold); color: var(--neutral-600); margin-bottom: var(--space-3);">
                    Course Settings
                </h6>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: var(--space-2);">
                        <a class="ds-nav-link active" href="#" style="display: flex; align-items: center; gap: var(--space-2);">
                            ⚙️ General Details
                        </a>
                    </li>
                    <li style="margin-bottom: var(--space-2);">
                        <a class="ds-nav-link" href="<?= url('/courses/' . $course->id . '/builder') ?>" style="display: flex; align-items: center; gap: var(--space-2);">
                            🏗️ Curriculum Builder
                        </a>
                    </li>
                    <li style="margin-bottom: var(--space-2);">
                        <a class="ds-nav-link" href="#" style="display: flex; align-items: center; gap: var(--space-2);">
                            🧑‍🎓 Students
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main style="flex-grow: 1;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6); padding-bottom: var(--space-4); border-bottom: 1px solid var(--neutral-200);">
                <h1 class="ds-section-title">Edit Course: <?= e($course->title) ?></h1>
                <div style="display: flex; gap: var(--space-2);">
                    <a href="<?= url('/courses/' . $course->id) ?>" class="btn btn-secondary" target="_blank">Preview</a>
                </div>
            </div>

            <div class="card card-content">
                <form action="<?= url('/courses/' . $course->id) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-6); margin-bottom: var(--space-6);">
                        <div class="form-group">
                            <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-input" id="title" name="title" value="<?= e(old('title', $course->title)) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="code" class="form-label">Course Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-input" id="code" name="code" value="<?= e(old('code', $course->code)) ?>" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6); margin-bottom: var(--space-6);">
                        <div class="form-group">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-input form-select" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" <?= old('category_id', $course->category_id) == $category['id'] ? 'selected' : '' ?>>
                                        <?= e($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-input form-select" id="status" name="status" required>
                                <option value="draft" <?= old('status', $course->status) === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= old('status', $course->status) === 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="archived" <?= old('status', $course->status) === 'archived' ? 'selected' : '' ?>>Archived</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-6);">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-input form-textarea" id="description" name="description" rows="6"><?= e(old('description', $course->description)) ?></textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-6);">
                        <label for="thumbnail" class="form-label">Course Thumbnail</label>
                        <?php if (!empty($course->thumbnail)): ?>
                            <div style="margin-bottom: var(--space-4);">
                                <img src="<?= e($course->thumbnail) ?>" alt="Current thumbnail" style="max-width: 200px; max-height: 150px; border-radius: var(--radius-md); border: 1px solid var(--neutral-200);">
                                <p style="font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-1);">Current thumbnail</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-input" id="thumbnail" name="thumbnail" accept="image/*">
                        <p style="font-size: var(--text-sm); color: var(--neutral-600); margin-top: var(--space-2);">Recommended: 800x600px, JPG or PNG, max 5MB. Leave empty to keep current thumbnail.</p>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-8);">
                        <label class="form-label">Visibility <span class="text-danger">*</span></label>
                        <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-2);">
                            <label class="form-checkbox-group">
                                <input class="form-checkbox" type="radio" name="visibility" id="vis_private" value="private" <?= old('visibility', $course->visibility) === 'private' ? 'checked' : '' ?>>
                                <span>Private (Only enrolled users)</span>
                            </label>
                            <label class="form-checkbox-group">
                                <input class="form-checkbox" type="radio" name="visibility" id="vis_public" value="public" <?= old('visibility', $course->visibility) === 'public' ? 'checked' : '' ?>>
                                <span>Public (Visible to everyone)</span>
                            </label>
                            <label class="form-checkbox-group">
                                <input class="form-checkbox" type="radio" name="visibility" id="vis_org" value="organization" <?= old('visibility', $course->visibility) === 'organization' ? 'checked' : '' ?>>
                                <span>Organization (Visible to organization members)</span>
                            </label>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--neutral-200); padding-top: var(--space-4);">
                        <button type="button" class="btn btn-danger" onclick="if(confirm('Are you sure you want to delete this course? This action cannot be undone.')) document.getElementById('delete-form').submit();">Delete Course</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>

                <form id="delete-form" action="<?= url('/courses/' . $course->id) ?>" method="POST" style="display: none;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                </form>
            </div>
        </main>
    </div>
</div>
