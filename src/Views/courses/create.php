<?php $layout = 'layouts/main'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1 class="h3 mb-0">Create New Course</h1>
                </div>
                <div class="card-body">
                    <form action="<?= url('/courses') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= e(old('title')) ?>" required>
                            <div class="form-text">A clear and descriptive title for your course.</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="code" class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="code" name="code" value="<?= e(old('code')) ?>" required placeholder="e.g. CS101">
                            </div>
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>" <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>
                                            <?= e($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= e(old('description')) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Course Thumbnail</label>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            <div class="form-text">Recommended: 800x600px, JPG or PNG, max 5MB</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Visibility <span class="text-danger">*</span></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibility" id="vis_private" value="private" <?= old('visibility', 'private') === 'private' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vis_private">
                                    Private (Only enrolled users)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibility" id="vis_public" value="public" <?= old('visibility') === 'public' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vis_public">
                                    Public (Visible to everyone)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibility" id="vis_org" value="organization" <?= old('visibility') === 'organization' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vis_org">
                                    Organization (Visible to organization members)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= url('/courses') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
