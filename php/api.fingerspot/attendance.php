<?php
require_once("include/global.php");

$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$filter_cloud = isset($_GET['cloud_id']) ? $_GET['cloud_id'] : '';
$filter_pin = isset($_GET['pin']) ? $_GET['pin'] : '';

$where = ["DATE(datetime) = '".mysqli_real_escape_string($conn, $filter_date)."'"];
if(!empty($filter_cloud)){
    $where[] = "cloud_id = '".mysqli_real_escape_string($conn, $filter_cloud)."'";
}
if(!empty($filter_pin)){
    $where[] = "pin = '".mysqli_real_escape_string($conn, $filter_pin)."'";
}

$where_sql = 'WHERE ' . implode(' AND ', $where);

$sql = "SELECT * FROM t_attendance $where_sql ORDER BY datetime DESC LIMIT 200";
$result = mysqli_query($conn, $sql);

// Get today summary
$summary = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COUNT(*) as total,
        COUNT(DISTINCT pin) as unique_users,
        COUNT(DISTINCT cloud_id) as devices
    FROM t_attendance
    WHERE DATE(datetime) = '".mysqli_real_escape_string($conn, $filter_date)."'
"));

$status_labels = [
    '0' => 'Check In',
    '1' => 'Check Out',
    '2' => 'Break Out',
    '3' => 'Break In',
    '4' => 'OT In',
    '5' => 'OT Out'
];

$state_labels = [
    '0' => '🔑 Password',
    '1' => '👆 Fingerprint',
    '2' => '💳 RFID',
    '3' => '👤 Face',
    '4' => '🖐️ Vein'
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Log Realtime</title>
    <meta http-equiv="refresh" content="30">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1400px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        h1 { color: #333; }
        .summary { display: flex; gap: 20px; margin-bottom: 30px; }
        .summary-card { flex: 1; padding: 20px; border-radius: 8px; color: white; text-align: center; }
        .summary-card h3 { margin: 0; font-size: 36px; }
        .summary-card p { margin: 5px 0 0 0; }
        .card-total { background: #2196F3; }
        .card-users { background: #4CAF50; }
        .card-devices { background: #FF9800; }
        
        .filters { margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 5px; }
        .filters input, .filters button { padding: 8px; margin-right: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #2196F3; color: white; position: sticky; top: 0; }
        tr:hover { background-color: #f5f5f5; }
        
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .status-0 { background: #E8F5E9; color: #2E7D32; }
        .status-1 { background: #FFEBEE; color: #C62828; }
        .status-2 { background: #FFF3E0; color: #F57C00; }
        .status-3 { background: #E3F2FD; color: #1565C0; }
        .status-4 { background: #F3E5F5; color: #6A1B9A; }
        .status-5 { background: #FCE4EC; color: #AD1457; }
        
        .refresh-info { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
        .actions { margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; display: inline-block; }
        .btn:hover { background: #1976D2; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Attendance Log Realtime</h1>
        
        <div class="summary">
            <div class="summary-card card-total">
                <h3><?php echo $summary['total']; ?></h3>
                <p>Total Records</p>
            </div>
            <div class="summary-card card-users">
                <h3><?php echo $summary['unique_users']; ?></h3>
                <p>Unique Users</p>
            </div>
            <div class="summary-card card-devices">
                <h3><?php echo $summary['devices']; ?></h3>
                <p>Devices</p>
            </div>
        </div>
        
        <div class="actions">
            <a href="upload_users.php" class="btn">👥 Upload Users</a>
            <a href="status_upload.php" class="btn">📊 Upload Status</a>
            <a href="log.php" class="btn">📋 All Logs</a>
        </div>
        
        <form method="get" class="filters">
            <input type="date" name="date" value="<?php echo htmlspecialchars($filter_date); ?>" required>
            <input type="text" name="cloud_id" placeholder="Cloud ID" value="<?php echo htmlspecialchars($filter_cloud); ?>">
            <input type="text" name="pin" placeholder="User PIN" value="<?php echo htmlspecialchars($filter_pin); ?>">
            
            <button type="submit" class="btn">Filter</button>
            <a href="attendance.php" class="btn">Reset</a>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>DateTime</th>
                    <th>Cloud ID</th>
                    <th>SN</th>
                    <th>PIN</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Verification</th>
                    <th>Received At</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #999;">
                        Tidak ada data attendance untuk tanggal ini
                    </td>
                </tr>
                <?php else: ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><strong><?php echo date('H:i:s', strtotime($row['datetime'])); ?></strong><br>
                        <small><?php echo date('d M Y', strtotime($row['datetime'])); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($row['cloud_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['sn']); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['pin']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $row['status']; ?>">
                            <?php echo $status_labels[$row['status']] ?? 'Unknown'; ?>
                        </span>
                    </td>
                    <td><?php echo $state_labels[$row['state']] ?? 'Unknown'; ?></td>
                    <td><small><?php echo $row['created_at']; ?></small></td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="refresh-info">
            🔄 Auto-refresh setiap 30 detik | Last update: <?php echo date('Y-m-d H:i:s'); ?>
        </div>
    </div>
</body>
</html>
