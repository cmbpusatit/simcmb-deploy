<?php
require_once("include/sessionchecker.php");  
require_once("include/sessioninfo.php");  
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");  
$s_user = $_SESSION['login'];  
$s_nama = $_SESSION['nama'];  
$s_role = $_SESSION['role_id'];    

$G_NAME = $_SESSION['G_NAME'];    
$G_COPYRIGHT = $_SESSION['G_COPYRIGHT'];    

OpenDb();
$nama_role = GetValue("adm_role","nama_role","role_id='$s_role'");
?>
<center>
<br><br><br><br>
<font size=6>Selamat Datang <?=$s_user?> <br><?=$nama_role?> <br><br>SISTEM INFORMASI MANAJEMEN<br><?=$G_COPYRIGHT?></font>
</center>