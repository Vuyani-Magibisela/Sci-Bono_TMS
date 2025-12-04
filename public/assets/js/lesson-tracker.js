/**
 * Lesson Time Tracker
 *
 * Tracks time spent on lessons and saves progress automatically
 */
class LessonTracker {
    constructor(enrollmentId, lessonId) {
        this.enrollmentId = enrollmentId;
        this.lessonId = lessonId;
        this.startTime = Date.now();
        this.totalTime = 0;
        this.isActive = true;
        this.saveInterval = null;

        this.init();
    }

    init() {
        // Save progress every 30 seconds
        this.saveInterval = setInterval(() => {
            if (this.isActive) {
                this.saveTimeSpent();
            }
        }, 30000); // 30 seconds

        // Pause on window blur (user switched tabs)
        window.addEventListener('blur', () => {
            this.isActive = false;
            this.saveTimeSpent();
        });

        // Resume on window focus
        window.addEventListener('focus', () => {
            this.isActive = true;
            this.startTime = Date.now();
        });

        // Save before page unload
        window.addEventListener('beforeunload', () => {
            this.saveTimeSpent();
        });

        // Track access on page load
        this.trackAccess();
    }

    calculateElapsedTime() {
        if (!this.isActive) return 0;
        return Math.floor((Date.now() - this.startTime) / 1000); // seconds
    }

    async saveTimeSpent() {
        const elapsed = this.calculateElapsedTime();
        if (elapsed === 0) return;

        this.totalTime += elapsed;
        this.startTime = Date.now();

        try {
            const response = await fetch('/api/progress/update-time', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    enrollment_id: this.enrollmentId,
                    lesson_id: this.lessonId,
                    time_spent: elapsed
                })
            });

            if (!response.ok) {
                console.error('Failed to save time spent');
            }
        } catch (error) {
            console.error('Error saving time:', error);
        }
    }

    async trackAccess() {
        try {
            await fetch('/api/progress/track-access', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    enrollment_id: this.enrollmentId,
                    lesson_id: this.lessonId
                })
            });
        } catch (error) {
            console.error('Error tracking access:', error);
        }
    }

    destroy() {
        if (this.saveInterval) {
            clearInterval(this.saveInterval);
        }
        this.saveTimeSpent();
    }
}

// Initialize tracker when page loads
document.addEventListener('DOMContentLoaded', () => {
    const trackerElement = document.getElementById('lesson-tracker');
    if (trackerElement) {
        const enrollmentId = trackerElement.dataset.enrollmentId;
        const lessonId = trackerElement.dataset.lessonId;
        window.lessonTracker = new LessonTracker(enrollmentId, lessonId);
    }
});
