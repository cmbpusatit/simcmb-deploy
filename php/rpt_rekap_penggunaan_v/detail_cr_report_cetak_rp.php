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

$p_tanggal_akhir =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_akhir"]))    
  $p_tanggal_akhir=$_REQUEST["p_tanggal_akhir"];   

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail CR</title>   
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
  <font size="4"><strong>Detail CR Realisasi Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>GROUP</th>
            <th>ID MESIN</th>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="SELECT a.* FROM $p_db.data_petugas_cr_flm a  where tanggal='$p_tanggal' and id_group in (select realisasi_petugas from $p_db.data_schedule_daily a where realisasi_tanggal='$p_tanggal' and $wh)";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_jml = 0;
  while ($row2 = mysqli_fetch_array($result)){
	          //  $sum_jml = $sum_jml+ $row[jumlah];
   ?>   
        <tr height="25">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td>
            <?php 
                $jumlah_admin = GetValue("$p_db.data_schedule_daily_petugas_v","count(1)","realisasi_petugas='$row2[id_group]' and length(kartu_admin) > 0");
            ?>
            LEADER CR/FLM : <?php echo GetValue("$p_db.data_pegawai","nama_pegawai","id_pegawai='$row2[leader_cr_flm]'"); ?>
            <hr>PENGAWAL: <?php echo $row2[polisi]?>
            <hr>DRIVER: <?php echo GetValue("$p_db.data_pegawai","nama_pegawai","id_pegawai='$row2[driver]'"); ?>
            <hr>KENDARAAN : <?php echo GetValue("$p_db.data_kendaraan_v","jenis_kendaraan","id_kendaraan='$row2[jenis_kendaraan]'"); ?>
            <hr>Start : Jam <?php echo $row2[start]?>
            <hr>Finish : Jam <?php echo $row2[finish]?>
            <hr>Jumlah Kunci Admin : <?php echo $jumlah_admin?>
            <hr>Keterangan: <?php echo $row2[remark]?>
            <hr>
            <a href="../../../erp_91763574/php/data_petugas_cr_flm/data_petugas_cr_flm_report_cetak_xls_surat_jalan3_pusat.php?p_db=<?=$p_db?>&id_group=<?php echo $row2[id_group]?>"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak Surat Jalan !', this, event, '80px')"/>Cetak Lampiran CR</a>	
          </td>
          <td>
            <?php 
              $no2=1;
              $sql2="select a.id, a.id_atm, b.lokasi, a.kartu_admin,a.denom from $p_db.data_schedule_daily a
                left join $p_db.data_mesin b on (a.id_atm=b.id_atm and a.denom=b.denom)
                where (a.realisasi_tanggal between '$p_tanggal' and '$p_tanggal_akhir') and realisasi_petugas = '$row2[id_group]' and $wh group by a.id_atm";
              $rs2 = mysqli_query($koneksi,$sql2);
              while ($row3 = mysqli_fetch_array($rs2))
              {
                // echo "select kartu_admin from $p_db.data_mesin where id_atm='".$row3['id_atm']."' and denom='".$row3['denom']."'";
                echo $no2++.". ".$row3[id_atm]."-".$row3[lokasi];
                ?>
                &nbsp;
                ==> <?php echo GetValue("$p_db.data_mesin","kartu_admin","id_atm='$row3[id_atm]' and denom='$row3[denom]'")?>
                <?php  
                echo "<br>";
                
              }
              
              $sum_jml=$sum_jml+($no2-1);
              ?>
          </td>
        </tr>   
        <?php  } CloseDb();?>     
        <tr height="25">   
          <td align="center" colspan=2><b>T O T A L</b></td>   
          <td align=center><?php echo number_format($sum_jml); ?>&nbsp;&nbsp;</td> 
        </tr>    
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
