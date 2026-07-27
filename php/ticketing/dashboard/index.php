<?php
// Role ID untuk IT
$it_role_ids = array('1000');
$is_it_user = in_array($_SESSION['role_id'], $it_role_ids);
$is_it_user_name = array($_SESSION['role_nama']);

// Query untuk statistik
$stats_query = "SELECT 
    COUNT(*) as total_tickets,
    SUM(CASE WHEN status_tiket = 'OPEN' THEN 1 ELSE 0 END) as open_tickets,
    SUM(CASE WHEN status_tiket = 'WAITING_PRIORITY' THEN 1 ELSE 0 END) as waiting_priority,
    SUM(CASE WHEN status_tiket = 'IN_PROGRESS' THEN 1 ELSE 0 END) as in_progress,
    SUM(CASE WHEN status_tiket = 'RESOLVED' THEN 1 ELSE 0 END) as resolved,
    SUM(CASE WHEN status_tiket = 'CLOSED' THEN 1 ELSE 0 END) as closed_tickets,
    SUM(CASE WHEN level_prioritas = 'LOW' THEN 1 ELSE 0 END) as `low_priority`,
    SUM(CASE WHEN level_prioritas = 'MEDIUM' THEN 1 ELSE 0 END) as medium_priority,
    SUM(CASE WHEN level_prioritas = 'HIGH' THEN 1 ELSE 0 END) as `high_priority`,
    SUM(CASE WHEN level_prioritas = 'URGENT' THEN 1 ELSE 0 END) as urgent_priority
FROM invenIT.log_ticket_it";

$stats_result = mysqli_query($koneksi, $stats_query);
if (!$stats_result) {
    die("Query error: " . mysqli_error($koneksi));
}
$stats = mysqli_fetch_assoc($stats_result);

// Set default values if no data
if (!$stats) {
    $stats = array(
        'total_tickets' => 0,
        'open_tickets' => 0,
        'waiting_priority' => 0,
        'in_progress' => 0,
        'resolved' => 0,
        'closed_tickets' => 0,
        'low_priority' => 0,
        'medium_priority' => 0,
        'high_priority' => 0,
        'urgent_priority' => 0
    );
}

// Query untuk cabang
$cabang_query = "SELECT cabang, COUNT(*) as count FROM invenIT.log_ticket_it GROUP BY cabang ORDER BY count DESC";
$cabang_result = mysqli_query($koneksi, $cabang_query);
if (!$cabang_result) {
    die("Cabang query error: " . mysqli_error($koneksi));
}

// Query untuk divisi
$divisi_query = "SELECT divisi_bidang, COUNT(*) as count FROM invenIT.log_ticket_it GROUP BY divisi_bidang ORDER BY count DESC";
$divisi_result = mysqli_query($koneksi, $divisi_query);
if (!$divisi_result) {
    die("Divisi query error: " . mysqli_error($koneksi));
}

// Query untuk IT handler
$it_query = "SELECT nama_it, COUNT(*) as count FROM invenIT.log_ticket_it WHERE nama_it IS NOT NULL AND nama_it != '' GROUP BY nama_it ORDER BY count DESC";
$it_result = mysqli_query($koneksi, $it_query);
if (!$it_result) {
    die("IT query error: " . mysqli_error($koneksi));
}

// Query untuk tiket per bulan (6 bulan terakhir)
$monthly_query = "SELECT 
    DATE_FORMAT(waktu_buka, '%Y-%m') as month,
    COUNT(*) as count
FROM invenIT.log_ticket_it 
WHERE waktu_buka >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
GROUP BY DATE_FORMAT(waktu_buka, '%Y-%m')
ORDER BY month";
$monthly_result = mysqli_query($koneksi, $monthly_query);
if (!$monthly_result) {
    die("Monthly query error: " . mysqli_error($koneksi));
}
?>

<div class="text-center mb-5">
    <h1>Dashboard Ticketing IT</h1>
    <p class="text-muted">Monitoring dan Analisis Sistem Ticketing</p>
</div>

<!-- Status Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Total Tiket</h6>
                <div class="stat-number"><?php echo isset($stats['total_tickets']) ? $stats['total_tickets'] : '0'; ?></div>
                <small class="text-muted">Semua tiket yang pernah dibuat</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Tiket Terbuka</h6>
                <div class="stat-number text-status-open"><?php echo isset($stats['open_tickets']) ? $stats['open_tickets'] : '0'; ?></div>
                <small class="text-muted">Menunggu prioritas</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Menunggu Prioritas</h6>
                <div class="stat-number text-status-waiting"><?php echo isset($stats['waiting_priority']) ? $stats['waiting_priority'] : '0'; ?></div>
                <small class="text-muted">Siap untuk diambil</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Sedang Dikerjakan</h6>
                <div class="stat-number text-status-progress"><?php echo isset($stats['in_progress']) ? $stats['in_progress'] : '0'; ?></div>
                <small class="text-muted">Dalam penanganan IT</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Selesai</h6>
                <div class="stat-number text-status-resolved"><?php echo isset($stats['resolved']) ? $stats['resolved'] : '0'; ?></div>
                <small class="text-muted">Menunggu konfirmasi user</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Ditutup</h6>
                <div class="stat-number text-status-closed"><?php echo isset($stats['closed_tickets']) ? $stats['closed_tickets'] : '0'; ?></div>
                <small class="text-muted">Tiket selesai</small>
            </div>
        </div>
    </div>
</div>

<!-- Priority Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Prioritas Rendah</h6>
                <div class="stat-number text-priority-low"><?php echo isset($stats['low_priority']) ? $stats['low_priority'] : '0'; ?></div>
                <small class="text-muted">Low Priority</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Prioritas Sedang</h6>
                <div class="stat-number text-priority-medium"><?php echo isset($stats['medium_priority']) ? $stats['medium_priority'] : '0'; ?></div>
                <small class="text-muted">Medium Priority</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Prioritas Tinggi</h6>
                <div class="stat-number text-priority-high"><?php echo isset($stats['high_priority']) ? $stats['high_priority'] : '0'; ?></div>
                <small class="text-muted">High Priority</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="card-title">Prioritas Urgent</h6>
                <div class="stat-number text-priority-urgent"><?php echo isset($stats['urgent_priority']) ? $stats['urgent_priority'] : '0'; ?></div>
                <small class="text-muted">Urgent Priority</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card chart-container">
            <div class="card-body">
                <h5 class="card-title">Status Tiket</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card chart-container">
            <div class="card-body">
                <h5 class="card-title">Prioritas Tiket</h5>
                <canvas id="priorityChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card chart-container">
            <div class="card-body">
                <h5 class="card-title">Tiket per Bulan (6 Bulan Terakhir)</h5>
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Additional Info -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tiket per Cabang</h5>
                <div style="max-height: 300px; overflow-y: auto;">
                    <?php while ($cabang = mysqli_fetch_assoc($cabang_result)): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span><?php echo $cabang['cabang'] ?: 'Tidak Diisi'; ?></span>
                            <strong><?php echo $cabang['count']; ?></strong>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tiket per Divisi/Bidang</h5>
                <div style="max-height: 300px; overflow-y: auto;">
                    <?php while ($divisi = mysqli_fetch_assoc($divisi_result)): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span><?php echo $divisi['divisi_bidang'] ?: 'Tidak Diisi'; ?></span>
                            <strong><?php echo $divisi['count']; ?></strong>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">IT Handler Performance</h5>
                <div style="max-height: 300px; overflow-y: auto;">
                    <?php while ($it = mysqli_fetch_assoc($it_result)): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span><?php echo $it['nama_it']; ?></span>
                            <strong><?php echo $it['count']; ?> tiket</strong>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Open', 'Waiting Priority', 'In Progress', 'Resolved', 'Closed'],
        datasets: [{
            data: [
                <?php echo isset($stats['open_tickets']) ? $stats['open_tickets'] : 0; ?>,
                <?php echo isset($stats['waiting_priority']) ? $stats['waiting_priority'] : 0; ?>,
                <?php echo isset($stats['in_progress']) ? $stats['in_progress'] : 0; ?>,
                <?php echo isset($stats['resolved']) ? $stats['resolved'] : 0; ?>,
                <?php echo isset($stats['closed_tickets']) ? $stats['closed_tickets'] : 0; ?>
            ],
            backgroundColor: ['#b8860b', '#5f9ea0', '#6b8e23', '#cd5c5c', '#708090']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Priority Chart
const priorityCtx = document.getElementById('priorityChart').getContext('2d');
new Chart(priorityCtx, {
    type: 'bar',
    data: {
        labels: ['Low', 'Medium', 'High', 'Urgent'],
        datasets: [{
            label: 'Jumlah Tiket',
            data: [
                <?php echo isset($stats['low_priority']) ? $stats['low_priority'] : 0; ?>,
                <?php echo isset($stats['medium_priority']) ? $stats['medium_priority'] : 0; ?>,
                <?php echo isset($stats['high_priority']) ? $stats['high_priority'] : 0; ?>,
                <?php echo isset($stats['urgent_priority']) ? $stats['urgent_priority'] : 0; ?>
            ],
            backgroundColor: ['#6b8e23', '#b8860b', '#cd853f', '#cd5c5c']
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Monthly Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: [
            <?php 
            mysqli_data_seek($monthly_result, 0);
            $months = [];
            $counts = [];
            while ($monthly = mysqli_fetch_assoc($monthly_result)) {
                $months[] = "'" . date('M Y', strtotime($monthly['month'] . '-01')) . "'";
                $counts[] = $monthly['count'];
            }
            echo implode(',', $months);
            ?>
        ],
        datasets: [{
            label: 'Tiket per Bulan',
            data: [<?php echo implode(',', $counts); ?>],
            borderColor: '#5f9ea0',
            backgroundColor: 'rgba(95, 158, 160, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>