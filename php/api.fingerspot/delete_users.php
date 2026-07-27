<?php
require_once("include/global.php");
require_once("../../include/excel_reader2.php");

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
        $error_message = "Hanya file .xls yang didukung!";
    } else {
        $fileName = $_FILES["userfile"]["name"];
        $fileSize = $_FILES["userfile"]["size"];
    
    if($fileSize > 0){
        $safe_filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($fileName));
        $target_file = "/tmp/" . uniqid('delete_') . "_" . $safe_filename;
        
        if(move_uploaded_file($_FILES["userfile"]["tmp_name"], $target_file)){
            if(!file_exists($target_file)){
                $error_message = "File tidak ditemukan setelah upload";
            } elseif(!is_readable($target_file)){
                chmod($target_file, 0644);
                if(!is_readable($target_file)){
                    $error_message = "File tidak bisa dibaca";
                }
            }
            
            if(!isset($error_message)){
            $data = new Spreadsheet_Excel_Reader($target_file);
            
            $success_count = 0;
            $error_count = 0;
            $messages = [];
            
            for($i = 2; $i <= $data->rowcount(0); $i++){
                $pin = trim($data->val($i, 1));
                $name = trim($data->val($i, 2));
                $cloud_id_row = trim($data->val($i, 6));
                
                if(empty($pin)) continue;
                
                $target_cloud_id = !empty($cloud_id_row) ? $cloud_id_row : $cloud_id;
                
                $trans_id = uniqid('DEL_', true);
                $api_data = [
                    "trans_id" => $trans_id,
                    "cloud_id" => $target_cloud_id,
                    "pin" => $pin
                ];
                
                $result = deleteFromFingerspot($api_data, $api_token);
                
                if($result['success']){
                    $success_count++;
                    $messages[] = "✓ User $pin ($name) berhasil dihapus";
                } else {
                    $error_count++;
                    $messages[] = "✗ User $pin ($name) gagal: " . $result['message'];
                }
                
                $log_data = json_encode($api_data);
                mysqli_query($conn, "INSERT INTO t_log (cloud_id, type, original_data, created_at) 
                                     VALUES ('$target_cloud_id', 'delete_userinfo', '$log_data', NOW())");
            }
            
            unlink($target_file);
            $success_message = "Hapus selesai! Berhasil: $success_count, Gagal: $error_count";
            }
        } else {
            $error_message = "Gagal upload file ke server";
        }
    } else {
        $error_message = "File kosong atau tidak valid";
    }
    }
}

function deleteFromFingerspot($data, $token){
    $url = 'https://developer.fingerspot.io/api/delete_userinfo';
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
    <title>Hapus User dari Mesin Fingerspot</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="file"] { width: 100%; padding: 8px; }
        button { background: #f44336; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #d32f2f; }
        .messages { margin-top: 20px; padding: 10px; border: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
        .warning { background: #fff3cd; border-color: #ffc107; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗑️ Hapus User dari Mesin Fingerspot</h1>
        
        <div class="warning">
            <strong>⚠️ PERINGATAN:</strong> Fitur ini akan menghapus user dari mesin absensi berdasarkan PIN yang ada di file Excel. Pastikan data sudah benar sebelum submit!
        </div>
        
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
                <label>Upload Excel File (.xls):</label>
                <input type="file" name="userfile" accept=".xls" required>
                <small style="color: red;">⚠️ Hanya file .xls (Excel 97-2003) yang didukung</small>
                <br><small>Format: Kolom A = PIN, Kolom B = Name (optional), Kolom F = Cloud ID (optional)</small>
            </div>
            
            <button type="submit" name="submit">🗑️ Hapus User dari Mesin</button>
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
            <h3>Hasil Hapus:</h3>
            <p class="success">✓ Berhasil: <?php echo $success_count; ?></p>
            <p class="error">✗ Gagal: <?php echo $error_count; ?></p>
            <hr>
            <?php foreach($messages as $msg): ?>
                <p><?php echo $msg; ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <p style="margin-top: 30px;">
            <a href="upload_users.php">⬅️ Kembali ke Upload User</a> | 
            <a href="log.php">📋 Lihat Log</a>
        </p>
    </div>
</body>
</html>
