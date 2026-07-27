<?
$isi = '<?   
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "'.$nama_table.'";
$g_nama_applikasi 	= "'.$nama_db.'";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));
';
   
for($ke=1;$ke<=$no;$ke++)
{
$isi .= '
$'.$nama_kolom[$ke].' ="";   
if (isset($_REQUEST["'.$nama_kolom[$ke].'"]))   
  $'.$nama_kolom[$ke].'=$_REQUEST["'.$nama_kolom[$ke].'"];   
'; 
}


$isi.='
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
  $sql = "DELETE FROM '.$nama_table.' WHERE '.$key.' = \'$'.$key.'\'";    
  $result = QueryDb($sql);    
}    
    
$urut = "'.$key.'";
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
<title> '.str_replace("_"," ",strtoupper($nama_table)).' </title>    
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
	<script src="../select/jquery-ui.js"></script>';

for($ke=1;$ke<=$no-5;$ke++)
{
	if ($filter[$ke] == "YA")
	{
$isi.='	<script language="javascript">
	$(function () {
		$("#'.$nama_kolom[$ke].'").chosen({search_contains: true,no_results_text: "Data Tidak Ditemukan",width:"50%"});
	});
	</script> ';
	}
}

$isi.='<script language="javascript">    
    
function panggil(elem)   
{   
  var lain = new Array(\'hr\',\'bln\', \'thn\');   
  for (i=0;i<lain.length;i++) {   
    if (lain[i] == elem) {   
      document.getElementById(elem).style.background=\'#4cff15\';   
    } else {   
      document.getElementById(lain[i]).style.background=\'#FFFFFF\';   
    }   
  }   
}   
    
function refresh(){    
    document.location.href = "'.$nama_table.'_report_view.php?'.$key.'=<?=$'.$key.'?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>";   
}    
    
function hapus('.$key.') {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "'.$nama_table.'_report_view.php?'.$key.'="+'.$key.'+"&op=xm8r389xemx23xb2378e23&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="'.$nama_table.'_report_view.php?'.$key.'=<?=$'.$key.'?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("'.$nama_table.'_add.php?'.$key.'=<?=$'.$key.'?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("'.$nama_table.'_import.php?'.$key.'=<?=$'.$key.'?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view('.$key.') {    
  newWindow("'.$nama_table.'_detil.php?'.$key.'="+'.$key.'+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit('.$key.') {    
  newWindow("'.$nama_table.'_edit.php?'.$key.'="+'.$key.'+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("'.$nama_table.'_report_cetak.php?'.$key.'=<?=$'.$key.'?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("'.$nama_table.'_report_cetak_xls.php?'.$key.'=<?=$'.$key.'?>&page=<?=$page?>&hal=<?=$hal?>&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="'.$nama_table.'_report_view.php?'.$key.'=<?=$'.$key.'?>&page="+hal+"&hal="+hal+"&varbaris=<?=$varbaris?>&urut=<?=$urut?>&urutan=<?=$urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="'.$nama_table.'_report_view.php?'.$key.'=<?=$'.$key.'?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?=$urut?>&urutan=<?=$urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById(\''.$key.'\').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?include("../inc_all_header_new.php")?>
<TR height=5>
	<TD colspan=2><font size=3>'.str_replace("_"," ",strtoupper($nama_table)).'</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?=$total?>"/>        
		';
$isi.='		<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="'.$nama_table.'_report_view.php">   
          <table width="100%">';
for($ke=1;$ke<=$no-5;$ke++)
{
	if ($filter[$ke] == "YA")
	{
$isi.='
			<tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" onchange="this.form.submit()">  
			<option value="" <?=StringIsSelected("", $'.$nama_kolom[$ke].')?>>Pilih</option>  
			<?
			$sql ="select * from '.$table_combo[$ke].' '.$kolom_combo_where[$ke].'";  
			$result = QueryDB($sql);    
			while ($row = mysql_fetch_array($result))    
			{    
			?>    
			<option value="<?=$row['.$kolom_combo_value[$ke].']?>" <?=StringIsSelected($row['.$kolom_combo_value[$ke].'], $'.$nama_kolom[$ke].')?>><?=$row['.$kolom_combo_view[$ke].']?> </option>  
			<?
			}
			?>    
		</select>
        </td>  
     </tr> ';
}		 
} 

$isi.='	 
		  </table>           
		  </form>';

$isi.='            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint(\'Refresh!\', this, event, \'50px\')"/>Refresh</a>    
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint(\'Tambah!\', this, event, \'50px\')" />Tambah</a>    
        <!--
		<a href="JavaScript:cetak(\'<?=$urut?>\',\'<?=$urutan?>\')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint(\'Cetak!\', this, event, \'50px\')" />Cetak</a>    
        <a HREF="'.$nama_table.'_report_cetak_xls.php?urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=<?=$varbaris?>&page=<?=$page?>&total=<?=$total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint(\'Tambah!\', this, event, \'50px\')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    ';

for($ke=1;$ke<=$no-5;$ke++)
{
	if ($extra[$ke] != 'auto_increment')
	{
$isi.='		
		<td onMouseOver="background=\'../style/style/formbg2agreen.gif\'; 
		  height=30;" onMouseOut="background=\'../style/style/formbg2.gif\';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut(\''.$nama_kolom[$ke].'\',\'<?=$urutan?>\')">
		  '.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'<?=change_urut_new(\''.$nama_kolom[$ke].'\',$urut,$urutan)?></td>';
	}
}

$isi.='    
		<td width="*">KETERANGAN</td>
		<td width="70px">ACT</td>
</tr>    
    <?    
    $sql_tot = "SELECT * FROM '.$nama_table.' where 1=1  " ;    
    $sql="SELECT * FROM '.$nama_table.'  where 1=1  ';
	
$isi.='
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
		<td width="20" align="center"><?= $cnt ?></td>';
for($ke=1;$ke<=$no-5;$ke++)
{
	if ($extra[$ke] != 'auto_increment')
	{
		if (strlen($table_combo[$ke]) > 5)	
		{
		$isi.='						
		<td><?=GetValue("'.$table_combo[$ke].'","'.$kolom_combo_view[$ke].'","'.$kolom_combo_value[$ke].'=\'$row['.$nama_kolom[$ke].']\'")?></td>';
		}	
			elseif ($data_type[$ke] == "int")
		{
		$isi.='
		<td align=right><?=number_format($row['.$nama_kolom[$ke].'])?>&nbsp;&nbsp;</td>';
		}
		elseif ($comment[$ke]== "file")
		{	
		$isi.='
		<td><img src="upload/<?=$row['.$nama_kolom[$ke].']?>" height=70 width=70 border="0" /></td>';
		}
		else
		{
		$isi.='
		<td><?=$row['.$nama_kolom[$ke].']?></td>';						
		}

	}
}

$isi.='
	   <td align="left"><?=$row[remark]?></td>    
	   <td align="center">    
	      <a href="JavaScript:view(\'<?=$row['.$key.']?>\')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint(\'Lihat Data !\', this, event, \'80px\')" /></a>    
		  <a href="JavaScript:edit(\'<?=$row['.$key.']?>\')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint(\'Ubah Data !\', this, event, \'80px\')" /></a>    
		  <a href="JavaScript:hapus(\'<?=$row['.$key.']?>\')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint(\'Hapus Data !\', this, event, \'80px\')"/></a>    
	   </td>    
	</tr>    
<?  $cnt++; }    
CloseDb(); ?>      
</table>    
</td>       
</tr>            
	                    
<!--End Content -->	       
<script language=\'JavaScript\'>  
      Tables(\'table\', 1, 0);         
</script>      
    <?  if ($page==0){          
    $disback="style=\'visibility:hidden;\'";          
    $disnext="style=\'visibility:visible;\'";              
    }                             
    if ($page<$total & $page>0){  
    $disback="style=\'visibility:visible;\'";                             
    $disnext="style=\'visibility:visible;\'";                                  
    }  
    if ($page==$total-1 & $page>0){ 
    $disback="style=\'visibility:visible;\'";   
    $disnext="style=\'visibility:hidden;\'";         
    }                                                   
    if ($page==$total-1 & $page==0){                         
    $disback="style=\'visibility:hidden;\'";   
    $disnext="style=\'visibility:hidden;\'";   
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
';
$file = "output/".$nama_table."/".$nama_table."_report_view.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>