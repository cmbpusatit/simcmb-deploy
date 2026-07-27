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
$g_title  			= "rekap_problem";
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

$p_tanggal_awal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal_awal"]))   
  $p_tanggal_awal=$_REQUEST["p_tanggal_awal"];     

$p_tanggal_akhir =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal_akhir"]))   
  $p_tanggal_akhir=$_REQUEST["p_tanggal_akhir"];     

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
  $sql = "DELETE FROM data_ims WHERE id_proses = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "nama";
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
<title> REKAP PROBLEM </title>    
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
    document.location.href = "rekap_problem_report_view.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "rekap_problem_report_view.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  // var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="rekap_problem_report_view.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("rekap_problem_add.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("rekap_problem_import.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("rekap_problem_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("rekap_problem_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("rekap_problem_report_cetak.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("rekap_problem_report_cetak_xls.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}

function detil_rekap(cabang,tgl_awal,tgl_akhir,problem) {    
  newWindow("rekap_problem_report_cetak_new.php?cabang="+cabang+"&tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir+"&problem="+problem+"", "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}  
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_problem_report_view.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_problem_report_view.php?p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
<style>
  .verticalTableHeader {
    text-align:center;
    white-space:nowrap;
    g-origin:50% 50%;
    -webkit-transform: rotate(90deg);
    -moz-transform: rotate(90deg);
    -ms-transform: rotate(90deg);
    -o-transform: rotate(90deg);
    transform: rotate(-50deg);
    
}
.verticalTableHeader p {
    margin:0 -100% ;
    display:inline-block;
}
.verticalTableHeader p:before{
    content:'';
    width:0;
    padding-top:110%;/* takes width as reference, + 10% for faking some extra padding */
    display:inline-block;
    vertical-align:middle;
}
</style>
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>REKAP PROBLEM</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rekap_problem_report_view.php">   
          <table width="100%">	 
          <tr>
            <td width="30%" ><strong>Periode Tanggal</strong></td>
            <td  width="70%" colspan="2">
              <input type="date" name="p_tanggal_awal" onChange="this.form.submit()" value="<?=$p_tanggal_awal?>"/> s/d <input type="date" name="p_tanggal_akhir" onChange="this.form.submit()" value="<?=$p_tanggal_akhir?>"/>
            </td>
            </tr>
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>   -->
        <!-- <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>   -->
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="rekap_problem_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" style="font-weight:bold;color:white;background:#133959">    
		<td align="center" >No</td>    		
		<td style="cursor:pointer;" 
		  onClick="change_urut('nama','<?php echo $urutan?>')">
		  PROBLEM<?php echo change_urut_new('nama',$urut,$urutan); ?></td>		
      <?php
        $sql2 = "select 
        aa.cabang,
        aa.db_cabang
        from (
          select 
          a.db_cabang,
          a.nama_cabang cabang
          from database_cabang_2021_v a
          where
          a.db_cabang like 'cmb_%'
        ) aa
      GROUP BY aa.cabang 
      ORDER BY aa.cabang ASC";
      $sql2=$koneksi->query($sql2); 
      while($row2=mysqli_fetch_array($sql2)){
      ?>
				<td width="*" class="verticalTableHeader"><p><?=$row2['cabang']?></p></td>	
      <?php
      }
      ?>
		<td width="*">GRAND TOTAL</td>
</tr>    
    <?php      
   
    $sql_tot = "select 
    distinct
    aa.nama
    from (
      select 
      a.nama
      from data_problem_cabang a
      where
      nama IN ('Card Reader Problems','OutStanding Down','Cashout','Cash Handler')
    ) aa 
  ORDER BY aa.nama DESC";    
  $sql="select 
  distinct
  aa.nama
  from (
    select 
    a.nama
    from data_problem_cabang a
    where
    nama IN ('Card Reader Problems','OutStanding Down','Cashout','Cash Handler')
  ) aa
ORDER BY aa.nama DESC"; 

// echo $sql;
        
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
    $problem=$row[nama];
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $problem?></td>
    <?php
      $sum_jml=0;
      $sql2 = "select 
        aa.cabang,
        aa.db_cabang
        from (
          select 
          a.db_cabang,
          a.nama_cabang cabang
          from database_cabang_2021_v a
          where
          a.db_cabang like 'cmb_%'
        ) aa
      GROUP BY aa.cabang 
      ORDER BY aa.cabang ASC";
      $sql2=$koneksi->query($sql2); 
      while($row2=mysqli_fetch_array($sql2)){
        $id_prosesnya=GetValue("data_ims","max(id_proses)","(tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir') and db_cabang='".$row2['db_cabang']."' and trim(nama_cabang)='".$row2['cabang']."' and problem like '$problem%'");
        $jml = GetValue("data_ims","ifnull(count(1),0)","(tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir') and db_cabang='".$row2['db_cabang']."' and trim(nama_cabang)='".$row2['cabang']."' and problem like '$problem%'");  
        if($jml==0)
          $jml=null;

        $jml2 = GetValue("data_ims","ifnull(count(1),0)","(tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir') and problem like '$problem%'");  
        $sum_jml=$sum_jml+$jml;
      ?>
      <td align="center">
        <a href="javascript:detil_rekap('<?=$row2['cabang']?>','<?=$p_tanggal_awal?>','<?=$p_tanggal_akhir?>','<?=trim($problem)?>')"><?php echo $jml;?></a>&nbsp;&nbsp;&nbsp;
      </td>
      <?php
      }
      ?>
      <td align=center><strong><?php echo $sum_jml?></strong></td>
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
<tr height="25">
      <td colspan=2 align=center>
        <strong>Grand Total</strong>
      </td>
      <?php
      $sum_jml=0;
      $sql2 = "select 
        aa.cabang,
        aa.db_cabang
        from (
          select 
          a.db_cabang,
          a.nama_cabang cabang
          from database_cabang_2021_v a
          where
          a.db_cabang like 'cmb_%'
        ) aa
      GROUP BY aa.cabang 
      ORDER BY aa.cabang ASC";
      $sql2=$koneksi->query($sql2); 
      while($row2=mysqli_fetch_array($sql2)){
        $jml2 = GetValue("data_ims","ifnull(count(1),0)","(tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir') and db_cabang='".$row2['db_cabang']."' and trim(nama_cabang)='".$row2['cabang']."'");   
        $sum_jml=$sum_jml+$jml2;
      ?>
      <td align="center">
        <strong><?php echo $jml2;?></strong>
      </td>
      <?php
      }
      ?>
      <td align="center">
        <strong><?php echo $sum_jml;?></strong>
      </td>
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
    <!-- <tr>                                                                           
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
    </tr>                     -->
    </table>                    
</td></tr>                         
<?php  include("../inc_all_footer.php"); ?>     
</TABLE>                                 
</BODY>                                     
</HTML>                                        
