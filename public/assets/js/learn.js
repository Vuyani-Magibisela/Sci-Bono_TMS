/**
 * Learning Interface JavaScript
 * Handles progress tracking, notes, navigation, and interactions
 */

(function() {
    'use strict';

    // Configuration
    const config = {
        apiBase: window.apiBase || '/api',
        enrollmentId: window.enrollmentId || null,
        lessonId: window.lessonId || null,
        timeUpdateInterval: 60000, // Update time spent every 60 seconds
        autoSaveNotesDelay: 5000 // Auto-save notes after 5 seconds of inactivity
    };

    // State
    let timeSpentSeconds = 0;
    let timeUpdateTimer = null;
    let notesAutoSaveTimer = null;
    let sessionStartTime = Date.now();

    /**
     * Initialize the learning interface
     */
    function init() {
        console.log('Learning interface initialized');

        // Setup sidebar toggle
        setupSidebarToggle();

        // Setup progress tracking
        setupProgressTracking();

        // Setup notes functionality
        setupNotes();

        // Start time tracking
        startTimeTracking();

        // Track lesson access
        if (config.enrollmentId && config.lessonId) {
            trackLessonAccess();
        }

        // Setup module accordion (for overview page)
        setupModuleAccordion();
    }

    /**
     * Setup sidebar toggle functionality
     */
    function setupSidebarToggle() {
        const sidebar = document.getElementById('learnSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
            });
        }

        if (sidebarToggleMobile) {
            sidebarToggleMobile.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !sidebarToggleMobile.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    }

    /**
     * Setup progress tracking (mark complete/incomplete)
     */
    function setupProgressTracking() {
        // Mark as complete button
        const completeBtn = document.querySelector('.mark-complete-btn');
        if (completeBtn) {
            completeBtn.addEventListener('click', function() {
                const enrollmentId = this.dataset.enrollmentId;
                const lessonId = this.dataset.lessonId;
                markLessonComplete(enrollmentId, lessonId);
            });
        }

        // Mark as incomplete button
        const incompleteBtn = document.querySelector('.mark-incomplete-btn');
        if (incompleteBtn) {
            incompleteBtn.addEventListener('click', function() {
                const enrollmentId = this.dataset.enrollmentId;
                const lessonId = this.dataset.lessonId;
                markLessonIncomplete(enrollmentId, lessonId);
            });
        }
    }

    /**
     * Mark a lesson as complete
     */
    function markLessonComplete(enrollmentId, lessonId) {
        showLoadingState(true);

        fetch(config.apiBase + '/progress/mark-complete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                enrollment_id: enrollmentId,
                lesson_id: lessonId,
                _csrf_token: getCsrfToken()
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Lesson marked as complete!', 'success');
                // Reload page to update UI
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Failed to mark lesson complete', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            showLoadingState(false);
        });
    }

    /**
     * Mark a lesson as incomplete
     */
    function markLessonIncomplete(enrollmentId, lessonId) {
        showLoadingState(true);

        fetch(config.apiBase + '/progress/mark-incomplete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                enrollment_id: enrollmentId,
                lesson_id: lessonId,
                _csrf_token: getCsrfToken()
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Lesson marked as incomplete', 'success');
                // Reload page to update UI
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Failed to mark lesson incomplete', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            showLoadingState(false);
        });
    }

    /**
     * Setup notes functionality
     */
    function setupNotes() {
        const notesTextarea = document.getElementById('lessonNotes');
        const saveNotesBtn = document.querySelector('.save-notes-btn');

        if (notesTextarea) {
            // Auto-save on typing
            notesTextarea.addEventListener('input', function() {
                clearTimeout(notesAutoSaveTimer);
                notesAutoSaveTimer = setTimeout(() => {
                    const enrollmentId = saveNotesBtn.dataset.enrollmentId;
                    const lessonId = saveNotesBtn.dataset.lessonId;
                    saveNotes(enrollmentId, lessonId, notesTextarea.value, true);
                }, config.autoSaveNotesDelay);
            });
        }

        if (saveNotesBtn) {
            saveNotesBtn.addEventListener('click', function() {
                const enrollmentId = this.dataset.enrollmentId;
                const lessonId = this.dataset.lessonId;
                const notes = notesTextarea.value;
                saveNotes(enrollmentId, lessonId, notes, false);
            });
        }
    }

    /**
     * Get CSRF token from meta tag
     */
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    /**
     * Save notes for a lesson
     */
    function saveNotes(enrollmentId, lessonId, notes, isAutoSave = false) {
        if (!isAutoSave) {
            showLoadingState(true);
        }

        fetch(config.apiBase + '/progress/save-notes', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                enrollment_id: enrollmentId,
                lesson_id: lessonId,
                notes: notes,
                _csrf_token: getCsrfToken()
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (!isAutoSave) {
                    showNotification('Notes saved successfully!', 'success');
                }
            } else {
                if (!isAutoSave) {
                    showNotification(data.message || 'Failed to save notes', 'error');
                }
            }
        })
        .catch(error => {
            console.error('Error saving notes:', error);
            if (!isAutoSave) {
                showNotification('An error occurred while saving notes', 'error');
            }
        })
        .finally(() => {
            if (!isAutoSave) {
                showLoadingState(false);
            }
        });
    }

    /**
     * Start time tracking for the lesson
     */
    function startTimeTracking() {
        if (!config.enrollmentId || !config.lessonId) {
            return;
        }

        // Update time spent every minute
        timeUpdateTimer = setInterval(() => {
            const currentTime = Date.now();
            const elapsed = Math.floor((currentTime - sessionStartTime) / 1000);

            if (elapsed >= 60) {
                updateTimeSpent(config.enrollmentId, config.lessonId, elapsed);
                sessionStartTime = currentTime;
            }
        }, config.timeUpdateInterval);

        // Update time spent before leaving the page
        window.addEventListener('beforeunload', function() {
            const currentTime = Date.now();
            const elapsed = Math.floor((currentTime - sessionStartTime) / 1000);
            if (elapsed > 0) {
                // Use sendBeacon for reliable delivery
                const data = new URLSearchParams({
                    enrollment_id: config.enrollmentId,
                    lesson_id: config.lessonId,
                    seconds: elapsed
                });
                navigator.sendBeacon(config.apiBase + '/progress/update-time', data);
            }
        });
    }

    /**
     * Update time spent on lesson
     */
    function updateTimeSpent(enrollmentId, lessonId, seconds) {
        fetch(config.apiBase + '/progress/update-time', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                enrollment_id: enrollmentId,
                lesson_id: lessonId,
                seconds: seconds,
                _csrf_token: getCsrfToken()
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Time tracking updated');
            }
        })
        .catch(error => {
            console.error('Error updating time:', error);
        });
    }

    /**
     * Track lesson access
     */
    function trackLessonAccess() {
        fetch(config.apiBase + '/progress/track-access', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                enrollment_id: config.enrollmentId,
                lesson_id: config.lessonId,
                _csrf_token: getCsrfToken()
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Lesson access tracked');
            }
        })
        .catch(error => {
            console.error('Error tracking access:', error);
        });
    }

    /**
     * Setup module accordion for overview page
     */
    function setupModuleAccordion() {
        const moduleHeaders = document.querySelectorAll('.module-accordion-header');

        moduleHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const item = this.closest('.module-accordion-item');
                const content = item.querySelector('.module-accordion-content');
                const isOpen = content.style.display === 'block';

                // Close all
                document.querySelectorAll('.module-accordion-content').forEach(c => {
                    c.style.display = 'none';
                });

                // Open clicked one if it was closed
                if (!isOpen) {
                    content.style.display = 'block';
                }
            });
        });

        // Open first module by default
        const firstContent = document.querySelector('.module-accordion-content');
        if (firstContent) {
            firstContent.style.display = 'block';
        }
    }

    /**
     * Show loading state
     */
    function showLoadingState(isLoading) {
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(btn => {
            btn.disabled = isLoading;
            if (isLoading) {
                btn.style.opacity = '0.6';
                btn.style.cursor = 'wait';
            } else {
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
            }
        });
    }

    /**
     * Show notification message
     */
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#007bff'};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;

        document.body.appendChild(notification);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
