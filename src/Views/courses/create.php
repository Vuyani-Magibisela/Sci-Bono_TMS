<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card card-content">
            <h1 class="card-title" style="margin-bottom: var(--space-6);">Create New Course</h1>
            
            <form action="<?= url('/courses') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-input" id="title" name="title" value="<?= e(old('title')) ?>" required>
                    <p class="card-desc" style="margin-top: var(--space-2);">A clear and descriptive title for your course.</p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label for="code" class="form-label">Course Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-input" id="code" name="code" value="<?= e(old('code')) ?>" required placeholder="e.g. CS101">
                    </div>
                    <div class="form-group">
                        <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-input form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>
                                    <?= e($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-input form-textarea" id="description" name="description" rows="4"><?= e(old('description')) ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="thumbnail" class="form-label">Course Thumbnail</label>
                    <input type="file" class="form-input" id="thumbnail" name="thumbnail" accept="image/*">
                    <p class="card-desc" style="margin-top: var(--space-2);">Recommended: 800x600px, JPG or PNG, max 5MB</p>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-8);">
                    <label class="form-label">Visibility <span class="text-danger">*</span></label>
                    <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-2);">
                        <label class="form-checkbox-group">
                            <input class="form-checkbox" type="radio" name="visibility" id="vis_private" value="private" <?= old('visibility', 'private') === 'private' ? 'checked' : '' ?>>
                            <span>Private (Only enrolled users)</span>
                        </label>
                        <label class="form-checkbox-group">
                            <input class="form-checkbox" type="radio" name="visibility" id="vis_public" value="public" <?= old('visibility') === 'public' ? 'checked' : '' ?>>
                            <span>Public (Visible to everyone)</span>
                        </label>
                        <label class="form-checkbox-group">
                            <input class="form-checkbox" type="radio" name="visibility" id="vis_org" value="organization" <?= old('visibility') === 'organization' ? 'checked' : '' ?>>
                            <span>Organization (Visible to organization members)</span>
                        </label>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: var(--space-4);">
                    <a href="<?= url('/courses') ?>" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Course</button>
                </div>
            </form>
        </div>
    </div>
</div>
