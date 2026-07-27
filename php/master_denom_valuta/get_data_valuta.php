<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$f_kode_valuta = 'All';
if(isset($_REQUEST['f_kode_valuta']))
    $f_kode_valuta = $_REQUEST['f_kode_valuta'];

$noall = 0;
if(isset($_REQUEST['noall']))
    $noall = $_REQUEST['noall'];

$sql    = "SELECT 
a.KODE
FROM db_cit.master_valuta a";
$result = $koneksi->query($sql);

if($result)
{

    if($noall == 0)
    {
        $form = '<option value="All" '.StringIsSelected('All', $f_kode_valuta).'>All</option>';
    }else{
        $form = '<option value="" '.StringIsSelected('All', $f_kode_valuta).'>Pilih</option>';   
    }

    while($data = mysqli_fetch_assoc($result)){
        $form .= '<option value="'.$data['KODE'].'" '.StringIsSelected($data['KODE'], $f_kode_valuta).'>'.$data['KODE'].'</option>';
    }


    $res ['status'] = true;
    $res ['message'] = 'Berhasil mengambil data!';
    $res ['data'] = $form;
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal mengambil data!';
}

echo json_encode($res);