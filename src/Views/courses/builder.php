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
                        <a class="ds-nav-link" href="<?= url('/courses/' . $course->id) ?>" style="display: flex; align-items: center; gap: var(--space-2);">
                            👁️ Preview Course
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main style="flex-grow: 1;">
            <div style="margin-bottom: var(--space-6);">
                <h1 class="ds-section-title">Curriculum Builder</h1>
                <p class="card-desc"><?= e($course->title) ?></p>
            </div>

            <!-- Flash Messages -->
            <?php $session = \App\Core\Application::getInstance()->getSession(); ?>
            <?php if ($session->has('success')): ?>
                <div class="alert alert-success" style="margin-bottom: var(--space-4);">
                    <?= e($session->get('success')) ?>
                </div>
            <?php endif; ?>
            <?php if ($session->has('error')): ?>
                <div class="alert alert-danger" style="margin-bottom: var(--space-4);">
                    <?= e($session->get('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Add Module Form (collapsible) -->
            <div class="card card-content" style="margin-bottom: var(--space-6);">
                <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="document.getElementById('addModuleForm').classList.toggle('hidden')">
                    <h3 class="card-title">➕ Add New Module</h3>
                    <span style="color: var(--neutral-500);">▼</span>
                </div>
                <form id="addModuleForm" action="<?= url('/modules') ?>" method="POST" class="hidden" style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--neutral-200);">
                    <?= csrf_field() ?>
                    <input type="hidden" name="course_id" value="<?= $course->id ?>">

                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Module Title <span style="color: var(--danger-red);">*</span></label>
                        <input type="text" class="form-input" name="title" placeholder="e.g., Introduction to the Course" required>
                    </div>

                    <div class="form-group" style="margin-bottom: var(--space-4);">
                        <label class="form-label">Description (Optional)</label>
                        <textarea class="form-input" name="description" rows="3" placeholder="Brief description of what this module covers..."></textarea>
                    </div>

                    <div style="display: flex; gap: var(--space-3);">
                        <button type="submit" class="btn btn-primary">Add Module</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('addModuleForm').classList.add('hidden'); this.closest('form').reset();">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Modules List -->
            <div id="modules-container">
                <?php if (empty($modules)): ?>
                    <div class="card card-content" style="text-align: center; padding: var(--space-8); border-style: dashed; border-color: var(--neutral-300);">
                        <span style="font-size: var(--text-5xl); color: var(--neutral-400);">📚</span>
                        <p class="card-desc" style="margin-top: var(--space-4); margin-bottom: var(--space-4);">
                            No modules yet. Click "Add New Module" above to get started.
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($modules as $moduleIndex => $module): ?>
                        <div class="card card-content" style="margin-bottom: var(--space-6);" data-module-id="<?= $module->id ?>">
                            <!-- Module Header -->
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: var(--space-4); margin-bottom: var(--space-4); border-bottom: 1px solid var(--neutral-200);">
                                <div style="flex-grow: 1;">
                                    <div style="display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-2);">
                                        <span class="drag-handle" style="cursor: grab; color: var(--neutral-500);">☰</span>
                                        <h3 class="card-title">Module <?= $moduleIndex + 1 ?>: <?= e($module->title) ?></h3>
                                    </div>
                                    <?php if (!empty($module->description)): ?>
                                        <p class="card-desc" style="margin-left: var(--space-8);"><?= e($module->description) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div style="display: flex; gap: var(--space-2); flex-shrink: 0;">
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditModule(<?= $module->id ?>)">Edit</button>
                                    <form action="<?= url('/modules/' . $module->id . '/delete') ?>" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this module and all its lessons?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Edit Module Form (hidden by default) -->
                            <div id="editModuleForm-<?= $module->id ?>" class="hidden" style="padding: var(--space-4); background: var(--neutral-100); border-radius: var(--radius-md); margin-bottom: var(--space-4);">
                                <form action="<?= url('/modules/' . $module->id) ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="PUT">

                                    <div class="form-group" style="margin-bottom: var(--space-3);">
                                        <label class="form-label">Module Title</label>
                                        <input type="text" class="form-input" name="title" value="<?= e($module->title) ?>" required>
                                    </div>

                                    <div class="form-group" style="margin-bottom: var(--space-3);">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-input" name="description" rows="2"><?= e($module->description ?? '') ?></textarea>
                                    </div>

                                    <div style="display: flex; gap: var(--space-2);">
                                        <button type="submit" class="btn btn-sm btn-primary">Save Changes</button>
                                        <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditModule(<?= $module->id ?>)">Cancel</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Lessons List -->
                            <div>
                                <h5 class="card-title" style="font-size: var(--text-base); margin-bottom: var(--space-3);">Lessons</h5>
                                <ul class="lessons-list" style="list-style: none; padding: 0;" data-module-id="<?= $module->id ?>">
                                    <?php if (empty($module->lessons)): ?>
                                        <li style="padding: var(--space-3); background: var(--neutral-100); border-radius: var(--radius-md); color: var(--neutral-600); text-align: center; font-size: var(--text-sm);">
                                            No lessons yet. Add a lesson below.
                                        </li>
                                    <?php else: ?>
                                        <?php foreach ($module->lessons as $lessonIndex => $lesson): ?>
                                            <li class="lesson-item" style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-3); background: var(--neutral-50); border-radius: var(--radius-md); margin-bottom: var(--space-2);" data-lesson-id="<?= $lesson->id ?>">
                                                <div style="display: flex; align-items: center; gap: var(--space-3);">
                                                    <span class="drag-handle" style="cursor: grab; color: var(--neutral-500);">☰</span>
                                                    <span style="font-size: var(--text-base);">
                                                        <?php
                                                        $icons = ['video' => '▶️', 'text' => '📄', 'quiz' => '❓', 'assignment' => '📝'];
                                                        echo $icons[$lesson->type] ?? '📄';
                                                        ?>
                                                    </span>
                                                    <span class="card-desc"><?= e($lesson->title) ?></span>
                                                    <?php if ($lesson->is_preview): ?>
                                                        <span class="badge badge-success">Free Preview</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="display: flex; gap: var(--space-2);">
                                                    <a href="<?= url('/lessons/' . $lesson->id . '/edit') ?>" class="btn btn-sm btn-primary">
                                                        ✏️ Edit Content
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditLesson(<?= $lesson->id ?>)">⚙️ Settings</button>
                                                    <form action="<?= url('/lessons/' . $lesson->id . '/delete') ?>" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this lesson?');">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </li>

                                            <!-- Edit Lesson Form (hidden by default) -->
                                            <li id="editLessonForm-<?= $lesson->id ?>" class="hidden" style="padding: var(--space-4); background: var(--neutral-100); border-radius: var(--radius-md); margin-bottom: var(--space-2);">
                                                <form action="<?= url('/lessons/' . $lesson->id) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_method" value="PUT">

                                                    <div class="form-group" style="margin-bottom: var(--space-3);">
                                                        <label class="form-label">Lesson Title</label>
                                                        <input type="text" class="form-input" name="title" value="<?= e($lesson->title) ?>" required>
                                                    </div>

                                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3); margin-bottom: var(--space-3);">
                                                        <div class="form-group">
                                                            <label class="form-label">Type</label>
                                                            <select class="form-input form-select" name="type">
                                                                <option value="text" <?= $lesson->type === 'text' ? 'selected' : '' ?>>📄 Text / Article</option>
                                                                <option value="video" <?= $lesson->type === 'video' ? 'selected' : '' ?>>▶️ Video</option>
                                                                <option value="quiz" <?= $lesson->type === 'quiz' ? 'selected' : '' ?>>❓ Quiz</option>
                                                                <option value="assignment" <?= $lesson->type === 'assignment' ? 'selected' : '' ?>>📝 Assignment</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="form-checkbox-group" style="margin-top: var(--space-6);">
                                                                <input class="form-checkbox" type="checkbox" name="is_preview" <?= $lesson->is_preview ? 'checked' : '' ?>>
                                                                <span>Free Preview</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div style="display: flex; gap: var(--space-2);">
                                                        <button type="submit" class="btn btn-sm btn-primary">Save Changes</button>
                                                        <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditLesson(<?= $lesson->id ?>)">Cancel</button>
                                                    </div>
                                                </form>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>

                                <!-- Add Lesson Form (collapsible) -->
                                <div style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--neutral-200);">
                                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; margin-bottom: var(--space-3);" onclick="document.getElementById('addLessonForm-<?= $module->id ?>').classList.toggle('hidden')">
                                        <h6 class="card-title" style="font-size: var(--text-sm); color: var(--primary-blue);">➕ Add Lesson to This Module</h6>
                                        <span style="color: var(--neutral-500); font-size: var(--text-sm);">▼</span>
                                    </div>

                                    <form id="addLessonForm-<?= $module->id ?>" action="<?= url('/lessons') ?>" method="POST" class="hidden" style="padding: var(--space-4); background: var(--neutral-50); border-radius: var(--radius-md);">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="module_id" value="<?= $module->id ?>">

                                        <div class="form-group" style="margin-bottom: var(--space-3);">
                                            <label class="form-label">Lesson Title <span style="color: var(--danger-red);">*</span></label>
                                            <input type="text" class="form-input" name="title" placeholder="e.g., Introduction to Key Concepts" required>
                                        </div>

                                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3); margin-bottom: var(--space-3);">
                                            <div class="form-group">
                                                <label class="form-label">Type</label>
                                                <select class="form-input form-select" name="type">
                                                    <option value="text">📄 Text / Article</option>
                                                    <option value="video">▶️ Video</option>
                                                    <option value="quiz">❓ Quiz</option>
                                                    <option value="assignment">📝 Assignment</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-checkbox-group" style="margin-top: var(--space-6);">
                                                    <input class="form-checkbox" type="checkbox" name="is_preview">
                                                    <span>Allow as Free Preview</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div style="display: flex; gap: var(--space-2);">
                                            <button type="submit" class="btn btn-sm btn-primary">Add Lesson</button>
                                            <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('addLessonForm-<?= $module->id ?>').classList.add('hidden'); this.closest('form').reset();">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Toggle edit module form
function toggleEditModule(moduleId) {
    const form = document.getElementById('editModuleForm-' + moduleId);
    form.classList.toggle('hidden');
}

// Toggle edit lesson form
function toggleEditLesson(lessonId) {
    const form = document.getElementById('editLessonForm-' + lessonId);
    form.classList.toggle('hidden');
}

// Initialize drag-and-drop for modules (if Sortable is available)
if (typeof Sortable !== 'undefined') {
    const modulesContainer = document.getElementById('modules-container');
    if (modulesContainer) {
        new Sortable(modulesContainer, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function(evt) {
                const moduleIds = Array.from(modulesContainer.querySelectorAll('[data-module-id]')).map(el => el.dataset.moduleId);
                // TODO: Send AJAX request to reorder modules
                console.log('Module order:', moduleIds);
            }
        });
    }

    // Initialize drag-and-drop for lessons within each module
    document.querySelectorAll('.lessons-list').forEach(list => {
        new Sortable(list, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function(evt) {
                const moduleId = list.dataset.moduleId;
                const lessonIds = Array.from(list.querySelectorAll('.lesson-item[data-lesson-id]')).map(el => el.dataset.lessonId);
                // TODO: Send AJAX request to reorder lessons
                console.log('Lesson order for module', moduleId, ':', lessonIds);
            }
        });
    });
}
</script>
