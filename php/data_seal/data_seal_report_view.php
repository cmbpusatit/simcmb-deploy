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
$g_title  			= "data_seal";
$g_nama_applikasi 	= "cmb";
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

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$warna ="Biru";   
if (isset($_REQUEST["warna"]))   
  $warna=$_REQUEST["warna"];   

$jenis ="Bag";   
if (isset($_REQUEST["jenis"]))   
  $jenis=$_REQUEST["jenis"];   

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
  $sql = "DELETE FROM data_seal WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    

if ($op == "xm8r389xemx23xb2378e23_ubah_status") {    
  $cabange=$_REQUEST[cabange];
  $warnane=$_REQUEST[warnane];
  $jenise=$_REQUEST[jenise];
  $statuse=$_REQUEST[statuse];
  $aktif_tanggal=date('Y-m-d');

  if($statuse=="N"){
    // $sql2 = "UPDATE data_seal SET status_aktif='N' WHERE cabang = '$cabange' and jenis='$jenise' and warna='$warnane'";    
    // $result2 = mysqli_query($koneksi,$sql2);    
  
    $sql = "UPDATE data_seal SET status_aktif='Y',aktif_tanggal='$aktif_tanggal' WHERE id='$id'";    
    $result = mysqli_query($koneksi,$sql);
  }else{    
    $sql = "UPDATE data_seal SET status_aktif='N' WHERE id='$id'";    
    $result = mysqli_query($koneksi,$sql);
  }    
}    
    
$urut = "tanggal";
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
<title> DATA SEAL </title>    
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
    document.location.href = "data_seal_report_view.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&warna=<?php echo $warna?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_seal_report_view.php?id="+id+"&cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&warna=<?php echo $warna?>&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    

function ubah_statusnya(id,cabange,jenise,warnane,status) {    
  if (confirm("Apakah anda yakin akan mengubah status Data ini?"))    
    document.location.href = "data_seal_report_view.php?id="+id+"&statuse="+status+"&cabang=<?php echo $cabang?>&cabange="+cabange+"&jenise="+jenise+"&warnane="+warnane+"&jenis=<?php echo $jenis?>&warna=<?php echo $warna?>&op=xm8r389xemx23xb2378e23_ubah_status&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_seal_report_view.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&warna=<?php echo $warna?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("data_seal_add.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("data_seal_import.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("data_seal_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("data_seal_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_seal_report_cetak.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_seal_report_cetak_xls.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_seal_report_view.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&warna=<?php echo $warna?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_seal_report_view.php?cabang=<?php echo $cabang?>&jenis=<?php echo $jenis?>&warna=<?php echo $warna?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('unit_kerja').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>DATA SEAL</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_seal_report_view.php">   
          <table width="100%">	 
          <tr>
          <td  width="30%"><strong>LOKASI</strong></td>
          <td  width="70%">
            <select name="cabang" id="cabang" onchange="this.form.submit()">
              <option value="">ALL</option>
              <option value="cmb_pusat" <?php echo StringIsSelected('cmb_pusat', $cabang); ?>>PUSAT</option>
              <?php
                $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
                $q="SELECT case when schema_name='cmb_bandung' then 'BANDUNG' when schema_name='cmb_banyuwangi' then 'BANYUWANGI' when schema_name='cmb_bojonegoro' then 'BOJONEGORO' when schema_name='cmb_jaksel' then 'BSDS' when schema_name='cmb_jatinegara' then 'JATINEGARA & JAKUT' when schema_name='cmb_karawang' then 'KARAWANG' when schema_name='cmb_kediri' then 'KEDIRI' when schema_name='cmb_sleman' then 'JOGJA' else 'SURABAYA & MOJOKERTO' end s_n,schema_name from INFORMATION_SCHEMA.SCHEMATA where (schema_name='cmb_bandung' or schema_name='cmb_bandung' or schema_name='cmb_banyuwangi' or schema_name='cmb_bojonegoro' or schema_name='cmb_jaksel' or schema_name='cmb_jatinegara' or schema_name='cmb_karawang' or schema_name='cmb_kediri' or schema_name='cmb_sleman' or schema_name='cmb_surabaya')";
                $sql=mysqli_query($link,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data[schema_name]?>" <?php if($data[schema_name]==$cabang) echo 'selected'?>><?php echo $data[s_n]?></option>
                <?php
                }
                ?>
            </select>
          </td>
          </tr>
          <tr>
          <td  width="30%"><strong>DESKRIPSI</strong></td>
          <td  width="70%">
            <select name="warna" id="warna" onchange="this.form.submit()">
              <?php  
                $sql ="select * from adm_system where kategori='WARNA' order by kode";  
                $result = mysqli_query($koneksi,$sql);    
                while ($row = mysqli_fetch_array($result))    
                {    
                ?>    
                <option value="<?php echo $row['kode']?>" <?php echo StringIsSelected($row['kode'], $warna); ?>><?php echo $row['nama']?> </option>  
                <?php  
                }
              ?>
            </select>
          </td>
          </tr>
          <tr>
          <td  width="30%"><strong>JENIS</strong></td>
          <td  width="70%">
            <select name="jenis" id="jenis" onchange="this.form.submit()">
              <option value="Bag" <?php echo StringIsSelected('Bag', $jenis); ?> >Seal Bag</option>
              <option value="Kaset" <?php echo StringIsSelected('Kaset', $jenis); ?> >Seal Kaset</option>
            </select>
          </td>
          </tr>
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>    
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="data_seal_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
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
		  onClick="change_urut('tanggal','<?php echo $urutan?>')">
		  TANGGAL<?php echo change_urut_new('tanggal',$urut,$urutan); ?></td> 		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('jenis','<?php echo $urutan?>')">
		  JENIS<?php echo change_urut_new('jenis',$urut,$urutan); ?></td>				
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('warna','<?php echo $urutan?>')">
		  DESKRIPSI<?php echo change_urut_new('warna',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nomor_seri_1','<?php echo $urutan?>')">
		  NOMOR SERI 1<?php echo change_urut_new('nomor_seri_1',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nomor_seri_2','<?php echo $urutan?>')">
		  NOMOR SERI 2<?php echo change_urut_new('nomor_seri_2',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('qty','<?php echo $urutan?>')">
		  QTY<?php echo change_urut_new('qty',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('status_aktif','<?php echo $urutan?>')">
		  STATUS<?php echo change_urut_new('status_aktif',$urut,$urutan); ?></td>    
		<td width="*">KETERANGAN</td>
		<td width="70px">ACT</td>
</tr>    
    <?php  
    
    if($cabang=='cmb_jakbar' || $cabang=='cmb_depok' || $cabang=='cmb_serang'){
      $cabang='cmb_jaksel';
    }
    if($cabang=='cmb_jakut'){
      $cabang='cmb_jatinegara';
    }
    if($cabang=='cmb_mojokerto'){
      $cabang='cmb_surabaya';
    }
    
    $sql_tot = "SELECT * FROM data_seal where 1=1 ";
    if($cabang!==""){
      $sql_tot.=" and cabang='$cabang'";
    }    
    if($warna!==""){
      $sql_tot.=" and warna='$warna'";
    }    
    if($jenis!==""){
      $sql_tot.=" and jenis='$jenis'";
    }    

    $sql="SELECT a.*,case when cabang='cmb_pusat' then 'PUSAT' when cabang='cmb_bandung' then 'BANDUNG' when cabang='cmb_banyuwangi' then 'BANYUWANGI' when cabang='cmb_bojonegoro' then 'BOJONEGORO' when cabang='cmb_jaksel' then 'BSDS' when cabang='cmb_jatinegara' then 'JATINEGARA & JAKUT' when cabang='cmb_karawang' then 'KARAWANG' when cabang='cmb_kediri' then 'KEDIRI' when cabang='cmb_sleman' then 'JOGJA' else 'SURABAYA & MOJOKERTO' end cabang,cabang cabange FROM data_seal a where 1=1";  
    if($cabang!==""){
      $sql.=" and cabang='$cabang'";
    }    
    if($warna!==""){
      $sql.=" and warna='$warna'";
    }
    if($jenis!==""){
      $sql.=" and jenis='$jenis'";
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

    $t=0;      

  while ($row = mysqli_fetch_array($result)) { 
    $min="+";    
    if($row[cabang]!=='PUSAT'){
      $min="-";
    }

    $st_a="AKTIF";
    if($row[status_aktif]=='N')
      $st_a="TIDAK AKTIF";
    
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
    <td><?php echo $row[tanggal]?></td>
		<td><?php echo $row[cabang]?></td>
		<td><?php echo "Seal ".$row[jenis]?></td>
		<td style="background:<?php if($row['warna']=='Biru'){ echo 'blue'; }else{ echo 'red';} ?>;color:white" ><?php echo $row[warna]?></td>
		<td><?php echo $row[nomor_seri_1]?></td>
		<td><?php echo $row[nomor_seri_2]?></td>
		<td align=right><?php echo $min.$row[qty]." pcs"?></td>
	   <td align="center"><a href="JavaScript:ubah_statusnya('<?php echo $row[id]?>','<?=$row['cabange']?>','<?=$row['jenis']?>','<?=$row['warna']?>','<?=$row['status_aktif']?>')"><?php echo $st_a?></a></td>    
	   <td align="left"><?php echo $row[keterangan]?></td>    
	   <td align="center">        
		  <a href="JavaScript:edit('<?php echo $row[id]?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:hapus('<?php echo $row[id]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
	   </td>    
	</tr>    
<?php    

if($row[cabang]=='PUSAT'){
  $t+=$row[qty];
}else{
  $t-=$row[qty];
}

$cnt++; }    
CloseDb(); ?>
<tr>
<td colspan=7 align=center>Total :</td>
<td align=right><?php echo $t;?> pcs</td>
</tr>      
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
