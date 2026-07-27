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
  <font size="4"><strong>DATA STRUK ATM</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?php echo $tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?php echo $tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>ID</th>
            <th>TANGGAL</th>
            <th>TYPE FILE</th>
            <th>NAMA FILE</th>
            <th>TXT</th>
            <th>TXT2</th>
            <th>TXT3</th>
            <th>TXT4</th>
            <th>TXT5</th>
            <th>TXT6</th>
            <th>TXT7</th>
            <th>TXT8</th>
            <th>TXT9</th>
            <th>TXT10</th>
            <th>TXT11</th>
            <th>TXT12</th>
            <th>Keterangan</th>
     </tr>   
<?php        
  OpenDb();   
    $sql="SELECT * FROM data_struk_atm ";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_id = 0;
  while ($row = mysqli_fetch_array($result))  {
	           $sum_id = $sum_id+ $row[id];
   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
						<td align=right><?php echo number_format($row[id]); ?>&nbsp;&nbsp;</td>
                        <td><?php echo $row[tanggal]?></td>
                        <td><?php echo $row[type_file]?></td>
                        <td><?php echo $row[nama_file]?></td>
                        <td><?php echo $row[txt]?></td>
                        <td><?php echo $row[txt2]?></td>
                        <td><?php echo $row[txt3]?></td>
                        <td><?php echo $row[txt4]?></td>
                        <td><?php echo $row[txt5]?></td>
                        <td><?php echo $row[txt6]?></td>
                        <td><?php echo $row[txt7]?></td>
                        <td><?php echo $row[txt8]?></td>
                        <td><?php echo $row[txt9]?></td>
                        <td><?php echo $row[txt10]?></td>
                        <td><?php echo $row[txt11]?></td>
                        <td><?php echo $row[txt12]?></td>
           <td align="left"><?php echo  $row['remark'] ?></td>   
      <!--  <td align="left"><a href="#" onclick="view('<?php echo $row[supplier]?>')"><font color=blue><?php echo $row[tgl_bukti]?></font></a></td>  --> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr bgcolor=gray height="25">   
           <td align="center"></td>   
		   						<td align=right><?php echo number_format($sum_id); ?>&nbsp;&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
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
