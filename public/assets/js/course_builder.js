document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const courseId = document.getElementById('course-builder').dataset.courseId;

    // --- SortableJS Initialization ---

    // Modules Sortable
    const modulesContainer = document.getElementById('modules-container');
    if (modulesContainer) {
        new Sortable(modulesContainer, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function () {
                const moduleIds = Array.from(modulesContainer.children).map(el => el.dataset.moduleId);
                updateOrder('/modules/reorder', { course_id: courseId, module_ids: moduleIds });
            }
        });
    }

    // Lessons Sortable (Nested)
    document.querySelectorAll('.lessons-list').forEach(list => {
        new Sortable(list, {
            group: 'lessons',
            animation: 150,
            handle: '.drag-handle',
            onEnd: function (evt) {
                const moduleId = evt.to.dataset.moduleId;
                const lessonIds = Array.from(evt.to.children)
                    .filter(el => el.classList.contains('lesson-item')) // Exclude placeholder
                    .map(el => el.dataset.lessonId);

                // If moved to a different module, we might need to update parent_id too (not implemented in this simple reorder)
                // For now, assume reorder within same module or handle cross-module logic if needed.
                // The current backend reorder only updates order_index within a module.
                // To support cross-module drag-drop, we'd need an endpoint to update lesson's module_id.

                updateOrder('/lessons/reorder', { module_id: moduleId, lesson_ids: lessonIds });
            }
        });
    });

    function updateOrder(url, data) {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        }).then(res => res.json())
            .then(data => {
                if (!data.success) alert('Failed to save order');
            });
    }

    // --- Module Management ---

    // Add Module
    document.getElementById('saveModuleBtn').addEventListener('click', function () {
        const form = document.getElementById('addModuleForm');
        const formData = new FormData(form);

        fetch('/modules', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error creating module');
                }
            });
    });

    // Edit Module
    document.querySelectorAll('.edit-module-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_module_id').value = this.dataset.id;
            document.getElementById('edit_module_title').value = this.dataset.title;
            new bootstrap.Modal(document.getElementById('editModuleModal')).show();
        });
    });

    document.getElementById('updateModuleBtn').addEventListener('click', function () {
        const id = document.getElementById('edit_module_id').value;
        const title = document.getElementById('edit_module_title').value;

        fetch(`/modules/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ _method: 'PUT', title: title })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error updating module');
                }
            });
    });

    // Delete Module
    document.querySelectorAll('.delete-module-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Are you sure? This will delete all lessons in this module.')) return;

            const id = this.dataset.id;
            fetch(`/modules/${id}/delete`, {
                method: 'POST', // Using POST for delete route as defined in routes
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error deleting module');
                    }
                });
        });
    });

    // --- Lesson Management ---

    // Open Add Lesson Modal
    document.querySelectorAll('.add-lesson-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('add_lesson_module_id').value = this.dataset.moduleId;
        });
    });

    // Add Lesson
    document.getElementById('saveLessonBtn').addEventListener('click', function () {
        const form = document.getElementById('addLessonForm');
        const formData = new FormData(form);

        fetch('/lessons', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error creating lesson');
                }
            });
    });

    // Edit Lesson
    document.querySelectorAll('.edit-lesson-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_lesson_id').value = this.dataset.id;
            document.getElementById('edit_lesson_title').value = this.dataset.title;
            document.getElementById('edit_lesson_type').value = this.dataset.type;
            document.getElementById('edit_is_preview').checked = this.dataset.preview == '1';
            new bootstrap.Modal(document.getElementById('editLessonModal')).show();
        });
    });

    document.getElementById('updateLessonBtn').addEventListener('click', function () {
        const id = document.getElementById('edit_lesson_id').value;
        const title = document.getElementById('edit_lesson_title').value;
        const type = document.getElementById('edit_lesson_type').value;
        const isPreview = document.getElementById('edit_is_preview').checked;

        fetch(`/lessons/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                _method: 'PUT',
                title: title,
                type: type,
                is_preview: isPreview
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error updating lesson');
                }
            });
    });

    // Delete Lesson
    document.querySelectorAll('.delete-lesson-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Are you sure?')) return;

            const id = this.dataset.id;
            fetch(`/lessons/${id}/delete`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error deleting lesson');
                    }
                });
        });
    });

    // --- Resource Management ---

    // Load Resources
    function loadResources() {
        fetch(`/api/courses/${courseId}/resources`, {
            headers: { 'X-CSRF-TOKEN': csrfToken }
        })
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('resources-list');
                if (data.success && data.data && data.data.length > 0) {
                    container.innerHTML = '<div class="list-group list-group-flush">' +
                        data.data.map(resource => `
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-${getResourceIcon(resource.file_name)} me-3 text-primary" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <h6 class="mb-0">${resource.title}</h6>
                                        <small class="text-muted">${formatFileSize(resource.file_size)} • ${resource.file_type}</small>
                                    </div>
                                </div>
                                <div class="btn-group">
                                    <a href="/resources/${resource.id}/download" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-resource-btn" data-id="${resource.id}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        `).join('') +
                        '</div>';

                    // Attach delete event listeners
                    container.querySelectorAll('.delete-resource-btn').forEach(btn => {
                        btn.addEventListener('click', deleteResource);
                    });
                } else {
                    container.innerHTML = '<div class="text-center py-4 text-muted"><p>No resources uploaded yet.</p></div>';
                }
            })
            .catch(err => {
                console.error('Error loading resources:', err);
                document.getElementById('resources-list').innerHTML = '<div class="alert alert-danger">Failed to load resources.</div>';
            });
    }

    // Helper: Get icon based on file extension
    function getResourceIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const iconMap = {
            'pdf': 'file-pdf',
            'doc': 'file-word',
            'docx': 'file-word',
            'xls': 'file-excel',
            'xlsx': 'file-excel',
            'ppt': 'file-powerpoint',
            'pptx': 'file-powerpoint',
            'zip': 'file-zip',
            'mp4': 'file-play',
            'mp3': 'file-music'
        };
        return iconMap[ext] || 'file-earmark';
    }

    // Helper: Format file size
    function formatFileSize(bytes) {
        if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return bytes + ' bytes';
    }

    // Upload Resource
    document.getElementById('uploadResourceBtn').addEventListener('click', function () {
        const form = document.getElementById('uploadResourceForm');
        const formData = new FormData(form);
        const progressDiv = document.getElementById('upload-progress');
        const progressBar = progressDiv.querySelector('.progress-bar');

        // Show progress bar
        progressDiv.style.display = 'block';
        this.disabled = true;

        fetch('/resources', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Resource uploaded successfully!');
                    bootstrap.Modal.getInstance(document.getElementById('uploadResourceModal')).hide();
                    form.reset();
                    loadResources(); // Reload resources list
                } else {
                    alert(data.message || 'Error uploading resource');
                }
            })
            .catch(err => {
                console.error('Upload error:', err);
                alert('Failed to upload resource');
            })
            .finally(() => {
                progressDiv.style.display = 'none';
                progressBar.style.width = '0%';
                this.disabled = false;
            });
    });

    // Delete Resource
    function deleteResource(e) {
        if (!confirm('Are you sure you want to delete this resource?')) return;

        const resourceId = e.currentTarget.dataset.id;

        fetch(`/resources/${resourceId}/delete`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Resource deleted successfully!');
                    loadResources(); // Reload resources list
                } else {
                    alert(data.message || 'Error deleting resource');
                }
            })
            .catch(err => {
                console.error('Delete error:', err);
                alert('Failed to delete resource');
            });
    }

    // Initial load
    loadResources();
});
