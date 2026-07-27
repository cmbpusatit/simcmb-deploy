<?php
require_once("include/global.php");

$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
$filter_cloud = isset($_GET['cloud_id']) ? $_GET['cloud_id'] : '';

$where = [];
if($filter_status != 'all'){
    $where[] = "status = '".mysqli_real_escape_string($conn, $filter_status)."'";
}
if(!empty($filter_cloud)){
    $where[] = "cloud_id = '".mysqli_real_escape_string($conn, $filter_cloud)."'";
}

$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT * FROM t_user_upload $where_sql ORDER BY sent_at DESC LIMIT 100";
$result = mysqli_query($conn, $sql);

// Get summary counts
$summary = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status='success' THEN 1 ELSE 0 END) as success,
        SUM(CASE WHEN status='failed' THEN 1 ELSE 0 END) as failed,
        SUM(CASE WHEN status='timeout' THEN 1 ELSE 0 END) as timeout
    FROM t_user_upload
    WHERE sent_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
"));

// Mark timeout records (no callback after 5 minutes)
mysqli_query($conn, "UPDATE t_user_upload 
    SET status='timeout', error_message='No callback from device after 5 minutes'
    WHERE status='pending' AND sent_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monitor Status Upload User</title>
    <meta http-equiv="refresh" content="10">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        h1 { color: #333; }
        .summary { display: flex; gap: 20px; margin-bottom: 30px; }
        .summary-card { flex: 1; padding: 20px; border-radius: 8px; color: white; text-align: center; }
        .summary-card h3 { margin: 0; font-size: 36px; }
        .summary-card p { margin: 5px 0 0 0; }
        .card-total { background: #2196F3; }
        .card-pending { background: #FF9800; }
        .card-success { background: #4CAF50; }
        .card-failed { background: #f44336; }
        .card-timeout { background: #9E9E9E; }
        
        .filters { margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 5px; }
        .filters select, .filters input, .filters button { padding: 8px; margin-right: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2196F3; color: white; position: sticky; top: 0; }
        tr:hover { background-color: #f5f5f5; }
        
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #FFF3E0; color: #F57C00; }
        .status-success { background: #E8F5E9; color: #2E7D32; }
        .status-failed { background: #FFEBEE; color: #C62828; }
        .status-timeout { background: #F5F5F5; color: #616161; }
        
        .refresh-info { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
        .actions { margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn:hover { background: #1976D2; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Monitor Status Upload User</h1>
        
        <div class="summary">
            <div class="summary-card card-total">
                <h3><?php echo $summary['total']; ?></h3>
                <p>Total (24h)</p>
            </div>
            <div class="summary-card card-pending">
                <h3><?php echo $summary['pending']; ?></h3>
                <p>Pending</p>
            </div>
            <div class="summary-card card-success">
                <h3><?php echo $summary['success']; ?></h3>
                <p>Success</p>
            </div>
            <div class="summary-card card-failed">
                <h3><?php echo $summary['failed']; ?></h3>
                <p>Failed</p>
            </div>
            <div class="summary-card card-timeout">
                <h3><?php echo $summary['timeout']; ?></h3>
                <p>Timeout</p>
            </div>
        </div>
        
        <div class="actions">
            <a href="upload_users.php" class="btn">🔙 Upload User Baru</a>
            <a href="log.php" class="btn">📋 Lihat Log</a>
        </div>
        
        <form method="get" class="filters">
            <select name="status">
                <option value="all" <?php echo $filter_status=='all'?'selected':''; ?>>Semua Status</option>
                <option value="pending" <?php echo $filter_status=='pending'?'selected':''; ?>>Pending</option>
                <option value="success" <?php echo $filter_status=='success'?'selected':''; ?>>Success</option>
                <option value="failed" <?php echo $filter_status=='failed'?'selected':''; ?>>Failed</option>
                <option value="timeout" <?php echo $filter_status=='timeout'?'selected':''; ?>>Timeout</option>
            </select>
            
            <input type="text" name="cloud_id" placeholder="Filter by Cloud ID" value="<?php echo htmlspecialchars($filter_cloud); ?>">
            
            <button type="submit" class="btn">Filter</button>
            <a href="status_upload.php" class="btn">Reset</a>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>Trans ID</th>
                    <th>Cloud ID</th>
                    <th>PIN</th>
                    <th>Name</th>
                    <th>Privilege</th>
                    <th>Status</th>
                    <th>Sent At</th>
                    <th>Callback At</th>
                    <th>Error</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #999;">
                        Tidak ada data upload
                    </td>
                </tr>
                <?php else: ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><small><?php echo htmlspecialchars($row['trans_id']); ?></small></td>
                    <td><?php echo htmlspecialchars($row['cloud_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['pin']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <?php 
                        $priv_label = ['1'=>'User', '2'=>'Admin', '3'=>'Subadmin'];
                        echo $priv_label[$row['privilege']] ?? $row['privilege'];
                        ?>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $row['status']; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </td>
                    <td><?php echo $row['sent_at']; ?></td>
                    <td><?php echo $row['callback_at'] ?? '-'; ?></td>
                    <td><small><?php echo htmlspecialchars($row['error_message']); ?></small></td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="refresh-info">
            🔄 Auto-refresh setiap 10 detik | Last update: <?php echo date('Y-m-d H:i:s'); ?>
        </div>
    </div>
</body>
</html>
