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
                        <a class="nav-link" href="<?= url('/courses/' . $course->id . '/edit') ?>">
                            <svg class="feather feather-settings" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                            General Details
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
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
                <h1 class="h2">Curriculum Builder: <?= e($course->title) ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                        <svg class="icon icon-sm" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Module
                    </button>
                </div>
            </div>

            <div id="course-builder" data-course-id="<?= $course->id ?>">
                <?php if (empty($modules)): ?>
                    <div class="text-center py-5 bg-light rounded border border-dashed">
                        <p class="text-muted mb-3">No modules yet. Start by adding a module to organize your lessons.</p>
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                            Add First Module
                        </button>
                    </div>
                <?php else: ?>
                    <div class="modules-list" id="modules-container">
                        <?php foreach ($modules as $module): ?>
                            <div class="card mb-3 module-item" data-module-id="<?= $module->id ?>">
                                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                                    <div class="d-flex align-items-center">
                                        <span class="drag-handle me-3 text-muted" style="cursor: move;">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                                        </span>
                                        <h5 class="mb-0 module-title"><?= e($module->title) ?></h5>
                                    </div>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary edit-module-btn" data-id="<?= $module->id ?>" data-title="<?= e($module->title) ?>">Edit</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-module-btn" data-id="<?= $module->id ?>">Delete</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary add-lesson-btn" data-module-id="<?= $module->id ?>" data-bs-toggle="modal" data-bs-target="#addLessonModal">Add Lesson</button>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush lessons-list" id="lessons-module-<?= $module->id ?>" data-module-id="<?= $module->id ?>">
                                        <?php foreach ($module->lessons as $lesson): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center lesson-item" data-lesson-id="<?= $lesson->id ?>">
                                                <div class="d-flex align-items-center">
                                                    <span class="drag-handle me-3 text-muted" style="cursor: move;">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                                                    </span>
                                                    <span class="me-2 text-muted">
                                                        <svg class="feather" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <?php if ($lesson->type === 'video'): ?>
                                                                <circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon>
                                                            <?php elseif ($lesson->type === 'quiz'): ?>
                                                                <circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line>
                                                            <?php else: ?>
                                                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                                            <?php endif; ?>
                                                        </svg>
                                                    </span>
                                                    <span class="lesson-title"><?= e($lesson->title) ?></span>
                                                    <?php if ($lesson->is_preview): ?>
                                                        <span class="badge bg-success ms-2" style="font-size: 0.6em;">Free Preview</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-link text-secondary edit-lesson-btn" data-id="<?= $lesson->id ?>" data-title="<?= e($lesson->title) ?>" data-type="<?= $lesson->type ?>" data-preview="<?= $lesson->is_preview ?>">Edit</button>
                                                    <button type="button" class="btn btn-sm btn-link text-danger delete-lesson-btn" data-id="<?= $lesson->id ?>">Delete</button>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                        <?php if (empty($module->lessons)): ?>
                                            <li class="list-group-item text-center text-muted small py-3 no-lessons-placeholder">
                                                No lessons in this module.
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Course Resources Section -->
            <div class="mt-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Course Resources</h3>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadResourceModal">
                        <svg class="icon icon-sm" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        Upload Resource
                    </button>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div id="resources-list">
                            <!-- Resources will be loaded here via JavaScript -->
                            <div class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2 mb-0 small">Loading resources...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Add Module Modal -->
<div class="modal fade" id="addModuleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Module</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addModuleForm">
                    <input type="hidden" name="course_id" value="<?= $course->id ?>">
                    <div class="mb-3">
                        <label class="form-label">Module Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveModuleBtn">Add Module</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Module Modal -->
<div class="modal fade" id="editModuleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Module</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editModuleForm">
                    <input type="hidden" name="id" id="edit_module_id">
                    <div class="mb-3">
                        <label class="form-label">Module Title</label>
                        <input type="text" class="form-control" name="title" id="edit_module_title" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateModuleBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Lesson Modal -->
<div class="modal fade" id="addLessonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addLessonForm">
                    <input type="hidden" name="module_id" id="add_lesson_module_id">
                    <div class="mb-3">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type">
                            <option value="text">Text / Article</option>
                            <option value="video">Video</option>
                            <option value="quiz">Quiz</option>
                            <option value="assignment">Assignment</option>
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_preview" id="add_is_preview">
                        <label class="form-check-label" for="add_is_preview">
                            Allow as Free Preview
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveLessonBtn">Add Lesson</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Lesson Modal -->
<div class="modal fade" id="editLessonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editLessonForm">
                    <input type="hidden" name="id" id="edit_lesson_id">
                    <div class="mb-3">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-control" name="title" id="edit_lesson_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type" id="edit_lesson_type">
                            <option value="text">Text / Article</option>
                            <option value="video">Video</option>
                            <option value="quiz">Quiz</option>
                            <option value="assignment">Assignment</option>
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_preview" id="edit_is_preview">
                        <label class="form-check-label" for="edit_is_preview">
                            Allow as Free Preview
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateLessonBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Resource Modal -->
<div class="modal fade" id="uploadResourceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Course Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="uploadResourceForm" enctype="multipart/form-data">
                    <input type="hidden" name="course_id" value="<?= $course->id ?>">
                    <div class="mb-3">
                        <label class="form-label">Resource Title</label>
                        <input type="text" class="form-control" name="title" required>
                        <small class="form-text text-muted">Give this resource a descriptive name</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" class="form-control" name="file" id="resource_file" required>
                        <small class="form-text text-muted">
                            Allowed: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, MP4, MP3 (Max: 100MB for videos, 20MB for documents)
                        </small>
                    </div>
                    <div id="upload-progress" class="mb-3" style="display: none;">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">Uploading...</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="uploadResourceBtn">Upload</button>
            </div>
        </div>
    </div>
</div>

<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script src="<?= asset('assets/js/course_builder.js') ?>"></script>
