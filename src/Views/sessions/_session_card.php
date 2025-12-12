<?php
/**
 * Session Card Component
 * Reusable card for displaying session information in list views
 */

// Determine if session is upcoming or past
$isPast = strtotime($session['session_date'] . ' ' . $session['end_time']) < time();
$timeCategory = $isPast ? 'past' : 'upcoming';
$isToday = $session['session_date'] === date('Y-m-d');
if ($isToday) $timeCategory = 'today';

// Status badge classes
$statusClasses = [
    'scheduled' => 'bg-primary',
    'in_progress' => 'bg-warning',
    'completed' => 'bg-success',
    'cancelled' => 'bg-danger'
];
$statusClass = $statusClasses[$session['status']] ?? 'bg-secondary';

// Type badge classes and icons
$typeData = [
    'online' => ['class' => 'bg-info', 'icon' => 'bi-camera-video'],
    'face_to_face' => ['class' => 'bg-primary', 'icon' => 'bi-people'],
    'hybrid' => ['class' => 'bg-warning', 'icon' => 'bi-diagram-3']
];
$typeInfo = $typeData[$session['type']] ?? ['class' => 'bg-secondary', 'icon' => 'bi-calendar'];
?>

<div class="card border-0 shadow-sm mb-3 session-card"
     data-title="<?= htmlspecialchars($session['title']) ?>"
     data-type="<?= htmlspecialchars($session['type']) ?>"
     data-status="<?= htmlspecialchars($session['status']) ?>"
     data-time="<?= $timeCategory ?>">
    <div class="card-body">
        <div class="row align-items-center">
            <!-- Date Column -->
            <div class="col-md-2 text-center border-end">
                <div class="session-date">
                    <div class="display-6 fw-bold text-primary">
                        <?= date('d', strtotime($session['session_date'])) ?>
                    </div>
                    <div class="text-muted small">
                        <?= date('M Y', strtotime($session['session_date'])) ?>
                    </div>
                    <?php if ($isToday): ?>
                        <span class="badge bg-success mt-2">Today</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Session Info Column -->
            <div class="col-md-7">
                <h5 class="mb-2">
                    <a href="/sessions/<?= $session['id'] ?>" class="text-decoration-none text-dark">
                        <?= htmlspecialchars($session['title']) ?>
                    </a>
                </h5>

                <div class="mb-2">
                    <span class="badge <?= $statusClass ?> me-2">
                        <?= ucfirst($session['status']) ?>
                    </span>
                    <span class="badge <?= $typeInfo['class'] ?> me-2">
                        <i class="bi <?= $typeInfo['icon'] ?>"></i>
                        <?= ucfirst(str_replace('_', ' ', $session['type'])) ?>
                    </span>
                </div>

                <div class="text-muted small">
                    <i class="bi bi-book me-1"></i>
                    <?= htmlspecialchars($session['course_title'] ?? 'N/A') ?>
                </div>

                <div class="text-muted small mt-1">
                    <i class="bi bi-clock me-1"></i>
                    <?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?>
                </div>

                <?php if ($session['type'] === 'face_to_face' || $session['type'] === 'hybrid'): ?>
                    <?php if (!empty($session['location'])): ?>
                    <div class="text-muted small mt-1">
                        <i class="bi bi-geo-alt me-1"></i>
                        <?= htmlspecialchars($session['location']) ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($session['type'] === 'online' || $session['type'] === 'hybrid'): ?>
                    <?php if (!empty($session['meeting_link'])): ?>
                    <div class="mt-2">
                        <a href="<?= htmlspecialchars($session['meeting_link']) ?>"
                           target="_blank"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-camera-video"></i> Join Meeting
                        </a>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Actions Column -->
            <div class="col-md-3 text-end">
                <div class="btn-group-vertical w-100" role="group">
                    <a href="/sessions/<?= $session['id'] ?>"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> View Details
                    </a>

                    <a href="/sessions/<?= $session['id'] ?>/ical"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-download"></i> Download iCal
                    </a>

                    <?php if (isset($session['attendance_status'])): ?>
                        <?php
                        $attendanceBadge = [
                            'present' => '<span class="badge bg-success w-100 mt-2"><i class="bi bi-check-circle"></i> Present</span>',
                            'late' => '<span class="badge bg-warning w-100 mt-2"><i class="bi bi-clock"></i> Late</span>',
                            'absent' => '<span class="badge bg-danger w-100 mt-2"><i class="bi bi-x-circle"></i> Absent</span>',
                            'excused' => '<span class="badge bg-info w-100 mt-2"><i class="bi bi-info-circle"></i> Excused</span>'
                        ];
                        echo $attendanceBadge[$session['attendance_status']] ?? '';
                        ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($session['description'])): ?>
        <div class="row mt-3">
            <div class="col-12">
                <div class="alert alert-light mb-0 small">
                    <i class="bi bi-info-circle me-1"></i>
                    <?= htmlspecialchars(substr($session['description'], 0, 150)) ?>
                    <?php if (strlen($session['description']) > 150): ?>...<?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
