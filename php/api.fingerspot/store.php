<?php
    include 'include/global.php';
    include 'include/function.php';

    $original_data  = file_get_contents('php://input');
    $decoded_data   = json_decode($original_data, true);
    $encoded_data   = json_encode($decoded_data);

    if (isset($decoded_data['type']) AND isset($decoded_data['cloud_id']))
    {
        $type       = $decoded_data['type'];
        $cloud_id   = $decoded_data['cloud_id'];
        $created_at = date('Y-m-d H:i:s');

        // Log semua webhook ke t_log
        $sql    = "INSERT INTO t_log (cloud_id,type,created_at,original_data) VALUES ('".$cloud_id."', '".$type."', '".$created_at."', '".$encoded_data."')";
        $result = mysqli_query($conn, $sql);
        
        // ===================================================
        // Handle different webhook types
        // ===================================================
        
        // 1. ATTENDANCE LOG (realtime)
        if($type == 'realtime'){
            // Data format: {"type":"realtime", "cloud_id":"xxx", "data":{"sn":"xxx", "pin":"1", "name":"John", "time":"2024-01-01 10:00:00", "status":"0", "state":"1"}}
            
            if(isset($decoded_data['data'])){
                $att_data = $decoded_data['data'];
                
                $sn = mysqli_real_escape_string($conn, $att_data['sn'] ?? '');
                $pin = mysqli_real_escape_string($conn, $att_data['pin'] ?? '');
                $name = mysqli_real_escape_string($conn, $att_data['name'] ?? '');
                $time = mysqli_real_escape_string($conn, $att_data['time'] ?? '');
                $status = mysqli_real_escape_string($conn, $att_data['status'] ?? '0');
                $state = mysqli_real_escape_string($conn, $att_data['state'] ?? '0');
                
                // Insert ke table attendance (sesuaikan dengan struktur table Anda)
                $att_sql = "INSERT INTO t_attendance (cloud_id, sn, pin, name, datetime, status, state, created_at) 
                           VALUES ('$cloud_id', '$sn', '$pin', '$name', '$time', '$status', '$state', NOW())
                           ON DUPLICATE KEY UPDATE 
                           name='$name', status='$status', state='$state'";
                mysqli_query($conn, $att_sql);
            }
        }
        
        // 2. SET USERINFO CALLBACK
        elseif($type == 'set_userinfo' && isset($decoded_data['trans_id'])){
            // Data format: {"type":"set_userinfo", "cloud_id":"xxx", "trans_id":"USER_123", "data":{"status":"1"}}
            
            $trans_id = mysqli_real_escape_string($conn, $decoded_data['trans_id']);
            $status_code = $decoded_data['data']['status'] ?? '0';
            
            // Update tracking table
            if($status_code == '1'){
                $status = 'success';
                $error = '';
            } else {
                $status = 'failed';
                $error = 'Mesin gagal menambahkan user';
            }
            
            $update_sql = "UPDATE t_user_upload SET 
                status = '".$status."',
                status_code = '".$status_code."',
                error_message = '".$error."',
                callback_at = NOW()
                WHERE trans_id = '".$trans_id."'";
            mysqli_query($conn, $update_sql);
        }
        
        // 3. GET USERINFO CALLBACK
        elseif($type == 'get_userinfo' && isset($decoded_data['data'])){
            // Data format: {"type":"get_userinfo", "cloud_id":"xxx", "trans_id":"GET_123", "data":{"pin":"1", "name":"john", "privilege":"1", "finger":"1", "face":"0", "password":"111", "rfid":"", "vein":"0", "template":"..."}}
            
            $user_data = $decoded_data['data'];
            
            $pin = mysqli_real_escape_string($conn, $user_data['pin'] ?? '');
            $name = mysqli_real_escape_string($conn, $user_data['name'] ?? '');
            $privilege = mysqli_real_escape_string($conn, $user_data['privilege'] ?? '1');
            $password = mysqli_real_escape_string($conn, $user_data['password'] ?? '');
            $rfid = mysqli_real_escape_string($conn, $user_data['rfid'] ?? '');
            $finger = mysqli_real_escape_string($conn, $user_data['finger'] ?? '0');
            $face = mysqli_real_escape_string($conn, $user_data['face'] ?? '0');
            $vein = mysqli_real_escape_string($conn, $user_data['vein'] ?? '0');
            $template = mysqli_real_escape_string($conn, $user_data['template'] ?? '');
            
            // Insert or update user info
            $user_sql = "INSERT INTO t_user_info (cloud_id, pin, name, privilege, password, rfid, finger, face, vein, template, created_at) 
                        VALUES ('$cloud_id', '$pin', '$name', '$privilege', '$password', '$rfid', '$finger', '$face', '$vein', '$template', NOW())
                        ON DUPLICATE KEY UPDATE 
                        name='$name', privilege='$privilege', password='$password', rfid='$rfid', finger='$finger', face='$face', vein='$vein', template='$template', created_at=NOW()";
            mysqli_query($conn, $user_sql);
        }
        
        // 4. DELETE USERINFO CALLBACK (jika ada)
        elseif($type == 'delete_userinfo'){
            // Handle delete userinfo callback if needed
        }
        
        // 5. OTHER TYPES
        // Add more handlers as needed

    }
    
    echo "OK";
?>