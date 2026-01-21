<?php
/**
 * Admin System Health Monitoring Dashboard
 */
$layout = 'layouts/main';

// Helper function to format bytes
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, $precision) . ' ' . $units[$pow];
}
?>

<div class="ds-container" style="padding-top: var(--space-8); padding-bottom: var(--space-8);">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title">System Health Monitoring</h1>
            <p class="ds-section-desc">Real-time system status and diagnostics</p>
        </div>
        <div>
            <button class="btn btn-primary" onclick="refreshData()">
                🔄 Refresh
            </button>
        </div>
    </div>

    <!-- Status Cards Row -->
    <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
        <!-- Database Status -->
        <div class="stat-card">
            <div class="stat-label">Database</div>
            <?php if ($database['connected']): ?>
                <div class="stat-value" style="color: var(--secondary-green);">Connected</div>
                <small class="card-desc"><?= htmlspecialchars($database['database']) ?></small>
            <?php else: ?>
                <div class="stat-value" style="color: var(--secondary-red);">Disconnected</div>
                <small class="card-desc" style="color: var(--secondary-red);">Connection failed</small>
            <?php endif; ?>
        </div>

        <!-- Disk Space -->
        <div class="stat-card">
            <div class="stat-label">Disk Space</div>
            <div class="stat-value <?= $disk_space['percent_used'] > 90 ? 'text-danger' : ($disk_space['percent_used'] > 70 ? 'text-warning' : 'text-success') ?>" style="color: <?= $disk_space['percent_used'] > 90 ? 'var(--secondary-red)' : ($disk_space['percent_used'] > 70 ? 'var(--secondary-warm)' : 'var(--secondary-green)') ?>;">
                <?= $disk_space['percent_used'] ?>%
            </div>
            <small class="card-desc"><?= formatBytes($disk_space['free']) ?> free</small>
        </div>

        <!-- PHP Version -->
        <div class="stat-card">
            <div class="stat-label">PHP Version</div>
            <div class="stat-value"><?= htmlspecialchars($system['php_version']) ?></div>
            <small class="card-desc"><?= htmlspecialchars($system['server_os']) ?></small>
        </div>

        <!-- Memory Limit -->
        <div class="stat-card">
            <div class="stat-label">Memory Limit</div>
            <div class="stat-value"><?= htmlspecialchars($system['memory_limit']) ?></div>
            <small class="card-desc">Max: <?= htmlspecialchars($system['upload_max_filesize']) ?> upload</small>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
        <!-- Users -->
        <div class="stat-card">
            <h3 class="stat-value"><?= $statistics['users']['total'] ?></h3>
            <p class="stat-label">Total Users</p>
            <div style="display: flex; justify-content: center; gap: var(--space-4); font-size: var(--text-sm);">
                <span style="color: var(--secondary-green);">
                    ✅ <?= $statistics['users']['active'] ?> active
                </span>
                <span style="color: var(--secondary-red);">
                    ❌ <?= $statistics['users']['inactive'] ?> inactive
                </span>
            </div>
        </div>

        <!-- Courses -->
        <div class="stat-card">
            <h3 class="stat-value"><?= $statistics['courses']['total'] ?></h3>
            <p class="stat-label">Total Courses</p>
            <div style="display: flex; justify-content: center; gap: var(--space-4); font-size: var(--text-sm);">
                <span style="color: var(--secondary-green);">
                    👁️ <?= $statistics['courses']['published'] ?> published
                </span>
                <span style="color: var(--secondary-warm);">
                    👁️‍🗨️ <?= $statistics['courses']['draft'] ?> draft
                </span>
            </div>
        </div>

        <!-- Enrollments -->
        <div class="stat-card">
            <h3 class="stat-value"><?= $statistics['enrollments']['total'] ?></h3>
            <p class="stat-label">Total Enrollments</p>
            <div style="display: flex; justify-content: center; gap: var(--space-4); font-size: var(--text-sm);">
                <span style="color: var(--primary-blue);">
                    ⌛ <?= $statistics['enrollments']['in_progress'] ?> active
                </span>
                <span style="color: var(--secondary-green);">
                    ✔️ <?= $statistics['enrollments']['completed'] ?> done
                </span>
            </div>
        </div>

        <!-- Assessments -->
        <div class="stat-card">
            <h3 class="stat-value"><?= $statistics['assessments']['total'] ?></h3>
            <p class="stat-label">Total Assessments</p>
            <div style="display: flex; justify-content: center; gap: var(--space-4); font-size: var(--text-sm);">
                <span class="card-desc">
                    Active across all courses
                </span>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-8); margin-bottom: var(--space-8);">
        <div class="card card-content">
            <h5 class="card-title" style="margin-bottom: var(--space-4);">
                📈 Recent Activity (24h)
            </h5>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: var(--space-3); border-bottom: 1px solid var(--neutral-200);">
                <div>
                    <h6 class="card-title" style="margin-bottom: var(--space-1);">New Users</h6>
                    <small class="card-desc">Registered in last 24 hours</small>
                </div>
                <h3 class="stat-value"><?= $statistics['recent_users'] ?></h3>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: var(--space-3);">
                <div>
                    <h6 class="card-title" style="margin-bottom: var(--space-1);">New Enrollments</h6>
                    <small class="card-desc">Created in last 24 hours</small>
                </div>
                <h3 class="stat-value" style="color: var(--secondary-green);"><?= $statistics['recent_enrollments'] ?></h3>
            </div>
        </div>

        <!-- System Information -->
        <div class="card card-content">
            <h5 class="card-title" style="margin-bottom: var(--space-4);">
                ℹ️ System Information
            </h5>
            <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2);">
                <dt>Server Software:</dt>
                <dd><?= htmlspecialchars($system['server_software']) ?></dd>

                <dt>Server Time:</dt>
                <dd><?= htmlspecialchars($system['server_time']) ?></dd>

                <dt>Timezone:</dt>
                <dd><?= htmlspecialchars($system['timezone']) ?></dd>

                <dt>Max Execution Time:</dt>
                <dd><?= htmlspecialchars($system['max_execution_time']) ?>s</dd>

                <dt>POST Max Size:</dt>
                <dd><?= htmlspecialchars($system['post_max_size']) ?></dd>
            </dl>
        </div>
    </div>

    <!-- Database & PHP Extensions -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-8);">
        <!-- Database Details -->
        <div class="card card-content">
            <h5 class="card-title" style="margin-bottom: var(--space-4);">
                🗃️ Database Details
            </h5>
            <?php if ($database['connected']): ?>
                <dl class="card-desc" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2);">
                    <dt>Database Name:</dt>
                    <dd><code><?= htmlspecialchars($database['database']) ?></code></dd>

                    <dt>Tables:</dt>
                    <dd><?= $database['tables_count'] ?></dd>

                    <dt>Total Size:</dt>
                    <dd><?= formatBytes($database['total_size']) ?></dd>

                    <dt>Status:</dt>
                    <dd>
                        <span class="badge badge-success">Connected</span>
                    </dd>
                </dl>
            <?php else: ?>
                <div class="card card-content" style="background-color: var(--secondary-red); color: var(--white);">
                    ⚠️ Database connection failed
                    <?php if (isset($database['error'])): ?>
                        <br><small><?= htmlspecialchars($database['error']) ?></small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- PHP Extensions -->
        <div class="card card-content">
            <h5 class="card-title" style="margin-bottom: var(--space-4);">
                🧩 PHP Extensions
            </h5>
            <p class="card-desc" style="margin-bottom: var(--space-4);">
                <?= $php_info['all_extensions_count'] ?> extensions loaded. Showing required extensions:
            </p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2);">
                <?php foreach ($php_info['extensions'] as $ext => $loaded): ?>
                    <div>
                        <?php if ($loaded): ?>
                            <span class="badge badge-success" style="width: 100%;">
                                ✅ <?= htmlspecialchars($ext) ?>
                            </span>
                        <?php else: ?>
                            <span class="badge badge-error" style="width: 100%;">
                                ❌ <?= htmlspecialchars($ext) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
function refreshData() {
    location.reload();
}

// Auto-refresh every 60 seconds
setTimeout(function() {
    refreshData();
}, 60000);
</script>
