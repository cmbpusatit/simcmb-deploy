<?php

require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require_once("../../classes/tc_calendar.php");  

$val=$_REQUEST['val'];
$val_2=implode(",",$val);
$db=$_REQUEST['db'];

$html='<select required="" name="petugas_1" id="petugas_1" tabindex="13" onKeyPress="return focusNext(\'petugas_1\',\'petugas_1\',event)" onFocus="showhint(\'Anda Harus Memilih Penanggung Jawab !\', this, event, \'100px\');panggil(\'petugas_1\')">
<option value="">--Pilih--</option>';  

$q="select id_pegawai,nama_pegawai,jabatan from $db.data_pegawai_v where (jabatan is not null or jabatan != 'none') and id_pegawai in ($val_2) order by nama_pegawai asc"; 
$sql=$koneksi->query($q);   
while ($row=mysqli_fetch_array($sql)){   
    $html.='<option value="'.$row[id_pegawai].'" >'.$row[nama_pegawai].' - '.$row['jabatan'].'</option>';   
} 

$html.='</select>';

echo $html;