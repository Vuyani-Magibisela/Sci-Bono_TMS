<?php
/**
 * Sessions Index - List view of all training sessions
 */
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">My Training Sessions</h1>
            <p class="text-muted">View and manage your scheduled training sessions</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="/sessions/calendar" class="btn btn-outline-primary me-2">
                <i class="bi bi-calendar3"></i> Calendar View
            </a>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" id="searchInput" class="form-control" placeholder="Search sessions...">
                        </div>
                        <div class="col-md-2">
                            <select id="filterType" class="form-select">
                                <option value="">All Types</option>
                                <option value="online">Online</option>
                                <option value="face_to_face">Face-to-Face</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="filterStatus" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="filterTime" class="form-select">
                                <option value="all">All Time</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="past">Past</option>
                                <option value="today">Today</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button id="clearFilters" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-x-circle"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sessions List -->
    <div class="row">
        <div class="col-12">
            <?php if (empty($sessions)): ?>
                <!-- Empty State -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">No Training Sessions</h4>
                        <p class="text-muted">You don't have any scheduled training sessions at the moment.</p>
                        <a href="/sessions/calendar" class="btn btn-primary mt-3">
                            <i class="bi bi-calendar3"></i> View Calendar
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div id="sessionsList">
                    <?php
                    // Group sessions by upcoming/past
                    $upcomingSessions = array_filter($sessions, function($s) {
                        return strtotime($s['session_date'] . ' ' . $s['end_time']) >= time() && $s['status'] !== 'cancelled';
                    });
                    $pastSessions = array_filter($sessions, function($s) {
                        return strtotime($s['session_date'] . ' ' . $s['end_time']) < time() || $s['status'] === 'cancelled';
                    });
                    ?>

                    <?php if (!empty($upcomingSessions)): ?>
                    <!-- Upcoming Sessions -->
                    <h5 class="mb-3">Upcoming Sessions (<?= count($upcomingSessions) ?>)</h5>
                    <div class="upcoming-sessions mb-5">
                        <?php foreach ($upcomingSessions as $session): ?>
                            <?php include __DIR__ . '/_session_card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($pastSessions)): ?>
                    <!-- Past Sessions -->
                    <h5 class="mb-3">Past Sessions (<?= count($pastSessions) ?>)</h5>
                    <div class="past-sessions">
                        <?php foreach ($pastSessions as $session): ?>
                            <?php include __DIR__ . '/_session_card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Simple client-side filtering
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterType = document.getElementById('filterType');
    const filterStatus = document.getElementById('filterStatus');
    const filterTime = document.getElementById('filterTime');
    const clearFilters = document.getElementById('clearFilters');

    function filterSessions() {
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const typeFilter = filterType?.value || '';
        const statusFilter = filterStatus?.value || '';
        const timeFilter = filterTime?.value || 'all';

        const cards = document.querySelectorAll('.session-card');

        cards.forEach(card => {
            const title = card.dataset.title?.toLowerCase() || '';
            const type = card.dataset.type || '';
            const status = card.dataset.status || '';
            const sessionTime = card.dataset.time || 'upcoming';

            const matchesSearch = title.includes(searchTerm);
            const matchesType = !typeFilter || type === typeFilter;
            const matchesStatus = !statusFilter || status === statusFilter;
            const matchesTime = timeFilter === 'all' || sessionTime === timeFilter;

            if (matchesSearch && matchesType && matchesStatus && matchesTime) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput?.addEventListener('input', filterSessions);
    filterType?.addEventListener('change', filterSessions);
    filterStatus?.addEventListener('change', filterSessions);
    filterTime?.addEventListener('change', filterSessions);

    clearFilters?.addEventListener('click', function() {
        if (searchInput) searchInput.value = '';
        if (filterType) filterType.value = '';
        if (filterStatus) filterStatus.value = '';
        if (filterTime) filterTime.value = 'all';
        filterSessions();
    });
});
</script>
