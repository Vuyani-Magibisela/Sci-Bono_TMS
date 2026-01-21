<?php
/**
 * Session Attendance View
 * Interface for trainers to mark attendance for a session
 */
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Breadcrumb -->
    <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-4);">
        <a href="/sessions" style="color: var(--primary-blue); text-decoration: none;">Sessions</a>
        <span>/</span>
        <a href="/sessions/<?= $session['id'] ?>" style="color: var(--primary-blue); text-decoration: none;"><?= htmlspecialchars($session['title']) ?></a>
        <span>/</span>
        <span>Attendance</span>
    </div>

    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title" style="margin-bottom: var(--space-2);">Mark Attendance</h1>
            <p class="ds-section-desc" style="margin-bottom: var(--space-1);"><?= htmlspecialchars($session['title']) ?></p>
            <small class="card-desc">
                <?= date('d/m/Y', strtotime($session['session_date'])) ?> •
                <?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?>
            </small>
        </div>
        <a href="/sessions/<?= $session['id'] ?>" class="btn btn-secondary">
            ← Back
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 3fr 1fr; gap: var(--space-8);">
        <!-- Main Content -->
        <div>
            <!-- Statistics Summary -->
            <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
                <div class="stat-card">
                    <h4 class="stat-value"><?= $statistics['total'] ?? 0 ?></h4>
                    <small class="stat-label">Total Learners</small>
                </div>
                <div class="stat-card">
                    <h4 class="stat-value" style="color: var(--secondary-green);"><?= $statistics['present_count'] ?? 0 ?></h4>
                    <small class="stat-label">Present</small>
                </div>
                <div class="stat-card">
                    <h4 class="stat-value" style="color: var(--secondary-warm);"><?= $statistics['late_count'] ?? 0 ?></h4>
                    <small class="stat-label">Late</small>
                </div>
                <div class="stat-card">
                    <h4 class="stat-value" style="color: var(--secondary-red);"><?= $statistics['absent_count'] ?? 0 ?></h4>
                    <small class="stat-label">Absent</small>
                </div>
            </div>

            <!-- Bulk Actions Bar -->
            <div class="card card-content" style="margin-bottom: var(--space-8);">
                <div style="display: flex; flex-wrap: wrap; gap: var(--space-4); align-items: center;">
                    <div style="flex-grow: 1; min-width: 200px;">
                        <input type="text" id="searchLearner" class="form-input" placeholder="Search learners...">
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: var(--space-2);">
                        <button type="button" id="selectAllBtn" class="btn btn-sm btn-secondary">
                            ✅ Select All
                        </button>
                        <button type="button" id="markAllPresentBtn" class="btn btn-sm btn-primary">
                            ✔️ Mark All Present
                        </button>
                        <button type="button" id="markAllAbsentBtn" class="btn btn-sm btn-danger">
                            ✖️ Mark All Absent
                        </button>
                        <button type="button" id="saveAttendanceBtn" class="btn btn-sm btn-primary">
                            💾 Save All Changes
                        </button>
                    </div>
                </div>
            </div>

            <!-- Attendance List -->
            <form id="attendanceForm" method="POST" action="<?= url('/sessions/' . $session['id'] . '/attendance/save') ?>">
                <div class="card card-content">
                    <h5 class="card-title" style="margin-bottom: var(--space-4);">Learner Attendance</h5>
                    <?php if (empty($attendance_records)): ?>
                        <div style="text-align: center; padding: var(--space-8); color: var(--neutral-600);">
                            <span style="font-size: var(--text-5xl); color: var(--neutral-400);">👥</span>
                            <p style="margin-top: var(--space-4);">No enrolled learners found for this session.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="ds-table" id="attendanceTable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">
                                            <input type="checkbox" id="selectAll" class="form-checkbox">
                                        </th>
                                        <th style="width: 30%;">Learner</th>
                                        <th style="width: 15%;">Status</th>
                                        <th style="width: 15%;">Check-in Time</th>
                                        <th style="width: 25%;">Notes</th>
                                        <th style="width: 10%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attendance_records as $record): ?>
                                        <tr data-user-id="<?= $record['user_id'] ?>" class="attendance-row">
                                            <td>
                                                <input type="checkbox" class="form-checkbox row-select" name="selected[]" value="<?= $record['user_id'] ?>">
                                            </td>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: var(--space-3);">
                                                    <?php if (!empty($record['profile_photo'])): ?>
                                                        <img src="<?= htmlspecialchars($record['profile_photo']) ?>" alt="" style="border-radius: var(--radius-full); width: 32px; height: 32px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div style="border-radius: var(--radius-full); background-color: var(--neutral-300); color: var(--neutral-800); display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-weight: var(--font-semibold);">
                                                            <?= strtoupper(substr($record['first_name'], 0, 1)) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div style="font-weight: var(--font-medium);"><?= htmlspecialchars($record['first_name']) ?> <?= htmlspecialchars($record['last_name']) ?></div>
                                                        <small class="card-desc"><?= htmlspecialchars($record['email']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <select name="attendance[<?= $record['user_id'] ?>][status]" class="form-input form-select status-select" data-original="<?= $record['status'] ?>">
                                                    <option value="present" <?= $record['status'] === 'present' ? 'selected' : '' ?>>Present</option>
                                                    <option value="late" <?= $record['status'] === 'late' ? 'selected' : '' ?>>Late</option>
                                                    <option value="absent" <?= $record['status'] === 'absent' ? 'selected' : '' ?>>Absent</option>
                                                    <option value="excused" <?= $record['status'] === 'excused' ? 'selected' : '' ?>>Excused</option>
                                                </select>
                                                <input type="hidden" name="attendance[<?= $record['user_id'] ?>][session_id]" value="<?= $session['id'] ?>">
                                                <input type="hidden" name="attendance[<?= $record['user_id'] ?>][user_id]" value="<?= $record['user_id'] ?>">
                                            </td>
                                            <td>
                                                <input type="time" name="attendance[<?= $record['user_id'] ?>][check_in_time]" class="form-input" value="<?= $record['check_in_time'] ? date('H:i', strtotime($record['check_in_time'])) : '' ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="attendance[<?= $record['user_id'] ?>][notes]" class="form-input" placeholder="Optional notes" value="<?= htmlspecialchars($record['notes'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <?php
                                                $statusIcons = [
                                                    'present' => '✅',
                                                    'late' => '⏰',
                                                    'absent' => '🚫',
                                                    'excused' => 'ℹ️'
                                                ];
                                                echo $statusIcons[$record['status']] ?? '';
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    <div style="border-top: 1px solid var(--neutral-200); padding-top: var(--space-4); margin-top: var(--space-4); text-align: right;">
                        <button type="submit" class="btn btn-primary">
                            💾 Save Attendance
                        </button>
                    </div>
                </div>
            </form>        </div>

        <!-- Sidebar -->
        <div>
            <!-- Quick Actions -->
            <div class="card card-content" style="margin-bottom: var(--space-8);">
                <h6 class="card-title" style="margin-bottom: var(--space-4);">Quick Actions</h6>
                <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                    <button type="button" class="btn btn-secondary" onclick="setCurrentTime()">
                        ⏰ Set Current Time
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="clearAllTimes()">
                        ✖️ Clear All Times
                    </button>
                    <a href="/sessions/<?= $session['id'] ?>/roster" class="btn btn-secondary">
                        👥 View Roster
                    </a>
                </div>
            </div>

            <!-- Attendance Guide -->
            <div class="card card-content">
                <h6 class="card-title" style="margin-bottom: var(--space-4);">Status Guide</h6>
                <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                    <div>
                        ✅ <strong>Present:</strong> On time
                    </div>
                    <div>
                        ⏰ <strong>Late:</strong> Arrived late
                    </div>
                    <div>
                        🚫 <strong>Absent:</strong> Did not attend
                    </div>
                    <div>
                        ℹ️ <strong>Excused:</strong> Excused absence
                    </div>
                </div>
            </div>
        </div>    </div>
</div>

<!-- Attendance JavaScript -->
<script src="/assets/js/attendance.js"></script>
