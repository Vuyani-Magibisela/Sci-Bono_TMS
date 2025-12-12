/**
 * Session Attendance - Interactive attendance marking
 * Provides bulk operations and real-time feedback
 */

document.addEventListener('DOMContentLoaded', function() {
    const attendanceForm = document.getElementById('attendanceForm');
    const selectAllCheckbox = document.getElementById('selectAll');
    const selectAllBtn = document.getElementById('selectAllBtn');
    const markAllPresentBtn = document.getElementById('markAllPresentBtn');
    const markAllAbsentBtn = document.getElementById('markAllAbsentBtn');
    const saveAttendanceBtn = document.getElementById('saveAttendanceBtn');
    const searchInput = document.getElementById('searchLearner');

    // Select all functionality
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.row-select');
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
        });
    }

    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.dispatchEvent(new Event('change'));
            }
        });
    }

    // Mark all present
    if (markAllPresentBtn) {
        markAllPresentBtn.addEventListener('click', function() {
            if (confirm('Mark all learners as present?')) {
                const statusSelects = document.querySelectorAll('.status-select');
                const now = new Date();
                const currentTime = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;

                statusSelects.forEach(select => {
                    select.value = 'present';
                    updateStatusIcon(select);

                    // Set check-in time to now
                    const row = select.closest('tr');
                    const timeInput = row.querySelector('.check-in-time');
                    if (timeInput && !timeInput.value) {
                        timeInput.value = currentTime;
                    }
                });

                highlightChanges();
                showNotification('All learners marked as present', 'success');
            }
        });
    }

    // Mark all absent
    if (markAllAbsentBtn) {
        markAllAbsentBtn.addEventListener('click', function() {
            if (confirm('Mark all learners as absent?')) {
                const statusSelects = document.querySelectorAll('.status-select');

                statusSelects.forEach(select => {
                    select.value = 'absent';
                    updateStatusIcon(select);

                    // Clear check-in time
                    const row = select.closest('tr');
                    const timeInput = row.querySelector('.check-in-time');
                    if (timeInput) {
                        timeInput.value = '';
                    }
                });

                highlightChanges();
                showNotification('All learners marked as absent', 'warning');
            }
        });
    }

    // Save via button (same as form submit)
    if (saveAttendanceBtn) {
        saveAttendanceBtn.addEventListener('click', function() {
            if (attendanceForm) {
                attendanceForm.submit();
            }
        });
    }

    // Status change handler
    const statusSelects = document.querySelectorAll('.status-select');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            updateStatusIcon(this);
            highlightRow(this.closest('tr'));

            // Auto-populate check-in time for present/late
            if ((this.value === 'present' || this.value === 'late')) {
                const row = this.closest('tr');
                const timeInput = row.querySelector('.check-in-time');
                if (timeInput && !timeInput.value) {
                    const now = new Date();
                    timeInput.value = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
                }
            }

            // Clear check-in time for absent/excused
            if (this.value === 'absent') {
                const row = this.closest('tr');
                const timeInput = row.querySelector('.check-in-time');
                if (timeInput) {
                    timeInput.value = '';
                }
            }
        });
    });

    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.attendance-row');

            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                if (name.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Form submission confirmation
    if (attendanceForm) {
        attendanceForm.addEventListener('submit', function(e) {
            const changedCount = document.querySelectorAll('.status-select').length;

            if (changedCount > 0) {
                // Show loading indicator
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
                }
            }
        });
    }

    /**
     * Helper functions
     */
    function updateStatusIcon(selectElement) {
        const row = selectElement.closest('tr');
        const actionsCell = row.querySelector('td:last-child');

        const icons = {
            'present': '<i class="bi bi-check-circle text-success"></i>',
            'late': '<i class="bi bi-clock text-warning"></i>',
            'absent': '<i class="bi bi-x-circle text-danger"></i>',
            'excused': '<i class="bi bi-info-circle text-info"></i>'
        };

        actionsCell.innerHTML = icons[selectElement.value] || '';
    }

    function highlightRow(row) {
        row.classList.add('table-active');
        setTimeout(() => {
            row.classList.remove('table-active');
        }, 1000);
    }

    function highlightChanges() {
        const rows = document.querySelectorAll('.attendance-row');
        rows.forEach(row => {
            row.classList.add('table-info');
        });

        setTimeout(() => {
            rows.forEach(row => {
                row.classList.remove('table-info');
            });
        }, 1500);
    }

    function showNotification(message, type = 'info') {
        // Simple notification - can be replaced with toast library
        console.log(`[${type.toUpperCase()}] ${message}`);

        // Optional: Add toast notification UI
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);

        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
});

/**
 * Global helper functions
 */

// Set current time for all check-in fields
function setCurrentTime() {
    const now = new Date();
    const currentTime = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;

    const timeInputs = document.querySelectorAll('.check-in-time');
    let count = 0;

    timeInputs.forEach(input => {
        if (!input.value) {
            input.value = currentTime;
            count++;
        }
    });

    if (count > 0) {
        alert(`Set check-in time to ${currentTime} for ${count} learner(s)`);
    } else {
        alert('All learners already have check-in times set');
    }
}

// Clear all check-in times
function clearAllTimes() {
    if (confirm('Clear all check-in times?')) {
        const timeInputs = document.querySelectorAll('.check-in-time');
        timeInputs.forEach(input => {
            input.value = '';
        });
        alert('All check-in times cleared');
    }
}

// Mark selected as present
function markSelectedPresent() {
    const selected = document.querySelectorAll('.row-select:checked');
    if (selected.length === 0) {
        alert('Please select learners first');
        return;
    }

    const now = new Date();
    const currentTime = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;

    selected.forEach(checkbox => {
        const row = checkbox.closest('tr');
        const statusSelect = row.querySelector('.status-select');
        const timeInput = row.querySelector('.check-in-time');

        statusSelect.value = 'present';
        statusSelect.dispatchEvent(new Event('change'));

        if (timeInput && !timeInput.value) {
            timeInput.value = currentTime;
        }
    });

    alert(`Marked ${selected.length} learner(s) as present`);
}

// Mark selected as absent
function markSelectedAbsent() {
    const selected = document.querySelectorAll('.row-select:checked');
    if (selected.length === 0) {
        alert('Please select learners first');
        return;
    }

    selected.forEach(checkbox => {
        const row = checkbox.closest('tr');
        const statusSelect = row.querySelector('.status-select');
        const timeInput = row.querySelector('.check-in-time');

        statusSelect.value = 'absent';
        statusSelect.dispatchEvent(new Event('change'));

        if (timeInput) {
            timeInput.value = '';
        }
    });

    alert(`Marked ${selected.length} learner(s) as absent`);
}
