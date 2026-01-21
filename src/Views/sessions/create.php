<?php
/**
 * Create Training Session View
 * Form for scheduling new training sessions with recurring options
 */

// Get available courses for dropdown
$availableCourses = $courses ?? [];
$availableTrainers = $trainers ?? [];
$selectedCourseId = $course_id ?? null;
?>

<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/sessions">Sessions</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create Session</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-2">Schedule Training Session</h1>
            <p class="text-muted">Create a new training session with optional recurring schedule</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="/sessions/calendar" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Calendar
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <form id="sessionForm" method="POST" action="<?= url('/sessions') ?>" class="needs-validation" novalidate>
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
                            <select class="form-select" id="course_id" name="course_id" required>
                                <option value="">Select a course...</option>
                                <?php foreach ($availableCourses as $course): ?>
                                    <option value="<?= $course['id'] ?>"
                                            <?= $selectedCourseId == $course['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($course['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a course.</div>
                        </div>

                        <!-- Trainer Selection -->
                        <div class="mb-3">
                            <label for="trainer_id" class="form-label">Trainer *</label>
                            <select class="form-select" id="trainer_id" name="trainer_id" required>
                                <option value="">Select a trainer...</option>
                                <?php foreach ($availableTrainers as $trainer): ?>
                                    <option value="<?= $trainer['id'] ?>">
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
                                   placeholder="e.g., Introduction to Networking" required maxlength="255">
                            <div class="invalid-feedback">Please provide a session title.</div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description"
                                      rows="3" placeholder="Session objectives and agenda..."></textarea>
                            <small class="text-muted">Optional: Provide details about what will be covered</small>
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
                                               name="type" id="type_online" value="online" checked>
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
                                               name="type" id="type_face_to_face" value="face_to_face">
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
                                               name="type" id="type_hybrid" value="hybrid">
                                        <label class="form-check-label" for="type_hybrid">
                                            <i class="bi bi-diagram-3 text-warning"></i>
                                            <strong>Hybrid</strong>
                                            <small class="d-block text-muted">Both virtual and in-person</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location Fields (for face_to_face and hybrid) -->
                        <div id="locationFields" class="mb-3" style="display: none;">
                            <label for="location" class="form-label">
                                Location *
                                <i class="bi bi-geo-alt text-primary"></i>
                            </label>
                            <input type="text" class="form-control" id="location" name="location"
                                   placeholder="e.g., Training Room 1, Sci-Bono Discovery Centre">
                            <div class="invalid-feedback">Please provide a location for in-person sessions.</div>
                        </div>

                        <!-- Online Meeting Fields (for online and hybrid) -->
                        <div id="onlineFields">
                            <div class="mb-3">
                                <label for="meeting_link" class="form-label">
                                    Meeting Link *
                                    <i class="bi bi-link-45deg text-info"></i>
                                </label>
                                <input type="url" class="form-control" id="meeting_link" name="meeting_link"
                                       placeholder="https://zoom.us/j/123456789">
                                <div class="invalid-feedback">Please provide a valid meeting link.</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="meeting_id" class="form-label">Meeting ID (optional)</label>
                                    <input type="text" class="form-control" id="meeting_id" name="meeting_id"
                                           placeholder="123 456 789">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="meeting_password" class="form-label">Meeting Password (optional)</label>
                                    <input type="text" class="form-control" id="meeting_password" name="meeting_password"
                                           placeholder="abc123">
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
                                   min="1" max="1000" placeholder="e.g., 30">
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
                                       required min="<?= date('Y-m-d') ?>">
                                <div class="invalid-feedback">Please select a valid date.</div>
                            </div>

                            <!-- Start Time -->
                            <div class="col-md-4 mb-3">
                                <label for="start_time" class="form-label">Start Time *</label>
                                <input type="time" class="form-control" id="start_time" name="start_time" required>
                                <div class="invalid-feedback">Please select a start time.</div>
                            </div>

                            <!-- End Time -->
                            <div class="col-md-4 mb-3">
                                <label for="end_time" class="form-label">End Time *</label>
                                <input type="time" class="form-control" id="end_time" name="end_time" required>
                                <div class="invalid-feedback">Please select an end time.</div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-2">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>All times are in South African Standard Time (SAST)</small>
                        </div>
                    </div>
                </div>

                <!-- Recurring Pattern Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-arrow-repeat text-primary me-2"></i>
                            Recurring Pattern
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="recurring_pattern" class="form-label">Repeat Schedule</label>
                            <select class="form-select" id="recurring_pattern" name="recurring_pattern">
                                <option value="none" selected>Does not repeat</option>
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly (same day of week)</option>
                                <option value="monthly">Monthly (same day of month)</option>
                            </select>
                        </div>

                        <!-- Recurring Until Field (shown when recurring is selected) -->
                        <div id="recurringUntilField" style="display: none;">
                            <label for="recurring_until" class="form-label">Repeat Until</label>
                            <input type="date" class="form-control" id="recurring_until" name="recurring_until"
                                   min="<?= date('Y-m-d') ?>">
                            <small class="text-muted">
                                Maximum 6 months or 100 occurrences from the start date
                            </small>
                        </div>

                        <div class="alert alert-warning mt-3" id="recurringWarning" style="display: none;">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Note:</strong> This will create multiple session instances.
                            Each occurrence can be modified or cancelled individually after creation.
                        </div>
                    </div>
                </div>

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
                            <textarea class="form-control" id="notes" name="notes"
                                      rows="3" placeholder="Internal notes for trainers and administrators..."></textarea>
                            <small class="text-muted">Optional: These notes are not visible to learners</small>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="/sessions/calendar" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-calendar-plus"></i> Create Session
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Guide Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="bi bi-lightbulb text-warning"></i>
                        Quick Guide
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Session Types</h6>
                    <ul class="small mb-3">
                        <li><strong>Online:</strong> Virtual meeting only (requires meeting link)</li>
                        <li><strong>Face-to-Face:</strong> In-person at a physical location</li>
                        <li><strong>Hybrid:</strong> Simultaneous online and in-person</li>
                    </ul>

                    <h6 class="text-primary">Recurring Patterns</h6>
                    <ul class="small mb-3">
                        <li><strong>Daily:</strong> Session repeats every day</li>
                        <li><strong>Weekly:</strong> Same day of the week (e.g., every Monday)</li>
                        <li><strong>Monthly:</strong> Same day of the month (e.g., 15th of each month)</li>
                    </ul>

                    <h6 class="text-primary">Reminders</h6>
                    <p class="small mb-0">
                        Enrolled learners will automatically receive email reminders:
                    </p>
                    <ul class="small">
                        <li>24 hours before session</li>
                        <li>1 hour before session</li>
                        <li>15 minutes before session</li>
                    </ul>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="text-primary">
                        <i class="bi bi-info-circle me-1"></i>
                        Tips
                    </h6>
                    <ul class="small mb-0">
                        <li>Sessions can only be created for courses you are assigned to</li>
                        <li>Ensure meeting links are tested before the session</li>
                        <li>Check room availability before scheduling face-to-face sessions</li>
                        <li>Consider time zones when scheduling online sessions</li>
                        <li>Recurring sessions can be individually modified after creation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Session Form JavaScript -->
<script src="/assets/js/session-form.js"></script>
