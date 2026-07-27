<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");


function hitungOL($r18)
{
    if ($r18 < 1) {
        return 0;
    } elseif ($r18 <= 15000000000) {
        return 0;
    } else {
        return ceil(($r18 - 15000000000) / 500000000);
    }
}

$res = [];

$username = $_SESSION['login'];
$now = date('Y-m-d H:i:s');

$p_id = '';
if(isset($_REQUEST['p_id']))
    $p_id = $_REQUEST['p_id'];

$p_periode = date('Y-m');
if(isset($_REQUEST['p_periode']))
    $p_periode = $_REQUEST['p_periode'];

$p_tgl_surat = date('Y-m-d');
if(isset($_REQUEST['p_tgl_surat']))
    $p_tgl_surat = $_REQUEST['p_tgl_surat'];

$p_nomor_surat = '';
if(isset($_REQUEST['p_nomor_surat']))
    $p_nomor_surat = $_REQUEST['p_nomor_surat'];

$p_nomor_surat_2 = '';
if(isset($_REQUEST['p_nomor_surat_2']))
    $p_nomor_surat_2 = $_REQUEST['p_nomor_surat_2'];

$no_surat = $p_nomor_surat.''.$p_nomor_surat_2;

$p_surat_kepada = '';
if(isset($_REQUEST['p_surat_kepada']))
    $p_surat_kepada = $_REQUEST['p_surat_kepada'];

$p_up_nama = '';
if(isset($_REQUEST['p_up_nama']))
    $p_up_nama = $_REQUEST['p_up_nama'];

$p_act = 'cetak';

//antisipasi duplikat
$koneksi->query("DELETE FROM db_cit.tagihan_cit_bulan_hdr WHERE ID_HEADER = '$p_id' AND PERIODE = '$p_periode'");

$sql    = "INSERT INTO db_cit.tagihan_cit_bulan_hdr (
    ID_HEADER,
    NAMA,
    LOKASI,
    NO_SPK,
    TGL_SPK,
    PERIODE,
    PERIODE_NAMA,
    TRIP,
    NO_SURAT,
    TGL_SURAT,
    UP_NAMA,
    SURAT_KEPADA,
    CREATED_BY,
    CREATED_AT
)
SELECT
    a.ID_HEADER,
    a.NAMA,
    a.LOKASI,
    a.NO_SPK,
    a.TGL_SPK,
    a.PERIODE,
    a.PERIODE_NAMA,
    a.TRIP,
    '$no_surat' AS NO_SURAT,
    '$p_tgl_surat' AS TGL_SURAT,
    '$p_up_nama' AS UP_NAMA,
    '$p_surat_kepada' AS SURAT_KEPADA,
    '$username' AS CREATED_BY,
    '$now' AS CREATED_AT
FROM db_cit.tagihan_cit_bulan_v a
WHERE a.ID_HEADER = '$p_id' 
AND a.PERIODE = '$p_periode'";

$result = $koneksi->query($sql);

if($result)
{

    $ID_HDR = $koneksi->insert_id;

    $sql2 = "SELECT 
    a.ID,
    a.KODE_VENDOR ,
    a.TANGGAL,
    a.NOMOR_OR,
    a.NASABAH_NAMA,
    a.TUJUAN_NAMA,
    a.PETUGAS_NAMA ,
    a.PENGAWAL_NAMA ,
    a.DRIVER_NAMA ,
    a.KENDARAAN_NAMA ,
    a.KENDARAAN_NOPOL ,
    a.NASABAH_PREMI_CIT,
    a.NASABAH_PREMI_CIS,
    a.NASABAH_FEE_OL ,
    a.NASABAH_FEE_INVOICE,
    a.KURS_TANGGAL,
    a.KETERANGAN 
    FROM 
    db_cit.tagihan_cit_bulan_dtl_v a
    WHERE 
    1=1 
    AND a.ID_HEADER = '$p_id'
    AND DATE_FORMAT(a.TANGGAL, '%Y-%m') = '$p_periode'";

    $result2 = $koneksi->query($sql2);

    $ok_dtl = 0;
    $SUM_PICKUP_RUPIAH = 0;
    $SUM_PICKUP_VALAS = 0;
    $SUM_TOTAL_PICKUP = 0;
    $SUM_TOTAL_TAGIHAN = 0;
    while ($row = $result2->fetch_assoc()) {

        $ID = $row['ID'];
        $KODE_VENDOR = $row['KODE_VENDOR'];
        $TANGGAL = $row['TANGGAL'];
        $NOMOR_OR = $row['NOMOR_OR'];
        $NASABAH_NAMA = $row['NASABAH_NAMA'];
        $TUJUAN_NAMA = $row['TUJUAN_NAMA'];
        $PETUGAS_NAMA = $row['PETUGAS_NAMA'];
        $PENGAWAL_NAMA = $row['PENGAWAL_NAMA'];
        $DRIVER_NAMA = $row['DRIVER_NAMA'];
        $KENDARAAN_NAMA = $row['KENDARAAN_NAMA'];
        $KENDARAAN_NOPOL = $row['KENDARAAN_NOPOL'];
        $NASABAH_PREMI_CIT = $row['NASABAH_PREMI_CIT'];
        $NASABAH_PREMI_CIS = $row['NASABAH_PREMI_CIS'];
        $NASABAH_FEE_OL = $row['NASABAH_FEE_OL'];
        $NASABAH_FEE_INVOICE = $row['NASABAH_FEE_INVOICE'];
        $KURS_TANGGAL = $row['KURS_TANGGAL'];
        $KETERANGAN = $row['KETERANGAN'];

        $PICKUP_RUPIAH = GetValue("db_cit.trip_cit_detail", "SUM(TOTAL_NOMINAL)", "ID_HEADER = '$ID' AND VALUTA_KODE = 'IDR'");

        $qValas = "SELECT
        a.VALUTA_KODE,
        a.DENOM,
        a.TOTAL_LEMBAR
        FROM
        db_cit.trip_cit_detail a
        WHERE
        ID_HEADER = '$ID' 
        AND VALUTA_KODE <> 'IDR'";
        $sqlValas = $koneksi->query($qValas);

        $tanggal_kurs_fix = getHariKerjaTerdekat($KURS_TANGGAL);

        $PICKUP_VALAS = 0;
        $KURS_TENGAH_V = 0;
        while($rowValas = $sqlValas->fetch_array()){

            $kurs = getKursLokal($rowValas['VALUTA_KODE'], $tanggal_kurs_fix);

            if (!$kurs || !isset($kurs['tengah'])) {
                $kurs_tengah = 0;
            }
            else
            {
                $kurs_tengah = $kurs['tengah'];
            }

            $KURS_TENGAH_V = floatval(str_replace(",", "", $kurs_tengah));

            $nominal = (($rowValas['DENOM']*$rowValas['TOTAL_LEMBAR'])*$KURS_TENGAH_V);

            $PICKUP_VALAS = $PICKUP_VALAS+$nominal;
        }

        $TOTAL_PICKUP = ($PICKUP_RUPIAH+$PICKUP_VALAS);
        $TOTAL_PREMI_CIT = (($row['NASABAH_PREMI_CIT']/100)*$TOTAL_PICKUP);
        $TOTAL_PREMI_CIS = ((($row['NASABAH_PREMI_CIS']/100)*$TOTAL_PICKUP)/365);
        $OL = hitungOL($TOTAL_PICKUP);
        $TOTAL_OL = ($OL*$NASABAH_FEE_OL);
        $TOTAL_INVOICE = ($TOTAL_OL+($NASABAH_FEE_INVOICE*1));

        //summary
        $SUM_PICKUP_RUPIAH = $SUM_PICKUP_RUPIAH+$PICKUP_RUPIAH;
        $SUM_PICKUP_VALAS = $SUM_PICKUP_VALAS+$PICKUP_VALAS;
        $SUM_TOTAL_PICKUP = $SUM_TOTAL_PICKUP+$TOTAL_PICKUP;
        $SUM_TOTAL_TAGIHAN = $SUM_TOTAL_TAGIHAN+$TOTAL_INVOICE;
        
        $PICKUP_RUPIAH = is_numeric($PICKUP_RUPIAH) ? floatval($PICKUP_RUPIAH) : 0;

        $ins_dtl = $koneksi->query("INSERT
        INTO
        db_cit.tagihan_cit_bulan_dtl
        SET
        ID = '$ID',
        KODE_VENDOR = '$KODE_VENDOR',
        TANGGAL = '$TANGGAL',
        NOMOR_OR = '$NOMOR_OR',
        NASABAH_NAMA = '$NASABAH_NAMA',
        TUJUAN_NAMA = '$TUJUAN_NAMA',
        PETUGAS_NAMA = '$PETUGAS_NAMA',
        PENGAWAL_NAMA = '$PENGAWAL_NAMA',
        DRIVER_NAMA = '$DRIVER_NAMA',
        KENDARAAN_NAMA = '$KENDARAAN_NAMA',
        KENDARAAN_NOPOL = '$KENDARAAN_NOPOL',
        NASABAH_PREMI_CIT = '$NASABAH_PREMI_CIT',
        NASABAH_PREMI_CIS = '$NASABAH_PREMI_CIS',
        NASABAH_FEE_OL = '$NASABAH_FEE_OL',
        NASABAH_FEE_INVOICE = '$NASABAH_FEE_INVOICE',
        TOTAL_PREMI_CIT = '$TOTAL_PREMI_CIT',
        TOTAL_PREMI_CIS = '$TOTAL_PREMI_CIS',
        TOTAL_OL = '$TOTAL_OL',
        TOTAL_INVOICE = '$TOTAL_INVOICE',
        PICKUP_RUPIAH = '$PICKUP_RUPIAH',
        PICKUP_VALAS = '$PICKUP_VALAS',
        TOTAL_PICKUP = '$TOTAL_PICKUP',
        KURS_TANGGAL = '$KURS_TANGGAL',
        KURS_TENGAH = '$KURS_TENGAH_V',
        KETERANGAN = '$KETERANGAN',
        ID_HDR = '$ID_HDR'
        ");

        if($ins_dtl)
        {
            $ok_dtl +=1;
        }

        error_log("Gagal insert ID: $ID - " . $koneksi->error . "\n", 3, "/tmp/error_tagihan.log");


    }

    if($ok_dtl > 0)
    {
        $up_hdr = $koneksi->query("UPDATE
        db_cit.tagihan_cit_bulan_hdr
        SET
        PICKUP_RUPIAH = '$SUM_PICKUP_RUPIAH',
        PICKUP_VALAS = '$SUM_PICKUP_VALAS',
        TOTAL_PICKUP = '$SUM_TOTAL_PICKUP',
        TOTAL_TAGIHAN = '$SUM_TOTAL_TAGIHAN'
        WHERE
        ID = '$ID_HDR'");
    }

    $res ['status'] = true;
    $res ['message'] = 'Berhasil '.$p_act.' data!';
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal '.$p_act.' data!';
}

echo json_encode($res);