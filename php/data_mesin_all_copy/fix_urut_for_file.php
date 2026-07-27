<?php
include '../../include/mainconfig.php';
include '../../include/common.php';

$s_user = 'irvan_recon';
$cabang = 'AW1AFJ';
$id_proses = 358575;
$target_file = '20251104095248_irvan_recon_EJAW1AFJ.833';

echo "Fixing urut values for file: $target_file\n";
echo "========================================\n";

// Get records from the specific file that need fixing
$query = "SELECT id, id_rowdata 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND nama_file = '$target_file'
          ORDER BY id";

$result = mysqli_query($koneksi, $query);

$fixed_count = 0;
$koneksi->begin_transaction();

while ($row = mysqli_fetch_assoc($result)) {
    $penarikan_id = $row['id'];
    $v_id = $row['id_rowdata'];
    
    // Calculate surrounding row IDs
    $v_idm6 = $v_id - 6;
    $v_id_plus3 = $v_id + 3;
    
    // Initialize variables
    $v_trace = '';
    $v_urut = '';
    $v_record = '';
    $v_contact_bank = '';
    
    // Search for trace and urut in surrounding rows
    for ($i = $v_idm6; $i <= $v_id_plus3; $i++) {
        $trace_text = GetValue("data_struk_atm_rowdata_test_" . $s_user, "txt", "cabang='$cabang' and id=$i");
        
        if (empty($trace_text)) continue;
        
        // Handle line with both trace and record: "NO. TRACE 000296 NO. RECORD. 4404"
        if (strpos($trace_text, 'NO. TRACE') !== false && strpos($trace_text, 'NO. RECORD') !== false) {
            if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. RECORD[\s\.]*\s*(\d+)/', $trace_text, $matches)) {
                $v_trace = $matches[1];  // First number after TRACE
                $v_record = $matches[2]; // Second number after RECORD
                echo "Found TRACE+RECORD: trace=$v_trace, record=$v_record\n";
            }
        }
        // Handle line with both trace and urut: "NO. TRACE 000328 NO. URUT 4415"
        else if (strpos($trace_text, 'NO. TRACE') !== false && strpos($trace_text, 'NO. URUT') !== false) {
            if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. URUT\s+(\d+)/', $trace_text, $matches)) {
                $v_trace = $matches[1]; // First number after TRACE
                $v_urut = $matches[2];  // Second number after URUT
                echo "Found TRACE+URUT: trace=$v_trace, urut=$v_urut\n";
            }
        }
        // Handle individual patterns
        else {
            // Extract trace number only: "NO. TRACE 000296"
            if (strpos($trace_text, 'NO. TRACE') !== false && empty($v_trace)) {
                if (preg_match('/NO\. TRACE\s+(\d+)/', $trace_text, $matches)) {
                    $v_trace = $matches[1];
                    echo "Found TRACE only: trace=$v_trace\n";
                }
            }
            
            // Extract urut number only: "NO. URUT 4415"
            if (strpos($trace_text, 'NO. URUT') !== false && empty($v_urut)) {
                if (preg_match('/NO\. URUT\s+(\d+)/', $trace_text, $matches)) {
                    $v_urut = $matches[1];
                    echo "Found URUT only: urut=$v_urut\n";
                }
            }
        }
        
        if (strpos($trace_text, '*CONTACT BANK') !== false) {
            $v_contact_bank = 'YES';
        }
    }
    
    // Update the record if we found trace or urut
    if (!empty($v_trace) || !empty($v_urut)) {
        $update_sql = "UPDATE data_struk_atm_penarikan 
                       SET trace = '$v_trace', 
                           urut = '$v_urut'";
        
        if (!empty($v_contact_bank)) {
            $update_sql .= ", remark = CONCAT(remark, ' - CONTACT BANK')";
        }
        
        $update_sql .= " WHERE id = $penarikan_id";
        
        if (mysqli_query($koneksi, $update_sql)) {
            $fixed_count++;
            echo "Updated record ID $penarikan_id: trace=$v_trace, urut=$v_urut\n";
        } else {
            echo "Error updating record ID $penarikan_id: " . mysqli_error($koneksi) . "\n";
        }
    }
}

$koneksi->commit();

echo "\n========================================\n";
echo "Fixed $fixed_count records with trace/urut values\n";
?>