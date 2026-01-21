<?php $layout = 'layouts/main'; ?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <div style="text-align: center; margin-bottom: var(--space-8);">
        <h1 class="ds-section-title" style="font-size: var(--text-5xl); font-weight: var(--font-extrabold);">Sci-Bono TMS</h1>
        <p class="ds-section-desc">Training Management System - Development Status</p>
        <div style="margin-top: var(--space-4); display: flex; justify-content: center; gap: var(--space-3); flex-wrap: wrap;">
            <span class="badge badge-success">✓ Sprint 5 Complete: Assessment System</span>
            <span class="badge badge-success">✓ Sprint 6 Complete: Production Ready</span>
            <span class="badge badge-primary">Version <?= e($version) ?></span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-6); margin-bottom: var(--space-6);">
        <!-- System Status -->
        <div class="card card-content">
            <h5 class="card-title">🖥️ System Status</h5>
            <hr style="border-color: var(--neutral-200); margin: var(--space-4) 0;">
            <div id="db-status" class="badge badge-default" style="width: 100%; text-align: left; padding: var(--space-3);">
                Checking database connection...
            </div>
            <ul class="card-desc" id="system-stats" style="list-style: none; padding: 0; margin-top: var(--space-4);">
                <li style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                    Environment
                    <span class="badge badge-primary"><?= e($environment) ?></span>
                </li>
                <li style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                    Version
                    <span class="badge badge-default"><?= e($version) ?></span>
                </li>
                <li style="display: flex; justify-content: space-between;">
                    PHP Version
                    <span style="color: var(--neutral-600);"><?= phpversion() ?></span>
                </li>
            </ul>
        </div>

        <!-- Quick Links -->
        <div class="card card-content">
            <h5 class="card-title">🔗 Quick Links</h5>
            <hr style="border-color: var(--neutral-200); margin: var(--space-4) 0;">
            <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                <a href="<?= url('/auth/login') ?>" class="btn btn-secondary">Login Page</a>
                <a href="<?= url('/auth/register') ?>" class="btn btn-secondary">Registration Page</a>
                <a href="<?= url('/courses') ?>" class="btn btn-secondary">Course Catalog</a>
                <a href="<?= url('/dashboard') ?>" class="btn btn-secondary">Dashboard</a>
            </div>
        </div>

        <!-- Sprint 5 Features -->
        <div class="card card-content">
            <h5 class="card-title">🚀 Sprint 5 Features</h5>
            <hr style="border-color: var(--neutral-200); margin: var(--space-4) 0;">
            <ul class="card-desc" style="list-style: none; padding: 0;">
                <li style="margin-bottom: var(--space-2);">✓ <strong>8 Question Types:</strong> MCQ, Essay, File Upload & more</li>
                <li style="margin-bottom: var(--space-2);">✓ <strong>Auto-Grading:</strong> Intelligent grading for 6 types</li>
                <li style="margin-bottom: var(--space-2);">✓ <strong>Quiz Taking:</strong> Timer, auto-save, navigation</li>
                <li>✓ <strong>Gradebook:</strong> Statistics, exports, analytics</li>
            </ul>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6);">
        <!-- Sprint Progress -->
        <div class="card card-content">
            <h5 class="card-title">📊 Sprint Progress</h5>
            <hr style="border-color: var(--neutral-200); margin: var(--space-4) 0;">
            
            <?php
            $sprints = [
                'Sprint 1: Core Framework' => 'MVC, Router, Database, Auth',
                'Sprint 2: User Management' => 'Login, Register, Roles, Permissions',
                'Sprint 3: Course Management' => 'CRUD, Builder, Content Blocks, Resources',
                'Sprint 4: Learning Interface' => 'Enrollments, Progress, Lesson Viewer',
                'Sprint 5: Assessment System' => '8 Question Types, Auto-Grading, Gradebook',
                'Sprint 6: Production Deployment' => 'Admin Interfaces, Reports, Monitoring, Documentation'
            ];
            foreach ($sprints as $name => $desc):
            ?>
            <div style="margin-bottom: var(--space-4);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-1);">
                    <p class="card-desc" style="font-weight: var(--font-medium);"><?= $name ?></p>
                    <span class="badge badge-success">✓ Complete</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
                <p class="card-desc" style="font-size: var(--text-xs); margin-top: var(--space-1);"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Recent Achievements -->
        <div class="card card-content">
            <h5 class="card-title">⭐ Recent Achievements</h5>
            <hr style="border-color: var(--neutral-200); margin: var(--space-4) 0;">
            <div class="timeline">
                <?php
                $achievements = [
                    ['icon' => '📈', 'title' => 'Admin Reports & Analytics', 'desc' => 'Comprehensive reporting system with 5 report types, CSV exports, and data visualization', 'date' => 'December 10, 2025'],
                    ['icon' => '❤️', 'title' => 'System Health Monitoring', 'desc' => 'Real-time system health dashboard with database, disk, and performance monitoring', 'date' => 'December 10, 2025'],
                    ['icon' => '⚙️', 'title' => 'Admin User & Organization Management', 'desc' => 'Complete user and organization management with CRUD, bulk import/export, and role management', 'date' => 'December 10, 2025'],
                    ['icon' => '✅', 'title' => 'Sprint 5 Completed', 'desc' => 'Complete assessment system with 8 question types, auto-grading, and gradebook', 'date' => 'December 8, 2025'],
                    ['icon' => '🎓', 'title' => 'Auto-Grading Engine', 'desc' => 'Intelligent grading for 6 question types with partial credit support', 'date' => 'December 8, 2025'],
                    ['icon' => '⏱️', 'title' => 'Timed Assessments', 'desc' => 'Timer with countdown, warnings, auto-save, and auto-submit functionality', 'date' => 'December 8, 2025'],
                ];
                foreach ($achievements as $item):
                ?>
                <div class="timeline-item">
                    <div class="timeline-badge"><?= $item['icon'] ?></div>
                    <div class="timeline-content">
                        <h6 style="font-size: var(--text-base); font-weight: var(--font-semibold);"><?= $item['title'] ?></h6>
                        <p class="card-desc" style="margin-bottom: var(--space-1);"><?= $item['desc'] ?></p>
                        <small class="card-desc" style="font-size: var(--text-xs);"><?= $item['date'] ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 50px;
}

.timeline-item {
    position: relative;
    margin-bottom: var(--space-6);
}

.timeline-badge {
    position: absolute;
    left: -50px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--neutral-100);
    font-size: var(--text-lg);
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -33px;
    top: 36px;
    width: 2px;
    height: calc(100% + var(--space-4));
    background: var(--neutral-200);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('<?= url('/test-db') ?>')
        .then(response => response.json())
        .then(data => {
            const statusDiv = document.getElementById('db-status');
            if (data.success) {
                statusDiv.className = 'badge badge-success';
                statusDiv.style.width = '100%';
                statusDiv.style.textAlign = 'left';
                statusDiv.style.padding = 'var(--space-3)';
                statusDiv.innerHTML = '✓ Database Connected';

                if (data.data && data.data.stats) {
                    const stats = data.data.stats;
                    const list = document.getElementById('system-stats');

                    for (const [key, value] of Object.entries(stats)) {
                        const li = document.createElement('li');
                        li.style.display = 'flex';
                        li.style.justifyContent = 'space-between';
                        li.style.marginBottom = 'var(--space-2)';
                        li.innerHTML = `${key.charAt(0).toUpperCase() + key.slice(1)} <span class="badge badge-primary">${value}</span>`;
                        list.appendChild(li);
                    }
                }
            } else {
                statusDiv.className = 'badge badge-error';
                statusDiv.innerHTML = '✗ Connection Failed: ' + (data.message || 'Unknown error');
            }
        })
        .catch(error => {
            const statusDiv = document.getElementById('db-status');
            statusDiv.className = 'badge badge-error';
            statusDiv.innerHTML = '✗ Connection Error';
            console.error('Error:', error);
        });
});
</script>
