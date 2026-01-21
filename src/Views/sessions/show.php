<?php
/**
 * Session Details View
 * Full details for a single training session
 */

$statusBadges = [
    'scheduled' => 'bg-primary',
    'in_progress' => 'bg-warning',
    'completed' => 'bg-success',
    'cancelled' => 'bg-danger'
];
$statusClass = $statusBadges[$session['status']] ?? 'bg-secondary';

$typeIcons = [
    'online' => 'bi-camera-video',
    'face_to_face' => 'bi-people',
    'hybrid' => 'bi-diagram-3'
];
$typeIcon = $typeIcons[$session['type']] ?? 'bi-calendar';

$isUpcoming = strtotime($session['session_date'] . ' ' . $session['start_time']) > time();
$isPast = strtotime($session['session_date'] . ' ' . $session['end_time']) < time();
?>

<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/sessions">Sessions</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($session['title']) ?></li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-2"><?= htmlspecialchars($session['title']) ?></h1>
            <div class="mb-2">
                <span class="badge <?= $statusClass ?> me-2">
                    <?= ucfirst(str_replace('_', ' ', $session['status'])) ?>
                </span>
                <span class="badge bg-info">
                    <i class="bi <?= $typeIcon ?>"></i>
                    <?= ucfirst(str_replace('_', ' ', $session['type'])) ?>
                </span>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="/sessions/calendar" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i> Back to Calendar
            </a>
            <?php if ($is_trainer): ?>
                <a href="/sessions/<?= $session['id'] ?>/edit" class="btn btn-outline-primary me-2">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="/sessions/<?= $session['id'] ?>/attendance" class="btn btn-primary">
                    <i class="bi bi-check2-square"></i> Attendance
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Session Details Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Session Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-book text-primary me-2"></i>
                                <strong>Course:</strong><br>
                                <span class="ms-4"><?= htmlspecialchars($session['course_title'] ?? 'N/A') ?></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-person text-primary me-2"></i>
                                <strong>Trainer:</strong><br>
                                <span class="ms-4"><?= htmlspecialchars($session['trainer_first_name'] ?? '') ?> <?= htmlspecialchars($session['trainer_last_name'] ?? '') ?></span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-calendar3 text-primary me-2"></i>
                                <strong>Date:</strong><br>
                                <span class="ms-4"><?= date('d/m/Y', strtotime($session['session_date'])) ?></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-clock text-primary me-2"></i>
                                <strong>Time:</strong><br>
                                <span class="ms-4"><?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?></span>
                            </p>
                        </div>
                    </div>

                    <?php if ($session['type'] === 'face_to_face' || $session['type'] === 'hybrid'): ?>
                        <?php if (!empty($session['location'])): ?>
                        <div class="mb-3">
                            <p class="mb-2">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                <strong>Location:</strong><br>
                                <span class="ms-4"><?= htmlspecialchars($session['location']) ?></span>
                            </p>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($session['type'] === 'online' || $session['type'] === 'hybrid'): ?>
                        <?php if (!empty($session['meeting_link'])): ?>
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="bi bi-camera-video me-2"></i>Online Meeting Details
                            </h6>
                            <a href="<?= htmlspecialchars($session['meeting_link']) ?>"
                               target="_blank"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-box-arrow-up-right"></i> Join Meeting
                            </a>
                            <?php if (!empty($session['meeting_id'])): ?>
                                <p class="mb-0 mt-2 small">
                                    <strong>Meeting ID:</strong> <?= htmlspecialchars($session['meeting_id']) ?>
                                    <?php if (!empty($session['meeting_password'])): ?>
                                    <br><strong>Password:</strong> <?= htmlspecialchars($session['meeting_password']) ?>
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if (!empty($session['capacity'])): ?>
                    <div class="mb-3">
                        <p class="mb-2">
                            <i class="bi bi-people text-primary me-2"></i>
                            <strong>Capacity:</strong><br>
                            <span class="ms-4"><?= htmlspecialchars($session['capacity']) ?> participants</span>
                        </p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($session['description'])): ?>
                    <div class="mt-4">
                        <h6 class="mb-2">Description</h6>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($session['description'])) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($session['notes'])): ?>
                    <div class="mt-4">
                        <h6 class="mb-2">Notes</h6>
                        <div class="alert alert-light">
                            <?= nl2br(htmlspecialchars($session['notes'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/sessions/<?= $session['id'] ?>/ical"
                           class="btn btn-outline-primary">
                            <i class="bi bi-download"></i> Download iCal File
                        </a>

                        <?php if ($is_trainer): ?>
                        <a href="/sessions/<?= $session['id'] ?>/roster"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-people"></i> View Roster
                        </a>

                        <?php if ($session['status'] === 'scheduled'): ?>
                        <button type="button"
                                class="btn btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle"></i> Cancel Session
                        </button>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Statistics Card -->
            <?php if (!empty($statistics)): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Attendance Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <h3 class="mb-0 text-primary"><?= $statistics['total_enrolled'] ?? 0 ?></h3>
                            <small class="text-muted">Enrolled</small>
                        </div>
                        <div class="col-6 mb-3">
                            <h3 class="mb-0 text-success"><?= $statistics['present_count'] ?? 0 ?></h3>
                            <small class="text-muted">Present</small>
                        </div>
                        <div class="col-6">
                            <h3 class="mb-0 text-warning"><?= $statistics['late_count'] ?? 0 ?></h3>
                            <small class="text-muted">Late</small>
                        </div>
                        <div class="col-6">
                            <h3 class="mb-0 text-danger"><?= $statistics['absent_count'] ?? 0 ?></h3>
                            <small class="text-muted">Absent</small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Countdown/Time Info -->
            <?php if ($isUpcoming): ?>
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body text-center">
                    <h6 class="mb-3">Session starts in:</h6>
                    <div id="countdown" class="display-6">
                        <!-- JavaScript countdown will go here -->
                    </div>
                </div>
            </div>
            <?php elseif ($session['status'] === 'completed'): ?>
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle display-4"></i>
                    <h6 class="mt-3">Session Completed</h6>
                </div>
            </div>
            <?php elseif ($session['status'] === 'cancelled'): ?>
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body text-center">
                    <i class="bi bi-x-circle display-4"></i>
                    <h6 class="mt-3">Session Cancelled</h6>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Cancel Session Modal -->
<?php if ($is_trainer && $session['status'] === 'scheduled'): ?>
<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('/sessions/' . $session['id'] . '/cancel') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Session</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to cancel this session? All enrolled learners will be notified.</p>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Cancellation Reason *</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Cancel Session</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($isUpcoming): ?>
<script>
// Countdown timer
const countdownEl = document.getElementById('countdown');
if (countdownEl) {
    const sessionDate = new Date('<?= $session['session_date'] ?> <?= $session['start_time'] ?>').getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = sessionDate - now;

        if (distance < 0) {
            countdownEl.innerHTML = "Starting soon!";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        if (days > 0) {
            countdownEl.innerHTML = `${days}d ${hours}h ${minutes}m`;
        } else if (hours > 0) {
            countdownEl.innerHTML = `${hours}h ${minutes}m ${seconds}s`;
        } else {
            countdownEl.innerHTML = `${minutes}m ${seconds}s`;
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
}
</script>
<?php endif; ?>
