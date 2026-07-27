<?php

if (!function_exists('parseDateTimeLine')) {
    function parseDateTimeLine(string $line): ?array {
        if (preg_match('/(\d{2}\/\d{2}\/\d{2})\s+(\d{2}:\d{2})\s+(S1[A-Z0-9]{6})/i', $line, $m)) {
            $raw_date = $m[1];
            $tanggal  = "20" . substr($raw_date, 6, 2) . "-" . substr($raw_date, 0, 2) . "-" . substr($raw_date, 3, 2);
            return [
                'tanggal_trans' => $raw_date,
                'tanggal'       => $tanggal,
                'waktu'         => $tanggal . " " . $m[2],
                'id_atm'        => $m[3],
            ];
        }
        return null;
    }
}

if (!function_exists('parseNominal')) {
    function parseNominal(string $line): float {
        $line       = str_replace(["\xA0", "\x00", "\t"], " ", $line);
        $line_upper = strtoupper($line);
        if (preg_match('/SALDO|ACCT\s*BAL/i', $line_upper)) return 0;
        if (preg_match('/NOMINAL.*?(?:RP\.?\s*)?([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/i', $line_upper, $m))
            $raw = trim($m[1]);
        elseif (preg_match('/(?:PENARIKAN|WITHDRAWAL|JUMLAH|TARIK|CASH).*?RP\.?\s*([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/i', $line_upper, $m))
            $raw = trim($m[1]);
        elseif (preg_match('/RP\.?\s+([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/i', $line_upper, $m))
            $raw = trim($m[1]);
        elseif (preg_match('/([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/', $line_upper, $m))
            $raw = trim($m[1]);
        else return 0;

        if (preg_match('/^\d{1,3}(,\d{3})*\.\d{2}$/', $raw)) return (float) str_replace(',', '', substr($raw, 0, -3));
        if (preg_match('/^\d{1,3}(\.\d{3})*,\d{2}$/', $raw)) return (float) str_replace('.', '', substr($raw, 0, -3));
        return (float) str_replace(['.', ','], '', $raw);
    }
}

if (!function_exists('detectAnchorType')) {
    function detectAnchorType(string $txt): ?string {
        $n = preg_replace('/\s+/', ' ', strtoupper(trim($txt)));
        if (strpos($n, 'TARIK TUNAI BERHASIL') !== false) return 'TARIK_TUNAI_BERHASIL';
        if (strpos($n, 'SETOR TUNAI')          !== false) return null;
        if (strpos($n, 'SETORAN')              !== false) return null;
        if (strpos($n, 'PENARIKAN TUNAI')      !== false) return 'PENARIKAN_TUNAI';
        if (strpos($n, 'WITHDRAWAL')           !== false) return 'WITHDRAWAL';
        if (strpos($n, 'PENARIKAN')            !== false) return 'PENARIKAN';
        if (strpos($n, 'CASH ADVANCE')         !== false) return 'CASH_ADVANCE';
        if (strpos($n, 'TARIK TUNAI')          !== false) return 'TARIK_TUNAI';
        return null;
    }
}

$tbl = "data_struk_atm_rowdata_crm_{$s_user}";

// =========================================================
// 1. Ambil SEMUA baris id_proses sekaligus — satu query flat
//    Jauh lebih cepat dari JOIN self-join
// =========================================================
$q   = "SELECT id, nama_file, txt FROM {$tbl}
        WHERE id_proses = '$id_proses' AND cabang = '$cabang'
        ORDER BY id ASC";
$sql = mysqli_query($koneksi, $q);

// Simpan ke array indexed by id
$all_rows   = [];  // [id => txt]
$all_files  = [];  // [id => nama_file]
$anchor_ids = [];  // list id yang merupakan anchor

$cleanRaw = fn($raw) => preg_replace('/\s+/', ' ', trim(str_replace(["\r", "\n", "\t", "\xA0", "\x00"], " ", (string)$raw)));

while ($row = mysqli_fetch_assoc($sql)) {
    $rid = (int)$row['id'];
    $all_rows[$rid]  = $row['txt'];
    $all_files[$rid] = $row['nama_file'];

    // Deteksi anchor langsung saat iterasi
    $clean_txt = $cleanRaw($row['txt']);
    if (detectAnchorType($clean_txt) !== null) {
        $anchor_ids[] = $rid;
    }
}

// =========================================================
// 2. Closure clean menggunakan array in-memory
// =========================================================
$clean = fn($id) => isset($all_rows[$id])
    ? $cleanRaw($all_rows[$id])
    : '';

// =========================================================
// 3. Buang anchor yang overlap (terlalu dekat)
// =========================================================
$type_priority = [
    'TARIK_TUNAI_BERHASIL' => 5,
    'PENARIKAN_TUNAI'      => 4,
    'TARIK_TUNAI'          => 4,
    'WITHDRAWAL'           => 3,
    'PENARIKAN'            => 2,
    'CASH_ADVANCE'         => 1,
];

$excluded_ids = [];
$n_anchors    = count($anchor_ids);

for ($i = 0; $i < $n_anchors; $i++) {
    $id_a = $anchor_ids[$i];
    if (isset($excluded_ids[$id_a])) continue;

    for ($j = $i + 1; $j < $n_anchors; $j++) {
        $id_b = $anchor_ids[$j];
        if (isset($excluded_ids[$id_b])) continue;
        if ($all_files[$id_a] !== $all_files[$id_b]) continue;
        if (($id_b - $id_a) > 20) break;

        $prio_a = $type_priority[detectAnchorType($clean($id_a))] ?? 0;
        $prio_b = $type_priority[detectAnchorType($clean($id_b))] ?? 0;

        if ($prio_a >= $prio_b) { $excluded_ids[$id_b] = true; }
        else { $excluded_ids[$id_a] = true; break; }
    }
}

// =========================================================
// 4. DELETE lama + parse + INSERT
// =========================================================
$koneksi->begin_transaction();
$koneksi->query("DELETE FROM data_struk_atm_penarikan_crm WHERE id_proses='$id_proses'");

$inserts           = [];
$processed_records = [];

foreach ($anchor_ids as $v_id) {
    if (isset($excluded_ids[$v_id])) continue;

    $anchor_clean = $clean($v_id);
    $anchor_type  = detectAnchorType($anchor_clean);
    if ($anchor_type === null) continue;

    $nama_file           = $all_files[$v_id];
    $v_nominal_penarikan = 0;
    $v_id_atm            = '';
    $v_tanggal           = '';
    $v_tanggal_trans     = '';
    $v_waktu             = '';
    $v_record            = '';
    $v_remark            = '';
    $v_jumlah_50         = 0;
    $v_jumlah_100        = 0;

    if ($anchor_type === 'TARIK_TUNAI_BERHASIL' || $anchor_type === 'TARIK_TUNAI') {
        $v_remark = str_replace('_', ' ', $anchor_type);
        for ($offset = 2; $offset <= 8; $offset++) {
            $parsed = parseDateTimeLine($clean($v_id - $offset));
            if ($parsed) { extract($parsed, EXTR_PREFIX_ALL, 'v'); break; }
        }
        for ($offset = 1; $offset <= 5; $offset++) {
            if (preg_match('/(?:NO\.?\s*RECORD|RECORD\s*NO\.?)\s*(\d+)/i', $clean($v_id - $offset), $mr)) {
                $v_record = (int)$mr[1]; break;
            }
        }
        for ($offset = 1; $offset <= 6; $offset++) {
            $ln = $clean($v_id + $offset);
            if (stripos($ln, 'NOMINAL') !== false) {
                $nom = parseNominal($ln);
                if ($nom > 0) { $v_nominal_penarikan = $nom; break; }
            }
        }
    } else {
        $v_remark            = str_replace('_', ' ', $anchor_type);
        $v_nominal_penarikan = parseNominal($anchor_clean);
        for ($offset = 2; $offset <= 8; $offset++) {
            $parsed = parseDateTimeLine($clean($v_id - $offset));
            if ($parsed) { extract($parsed, EXTR_PREFIX_ALL, 'v'); break; }
        }
        for ($offset = 1; $offset <= 5; $offset++) {
            if (preg_match('/(?:NO\.?\s*RECORD|RECORD\s*NO\.?)\s*(\d+)/i', $clean($v_id - $offset), $mr)) {
                $v_record = (int)$mr[1]; break;
            }
        }
    }

    // Parse denominasi
    for ($offset = 1; $offset <= 20; $offset++) {
        $ln = $clean($v_id - $offset);
        if (strpos($ln, 'IDR50000') !== false && preg_match('/IDR50000\s*:\s*(\d+)/i', $ln, $m50))
            $v_jumlah_50 = (int)$m50[1];
        if (strpos($ln, 'IDR100000') !== false && preg_match('/IDR100000\s*:\s*(\d+)/i', $ln, $m100))
            $v_jumlah_100 = (int)$m100[1];
        if (strpos($ln, 'Reject') !== false) break;
    }

    if ($v_nominal_penarikan <= 0 || empty($v_waktu) || empty($v_record) || $v_record <= 0) continue;

    $dedup_key = $nama_file . '_' . $v_record;
    if (isset($processed_records[$dedup_key])) continue;
    $processed_records[$dedup_key] = true;

    if (!empty($v_id_atm)) $v_id_atm = 'S1' . substr($v_id_atm, 2);

    $inserts[] = "(
        '$id_proses', '$cabang',
        '" . mysqli_real_escape_string($koneksi, $nama_file) . "',
        '$v_tanggal', '$v_id_atm', '$v_tanggal_trans', '$v_waktu', '$v_record',
        '$v_nominal_penarikan',
        '$v_jumlah_50', '" . (50000 * $v_jumlah_50) . "',
        '$v_jumlah_100', '" . (100000 * $v_jumlah_100) . "',
        '" . mysqli_real_escape_string($koneksi, $v_remark) . "',
        '-', sysdate()
    )";
}

// =========================================================
// 5. Batch INSERT
// =========================================================
if (!empty($inserts)) {
    // Chunk per 500 agar tidak overload query string
    foreach (array_chunk($inserts, 500) as $chunk) {
        $res = $koneksi->query("INSERT INTO data_struk_atm_penarikan_crm
            (id_proses, cabang, nama_file, tanggal, id_atm, tanggal_trans,
             waktu, record, nominal_penarikan, jumlah_denom_50, nominal_penarikan_50,
             jumlah_denom_100, nominal_penarikan_100, remark, created_by, created_date)
            VALUES " . implode(',', $chunk));
        if (!$res) error_log('INSERT penarikan_crm error: ' . $koneksi->error);
    }
}

$koneksi->commit();
?>
