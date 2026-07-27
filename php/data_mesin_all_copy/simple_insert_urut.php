<?php
include '../../include/mainconfig.php';

$id_proses = 358582;

$missing_records = [
    ['trace' => '000553', 'urut' => '4428', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833'],
    ['trace' => '000328', 'urut' => '4415', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833'],
    ['trace' => '000877', 'urut' => '4761', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833'],
    ['trace' => '000878', 'urut' => '4762', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833'],
    ['trace' => '000879', 'urut' => '4763', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833'],
    ['trace' => '000880', 'urut' => '4764', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833'],
    ['trace' => '000320', 'urut' => '4845', 'file' => '20251104124815_irvan_recon_EJAW1AFJ.833']
];

echo "Inserting missing urut records for process $id_proses\n";
echo "===================================================\n";

$inserted_count = 0;

foreach ($missing_records as $record) {
    $trace = $record['trace'];
    $urut = $record['urut'];
    $file = $record['file'];
    
    $insert_sql = "INSERT INTO data_struk_atm_penarikan SET
                   id_proses='$id_proses',
                   id_rowdata=0,
                   cabang='AW1AFJ',
                   nama_file='$file',
                   tanggal='2024-11-04',
                   id_atm='S1AW1AFJ',
                   tanggal_trans='04112024',
                   waktu='2024-11-04 12:00:00',
                   trace='$trace',
                   urut='$urut',
                   record='',
                   nominal_penarikan=0,
                   remark='WITHDRAWAL - URUT',
                   created_by='manual_fix',
                   created_date=NOW()";
    
    if (mysqli_query($koneksi, $insert_sql)) {
        echo "Inserted: trace=$trace, urut=$urut\n";
        $inserted_count++;
    } else {
        echo "Error inserting trace=$trace: " . mysqli_error($koneksi) . "\n";
    }
}

echo "\n===================================================\n";
echo "Inserted $inserted_count missing records\n";

// Verify
$verify_query = "SELECT id, trace, urut, record, remark 
                 FROM data_struk_atm_penarikan 
                 WHERE id_proses = $id_proses 
                 AND urut IS NOT NULL 
                 AND urut != ''
                 ORDER BY trace";

$verify_result = mysqli_query($koneksi, $verify_query);

echo "\nVerification - All records with urut:\n";
echo "ID\tTrace\tUrut\tRecord\tRemark\n";
echo "--------------------------------\n";

while ($row = mysqli_fetch_assoc($verify_result)) {
    echo $row['id'] . "\t" . $row['trace'] . "\t" . $row['urut'] . "\t" . ($row['record'] ?: 'NULL') . "\t" . substr($row['remark'], 0, 15) . "\n";
}
?>