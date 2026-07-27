<html lang="id">
<head>
    <title>Laporan CIT Berdasarkan Denom</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../s_style.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <style>
        .denom-header {
            font-size: 9px;
            text-align: center;
            background-color: #edf4ed;
        }
        .denom-cell {
            font-size: 9px;
            text-align: right;
            padding-right: 5px;
        }
        .total-cell {
            font-weight: bold;
            background-color: #f0f0f0;
        }
        .hidden-column {
            display: none;
        }
    </style>
</head>

<body bgcolor="#FFFFFF" text="#000000">
    <?php
    require_once("../../include/sessionchecker.php");
    require_once("../../include/common.php");
    require_once("../../include/rupiah.php");
    require_once("../../include/mainconfig.php");
    require_once("../../include/db_functions.php");
    require_once("../../include/sessioninfo.php");

    // Function definitions and parameter handling remain the same
    function hitungOL($r18) {
        if ($r18 < 1) return 0;
        elseif ($r18 <= 25000000000) return 0;
        else return ceil(($r18 - 25000000000) / 500000000);
    }

    $p_klien = $_REQUEST['p_klien'] ?? '';
    $p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m') . '-01';
    $p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-t', strtotime(date('Y-m-d')));

    if ($p_klien != '') {
        $ex_klien = explode('##', $p_klien);
        $p_klien_type = $ex_klien[0];
        $p_klien_id = $ex_klien[1];
    }

    $data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL3 = '$p_klien'");

        // Improved overlimit check query
    $overlimitQuery = "WITH nasabah_info AS (
    SELECT 
        d.ID AS DETAIL_ID,
        h.ID AS HEADER_ID,
        d.NAMA,
        d.LOKASI,
        d.FEE_INVOICE,
        CONCAT('DETAIL_', h.ID) AS EXPECTED_NASABAH_TYPE,
        h.NAMA AS HEADER_NAMA
    FROM db_cit.master_nasabah_detail d
    JOIN db_cit.master_nasabah_header h ON d.ID_HEADER = h.ID
    WHERE d.ID = $p_klien_id
    LIMIT 1
)

-- Then get all trips for this nasabah within date range
SELECT 
    h.ID AS TRIP_ID,
    h.TANGGAL,
    h.NOMOR_OR,
    h.JENIS_NAMA,
    h.NASABAH_NAMA,
    h.NASABAH_LOKASI,
    h.KENDARAAN_NOPOL,
    h.PETUGAS_NAMA,
    h.PENGAWAL_NAMA,
    h.DRIVER_NAMA,
    h.KETERANGAN,
    h.KURS_TANGGAL,
    SUM(d.TOTAL_NOMINAL) AS TOTAL_NOMINAL,
    CASE 
        WHEN SUM(d.TOTAL_NOMINAL) > 25000000000 THEN 
            CEILING((SUM(d.TOTAL_NOMINAL) - 25000000000) / 500000000)
        ELSE 0
    END AS OVER_LIMIT_PICKUP,
    ni.FEE_INVOICE,
    (SUM(d.TOTAL_NOMINAL) * ni.FEE_INVOICE) AS FEE_AMOUNT,
    h.NASABAH_TYPE,  -- For debugging
    h.NASABAH_ID     -- For debugging
FROM db_cit.trip_cit_header h
JOIN db_cit.trip_cit_detail d ON h.ID = d.ID_HEADER
JOIN nasabah_info ni ON h.NASABAH_TYPE COLLATE utf8mb4_unicode_ci = ni.EXPECTED_NASABAH_TYPE COLLATE utf8mb4_unicode_ci
                     AND h.NASABAH_ID COLLATE utf8mb4_unicode_ci = CAST(ni.DETAIL_ID AS CHAR) COLLATE utf8mb4_unicode_ci
WHERE h.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
GROUP BY 
    h.ID,
    h.TANGGAL,
    h.NOMOR_OR,
    h.JENIS_NAMA,
    h.NASABAH_NAMA,
    h.NASABAH_LOKASI,
    h.KENDARAAN_NOPOL,
    h.PETUGAS_NAMA,
    h.PENGAWAL_NAMA,
    h.DRIVER_NAMA,
    h.KETERANGAN,
    h.KURS_TANGGAL,
    ni.FEE_INVOICE,
    h.NASABAH_TYPE,
    h.NASABAH_ID
ORDER BY h.TANGGAL DESC, h.NOMOR_OR";

    echo $overlimitQuery;
    
    $result = mysqli_query($koneksi, $overlimitQuery);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $hasOverlimit = (int) $row['SUM_OL'] > 0 ? 1 : 0;
    } else {
        $hasOverlimit = 0;
        echo "<!-- QUERY ERROR: " . mysqli_error($koneksi) . " -->";
    }
    ?>

    <table width="100%" align="center" border="0" cellspacing="1" cellpadding="0">
        <tr>
            <td style="padding-top:10px;">
                <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td align="center" style="font:bold; font-size:14px;">LAPORAN CASH IN TRANSIT PER DENOMINASI</td>
                    </tr>
                    <tr>
                        <td align="center" style="letter-spacing:2px; font:bold; font-size:12px;">PT. CAKRAWALA MITRA BERSAMA</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding-top:10px; padding-bottom:5px;">
                <form name="form-report" action="" method="get">
                    <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td width="5%" align="left">Klien</td>
                            <td width="2%" align="left">:</td>
                            <td width="80%" align="left">
                                <span class="printed" id="p_klien_text"></span>
                                <select name="p_klien" id="p_klien" class="noprint cs" onchange="this.form.submit()">
                                    <option>.:Pilih:.</option>
                                    <?php
                                    $q = "WITH nasabah AS (
                                        SELECT 1 URUT, a.NASABAH_ID ID, a.NASABAH_NAMA NAMA, 
                                        a.NASABAH_LOKASI LOKASI, CONCAT(a.NASABAH_TYPE, '##', a.NASABAH_ID) VAL
                                        FROM db_cit.trip_cit_header a
                                    )
                                    SELECT DISTINCT xx.* FROM nasabah xx ORDER BY ID, URUT, NAMA";

                                    // echo $q;
                                    $sql = mysqli_query($koneksi, $q);
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo '<option value="'.$row['VAL'].'" '.($p_klien == $row['VAL'] ? 'selected' : '').'>'.$row['NAMA'].' '.$row['LOKASI'].'</option>';
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td align="left">Lokasi</td>
                            <td align="left">:</td>
                            <td align="left"><?= $data_nasabah['LOKASI'] ?></td>
                        </tr>
                        <tr>
                            <td align="left">Periode</td>
                            <td align="left">:</td>
                            <td align="left">
                                <input type="date" name="p_tgl_awal" class="noprint" value="<?= $p_tgl_awal ?>" onchange="this.form.submit()" />
                                <span class="printed"><?= tgl_indo($p_tgl_awal) ?></span>
                                S.D
                                <input type="date" name="p_tgl_akhir" class="noprint" value="<?= $p_tgl_akhir ?>" onchange="this.form.submit()" />
                                <span class="printed"><?= tgl_indo($p_tgl_akhir) ?></span>
                                <input type="button" name="p_refresh" class="noprint" onclick="refresh()" value="REFRESH"/>
                                <input type="button" name="p_print" class="noprint" onclick="print_view()" value="PRINT"/>
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
        </tr>

        <tr>
            <td>
                <?php
                // Initialize column visibility flags
                $columnVisibility = [
                    'denom' => [
                        '100000' => false,
                        '75000' => false,
                        '50000' => false,
                        '20000' => false,
                        '10000' => false,
                        '5000' => false,
                        '2000' => false,
                        '1000' => false,
                        'coin_1000' => false,
                        'coin_500' => false,
                        'coin_200' => false,
                        'coin_100' => false
                    ],
                    'foreign' => [
                        'USD' => false,
                        'SGD' => false,
                        'EUR' => false,
                        'JPY' => false,
                        'CHF' => false,
                        'CNY' => false,
                        'AUD' => false,
                        'HKD' => false,
                        'SAR' => false,
                        'MYR' => false
                    ]
                ];

                // Initialize summary totals
                $summary = [
                    'denom' => [
                        '100000' => 0, '75000' => 0, '50000' => 0, '20000' => 0,
                        '10000' => 0, '5000' => 0, '2000' => 0, '1000' => 0,
                        'coin_1000' => 0, 'coin_500' => 0, 'coin_200' => 0, 'coin_100' => 0
                    ],
                    'foreign' => [
                        'USD' => 0, 'SGD' => 0, 'EUR' => 0, 'JPY' => 0,
                        'CHF' => 0, 'CNY' => 0, 'AUD' => 0, 'HKD' => 0,
                        'SAR' => 0, 'MYR' => 0
                    ],
                    'total_idr' => 0,
                    'total_foreign_eq' => 0,
                    'premi_cit' => 0,
                    'ol' => 0,
                    'fee_ol' => 0,
                    'trip' => 0,
                    'invoice_ol' => 0
                ];

                // Query to get trip data
                $q = "SELECT a.ID, a.TANGGAL, a.NOMOR_OR, a.DARI_NAMA, a.DARI_LOKASI, 
                     a.TUJUAN_NAMA, a.TUJUAN_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_OL, 
                     a.NASABAH_FEE_INVOICE, a.KETERANGAN, a.KURS_TANGGAL
                     FROM db_cit.trip_cit_header a
                     WHERE a.NASABAH_TYPE = '$p_klien_type'
                     AND a.NASABAH_ID = '$p_klien_id'
                     AND (a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir')
                     ORDER BY a.TANGGAL";

                    //  echo $q;
                
                $sql = $koneksi->query($q);
                $ctn = mysqli_num_rows($sql);

                if ($ctn > 0) {
                    // First pass to determine which columns have data
                    while ($row = mysqli_fetch_array($sql)) {
                        $ID_HEADER = $row['ID'];
                        $KURS_TANGGAL = $row['KURS_TANGGAL'];

                        // Get IDR denominations
                        $q2 = "SELECT DENOM, TOTAL_LEMBAR, TOTAL_NOMINAL 
                              FROM db_cit.trip_cit_detail
                              WHERE ID_HEADER = '$ID_HEADER' AND VALUTA_KODE = 'IDR'
                              ORDER BY DENOM DESC";
                        $sql2 = $koneksi->query($q2);
                        
                        while ($row2 = mysqli_fetch_array($sql2)) {
                            $denom = $row2['DENOM'];
                            $lembar = $row2['TOTAL_LEMBAR'];
                            $nominal = $row2['TOTAL_NOMINAL'];
                            
                            // Map to our denomination structure
                            switch ($denom) {
                                case 100000: $key = '100000'; break;
                                case 75000: $key = '75000'; break;
                                case 50000: $key = '50000'; break;
                                case 20000: $key = '20000'; break;
                                case 10000: $key = '10000'; break;
                                case 5000: $key = '5000'; break;
                                case 2000: $key = '2000'; break;
                                case 1000:
                                    if ($lembar <= 10) {
                                        $key = 'coin_1000';
                                    } else {
                                        $key = '1000';
                                    }
                                    break;
                                case 500: $key = 'coin_500'; break;
                                case 200: $key = 'coin_200'; break;
                                case 100: $key = 'coin_100'; break;
                                default: $key = null;
                            }
                            
                            if ($key && $lembar > 0) {
                                $columnVisibility['denom'][$key] = true;
                            }
                        }

                        // Get foreign currencies
                        $q3 = "SELECT VALUTA_KODE, SUM(DENOM*TOTAL_LEMBAR) as TOTAL
                              FROM db_cit.trip_cit_detail
                              WHERE ID_HEADER = '$ID_HEADER' AND VALUTA_KODE != 'IDR'
                              GROUP BY VALUTA_KODE";
                        $sql3 = $koneksi->query($q3);
                        
                        while ($row3 = mysqli_fetch_array($sql3)) {
                            $currency = $row3['VALUTA_KODE'];
                            $total = $row3['TOTAL'];
                            
                            if (isset($columnVisibility['foreign'][$currency])) {
                                $columnVisibility['foreign'][$currency] = true;
                            }
                        }
                    }

                    // Reset the query for the second pass
                    mysqli_data_seek($sql, 0);

                    // Determine group visibility
                    $idrGroupVisible = false;
                    $coinGroupVisible = false;
                    
                    foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom) {
                        if ($columnVisibility['denom'][$denom]) {
                            $idrGroupVisible = true;
                            break;
                        }
                    }
                    
                    foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom) {
                        if ($columnVisibility['denom'][$denom]) {
                            $coinGroupVisible = true;
                            break;
                        }
                    }
                ?>
                 <table width="100%" align="center" border="1" cellspacing="0" cellpadding="0" id="reportTable">
                    <thead>
                        <tr align="center" bgcolor="#edf4ed" height="30">
                            <td width="4%" rowspan="2" style="font-size:9px">No.</td>
                            <td width="*" rowspan="2" style="font-size:9px">Tanggal</td>
                            <td width="*" rowspan="2" style="font-size:9px">Nomor OR</td>
                            <td width="*" rowspan="2" style="font-size:9px">Ditagihkan Ke</td>
                            
                            <!-- IDR Denominations -->
                            <?php if ($idrGroupVisible): ?>
                                <td colspan="<?= array_sum(array_slice($columnVisibility['denom'], 0, 8)) ?>" style="font-size:9px">RUPIAH (IDR)</td>
                            <?php endif; ?>
                            
                            <!-- Coin Denominations -->
                            <?php if ($coinGroupVisible): ?>
                                <td colspan="<?= array_sum(array_slice($columnVisibility['denom'], 8, 4)) ?>" style="font-size:9px">KOIN (IDR)</td>
                            <?php endif; ?>
                            
                            <!-- Subtotal -->
                            <td width="*" rowspan="2" style="font-size:9px">Jumlah</td>
                            
                            <!-- Foreign Currencies -->
                            <?php foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                <?php if ($visible): ?>
                                    <td width="*" style="font-size:9px"><?= $currency ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <!-- Calculation Columns -->
                            <td width="*" rowspan="2" style="font-size:9px">EQ.RPH</td>
                            <td width="*" rowspan="2" style="font-size:9px">PREMI CIT 0,0050%</td>
                            <td width="*" rowspan="2" style="font-size:9px">INVOICE</td>
                            
                            <!-- Overlimit Columns - Conditionally shown -->
                            <?php if ($hasOverlimit): ?>
                                <td width="*" rowspan="2" style="font-size:9px">Overlimit Pickup</td>
                                <td width="*" rowspan="2" style="font-size:9px">Fee OL</td>
                                <td width="*" rowspan="2" style="font-size:9px">Total Fee OL</td>
                            <?php endif; ?>
                            
                            <td width="*" rowspan="2" style="font-size:9px">TOTAL INVOICE + OL</td>
                            <td width="*" rowspan="2" style="font-size:9px">TRIP</td>
                        </tr>
                        <tr align="center" bgcolor="#edf4ed" height="20">
                            <!-- IDR Denominations -->
                            <?php foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                    <td width="*" class="denom-header"><?= number_format($denom) ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <!-- Coin Denominations -->
                            <?php foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                    <td width="*" class="denom-header"><?= strtoupper(str_replace('_', ' ', $denom)) ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        
                            <!-- Foreign Currency Headers (already defined in row above) -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Reset the query for the data display
                        mysqli_data_seek($sql, 0);
                        $no = 1;
                        $prev_tgl = '';
                        
                        while ($row = mysqli_fetch_array($sql)) {
                            $ID_HEADER = $row['ID'];
                            $KURS_TANGGAL = $row['KURS_TANGGAL'];
                            $TANGGAL = $row['TANGGAL'];

                            if ($TANGGAL == $prev_tgl) {
                                $tgl = '';
                                $nomer = '';
                            } else {
                                $nomer = $no++;
                                $tgl = tgl_indo($TANGGAL);
                            }
                            $prev_tgl = $TANGGAL;

                            // Initialize row totals
                            $row_totals = [
                                'denom' => [
                                    '100000' => 0, '75000' => 0, '50000' => 0, '20000' => 0,
                                    '10000' => 0, '5000' => 0, '2000' => 0, '1000' => 0,
                                    'coin_1000' => 0, 'coin_500' => 0, 'coin_200' => 0, 'coin_100' => 0
                                ],
                                'foreign' => [
                                    'USD' => 0, 'SGD' => 0, 'EUR' => 0, 'JPY' => 0,
                                    'CHF' => 0, 'CNY' => 0, 'AUD' => 0, 'HKD' => 0,
                                    'SAR' => 0, 'MYR' => 0
                                ],
                                'total_idr' => 0,
                                'total_foreign' => 0,
                                'total_foreign_eq' => 0,
                                'overlimit_pickup' => 0,
                                'fee_ol' => 0,
                                'total_fee_ol' => 0
                            ];

                            // Get IDR denominations and calculate overlimit
                            $q2 = "SELECT DENOM, TOTAL_LEMBAR, TOTAL_NOMINAL 
                                  FROM db_cit.trip_cit_detail
                                  WHERE ID_HEADER = '$ID_HEADER' AND VALUTA_KODE = 'IDR'
                                  ORDER BY DENOM DESC";
                            $sql2 = $koneksi->query($q2);
                            
                            $total_nominal = 0;
                            while ($row2 = mysqli_fetch_array($sql2)) {
                                $denom = $row2['DENOM'];
                                $lembar = $row2['TOTAL_LEMBAR'];
                                $nominal = $row2['TOTAL_NOMINAL'];
                                $total_nominal += $nominal;
                                
                                // Map to our denomination structure
                                switch ($denom) {
                                    case 100000: $key = '100000'; break;
                                    case 75000: $key = '75000'; break;
                                    case 50000: $key = '50000'; break;
                                    case 20000: $key = '20000'; break;
                                    case 10000: $key = '10000'; break;
                                    case 5000: $key = '5000'; break;
                                    case 2000: $key = '2000'; break;
                                    case 1000:
                                        if ($lembar <= 10) {
                                            $key = 'coin_1000';
                                        } else {
                                            $key = '1000';
                                        }
                                        break;
                                    case 500: $key = 'coin_500'; break;
                                    case 200: $key = 'coin_200'; break;
                                    case 100: $key = 'coin_100'; break;
                                    default: $key = null;
                                }
                                
                                if ($key) {
                                    $nominal_value = $denom * $lembar;
                                    $row_totals['denom'][$key] = $nominal_value;
                                    $row_totals['total_idr'] += $nominal_value;
                                    $summary['denom'][$key] += $nominal_value;
                                    $summary['total_idr'] += $nominal_value;
                                }
                            }

                            // Calculate overlimit for this trip
                            $row_totals['overlimit_pickup'] = hitungOL($total_nominal);
                            $row_totals['fee_ol'] = $feeOL;
                            $row_totals['total_fee_ol'] = $row_totals['overlimit_pickup'] * $row_totals['fee_ol'];
                            
                            // Add to summary
                            $summary['ol'] += $row_totals['overlimit_pickup'];
                            $summary['fee_ol'] += $row_totals['total_fee_ol'];

                            // Get foreign currencies
                            $q3 = "SELECT VALUTA_KODE, SUM(DENOM*TOTAL_LEMBAR) as TOTAL, 
                                  SUM(DENOM*TOTAL_LEMBAR*db_cit.getKursLokal(VALUTA_KODE, 
                                  CASE WHEN '$KURS_TANGGAL' > SYSDATE() 
                                  THEN db_cit.getHariKerjaTerdekat('$TANGGAL') 
                                  ELSE db_cit.getHariKerjaTerdekat('$KURS_TANGGAL') END, 'tengah')) as TOTAL_EQ
                                  FROM db_cit.trip_cit_detail
                                  WHERE ID_HEADER = '$ID_HEADER' AND VALUTA_KODE != 'IDR'
                                  GROUP BY VALUTA_KODE";
                            $sql3 = $koneksi->query($q3);
                            
                            while ($row3 = mysqli_fetch_array($sql3)) {
                                $currency = $row3['VALUTA_KODE'];
                                $total = $row3['TOTAL'];
                                $total_eq = $row3['TOTAL_EQ'];
                                
                                if (isset($row_totals['foreign'][$currency])) {
                                    $row_totals['foreign'][$currency] = $total;
                                    $row_totals['total_foreign'] += $total;
                                    $row_totals['total_foreign_eq'] += $total_eq;
                                    
                                    $summary['foreign'][$currency] += $total;
                                    $summary['total_foreign_eq'] += $total_eq;
                                }
                            }

                            // Calculate CIT premium and fees
                            $total_value = $row_totals['total_idr'] + $row_totals['total_foreign_eq'];
                            $premi_cit = ROUND($total_value * ($data_nasabah['PREMI_CIT'] / 100));
                            $trip = 1;
                            $invoice_ol = $row_totals['total_fee_ol'] + ($data_nasabah['FEE_INVOICE'] * $trip);
                            
                            // Add to summary
                            $summary['premi_cit'] += $premi_cit;
                            $summary['trip'] += $trip;
                            $summary['invoice_ol'] += $invoice_ol;
                            ?>
                            
                            <tr>
                                <td align="center"><?= $nomer ?></td>
                                <td align="left">&nbsp;<?= $row['TANGGAL'] ?></td>
                                <td align="left">&nbsp;<?= $row['NOMOR_OR'] ?></td>
                                <td align="left">&nbsp;<?= $row['DARI_NAMA'] ?></td>
                                
                                <!-- IDR Denominations -->
                                <?php foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                    <?php if ($columnVisibility['denom'][$denom]): ?>
                                        <td class="denom-cell"><?= number_format($row_totals['denom'][$denom]) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                
                                <!-- Coins -->
                                <?php foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                    <?php if ($columnVisibility['denom'][$denom]): ?>
                                        <td class="denom-cell"><?= number_format($row_totals['denom'][$denom]) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                
                                <!-- Total IDR -->
                                <td class="denom-cell total-cell"><?= number_format($row_totals['total_idr'], 2) ?></td>
                                
                                <!-- Foreign Currencies -->
                                <?php foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                    <?php if ($visible): ?>
                                        <td class="denom-cell"><?= number_format($row_totals['foreign'][$currency], 2) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                
                                <!-- Calculations -->
                                <td class="denom-cell"><?= number_format($row_totals['total_foreign_eq'], 2) ?></td>
                                <td class="denom-cell"><?= number_format($premi_cit, 2) ?></td>
                                <td class="denom-cell"><?= number_format($data_nasabah['FEE_INVOICE'], 2) ?></td>
                                
                                <!-- Overlimit Columns - Conditionally shown -->
                                <?php if ($hasOverlimit): ?>
                                    <td class="denom-cell"><?= number_format($row_totals['overlimit_pickup']) ?></td>
                                    <td class="denom-cell"><?= number_format($row_totals['fee_ol'], 2) ?></td>
                                    <td class="denom-cell"><?= number_format($row_totals['total_fee_ol'], 2) ?></td>
                                <?php endif; ?>
                                
                                <td class="denom-cell"><?= number_format($invoice_ol, 2) ?></td>
                                <td class="denom-cell">1</td>
                            </tr>
                        <?php } ?>
                        
                        <!-- Summary Row -->
                        <tr bgcolor="#edf4ed">
                            <td colspan="4" align="right"><b>Grand Total</b>&nbsp;</td>
                            
                            <!-- IDR Denominations -->
                            <?php foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                    <td class="denom-cell total-cell"><?= number_format($summary['denom'][$denom]) ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <!-- Coins -->
                            <?php foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                    <td class="denom-cell total-cell"><?= number_format($summary['denom'][$denom]) ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <!-- Total IDR -->
                            <td class="denom-cell total-cell"><?= number_format($summary['total_idr'], 2) ?></td>
                            
                            <!-- Foreign Currencies -->
                            <?php foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                <?php if ($visible): ?>
                                    <td class="denom-cell total-cell"><?= number_format($summary['foreign'][$currency], 2) ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <!-- Calculations -->
                            <td class="denom-cell total-cell"><?= number_format($summary['total_foreign_eq'], 2) ?></td>
                            <td class="denom-cell total-cell"><?= number_format($summary['premi_cit'], 2) ?></td>
                            <td class="denom-cell total-cell"><?= number_format($data_nasabah['FEE_INVOICE'] * $summary['trip'], 2) ?></td>
                            
                            <!-- Overlimit Summary - Conditionally shown -->
                            <?php if ($hasOverlimit): ?>
                                <td class="denom-cell total-cell"><?= number_format($summary['ol']) ?></td>
                                <td class="denom-cell total-cell"><?= number_format($feeOL, 2) ?></td>
                                <td class="denom-cell total-cell"><?= number_format($summary['fee_ol'], 2) ?></td>
                            <?php endif; ?>
                            
                            <td class="denom-cell total-cell"><?= number_format($summary['invoice_ol'], 2) ?></td>
                            <td class="denom-cell total-cell"><?= number_format($summary['trip']) ?></td>
                        </tr>
                    </tbody>
                </table>
                <?php } else { ?>
                    <table width="100%" align="center" border="1" cellspacing="0" cellpadding="0">
                        <tr>
                            <td colspan="28" style="font-size:12px;padding:5px" align="center">
                                Tidak ada data
                            </td>
                        </tr>
                    </table>
                <?php } ?>
            </td>
        </tr>
        
        <!-- Footer with signature remains the same -->
        <tr>
            <td>
                <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr align="center">
                        <td width="35%" style="padding-top:10px; padding-bottom:5px;"></td>
                        <td width="30%" style="padding-top:10px; padding-bottom:5px;">&nbsp;</td>
                        <td width="35%" style="padding-top:10px; padding-bottom:5px;">Jakarta, <?= tgl_indo(date('Y-m-d')) ?></td>
                    </tr>
                    <tr align="center">
                        <td width="35%"></td>
                        <td width="30%">&nbsp;</td>
                        <td>Dibuat Oleh</td>
                    </tr>
                    <tr align="center">
                        <td style="padding-top:50px; padding-bottom:5px;"></td>
                        <td style="padding-top:50px; padding-bottom:5px;">&nbsp;</td>
                        <td style="padding-top:50px; padding-bottom:5px;">
                            <b><?=GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIBUAT_OLEH'")?></b><br>
                            <?=GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIBUAT_OLEH'")?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    
    <script>
        // JavaScript functions remain the same
        function getSelectedText() {
            var select = document.getElementById("p_klien");
            var selectedText = select.options[select.selectedIndex].text;
            document.getElementById("p_klien_text").innerText = selectedText;
        }

        function newWindow(mypage,myname,w,h,features) {
            var winl = (screen.width-w)/2;
            var wint = (screen.height-h)/2;
            if (winl < 0) winl = 0;
            if (wint < 0) wint = 0;
            var settings = 'height=' + h + ',';
            settings += 'width=' + w + ',';
            settings += 'top=' + wint + ',';
            settings += 'left=' + winl + ',';
            settings += features;
            win = window.open(mypage,myname,settings);
            win.window.focus();
        }

        function refresh() {    
            var currentURL = window.location.href;
            document.location.href = currentURL;
        }

        function print_view() {    
            var currentURL = window.location.href;
            var url = new URL(currentURL);
            url.searchParams.set("print", "yes");
            newWindow(url.toString(), "PrintView", "1200", "800", "resizable=1,scrollbars=1,status=0,toolbar=0");
        }

        var isprint = "<?php echo (isset($_REQUEST['print']) ? 'Y' : 'N')?>";
        if(isprint == 'Y'){
            window.onload = function() {
                window.print();  
                window.onafterprint = function() {
                    window.close(); 
                };
            };
        }

        $(".cs").chosen({
            no_results_text: "Data tidak ditemukan",
            width: "20%"
        });

        // Initialize on load
        getSelectedText();
    </script>
</body>
</html>