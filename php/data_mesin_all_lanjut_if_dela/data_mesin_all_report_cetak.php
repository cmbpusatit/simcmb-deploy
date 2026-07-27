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
$tgl_awal =date("Y-m")."-01";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
$urut = "progress_id";      
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Preview SB_DONASI_PROGRESS</title>   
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
 
<script language="javascript"> 
function report(){   
  var  tgl_awal = document.getElementById("tgl_awal").value;    
  var  tgl_akhir = document.getElementById("tgl_akhir").value;     
  document.location.href="sb_donasi_progress_cetak.php?tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir;
}    
</script> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="sb_donasi_progress_excel.php?tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> -->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA MESIN ALL</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?php echo $tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?php echo $tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>CABANG</th>
            <th>ID</th>
            <th>ID ATM</th>
            <th>DENOM</th>
            <th>LOKASI</th>
            <th>LIMIT AMOUNT</th>
            <th>RV CASSETTE 1</th>
            <th>RV CASSETTE 2</th>
            <th>RV CASSETTE 3</th>
            <th>RV CASSETTE 4</th>
            <th>KUNCI ATM</th>
            <th>KARTU ADMIN</th>
            <th>Keterangan</th>
     </tr>   
<?php        
  OpenDb();   
    $sql="SELECT * FROM data_mesin_all ";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_id = 0;
           $sum_denom = 0;
           $sum_limit_amount = 0;
           $sum_rv_cassette_1 = 0;
           $sum_rv_cassette_2 = 0;
           $sum_rv_cassette_3 = 0;
           $sum_rv_cassette_4 = 0;
  while ($row = mysqli_fetch_array($result))  {
	           $sum_id = $sum_id+ $row[id];
           $sum_denom = $sum_denom+ $row[denom];
           $sum_limit_amount = $sum_limit_amount+ $row[limit_amount];
           $sum_rv_cassette_1 = $sum_rv_cassette_1+ $row[rv_cassette_1];
           $sum_rv_cassette_2 = $sum_rv_cassette_2+ $row[rv_cassette_2];
           $sum_rv_cassette_3 = $sum_rv_cassette_3+ $row[rv_cassette_3];
           $sum_rv_cassette_4 = $sum_rv_cassette_4+ $row[rv_cassette_4];
   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
						<td><?php echo GetValue("data_cabang","nama_cabang","db='$row[cabang]'"); ?></td>
						<td align=right><?php echo number_format($row[id]); ?>&nbsp;&nbsp;</td>
                        <td><?php echo $row[id_atm]?></td>
						<td align=right><?php echo number_format($row[denom]); ?>&nbsp;&nbsp;</td>
                        <td><?php echo $row[lokasi]?></td>
						<td align=right><?php echo number_format($row[limit_amount]); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row[rv_cassette_1]); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row[rv_cassette_2]); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row[rv_cassette_3]); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row[rv_cassette_4]); ?>&nbsp;&nbsp;</td>
                        <td><?php echo $row[kunci_atm]?></td>
                        <td><?php echo $row[kartu_admin]?></td>
           <td align="left"><?php echo  $row['remark'] ?></td>   
      <!--  <td align="left"><a href="#" onclick="view('<?php echo $row[supplier]?>')"><font color=blue><?php echo $row[tgl_bukti]?></font></a></td>  --> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr bgcolor=gray height="25">   
           <td align="center"></td>   
		                           <td></td>
						<td align=right><?php echo number_format($sum_id); ?>&nbsp;&nbsp;</td>
                        <td></td>
						<td align=right><?php echo number_format($sum_denom); ?>&nbsp;&nbsp;</td>
                        <td></td>
						<td align=right><?php echo number_format($sum_limit_amount); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_rv_cassette_1); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_rv_cassette_2); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_rv_cassette_3); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_rv_cassette_4); ?>&nbsp;&nbsp;</td>
                        <td></td>
                        <td></td>
           <td align="right">&nbsp;&nbsp;</td>   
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
