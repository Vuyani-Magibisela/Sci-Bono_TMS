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
                        <a class="ds-nav-link" href="<?= url('/courses/' . $course->id . '/edit') ?>" style="display: flex; align-items: center; gap: var(--space-2);">
                            ⚙️ General Details
                        </a>
                    </li>
                    <li style="margin-bottom: var(--space-2);">
                        <a class="ds-nav-link active" href="#" style="display: flex; align-items: center; gap: var(--space-2);">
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
                <h1 class="ds-section-title">Curriculum Builder: <?= e($course->title) ?></h1>
                <div style="display: flex; gap: var(--space-2);">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                        ➕ Add Module
                    </button>
                </div>
            </div>

            <div id="course-builder" data-course-id="<?= $course->id ?>">
                <?php if (empty($modules)): ?>
                    <div class="card card-content" style="text-align: center; padding: var(--space-8); border-style: dashed; border-color: var(--neutral-300);">
                        <p class="card-desc" style="margin-bottom: var(--space-3);">No modules yet. Start by adding a module to organize your lessons.</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                            Add First Module
                        </button>
                    </div>
                <?php else: ?>
                    <div class="modules-list" id="modules-container">
                        <?php foreach ($modules as $module): ?>
                            <div class="card card-content" style="margin-bottom: var(--space-4);" data-module-id="<?= $module->id ?>">
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: var(--space-3); margin-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                                    <div style="display: flex; align-items: center; gap: var(--space-3);">
                                        <span class="drag-handle" style="cursor: grab; color: var(--neutral-500);">
                                            ☰
                                        </span>
                                        <h3 class="card-title"><?= e($module->title) ?></h3>
                                    </div>
                                    <div style="display: flex; gap: var(--space-2);">
                                        <button type="button" class="btn btn-sm btn-secondary edit-module-btn" data-id="<?= $module->id ?>" data-title="<?= e($module->title) ?>">Edit</button>
                                        <button type="button" class="btn btn-sm btn-danger delete-module-btn" data-id="<?= $module->id ?>">Delete</button>
                                        <button type="button" class="btn btn-sm btn-primary add-lesson-btn" data-module-id="<?= $module->id ?>" data-bs-toggle="modal" data-bs-target="#addLessonModal">Add Lesson</button>
                                    </div>
                                </div>
                                <div style="padding-top: var(--space-3);">
                                    <ul style="list-style: none; padding: 0;" class="lessons-list" id="lessons-module-<?= $module->id ?>" data-module-id="<?= $module->id ?>">
                                        <?php foreach ($module->lessons as $lesson): ?>
                                            <li class="card card-content" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-2);" data-lesson-id="<?= $lesson->id ?>">
                                                <div style="display: flex; align-items: center; gap: var(--space-3);">
                                                    <span class="drag-handle" style="cursor: grab; color: var(--neutral-500);">
                                                        ☰
                                                    </span>
                                                    <span style="font-size: var(--text-base); color: var(--neutral-700); margin-right: var(--space-2);">
                                                        <?php if ($lesson->type === 'video'): ?>
                                                            ▶️
                                                        <?php elseif ($lesson->type === 'quiz'): ?>
                                                            ❓
                                                        <?php else: ?>
                                                            📄
                                                        <?php endif; ?>
                                                    </span>
                                                    <span class="card-desc"><?= e($lesson->title) ?></span>
                                                    <?php if ($lesson->is_preview): ?>
                                                        <span class="badge badge-success" style="margin-left: var(--space-2);">Free Preview</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="display: flex; gap: var(--space-2);">
                                                    <button type="button" class="btn btn-sm btn-secondary edit-lesson-btn" data-id="<?= $lesson->id ?>" data-title="<?= e($lesson->title) ?>" data-type="<?= $lesson->type ?>" data-preview="<?= $lesson->is_preview ?>">Edit</button>
                                                    <button type="button" class="btn btn-sm btn-danger delete-lesson-btn" data-id="<?= $lesson->id ?>">Delete</button>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                        <?php if (empty($module->lessons)): ?>
                                            <li class="card card-content" style="text-align: center; color: var(--neutral-600); font-size: var(--text-sm); padding: var(--space-3);">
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
            <div style="margin-top: var(--space-8);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
                    <h3 class="ds-section-title">Course Resources</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadResourceModal">
                        ⬆️ Upload Resource
                    </button>
                </div>

                <div class="card card-content">
                    <div id="resources-list">
                        <!-- Resources will be loaded here via JavaScript -->
                        <div style="text-align: center; padding: var(--space-6); color: var(--neutral-600);">
                            <div style="margin-bottom: var(--space-3);">Loading...</div>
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
        <div class="card card-content" style="border: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) var(--space-6); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin-bottom: 0;">Add New Module</h5>
                <button type="button" class="btn btn-icon btn-ghost" data-bs-dismiss="modal">❌</button>
            </div>
            <div style="padding: var(--space-6);">
                <form id="addModuleForm">
                    <input type="hidden" name="course_id" value="<?= $course->id ?>">
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Module Title</label>
                        <input type="text" class="form-input" name="title" required>
                    </div>
                </form>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: var(--space-3); padding: var(--space-4) var(--space-6); border-top: 1px solid var(--neutral-200);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveModuleBtn">Add Module</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Module Modal -->
<div class="modal fade" id="editModuleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="card card-content" style="border: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) var(--space-6); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin-bottom: 0;">Edit Module</h5>
                <button type="button" class="btn btn-icon btn-ghost" data-bs-dismiss="modal">❌</button>
            </div>
            <div style="padding: var(--space-6);">
                <form id="editModuleForm">
                    <input type="hidden" name="id" id="edit_module_id">
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Module Title</label>
                        <input type="text" class="form-input" name="title" id="edit_module_title" required>
                    </div>
                </form>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: var(--space-3); padding: var(--space-4) var(--space-6); border-top: 1px solid var(--neutral-200);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateModuleBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Lesson Modal -->
<div class="modal fade" id="addLessonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="card card-content" style="border: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) var(--space-6); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin-bottom: 0;">Add New Lesson</h5>
                <button type="button" class="btn btn-icon btn-ghost" data-bs-dismiss="modal">❌</button>
            </div>
            <div style="padding: var(--space-6);">
                <form id="addLessonForm">
                    <input type="hidden" name="module_id" id="add_lesson_module_id">
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-input" name="title" required>
                    </div>
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Type</label>
                        <select class="form-input form-select" name="type">
                            <option value="text">Text / Article</option>
                            <option value="video">Video</option>
                            <option value="quiz">Quiz</option>
                            <option value="assignment">Assignment</option>
                        </select>
                    </div>
                    <label class="form-checkbox-group">
                        <input class="form-checkbox" type="checkbox" name="is_preview" id="add_is_preview">
                        <span>Allow as Free Preview</span>
                    </label>
                </form>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: var(--space-3); padding: var(--space-4) var(--space-6); border-top: 1px solid var(--neutral-200);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveLessonBtn">Add Lesson</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Lesson Modal -->
<div class="modal fade" id="editLessonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="card card-content" style="border: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) var(--space-6); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin-bottom: 0;">Edit Lesson</h5>
                <button type="button" class="btn btn-icon btn-ghost" data-bs-dismiss="modal">❌</button>
            </div>
            <div style="padding: var(--space-6);">
                <form id="editLessonForm">
                    <input type="hidden" name="id" id="edit_lesson_id">
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-input" name="title" id="edit_lesson_title" required>
                    </div>
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Type</label>
                        <select class="form-input form-select" name="type" id="edit_lesson_type">
                            <option value="text">Text / Article</option>
                            <option value="video">Video</option>
                            <option value="quiz">Quiz</option>
                            <option value="assignment">Assignment</option>
                        </select>
                    </div>
                    <label class="form-checkbox-group">
                        <input class="form-checkbox" type="checkbox" name="is_preview" id="edit_is_preview">
                        <span>Allow as Free Preview</span>
                    </label>
                </form>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: var(--space-3); padding: var(--space-4) var(--space-6); border-top: 1px solid var(--neutral-200);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateLessonBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Resource Modal -->
<div class="modal fade" id="uploadResourceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="card card-content" style="border: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) var(--space-6); border-bottom: 1px solid var(--neutral-200);">
                <h5 class="card-title" style="margin-bottom: 0;">Upload Course Resource</h5>
                <button type="button" class="btn btn-icon btn-ghost" data-bs-dismiss="modal">❌</button>
            </div>
            <div style="padding: var(--space-6);">
                <form id="uploadResourceForm" enctype="multipart/form-data">
                    <input type="hidden" name="course_id" value="<?= $course->id ?>">
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Resource Title</label>
                        <input type="text" class="form-input" name="title" required>
                        <p class="card-desc" style="margin-top: var(--space-2);">Give this resource a descriptive name</p>
                    </div>
                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">File</label>
                        <input type="file" class="form-input" name="file" id="resource_file" required>
                        <p class="card-desc" style="margin-top: var(--space-2);">
                            Allowed: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, MP4, MP3 (Max: 100MB for videos, 20MB for documents)
                        </p>
                    </div>
                    <div id="upload-progress" style="margin-bottom: var(--space-4); display: none;">
                        <div class="progress-bar" style="height: var(--space-2);">
                            <div class="progress-fill" style="width: 0%;"></div>
                        </div>
                        <p class="card-desc" style="margin-top: var(--space-2);">Uploading...</p>
                    </div>
                </form>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: var(--space-3); padding: var(--space-4) var(--space-6); border-top: 1px solid var(--neutral-200);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="uploadResourceBtn">Upload</button>
            </div>
        </div>
    </div>
</div>

<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script src="<?= asset('assets/js/course_builder.js') ?>"></script>
