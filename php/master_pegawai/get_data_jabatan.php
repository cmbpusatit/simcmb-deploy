<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$f_jabatan = 'All';
if(isset($_REQUEST['f_jabatan']))
    $f_jabatan = $_REQUEST['f_jabatan'];

$noall = 0;
if(isset($_REQUEST['noall']))
    $noall = $_REQUEST['noall'];

$sql    = "SELECT 
a.ID,
a.NAMA
FROM db_cit.master_jabatan a";
$result = $koneksi->query($sql);

if($result)
{

    if($noall == 0)
    {
        $form = '<option value="All" '.StringIsSelected('All', $f_jabatan).'>All</option>';
    }else{
        $form = '<option value="" '.StringIsSelected('All', $f_jabatan).'>Pilih</option>';   
    }

    while($data = mysqli_fetch_assoc($result)){
        $form .= '<option value="'.$data['ID'].'" '.StringIsSelected($data['ID'], $f_jabatan).'>'.$data['NAMA'].'</option>';
    }


    $res ['status'] = true;
    $res ['message'] = 'Berhasil mengambil data!';
    $res ['data'] = $form;
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal mengambil data!';
}

echo json_encode($res);