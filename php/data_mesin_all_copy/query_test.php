<?php
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php"); 

$q="select id_proses from data_struk_atm_ej_recon order by id_proses desc";
$sql=$koneksi->query($q);
while($data=mysqli_fetch_array($sql)){
    $id_proses=$data[id_proses];

    $sqle = "call proc_data_struk_atm_ej_recon_note_present('$id_proses')";
    mysqli_query($koneksi,$sqle);
    $result=0;
}

$result=1;

if($result==1){
    echo "selesai";
}else{
    echo "proses...";
}

?>