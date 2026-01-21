<?php
/**
 * Admin Reports - User Activity Report
 */
$layout = 'layouts/main';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <div>
            <h1 class="ds-section-title">User Activity Report</h1>
            <p class="ds-section-desc">Registration trends and user engagement metrics</p>
        </div>
        <div>
            <a href="/admin/reports/export?type=users" class="btn btn-primary">
                📥 Export CSV
            </a>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <form method="GET" action="<?= url('/admin/reports/user-activity') ?>" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--space-4);">
            <div class="form-group">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date"
                       class="form-input"
                       id="start_date"
                       name="start_date"
                       value="<?= htmlspecialchars($start_date) ?>">
            </div>
            <div class="form-group">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date"
                       class="form-input"
                       id="end_date"
                       name="end_date"
                       value="<?= htmlspecialchars($end_date) ?>">
            </div>
            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    🔍 Apply Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="ds-stat-grid" style="margin-bottom: var(--space-8);">
        <div class="stat-card">
            <div class="stat-label">New Registrations</div>
            <div class="stat-value"><?= count($registrations) > 0 ? array_sum(array_column($registrations, 'count')) : 0 ?></div>
            <small class="card-desc">During selected period</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Users by Role</div>
            <div class="stat-value"><?= count($users_by_role) ?></div>
            <small class="card-desc">Different user roles</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Avg Daily Registrations</div>
            <div class="stat-value">
                <?php
                $totalDays = max(1, count($registrations));
                $totalReg = count($registrations) > 0 ? array_sum(array_column($registrations, 'count')) : 0;
                echo round($totalReg / $totalDays, 1);
                ?>
            </div>
            <small class="card-desc">Per day in period</small>
        </div>
    </div>

    <!-- User Registration Trend Chart -->
    <div class="card card-content" style="margin-bottom: var(--space-8);">
        <h5 class="card-title" style="margin-bottom: var(--space-4);">
            📈 User Registration Trend
        </h5>
        <?php if (!empty($registrations)): ?>
            <canvas id="registrationChart" height="80"></canvas>
        <?php else: ?>
            <div style="text-align: center; padding: var(--space-8); color: var(--neutral-600);">
                <span style="font-size: var(--text-5xl); color: var(--neutral-400);">📈</span>
                <p style="margin-top: var(--space-4);">No registration data for selected period</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Users by Role -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-8);">
        <div class="card card-content">
            <h5 class="card-title" style="margin-bottom: var(--space-4);">
                📊 Users by Role
            </h5>
            <?php if (!empty($users_by_role)): ?>
                <canvas id="roleChart" height="200"></canvas>
            <?php else: ?>
                <div style="text-align: center; padding: var(--space-6); color: var(--neutral-600);">
                    <p>No user data available</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Role Distribution Table -->
        <div class="card card-content">
            <h5 class="card-title" style="margin-bottom: var(--space-4);">
                📋 Role Distribution
            </h5>
            <?php if (!empty($users_by_role)): ?>
                <div class="table-responsive">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th style="text-align: right;">User Count</th>
                                <th style="text-align: right;">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalUsers = array_sum(array_column($users_by_role, 'user_count'));
                            foreach ($users_by_role as $role):
                            ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-default">
                                            <?= htmlspecialchars(ucwords(str_replace('_', ' ', $role['role_name'] ?? 'Unknown'))) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;"><?= $role['user_count'] ?></td>
                                    <td style="text-align: right;">
                                        <?= $totalUsers > 0 ? round(($role['user_count'] / $totalUsers) * 100, 1) : 0 ?>%
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot style="background-color: var(--neutral-100); font-weight: var(--font-semibold);">
                            <tr>
                                <th>Total</th>
                                <th style="text-align: right;"><?= $totalUsers ?></th>
                                <th style="text-align: right;">100%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: var(--space-6); color: var(--neutral-600);">
                    <p>No role data available</p>
                </div>
            <?php endif; ?>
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
