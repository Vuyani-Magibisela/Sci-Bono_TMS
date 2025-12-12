/**
 * Session Form - Interactive session create/edit forms
 * Handles dynamic field visibility, validation, and form submission
 */

document.addEventListener('DOMContentLoaded', function() {
    const sessionForm = document.getElementById('sessionForm');
    const typeRadios = document.querySelectorAll('.session-type-radio');
    const recurringPatternSelect = document.getElementById('recurring_pattern');
    const locationFields = document.getElementById('locationFields');
    const onlineFields = document.getElementById('onlineFields');
    const recurringUntilField = document.getElementById('recurringUntilField');
    const recurringWarning = document.getElementById('recurringWarning');
    const sessionDateInput = document.getElementById('session_date');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const submitBtn = document.getElementById('submitBtn');

    /**
     * Initialize form state based on current values
     */
    function initializeForm() {
        // Set initial visibility based on session type
        updateSessionTypeFields();

        // Set initial recurring fields visibility
        updateRecurringFields();

        // Add event listeners
        attachEventListeners();

        // Enable Bootstrap validation
        enableFormValidation();
    }

    /**
     * Attach all event listeners
     */
    function attachEventListeners() {
        // Session type change
        typeRadios.forEach(radio => {
            radio.addEventListener('change', updateSessionTypeFields);
        });

        // Recurring pattern change
        if (recurringPatternSelect) {
            recurringPatternSelect.addEventListener('change', updateRecurringFields);
        }

        // Date/time validation
        if (sessionDateInput) {
            sessionDateInput.addEventListener('change', validateSessionDate);
        }

        if (startTimeInput && endTimeInput) {
            startTimeInput.addEventListener('change', validateTimes);
            endTimeInput.addEventListener('change', validateTimes);
        }

        // Form submission
        if (sessionForm) {
            sessionForm.addEventListener('submit', handleFormSubmit);
        }
    }

    /**
     * Update field visibility based on session type
     */
    function updateSessionTypeFields() {
        const selectedType = document.querySelector('.session-type-radio:checked')?.value;

        if (!selectedType) return;

        // Location fields (for face_to_face and hybrid)
        const showLocation = selectedType === 'face_to_face' || selectedType === 'hybrid';
        if (locationFields) {
            locationFields.style.display = showLocation ? 'block' : 'none';
            const locationInput = document.getElementById('location');
            if (locationInput) {
                locationInput.required = showLocation;
                if (!showLocation) {
                    locationInput.value = '';
                }
            }
        }

        // Online meeting fields (for online and hybrid)
        const showOnline = selectedType === 'online' || selectedType === 'hybrid';
        if (onlineFields) {
            onlineFields.style.display = showOnline ? 'block' : 'none';
            const meetingLinkInput = document.getElementById('meeting_link');
            if (meetingLinkInput) {
                meetingLinkInput.required = showOnline;
                if (!showOnline) {
                    meetingLinkInput.value = '';
                    const meetingIdInput = document.getElementById('meeting_id');
                    const meetingPasswordInput = document.getElementById('meeting_password');
                    if (meetingIdInput) meetingIdInput.value = '';
                    if (meetingPasswordInput) meetingPasswordInput.value = '';
                }
            }
        }
    }

    /**
     * Update recurring fields visibility and validation
     */
    function updateRecurringFields() {
        if (!recurringPatternSelect) return;

        const pattern = recurringPatternSelect.value;
        const isRecurring = pattern !== 'none';

        // Show/hide recurring until field
        if (recurringUntilField) {
            recurringUntilField.style.display = isRecurring ? 'block' : 'none';
            const recurringUntilInput = document.getElementById('recurring_until');
            if (recurringUntilInput) {
                recurringUntilInput.required = isRecurring;

                // Set minimum date to session date
                if (sessionDateInput && sessionDateInput.value) {
                    recurringUntilInput.min = sessionDateInput.value;
                }

                // Calculate max date (6 months from session date)
                if (sessionDateInput && sessionDateInput.value) {
                    const sessionDate = new Date(sessionDateInput.value);
                    const maxDate = new Date(sessionDate);
                    maxDate.setMonth(maxDate.getMonth() + 6);
                    recurringUntilInput.max = maxDate.toISOString().split('T')[0];
                }
            }
        }

        // Show/hide recurring warning
        if (recurringWarning) {
            recurringWarning.style.display = isRecurring ? 'block' : 'none';
        }

        // Update recurring info text
        updateRecurringInfo(pattern);
    }

    /**
     * Update recurring pattern information
     */
    function updateRecurringInfo(pattern) {
        if (!recurringWarning || !sessionDateInput || !sessionDateInput.value) return;

        const patternLabels = {
            'daily': 'every day',
            'weekly': 'every week on the same day',
            'monthly': 'every month on the same day'
        };

        if (pattern !== 'none' && patternLabels[pattern]) {
            const label = patternLabels[pattern];
            const recurringUntilInput = document.getElementById('recurring_until');

            let infoText = `<i class="bi bi-exclamation-triangle me-2"></i>
                           <strong>Note:</strong> This will create multiple session instances ${label}.`;

            if (recurringUntilInput && recurringUntilInput.value) {
                // Calculate approximate occurrences
                const startDate = new Date(sessionDateInput.value);
                const endDate = new Date(recurringUntilInput.value);
                const occurrences = calculateOccurrences(startDate, endDate, pattern);

                infoText += ` Approximately <strong>${occurrences}</strong> sessions will be created.`;
            }

            infoText += ` Each occurrence can be modified or cancelled individually after creation.`;

            recurringWarning.innerHTML = infoText;
        }
    }

    /**
     * Calculate approximate number of recurring occurrences
     */
    function calculateOccurrences(startDate, endDate, pattern) {
        const diffTime = Math.abs(endDate - startDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        let occurrences = 0;

        switch (pattern) {
            case 'daily':
                occurrences = diffDays;
                break;
            case 'weekly':
                occurrences = Math.floor(diffDays / 7);
                break;
            case 'monthly':
                const months = (endDate.getFullYear() - startDate.getFullYear()) * 12 +
                              (endDate.getMonth() - startDate.getMonth());
                occurrences = months;
                break;
        }

        // Cap at 100 (system limit)
        return Math.min(occurrences, 100);
    }

    /**
     * Validate session date is not in the past
     */
    function validateSessionDate() {
        if (!sessionDateInput) return true;

        const selectedDate = new Date(sessionDateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedDate < today) {
            sessionDateInput.setCustomValidity('Session date cannot be in the past');
            sessionDateInput.classList.add('is-invalid');
            return false;
        } else {
            sessionDateInput.setCustomValidity('');
            sessionDateInput.classList.remove('is-invalid');

            // Update recurring fields if pattern is selected
            if (recurringPatternSelect && recurringPatternSelect.value !== 'none') {
                updateRecurringFields();
            }

            return true;
        }
    }

    /**
     * Validate start and end times
     */
    function validateTimes() {
        if (!startTimeInput || !endTimeInput) return true;

        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;

        if (!startTime || !endTime) return true;

        // Compare times
        if (endTime <= startTime) {
            endTimeInput.setCustomValidity('End time must be after start time');
            endTimeInput.classList.add('is-invalid');
            return false;
        } else {
            endTimeInput.setCustomValidity('');
            endTimeInput.classList.remove('is-invalid');
            return true;
        }
    }

    /**
     * Enable Bootstrap form validation
     */
    function enableFormValidation() {
        if (!sessionForm) return;

        sessionForm.classList.add('needs-validation');

        // Custom validation for session type fields
        sessionForm.addEventListener('submit', function(event) {
            const selectedType = document.querySelector('.session-type-radio:checked')?.value;

            // Validate location for face_to_face and hybrid
            if ((selectedType === 'face_to_face' || selectedType === 'hybrid')) {
                const locationInput = document.getElementById('location');
                if (locationInput && !locationInput.value.trim()) {
                    event.preventDefault();
                    event.stopPropagation();
                    locationInput.classList.add('is-invalid');
                    alert('Please provide a location for in-person sessions');
                    return false;
                }
            }

            // Validate meeting link for online and hybrid
            if ((selectedType === 'online' || selectedType === 'hybrid')) {
                const meetingLinkInput = document.getElementById('meeting_link');
                if (meetingLinkInput && !meetingLinkInput.value.trim()) {
                    event.preventDefault();
                    event.stopPropagation();
                    meetingLinkInput.classList.add('is-invalid');
                    alert('Please provide a meeting link for online sessions');
                    return false;
                }
            }

            // Validate recurring until date
            if (recurringPatternSelect && recurringPatternSelect.value !== 'none') {
                const recurringUntilInput = document.getElementById('recurring_until');
                if (recurringUntilInput && !recurringUntilInput.value) {
                    event.preventDefault();
                    event.stopPropagation();
                    recurringUntilInput.classList.add('is-invalid');
                    alert('Please select an end date for the recurring pattern');
                    return false;
                }
            }
        });
    }

    /**
     * Handle form submission
     */
    function handleFormSubmit(event) {
        // Validate custom fields
        const dateValid = validateSessionDate();
        const timesValid = validateTimes();

        if (!dateValid || !timesValid) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }

        // Check standard validation
        if (!sessionForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            sessionForm.classList.add('was-validated');
            return false;
        }

        // Disable submit button to prevent double submission
        if (submitBtn) {
            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';

            // Re-enable after 5 seconds as fallback
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }, 5000);
        }

        // Show confirmation for recurring sessions
        if (recurringPatternSelect && recurringPatternSelect.value !== 'none') {
            const recurringUntilInput = document.getElementById('recurring_until');
            if (recurringUntilInput && recurringUntilInput.value) {
                const pattern = recurringPatternSelect.value;
                const startDate = new Date(sessionDateInput.value);
                const endDate = new Date(recurringUntilInput.value);
                const occurrences = calculateOccurrences(startDate, endDate, pattern);

                const confirmed = confirm(
                    `This will create approximately ${occurrences} session instances.\n\n` +
                    `Pattern: ${pattern}\n` +
                    `From: ${sessionDateInput.value}\n` +
                    `Until: ${recurringUntilInput.value}\n\n` +
                    `Do you want to continue?`
                );

                if (!confirmed) {
                    event.preventDefault();
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }
                    return false;
                }
            }
        }

        // Allow form to submit
        sessionForm.classList.add('was-validated');
        return true;
    }

    /**
     * Auto-populate session title from course selection
     */
    const courseSelect = document.getElementById('course_id');
    const titleInput = document.getElementById('title');

    if (courseSelect && titleInput) {
        courseSelect.addEventListener('change', function() {
            // Only auto-populate if title is empty
            if (!titleInput.value.trim()) {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    const courseTitle = selectedOption.textContent;

                    // Create a session title suggestion
                    const sessionDate = sessionDateInput?.value;
                    if (sessionDate) {
                        const formattedDate = new Date(sessionDate).toLocaleDateString('en-GB');
                        titleInput.value = `${courseTitle} - ${formattedDate}`;
                    } else {
                        titleInput.value = courseTitle;
                    }
                }
            }
        });
    }

    // Auto-update title when date changes (if course is selected)
    if (sessionDateInput && titleInput && courseSelect) {
        sessionDateInput.addEventListener('change', function() {
            const courseSelected = courseSelect.value;
            const currentTitle = titleInput.value.trim();

            // Only update if a course is selected and title matches the pattern
            if (courseSelected && currentTitle) {
                const courseTitle = courseSelect.options[courseSelect.selectedIndex].textContent;
                const formattedDate = new Date(this.value).toLocaleDateString('en-GB');

                // Update if title appears to be auto-generated
                if (currentTitle.includes(courseTitle)) {
                    titleInput.value = `${courseTitle} - ${formattedDate}`;
                }
            }
        });
    }

    /**
     * Initialize capacity warning
     */
    const capacityInput = document.getElementById('capacity');
    if (capacityInput) {
        capacityInput.addEventListener('input', function() {
            const value = parseInt(this.value);

            if (value > 100) {
                const warningText = document.createElement('small');
                warningText.className = 'text-warning d-block mt-1';
                warningText.id = 'capacityWarning';
                warningText.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>Large capacity - ensure adequate resources';

                // Remove existing warning
                const existingWarning = document.getElementById('capacityWarning');
                if (existingWarning) {
                    existingWarning.remove();
                }

                this.parentElement.appendChild(warningText);
            } else {
                const existingWarning = document.getElementById('capacityWarning');
                if (existingWarning) {
                    existingWarning.remove();
                }
            }
        });
    }

    // Initialize form on page load
    initializeForm();
});

/**
 * Global helper functions
 */

// Reset form to default state
function resetSessionForm() {
    const form = document.getElementById('sessionForm');
    if (form) {
        form.reset();
        form.classList.remove('was-validated');

        // Reset to online type
        const onlineRadio = document.getElementById('type_online');
        if (onlineRadio) {
            onlineRadio.checked = true;
            onlineRadio.dispatchEvent(new Event('change'));
        }

        // Reset recurring pattern
        const recurringSelect = document.getElementById('recurring_pattern');
        if (recurringSelect) {
            recurringSelect.value = 'none';
            recurringSelect.dispatchEvent(new Event('change'));
        }
    }
}

// Validate entire form programmatically
function validateSessionForm() {
    const form = document.getElementById('sessionForm');
    if (!form) return false;

    const isValid = form.checkValidity();
    form.classList.add('was-validated');

    return isValid;
}

// Pre-fill form with session data (for testing or cloning)
function prefillSessionForm(sessionData) {
    if (!sessionData) return;

    // Basic fields
    if (sessionData.course_id) {
        const courseSelect = document.getElementById('course_id');
        if (courseSelect) courseSelect.value = sessionData.course_id;
    }

    if (sessionData.trainer_id) {
        const trainerSelect = document.getElementById('trainer_id');
        if (trainerSelect) trainerSelect.value = sessionData.trainer_id;
    }

    if (sessionData.title) {
        const titleInput = document.getElementById('title');
        if (titleInput) titleInput.value = sessionData.title;
    }

    if (sessionData.description) {
        const descriptionInput = document.getElementById('description');
        if (descriptionInput) descriptionInput.value = sessionData.description;
    }

    // Session type
    if (sessionData.type) {
        const typeRadio = document.getElementById(`type_${sessionData.type}`);
        if (typeRadio) {
            typeRadio.checked = true;
            typeRadio.dispatchEvent(new Event('change'));
        }
    }

    // Location and meeting info
    if (sessionData.location) {
        const locationInput = document.getElementById('location');
        if (locationInput) locationInput.value = sessionData.location;
    }

    if (sessionData.meeting_link) {
        const meetingLinkInput = document.getElementById('meeting_link');
        if (meetingLinkInput) meetingLinkInput.value = sessionData.meeting_link;
    }

    // Date and time
    if (sessionData.session_date) {
        const dateInput = document.getElementById('session_date');
        if (dateInput) dateInput.value = sessionData.session_date;
    }

    if (sessionData.start_time) {
        const startTimeInput = document.getElementById('start_time');
        if (startTimeInput) startTimeInput.value = sessionData.start_time;
    }

    if (sessionData.end_time) {
        const endTimeInput = document.getElementById('end_time');
        if (endTimeInput) endTimeInput.value = sessionData.end_time;
    }

    // Capacity
    if (sessionData.capacity) {
        const capacityInput = document.getElementById('capacity');
        if (capacityInput) capacityInput.value = sessionData.capacity;
    }

    // Notes
    if (sessionData.notes) {
        const notesInput = document.getElementById('notes');
        if (notesInput) notesInput.value = sessionData.notes;
    }
}
