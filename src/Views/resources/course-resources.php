<?php $layout = 'layouts/main'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Course Resources</h1>
            <p class="text-muted"><?= e($course->title) ?></p>
        </div>

        <?php if ($canManage): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-upload me-2"></i>Upload Resource
            </button>
        <?php endif; ?>
    </div>

    <!-- Resources List -->
    <?php if (empty($resources)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No resources available for this course yet.
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($resources as $resource): ?>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <?php
                                    // Icon based on file type
                                    $icon = match($resource['file_type']) {
                                        'pdf' => 'fa-file-pdf text-danger',
                                        'doc', 'docx' => 'fa-file-word text-primary',
                                        'xls', 'xlsx' => 'fa-file-excel text-success',
                                        'ppt', 'pptx' => 'fa-file-powerpoint text-warning',
                                        'zip', 'rar' => 'fa-file-archive text-secondary',
                                        'mp4', 'avi', 'mov' => 'fa-file-video text-info',
                                        default => 'fa-file text-muted'
                                    };
                                    ?>
                                    <i class="fas <?= $icon ?> fa-3x"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1"><?= e($resource['title']) ?></h5>
                                    <p class="text-muted small mb-2">
                                        <?= formatBytes($resource['file_size']) ?> •
                                        <?= $resource['download_count'] ?? 0 ?> downloads
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="<?= url('/resources/' . $resource['id'] . '/download') ?>"
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                        <?php if ($canManage): ?>
                                            <button class="btn btn-sm btn-danger"
                                                    onclick="deleteResource(<?= $resource['id'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Upload Modal -->
<?php if ($canManage): ?>
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= url('/resources') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="course_id" value="<?= $course->id ?>">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Resource Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" name="file" class="form-control" required>
                        <small class="text-muted">Max size: 20MB</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Associated Lesson (Optional)</label>
                        <select name="lesson_id" class="form-select">
                            <option value="">Course-level resource</option>
                            <?php foreach ($lessons as $lesson): ?>
                                <option value="<?= $lesson['id'] ?>">
                                    <?= e($lesson['module_title']) ?> - <?= e($lesson['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function deleteResource(id) {
    if (!confirm('Are you sure you want to delete this resource?')) return;

    fetch(`/resources/${id}/delete`, {
        method: 'POST',
        headers: {
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to delete resource');
        }
    });
}
</script>
