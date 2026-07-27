<?php
require_once("include/global.php");
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['submit'])){
    $api_token = $_POST['api_token'] ?? '';
    $cloud_id = $_POST['cloud_id'] ?? '';
    $pin = $_POST['pin'] ?? '';
    
    if(empty($api_token)){
        $error_message = "API Token wajib diisi!";
    } elseif(empty($cloud_id)){
        $error_message = "Cloud ID wajib diisi!";
    } elseif(empty($pin)){
        $error_message = "PIN wajib diisi! (API Fingerspot membutuhkan PIN)";
    } else {
        // Kirim perintah get_userinfo
        $trans_id = uniqid('GET_', true);
        $api_data = [
            "trans_id" => $trans_id,
            "cloud_id" => $cloud_id,
            "pin" => $pin
        ];
        
        $result = getUserFromFingerspot($api_data, $api_token);
        
        if($result['success']){
            $success_message = "Perintah ambil user PIN $pin berhasil dikirim! Trans ID: $trans_id. Data akan masuk via webhook dalam beberapa detik.";
            
            // Set session untuk auto-check nanti
            $_SESSION['last_trans_id'] = $trans_id;
            $_SESSION['last_pin'] = $pin;
            $_SESSION['check_time'] = time();
            
            // Log ke database
            $log_data = mysqli_real_escape_string($conn, json_encode($api_data));
            mysqli_query($conn, "INSERT INTO t_log (cloud_id, type, original_data, created_at) 
                                 VALUES ('$cloud_id', 'get_userinfo', '$log_data', NOW())");
        } else {
            $error_message = "Gagal kirim perintah: " . $result['message'];
        }
    }
}

function getUserFromFingerspot($data, $token){
    $url = 'https://developer.fingerspot.io/api/get_userinfo';
    $json_data = json_encode($data);
    $authorization = "Authorization: Bearer " . $token;
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', $authorization));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $response = json_decode($result, true);
    
    if($http_code == 200 && isset($response['success']) && $response['success'] === true){
        return ['success' => true, 'response' => $result, 'message' => 'OK'];
    } else {
        $error_msg = $response['message'] ?? $response['error'] ?? "HTTP $http_code";
        if(is_array($error_msg)) $error_msg = json_encode($error_msg);
        return ['success' => false, 'response' => $result, 'message' => $error_msg];
    }
}

// Cek apakah ada request baru yang perlu dicek
$show_check_result = false;
if(isset($_SESSION['last_trans_id']) && isset($_SESSION['check_time'])){
    $elapsed = time() - $_SESSION['check_time'];
    // Jika sudah lewat 5 detik, cek apakah data masuk
    if($elapsed >= 5 && $elapsed <= 30){
        $check_pin = $_SESSION['last_pin'];
        $check_query = mysqli_query($conn, "SELECT * FROM t_user_info WHERE pin = '" . mysqli_real_escape_string($conn, $check_pin) . "' ORDER BY created_at DESC LIMIT 1");
        
        if(mysqli_num_rows($check_query) > 0){
            $user_found = mysqli_fetch_assoc($check_query);
            $check_message = "✓ Data user PIN $check_pin ditemukan! Nama: " . htmlspecialchars($user_found['name']);
            $check_status = 'success';
            unset($_SESSION['last_trans_id']);
            unset($_SESSION['last_pin']);
            unset($_SESSION['check_time']);
        } else {
            $check_message = "⏳ Menunggu data dari mesin untuk PIN $check_pin... (Auto refresh dalam " . (10 - $elapsed) . " detik)";
            $check_status = 'waiting';
        }
        $show_check_result = true;
    } elseif($elapsed > 30){
        $check_message = "⚠️ Timeout: Data user PIN " . $_SESSION['last_pin'] . " belum diterima. Kemungkinan: PIN tidak ada di mesin, mesin offline, atau webhook belum aktif.";
        $check_status = 'error';
        $show_check_result = true;
        unset($_SESSION['last_trans_id']);
        unset($_SESSION['last_pin']);
        unset($_SESSION['check_time']);
    }
}

// Auto refresh jika masih waiting
$auto_refresh = false;
if($show_check_result && $check_status == 'waiting'){
    $auto_refresh = true;
}

// Ambil data user dari database (yang sudah masuk via webhook)
$users = [];
$cloud_filter = $_GET['cloud_id'] ?? '';
$where = !empty($cloud_filter) ? "WHERE cloud_id = '" . mysqli_real_escape_string($conn, $cloud_filter) . "'" : "";
$query = mysqli_query($conn, "SELECT * FROM t_user_info $where ORDER BY created_at DESC LIMIT 1000");
while($row = mysqli_fetch_assoc($query)){
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Get User dari Mesin Fingerspot</title>
    <?php if($auto_refresh): ?>
    <meta http-equiv="refresh" content="5">
    <?php endif; ?>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"] { width: 100%; padding: 8px; max-width: 400px; }
        button { background: #2196F3; color: white; padding: 10px 20px; border: none; cursor: pointer; margin-right: 10px; }
        button:hover { background: #1976D2; }
        .messages { margin-top: 20px; padding: 10px; border: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #2196F3; color: white; position: sticky; top: 0; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .info-box { background: #e3f2fd; border-left: 4px solid #2196F3; padding: 15px; margin: 20px 0; }
        .check-box { padding: 15px; margin: 20px 0; border-radius: 4px; }
        .check-box.success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .check-box.waiting { background: #fff3cd; border: 1px solid #ffc107; color: #856404; }
        .check-box.error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .btn-export { background: #4CAF50; }
        .btn-export:hover { background: #45a049; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📥 Get User dari Mesin Fingerspot</h1>
        
        <div class="info-box">
            <strong>ℹ️ Cara Kerja:</strong>
            <ol style="margin: 10px 0;">
                <li>Isi API Token, Cloud ID, dan PIN user</li>
                <li>Klik tombol "Ambil Data User"</li>
                <li>Mesin akan kirim data via webhook ke sistem</li>
                <li>Data akan muncul di tabel bawah setelah beberapa detik</li>
                <li>Refresh halaman untuk update data terbaru</li>
                <li><strong>Note:</strong> API hanya bisa ambil 1 user per request (harus input PIN)</li>
            </ol>
        </div>
        
        <form method="post">
            <div class="form-group">
                <label>API Token:</label>
                <input type="text" name="api_token" value="<?php echo isset($_POST['api_token']) ? htmlspecialchars($_POST['api_token']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Cloud ID:</label>
                <input type="text" name="cloud_id" value="<?php echo isset($_POST['cloud_id']) ? htmlspecialchars($_POST['cloud_id']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>PIN:</label>
                <input type="text" name="pin" value="<?php echo isset($_POST['pin']) ? htmlspecialchars($_POST['pin']) : ''; ?>" required placeholder="Contoh: 1">
                <small>Isi PIN user yang ingin diambil datanya (wajib diisi satu-satu)</small>
            </div>
            
            <button type="submit" name="submit">📥 Ambil Data User dari Mesin</button>
            <button type="button" onclick="location.reload()">🔄 Refresh Data</button>
        </form>
        
        <?php if(isset($success_message)): ?>
        <div class="messages" style="background: #d4edda; border-color: #c3e6cb;">
            <p class="success">✓ <?php echo htmlspecialchars($success_message); ?></p>
        </div>
        <?php endif; ?>
        
        <?php if(isset($error_message)): ?>
        <div class="messages" style="background: #f8d7da; border-color: #f5c6cb;">
            <p class="error">✗ Error: <?php echo htmlspecialchars($error_message); ?></p>
        </div>
        <?php endif; ?>
        
        <?php if($show_check_result): ?>
        <div class="check-box <?php echo $check_status; ?>">
            <strong><?php echo $check_message; ?></strong>
        </div>
        <?php endif; ?>
        
        <hr style="margin: 30px 0;">
        
        <h2>📋 Data User yang Tersimpan (<?php echo count($users); ?> records)</h2>
        
        <?php if(count($users) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cloud ID</th>
                    <th>PIN</th>
                    <th>Name</th>
                    <th>Privilege</th>
                    <th>Password</th>
                    <th>RFID</th>
                    <th>Finger</th>
                    <th>Face</th>
                    <th>Vein</th>
                    <th>Template</th>
                    <th>Received At</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($users as $user): 
                    $privilege_text = '';
                    switch($user['privilege']){
                        case '1': $privilege_text = 'User'; break;
                        case '2': $privilege_text = 'Admin'; break;
                        case '3': $privilege_text = 'Subadmin'; break;
                        default: $privilege_text = $user['privilege'];
                    }
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($user['cloud_id']); ?></td>
                    <td><?php echo htmlspecialchars($user['pin']); ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo $privilege_text; ?></td>
                    <td><?php echo !empty($user['password']) ? '****' : '-'; ?></td>
                    <td><?php echo htmlspecialchars($user['rfid'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($user['finger'] ?? '0'); ?></td>
                    <td><?php echo htmlspecialchars($user['face'] ?? '0'); ?></td>
                    <td><?php echo htmlspecialchars($user['vein'] ?? '0'); ?></td>
                    <td><?php echo !empty($user['template']) ? 'Yes' : 'No'; ?></td>
                    <td><?php echo $user['created_at']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; padding: 40px; color: #999;">Belum ada data user. Silakan kirim perintah "Ambil Data User" terlebih dahulu.</p>
        <?php endif; ?>
        
        <p style="margin-top: 30px;">
            <a href="upload_users.php">⬆️ Upload User</a> | 
            <a href="delete_users.php">🗑️ Delete User</a> | 
            <a href="log.php">📋 Lihat Log</a>
        </p>
    </div>
</body>
</html>
