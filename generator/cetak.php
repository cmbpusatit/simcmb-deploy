<?
$isi = '<?  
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
';

 
$isi .='$tgl_awal =date("Y-m")."-01";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
';
 
$isi.='$urut = "progress_id";      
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
        <a href="sb_donasi_progress_excel.php?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> -->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?include("../common/inc_header.php")?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>'.str_replace("_"," ",strtoupper($nama_table)).'</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?=$tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?=$tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
';
for($ke=1;$ke<=$no-5;$ke++)
{
$isi.='            <th>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</th>
';
}
			
$isi.='            <th>Keterangan</th>
     </tr>   
<?      
  OpenDb();   
    $sql="SELECT * FROM '.$nama_table.' ";   
    $result=QueryDb($sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
';
for($ke=1;$ke<=$no-5;$ke++)
{
if ($data_type[$ke]=="int")	
{
$isi.='           $sum_'.$nama_kolom[$ke].' = 0;
';
}
}

$isi.='  while ($row = mysql_fetch_array($result))  {
	';
	
for($ke=1;$ke<=$no-5;$ke++)
{
if ($data_type[$ke]=="int")	
{
$isi.='           $sum_'.$nama_kolom[$ke].' = $sum_'.$nama_kolom[$ke].'+ $row['.$nama_kolom[$ke].'];
';
}
}

$isi.='   ?>   
        <tr height="25">   
           <td align="center"><?= ++$cnt ?></td>   
';		   
for($ke=1;$ke<=$no-5;$ke++)
{
if (strlen($table_combo[$ke]) > 5)	
{
$isi.='						<td><?=GetValue("'.$table_combo[$ke].'","'.$kolom_combo_view[$ke].'","'.$kolom_combo_value[$ke].'=\'$row['.$nama_kolom[$ke].']\'")?></td>
';
}	
	elseif ($data_type[$ke] == "int")
{
$isi.='						<td align=right><?=number_format($row['.$nama_kolom[$ke].'])?>&nbsp;&nbsp;</td>
';
}
elseif ($comment[$ke]== "file")
{	
$isi.='            			<th><img src="../../upload/<?=$row['.$nama_kolom[$ke].']?>" height=70 width=70 border="0" /></th>
';
}
else
{
$isi.='                        <td><?=$row['.$nama_kolom[$ke].']?></td>
';						
}
}
		   
$isi.='           <td align="left"><?= $row[\'remark\'] ?></td>   
      <!--  <td align="left"><a href="#" onclick="view(\'<?=$row[supplier]?>\')"><font color=blue><?=$row[tgl_bukti]?></font></a></td>  --> 
        </tr>   
        <?} CloseDb();?>       
        <tr bgcolor=gray height="25">   
           <td align="center"></td>   
		   ';
		   
for($ke=1;$ke<=$no-5;$ke++)
{
if ($data_type[$ke] == "int")
{
$isi.='						<td align=right><?=number_format($sum_'.$nama_kolom[$ke].')?>&nbsp;&nbsp;</td>
';
}
else
{
$isi.='                        <td></td>
';						
}
}
$isi.='           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   
  </table>   
  </td>   
</tr>   
<tr>   
       <td colspan=2 ><?include("../common/inc_footer.php")?></td>     
</tr>  
<!-- END TABLE CENTER -->       
</table>   
</body>   
</html>   
<?   
CloseDb();   
?>   
';
$file = "output/".$nama_table."/".$nama_table."_report_cetak.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>