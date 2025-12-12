/**
 * Session Calendar - FullCalendar.js Integration
 * Displays training sessions in an interactive calendar
 */

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    if (!calendarEl) {
        console.error('Calendar element not found');
        return;
    }

    // Initialize filters
    let currentTypeFilter = '';
    let currentStatusFilter = '';

    // Initialize FullCalendar
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        buttonText: {
            today: 'Today',
            month: 'Month',
            week: 'Week',
            day: 'Day',
            list: 'List'
        },
        height: 'auto',
        timeZone: 'Africa/Johannesburg',
        firstDay: 1, // Monday
        weekNumbers: false,
        navLinks: true,
        editable: false,
        selectable: false,
        selectMirror: true,
        dayMaxEvents: 3,

        // Load events from API
        events: function(fetchInfo, successCallback, failureCallback) {
            showLoading(true);

            const params = new URLSearchParams({
                start: fetchInfo.startStr.split('T')[0],
                end: fetchInfo.endStr.split('T')[0]
            });

            fetch(`/api/sessions/calendar?${params}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    showLoading(false);

                    // Apply filters
                    let filteredEvents = data;

                    if (currentTypeFilter) {
                        filteredEvents = filteredEvents.filter(event =>
                            event.extendedProps.type === currentTypeFilter
                        );
                    }

                    if (currentStatusFilter) {
                        filteredEvents = filteredEvents.filter(event =>
                            event.extendedProps.status === currentStatusFilter
                        );
                    }

                    successCallback(filteredEvents);
                })
                .catch(error => {
                    showLoading(false);
                    console.error('Error fetching events:', error);
                    showNotification('Failed to load sessions. Please try again.', 'error');
                    failureCallback(error);
                });
        },

        // Event click handler
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            showSessionModal(info.event.id);
        },

        // Event rendering
        eventDidMount: function(info) {
            // Add tooltip
            info.el.title = `${info.event.title}\n${info.event.extendedProps.course_title || ''}`;

            // Add type icon
            const typeIcon = getTypeIcon(info.event.extendedProps.type);
            if (typeIcon) {
                const iconEl = document.createElement('i');
                iconEl.className = `bi ${typeIcon} me-1`;
                info.el.querySelector('.fc-event-title').prepend(iconEl);
            }
        },

        // Loading indicator
        loading: function(isLoading) {
            showLoading(isLoading);
        }
    });

    calendar.render();

    // Filter handlers
    document.getElementById('filterType')?.addEventListener('change', function(e) {
        currentTypeFilter = e.target.value;
        calendar.refetchEvents();
    });

    document.getElementById('filterStatus')?.addEventListener('change', function(e) {
        currentStatusFilter = e.target.value;
        calendar.refetchEvents();
    });

    // Today button
    document.getElementById('todayBtn')?.addEventListener('click', function() {
        calendar.today();
    });

    // Refresh button
    document.getElementById('refreshBtn')?.addEventListener('click', function() {
        calendar.refetchEvents();
        showNotification('Calendar refreshed', 'success');
    });

    /**
     * Show session details in modal
     */
    function showSessionModal(sessionId) {
        const modal = new bootstrap.Modal(document.getElementById('sessionModal'));
        const modalBody = document.getElementById('sessionModalBody');
        const viewBtn = document.getElementById('viewSessionBtn');

        // Show loading
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;

        modal.show();

        // Fetch session details
        fetch(`/api/sessions/${sessionId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const session = result.data.session;
                    const stats = result.data.statistics;

                    modalBody.innerHTML = renderSessionDetails(session, stats);

                    // Update view button
                    viewBtn.href = `/sessions/${sessionId}`;
                    viewBtn.classList.remove('d-none');
                } else {
                    modalBody.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            ${result.message || 'Failed to load session details'}
                        </div>
                    `;
                    viewBtn.classList.add('d-none');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        Failed to load session details. Please try again.
                    </div>
                `;
                viewBtn.classList.add('d-none');
            });
    }

    /**
     * Render session details HTML
     */
    function renderSessionDetails(session, stats) {
        const typeLabel = session.type.replace('_', ' ').split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
        const statusBadge = getStatusBadge(session.status);
        const typeBadge = getTypeBadge(session.type);

        let html = `
            <div class="session-details">
                <h4 class="mb-3">${escapeHtml(session.title)}</h4>

                <div class="mb-3">
                    ${statusBadge}
                    ${typeBadge}
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong><i class="bi bi-book text-primary"></i> Course:</strong><br>
                        ${escapeHtml(session.course_title || 'N/A')}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong><i class="bi bi-person text-primary"></i> Trainer:</strong><br>
                        ${escapeHtml(session.trainer_first_name || '')} ${escapeHtml(session.trainer_last_name || '')}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong><i class="bi bi-calendar3 text-primary"></i> Date:</strong><br>
                        ${formatDate(session.session_date)}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong><i class="bi bi-clock text-primary"></i> Time:</strong><br>
                        ${session.start_time} - ${session.end_time}</p>
                    </div>
                </div>
        `;

        // Location for face-to-face/hybrid
        if ((session.type === 'face_to_face' || session.type === 'hybrid') && session.location) {
            html += `
                <div class="mb-3">
                    <p class="mb-2"><strong><i class="bi bi-geo-alt text-primary"></i> Location:</strong><br>
                    ${escapeHtml(session.location)}</p>
                </div>
            `;
        }

        // Meeting details for online/hybrid
        if ((session.type === 'online' || session.type === 'hybrid') && session.meeting_link) {
            html += `
                <div class="mb-3 p-3 bg-light rounded">
                    <p class="mb-2"><strong><i class="bi bi-camera-video text-primary"></i> Online Meeting:</strong></p>
                    <a href="${escapeHtml(session.meeting_link)}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-box-arrow-up-right"></i> Join Meeting
                    </a>
            `;
            if (session.meeting_id) {
                html += `<p class="small mb-0 mt-2">Meeting ID: ${escapeHtml(session.meeting_id)}</p>`;
            }
            html += `</div>`;
        }

        // Description
        if (session.description) {
            html += `
                <div class="mb-3">
                    <p class="mb-2"><strong>Description:</strong></p>
                    <p class="text-muted">${escapeHtml(session.description)}</p>
                </div>
            `;
        }

        // Statistics
        if (stats) {
            html += `
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body text-center py-3">
                                <h5 class="mb-0">${stats.total_enrolled || 0}</h5>
                                <small class="text-muted">Enrolled</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body text-center py-3">
                                <h5 class="mb-0">${stats.present_count || 0}</h5>
                                <small class="text-muted">Present</small>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        html += `</div>`;
        return html;
    }

    /**
     * Helper functions
     */
    function getTypeIcon(type) {
        const icons = {
            'online': 'bi-camera-video',
            'face_to_face': 'bi-people',
            'hybrid': 'bi-diagram-3'
        };
        return icons[type] || '';
    }

    function getTypeBadge(type) {
        const badges = {
            'online': '<span class="badge bg-info">Online</span>',
            'face_to_face': '<span class="badge bg-primary">Face-to-Face</span>',
            'hybrid': '<span class="badge bg-warning">Hybrid</span>'
        };
        return badges[type] || '';
    }

    function getStatusBadge(status) {
        const badges = {
            'scheduled': '<span class="badge bg-primary">Scheduled</span>',
            'in_progress': '<span class="badge bg-warning">In Progress</span>',
            'completed': '<span class="badge bg-success">Completed</span>',
            'cancelled': '<span class="badge bg-danger">Cancelled</span>'
        };
        return badges[status] || '';
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-ZA', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showLoading(show) {
        const indicator = document.getElementById('loadingIndicator');
        if (indicator) {
            indicator.classList.toggle('d-none', !show);
        }
    }

    function showNotification(message, type = 'info') {
        // Simple notification - can be replaced with toast library
        console.log(`[${type.toUpperCase()}] ${message}`);
    }
});
