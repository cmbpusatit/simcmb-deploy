<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$p_jenis = 0;
if(isset($_REQUEST['p_jenis']))
    $p_jenis = $_REQUEST['p_jenis'];

$p_kode_vendor = 0;
if(isset($_REQUEST['p_kode_vendor']))
    $p_kode_vendor = $_REQUEST['p_kode_vendor'];

$p_dari = 0;
if(isset($_REQUEST['p_dari']))
    $p_dari = $_REQUEST['p_dari'];

$p_tujuan = 0;
if(isset($_REQUEST['p_tujuan']))
    $p_tujuan = $_REQUEST['p_tujuan'];

$ex_dari = explode('#*#', $p_dari);
$dari = $ex_dari[0].'#*#'.$ex_dari[1];

$ex_tujuan = explode('#*#', $p_tujuan);
$tujuan = $ex_tujuan[0].'#*#'.$ex_tujuan[1];

$sql    = "SELECT * FROM (
	SELECT 
		1 AS URUT,
		a.ID,
		a.ID_JENIS,
		CONCAT('', a.NAMA) AS NAMA,
		CONCAT('HEADER_', a.ID, '#*#', a.ID) AS VAL0,
		CONCAT(
			'HEADER_', a.ID, '#*#', a.ID, '#*#', 
			a.SPK_NO, '#*#', COALESCE(a.SPK_FILE, ''), '#*#', 
			a.NAMA, '#*#', a.LOKASI, '#*#', 
			a.PREMI_CIT, '#*#', a.PREMI_CIS, '#*#', 
			a.FEE_OL, '#*#', a.FEE_INVOICE
		) AS VAL
	FROM db_cit.master_nasabah_header a

	UNION

	SELECT 
		2 AS URUT,
		a.ID,
		a.ID_JENIS,
		CONCAT('..', b.NAMA) AS NAMA,
		CONCAT('DETAIL_', a.ID, '#*#', b.ID) AS VAL0,
		CONCAT(
			'DETAIL_', a.ID, '#*#', b.ID, '#*#', 
			a.SPK_NO, '#*#', COALESCE(a.SPK_FILE, ''), '#*#', 
			b.NAMA, '#*#', b.LOKASI, '#*#', 
			a.PREMI_CIT, '#*#', a.PREMI_CIS, '#*#', 
			a.FEE_OL, '#*#', b.FEE_INVOICE
		) AS VAL
	FROM db_cit.master_nasabah_header a
	JOIN db_cit.master_nasabah_detail b ON a.ID = b.ID_HEADER
) AS combined
WHERE
VAL0 IN ('$dari', '$tujuan')
ORDER BY ID, URUT, NAMA;
";
$result = $koneksi->query($sql);

if($result)
{

    $form = '<option value="" >Pilih</option>';

    while($data = mysqli_fetch_assoc($result)){
        $form .= '<option value="'.$data['VAL'].'">'.$data['NAMA'].'</option>';
    }


    $res ['status'] = true;
    $res ['message'] = 'Berhasil mengambil data!';
    $res ['data'] = $form;
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal mengambil data!';
}

echo json_encode($res);
?>
