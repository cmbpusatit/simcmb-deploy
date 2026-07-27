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
$g_title  			= "reporting_ej_harian";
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

$status ="";   
if (isset($_REQUEST["status"]))   
  $status=$_REQUEST["status"];   

$bulan =date('m');   
if (isset($_REQUEST["bulan"]))   
  $bulan=$_REQUEST["bulan"];   

$tahun =date('Y');   
if (isset($_REQUEST["tahun"]))   
  $tahun=$_REQUEST["tahun"];   

$cabang ="cmb_bandung";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$tanggal_isi =date("Y-m-d");    
if (isset($_REQUEST["tanggal_isi"]))   
  $tanggal_isi=$_REQUEST["tanggal_isi"];      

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

$jenis = "";    
if (isset($_REQUEST["jenis"]))    
$jenis = $_REQUEST["jenis"];    
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM rpt_harian_ej WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    

if ($op == "xm8r389xemx23xb2378e23_us") {

  $status_='Y';  
  if($status=='Y')
    $status_='N';

  $jenis=strtolower($jenis);
  
  $sql = "UPDATE rpt_harian_ej SET ".$jenis."='$status_' WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);  
  
  if($result){
    ?>
    <script>
    location.href="reporting_ej_harian_report_view.php?tanggal_isi=<?php echo $tanggal_isi?>";
    </script>
    <?php
  }
}    
    
$urut = "a.nama_cabang";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "ASC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> RPT EJ HARIAN </title>    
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
    document.location.href = "reporting_ej_harian_report_view.php?tanggal_isi=<?php echo $tanggal_isi?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "reporting_ej_harian_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    

function ubah_status(id,status,jenis) {    
  if (confirm("Apakah anda yakin akan mengubah status Data ini?"))    
    document.location.href = "reporting_ej_harian_report_view.php?id="+id+"&status="+status+"&op=xm8r389xemx23xb2378e23_us&jenis="+jenis+"&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="reporting_ej_harian_report_view.php?tanggal_isi=<?php echo $tanggal_isi?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("reporting_ej_harian_add.php?tanggal_isi=<?php echo $tanggal_isi?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("reporting_ej_harian_import.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("reporting_ej_harian_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("reporting_ej_harian_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  document.location.href="reporting_ej_harian_report_cetak.php?tanggal_isi=<?php echo $tanggal_isi?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_ej_harian_report_cetak_xls.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_ej_harian_report_view.php?tanggal_isi=<?php echo $tanggal_isi?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_ej_harian_report_view.php?tanggal_isi=<?php echo $tanggal_isi?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>     
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>RPT EJ HARIAN</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="reporting_ej_harian_report_view.php">   
          <table width="100%">	 
            <!-- <tr>
            <td width="30%" ><strong>CABANG</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang">
                <?php  
                $sql ="select * from data_cabang where status_rbc='Y' order by db";  
                $result = mysqli_query($koneksi,$sql);    
                while ($row = mysqli_fetch_array($result))    
                {    
                ?>    
                <option value="<?php echo $row['db']?>" <?php echo StringIsSelected($row['db'], $cabang); ?>><?php echo $row['nama_cabang']?> </option>  
                <?php  
                }
                ?>
              </select>
            </td>
            </tr> -->
            <tr>  
              <td width="30%" ><strong>TANGGAL PENGISIAN</strong></td>  
                <td  width="70%" colspan="2"> 
                <input type=date id=tanggal_isi name=tanggal_isi value='<?php echo $tanggal_isi?>' >
                <input type=submit value="V I E W">
                </td>  
            </tr>
		  </table>           
		  </form>            
		  </td>      
      <td  align="right">    
        <a href="#" onClick="cetak()"><img src="../images/ico/excel.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')"/>Cetak</a>    
        <a href="#" onClick="tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')"/>Tambah</a>    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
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
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('kirim_ej','<?php echo $urutan?>')">
		  PENGIRIMAN DATA EJ<?php echo change_urut_new('kirim_ej',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('download','<?php echo $urutan?>')">
		  DOWNLOAD<?php echo change_urut_new('download',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('upload','<?php echo $urutan?>')">
		  UPLOAD<?php echo change_urut_new('upload',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tgl_jam_kirim','<?php echo $urutan?>')">
		  TGL & JAM PENGIRIMAN<?php echo change_urut_new('tgl_jam_kirim',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('total_isi','<?php echo $urutan?>')">
		  TOTAL ISI<?php echo change_urut_new('total_isi',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('ej_komplit','<?php echo $urutan?>')">
		  EJ KOMPLIT<?php echo change_urut_new('ej_komplit',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('ej_pending','<?php echo $urutan?>')">
		  EJ PENDING<?php echo change_urut_new('ej_pending',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('keterangan','<?php echo $urutan?>')">
		  KETERANGAN<?php echo change_urut_new('keterangan',$urut,$urutan); ?></td>	
      <td background="../style/style/formbg2.gif" style="cursor:pointer;">ACT</td>	

</tr>    
    <?php      
    $sql_tot = "SELECT a.nama_cabang,b.id id,b.kirim_ej kirim_ej,b.download download,b.upload upload,b.tgl_jam_kirim tgl_jam_kirim,ifnull(b.total_isi,0) total_isi,ifnull(b.ej_komplit,0) ej_komplit,ifnull(b.ej_pending,0) ej_pending,b.keterangan keterangan FROM data_cabang a join rpt_harian_ej b on a.db=b.cabang where a.status_rbc='Y' and (a.nama_cabang!='Bontang' and a.nama_cabang!='Banjarmasin') and b.tanggal='$tanggal_isi'" ;    
    $sql="SELECT a.nama_cabang,b.id id,b.kirim_ej kirim_ej,b.download download,b.upload upload,b.tgl_jam_kirim tgl_jam_kirim,ifnull(b.total_isi,0) total_isi,ifnull(b.ej_komplit,0) ej_komplit,ifnull(b.ej_pending,0) ej_pending,b.keterangan keterangan FROM data_cabang a join rpt_harian_ej b on a.db=b.cabang where a.status_rbc='Y' and (a.nama_cabang!='Bontang' and a.nama_cabang!='Banjarmasin') and b.tanggal='$tanggal_isi' ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";    
        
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
      
    $tsb=0;
    $tsk=0;
  while ($row = mysqli_fetch_array($result)) { ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $row[nama_cabang]?></td>
		<td align=center ><a href="javascript:ubah_status('<?php echo $row[id]?>','<?php echo $row[kirim_ej]?>','KIRIM_EJ')"><?php if($row[kirim_ej]=='Y'){ echo "<img src='../images/ico/ok.png' title='Oke' />";}else{ echo "<img src='../images/ico/nonaktif.png' title='Belum Oke' />"; }?></a></td>
		<td align=center ><a href="javascript:ubah_status('<?php echo $row[id]?>','<?php echo $row[download]?>','DOWNLOAD')"><?php if($row[download]=='Y'){ echo "<img src='../images/ico/ok.png' title='Oke' />";}else{ echo "<img src='../images/ico/nonaktif.png' title='Belum Oke' />"; }?></a></td>
		<td align=center ><a href="javascript:ubah_status('<?php echo $row[id]?>','<?php echo $row[upload]?>','UPLOAD')"><?php if($row[upload]=='Y'){ echo "<img src='../images/ico/ok.png' title='Oke' />";}else{ echo "<img src='../images/ico/nonaktif.png' title='Belum Oke' />"; }?></a></td>
		<td><?php echo $row[tgl_jam_kirim]?></td>
		<td><?php echo $row[total_isi]?></td>
		<td><?php echo $row[ej_komplit]?></td>
		<td><?php echo $row[ej_pending]?></td>
		<td><?php echo $row[keterangan]?></td>
    <td align="center">        
		  <a href="JavaScript:edit('<?php echo $row[id]?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:hapus('<?php echo $row[id]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
	   </td>   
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
</BODY>                                     
</HTML>                                        
