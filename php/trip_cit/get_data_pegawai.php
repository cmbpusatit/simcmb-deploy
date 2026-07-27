<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$p_kode_vendor = 0;
if(isset($_REQUEST['p_kode_vendor']))
    $p_kode_vendor = $_REQUEST['p_kode_vendor'];

$sql    = "WITH pegawai AS (
	SELECT 
	CONCAT(a.NAMA, ' - ', a.NIP) NAMA ,
	CONCAT(a.ID,'#*#',a.NIP,'#*#',a.NAMA) VAL
	FROM 
	db_cit.master_pegawai a
	WHERE 
	1=1
    AND a.KODE_VENDOR = '$p_kode_vendor' 
	ORDER BY 
	a.NAMA
)
SELECT 
xx.*
FROM
pegawai xx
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