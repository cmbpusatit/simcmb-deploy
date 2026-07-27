<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit]; 
OpenDb();    

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
  $p_db=$_REQUEST["p_db"];

$p_vendor ="";    
if (isset($_REQUEST["p_vendor"]))    
  $p_vendor=$_REQUEST["p_vendor"];

$p_tanggal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal"]))    
  $p_tanggal=$_REQUEST["p_tanggal"];
  
function menit($awal,$timestamp)
{
    $selisih = strtotime($awal) - strtotime($timestamp);
    if(strtotime($timestamp) > strtotime($awal)){
      $timestamp=strtotime('24:00:00')-strtotime($timestamp);
      $awal=strtotime($awal)-strtotime('00:00:01');
      $selisih=$awal+$timestamp;
    }
    $detik = $selisih ;
    $menit = round($selisih / 60 );
    $jam = round($selisih / 3600 );
    $hari = round($selisih / 86400 );
    $minggu = round($selisih / 604800 );
    $bulan = round($selisih / 2419200 );
    $tahun = round($selisih / 29030400 );
    if ($detik <= 60) {
        $waktu = $detik.' detik';
    } else if ($menit <= 60) {
        $waktu = $menit.' menit';
    } else if ($jam <= 24) {
        $waktu = $jam.' jam';
    } else if ($hari <= 7) {
        $waktu = $hari.' hari';
    } else{
      $waktu="";
    }
    return $waktu;
}

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail JOBCARD</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script>   
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Detail JOBCARD Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>NAMA PETUGAS</th>
            <th>LOKASI</th>
            <th>VENDOR</th>
            <th>PROBLEM</th>
            <th>START PROBLEM</th>
            <th>JAM PENGERJAAN</th>
            <th>JAM SELESAI</th>
            <th>DURASI</th>
            <th>FOTO 1</th>
            <th>FOTO 2</th>
            <th>FOTO 3</th>
            <td width="*">SECURITY</td>
            <th>KETERANGAN</th>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="SELECT * FROM $p_db.job_card a  where tanggal='$p_tanggal' and $wh";   
    $result=mysqli_query($koneksi,$sql);   
    if ($page==0)   
      $cnt = 0;   
    else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_jml = 0;
           $sum_jml_ret = 0;
    while ($row = mysqli_fetch_array($result)){

            $total_value=($row[total_value_new]);

	          $sum_jml = $sum_jml+ $row[isi_jumlah];
	          $sum_jml_ret = $sum_jml_ret+ $total_value;
   ?>   
        <tr height="25">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo GetValue("$p_db.data_pegawai","nama_pegawai","id_pegawai='$row[petugas_flm]'")?></td>
          <td><?php echo "Id Mesin : ".$row[id_atm]."</br>Lokasi : ".GetValue("$p_db.data_mesin","lokasi","id_atm='$row[id_atm]'")."</br>";?></td>
          <td><?php echo $row[vendor]?></td>
          <td><?php echo $row[problem]?></td>
          <td><?php echo $row[start_problem]?></td>
          <td><?php echo $row[jam_mulai]?></td>
          <td><?php echo $row[jam_selesai]?></td>
          <?php
          $sel=preg_replace("/[^0-9]/","",$row[jam_selesai])-preg_replace("/[^0-9]/","",$row[start_problem]);
          $sp=$row[start_problem];
          $js=$row[jam_selesai];

          $menit=menit($js,$sp);

          $sel="$menit";
          ?>
          <td><?php echo $sel?></td>
          <td><a target="_blank" href="<?php echo "../../../erp_91763574/upload/foto/".$row[file_upload_foto]?>"><?php echo $row[file_upload_foto]?></a></td>
          <td><a target="_blank" href="<?php echo "../../../erp_91763574/upload/foto/".$row[file_upload_foto_2]?>"><?php echo $row[file_upload_foto_2]?></a></td>
          <td><a target="_blank" href="<?php echo "../../../erp_91763574/upload/foto/".$row[file_upload_foto_3]?>"><?php echo $row[file_upload_foto_3]?></a></td>
          <td align="left"><?php echo $row[security]?></td>    
          <td align="left"><?php echo $row[keterangan]?></td>    
        </tr>   
        <?php  } CloseDb();?>       
  </table>   
  </td>   
</tr>   
<tr>   
       <td colspan=2 ><?php  include("../common/inc_footer.php"); ?></td>     
</tr>  
<!-- END TABLE CENTER -->       
</table>   
</body>   
</html>   
<?php     
CloseDb();   
?>   
