<?php
/**
 * Session Attendance View
 * Interface for trainers to mark attendance for a session
 */
?>

<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/sessions">Sessions</a></li>
            <li class="breadcrumb-item"><a href="/sessions/<?= $session['id'] ?>"><?= htmlspecialchars($session['title']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Attendance</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-2">Mark Attendance</h1>
            <p class="text-muted mb-0"><?= htmlspecialchars($session['title']) ?></p>
            <small class="text-muted">
                <?= date('d/m/Y', strtotime($session['session_date'])) ?> •
                <?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?>
            </small>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="/sessions/<?= $session['id'] ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Statistics Summary -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 class="mb-0 text-primary"><?= $statistics['total'] ?? 0 ?></h4>
                            <small class="text-muted">Total Learners</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 class="mb-0 text-success"><?= $statistics['present_count'] ?? 0 ?></h4>
                            <small class="text-muted">Present</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 class="mb-0 text-warning"><?= $statistics['late_count'] ?? 0 ?></h4>
                            <small class="text-muted">Late</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 class="mb-0 text-danger"><?= $statistics['absent_count'] ?? 0 ?></h4>
                            <small class="text-muted">Absent</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk Actions Bar -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <input type="text" id="searchLearner" class="form-control" placeholder="Search learners...">
                        </div>
                        <div class="col-md-8 text-md-end">
                            <button type="button" id="selectAllBtn" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-check-square"></i> Select All
                            </button>
                            <button type="button" id="markAllPresentBtn" class="btn btn-success btn-sm">
                                <i class="bi bi-check-circle"></i> Mark All Present
                            </button>
                            <button type="button" id="markAllAbsentBtn" class="btn btn-danger btn-sm">
                                <i class="bi bi-x-circle"></i> Mark All Absent
                            </button>
                            <button type="button" id="saveAttendanceBtn" class="btn btn-primary btn-sm">
                                <i class="bi bi-save"></i> Save All Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance List -->
            <form id="attendanceForm" method="POST" action="/sessions/<?= $session['id'] ?>/attendance/save">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Learner Attendance</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($attendance_records)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">No enrolled learners found for this session.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="attendanceTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">
                                                <input type="checkbox" id="selectAll" class="form-check-input">
                                            </th>
                                            <th width="30%">Learner</th>
                                            <th width="15%">Status</th>
                                            <th width="15%">Check-in Time</th>
                                            <th width="25%">Notes</th>
                                            <th width="10%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($attendance_records as $record): ?>
                                            <tr data-user-id="<?= $record['user_id'] ?>" class="attendance-row">
                                                <td>
                                                    <input type="checkbox" class="form-check-input row-select" name="selected[]" value="<?= $record['user_id'] ?>">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if (!empty($record['profile_photo'])): ?>
                                                            <img src="<?= htmlspecialchars($record['profile_photo']) ?>" alt="" class="rounded-circle me-2" width="32" height="32">
                                                        <?php else: ?>
                                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                                <?= strtoupper(substr($record['first_name'], 0, 1)) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <div><?= htmlspecialchars($record['first_name']) ?> <?= htmlspecialchars($record['last_name']) ?></div>
                                                            <small class="text-muted"><?= htmlspecialchars($record['email']) ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select name="attendance[<?= $record['user_id'] ?>][status]" class="form-select form-select-sm status-select" data-original="<?= $record['status'] ?>">
                                                        <option value="present" <?= $record['status'] === 'present' ? 'selected' : '' ?>>Present</option>
                                                        <option value="late" <?= $record['status'] === 'late' ? 'selected' : '' ?>>Late</option>
                                                        <option value="absent" <?= $record['status'] === 'absent' ? 'selected' : '' ?>>Absent</option>
                                                        <option value="excused" <?= $record['status'] === 'excused' ? 'selected' : '' ?>>Excused</option>
                                                    </select>
                                                    <input type="hidden" name="attendance[<?= $record['user_id'] ?>][session_id]" value="<?= $session['id'] ?>">
                                                    <input type="hidden" name="attendance[<?= $record['user_id'] ?>][user_id]" value="<?= $record['user_id'] ?>">
                                                </td>
                                                <td>
                                                    <input type="time" name="attendance[<?= $record['user_id'] ?>][check_in_time]" class="form-control form-control-sm check-in-time" value="<?= $record['check_in_time'] ? date('H:i', strtotime($record['check_in_time'])) : '' ?>">
                                                </td>
                                                <td>
                                                    <input type="text" name="attendance[<?= $record['user_id'] ?>][notes]" class="form-control form-control-sm" placeholder="Optional notes" value="<?= htmlspecialchars($record['notes'] ?? '') ?>">
                                                </td>
                                                <td>
                                                    <?php
                                                    $statusIcons = [
                                                        'present' => '<i class="bi bi-check-circle text-success"></i>',
                                                        'late' => '<i class="bi bi-clock text-warning"></i>',
                                                        'absent' => '<i class="bi bi-x-circle text-danger"></i>',
                                                        'excused' => '<i class="bi bi-info-circle text-info"></i>'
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
                    </div>
                    <?php if (!empty($attendance_records)): ?>
                    <div class="card-footer bg-white text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Attendance
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-3">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setCurrentTime()">
                            <i class="bi bi-clock"></i> Set Current Time
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearAllTimes()">
                            <i class="bi bi-x"></i> Clear All Times
                        </button>
                        <a href="/sessions/<?= $session['id'] ?>/roster" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-people"></i> View Roster
                        </a>
                    </div>
                </div>
            </div>

            <!-- Attendance Guide -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">Status Guide</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <strong>Present:</strong> On time
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-clock text-warning me-2"></i>
                        <strong>Late:</strong> Arrived late
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-x-circle text-danger me-2"></i>
                        <strong>Absent:</strong> Did not attend
                    </div>
                    <div>
                        <i class="bi bi-info-circle text-info me-2"></i>
                        <strong>Excused:</strong> Excused absence
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance JavaScript -->
<script src="/assets/js/attendance.js"></script>
