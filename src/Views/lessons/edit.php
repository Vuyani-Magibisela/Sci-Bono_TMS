<?php $layout = 'layouts/main'; ?>

<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div style="display: flex; gap: var(--space-8);">
        <!-- Sidebar Navigation -->
        <aside class="card card-content" style="width: 280px; flex-shrink: 0;">
            <div style="position: sticky; top: var(--space-8);">
                <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="ds-nav-link" style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-4);">
                    ← Back to Builder
                </a>
                <hr style="border-color: var(--neutral-200); margin: var(--space-4) 0;">
                <h6 style="font-size: var(--text-sm); font-weight: var(--font-semibold); color: var(--neutral-600); margin-bottom: var(--space-3);">
                    Lesson Content
                </h6>
                <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-3);">
                    <button class="btn btn-secondary add-block-btn" data-type="text">
                        📝 Text Block
                    </button>
                    <button class="btn btn-secondary add-block-btn" data-type="video">
                        📹 Video Embed
                    </button>
                    <button class="btn btn-secondary add-block-btn" data-type="image">
                        🖼️ Image
                    </button>
                    <!-- Future: Quiz, File -->
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main style="flex-grow: 1;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6); padding-bottom: var(--space-4); border-bottom: 1px solid var(--neutral-200);">
                <h1 class="ds-section-title">Edit Lesson: <?= e($lesson->title) ?></h1>
                <div style="display: flex; gap: var(--space-2);">
                    <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="btn btn-secondary">Done</a>
                </div>
            </div>

            <div id="lesson-editor" data-lesson-id="<?= $lesson->id ?>">
                <div id="blocks-container">
                    <?php if (empty($lesson->content_blocks)): ?>
                        <div class="card card-content" style="text-align: center; padding: var(--space-8); border-style: dashed; border-color: var(--neutral-300);">
                            <p class="card-desc" style="margin-bottom: var(--space-3);">This lesson has no content yet.</p>
                            <p class="card-desc">Use the sidebar to add content blocks.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($lesson->content_blocks as $block): ?>
                            <div class="card card-content block-item" style="margin-bottom: var(--space-4);" data-block-id="<?= $block->id ?>" data-type="<?= $block->type ?>">
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: var(--space-3); margin-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                                    <div style="display: flex; align-items: center; gap: var(--space-2);">
                                        <span class="drag-handle" style="cursor: grab; color: var(--neutral-500);">
                                            ☰
                                        </span>
                                        <span class="badge badge-default"><?= ucfirst($block->type) ?></span>
                                    </div>
                                    <button type="button" class="btn btn-icon btn-ghost delete-block-btn" data-id="<?= $block->id ?>">
                                        🗑️
                                    </button>
                                </div>
                                <div style="padding: var(--space-3);">
                                    <?php if ($block->type === 'text'): ?>
                                        <div class="quill-editor" id="editor-<?= $block->id ?>"><?= $block->content ?></div>
                                    <?php elseif ($block->type === 'video'): ?>
                                        <div class="form-group" style="margin-bottom: var(--space-4);">
                                            <label class="form-label">Video URL</label>
                                            <div style="display: flex; gap: var(--space-2);">
                                                <input type="text" class="form-input video-url-input" value="<?= e($block->getContent()['url'] ?? '') ?>" placeholder="YouTube or Vimeo URL">
                                                <button class="btn btn-secondary save-video-btn" type="button">Update</button>
                                            </div>
                                        </div>
                                        <div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; background-color: var(--neutral-100); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; color: var(--neutral-500);">
                                            <?php if (!empty($block->getContent()['url'])): ?>
                                                <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" src="<?= e($block->getContent()['url']) ?>" allowfullscreen></iframe>
                                            <?php else: ?>
                                                <span>Enter a URL to preview</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif ($block->type === 'image'): ?>
                                        <div style="text-align: center; padding: var(--space-4); border: 1px dashed var(--neutral-300); border-radius: var(--radius-lg); background-color: var(--neutral-50);">
                                            <?php $content = $block->getContent(); ?>
                                            <?php if (!empty($content['url'])): ?>
                                                <img src="<?= e($content['url']) ?>" style="max-height: 300px; max-width: 100%; border-radius: var(--radius-md); margin-bottom: var(--space-3);">
                                                <div style="display: block;">
                                                    <button class="btn btn-secondary btn-sm change-image-btn">Change Image</button>
                                                </div>
                                            <?php else: ?>
                                                <div class="upload-placeholder">
                                                    <p class="card-desc" style="margin-bottom: var(--space-2);">Upload an image</p>
                                                    <input type="file" class="form-input image-file-input" accept="image/*" style="display: none;">
                                                    <button class="btn btn-primary upload-image-trigger">Select Image</button>
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" class="form-input image-file-input" accept="image/*" style="display: none;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script>
    // Set base URL for lesson editor (without trailing slash)
    window.BASE_URL = '<?= rtrim(url(''), '/') ?>';
</script>
<script src="<?= asset('js/lesson_editor.js') ?>"></script>
