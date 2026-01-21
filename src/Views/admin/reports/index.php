<?php
/**
 * Admin Reports & Analytics - Dashboard
 */
$layout = 'layouts/main';
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8);">
        <h1 class="ds-section-title">Reports & Analytics</h1>
        <p class="ds-section-desc">Comprehensive reporting and data analysis</p>
    </div>

    <!-- Report Categories -->
    <div class="ds-card-grid" style="margin-bottom: var(--space-8);">
        <!-- User Activity Report -->
        <div class="card card-content">
            <div style="display: flex; align-items: center; margin-bottom: var(--space-4);">
                <div style="background-color: rgba(37, 99, 235, 0.1); border-radius: var(--radius-full); padding: var(--space-3); margin-right: var(--space-4);">
                    <span style="font-size: var(--text-2xl);">👥</span>
                </div>
                <div>
                    <h5 class="card-title">User Activity</h5>
                    <small class="card-desc">Registration & engagement trends</small>
                </div>
            </div>
            <p class="card-desc">
                View user registration trends, active users by role, and login activity patterns.
            </p>
            <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-4);">
                <a href="/admin/reports/user-activity" class="btn btn-primary">
                    📈 View Report
                </a>
                <a href="/admin/reports/export?type=users" class="btn btn-sm btn-secondary">
                    📥 Export CSV
                </a>
            </div>
        </div>

        <!-- Course Performance Report -->
        <div class="card card-content">
            <div style="display: flex; align-items: center; margin-bottom: var(--space-4);">
                <div style="background-color: rgba(16, 185, 129, 0.1); border-radius: var(--radius-full); padding: var(--space-3); margin-right: var(--space-4);">
                    <span style="font-size: var(--text-2xl);">📚</span>
                </div>
                <div>
                    <h5 class="card-title">Course Performance</h5>
                    <small class="card-desc">Enrollment & completion rates</small>
                </div>
            </div>
            <p class="card-desc">
                Analyze course enrollment statistics, completion rates, and average scores.
            </p>
            <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-4);">
                <a href="/admin/reports/course-performance" class="btn btn-primary">
                    📊 View Report
                </a>
                <a href="/admin/reports/export?type=courses" class="btn btn-sm btn-secondary">
                    📥 Export CSV
                </a>
            </div>
        </div>

        <!-- Enrollment Trends Report -->
        <div class="card card-content">
            <div style="display: flex; align-items: center; margin-bottom: var(--space-4);">
                <div style="background-color: rgba(37, 99, 235, 0.1); border-radius: var(--radius-full); padding: var(--space-3); margin-right: var(--space-4);">
                    <span style="font-size: var(--text-2xl);">🧑‍🎓</span>
                </div>
                <div>
                    <h5 class="card-title">Enrollment Trends</h5>
                    <small class="card-desc">Growth patterns & insights</small>
                </div>
            </div>
            <p class="card-desc">
                Track enrollment trends over time, status distribution, and top courses.
            </p>
            <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-4);">
                <a href="/admin/reports/enrollment-trends" class="btn btn-primary">
                    📈 View Report
                </a>
                <a href="/admin/reports/export?type=enrollments" class="btn btn-sm btn-secondary">
                    📥 Export CSV
                </a>
            </div>
        </div>

        <!-- Assessment Analytics Report -->
        <div class="card card-content">
            <div style="display: flex; align-items: center; margin-bottom: var(--space-4);">
                <div style="background-color: rgba(245, 158, 11, 0.1); border-radius: var(--radius-full); padding: var(--space-3); margin-right: var(--space-4);">
                    <span style="font-size: var(--text-2xl);">📝</span>
                </div>
                <div>
                    <h5 class="card-title">Assessment Analytics</h5>
                    <small class="card-desc">Performance & statistics</small>
                </div>
            </div>
            <p class="card-desc">
                Examine assessment submissions, scores, passing rates, and question types.
            </p>
            <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-4);">
                <a href="/admin/reports/assessment-analytics" class="btn btn-primary">
                    📊 View Report
                </a>
            </div>
        </div>

        <!-- Organization Report -->
        <div class="card card-content">
            <div style="display: flex; align-items: center; margin-bottom: var(--space-4);">
                <div style="background-color: rgba(239, 68, 68, 0.1); border-radius: var(--radius-full); padding: var(--space-3); margin-right: var(--space-4);">
                    <span style="font-size: var(--text-2xl);">🏢</span>
                </div>
                <div>
                    <h5 class="card-title">Organization Report</h5>
                    <small class="card-desc">Client & partner analytics</small>
                </div>
            </div>
            <p class="card-desc">
                View organization statistics, user counts, and enrollment metrics by organization.
            </p>
            <div style="display: flex; flex-direction: column; gap: var(--space-3); margin-top: var(--space-4);">
                <a href="/admin/reports/organization-report" class="btn btn-primary">
                    🏢 View Report
                </a>
            </div>
        </div>

        <!-- Custom Report Builder (Coming Soon) -->
        <div class="card card-content" style="background-color: var(--neutral-100);">
            <div style="display: flex; align-items: center; margin-bottom: var(--space-4);">
                <div style="background-color: rgba(107, 114, 128, 0.1); border-radius: var(--radius-full); padding: var(--space-3); margin-right: var(--space-4);">
                    <span style="font-size: var(--text-2xl);">🛠️</span>
                </div>
                <div>
                    <h5 class="card-title">Custom Reports</h5>
                    <small class="card-desc">Build your own reports</small>
                </div>
            </div>
            <p class="card-desc">
                Create custom reports with flexible filters and data visualization.
            </p>
            <div style="margin-top: var(--space-4);">
                <button class="btn btn-secondary" disabled>
                    🔧 Coming Soon
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <h5 class="card-title" style="margin-bottom: var(--space-4);">
            🚀 Quick Statistics
        </h5>
        <div class="ds-stat-grid">
            <div class="stat-card">
                <h3 class="stat-value">Users</h3>
                <p class="stat-label">Total active users in system</p>
            </div>
            <div class="stat-card">
                <h3 class="stat-value">Courses</h3>
                <p class="stat-label">Published training courses</p>
            </div>
            <div class="stat-card">
                <h3 class="stat-value">Enrollments</h3>
                <p class="stat-label">Active learner enrollments</p>
            </div>
            <div class="stat-card">
                <h3 class="stat-value">Assessments</h3>
                <p class="stat-label">Total assessment submissions</p>
            </div>
        </div>
    </div>

    <!-- Report Tips -->
    <div class="card card-content" style="background-color: var(--neutral-100); border-left: 4px solid var(--primary-blue);">
        <h6 class="card-title">
            💡 Report Tips
        </h6>
        <ul class="card-desc" style="list-style: disc; margin-left: var(--space-4); margin-top: var(--space-2);">
            <li>All reports can be filtered by date range where applicable</li>
            <li>Use the CSV export feature to analyze data in spreadsheet applications</li>
            <li>Reports are generated in real-time from the live database</li>
            <li>Large date ranges may take longer to process</li>
        </ul>
    </div>
</div>
