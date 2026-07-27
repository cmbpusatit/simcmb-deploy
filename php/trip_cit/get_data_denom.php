<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$p_valuta_kode3 = 0;
if(isset($_REQUEST['p_valuta_kode3']))
    $p_valuta_kode3 = $_REQUEST['p_valuta_kode3'];

$sql    = "WITH denom AS (
	SELECT
    a.DENOM KODE,
	a.DENOM_NAMA NAMA ,
	CONCAT(a.DENOM,'#*#',a.DENOM_NAMA) VAL
	FROM 
	db_cit.master_denom_valuta a 
    WHERE
    KODE_VALUTA = '$p_valuta_kode3'
)
SELECT 
xx.*
FROM
denom xx
ORDER BY
(xx.KODE*1) DESC,
xx.NAMA 
ASC
";
$result = $koneksi->query($sql);

if($result)
{

    $form = '<option value="" selected>Kosongkan</option>';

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