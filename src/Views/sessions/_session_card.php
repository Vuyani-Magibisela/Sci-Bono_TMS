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
$statusBadges = [
    'scheduled' => 'badge-primary',
    'in_progress' => 'badge-warning',
    'completed' => 'badge-success',
    'cancelled' => 'badge-error'
];
$statusClass = $statusBadges[$session['status']] ?? 'badge-default';

// Type badge icons
$typeIcons = [
    'online' => '🖥️',
    'face_to_face' => '🧑‍🤝‍🧑',
    'hybrid' => '🔄'
];
$typeIcon = $typeIcons[$session['type']] ?? '🗓️';
?>

<div class="card card-content session-card"
     style="margin-bottom: var(--space-4);"
     data-title="<?= htmlspecialchars($session['title']) ?>"
     data-type="<?= htmlspecialchars($session['type']) ?>"
     data-status="<?= htmlspecialchars($session['status']) ?>"
     data-time="<?= $timeCategory ?>">
    <div style="display: grid; grid-template-columns: 80px 1fr 120px; gap: var(--space-4); align-items: center;">
        <!-- Date Column -->
        <div style="text-align: center; border-right: 1px solid var(--neutral-200); padding-right: var(--space-4);">
            <div style="font-size: var(--text-3xl); font-weight: var(--font-bold); color: var(--primary-blue);">
                <?= date('d', strtotime($session['session_date'])) ?>
            </div>
            <div style="font-size: var(--text-sm); color: var(--neutral-600);">
                <?= date('M Y', strtotime($session['session_date'])) ?>
            </div>
            <?php if ($isToday): ?>
                <span class="badge badge-success" style="margin-top: var(--space-2);">Today</span>
            <?php endif; ?>
        </div>

        <!-- Session Info Column -->
        <div>
            <h5 class="card-title" style="margin-bottom: var(--space-2);">
                <a href="/sessions/<?= $session['id'] ?>" style="text-decoration: none; color: inherit;">
                    <?= htmlspecialchars($session['title']) ?>
                </a>
            </h5>

            <div style="margin-bottom: var(--space-2);">
                <span class="badge <?= $statusClass ?>" style="margin-right: var(--space-2);">
                    <?= ucfirst($session['status']) ?>
                </span>
                <span class="badge badge-default" style="margin-right: var(--space-2);">
                    <?= $typeIcon ?> <?= ucfirst(str_replace('_', ' ', $session['type'])) ?>
                </span>
            </div>

            <p class="card-desc" style="margin-bottom: var(--space-1);">
                📚 <?= htmlspecialchars($session['course_title'] ?? 'N/A') ?>
            </p>

            <p class="card-desc" style="margin-bottom: var(--space-1);">
                ⏰ <?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?>
            </p>

            <?php if ($session['type'] === 'face_to_face' || $session['type'] === 'hybrid'): ?>
                <?php if (!empty($session['location'])): ?>
                <p class="card-desc" style="margin-bottom: var(--space-1);">
                    📍 <?= htmlspecialchars($session['location']) ?>
                </p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($session['type'] === 'online' || $session['type'] === 'hybrid'): ?>
                <?php if (!empty($session['meeting_link'])): ?>
                <div style="margin-top: var(--space-2);">
                    <a href="<?= htmlspecialchars($session['meeting_link']) ?>"
                       target="_blank"
                       class="btn btn-sm btn-secondary">
                        🔗 Join Meeting
                    </a>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Actions Column -->
        <div style="text-align: right; display: flex; flex-direction: column; gap: var(--space-2);">
            <a href="/sessions/<?= $session['id'] ?>"
               class="btn btn-sm btn-primary">
                👁️ View Details
            </a>

            <a href="/sessions/<?= $session['id'] ?>/ical"
               class="btn btn-sm btn-secondary">
                ICAL
            </a>

            <?php if (isset($session['attendance_status'])): ?>
                <?php
                $attendanceBadge = [
                    'present' => '<span class="badge badge-success" style="width: 100%; margin-top: var(--space-2);">✅ Present</span>',
                    'late' => '<span class="badge badge-warning" style="width: 100%; margin-top: var(--space-2);">⏱️ Late</span>',
                    'absent' => '<span class="badge badge-error" style="width: 100%; margin-top: var(--space-2);">❌ Absent</span>',
                    'excused' => '<span class="badge badge-info" style="width: 100%; margin-top: var(--space-2);">ℹ️ Excused</span>'
                ];
                echo $attendanceBadge[$session['attendance_status']] ?? '';
                ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($session['description'])): ?>
    <div style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--neutral-200);">
        <p class="card-desc">
            ℹ️ <?= htmlspecialchars(substr($session['description'], 0, 150)) ?>
            <?php if (strlen($session['description']) > 150): ?>...<?php endif; ?>
        </p>
    </div>
    <?php endif; ?>
</div>
