<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION['login'];  
$s_panggilan = $_SESSION['panggilan'];  
$s_unit = $_SESSION['unit'];    
$sub_unit = $_SESSION['sub_unit']; 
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

$p_tanggal_awal =$p_tanggal;    
if (isset($_REQUEST["p_tanggal_awal"]))    
  $p_tanggal_awal=$_REQUEST["p_tanggal_awal"];

$p_tanggal_akhir =$p_tanggal;    
if (isset($_REQUEST["p_tanggal_akhir"]))    
  $p_tanggal_akhir=$_REQUEST["p_tanggal_akhir"];
  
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
<title>Detail Lap. Harian Monitoring</title>   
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
        <a href="../../../erp_91763574/php/laphar_monitoring/laphar_monitoring_report_cetak_xls_rpt.php?p_db=<?=$p_db?>&tanggal=<?=$p_tanggal_awal?>&tanggal_akhir=<?=$p_tanggal_akhir?>&vendor=<?=$p_vendor?>" target="_blank"><img src="../images/ico/excel.png" border="0"/>Cetak XLS</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Detail Lap. Harian Monitoring Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />  
 <center> 
 <form id="form_mon" method="get">
    <input type="hidden" name="p_db" value="<?=$p_db?>"/>
    <input type="hidden" name="p_vendor" value="<?=$p_vendor?>"/>
    <input type="hidden" name="p_tanggal" value="<?=$p_tanggal?>"/>
   <input type=date name="p_tanggal_awal" value="<?=$p_tanggal_awal?>"/> s/d <input type=date name="p_tanggal_akhir" value="<?=$p_tanggal_akhir?>"/> <input type="submit" name="p_cari" value="C A R I"/>
 </form>
 </center>
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>TANGGAL</th>
            <th>ID ATM</th>
            <th>LOKASI</th>
            <th>VENDOR</th>
            <th>PROBLEM</th>
            <th>PETUGAS MONITORING</th>
            <th>PETUGAS FLM</th>
            <th>KETERANGAN</th>
            <th>STATUS</th>
            <th>CREATED DATE</th>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="SELECT a.*, b.nama problem,
    case 
    when 
    b.nama REGEXP (select GROUP_CONCAT(problem,'|') from $p_db.job_card aa,$p_db.data_pegawai_v bb where aa.petugas_flm = bb.id_pegawai and trim(REPLACE(REPLACE(aa.id_atm, ' ', ''), '\t', ''))=trim(REPLACE(REPLACE(a.id_atm, ' ', ''), '\t', ''))  and tanggal=a.tanggal and REPLACE(REPLACE(bb.nama_pegawai, ' ', ''), '\t', '') like concat('%',REPLACE(REPLACE(a.petugas, ' ', ''), '\t', ''),'%'))  
    or
    upper(REPLACE(REPLACE(a.petugas, ' ', ''), '\t', '')) REGEXP (select GROUP_CONCAT(upper(trim(bb.nama_pegawai)),'|') from $p_db.job_card aa,$p_db.data_pegawai_v bb where aa.petugas_flm = bb.id_pegawai and trim(REPLACE(REPLACE(aa.id_atm, ' ', ''), '\t', ''))=trim(REPLACE(REPLACE(a.id_atm, ' ', ''), '\t', ''))  and tanggal=a.tanggal)
    then 1
    else 0
    end status_jobcard FROM laphar_monitoring a,data_problem_cabang b  where a.kode_problem = b.kode and (tanggal between '$p_tanggal_awal' and '$p_tanggal_akhir') and ($wh) and db_cabang='$p_db' order by vendor,tanggal,id_atm asc";   

    // echo $sql;
    $result=mysqli_query($koneksi,$sql);   
    if ($page==0)   
      $cnt = 0;   
    else   
    $cnt = (int)$page*(int)$varbaris;   
    $sum_jml = 0;
    $sum_jml_ret = 0;
    while ($row = mysqli_fetch_array($result)){

            $total_value=($row['total_value_new']);

	          $sum_jml = $sum_jml+ $row['isi_jumlah'];
	          $sum_jml_ret = $sum_jml_ret+ $total_value;

            $st=$row['status_jobcard'];

            if($st > 0){
              $status='OK';
              $bgcolor='';
            }else{
              $status='Job Card Belum Di Input <br>atau<br> Petugas FLM Tidak Sesuai Job Card';
              $bgcolor='pink';
            }

         ?>   
        <tr height="25" bgcolor=<?=$bgcolor?>>   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo $row['tanggal']?></td>
          <td><?php echo $row['id_atm']?></td>
          <td><?php echo GetValue("$p_db.data_mesin","lokasi","id_atm='$row[id_atm]' and $p_db.get_vendor(id_atm) = '".$p_vendor."'");?></td>
          <td><?php echo $row['vendor']?></td>
          <td><?php echo $row['problem']?></td>
          <td><?php echo $row['petugas_mon']?></td>
          <td><?php echo $row['petugas']?></td>
          <td align="left"><?php echo $row['keterangan']?></td>    
          <td align="left"><?php echo $status?></td>    
          <td><?php echo $row['created_date']?></td>
        </tr>   
        <?php  
        
    } 
        
        CloseDb();
        
        ?>       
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
