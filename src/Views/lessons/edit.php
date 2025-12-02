<?php $layout = 'layouts/main'; ?>

<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none px-3">
                    <svg class="bi me-2" width="16" height="16"><use xlink:href="#arrow-left"/></svg>
                    <span class="fs-6 text-muted">Back to Builder</span>
                </a>
                <hr>
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Lesson Content</span>
                </h6>
                <div class="d-grid gap-2 px-3 mt-3">
                    <button class="btn btn-outline-primary btn-sm text-start add-block-btn" data-type="text">
                        <svg class="feather me-2" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        Text Block
                    </button>
                    <button class="btn btn-outline-secondary btn-sm text-start add-block-btn" data-type="video">
                        <svg class="feather me-2" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                        Video Embed
                    </button>
                    <button class="btn btn-outline-secondary btn-sm text-start add-block-btn" data-type="image">
                        <svg class="feather me-2" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        Image
                    </button>
                    <!-- Future: Quiz, File -->
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Lesson: <?= e($lesson->title) ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="<?= url('/courses/' . $course->id . '/builder') ?>" class="btn btn-sm btn-outline-secondary">Done</a>
                </div>
            </div>

            <div id="lesson-editor" data-lesson-id="<?= $lesson->id ?>">
                <div id="blocks-container">
                    <?php if (empty($lesson->content_blocks)): ?>
                        <div class="text-center py-5 bg-light rounded border border-dashed" id="empty-state">
                            <p class="text-muted mb-3">This lesson has no content yet.</p>
                            <p class="text-muted small">Use the sidebar to add content blocks.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($lesson->content_blocks as $block): ?>
                            <div class="card mb-3 block-item" data-block-id="<?= $block->id ?>" data-type="<?= $block->type ?>">
                                <div class="card-header d-flex justify-content-between align-items-center bg-white py-1">
                                    <div class="d-flex align-items-center">
                                        <span class="drag-handle me-2 text-muted" style="cursor: move;">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                                        </span>
                                        <span class="badge bg-light text-dark border"><?= ucfirst($block->type) ?></span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-link text-danger delete-block-btn" data-id="<?= $block->id ?>">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </div>
                                <div class="card-body p-3">
                                    <?php if ($block->type === 'text'): ?>
                                        <div class="quill-editor" id="editor-<?= $block->id ?>"><?= $block->content ?></div>
                                    <?php elseif ($block->type === 'video'): ?>
                                        <div class="input-group mb-2">
                                            <span class="input-group-text">Video URL</span>
                                            <input type="text" class="form-control video-url-input" value="<?= e($block->getContent()['url'] ?? '') ?>" placeholder="YouTube or Vimeo URL">
                                            <button class="btn btn-outline-secondary save-video-btn" type="button">Update</button>
                                        </div>
                                        <div class="ratio ratio-16x9 video-preview bg-light d-flex align-items-center justify-content-center">
                                            <?php if (!empty($block->getContent()['url'])): ?>
                                                <iframe src="<?= e($block->getContent()['url']) ?>" allowfullscreen></iframe>
                                            <?php else: ?>
                                                <span class="text-muted">Enter a URL to preview</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif ($block->type === 'image'): ?>
                                        <div class="image-upload-container text-center p-3 border rounded bg-light">
                                            <?php $content = $block->getContent(); ?>
                                            <?php if (!empty($content['url'])): ?>
                                                <img src="<?= e($content['url']) ?>" class="img-fluid mb-2" style="max-height: 300px;">
                                                <div class="d-block">
                                                    <button class="btn btn-sm btn-outline-secondary change-image-btn">Change Image</button>
                                                </div>
                                            <?php else: ?>
                                                <div class="upload-placeholder">
                                                    <p class="text-muted mb-2">Upload an image</p>
                                                    <input type="file" class="form-control image-file-input d-none" accept="image/*">
                                                    <button class="btn btn-outline-primary upload-image-trigger">Select Image</button>
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" class="form-control image-file-input d-none" accept="image/*">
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
<script src="<?= asset('assets/js/lesson_editor.js') ?>"></script>
