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

$sql    = "WITH nasabah_header AS (
	SELECT 
	1 URUT,
	a.ID,
	CONCAT('', a.NAMA) NAMA ,
	CONCAT('HEADER_', a.ID,'#*#',a.ID,'#*#',a.NAMA,'#*#',a.LOKASI) VAL
	FROM 
	db_cit.master_nasabah_header a
	WHERE 
	1=1
    AND a.ID_JENIS = '$p_jenis'
),
nasabah_detail AS (
	SELECT
	2 URUT,
	a.ID, 
	CONCAT('..', b.NAMA) NAMA ,
	CONCAT('DETAIL_',a.ID,'#*#',b.ID,'#*#',b.NAMA,'#*#',b.LOKASI) VAL
	FROM 
	db_cit.master_nasabah_header a
	JOIN db_cit.master_nasabah_detail b ON a.ID = b.ID_HEADER
	WHERE 
	1=1
    AND a.ID_JENIS = '$p_jenis'
)
SELECT 
xx.*
FROM
nasabah_header xx
UNION
SELECT 
xx.*
FROM
nasabah_detail xx
ORDER BY 
ID,
URUT,
NAMA
";
$result = $koneksi->query($sql);

if($result)
{

    $form = '<option value="" '.StringIsSelected('', $f_kode_vendor).'>Pilih</option>';

    while($data = mysqli_fetch_assoc($result)){
        $form .= '<option value="'.$data['VAL'].'" '.StringIsSelected($data['VAL'], $f_kode_vendor).'>'.$data['NAMA'].'</option>';
    }


    $res ['status'] = true;
    $res ['message'] = 'Berhasil mengambil data!';
    $res ['data'] = $form;
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal mengambil data!';
}

echo json_encode($res);