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

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">System Health Monitoring</h1>
            <p class="text-muted mb-0">Real-time system status and diagnostics</p>
        </div>
        <div>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Status Cards Row -->
    <div class="row g-4 mb-4">
        <!-- Database Status -->
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">Database</h6>
                            <?php if ($database['connected']): ?>
                                <h4 class="mb-0 text-success">Connected</h4>
                                <small class="text-muted"><?= htmlspecialchars($database['database']) ?></small>
                            <?php else: ?>
                                <h4 class="mb-0 text-danger">Disconnected</h4>
                                <small class="text-danger">Connection failed</small>
                            <?php endif; ?>
                        </div>
                        <i class="bi bi-database <?= $database['connected'] ? 'text-success' : 'text-danger' ?>" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Disk Space -->
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">Disk Space</h6>
                            <h4 class="mb-0 <?= $disk_space['percent_used'] > 90 ? 'text-danger' : ($disk_space['percent_used'] > 70 ? 'text-warning' : 'text-success') ?>">
                                <?= $disk_space['percent_used'] ?>%
                            </h4>
                            <small class="text-muted"><?= formatBytes($disk_space['free']) ?> free</small>
                        </div>
                        <i class="bi bi-hdd <?= $disk_space['percent_used'] > 90 ? 'text-danger' : 'text-primary' ?>" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- PHP Version -->
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">PHP Version</h6>
                            <h4 class="mb-0"><?= htmlspecialchars($system['php_version']) ?></h4>
                            <small class="text-muted"><?= htmlspecialchars($system['server_os']) ?></small>
                        </div>
                        <i class="bi bi-code-square text-primary" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Memory Limit -->
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">Memory Limit</h6>
                            <h4 class="mb-0"><?= htmlspecialchars($system['memory_limit']) ?></h4>
                            <small class="text-muted">Max: <?= htmlspecialchars($system['upload_max_filesize']) ?> upload</small>
                        </div>
                        <i class="bi bi-memory text-primary" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row g-4 mb-4">
        <!-- Users -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-people text-primary" style="font-size: 3rem;"></i>
                    <h3 class="mt-3 mb-1"><?= $statistics['users']['total'] ?></h3>
                    <p class="text-muted mb-2">Total Users</p>
                    <div class="d-flex justify-content-center gap-3 small">
                        <span class="text-success">
                            <i class="bi bi-check-circle"></i> <?= $statistics['users']['active'] ?> active
                        </span>
                        <span class="text-danger">
                            <i class="bi bi-x-circle"></i> <?= $statistics['users']['inactive'] ?> inactive
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-book text-success" style="font-size: 3rem;"></i>
                    <h3 class="mt-3 mb-1"><?= $statistics['courses']['total'] ?></h3>
                    <p class="text-muted mb-2">Total Courses</p>
                    <div class="d-flex justify-content-center gap-3 small">
                        <span class="text-success">
                            <i class="bi bi-eye"></i> <?= $statistics['courses']['published'] ?> published
                        </span>
                        <span class="text-warning">
                            <i class="bi bi-eye-slash"></i> <?= $statistics['courses']['draft'] ?> draft
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollments -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-person-check text-info" style="font-size: 3rem;"></i>
                    <h3 class="mt-3 mb-1"><?= $statistics['enrollments']['total'] ?></h3>
                    <p class="text-muted mb-2">Total Enrollments</p>
                    <div class="d-flex justify-content-center gap-3 small">
                        <span class="text-info">
                            <i class="bi bi-hourglass-split"></i> <?= $statistics['enrollments']['in_progress'] ?> active
                        </span>
                        <span class="text-success">
                            <i class="bi bi-check-circle"></i> <?= $statistics['enrollments']['completed'] ?> done
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assessments -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-clipboard-check text-warning" style="font-size: 3rem;"></i>
                    <h3 class="mt-3 mb-1"><?= $statistics['assessments']['total'] ?></h3>
                    <p class="text-muted mb-2">Total Assessments</p>
                    <div class="d-flex justify-content-center gap-3 small">
                        <span class="text-muted">
                            Active across all courses
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-activity"></i> Recent Activity (24h)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-0">New Users</h6>
                            <small class="text-muted">Registered in last 24 hours</small>
                        </div>
                        <h3 class="mb-0 text-primary"><?= $statistics['recent_users'] ?></h3>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">New Enrollments</h6>
                            <small class="text-muted">Created in last 24 hours</small>
                        </div>
                        <h3 class="mb-0 text-success"><?= $statistics['recent_enrollments'] ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle"></i> System Information
                    </h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5">Server Software:</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($system['server_software']) ?></dd>

                        <dt class="col-sm-5">Server Time:</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($system['server_time']) ?></dd>

                        <dt class="col-sm-5">Timezone:</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($system['timezone']) ?></dd>

                        <dt class="col-sm-5">Max Execution Time:</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($system['max_execution_time']) ?>s</dd>

                        <dt class="col-sm-5">POST Max Size:</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($system['post_max_size']) ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Database & PHP Extensions -->
    <div class="row g-4">
        <!-- Database Details -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-database"></i> Database Details
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($database['connected']): ?>
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Database Name:</dt>
                            <dd class="col-sm-7"><code><?= htmlspecialchars($database['database']) ?></code></dd>

                            <dt class="col-sm-5">Tables:</dt>
                            <dd class="col-sm-7"><?= $database['tables_count'] ?></dd>

                            <dt class="col-sm-5">Total Size:</dt>
                            <dd class="col-sm-7"><?= formatBytes($database['total_size']) ?></dd>

                            <dt class="col-sm-5">Status:</dt>
                            <dd class="col-sm-7">
                                <span class="badge bg-success">Connected</span>
                            </dd>
                        </dl>
                    <?php else: ?>
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-exclamation-triangle"></i>
                            Database connection failed
                            <?php if (isset($database['error'])): ?>
                                <br><small><?= htmlspecialchars($database['error']) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- PHP Extensions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-puzzle"></i> PHP Extensions
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        <?= $php_info['all_extensions_count'] ?> extensions loaded. Showing required extensions:
                    </p>
                    <div class="row g-2">
                        <?php foreach ($php_info['extensions'] as $ext => $loaded): ?>
                            <div class="col-6">
                                <?php if ($loaded): ?>
                                    <span class="badge bg-success w-100">
                                        <i class="bi bi-check-circle"></i> <?= htmlspecialchars($ext) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger w-100">
                                        <i class="bi bi-x-circle"></i> <?= htmlspecialchars($ext) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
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
