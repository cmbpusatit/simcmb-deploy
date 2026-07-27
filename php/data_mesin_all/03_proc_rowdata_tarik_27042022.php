<?php

// =========================================================
// HELPER FUNCTIONS
// =========================================================

/**
 * Normalisasi teks mentah: hapus whitespace berlebih
 */
$cleanTxt = fn($raw) => preg_replace('/\s+/', ' ', trim(str_replace(["\r", "\n", "\t", "\xA0", "\x00"], " ", (string)$raw)));

/**
 * Parse tanggal/waktu/terminal dari baris format:
 * "06/20/26  07:15  S1AWADBL"
 * Return array [tanggal_trans, tanggal, waktu, id_atm] atau null
 */
function parseDateTimeLine(string $line): ?array {
    if (preg_match('/(\d{2}\/\d{2}\/\d{2})\s+(\d{2}:\d{2})\s+(S1[A-Z0-9]{6})/i', $line, $m)) {
        $raw_date = $m[1]; // MM/DD/YY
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

/**
 * Parse nominal dari string teks.
 */
function parseNominal(string $line): float {
    // 1. Bersihkan karakter aneh di level string awal
    $line = str_replace(["\xA0", "\x00", "\t"], " ", $line);
    $line_upper = strtoupper($line);

    // Pola A: Deteksi kata NOMINAL diikuti oleh karakter apapun (spasi/titik dua/RP) lalu ambil angkanya
    if (preg_match('/NOMINAL.*?(?:RP\.?\s*)?([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/i', $line_upper, $m)) {
        $raw = trim($m[1]);
    }
    // Pola B: Jika tidak ada kata NOMINAL, cari berdasarkan awalan RP murni
    elseif (preg_match('/RP\.?\s*([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/i', $line_upper, $m)) {
        $raw = trim($m[1]);
    }
    // Pola C: Fallback terakhir, ambil baris angka berformat ribuan apa saja yang tersedia
    elseif (preg_match('/([0-9]{1,3}(?:[.,][0-9]{3})+(?:[.,][0-9]{2})?)/', $line_upper, $m)) {
        $raw = trim($m[1]);
    } else {
        return 0;
    }

    // Normalisasi format desimal (International vs Indonesia) ke tipe Float PHP
    if (preg_match('/^\d{1,3}(,\d{3})*\.\d{2}$/', $raw)) {
        return (float) str_replace(',', '', substr($raw, 0, -3));
    }
    if (preg_match('/^\d{1,3}(\.\d{3})*,\d{2}$/', $raw)) {
        return (float) str_replace('.', '', substr($raw, 0, -3));
    }
    return (float) str_replace(['.', ','], '', $raw);
}

/**
 * Deteksi tipe anchor dari teks baris dengan validasi ketat.
 */
function detectAnchorType(string $txt): ?string {
    // Bersihkan spasi ganda dan samakan register teks untuk menghindari ketidakcocokan karakter
    $normalized = preg_replace('/\s+/', ' ', strtoupper(trim($txt)));

    if (strpos($normalized, 'TARIK TUNAI BERHASIL') !== false) return 'TARIK_TUNAI_BERHASIL';
    if (strpos($normalized, 'PENARIKAN TUNAI')          !== false) return 'PENARIKAN TUNAI';
    if (strpos($normalized, 'WITHDRAWAL')          !== false) return 'WITHDRAWAL';
    if (strpos($normalized, 'PENARIKAN')           !== false) return 'PENARIKAN';
    if (strpos($normalized, 'CASH ADVANCE')         !== false) return 'CASH_ADVANCE';
    
    // JIKA hanya tertangkap "TARIK TUNAI" tanpa kata "BERHASIL"
    if (strpos($normalized, 'TARIK TUNAI')          !== false) return 'INVALID_TARIK';

    return null;
}

// =========================================================
// 1. Query Utama — ambil semua baris kandidat sekaligus
// =========================================================
$tbl = "cmb_admin2.data_struk_atm_rowdata_test_{$s_user}";

$q = "SELECT
    anchor.id        AS anchor_id,
    anchor.nama_file AS nama_file,
    anchor.txt       AS anchor_txt,
    ctx.id           AS ctx_id,
    ctx.txt          AS ctx_txt
FROM {$tbl} anchor
JOIN {$tbl} ctx
    ON  ctx.cabang = anchor.cabang
    AND ctx.id BETWEEN (anchor.id - 8) AND (anchor.id + 8)
WHERE anchor.cabang = '$cabang'
AND (
        anchor.txt LIKE '%TARIK TUNAI%'
    OR  anchor.txt LIKE '%WITHDRAWAL RP%'
    OR  anchor.txt LIKE '%PENARIKAN TUNAI%'
    OR  anchor.txt LIKE '%PENARIKAN  RP%'
    OR  anchor.txt LIKE '%CASH ADVANCE RP%'
    OR  anchor.txt LIKE '%CASH ADVANCE  RP.%'
)
ORDER BY anchor.id, ctx.id";

// =========================================================
// 2. Eksekusi & kelompokkan hasil per anchor_id di PHP
// =========================================================
$sql    = mysqli_query($koneksi, $q);
$groups = [];

while ($row = mysqli_fetch_assoc($sql)) {
    $aid = (int)$row['anchor_id'];
    if (!isset($groups[$aid])) {
        $groups[$aid] = [
            'nama_file'  => $row['nama_file'],
            'anchor_txt' => $row['anchor_txt'],
            'rows'       => [],
        ];
    }
    $groups[$aid]['rows'][(int)$row['ctx_id']] = $row['ctx_txt'];
}

// =========================================================
// 3. Bersihkan hasil lama (dalam transaksi)
// =========================================================
$koneksi->begin_transaction();
$koneksi->query("DELETE FROM data_struk_atm_penarikan WHERE cabang='$cabang'");

// =========================================================
// 2b. Buang anchor yang terlalu dekat satu sama lain
// =========================================================
$type_priority = [
    'PENARIKAN TUNAI'      => 4, // Added explicit priority for PENARIKAN TUNAI
    'TARIK_TUNAI_BERHASIL' => 4,
    'WITHDRAWAL'           => 3,
    'PENARIKAN'            => 2,
    'CASH_ADVANCE'         => 1,
    'INVALID_TARIK'        => -1, 
];

ksort($groups);
$anchor_ids    = array_keys($groups);
$excluded_ids  = [];

for ($i = 0; $i < count($anchor_ids); $i++) {
    $id_a = $anchor_ids[$i];
    if (isset($excluded_ids[$id_a])) continue;

    for ($j = $i + 1; $j < count($anchor_ids); $j++) {
        $id_b = $anchor_ids[$j];
        if (isset($excluded_ids[$id_b])) continue;

        // Jika nama filenya berbeda, tidak perlu dibandingkan overlap-nya
        if ($groups[$id_a]['nama_file'] !== $groups[$id_b]['nama_file']) continue;

        // Naikkan batas toleransi pengecekan jarak baris antar anchor di file yang sama
        if (($id_b - $id_a) > 20) continue;

        $type_a = detectAnchorType($groups[$id_a]['anchor_txt']);
        $type_b = detectAnchorType($groups[$id_b]['anchor_txt']);
        
        $prio_a = $type_priority[$type_a] ?? 0;
        $prio_b = $type_priority[$type_b] ?? 0;

        if ($prio_a >= $prio_b) {
            $excluded_ids[$id_b] = true;
            file_put_contents('/tmp/debug_tarik.log', date('H:i:s') . " | EXCLUDE OVERLAP | keep=id_$id_a($type_a) | drop=id_$id_b($type_b)\n", FILE_APPEND);
        } else {
            $excluded_ids[$id_a] = true;
            file_put_contents('/tmp/debug_tarik.log', date('H:i:s') . " | EXCLUDE OVERLAP | keep=id_$id_b($type_b) | drop=id_$id_a($type_a)\n", FILE_APPEND);
        }
    }
}

// =========================================================
// 4. Parse setiap anchor
// =========================================================
$inserts           = [];
$processed_records = [];

foreach ($groups as $v_id => $g) {

    if (isset($excluded_ids[$v_id])) {
        file_put_contents('/tmp/debug_tarik.log', date('H:i:s') . " | SKIP EXCLUDED   | id=$v_id\n", FILE_APPEND);
        continue;
    }

    $v_nominal_penarikan = 0;
    $v_id_atm             = '';
    $v_tanggal            = '';
    $v_tanggal_trans      = '';
    $v_waktu              = '';
    $v_record             = '';
    $v_remark             = '';
    
    $rows      = $g['rows'];
    $nama_file = $g['nama_file'];

    $clean = fn($id) => isset($rows[$id])
        ? preg_replace('/\s+/', ' ', trim(str_replace(["\r", "\n", "\t", "\xA0", "\x00"], " ", $rows[$id])))
        : '';

    $anchor_clean = $clean($v_id);
    $anchor_type  = detectAnchorType($anchor_clean);

    // Skip jika tidak dikenali atau ditandai sebagai data tidak lengkap/invalid
    if ($anchor_type === null || $anchor_type === 'INVALID_TARIK') {
        file_put_contents('/tmp/debug_tarik.log', date('H:i:s') . " | SKIP UNKNOWN/INVALID | id=$v_id | txt=$anchor_clean\n", FILE_APPEND);
        continue;
    }

    // =======================================================
    // PARSING BERDASARKAN TIPE STRUK
    // =======================================================
    if ($anchor_type === 'TARIK_TUNAI_BERHASIL') {
        $v_remark = 'TARIK TUNAI BERHASIL';

        foreach ([$v_id - 4, $v_id - 3, $v_id - 5] as $try_id) {
            $parsed = parseDateTimeLine($clean($try_id));
            if ($parsed) {
                $v_tanggal_trans = $parsed['tanggal_trans'];
                $v_tanggal       = $parsed['tanggal'];
                $v_waktu         = $parsed['waktu'];
                $v_id_atm        = $parsed['id_atm'];
                break;
            }
        }

        foreach ([$v_id - 1, $v_id - 2, $v_id - 3] as $try_id) {
            if (preg_match('/(?:RECORD|NO\.?\s*RECORD)\s*(?:NO\.?)?\s*(\d+)/i', $clean($try_id), $m_rec)) {
                $v_record = (int)$m_rec[1];
                break;
            }
        }

        for ($offset = 1; $offset <= 6; $offset++) {
            $line_next = $clean($v_id + $offset);
            if (stripos($line_next, 'NOMINAL') !== false) {
                $nom = parseNominal($line_next);
                if ($nom > 0) {
                    $v_nominal_penarikan = $nom;
                    break;
                }
            }
        }
    }
    elseif ($anchor_type === 'PENARIKAN TUNAI') { // Explicit block for PENARIKAN TUNAI
        $v_remark            = 'PENARIKAN TUNAI'; // Set remark explicitly
        $v_nominal_penarikan = parseNominal($anchor_clean); // Parse nominal from anchor line

        // Search for date/time/terminal in lines above
        foreach ([$v_id - 3, $v_id - 4, $v_id - 2] as $try_id) {
            $parsed = parseDateTimeLine($clean($try_id));
            if ($parsed) {
                $v_tanggal_trans = $parsed['tanggal_trans'];
                $v_tanggal       = $parsed['tanggal'];
                $v_waktu         = $parsed['waktu'];
                $v_id_atm        = $parsed['id_atm'];
                break;
            }
        }

        // Search for record number in lines above
        for ($try_id = $v_id - 1; $try_id >= $v_id - 4; $try_id--) {
            if (preg_match('/(?:RECORD|NO\.?\s*RECORD|RECORD\s*NO\.?|NO\.?\s*RESI)\s*(\d+)/i', $clean($try_id), $m_rec)) {
                $v_record = (int)$m_rec[1];
                break;
            }
        }
    }
    elseif ($anchor_type === 'WITHDRAWAL' || $anchor_type === 'PENARIKAN' || $anchor_type === 'CASH_ADVANCE') {
        $v_remark            = str_replace('_', ' ', $anchor_type);
        $v_nominal_penarikan = parseNominal($anchor_clean);

        foreach ([$v_id - 3, $v_id - 4, $v_id - 2] as $try_id) {
            $parsed = parseDateTimeLine($clean($try_id));
            if ($parsed) {
                $v_tanggal_trans = $parsed['tanggal_trans'];
                $v_tanggal       = $parsed['tanggal'];
                $v_waktu         = $parsed['waktu'];
                $v_id_atm        = $parsed['id_atm'];
                break;
            }
        }

        for ($try_id = $v_id - 1; $try_id >= $v_id - 4; $try_id--) {
            if (preg_match('/(?:RECORD|NO\.?\s*RECORD|RECORD\s*NO\.?|NO\.?\s*RESI|PENARIKAN\s*TUNAI)\s*(\d+)/i', $clean($try_id), $m_rec)) {
                $v_record = (int)$m_rec[1];
                break;
            }
        }
    }

    // =======================================================
    // DI SINI KODE BARU DIINTEGRASIKAN
    // =======================================================

    // VALIDASI KETAT: Jika nominal 0, nominal tidak terbaca, record kosong, atau record <= 0, langsung REJECT!
    if ($v_nominal_penarikan <= 0 || empty($v_waktu) || empty($v_record) || $v_record <= 0) {
        file_put_contents('/tmp/debug_tarik.log', date('H:i:s') . " | SKIP INVALID DATA | id=$v_id | type=$anchor_type\n", FILE_APPEND);
        continue;
    }

    // --- PROTEKSI TOTAL DUPLIKAT LEVEL PHP ---
    // Gunakan kombinasi nama file dan nomor record (paling aman dari cross-anchor)
    $dedup_key = $nama_file . '_' . $v_record;
    if (isset($processed_records[$dedup_key])) {
        file_put_contents('/tmp/debug_tarik.log', date('H:i:s') . " | SKIP DUPLIKAT    | id=$v_id | key=$dedup_key\n", FILE_APPEND);
        continue;
    }
    $processed_records[$dedup_key] = true;

    if (!empty($v_id_atm)) {
        $v_id_atm = 'S1' . substr($v_id_atm, 2);
    }

    $inserts[] = "(
        '$id_proses',
        '$v_id',
        '$cabang',
        '" . mysqli_real_escape_string($koneksi, $nama_file) . "',
        '$v_tanggal',
        '$v_id_atm',
        '$v_tanggal_trans',
        '$v_waktu',
        '$v_record',
        '$v_nominal_penarikan',
        '" . mysqli_real_escape_string($koneksi, $v_remark) . "',
        '-',
        sysdate()
    )";
}

// =========================================================
// 5. Batch INSERT
// =========================================================
if (!empty($inserts)) {
    $koneksi->query("INSERT INTO data_struk_atm_penarikan
        (id_proses, id_rowdata, cabang, nama_file, tanggal, id_atm, tanggal_trans,
         waktu, record, nominal_penarikan, remark, created_by, created_date)
        VALUES " . implode(',', $inserts)
    );
}

$koneksi->commit();
?>