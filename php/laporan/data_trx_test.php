<?php
// Koneksi PDO
$pdo = new PDO('mysql:host=localhost;dbname=cmb_admin2', 'cmb', 'Cmb#2020');

// Variabel
$cabang = 'cmb_bandung';
$tgl_awal = '2025-04-01';
$tgl_akhir = '2025-05-01';

// 1️⃣ Ambil list cabang dari data_cabang
$stmt = $pdo->prepare("SELECT db FROM data_cabang WHERE db_2 = :cabang");
$stmt->execute([':cabang' => $cabang]);
$list_cabang = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Siapkan placeholders untuk IN (...)
$placeholders = str_repeat('?,', count($list_cabang) - 1) . '?';

// 2️⃣ Query Penarikan (pola cepat)
$sql_penarikan = "
    SELECT TRIM(id_atm) id_atm, SUM(penarikan) AS penarikan FROM (
        SELECT id_atm, COUNT(record) AS penarikan
        FROM data_struk_atm_penarikan_crm
        WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
        GROUP BY id_atm

        UNION ALL

        SELECT id_atm, COUNT(record) AS penarikan
        FROM data_struk_atm_penarikan
        WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
        GROUP BY id_atm

        UNION ALL

        SELECT a.TID AS id_atm, COUNT(a.traceNumber) AS penarikan
        FROM tJalinWithdrawalV2 a
        JOIN tJalinHeaderV2 b ON a.processID = b.processID
        WHERE b.vendorCode IN ($placeholders) AND a.transactionTime >= ? AND a.transactionTime < ?
        GROUP BY a.TID
    ) z
    GROUP BY TRIM(id_atm)
";

// Gabungkan semua parameter
$params = array_merge(
    $list_cabang, [$tgl_awal, $tgl_akhir],  // utk data_struk_atm_penarikan_crm
    $list_cabang, [$tgl_awal, $tgl_akhir],  // utk data_struk_atm_penarikan
    $list_cabang, [$tgl_awal, $tgl_akhir]   // utk tJalinWithdrawalV2
);

$stmt = $pdo->prepare($sql_penarikan);
$stmt->execute($params);
$penarikan_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3️⃣ Query Setoran (masih sama, tidak perlu ubah)
$sql_setoran = "
    SELECT TRIM(id_atm) id_atm, COUNT(record) AS setoran
    FROM data_struk_atm_setoran_crm
    WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
    GROUP BY TRIM(id_atm)
";

$params_setoran = array_merge($list_cabang, [$tgl_awal, $tgl_akhir]);
$stmt2 = $pdo->prepare($sql_setoran);
$stmt2->execute($params_setoran);
$setoran_data = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// 4️⃣ Merge Manual di PHP
$setoran_indexed = [];
foreach ($setoran_data as $row) {
    $setoran_indexed[$row['id_atm']] = $row['setoran'];
}

$final_result = [];
foreach ($penarikan_data as $row) {
    $id_atm = $row['id_atm'];
    $penarikan = $row['penarikan'];
    $setoran = isset($setoran_indexed[$id_atm]) ? $setoran_indexed[$id_atm] : 0;

    $final_result[] = [
        'id_atm' => $id_atm,
        'penarikan' => $penarikan,
        'setoran' => $setoran
    ];
}

// 5️⃣ Outputkan hasil
foreach ($final_result as $row) {
    echo "ATM: {$row['id_atm']}, Penarikan: {$row['penarikan']}, Setoran: {$row['setoran']}<br>";
}
