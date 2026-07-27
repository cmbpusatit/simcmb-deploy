<?php
include '../../include/mainconfig.php';
include '../../include/common.php';

$id_proses = 358582;
$s_user = 'irvan_recon';
$cabang = 'AW1AFJ';

$missing_records = [
    ['trace' => '000553', 'urut' => '4428'],
    ['trace' => '000328', 'urut' => '4415'],
    ['trace' => '000877', 'urut' => '4761'],
    ['trace' => '000878', 'urut' => '4762'],
    ['trace' => '000879', 'urut' => '4763'],
    ['trace' => '000880', 'urut' => '4764'],
    ['trace' => '000320', 'urut' => '4845']
];

echo "Inserting missing urut records for process $id_proses\n";
echo "===================================================\n";

$inserted_count = 0;

foreach ($missing_records as $record) {
    $trace = $record['trace'];
    $urut = $record['urut'];
    
    // Find the raw data row with this pattern
    $raw_query = "SELECT id, txt FROM data_struk_atm_rowdata_test_$s_user 
                  WHERE txt LIKE '%NO. TRACE $trace NO. URUT $urut%'
                  LIMIT 1";
    
    $raw_result = mysqli_query($koneksi, $raw_query);
    
    if ($raw_row = mysqli_fetch_assoc($raw_result)) {
        $v_id = $raw_row['id'];
        
        // Get surrounding data for this transaction
        $v_idm4 = $v_id - 4;
        $v_idm5 = $v_id - 5;
        
        $v_nama_file = GetValue("data_struk_atm_rowdata_test_$s_user", "nama_file", "id=$v_id");
        $v_id_atm = GetValue("data_struk_atm_rowdata_test_$s_user", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm4");
        $v_tanggal = GetValue("data_struk_atm_rowdata_test_$s_user", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm4");
        $v_waktu = GetValue("data_struk_atm_rowdata_test_$s_user", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm4");
        
        // Try to get nominal from the transaction line
        $v_nominal = 0;
        for ($i = $v_id - 2; $i <= $v_id + 2; $i++) {
            $txt = GetValue("data_struk_atm_rowdata_test_$s_user", "txt", "id=$i");
            if (preg_match('/RP\s*([\d,\.]+)/', $txt, $matches)) {
                $amount_str = str_replace([',', '.'], '', $matches[1]);
                $v_nominal = $amount_str / 100;
                break;
            }
        }
        
        if (empty($v_id_atm)) {
            $v_id_atm = GetValue("data_struk_atm_rowdata_test_$s_user", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm5");
            $v_tanggal = GetValue("data_struk_atm_rowdata_test_$s_user", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm5");
            $v_waktu = GetValue("data_struk_atm_rowdata_test_$s_user", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm5");
        }
        
        $v_id_atm = 'S1' . substr($v_id_atm, 2);
        
        // Insert the record
        $insert_sql = "INSERT INTO data_struk_atm_penarikan SET
                       id_proses='$id_proses',
                       id_rowdata='$v_id',
                       cabang='$cabang',
                       nama_file='$v_nama_file',
                       tanggal='$v_tanggal',
                       id_atm='$v_id_atm',
                       tanggal_trans='$v_tanggal',
                       waktu='$v_waktu',
                       trace='$trace',
                       urut='$urut',
                       record='',
                       nominal_penarikan='$v_nominal',
                       remark='WITHDRAWAL',
                       created_by='-',
                       created_date=NOW()";
        
        if (mysqli_query($koneksi, $insert_sql)) {
            echo "Inserted: trace=$trace, urut=$urut, file=$v_nama_file\n";
            $inserted_count++;
        } else {
            echo "Error inserting trace=$trace: " . mysqli_error($koneksi) . "\n";
        }
    } else {
        echo "Raw data not found for trace=$trace, urut=$urut\n";
    }
}

echo "\n===================================================\n";
echo "Inserted $inserted_count missing records\n";
?>