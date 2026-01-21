<?php
/**
 * Sessions Index - List view of all training sessions
 */
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title">My Training Sessions</h1>
            <p class="ds-section-desc">View and manage your scheduled training sessions</p>
        </div>
        <a href="/sessions/calendar" class="btn btn-secondary">
            📅 Calendar View
        </a>
    </div>

    <!-- Filter and Search -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <form style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4);">
            <div>
                <input type="text" id="searchInput" class="form-input" placeholder="Search sessions...">
            </div>
            <div>
                <select id="filterType" class="form-input form-select">
                    <option value="">All Types</option>
                    <option value="online">Online</option>
                    <option value="face_to_face">Face-to-Face</option>
                    <option value="hybrid">Hybrid</option>
                </select>
            </div>
            <div>
                <select id="filterStatus" class="form-input form-select">
                    <option value="">All Statuses</option>
                    <option value="scheduled">Scheduled</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div>
                <select id="filterTime" class="form-input form-select">
                    <option value="all">All Time</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="past">Past</option>
                    <option value="today">Today</option>
                </select>
            </div>
            <div>
                <button id="clearFilters" class="btn btn-secondary" style="width: 100%;">
                    ❌ Clear
                </button>
            </div>
        </form>
    </div>

    <!-- Sessions List -->
    <div>
        <?php if (empty($sessions)): ?>
            <!-- Empty State -->
            <div class="card card-content" style="text-align: center; padding: var(--space-8);">
                <span style="font-size: var(--text-5xl); color: var(--neutral-400);">🗓️</span>
                <h4 class="card-title" style="margin-top: var(--space-4);">No Training Sessions</h4>
                <p class="card-desc">You don't have any scheduled training sessions at the moment.</p>
                <a href="/sessions/calendar" class="btn btn-primary" style="margin-top: var(--space-4);">
                    📅 View Calendar
                </a>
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
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Upcoming Sessions (<?= count($upcomingSessions) ?>)</h5>
                <div class="ds-card-grid" style="margin-bottom: var(--space-8);">
                    <?php foreach ($upcomingSessions as $session): ?>
                        <?php include __DIR__ . '/_session_card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($pastSessions)): ?>
                <!-- Past Sessions -->
                <h5 class="card-title" style="margin-bottom: var(--space-4);">Past Sessions (<?= count($pastSessions) ?>)</h5>
                <div class="ds-card-grid">
                    <?php foreach ($pastSessions as $session): ?>
                        <?php include __DIR__ . '/_session_card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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
