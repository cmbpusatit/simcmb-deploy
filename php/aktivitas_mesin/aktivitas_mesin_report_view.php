<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "aktivitas_mesin";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$tanggal=date('Y-m-d');
if(isset($_REQUEST['tanggal']))
  $tanggal=$_REQUEST['tanggal'];

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$id_mesin ="";   
if (isset($_REQUEST["id_mesin"]))   
  $id_mesin=$_REQUEST["id_mesin"];   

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
  $sql = "DELETE FROM aktivitas_mesin WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "tanggal_jam";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "ASC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    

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
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> AKTIVITAS MESIN </title>    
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
    document.location.href = "aktivitas_mesin_report_view.php?id_mesin=<?php echo $id_mesin?>&tanggal=<?php echo $tanggal?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "aktivitas_mesin_report_view.php?id_mesin=<?php echo $id_mesin?>&id="+id+"&op=xm8r389xemx23xb2378e23&tanggal=<?php echo $tanggal?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="aktivitas_mesin_report_view.php?id_mesin=<?php echo $id_mesin?>&tanggal=<?php echo $tanggal?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("aktivitas_mesin_add.php?id_mesin=<?php echo $id_mesin?>&tanggal=<?php echo $tanggal?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("aktivitas_mesin_import.php?id_mesin=<?php echo $id_mesin?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("aktivitas_mesin_detil.php?id_mesin=<?php echo $id_mesin?>&id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("aktivitas_mesin_edit.php?id_mesin=<?php echo $id_mesin?>&id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("aktivitas_mesin_report_cetak.php?id_mesin=<?php echo $id_mesin?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("aktivitas_mesin_report_cetak_xls.php?id_mesin=<?php echo $id_mesin?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="aktivitas_mesin_report_view.php?id_mesin=<?php echo $id_mesin?>&tanggal=<?php echo $tanggal?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="aktivitas_mesin_report_view.php?id_mesin=<?php echo $id_mesin?>&tanggal=<?php echo $tanggal?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('tanggal').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>AKTIVITAS MESIN</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
          <form id="form1" name="form1" enctype="multipart/form-data" method="post" action="aktivitas_mesin_report_view.php">   
          <table width="100%">
			<tr>  
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
		<input type=date name=tanggal id=tanggal value="<?php echo $tanggal?>">
		<input type=submit id=simpan name=simpan value="VIEW">
        </td>  
     </tr> 	
<tr>  
      <td width="30%" ><strong>HARI</strong></td>  
        <td  width="70%" colspan="2"> 
    <?php 
    
    echo GetHari($tanggal); 
    
    ?>, 
    <?php 
    
    echo get_tanggal_text($tanggal);
    $tanggal=date('m-d-Y',strtotime($tanggal));
    ?>
        </td>  
     </tr> 		  
     <tr>  
      <td width="30%" ><strong>ID MESIN</strong></td>  
        <td  width="70%" colspan="2"> 
      <select name="id_mesin" id="id_mesin" onchange="this.form.submit()" style="width:50%">  
			<option value="" <?php echo StringIsSelected("", $id_mesin); ?>>All Mesin</option>  
			<?php  
			$sql ="select distinct id_mesin from aktivitas_mesin where tanggal_jam like '%$tanggal%' and id_mesin!='' order by id_mesin asc";      
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[id_mesin]?>" <?php echo StringIsSelected($row[id_mesin], $id_mesin); ?>><?php echo $row[id_mesin]?> </option>  
			<?php  
			}
			?>    
		</select>
        </td>  
     </tr>
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>   -->
        <a HREF="aktivitas_mesin_report_cetak_xls.php?id_mesin=<?php echo $id_mesin?>&tanggal=<?php echo $tanggal?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <!-- <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>   -->
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >NO.</td>    				
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tanggal_jam','<?php echo $urutan?>')">
		  TANGGAL & JAM<?php echo change_urut_new('tanggal_jam',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('id_mesin','<?php echo $urutan?>')">
		  ID MESIN<?php echo change_urut_new('id_mesin',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom','<?php echo $urutan?>')">
		  DENOM<?php echo change_urut_new('denom',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('lokasi','<?php echo $urutan?>')">
		  LOKASI<?php echo change_urut_new('lokasi',$urut,$urutan); ?></td>    
		<td width="*">AKTIVITAS</td>
		<td width="*">KETERANGAN</td>
</tr>    
    <?php      
    $sql_tot = "SELECT a.* FROM aktivitas_mesin a where a.tanggal_jam LIKE '%$tanggal%' and a.id_mesin!=''" ;    
    if($id_mesin!==""){
      $sql_tot.=" and a.id_mesin='$id_mesin'";
    }
    $sql="SELECT a.*,case 
    when aktivitas LIKE '%SUPERVISOR MODE ENTRY%' then 'Login Supervisor'  
    when aktivitas LIKE '%REJECT BIN REMOVED%' then 'Cabut Kaset Reject'  
    when aktivitas LIKE '%REJECT BIN INSERTED%' then 'Tancap Kaset Reject'  
    when aktivitas LIKE '%TOP CASSETTE INSERTED%' then 'Tancap Kaset 1'  
    when aktivitas LIKE '%TOP CASSETTE REMOVED%' then 'Cabut Kaset 1'  
    when aktivitas LIKE '%SECOND CASSETTE REMOVED%' then 'Cabut Kaset 2'  
    when aktivitas LIKE '%SECOND CASSETTE INSERTED%' then 'Tancap Kaset 2'  
    when aktivitas LIKE '%THIRD CASSETTE INSERTED%' then 'Tancap Kaset 3'  
    when aktivitas LIKE '%THIRD CASSETTE REMOVED%' then 'Cabut Kaset 3'  
    when aktivitas LIKE '%FOURTH CASSETTE REMOVED%' then 'Cabut Kaset 4'  
    when aktivitas LIKE '%FOURTH CASSETTE INSERTED%' then 'Tancap Kaset 4' 
    when aktivitas like '%Logged into Supervisor Mode%' then 'Login Supervisor'
    when aktivitas like '%Safe Door Opened%' then 'Buka Bawah'
    when aktivitas like '%Safe Door Closed%' then 'Tutup Bawah'
    when aktivitas like '%Safe Door : Opened%' then 'Buka Bawah'
    when aktivitas like '%Safe Door : Closed%' then 'Tutup Bawah'
    when aktivitas like '%Upper Door Opened%' then 'Buka Atas'
    when aktivitas like '%Upper Door Closed%' then 'Tutup Atas'
    when aktivitas like '%Enter service mode%' then 'Enter Service'
    when aktivitas like '%Service mode exited%' then 'Exit Service'
    when aktivitas like '%Dispenser Down%' then 'Dispenser Down'
    when aktivitas like '%Dispenser Up%' then 'Dispenser Up'
    when aktivitas like '%Logged out from Supervisor Mode%' then 'Logout Supervisor' 
    when aktivitas like '%BRM%' then 'Indikasi Komplain Nasabah'
    else 'Logout Supervisor' end remark FROM aktivitas_mesin a where a.tanggal_jam LIKE '%$tanggal%' and a.id_mesin != ''";  
    if($id_mesin!==""){
      $sql.=" and a.id_mesin='$id_mesin'";
    }
    $sql.=" ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";  
        
    $result_tot = mysqli_query($koneksi,$sql_tot);    
    $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
    $jumlah = mysqli_num_rows($result_tot);    
                
    $akhir = ceil($jumlah/5)*5;    
    $result=mysqli_query($koneksi,$sql);    
  ?><input type="hidden" name="total" id="total" value="<?php echo $total?>"/> <?php 
  if ($page==0)    
    $cnt = 1;    
  else     
    $cnt = (int)$page*(int)$varbaris+1;    
      
  while ($row = mysqli_fetch_array($result)) {
    $tgl=$row[tanggal_jam];
    $ex_tgl=explode('-',$tgl);
    $ex_d=$ex_tgl[1];
    $ex_m=str_replace(' ','',$ex_tgl[0]);
    $ex_Yt=$ex_tgl[2];
    $tgl=$ex_d."-".$ex_m."-".$ex_Yt;
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
    <td><?php echo $tgl?></td>
    <td><?php echo $row[id_mesin]?></td>
		<td><?php echo $row[denom]?></td>
		<td><?php echo $row[lokasi]?></td>
		<td><?php echo $row[aktivitas]?></td>
		<td><?php echo $row[remark]?></td>
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
</table>    
</td>       
</tr>            
	                    
<!--End Content -->	       
<script language='JavaScript'>  
      Tables('table', 1, 0);         
</script>      
    <?php    if ($page==0){          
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
        <?php    for ($m=0; $m<$total; $m++) {?>                                               
             <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($hal,$m); ?>><?php echo  $m+1 ?></option>  
        <?php   } ?>    
       </select>    
      dari <?php echo $total?> halaman    
        </td>                        
        <td width="30%" align="right">Jumlah baris per halaman    
        <select name="varbaris" id="varbaris" onChange="change_baris()">    
        <?php     for ($m=10; $m <= 10000; $m=$m+5) { ?>                            
          <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($varbaris,$m); ?>><?php echo  $m ?></option>
        <?php     } ?>                                                                           
                                                                                               
        </select></td>    
    </tr>                    
    </table>                    
</td></tr>                         
<?php  include("../inc_all_footer.php"); ?>     
</TABLE>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#id_mesin').select2();
});
</script>                                 
</BODY>                                     
</HTML>                                        
