<?   
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "rbc_return_bc";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$tanggal_isi ="";   
if (isset($_REQUEST["tanggal_isi"]))   
  $tanggal_isi=$_REQUEST["tanggal_isi"];   

$tanggal_return ="";   
if (isset($_REQUEST["tanggal_return"]))   
  $tanggal_return=$_REQUEST["tanggal_return"];   

$jumlah_return ="";   
if (isset($_REQUEST["jumlah_return"]))   
  $jumlah_return=$_REQUEST["jumlah_return"];   

$bill_count ="";   
if (isset($_REQUEST["bill_count"]))   
  $bill_count=$_REQUEST["bill_count"];   

$remark ="";   
if (isset($_REQUEST["remark"]))   
  $remark=$_REQUEST["remark"];   

$created_by ="";   
if (isset($_REQUEST["created_by"]))   
  $created_by=$_REQUEST["created_by"];   

$created_date ="";   
if (isset($_REQUEST["created_date"]))   
  $created_date=$_REQUEST["created_date"];   

$updated_by ="";   
if (isset($_REQUEST["updated_by"]))   
  $updated_by=$_REQUEST["updated_by"];   

$updated_date ="";   
if (isset($_REQUEST["updated_date"]))   
  $updated_date=$_REQUEST["updated_date"];   

$varbaris=15;    
if (isset($_REQUEST["varbaris"]))    
  $varbaris = $_REQUEST["varbaris"];    
    
$page=0;    
if (isset($_REQUEST["page"]))    
  $page = $_REQUEST["page"];    
      
$hal=0;    
if (isset($_REQUEST["hal"]))    
  $hal = $_REQUEST["hal"];    
    
$op = "";    
if (isset($_REQUEST["op"]))    
$op = $_REQUEST["op"];    
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM rbc_return_bc WHERE id = '$id'";    
  $result = QueryDb($sql);    
}    
    
$urut = "id";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> RBC RETURN BC </title>    
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<script src="../script/script/SpryValidationSelect.js" type="text/javascript"></script>    
<link href="../script/script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />    
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css"> 
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">    
<link href="calendar.css" rel="stylesheet" type="text/css" />  
<script language="javascript" src="../calendar.js"></script>  
<script language="javascript" src="../script/script/tooltips.js"></script>    
<script language="javascript" src="../script/script/tables.js"></script>    
<script language="javascript" src="../script/script/tools.js"></script>    

	<link rel="stylesheet" href="../select/chosen.css">
	<script language="javascript" src="../select/jquery.js"></script> 
	<script src="../select/chosen.jquery.js"></script> 
	<script src="../select/jquery-ui.js"></script><script language="javascript">    
    
function panggil(elem)   
{   
  var lain = new Array('hr','bln', 'thn');   
  for (i=0;i<lain.length;i++) {   
    if (lain[i] == elem) {   
      document.getElementById(elem).style.background='#4cff15';   
    } else {   
      document.getElementById(lain[i]).style.background='#FFFFFF';   
    }   
  }   
}   
    
function refresh(){    
    document.location.href = "rbc_return_bc_report_view.php?id=<?=$id?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "rbc_return_bc_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="rbc_return_bc_report_view.php?id=<?=$id?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("rbc_return_bc_add.php?id=<?=$id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("rbc_return_bc_import.php?id=<?=$id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("rbc_return_bc_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("rbc_return_bc_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("rbc_return_bc_report_cetak.php?id=<?=$id?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("rbc_return_bc_report_cetak_xls.php?id=<?=$id?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rbc_return_bc_report_view.php?id=<?=$id?>&page="+hal+"&hal="+hal+"&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rbc_return_bc_report_view.php?id=<?=$id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?=$urut?>&urutan=<?=$urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?include("../inc_all_header_new.php")?>
<TR height=5>
	<TD colspan=2><font size=3>RBC RETURN BC</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?=$total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rbc_return_bc_report_view.php">   
          <table width="100%">	 
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>    
        <!--
		<a href="JavaScript:cetak('<?=$urut?>','<?=$urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="rbc_return_bc_report_cetak_xls.php?urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=<?=$varbaris?>&page=<?=$page?>&total=<?=$total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('id_atm','<?=$urutan?>')">
		  ID ATM<?=change_urut_new('id_atm',$urut,$urutan)?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('lokasi','<?=$urutan?>')">
		  LOKASI<?=change_urut_new('lokasi',$urut,$urutan)?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom','<?=$urutan?>')">
		  DENOM<?=change_urut_new('denom',$urut,$urutan)?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tanggal_isi','<?=$urutan?>')">
		  TANGGAL ISI<?=change_urut_new('tanggal_isi',$urut,$urutan)?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tanggal_return','<?=$urutan?>')">
		  TANGGAL RETURN<?=change_urut_new('tanggal_return',$urut,$urutan)?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('jumlah_return','<?=$urutan?>')">
		  JUMLAH RETURN<?=change_urut_new('jumlah_return',$urut,$urutan)?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('bill_count','<?=$urutan?>')">
		  BILL COUNT<?=change_urut_new('bill_count',$urut,$urutan)?></td>    
		<td width="*">KETERANGAN</td>
		<td width="70px">ACT</td>
</tr>    
    <?    
    $sql_tot = "SELECT * FROM rbc_return_bc where 1=1  " ;    
    $sql="SELECT * FROM rbc_return_bc  where 1=1  
       ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";    
        
    $result_tot = QueryDb($sql_tot);    
    $total = ceil(mysql_num_rows($result_tot)/(int)$varbaris);    
    $jumlah = mysql_num_rows($result_tot);    
                
    $akhir = ceil($jumlah/5)*5;    
    $result=QueryDb($sql);    
  ?><input type="hidden" name="total" id="total" value="<?=$total?>"/> <?
  if ($page==0)    
    $cnt = 1;    
  else     
    $cnt = (int)$page*(int)$varbaris+1;    
      
  while ($row = mysql_fetch_array($result)) { ?>    
    <tr height="25">    
		<td width="20" align="center"><?= $cnt ?></td>
		<td><?=$row[id_atm]?></td>
		<td><?=$row[lokasi]?></td>
		<td align=right><?=number_format($row[denom])?>&nbsp;&nbsp;</td>
		<td><?=$row[tanggal_isi]?></td>
		<td><?=$row[tanggal_return]?></td>
		<td align=right><?=number_format($row[jumlah_return])?>&nbsp;&nbsp;</td>
		<td align=right><?=number_format($row[bill_count])?>&nbsp;&nbsp;</td>
	   <td align="left"><?=$row[remark]?></td>    
	   <td align="center">    
	      <a href="JavaScript:view('<?=$row[id]?>')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Lihat Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:edit('<?=$row[id]?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:hapus('<?=$row[id]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
	   </td>    
	</tr>    
<?  $cnt++; }    
CloseDb(); ?>      
</table>    
</td>       
</tr>            
	                    
<!--End Content -->	       
<script language='JavaScript'>  
      Tables('table', 1, 0);         
</script>      
    <?  if ($page==0){          
    $disback="style='visibility:hidden;'";          
    $disnext="style='visibility:visible;'";              
    }                             
    if ($page<$total & $page>0){  
    $disback="style='visibility:visible;'";                             
    $disnext="style='visibility:visible;'";                                  
    }  
    if ($page==$total-1 & $page>0){ 
    $disback="style='visibility:visible;'";   
    $disnext="style='visibility:hidden;'";         
    }                                                   
    if ($page==$total-1 & $page==0){                         
    $disback="style='visibility:hidden;'";   
    $disnext="style='visibility:hidden;'";   
    }         
  ?>        
<tr height=30 > 
    <td colspan=2> 
    <table border="0"width="100%" align="center"cellpadding="0" cellspacing="0">
    <tr>                                                                           
         <td width="30%" align="left">Halaman                                         
        <select name="hal" id="hal" onChange="change_hal()">                             
        <?  for ($m=0; $m<$total; $m++) {?>                                               
             <option value="<?= $m ?>" <?= IntIsSelected($hal,$m) ?>><?= $m+1 ?></option>  
        <? } ?>    
       </select>    
      dari <?=$total?> halaman    
        </td>                        
        <td width="30%" align="right">Jumlah baris per halaman    
        <select name="varbaris" id="varbaris" onChange="change_baris()">    
        <?   for ($m=10; $m <= 10000; $m=$m+5) { ?>                            
          <option value="<?= $m ?>" <?= IntIsSelected($varbaris,$m) ?>><?= $m ?></option>
        <?   } ?>                                                                           
                                                                                               
        </select></td>    
    </tr>                    
    </table>                    
</td></tr>                         
<?include("../inc_all_footer.php")?>     
</TABLE>                                 
</BODY>                                     
</HTML>                                        
