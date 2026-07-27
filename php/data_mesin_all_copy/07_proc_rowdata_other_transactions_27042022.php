<?php

// Process other transactions (inquiries, transfers, failed transactions)
$debug_other_trace_record = 0;
$debug_other_trace_urut = 0;
$debug_other_record_only = 0;

$q = "SELECT id, nama_file, TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')) txt 
      FROM data_struk_atm_rowdata_test_".$s_user." 
      WHERE cabang='$cabang' 
      AND (txt LIKE '%RECORD%' OR txt LIKE '%TRACE%' OR txt LIKE '%RESI%') 
      AND txt NOT LIKE '%PENARIKAN%' 
      AND txt NOT LIKE '%PENGISIAN%'
      AND txt NOT LIKE '%REPLENISHMENT%'
      ORDER BY id";

$sql = mysqli_query($koneksi, $q);

while ($data = mysqli_fetch_assoc($sql)) {
    $v_id = $data['id'];
    $v_nama_file = $data['nama_file'];
    $txt = $data['txt'];
    
    // Initialize variables
    $v_trace = '';
    $v_urut = '';
    $v_record = '';
    $v_contact_bank = '';
    
    // Enhanced search - try multiple patterns with different ranges
    $record_text = $txt; // Use current text first
    $search_ranges = [5, 10, 15, 20];
    
    if (empty($record_text) || (strpos($record_text, 'RECORD') === false && strpos($record_text, 'TRACE') === false)) {
        foreach ($search_ranges as $range) {
            // First try TRACE patterns (highest priority)
            $record_text = GetValue("data_struk_atm_rowdata_test_".$s_user."", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and txt LIKE '%TRACE%' and id BETWEEN ".($v_id-$range)." AND ".($v_id+$range)." ORDER BY id LIMIT 1");
            if (!empty($record_text) && (strpos($record_text, 'TRACE') !== false)) break;
            
            // Then try RECORD patterns
            $record_text = GetValue("data_struk_atm_rowdata_test_".$s_user."", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and (txt LIKE '%RECORD%' OR txt LIKE '%RESI%') and id BETWEEN ".($v_id-$range)." AND ".($v_id+$range)." ORDER BY id LIMIT 1");
            if (!empty($record_text)) break;
        }
    }
    
    if (!empty($record_text)) {
        // Pattern: NO. TRACE 000330 NO. RECORD. 4417 (case insensitive)
        if (preg_match('/NO\.?\s*TRACE\s+(\d+)\s+NO\.?\s*RECORD\.?\s+(\d+)/i', $record_text, $matches)) {
            $v_trace = $matches[1];
            $v_record = $matches[2];
            $debug_other_trace_record++;
        }
        // Pattern: NO. TRACE 000553 NO. URUT 4428 (case insensitive)
        elseif (preg_match('/NO\.?\s*TRACE\s+(\d+)\s+NO\.?\s*URUT\s+(\d+)/i', $record_text, $matches)) {
            $v_trace = $matches[1];
            $v_urut = $matches[2];
            $debug_other_trace_urut++;
        }
        // Pattern: TRACE 123456 RECORD 4309 (without NO.)
        elseif (preg_match('/(?<!NO\.)\s*TRACE\s+(\d+)\s+(?:NO\.?\s*)?RECORD\s+(\d+)/i', $record_text, $matches)) {
            $v_trace = $matches[1];
            $v_record = $matches[2];
            $debug_other_trace_record++;
        }
        // Pattern: TRACE 123456 URUT 001 (without NO.)
        elseif (preg_match('/(?<!NO\.)\s*TRACE\s+(\d+)\s+(?:NO\.?\s*)?URUT\s+(\d+)/i', $record_text, $matches)) {
            $v_trace = $matches[1];
            $v_urut = $matches[2];
            $debug_other_trace_urut++;
        }
        // Pattern: *RECORD NO. 4940
        elseif (preg_match('/\*\s*RECORD\s*NO\.?\s+(\d+)/i', $record_text, $matches)) {
            $v_record = $matches[1];
            $debug_other_record_only++;
        }
        // Pattern: NO. RECORD 4309 or RECORD NO. 4313
        elseif (preg_match('/(NO\.?\s*RECORD|RECORD\s*NO\.?)\s+(\d+)/i', $record_text, $matches)) {
            $v_record = $matches[2];
            $debug_other_record_only++;
        }
        // Pattern: NO. RESI 4938
        elseif (preg_match('/NO\.?\s*RESI\s+(\d+)/i', $record_text, $matches)) {
            $v_record = $matches[1];
            $debug_other_record_only++;
        }
    } else {
        $debug_other_record_only++;
    }
    
    // Only insert if we found trace, urut, or record AND not already processed
    if (!empty($v_trace) || !empty($v_urut) || !empty($v_record)) {
        // Check if this record was already processed by withdrawal processor
        $existing = GetValue("data_struk_atm_penarikan", "COUNT(*)", "id_proses='$id_proses' AND id_rowdata='$v_id'");
        
        if ($existing == 0) {
            // Get basic transaction info
            $v_id_atm = 'S1AW1AFJ'; // Default ATM ID
            $v_tanggal = date('Y-m-d');
            $v_tanggal_trans = date('m/d/y');
            $v_waktu = date('Y-m-d H:i:s');
            $v_nominal_penarikan = 0;
            $v_remark = 'OTHER_TRANSACTION';
            
            $sql2 = "insert into data_struk_atm_penarikan
                    set
                    id_proses='$id_proses',
                    id_rowdata='$v_id',
                    cabang='$cabang',
                    nama_file='$v_nama_file',
                    tanggal='$v_tanggal',
                    id_atm='$v_id_atm',
                    tanggal_trans='$v_tanggal_trans',
                    waktu='$v_waktu',
                    trace='$v_trace',
                    urut='$v_urut',
                    record='$v_record',
                    nominal_penarikan='$v_nominal_penarikan',
                    remark='$v_remark',
                    created_by='-',
                    created_date=sysdate()";
            
            mysqli_query($koneksi, $sql2);
        }
    }
}

// Debug output
echo "<br><b>DEBUG OTHER TRANSACTIONS PARSING:</b><br>";
echo "TRACE + RECORD: $debug_other_trace_record<br>";
echo "TRACE + URUT: $debug_other_trace_urut<br>";
echo "RECORD ONLY: $debug_other_record_only<br>";

?>