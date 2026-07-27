<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit];    
OpenDb();   

$res = "";  
if (isset($_REQUEST["res"]))  
  $res=$_REQUEST["res"];

$q="select id_atm from data_mesin where id_atm='$res'";
$sql=$koneksi->query($q);
$hitung=mysqli_num_rows($sql);

echo $hitung;

?>    