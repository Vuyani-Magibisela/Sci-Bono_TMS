<?php
/**
 * Session Calendar View
 * Interactive calendar showing all training sessions for the user
 */
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Session Calendar</h1>
            <p class="text-muted">View and manage your training sessions</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="/sessions" class="btn btn-outline-primary me-2">
                <i class="bi bi-list-ul"></i> List View
            </a>
            <?php if (isset($is_trainer) && $is_trainer): ?>
            <a href="/sessions/create" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create Session
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small">Filter by Type</label>
                            <select id="filterType" class="form-select">
                                <option value="">All Types</option>
                                <option value="online">Online</option>
                                <option value="face_to_face">Face-to-Face</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Filter by Status</label>
                            <select id="filterStatus" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button id="todayBtn" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-calendar-day"></i> Today
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button id="refreshBtn" class="btn btn-outline-primary w-100">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-2">
                    <div class="d-flex flex-wrap gap-3 small">
                        <div class="d-flex align-items-center">
                            <span class="badge" style="background-color: #00b5e2; width: 20px; height: 10px;"></span>
                            <span class="ms-2 text-muted">Online</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge" style="background-color: #1a2332; width: 20px; height: 10px;"></span>
                            <span class="ms-2 text-muted">Face-to-Face</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge" style="background-color: #ff6b35; width: 20px; height: 10px;"></span>
                            <span class="ms-2 text-muted">Hybrid</span>
                        </div>
                        <div class="ms-auto d-flex align-items-center">
                            <i class="bi bi-info-circle text-muted me-2"></i>
                            <span class="text-muted small">Click on an event to view details</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Container -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="position-fixed top-50 start-50 translate-middle d-none" style="z-index: 9999;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

<!-- Session Detail Modal -->
<div class="modal fade" id="sessionModal" tabindex="-1" aria-labelledby="sessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sessionModalLabel">Session Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="sessionModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="viewSessionBtn" class="btn btn-primary d-none">View Full Details</a>
            </div>
        </div>
    </div>
</div>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<!-- Custom Calendar Script -->
<script src="/assets/js/calendar.js"></script>

<style>
/* Custom calendar styling */
#calendar {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

.fc .fc-toolbar-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a2332;
}

.fc .fc-button-primary {
    background-color: #00b5e2;
    border-color: #00b5e2;
}

.fc .fc-button-primary:hover {
    background-color: #0099c7;
    border-color: #0099c7;
}

.fc .fc-button-primary:not(:disabled).fc-button-active,
.fc .fc-button-primary:not(:disabled):active {
    background-color: #0099c7;
    border-color: #0099c7;
}

.fc-event {
    cursor: pointer;
    border: none;
    padding: 2px 4px;
}

.fc-event:hover {
    opacity: 0.8;
}

.fc-daygrid-event {
    white-space: normal;
}

.fc .fc-daygrid-day.fc-day-today {
    background-color: #fff9e6;
}

/* Loading overlay */
.fc .fc-loading {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
</style>
