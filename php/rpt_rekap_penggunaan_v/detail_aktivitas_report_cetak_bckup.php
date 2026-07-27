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

$p_vendor ="";    
if (isset($_REQUEST["p_vendor"]))    
$p_vendor = $_REQUEST["p_vendor"];

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
$p_db = $_REQUEST["p_db"];

$p_tanggal =date('Y-m-d');    
if (isset($_REQUEST["p_tanggal"]))    
$p_tanggal = $_REQUEST["p_tanggal"];



?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail FLM</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script> 
<script language="javascript" src="../script/jquery-2.1.3.min.js"></script>  
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#cabang').select2({width:'50%'});
});
$(document).ready(function() {
    $('#zona').select2({width:'50%'});
});
$(document).ready(function() {
    $('#id_atm').select2({width:'50%'});
});
$(document).ready(function() {
    $('#problem').select2({width:'50%'});
});
</script>
 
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
  <font size="4"><strong>DATA DETAIL FLM TANGGAL <?php echo $p_tanggal?> <?=$p_vendor?></strong></font>
  <br>
  <br>
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
            <td width="4%" align="center">No</td>   
            <td width="*" align=center>VENDOR</td>
            <td width="*" align=center>TERMINAL ID</td>
            <td width="*" align=center>LOCATION</td>
            <td width="*" align=center>FAULT</td>
            <td width="*" align=center>STARTED AT</td>
            <td width="*" align=center>ENDED TIME</td>
            <td width="*" align=center>DURATION (MINUTES)</td>
            <td width="*" align=center>CR</td>
            <td width="*" align=center>FLM</td>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }
	
    $sql="SELECT a.* FROM data_sstob a 
    where a.db_cabang='$p_db' and a.assigned_party='$p_vendor'"; 
    $sql.=" and (a.tanggal_data between '$p_tanggal' and '$p_tanggal') order by asset_id,create_time asc";   
    $result=mysqli_query($koneksi,$sql);   

    // echo $sql;
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
  while ($row = mysqli_fetch_array($result))  {
			   
   ?>   
        <tr height="25">   
            <td align="center"><?php echo  ++$cnt ?></td>   
            <td align="center"><?php echo wordwrap($row[assigned_party],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row[asset_id],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(GetValue("$p_db.data_mesin","max(lokasi)","id_atm='".$row[asset_id]."' and lokasi is not null"),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row[problem],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(date('Y-m-d H:i:s',strtotime($row['create_time'])),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(date('Y-m-d H:i:s',strtotime($row['end_time'])),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row[age],20,"<br>\n")?></td>
            <td align="center"><?php echo GetValue("$p_db.data_pegawai","nama_pegawai","id_pegawai in (select leader_cr_flm from $p_db.data_petugas_cr_flm where tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_group in (select realisasi_petugas from $p_db.data_schedule_daily a
				where a.realisasi_tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_atm = '$row[asset_id]'))");?></td>
            <td>
              <?php 
                $html='<ul>';
                $q="select petugas_flm from $p_db.job_card where tanggal = DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_atm='$row[asset_id]'";
                $sql=$koneksi->query($q);
                while($d=mysqli_fetch_array($sql)){

                  $ptgs=strtoupper(GetValue("$p_db.data_pegawai","ifnull(nama_pegawai,'$d[petugas_flm]')","id_pegawai='$d[petugas_flm]'"));

                  $flm_mon=GetValue("(SELECT petugas FROM laphar_monitoring a,data_problem_cabang b  where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db' and '$ptgs' like concat('%',trim(petugas),'%')) aa","COUNT(aa.petugas)","1=1");
                  
                  // echo "SELECT petugas FROM laphar_monitoring a,data_problem_cabang b  where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db' and trim(petugas) like '%$ptgs'";

                  // if(is_numeric($d[petugas_flm])){
                  //   $html.='<li>'.GetValue("$p_db.data_pegawai","nama_pegawai","id_pegawai='$d[petugas_flm]'").'</li>';                  
                  // }else{
                  //   $html.='<li>'.$d[petugas_flm].'</li>';                  
                  // }

                  if($flm_mon > 0){
                    $clr='';
                    $txt='';
                  }else{
                    $clr='red';
                    $txt='[ Tidak Ada Di Lap. Monitoring ]';
                  }

                  $_SESSION['clr']=$clr;

                  $html.='<li style="color:'.$clr.'">'.$ptgs.' '.$txt.'</li>';   
                }
                $html.='</ul>';

                echo $html;
              ?>
            </td>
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
