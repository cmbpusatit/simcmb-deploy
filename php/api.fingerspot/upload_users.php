<?php
require_once("include/global.php");
require_once("../../include/excel_reader2.php");

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['submit'])){
    $api_token = $_POST['api_token'] ?? '';
    $cloud_id = $_POST['cloud_id'] ?? '';
    
    if(empty($api_token)){
        $error_message = "API Token wajib diisi!";
    } elseif(empty($cloud_id)){
        $error_message = "Cloud ID wajib diisi!";
    } elseif(!isset($_FILES["userfile"]) || $_FILES["userfile"]["error"] != 0){
        $error_message = "File wajib diupload!";
    } elseif(pathinfo($_FILES["userfile"]["name"], PATHINFO_EXTENSION) !== 'xls'){
        $error_message = "Hanya file .xls yang didukung! Silakan convert .xlsx ke .xls dulu";
    } else {
        $fileName = $_FILES["userfile"]["name"];
        $fileSize = $_FILES["userfile"]["size"];
    
    if($fileSize > 0){
        $safe_filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($fileName));
        $target_file = "/tmp/" . uniqid('upload_') . "_" . $safe_filename;
        
        if(move_uploaded_file($_FILES["userfile"]["tmp_name"], $target_file)){
            // Check if file is readable
            if(!file_exists($target_file)){
                $error_message = "File tidak ditemukan setelah upload";
            } elseif(!is_readable($target_file)){
                chmod($target_file, 0644);
                if(!is_readable($target_file)){
                    $error_message = "File tidak bisa dibaca. Size: " . filesize($target_file) . " bytes";
                }
            }
            
            if(!isset($error_message)){
            // Read Excel file
            $data = new Spreadsheet_Excel_Reader($target_file);
            
            $success_count = 0;
            $error_count = 0;
            $messages = [];
            
            // Loop through rows (skip header row)
            for($i = 2; $i <= $data->rowcount(0); $i++){
                $pin = trim($data->val($i, 1)); // Column A: User ID/PIN
                $name = trim($data->val($i, 2)); // Column B: Name
                $privilege = trim($data->val($i, 3)); // Column C: Privilege (1=user, 2=admin, 3=subadmin)
                $password = trim($data->val($i, 4)); // Column D: Password
                $rfid = trim($data->val($i, 5)); // Column E: RFID
                $cloud_id_row = trim($data->val($i, 6)); // Column F: Cloud ID (optional, override default)
                
                // Skip empty rows
                if(empty($pin)) continue;
                
                // Use row-specific cloud_id if provided, otherwise use default
                $target_cloud_id = !empty($cloud_id_row) ? $cloud_id_row : $cloud_id;
                
                // Default privilege to 1 (user) if empty
                if(empty($privilege)) $privilege = "1";
                
                // Prepare data for API
                $trans_id = uniqid('USER_', true);
                $api_data = [
                    "trans_id" => $trans_id,
                    "cloud_id" => $target_cloud_id,
                    "data" => [
                        "pin" => $pin,
                        "name" => $name,
                        "privilege" => $privilege,
                        "password" => $password,
                        "rfid" => $rfid,
                        "template" => "" // Empty template, using password & rfid from params
                    ]
                ];
                
                // Save to tracking table before sending
                $safe_name = mysqli_real_escape_string($conn, $name);
                $safe_pin = mysqli_real_escape_string($conn, $pin);
                $safe_cloud_id = mysqli_real_escape_string($conn, $target_cloud_id);
                $safe_trans_id = mysqli_real_escape_string($conn, $trans_id);
                mysqli_query($conn, "INSERT INTO t_user_upload 
                    (trans_id, cloud_id, pin, name, privilege, password, rfid, status, sent_at, created_by) 
                    VALUES ('$safe_trans_id', '$safe_cloud_id', '$safe_pin', '$safe_name', '$privilege', '$password', '$rfid', 'pending', NOW(), 'admin')");
                
                // Send to Fingerspot API
                $result = sendToFingerspot($api_data, $api_token);
                
                if($result['success']){
                    $success_count++;
                    $messages[] = "✓ User $pin ($name) berhasil dikirim";
                } else {
                    $error_count++;
                    $error_detail = $result['message'];
                    // Show first 200 chars of response for debugging
                    if(strlen($result['response']) < 200){
                        $error_detail .= " | Response: " . $result['response'];
                    }
                    $messages[] = "✗ User $pin ($name) gagal: " . $error_detail;
                }
                
                // Log to database
                $log_data = json_encode($api_data);
                $log_response = $result['response'];
                mysqli_query($conn, "INSERT INTO t_log (cloud_id, type, original_data, created_at) 
                                     VALUES ('$target_cloud_id', 'set_userinfo', '$log_data', NOW())");
            }
            
            // Delete uploaded file
            unlink($target_file);
            $success_message = "Upload selesai! Berhasil: $success_count, Gagal: $error_count";
            }
        } else {
            $error_message = "Gagal upload file ke server";
        }
    } else {
        $error_message = "File kosong atau tidak valid";
    }
    }
}

function sendToFingerspot($data, $token){
    $url = 'https://developer.fingerspot.io/api/set_userinfo';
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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload User ke Mesin Fingerspot</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="file"] { width: 100%; padding: 8px; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #45a049; }
        .messages { margin-top: 20px; padding: 10px; border: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Upload User ke Mesin Fingerspot</h1>
        
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>API Token:</label>
                <input type="text" name="api_token" value="<?php echo isset($_POST['api_token']) ? htmlspecialchars($_POST['api_token']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Default Cloud ID:</label>
                <input type="text" name="cloud_id" value="<?php echo isset($_POST['cloud_id']) ? htmlspecialchars($_POST['cloud_id']) : ''; ?>" required>
                <small>Cloud ID default akan digunakan jika kolom F di Excel kosong</small>
            </div>
            
            <div class="form-group">
                <label>Upload Excel File:</label>
                <input type="file" name="userfile" accept=".xls" required>
                <small style="color: red;">⚠️ Hanya file .xls (Excel 97-2003) yang didukung, bukan .xlsx</small>
            </div>
            
            <button type="submit" name="submit">Upload & Push to Fingerspot</button>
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
        
        <?php if(isset($messages)): ?>
        <div class="messages">
            <h3>Hasil Upload:</h3>
            <p class="success">✓ Berhasil: <?php echo $success_count; ?></p>
            <p class="error">✗ Gagal: <?php echo $error_count; ?></p>
            <hr>
            <?php foreach($messages as $msg): ?>
                <p><?php echo $msg; ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <h2>Format Excel:</h2>
        <table>
            <thead>
                <tr>
                    <th>Kolom</th>
                    <th>Field</th>
                    <th>Keterangan</th>
                    <th>Wajib</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>A</td>
                    <td>PIN</td>
                    <td>User ID di mesin (contoh: 1, 2, 3)</td>
                    <td>Ya</td>
                </tr>
                <tr>
                    <td>B</td>
                    <td>Name</td>
                    <td>Nama user (contoh: John Doe)</td>
                    <td>Ya</td>
                </tr>
                <tr>
                    <td>C</td>
                    <td>Privilege</td>
                    <td>1=User, 2=Admin, 3=Subadmin (default: 1)</td>
                    <td>Tidak</td>
                </tr>
                <tr>
                    <td>D</td>
                    <td>Password</td>
                    <td>Password mesin (contoh: 1234)</td>
                    <td>Tidak</td>
                </tr>
                <tr>
                    <td>E</td>
                    <td>RFID</td>
                    <td>Kode RFID card</td>
                    <td>Tidak</td>
                </tr>
                <tr>
                    <td>F</td>
                    <td>Cloud ID</td>
                    <td>Cloud ID spesifik (kosongkan untuk pakai default)</td>
                    <td>Tidak</td>
                </tr>
            </tbody>
        </table>
        
        <h3>Contoh Data Excel:</h3>
        <table>
            <thead>
                <tr>
                    <th>PIN</th>
                    <th>Name</th>
                    <th>Privilege</th>
                    <th>Password</th>
                    <th>RFID</th>
                    <th>Cloud ID</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>John Doe</td>
                    <td>1</td>
                    <td>1234</td>
                    <td>ABC123</td>
                    <td></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Jane Smith</td>
                    <td>2</td>
                    <td>5678</td>
                    <td>DEF456</td>
                    <td>CLOUD123</td>
                </tr>
            </tbody>
        </table>
        
        <p style="margin-top: 20px;">
            <a href="log.php">Lihat Log Aktivitas</a> | 
            <a href="status_upload.php">Monitor Status Upload</a>
        </p>
    </div>
</body>
</html>
