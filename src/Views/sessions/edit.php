<?php
/**
 * Edit Training Session View
 * Form for updating existing training sessions
 */

// Session data passed from controller
$session = $session ?? [];
$availableCourses = $courses ?? [];
$availableTrainers = $trainers ?? [];

// Prevent editing if session is cancelled or completed
$canEdit = !in_array($session['status'], ['completed', 'cancelled']);
$isRecurringChild = !empty($session['parent_session_id']);
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Breadcrumb -->
    <div style="font-size: var(--text-sm); color: var(--neutral-500); margin-bottom: var(--space-4);">
        <a href="/sessions" style="color: var(--primary-blue); text-decoration: none;">Sessions</a>
        <span>/</span>
        <a href="/sessions/<?= $session['id'] ?>" style="color: var(--primary-blue); text-decoration: none;"><?= htmlspecialchars($session['title']) ?></a>
        <span>/</span>
        <span>Edit</span>
    </div>

    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title" style="margin-bottom: var(--space-2);">Edit Training Session</h1>
            <p class="ds-section-desc">Update session details and delivery information</p>
            <?php if ($isRecurringChild): ?>
                <div class="card card-content" style="background-color: var(--neutral-100); border-left: 4px solid var(--primary-blue); margin-top: var(--space-4);">
                    <p class="card-desc">
                        ℹ️ This is part of a recurring series. Changes made here only affect this occurrence.
                    </p>
                </div>
            <?php endif; ?>
        </div>
        <a href="/sessions/<?= $session['id'] ?>" class="btn btn-secondary">
            ← Back to Session
        </a>
    </div>

    <?php if (!$canEdit): ?>
        <div class="card card-content" style="background-color: var(--secondary-warm); color: var(--neutral-900); margin-bottom: var(--space-8);">
            ⚠️ <strong>Warning:</strong> This session cannot be edited because it is <?= $session['status'] ?>.
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <form id="sessionForm" method="POST" action="<?= url('/sessions/' . $session['id'] . '/update') ?>"
                  class="needs-validation" novalidate <?= !$canEdit ? 'disabled' : '' ?>>

                <!-- Basic Information Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Basic Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Course Selection -->
                        <div class="mb-3">
                            <label for="course_id" class="form-label">Course *</label>
                            <select class="form-select" id="course_id" name="course_id" required
                                    <?= !$canEdit ? 'disabled' : '' ?>>
                                <option value="">Select a course...</option>
                                <?php foreach ($availableCourses as $course): ?>
                                    <option value="<?= $course['id'] ?>"
                                            <?= $session['course_id'] == $course['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($course['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a course.</div>
                        </div>

                        <!-- Trainer Selection -->
                        <div class="mb-3">
                            <label for="trainer_id" class="form-label">Trainer *</label>
                            <select class="form-select" id="trainer_id" name="trainer_id" required
                                    <?= !$canEdit ? 'disabled' : '' ?>>
                                <option value="">Select a trainer...</option>
                                <?php foreach ($availableTrainers as $trainer): ?>
                                    <option value="<?= $trainer['id'] ?>"
                                            <?= $session['trainer_id'] == $trainer['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($trainer['first_name']) ?>
                                        <?= htmlspecialchars($trainer['last_name']) ?>
                                        (<?= htmlspecialchars($trainer['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a trainer.</div>
                        </div>

                        <!-- Session Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Session Title *</label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="<?= htmlspecialchars($session['title']) ?>"
                                   required maxlength="255" <?= !$canEdit ? 'disabled' : '' ?>>
                            <div class="invalid-feedback">Please provide a session title.</div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description"
                                      rows="3" <?= !$canEdit ? 'disabled' : '' ?>><?= htmlspecialchars($session['description'] ?? '') ?></textarea>
                            <small class="text-muted">Optional: Provide details about what will be covered</small>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required
                                    <?= !$canEdit ? 'disabled' : '' ?>>
                                <option value="scheduled" <?= $session['status'] === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                <option value="in_progress" <?= $session['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="completed" <?= $session['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $session['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <div class="invalid-feedback">Please select a status.</div>
                        </div>
                    </div>
                </div>

                <!-- Session Type & Delivery Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-gear text-primary me-2"></i>
                            Session Type & Delivery
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Session Type -->
                        <div class="mb-4">
                            <label class="form-label">Session Type *</label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input session-type-radio" type="radio"
                                               name="type" id="type_online" value="online"
                                               <?= $session['type'] === 'online' ? 'checked' : '' ?>
                                               <?= !$canEdit ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="type_online">
                                            <i class="bi bi-camera-video text-info"></i>
                                            <strong>Online</strong>
                                            <small class="d-block text-muted">Virtual meeting only</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input session-type-radio" type="radio"
                                               name="type" id="type_face_to_face" value="face_to_face"
                                               <?= $session['type'] === 'face_to_face' ? 'checked' : '' ?>
                                               <?= !$canEdit ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="type_face_to_face">
                                            <i class="bi bi-people text-primary"></i>
                                            <strong>Face-to-Face</strong>
                                            <small class="d-block text-muted">In-person only</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input session-type-radio" type="radio"
                                               name="type" id="type_hybrid" value="hybrid"
                                               <?= $session['type'] === 'hybrid' ? 'checked' : '' ?>
                                               <?= !$canEdit ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="type_hybrid">
                                            <i class="bi bi-diagram-3 text-warning"></i>
                                            <strong>Hybrid</strong>
                                            <small class="d-block text-muted">Both virtual and in-person</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location Fields -->
                        <div id="locationFields" class="mb-3"
                             style="display: <?= in_array($session['type'], ['face_to_face', 'hybrid']) ? 'block' : 'none' ?>;">
                            <label for="location" class="form-label">
                                Location *
                                <i class="bi bi-geo-alt text-primary"></i>
                            </label>
                            <input type="text" class="form-control" id="location" name="location"
                                   value="<?= htmlspecialchars($session['location'] ?? '') ?>"
                                   placeholder="e.g., Training Room 1, Sci-Bono Discovery Centre"
                                   <?= !$canEdit ? 'disabled' : '' ?>>
                            <div class="invalid-feedback">Please provide a location for in-person sessions.</div>
                        </div>

                        <!-- Online Meeting Fields -->
                        <div id="onlineFields"
                             style="display: <?= in_array($session['type'], ['online', 'hybrid']) ? 'block' : 'none' ?>;">
                            <div class="mb-3">
                                <label for="meeting_link" class="form-label">
                                    Meeting Link *
                                    <i class="bi bi-link-45deg text-info"></i>
                                </label>
                                <input type="url" class="form-control" id="meeting_link" name="meeting_link"
                                       value="<?= htmlspecialchars($session['meeting_link'] ?? '') ?>"
                                       placeholder="https://zoom.us/j/123456789"
                                       <?= !$canEdit ? 'disabled' : '' ?>>
                                <div class="invalid-feedback">Please provide a valid meeting link.</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="meeting_id" class="form-label">Meeting ID (optional)</label>
                                    <input type="text" class="form-control" id="meeting_id" name="meeting_id"
                                           value="<?= htmlspecialchars($session['meeting_id'] ?? '') ?>"
                                           placeholder="123 456 789" <?= !$canEdit ? 'disabled' : '' ?>>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="meeting_password" class="form-label">Meeting Password (optional)</label>
                                    <input type="text" class="form-control" id="meeting_password" name="meeting_password"
                                           value="<?= htmlspecialchars($session['meeting_password'] ?? '') ?>"
                                           placeholder="abc123" <?= !$canEdit ? 'disabled' : '' ?>>
                                </div>
                            </div>
                        </div>

                        <!-- Capacity -->
                        <div class="mb-3">
                            <label for="capacity" class="form-label">
                                Maximum Capacity
                                <i class="bi bi-people text-secondary"></i>
                            </label>
                            <input type="number" class="form-control" id="capacity" name="capacity"
                                   min="1" max="1000" value="<?= $session['capacity'] ?? '' ?>"
                                   placeholder="e.g., 30" <?= !$canEdit ? 'disabled' : '' ?>>
                            <small class="text-muted">Optional: Leave blank for unlimited capacity</small>
                        </div>
                    </div>
                </div>

                <!-- Date & Time Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar3 text-primary me-2"></i>
                            Date & Time
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Session Date -->
                            <div class="col-md-4 mb-3">
                                <label for="session_date" class="form-label">Session Date *</label>
                                <input type="date" class="form-control" id="session_date" name="session_date"
                                       value="<?= $session['session_date'] ?>" required
                                       min="<?= date('Y-m-d') ?>" <?= !$canEdit ? 'disabled' : '' ?>>
                                <div class="invalid-feedback">Please select a valid date.</div>
                            </div>

                            <!-- Start Time -->
                            <div class="col-md-4 mb-3">
                                <label for="start_time" class="form-label">Start Time *</label>
                                <input type="time" class="form-control" id="start_time" name="start_time"
                                       value="<?= substr($session['start_time'], 0, 5) ?>" required
                                       <?= !$canEdit ? 'disabled' : '' ?>>
                                <div class="invalid-feedback">Please select a start time.</div>
                            </div>

                            <!-- End Time -->
                            <div class="col-md-4 mb-3">
                                <label for="end_time" class="form-label">End Time *</label>
                                <input type="time" class="form-control" id="end_time" name="end_time"
                                       value="<?= substr($session['end_time'], 0, 5) ?>" required
                                       <?= !$canEdit ? 'disabled' : '' ?>>
                                <div class="invalid-feedback">Please select an end time.</div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-2">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>All times are in South African Standard Time (SAST)</small>
                        </div>
                    </div>
                </div>

                <!-- Recurring Info (Read-only for child sessions) -->
                <?php if ($isRecurringChild): ?>
                <div class="card border-0 shadow-sm mb-4 bg-light">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-arrow-repeat text-primary me-2"></i>
                            Recurring Series
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            <i class="bi bi-info-circle text-info me-2"></i>
                            This session is part of a recurring series.
                            <a href="/sessions/<?= $session['parent_session_id'] ?>">View parent session</a>
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Additional Notes Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-journal-text text-primary me-2"></i>
                            Additional Notes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="notes" class="form-label">Internal Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                      <?= !$canEdit ? 'disabled' : '' ?>><?= htmlspecialchars($session['notes'] ?? '') ?></textarea>
                            <small class="text-muted">Optional: These notes are not visible to learners</small>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <?php if ($canEdit): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="/sessions/<?= $session['id'] ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="bi bi-save"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Session Info Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="bi bi-info-circle text-info"></i>
                        Session Information
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2">
                        <strong>Created:</strong><br>
                        <?= date('d/m/Y H:i', strtotime($session['created_at'])) ?>
                    </p>
                    <p class="small mb-2">
                        <strong>Last Updated:</strong><br>
                        <?= date('d/m/Y H:i', strtotime($session['updated_at'])) ?>
                    </p>
                    <?php if (!empty($session['created_by'])): ?>
                    <p class="small mb-0">
                        <strong>Created By:</strong><br>
                        User ID: <?= $session['created_by'] ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Warning Card -->
            <div class="card border-0 shadow-sm bg-warning bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Important
                    </h6>
                    <ul class="small mb-0">
                        <li>Changes to session details will notify all enrolled learners</li>
                        <li>If changing the date/time significantly, consider canceling and creating a new session</li>
                        <li>Location and meeting link changes are sent via email immediately</li>
                        <li>Marking as "Completed" will finalize attendance records</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Session Form JavaScript -->
<script src="/assets/js/session-form.js"></script>
