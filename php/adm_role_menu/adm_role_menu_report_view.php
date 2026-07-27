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
$g_title  			= "adm_role_menu";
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

$role_id ="";   
if (isset($_REQUEST["role_id"]))   
  $role_id=$_REQUEST["role_id"];   

$kode_menu ="";   
if (isset($_REQUEST["kode_menu"]))   
  $kode_menu=$_REQUEST["kode_menu"];   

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

$system = "operasional";    
if (isset($_REQUEST["system"]))    
$system = $_REQUEST["system"];    

$cabange = "cmb_jatinegara";    
if (isset($_REQUEST["cabange"]))    
  $cabange = $_REQUEST["cabange"];    

if($system=='operasional'){
  $db_1="cmb_admin.adm_role_menu_cabang_sedela";
  $db_2="adm_role_menu_v_admin";
  $where="and role_id not in (1021,1027)";
  $where2="and cabang='$cabange'";
  $dbnya='cmb_admin';
}else{
  $db_1="adm_role_menu";
  $db_2="adm_role_menu_v";
  $where="and role_id not in (1013,1019,1020,1022,1023,1024,1026,1031)";
  $where2="";
  $dbnya='cmb_admin2';
}
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM $db_1 WHERE id = '$id' and role_id='$role_id'";    
  $result = mysqli_query($koneksi,$sql);    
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
<title> ADM ROLE MENU </title>    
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
    document.location.href = "adm_role_menu_report_view.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&system=<?php echo $system?>&cabange=<?php echo $cabange?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "adm_role_menu_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    

function hapus_new(id,id_role) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "adm_role_menu_report_view.php?id="+id+"&role_id="+id_role+"&system=<?php echo $system?>&cabange=<?php echo $cabange?>&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="adm_role_menu_report_view.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah(role_id) {    
  newWindow("adm_role_menu_add.php?role_id="+role_id+"&ok=ok&system=<?php echo $system?>&cabange=<?php echo $cabange?>", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("adm_role_menu_import.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("adm_role_menu_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("adm_role_menu_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("adm_role_menu_report_cetak.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("adm_role_menu_report_cetak_xls.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="adm_role_menu_report_view.php?id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="adm_role_menu_report_view.php?id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>ADM ROLE MENU</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_role_menu_report_view.php">   
          <table width="100%">	 
          <tr>  
            <td width="30%" ><strong>SYSTEM</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="system" id="system" tabindex="5" onchange="this.form.submit()">  
            <option value="operasional" <?php echo StringIsSelected("operasional", $system); ?>>Operasional</option>      
            <option value="rbc" <?php echo StringIsSelected("rbc", $system); ?>>Pusat</option>      
          </select>
              </td>  
          </tr> 
         <?php if($system=='operasional'){?>
    <tr>  
    <td width="30%" ><strong>CABANG</strong></td>  
      <td  width="70%" colspan="2"> 
        <select required="" name="cabange" id="cabange" tabindex="5" onchange="this.form.submit()">  
            <?php
            $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
            $q = "SELECT 
                    CASE 
                        WHEN schema_name = 'cmb_bandung' THEN 'BANDUNG' 
                        WHEN schema_name = 'cmb_banyuwangi' THEN 'BANYUWANGI' 
                        WHEN schema_name = 'cmb_bojonegoro' THEN 'BOJONEGORO' 
                        WHEN schema_name = 'cmb_jaksel' THEN 'BSDS' 
                        WHEN schema_name = 'cmb_jatinegara' THEN 'JATINEGARA & JAKUT' 
                        WHEN schema_name = 'cmb_karawang' THEN 'KARAWANG' 
                        WHEN schema_name = 'cmb_kediri' THEN 'KEDIRI' 
                        WHEN schema_name = 'cmb_yogyakarta' THEN 'JOGJA' -- Diubah ke cmb_yogyakarta
                        WHEN schema_name = 'cmb_medan' THEN 'MEDAN'
                        ELSE 'SURABAYA & MOJOKERTO' 
                    END AS s_n, 
                    schema_name 
                  FROM INFORMATION_SCHEMA.SCHEMATA 
                  WHERE schema_name IN (
                    'cmb_bandung', 
                    'cmb_banyuwangi', 
                    'cmb_bojonegoro', 
                    'cmb_jaksel', 
                    'cmb_jatinegara', 
                    'cmb_karawang', 
                    'cmb_kediri', 
                    'cmb_yogyakarta', -- Pastikan di filter WHERE ini juga diganti
                    'cmb_surabaya', 
                    'cmb_medan'
                  )";
            $sql=mysqli_query($link,$q);
            while($data=mysqli_fetch_array($sql)){
            ?>
            <option value="<?php echo $data['schema_name']?>" <?php if($data['schema_name']==$cabange) echo 'selected'?>><?php echo $data['s_n']?></option>
            <?php
            }
            ?>      
        </select>
      </td>  
  </tr>
<?php } ?>
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!--
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>    
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="adm_role_menu_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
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
		  onClick="change_urut('role_id','<?php echo $urutan?>')">
		  ROLE ID<?php echo change_urut_new('role_id',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('kode_menu','<?php echo $urutan?>')">
		  KODE MENU<?php echo change_urut_new('kode_menu',$urut,$urutan); ?></td>    
		<td width="*">KETERANGAN</td>
</tr>    
    <?php      
    $sql_tot = "SELECT * FROM $dbnya.adm_role where 1=1 $where " ;    
    $sql="SELECT * FROM $dbnya.adm_role where 1=1 $where ";    
        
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
      
  while ($row = mysqli_fetch_array($result)) { ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>						
		<td align="left"><?php echo $row[nama_role]?>
		</td>    
		<td>
		<a href="JavaScript:tambah('<?php echo $row[role_id]?>')"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah Menu!', this, event, '180px')" /></a><br>
		
		<?php  
		$no = 0;
		$sql2="select * from $db_2 where role_id='$row[role_id]' $where2 order by kode_menu";
		$rs2 = mysqli_query($koneksi,$sql2);
		while ($row2 = mysqli_fetch_array($rs2))
		{
			$no=$no+ 1;
			echo $no.". ".$row2[kode_menu].". ".$row2[nama_menu];
			?>
			<a href="JavaScript:hapus_new('<?php echo $row2[id]?>','<?php echo $row2[role_id]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a> 
			<?php  
			echo "<br>";
		}
		?>
		
		
		</td>
	   <td align="left"><?php echo $row[remark]?></td>    
<!--	   <td align="center">    
	      <a href="JavaScript:view('<?php echo $row[id]?>')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Lihat Data !', this, event, '80px')" /></a>    
		     
		  <a href="JavaScript:hapus('<?php echo $row[id]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
	   </td>    
	   -->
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
