document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const lessonId = document.getElementById('lesson-editor').dataset.lessonId;
    const blocksContainer = document.getElementById('blocks-container');
    const baseUrl = window.BASE_URL || '';

    // --- SortableJS ---
    new Sortable(blocksContainer, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            const blockIds = Array.from(blocksContainer.children)
                .filter(el => el.classList.contains('block-item'))
                .map(el => el.dataset.blockId);

            fetch(baseUrl + '/blocks/reorder', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ lesson_id: lessonId, block_ids: blockIds })
            });
        }
    });

    // --- Quill Initialization ---
    const editors = {};

    function initQuill(elementId, blockId) {
        const quill = new Quill('#' + elementId, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    ['link', 'blockquote', 'code-block'],
                    ['clean']
                ]
            }
        });

        // Auto-save on change (debounced)
        let timeout;
        quill.on('text-change', function () {
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                saveBlock(blockId, quill.root.innerHTML);
            }, 1000);
        });

        editors[blockId] = quill;
    }

    // Initialize existing editors
    document.querySelectorAll('.quill-editor').forEach(el => {
        initQuill(el.id, el.closest('.block-item').dataset.blockId);
    });

    // --- Block Management ---

    function saveBlock(id, content) {
        fetch(baseUrl + `/blocks/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ _method: 'PUT', content: content })
        }).then(res => res.json())
            .then(data => {
                if (!data.success) console.error('Failed to save block');
            });
    }

    // Add Block
    document.querySelectorAll('.add-block-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const type = this.dataset.type;
            let content = '';

            if (type === 'text') content = '<p>Start writing...</p>';
            if (type === 'video') content = JSON.stringify({ url: '' });
            if (type === 'image') content = JSON.stringify({ url: '' });

            fetch(baseUrl + '/blocks', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    lesson_id: lessonId,
                    type: type,
                    content: content
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload(); // Reload to render new block properly
                    } else {
                        alert('Failed to add block');
                    }
                });
        });
    });

    // Delete Block
    document.querySelectorAll('.delete-block-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Delete this content block?')) return;

            const id = this.dataset.id;
            fetch(baseUrl + `/blocks/${id}/delete`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.closest('.block-item').remove();
                        if (blocksContainer.children.length === 0) {
                            location.reload(); // Show empty state
                        }
                    } else {
                        alert('Failed to delete block');
                    }
                });
        });
    });

    // Video Block Handler
    document.querySelectorAll('.save-video-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const blockItem = this.closest('.block-item');
            const id = blockItem.dataset.blockId;
            const url = blockItem.querySelector('.video-url-input').value;

            // Simple embed transformation (naive)
            let embedUrl = url;
            if (url.includes('youtube.com/watch?v=')) {
                embedUrl = url.replace('watch?v=', 'embed/');
            } else if (url.includes('youtu.be/')) {
                embedUrl = url.replace('youtu.be/', 'youtube.com/embed/');
            }

            const content = JSON.stringify({ url: embedUrl });

            saveBlock(id, content);

            // Update preview
            const preview = blockItem.querySelector('.video-preview');
            preview.innerHTML = `<iframe src="${embedUrl}" allowfullscreen></iframe>`;
        });
    });

    // Image Block Handler
    document.querySelectorAll('.upload-image-trigger, .change-image-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const container = this.closest('.image-upload-container');
            container.querySelector('.image-file-input').click();
        });
    });

    document.querySelectorAll('.image-file-input').forEach(input => {
        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const formData = new FormData();
                formData.append('file', file);

                const blockItem = this.closest('.block-item');
                const id = blockItem.dataset.blockId;
                const container = this.closest('.image-upload-container');

                // Show loading state (optional)

                fetch(baseUrl + '/blocks/upload', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const content = JSON.stringify({ url: data.url, filename: data.filename });
                            saveBlock(id, content);

                            // Update UI
                            container.innerHTML = `
                            <img src="${data.url}" class="img-fluid mb-2" style="max-height: 300px;">
                            <div class="d-block">
                                <button class="btn btn-sm btn-outline-secondary change-image-btn">Change Image</button>
                            </div>
                            <input type="file" class="form-control image-file-input d-none" accept="image/*">
                        `;

                            // Re-attach listeners (since we replaced HTML)
                            location.reload();
                        } else {
                            alert(data.message || 'Upload failed');
                        }
                    })
                    .catch(err => alert('Upload failed'));
            }
        });
    });
});
