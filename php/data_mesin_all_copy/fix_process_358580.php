<?php
include '../../include/mainconfig.php';
include '../../include/common.php';

$id_proses = 358580;
$s_user = 'irvan_recon';
$cabang = 'AW1AFJ';

echo "Fixing records for process $id_proses where trace = record\n";
echo "========================================================\n";

// Find records where trace equals record (indicating the bug)
$query = "SELECT id, id_rowdata, trace, record, urut 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND trace IS NOT NULL 
          AND trace != '' 
          AND record IS NOT NULL 
          AND record != ''
          AND CAST(trace AS UNSIGNED) = CAST(record AS UNSIGNED)
          ORDER BY id";

$result = mysqli_query($koneksi, $query);
$fixed_count = 0;

echo "Found " . mysqli_num_rows($result) . " records to fix\n\n";

$koneksi->begin_transaction();

while ($row = mysqli_fetch_assoc($result)) {
    $penarikan_id = $row['id'];
    $v_id = $row['id_rowdata'];
    $current_trace = $row['trace'];
    
    echo "Fixing record ID $penarikan_id (trace=$current_trace, record=" . $row['record'] . ")\n";
    
    // Search for the correct record number in EJ
    $v_idm6 = $v_id - 6;
    $v_id_plus3 = $v_id + 3;
    
    $v_trace = '';
    $v_urut = '';
    $v_record = '';
    $found_record_in_ej = false;
    
    for ($i = $v_idm6; $i <= $v_id_plus3; $i++) {
        $trace_text = GetValue("data_struk_atm_rowdata_test_" . $s_user, "txt", "cabang='$cabang' and id=$i");
        
        if (empty($trace_text)) continue;
        
        // Look for the pattern with both trace and record
        if (strpos($trace_text, 'NO. TRACE') !== false && strpos($trace_text, 'NO. RECORD') !== false) {
            if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. RECORD[\s\.]*\s*(\d+)/', $trace_text, $matches)) {
                $v_trace = $matches[1];
                $v_record = $matches[2];
                $found_record_in_ej = true;
                echo "  Found: NO. TRACE $v_trace NO. RECORD $v_record\n";
                break;
            }
        }
        // Look for trace with urut (no record)
        else if (strpos($trace_text, 'NO. TRACE') !== false && strpos($trace_text, 'NO. URUT') !== false) {
            if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. URUT\s+(\d+)/', $trace_text, $matches)) {
                $v_trace = $matches[1];
                $v_urut = $matches[2];
                $v_record = ''; // No record in EJ
                echo "  Found: NO. TRACE $v_trace NO. URUT $v_urut (no record)\n";
                break;
            }
        }
    }
    
    // Update the record
    if ($found_record_in_ej || !empty($v_urut)) {
        $update_sql = "UPDATE data_struk_atm_penarikan 
                       SET record = '$v_record', urut = '$v_urut'
                       WHERE id = $penarikan_id";
        
        if (mysqli_query($koneksi, $update_sql)) {
            echo "  Updated: record='$v_record', urut='$v_urut'\n";
            $fixed_count++;
        } else {
            echo "  Error: " . mysqli_error($koneksi) . "\n";
        }
    } else {
        echo "  No correction found in EJ\n";
    }
    
    echo "\n";
}

$koneksi->commit();

echo "========================================================\n";
echo "Fixed $fixed_count records\n";
?>