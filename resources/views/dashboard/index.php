<?php
$stats = $stats ?? [
    'total_sent' => 0,
    'total_failed' => 0,
    'total_pending' => 0,
    'sent_today' => 0,
    'success_rate' => 0,
];
$chartData = $chartData ?? ['labels' => [], 'sent' => [], 'failed' => []];
$recentActivity = $recentActivity ?? [];
$providers = $providers ?? [];
?>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Sent Emails -->
    <div class="card card-hover stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-dark-400 text-sm font-medium">Total Sent</p>
                <p class="text-3xl font-bold text-white mt-1" id="statSent"><?= format_number($stats['total_sent']) ?></p>
                <p class="text-green-400 text-sm mt-2 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                    <?= $stats['sent_today'] ?> today
                </p>
            </div>
            <div class="p-3 bg-green-500/10 rounded-xl">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Failed Emails -->
    <div class="card card-hover stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-dark-400 text-sm font-medium">Failed</p>
                <p class="text-3xl font-bold text-white mt-1" id="statFailed"><?= format_number($stats['total_failed']) ?></p>
                <p class="text-dark-500 text-sm mt-2">Delivery errors</p>
            </div>
            <div class="p-3 bg-red-500/10 rounded-xl">
                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Pending Emails -->
    <div class="card card-hover stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-dark-400 text-sm font-medium">Pending</p>
                <p class="text-3xl font-bold text-white mt-1" id="statPending"><?= format_number($stats['total_pending']) ?></p>
                <p class="text-yellow-400 text-sm mt-2">In queue</p>
            </div>
            <div class="p-3 bg-yellow-500/10 rounded-xl">
                <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Success Rate -->
    <div class="card card-hover stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-dark-400 text-sm font-medium">Success Rate</p>
                <p class="text-3xl font-bold text-white mt-1" id="statRate"><?= $stats['success_rate'] ?>%</p>
                <p class="text-primary-400 text-sm mt-2">Delivery rate</p>
            </div>
            <div class="p-3 bg-primary-500/10 rounded-xl">
                <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Email Activity Chart -->
    <div class="lg:col-span-2 card">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-white">Email Activity</h3>
            <select class="bg-dark-700 border-dark-600 rounded-lg text-sm text-dark-300 px-3 py-1.5 focus:ring-primary-500 focus:border-primary-500">
                <option>Last 7 days</option>
                <option>Last 30 days</option>
                <option>This month</option>
            </select>
        </div>
        <div class="h-72">
            <canvas id="activityChart"></canvas>
        </div>
    </div>

    <!-- Status Distribution -->
    <div class="card">
        <h3 class="text-lg font-semibold text-white mb-6">Status Distribution</h3>
        <div class="h-72 flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<!-- Bottom Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Mail Providers -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Mail Providers</h3>
            <a href="<?= base_url('mail/create') ?>" class="btn btn-sm btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Provider
            </a>
        </div>
        
        <?php if (empty($providers)): ?>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-dark-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-dark-400 mb-4">No mail providers configured</p>
                <a href="<?= base_url('mail/create') ?>" class="btn btn-primary">
                    Connect your first provider
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($providers as $provider): ?>
                    <div class="flex items-center justify-between p-3 bg-dark-800/50 rounded-lg hover:bg-dark-700/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <?php if ($provider['provider_type'] === 'gmail'): ?>
                                <div class="w-10 h-10 bg-red-500/10 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="#EA4335" d="M5.266 9.765A7.084 7.084 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/>
                                        <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987Z"/>
                                        <path fill="#4A90E2" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21Z"/>
                                        <path fill="#FBBC05" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/>
                                    </svg>
                                </div>
                            <?php elseif ($provider['provider_type'] === 'outlook'): ?>
                                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="#0078D4" d="M0 0h11.377v11.372H0zm12.623 0H24v11.372H12.623zM0 12.623h11.377V24H0zm12.623 0H24V24H12.623z"/>
                                    </svg>
                                </div>
                            <?php else: ?>
                                <div class="w-10 h-10 bg-dark-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-dark-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <div>
                                <p class="text-white font-medium"><?= e($provider['name']) ?></p>
                                <p class="text-dark-400 text-sm"><?= e($provider['email']) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <?php if ($provider['is_default']): ?>
                                <span class="badge badge-primary">Default</span>
                            <?php endif; ?>
                            <span class="badge <?= $provider['status'] === 'active' ? 'badge-success' : ($provider['status'] === 'error' ? 'badge-danger' : 'badge-warning') ?>">
                                <?= ucfirst($provider['status']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Activity -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Recent Activity</h3>
            <button class="text-dark-400 hover:text-white text-sm">View all</button>
        </div>
        
        <?php if (empty($recentActivity)): ?>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-dark-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-dark-400">No recent activity</p>
            </div>
        <?php else: ?>
            <div class="space-y-3 max-h-80 overflow-y-auto">
                <?php foreach ($recentActivity as $activity): ?>
                    <div class="flex items-start gap-3 p-3 bg-dark-800/30 rounded-lg">
                        <div class="w-8 h-8 bg-primary-500/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-dark-200 text-sm"><?= e($activity['action']) ?></p>
                            <?php if ($activity['description']): ?>
                                <p class="text-dark-500 text-xs mt-0.5"><?= e(truncate($activity['description'], 50)) ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="text-dark-500 text-xs whitespace-nowrap"><?= time_ago($activity['created_at']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Chart.js configuration
const chartColors = {
    primary: 'rgb(99, 102, 241)',
    primaryLight: 'rgba(99, 102, 241, 0.1)',
    green: 'rgb(34, 197, 94)',
    greenLight: 'rgba(34, 197, 94, 0.1)',
    red: 'rgb(239, 68, 68)',
    redLight: 'rgba(239, 68, 68, 0.1)',
    yellow: 'rgb(234, 179, 8)',
    yellowLight: 'rgba(234, 179, 8, 0.1)',
};

// Activity Chart
const activityCtx = document.getElementById('activityChart').getContext('2d');
new Chart(activityCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($chartData['labels']) ?>,
        datasets: [
            {
                label: 'Sent',
                data: <?= json_encode($chartData['sent']) ?>,
                borderColor: chartColors.green,
                backgroundColor: chartColors.greenLight,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
            },
            {
                label: 'Failed',
                data: <?= json_encode($chartData['failed']) ?>,
                borderColor: chartColors.red,
                backgroundColor: chartColors.redLight,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#94a3b8',
                    usePointStyle: true,
                    padding: 20,
                }
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(51, 65, 85, 0.5)',
                },
                ticks: {
                    color: '#64748b',
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(51, 65, 85, 0.5)',
                },
                ticks: {
                    color: '#64748b',
                    stepSize: 1,
                }
            }
        },
        interaction: {
            intersect: false,
            mode: 'index',
        }
    }
});

// Status Distribution Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Sent', 'Failed', 'Pending'],
        datasets: [{
            data: [<?= $stats['total_sent'] ?>, <?= $stats['total_failed'] ?>, <?= $stats['total_pending'] ?>],
            backgroundColor: [chartColors.green, chartColors.red, chartColors.yellow],
            borderWidth: 0,
            hoverOffset: 10,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#94a3b8',
                    usePointStyle: true,
                    padding: 15,
                }
            }
        }
    }
});

// Auto-refresh stats every 30 seconds
setInterval(async () => {
    try {
        const response = await fetch('<?= base_url('dashboard/stats') ?>');
        const data = await response.json();
        if (data.success) {
            document.getElementById('statSent').textContent = data.stats.total_sent;
            document.getElementById('statFailed').textContent = data.stats.total_failed;
            document.getElementById('statPending').textContent = data.stats.total_pending;
            document.getElementById('statRate').textContent = data.stats.success_rate + '%';
        }
    } catch (e) {
        console.error('Failed to refresh stats:', e);
    }
}, 30000);
</script>
