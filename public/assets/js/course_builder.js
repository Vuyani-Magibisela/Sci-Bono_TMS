document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const courseId = document.getElementById('course-builder').dataset.courseId;

    // --- Modal Management ---
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.hidden = false;
    }

    function closeModal(modal) {
        modal.hidden = true;
    }

    document.querySelectorAll('.open-modal-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const modalId = this.dataset.modalId;
            // For edit buttons, populate the form before opening
            if (modalId === 'editModuleModal') {
                document.getElementById('edit_module_id').value = this.dataset.id;
                document.getElementById('edit_module_title').value = this.dataset.title;
            }
            if (modalId === 'editLessonModal') {
                document.getElementById('edit_lesson_id').value = this.dataset.id;
                document.getElementById('edit_lesson_title').value = this.dataset.title;
                document.getElementById('edit_lesson_type').value = this.dataset.type;
                document.getElementById('edit_is_preview').checked = this.dataset.preview == '1';
            }
            if (modalId === 'addLessonModal') {
                 document.getElementById('add_lesson_module_id').value = this.dataset.moduleId;
            }
            openModal(modalId);
        });
    });

    document.querySelectorAll('.modal-overlay').forEach(modal => {
        // Close with buttons
        modal.querySelectorAll('.close-modal-btn').forEach(btn => {
            btn.addEventListener('click', () => closeModal(modal));
        });
        // Close by clicking overlay
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this);
            }
        });
    });
    
    // --- SortableJS Initialization ---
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

    document.querySelectorAll('.lessons-list').forEach(list => {
        new Sortable(list, {
            group: 'lessons',
            animation: 150,
            handle: '.drag-handle',
            onEnd: function (evt) {
                const moduleId = evt.to.dataset.moduleId;
                const lessonIds = Array.from(evt.to.children)
                    .filter(el => el.classList.contains('lesson-item'))
                    .map(el => el.dataset.lessonId);
                updateOrder('/lessons/reorder', { module_id: moduleId, lesson_ids: lessonIds });
            }
        });
    });

    function updateOrder(url, data) {
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(data)
        }).then(res => res.json()).then(data => {
            if (!data.success) alert('Failed to save order');
        });
    }

    // --- Module Management ---
    document.getElementById('saveModuleBtn').addEventListener('click', function () {
        const form = document.getElementById('addModuleForm');
        const formData = new FormData(form);

        fetch('/modules', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: new URLSearchParams(formData)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message || 'Error creating module');
        });
    });

    document.getElementById('updateModuleBtn').addEventListener('click', function () {
        const id = document.getElementById('edit_module_id').value;
        const title = document.getElementById('edit_module_title').value;

        fetch(`/modules/${id}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ _method: 'PUT', title: title })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message || 'Error updating module');
        });
    });

    document.querySelectorAll('.delete-module-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Are you sure? This will delete all lessons in this module.')) return;
            const id = this.dataset.id;
            fetch(`/modules/${id}/delete`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) location.reload();
                else alert(data.message || 'Error deleting module');
            });
        });
    });

    // --- Lesson Management ---
    document.getElementById('saveLessonBtn').addEventListener('click', function () {
        const form = document.getElementById('addLessonForm');
        const formData = new FormData(form);
        fetch('/lessons', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: new URLSearchParams(formData)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message || 'Error creating lesson');
        });
    });
    
    document.getElementById('updateLessonBtn').addEventListener('click', function () {
        const id = document.getElementById('edit_lesson_id').value;
        const title = document.getElementById('edit_lesson_title').value;
        const type = document.getElementById('edit_lesson_type').value;
        const isPreview = document.getElementById('edit_is_preview').checked;
        fetch(`/lessons/${id}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ _method: 'PUT', title: title, type: type, is_preview: isPreview })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message || 'Error updating lesson');
        });
    });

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
                if (data.success) location.reload();
                else alert(data.message || 'Error deleting lesson');
            });
        });
    });

    // --- Resource Management ---
    function loadResources() {
        fetch(`/api/courses/${courseId}/resources`, { headers: { 'X-CSRF-TOKEN': csrfToken } })
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('resources-list');
            if (data.success && data.data && data.data.length > 0) {
                container.innerHTML = data.data.map(resource => `
                    <div class="card card-content" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-2);">
                        <div style="display: flex; align-items: center; gap: var(--space-3);">
                            <span style="font-size: 1.5rem;">${getResourceIcon(resource.file_name)}</span>
                            <div>
                                <h6 class="card-title" style="margin: 0;">${resource.title}</h6>
                                <small class="card-desc">${formatFileSize(resource.file_size)} • ${resource.file_type}</small>
                            </div>
                        </div>
                        <div style="display: flex; gap: var(--space-2);">
                            <a href="/resources/${resource.id}/download" class="btn btn-sm btn-secondary" target="_blank">Download</a>
                            <button type="button" class="btn btn-sm btn-danger delete-resource-btn" data-id="${resource.id}">Delete</button>
                        </div>
                    </div>`).join('');
                container.querySelectorAll('.delete-resource-btn').forEach(btn => btn.addEventListener('click', deleteResource));
            } else {
                container.innerHTML = '<div style="text-align: center; padding: var(--space-4); color: var(--neutral-500);"><p>No resources uploaded yet.</p></div>';
            }
        })
        .catch(err => {
            console.error('Error loading resources:', err);
            document.getElementById('resources-list').innerHTML = '<div class="card card-content" style="color: var(--secondary-red);">Failed to load resources.</div>';
        });
    }

    function getResourceIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const iconMap = { 'pdf': '📄', 'doc': '📝', 'docx': '📝', 'xls': '📊', 'xlsx': '📊', 'ppt': '📽️', 'pptx': '📽️', 'zip': '📦', 'mp4': '▶️', 'mp3': '🎵' };
        return iconMap[ext] || '📁';
    }

    function formatFileSize(bytes) {
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return bytes + ' bytes';
    }

    document.getElementById('uploadResourceBtn').addEventListener('click', function () {
        const form = document.getElementById('uploadResourceForm');
        const formData = new FormData(form);
        const progressDiv = document.getElementById('upload-progress');
        const thisBtn = this;

        progressDiv.style.display = 'block';
        thisBtn.disabled = true;

        fetch('/resources', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Resource uploaded successfully!');
                closeModal(document.getElementById('uploadResourceModal'));
                form.reset();
                loadResources();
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
            thisBtn.disabled = false;
        });
    });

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
                loadResources();
            } else {
                alert(data.message || 'Error deleting resource');
            }
        })
        .catch(err => {
            console.error('Delete error:', err);
            alert('Failed to delete resource');
        });
    }

    loadResources();
});
