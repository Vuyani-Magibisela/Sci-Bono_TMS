<?php
/**
 * Admin Reports - User Activity Report
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/reports">Reports</a></li>
                <li class="breadcrumb-item active">User Activity</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">User Activity Report</h1>
                <p class="text-muted mb-0">Registration trends and user engagement metrics</p>
            </div>
            <div>
                <a href="/admin/reports/export?type=users" class="btn btn-primary">
                    <i class="bi bi-download"></i> Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/reports/user-activity" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date"
                           class="form-control"
                           id="start_date"
                           name="start_date"
                           value="<?= htmlspecialchars($start_date) ?>">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date"
                           class="form-control"
                           id="end_date"
                           name="end_date"
                           value="<?= htmlspecialchars($end_date) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Apply Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">New Registrations</h6>
                    <h3 class="mb-0"><?= count($registrations) > 0 ? array_sum(array_column($registrations, 'count')) : 0 ?></h3>
                    <small class="text-muted">During selected period</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Users by Role</h6>
                    <h3 class="mb-0"><?= count($users_by_role) ?></h3>
                    <small class="text-muted">Different user roles</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Avg Daily Registrations</h6>
                    <h3 class="mb-0">
                        <?php
                        $totalDays = max(1, count($registrations));
                        $totalReg = count($registrations) > 0 ? array_sum(array_column($registrations, 'count')) : 0;
                        echo round($totalReg / $totalDays, 1);
                        ?>
                    </h3>
                    <small class="text-muted">Per day in period</small>
                </div>
            </div>
        </div>
    </div>

    <!-- User Registration Trend Chart -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up"></i> User Registration Trend
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($registrations)): ?>
                        <canvas id="registrationChart" height="80"></canvas>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-graph-up" style="font-size: 3rem;"></i>
                            <p class="mt-3">No registration data for selected period</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Users by Role -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pie-chart"></i> Users by Role
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($users_by_role)): ?>
                        <canvas id="roleChart" height="200"></canvas>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <p>No user data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Role Distribution Table -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-table"></i> Role Distribution
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($users_by_role)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th class="text-end">User Count</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $totalUsers = array_sum(array_column($users_by_role, 'user_count'));
                                    foreach ($users_by_role as $role):
                                    ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $role['role_name'] ?? 'Unknown'))) ?>
                                                </span>
                                            </td>
                                            <td class="text-end"><?= $role['user_count'] ?></td>
                                            <td class="text-end">
                                                <?= $totalUsers > 0 ? round(($role['user_count'] / $totalUsers) * 100, 1) : 0 ?>%
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-active">
                                        <th>Total</th>
                                        <th class="text-end"><?= $totalUsers ?></th>
                                        <th class="text-end">100%</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <p>No role data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Registration Trend Chart
    <?php if (!empty($registrations)): ?>
    const regCtx = document.getElementById('registrationChart');
    if (regCtx) {
        new Chart(regCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($registrations, 'date')) ?>,
                datasets: [{
                    label: 'New Registrations',
                    data: <?= json_encode(array_column($registrations, 'count')) ?>,
                    borderColor: 'rgb(13, 110, 253)',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
    <?php endif; ?>

    // Role Distribution Chart
    <?php if (!empty($users_by_role)): ?>
    const roleCtx = document.getElementById('roleChart');
    if (roleCtx) {
        new Chart(roleCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_map(function($r) {
                    return ucwords(str_replace('_', ' ', $r['role_name'] ?? 'Unknown'));
                }, $users_by_role)) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($users_by_role, 'user_count')) ?>,
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.8)',
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(13, 202, 240, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    <?php endif; ?>
});
</script>
