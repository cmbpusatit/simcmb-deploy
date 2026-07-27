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
$g_title  			= "data_mesin_all";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$cabang ="cmb_surabaya";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$limit_amount ="";   
if (isset($_REQUEST["limit_amount"]))   
  $limit_amount=$_REQUEST["limit_amount"];   

$rv_cassette_1 ="";   
if (isset($_REQUEST["rv_cassette_1"]))   
  $rv_cassette_1=$_REQUEST["rv_cassette_1"];   

$rv_cassette_2 ="";   
if (isset($_REQUEST["rv_cassette_2"]))   
  $rv_cassette_2=$_REQUEST["rv_cassette_2"];   

$rv_cassette_3 ="";   
if (isset($_REQUEST["rv_cassette_3"]))   
  $rv_cassette_3=$_REQUEST["rv_cassette_3"];   

$rv_cassette_4 ="";   
if (isset($_REQUEST["rv_cassette_4"]))   
  $rv_cassette_4=$_REQUEST["rv_cassette_4"];   

$kunci_atm ="";   
if (isset($_REQUEST["kunci_atm"]))   
  $kunci_atm=$_REQUEST["kunci_atm"];   

$kartu_admin ="";   
if (isset($_REQUEST["kartu_admin"]))   
  $kartu_admin=$_REQUEST["kartu_admin"];   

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

$varbaris=150;    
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

$tanggal_isi  = date("Y-m-d");      
if (isset($_REQUEST["tanggal_isi"]))    
$tanggal_isi = $_REQUEST["tanggal_isi"];    

    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM data_struk_atm_ej_recon_test WHERE id_proses = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
  $sql = "DELETE FROM data_struk_atm_penarikan WHERE id_proses = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
  $sql = "DELETE FROM data_struk_atm_pengisian WHERE id_proses = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
  $sql = "DELETE FROM data_struk_atm_spv_fiks WHERE id_proses = '$id'";    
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
<title> DATA MESIN ALL </title>    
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
	<script src="../select/jquery-ui.js"></script>	<script language="javascript">
	$(function () {
		$("#cab2ang").chosen({search_contains: true,no_results_text: "Data Tidak Ditemukan",width:"50%"});
	});

	$(function () {
		$("#id_a2tm").chosen({search_contains: true,no_results_text: "Data Tidak Ditemukan",width:"80%"});
	});

	</script> <script language="javascript">    
    
function panggil(elem)   
{   
  var lain = new Array('hr','bln', 'thn');   
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  for (i=0;i<lain.length;i++) {   
    if (lain[i] == elem) {   
      document.getElementById(elem).style.background='#4cff15';   
    } else {   
      document.getElementById(lain[i]).style.background='#FFFFFF';   
    }   
  }   
}   
    
function refresh(){    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
    document.location.href = "data_mesin_all_report_view.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_mesin_all_report_view.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_mesin_all_report_view.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_mesin_all_add.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_mesin_all_import.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    



function upload_mesin() {    
  var cabang=document.getElementById("cabang").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_struk_atm_import.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_mesin_all_detil.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id_proses) {    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_struk_atm_ej_recon_test_edit.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id_proses="+id_proses+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_mesin_all_report_cetak.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    


function detil_spv(id_proses) {    
  var total=document.getElementById("total").value;    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_struk_atm_spv_report_cetak.php?id_proses="+id_proses, "CetakData","1800","1800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    

function detil_ej(id_proses) {    
  newWindow("data_struk_atm_penarikan_report_cetak.php?id_proses="+id_proses, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  newWindow("data_mesin_all_report_cetak_xls.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  document.location.href="data_mesin_all_report_view.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  var cabang=document.getElementById("cabang").value;    
  var id_atm=document.getElementById("id_atm").value;    
  var tanggal_isi=document.getElementById("tanggal_isi").value;    
  document.location.href="data_mesin_all_report_view.php?tanggal_isi="+tanggal_isi+"&cabang="+cabang+"&id_atm="+id_atm+"&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>DATA MESIN ALL</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_mesin_all_report_view.php">   
          <table width="100%">
			<tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
			
			<?php  
			$sql ="select * from data_cabang where status_rbc='Y' order by db";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[db]?>" <?php echo StringIsSelected($row[db], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
			<?php  
			}
			?>    
		</select>
        </td>  
     </tr> 	
<tr>  
      <td width="30%" ><strong>TANGGAL PENGISIAN</strong></td>  
        <td  width="70%" colspan="2"> 
		<input type=date id=tanggal_isi name=tanggal_isi value='<?php echo $tanggal_isi?>' >
		<input type=submit value="V I E W">
        </td>  
     </tr> 		 
	<input type=hidden name="id_atm" id="id_atm" value="-"> 
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="JavaScript:upload_mesin()"><img src="../images/ico/upload.png" border="0" onMouseOver="showhint('Upload Data EJ !', this, event, '80px')" />Upload Data EJ</a>    
		<!--
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>    
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="data_mesin_all_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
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
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('id_atm','<?php echo $urutan?>')">
		  ID ATM<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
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
		<td align="center" background="../style/style/formbg2.gif" >PENGISIAN</td>    		
		<td align="center" background="../style/style/formbg2.gif" >PENARIKAN ALL</td>    		
		
		<td width="70px">ACT</td>
</tr>    
    <?php      
    $sql_tot = "SELECT * FROM data_struk_atm_ej_recon_test where tanggal_ej='$tanggal_isi'  and cabang='$cabang'" ;    
	
    $sql="SELECT * FROM data_struk_atm_ej_recon_test  where tanggal_ej='$tanggal_isi'  and cabang='$cabang'";
    $sql .=" ORDER BY id_proses desc";    
        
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

  ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>						
		<td><?php echo GetValue("data_cabang","nama_cabang","db='$cabang'"); ?></td>
		<td><?php echo $row[id_atm]?></td>
		<td align=right><?php echo number_format($row[denom]); ?>&nbsp;&nbsp;</td>
		<td><?php echo $row[lokasi]?></td>
		<td>Tanggal EJ : <?php echo $row[tanggal_ej]?>
		<br> Tanggal Pengisian : <a href="javascript:detil_spv('<?php echo $row[id_proses]?>')"><font color=blue><?php echo $row[pengisian_waktu]?></font></a>
		<br> Nominal : <?php echo number_format($row[pengisian_nominal]); ?></td>
		<td>Periode : <a href="javascript:detil_ej('<?php echo $row[id_proses]?>')"><font color=blue><?php echo $row[penarikan_start]?> s/d <?php echo $row[penarikan_end]?></font></a><br> Nominal : Rp. <?php echo number_format($row[penarikan_nominal]); ?>,-</td>
	   <td align="center">    
		  
		  <!--
		  <a href="JavaScript:edit('<?php echo $row[id_proses]?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>    
		  -->
		  <a href="JavaScript:hapus('<?php echo $row[id_proses]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
		  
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
