<?php
// This file is included by trip_cit_print_all_branches.php
// Variables expected: $p_klien_type, $p_klien_id, $p_tgl_awal, $p_tgl_akhir, $branch_name, $branch_location

$q = "SELECT 
    h.ID AS ID_HEADER, 
    h.TANGGAL, 
    h.NOMOR_OR, 
    h.DARI_NAMA, 
    h.DARI_LOKASI, 
    h.TUJUAN_NAMA, 
    h.TUJUAN_LOKASI, 
    mnh.PREMI_CIT AS NASABAH_PREMI_CIT, 
    h.NASABAH_FEE_OL, 
    h.NASABAH_FEE_INVOICE, 
    h.KETERANGAN, 
    h.KURS_TANGGAL, 
    
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=100000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_100000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=75000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_75000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=50000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_50000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=20000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_20000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=10000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_10000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=5000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_5000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=2000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_2000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=1000 AND d.TOTAL_LEMBAR>10 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_1000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=1000 AND d.TOTAL_LEMBAR<=10 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_1000, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=500 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_500, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=200 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_200, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=100 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_100, 
    SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR, 
    
    SUM(CASE WHEN d.VALUTA_KODE='USD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS USD_TOTAL, 
    SUM(CASE WHEN d.VALUTA_KODE='USD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('USD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS USD_EQ, 
    SUM(CASE WHEN d.VALUTA_KODE='SGD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS SGD_TOTAL, 
    SUM(CASE WHEN d.VALUTA_KODE='SGD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('SGD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS SGD_EQ, 
    SUM(CASE WHEN d.VALUTA_KODE='EUR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS EUR_TOTAL, 
    SUM(CASE WHEN d.VALUTA_KODE='EUR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('EUR', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS EUR_EQ, 
    SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS TOTAL_FOREIGN_EQ, 
    
    (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) AS GRAND_TOTAL, 
    CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) AS OVER_LIMIT_PICKUP, 
    CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0 THEN (h.NASABAH_FEE_OL * CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000)) ELSE 0 END AS TOTAL_FEE_OL, 
    MAX(h.NASABAH_FEE_INVOICE) AS INVOICE, 
    MAX(h.NASABAH_FEE_INVOICE) + CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0 THEN (h.NASABAH_FEE_OL * CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000)) ELSE 0 END AS INVOICE_PLUS_OL, 
    
    ROUND(((SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) * (mnh.PREMI_CIT / 100)), 0) AS PREMI_CIT, 
    ROUND(((SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) * (0 / 100)), 0) AS PREMI_CIS, 
    1 AS TRIP 
FROM db_cit.trip_cit_header h 
LEFT JOIN db_cit.trip_cit_detail d ON h.ID = d.ID_HEADER 
LEFT JOIN db_cit.master_nasabah_detail mnd ON h.NASABAH_ID = mnd.ID
LEFT JOIN db_cit.master_nasabah_header mnh ON mnd.ID_HEADER = mnh.ID
WHERE h.NASABAH_TYPE = '$p_klien_type' 
  AND h.NASABAH_ID = '$p_klien_id' 
  AND h.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir' 
GROUP BY h.ID, h.TANGGAL, h.NOMOR_OR, h.DARI_NAMA, h.DARI_LOKASI, h.TUJUAN_NAMA, h.TUJUAN_LOKASI, mnh.PREMI_CIT, h.NASABAH_FEE_OL, h.NASABAH_FEE_INVOICE, h.KETERANGAN, h.KURS_TANGGAL 
ORDER BY h.TANGGAL ASC, h.NOMOR_OR ASC";

$sql = $koneksi->query($q);
$rows = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $rows[] = $row;
    }
} else {
    echo "<!-- Query Error: " . mysqli_error($koneksi) . " -->";
}
$ctn = count($rows);
$summary = [
    'IDR_100000' => 0, 'IDR_75000' => 0, 'IDR_50000' => 0, 'IDR_20000' => 0, 'IDR_10000' => 0, 
    'IDR_5000' => 0, 'IDR_2000' => 0, 'IDR_1000' => 0, 'COIN_1000' => 0, 'COIN_500' => 0, 
    'COIN_200' => 0, 'COIN_100' => 0, 'TOTAL_IDR' => 0, 'USD_TOTAL' => 0, 'USD_EQ' => 0,
    'SGD_TOTAL' => 0, 'SGD_EQ' => 0, 'EUR_TOTAL' => 0, 'EUR_EQ' => 0,
    'TOTAL_FOREIGN_EQ' => 0, 'GRAND_TOTAL' => 0, 'OVER_LIMIT_PICKUP' => 0, 'TOTAL_FEE_OL' => 0,
    'INVOICE' => 0, 'INVOICE_PLUS_OL' => 0, 'PREMI_CIT' => 0, 'PREMI_CIS' => 0, 'TRIP' => 0
];
$visible_columns = array_fill_keys(array_keys($summary), false);

foreach ($rows as $row) {
    foreach ($row as $key => $value) {
        if (is_numeric($value) && $value > 0) {
            $visible_columns[$key] = true;
        }
    }
    foreach ($summary as $key => $value) {
        if (isset($row[$key])) {
            $summary[$key] += $row[$key];
        }
    }
}
$has_foreign_currency = ($visible_columns['USD_TOTAL'] || $visible_columns['SGD_TOTAL'] || $visible_columns['EUR_TOTAL']);
$hide_invoice_columns = ($summary['INVOICE'] == 0);
$has_overlimit = $summary['OVER_LIMIT_PICKUP'] > 0;
?>

<div>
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
            <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td width="5%" align="left">Klien</td>
                    <td width="2%" align="left">:</td>
                    <td width="80%" align="left"><?= $branch_name ?> <?= $branch_location ?></td>
                </tr>
                <tr>
                    <td align="left">Periode</td>
                    <td align="left">:</td>
                    <td align="left"><?= tgl_indo($p_tgl_awal) ?> S.D <?= tgl_indo($p_tgl_akhir) ?></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <?php if ($ctn > 0) { ?>
            <table width="100%" border="1" cellspacing="0" cellpadding="2">
                <thead>
                    <tr bgcolor="#edf4ed">
                        <th rowspan="2">No.</th>
                        <th rowspan="2">Tanggal</th>
                        <th rowspan="2">Nomor OR</th>
                        <?php 
                        $denom_headers = [
                            'IDR_100000' => '100.000', 'IDR_75000' => '75.000', 'IDR_50000' => '50.000',
                            'IDR_20000' => '20.000', 'IDR_10000' => '10.000', 'IDR_5000' => '5.000',
                            'IDR_2000' => '2.000', 'IDR_1000' => '1.000', 'COIN_1000' => 'COIN 1.000',
                            'COIN_500' => 'COIN 500', 'COIN_200' => 'COIN 200', 'COIN_100' => 'COIN 100'
                        ];
                        foreach ($denom_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) echo "<th>$header</th>";
                        }
                        ?>
                        <th rowspan="2">Jumlah IDR</th>
                        <?php
                        $foreign_headers = ['USD_TOTAL' => 'USD', 'SGD_TOTAL' => 'SGD', 'EUR_TOTAL' => 'EUR'];
                        foreach ($foreign_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) echo "<th rowspan='2'>$header</th>";
                        }
                        if ($has_foreign_currency && !$jasa_simpan_ya) echo "<th rowspan='2'>EQ.RPH</th>";
                        ?>
                        <th rowspan="2">PREMI CIT</th>
                        <?php if ($jasa_simpan_ya) { ?>
                            <th rowspan="2">PREMI CIS</th>
                            <th rowspan="2">HARGA JASA SIMPAN</th>
                        <?php } ?>
                        <?php if ($has_overlimit) { ?>
                            <th rowspan="2">OVER LIMIT</th>
                            <th rowspan="2">TOTAL FEE OL</th>
                        <?php } ?>
                        <?php if (!$hide_invoice_columns) { ?>
                            <th rowspan="2">INVOICE</th>
                            <?php if (!$jasa_simpan_ya) { ?>
                                <th rowspan="2">INVOICE + OL</th>
                            <?php } ?>
                        <?php } ?>
                        <th rowspan="2">TRIP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($rows as $row) {
                    ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td align="center"><?= tgl_indo($row['TANGGAL']) ?></td>
                        <td><?= $row['NOMOR_OR'] ?></td>
                        <?php
                        foreach ($denom_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($row[$col_name], 0, ',', '.') . "</td>";
                            }
                        }
                        ?>
                        <td align="right" class="total-cell"><?= number_format($row['TOTAL_IDR'], 0, ',', '.') ?></td>
                        <?php
                        foreach ($foreign_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($row[$col_name], 2, ',', '.') . "</td>";
                            }
                        }
                        if ($has_foreign_currency && !$jasa_simpan_ya) {
                            echo "<td align='right'>" . number_format($row['TOTAL_FOREIGN_EQ'], 0, ',', '.') . "</td>";
                        }
                        ?>
                        <td align="right"><?= number_format($row['PREMI_CIT'], 0, ',', '.') ?></td>
                        <?php if ($jasa_simpan_ya) { ?>
                            <td align="right"><?= number_format($row['PREMI_CIS'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($harga_jasa_simpan, 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if ($has_overlimit) { ?>
                            <td align="right"><?= number_format($row['OVER_LIMIT_PICKUP'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($row['TOTAL_FEE_OL'], 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if (!$hide_invoice_columns) { ?>
                            <td align="right"><?= number_format($row['INVOICE'], 0, ',', '.') ?></td>
                            <?php if (!$jasa_simpan_ya) { ?>
                                <td align="right"><?= number_format($row['INVOICE_PLUS_OL'], 0, ',', '.') ?></td>
                            <?php } ?>
                        <?php } ?>
                        <td align="center"><?= $row['TRIP'] ?></td>
                    </tr>
                    <?php } ?>
                    
                    <tr class="grand-total-row">
                        <td align="center" colspan="3">GRAND TOTAL</td>
                        <?php
                        foreach ($denom_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($summary[$col_name], 0, ',', '.') . "</td>";
                            }
                        }
                        ?>
                        <td align="right" class="total-cell"><?= number_format($summary['TOTAL_IDR'], 0, ',', '.') ?></td>
                        <?php
                        foreach ($foreign_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($summary[$col_name], 2, ',', '.') . "</td>";
                            }
                        }
                        if ($has_foreign_currency && !$jasa_simpan_ya) {
                            echo "<td align='right'>" . number_format($summary['TOTAL_FOREIGN_EQ'], 0, ',', '.') . "</td>";
                        }
                        ?>
                        <td align="right"><?= number_format($summary['PREMI_CIT'], 0, ',', '.') ?></td>
                        <?php if ($jasa_simpan_ya) { ?>
                            <td align="right"><?= number_format($summary['PREMI_CIS'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($harga_jasa_simpan * $summary['TRIP'], 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if ($has_overlimit) { ?>
                            <td align="right"><?= number_format($summary['OVER_LIMIT_PICKUP'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($summary['TOTAL_FEE_OL'], 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if (!$hide_invoice_columns) { ?>
                            <td align="right"><?= number_format($summary['INVOICE'], 0, ',', '.') ?></td>
                            <?php if (!$jasa_simpan_ya) { ?>
                                <td align="right"><?= number_format($summary['INVOICE_PLUS_OL'], 0, ',', '.') ?></td>
                            <?php } ?>
                        <?php } ?>
                        <td align="center"><?= $summary['TRIP'] ?></td>
                    </tr>
                </tbody>
            </table>
            <?php } else { ?>
            <p align="center">No data found for this branch.</p>
            <?php } ?>
        </td>
    </tr>
    <tr>
        <td>
            <div style="page-break-inside: avoid;">
            <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                <tr align="center">
                    <td width="35%" style="padding-top:10px; padding-bottom:5px;"></td>
                    <td width="30%" style="padding-top:10px; padding-bottom:5px;"></td>
                    <td width="35%" style="padding-top:10px; padding-bottom:5px;"></td>
                </tr>
                <tr align="center">
                    <td width="35%">Dibuat Oleh</td>
                    <td width="30%"></td>
                    <td width="35%">
                        Jakarta, <?= tgl_indo(date('Y-m-d')) ?><br>
                        Diperiksa Oleh
                    </td>
                </tr>
                <tr align="center">
                    <td style="padding-top:100px; padding-bottom:5px;">
                        <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIBUAT_OLEH'") ?></b><br>
                        <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIBUAT_OLEH'") ?>
                    </td>
                    <td style="padding-top:100px; padding-bottom:5px;"></td>
                    <td style="padding-top:100px; padding-bottom:5px;">
                        <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIPERIKSA_OLEH'") ?></b><br>
                        <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIPERIKSA_OLEH'") ?>
                    </td>
                </tr>
            </table>
            </div>
        </td>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
</table>
</div>
