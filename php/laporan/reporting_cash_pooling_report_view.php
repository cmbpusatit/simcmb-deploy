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
$g_title  			= "reporting_cash_pooling";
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

$bulan =date('m');   
if (isset($_REQUEST["bulan"]))   
  $bulan=$_REQUEST["bulan"];   

$tahun =date('Y');   
if (isset($_REQUEST["tahun"]))   
  $tahun=$_REQUEST["tahun"];      

$id_mesin ="";   
if (isset($_REQUEST["id_mesin"]))   
  $id_mesin=$_REQUEST["id_mesin"];   

$opsi ="tgl";   
if (isset($_REQUEST["opsi"]))   
  $opsi=$_REQUEST["opsi"];   

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];

$realisasi_tanggal =date("Y-m-d");    
if (isset($_REQUEST["tanggal"]))   
  $realisasi_tanggal=$_REQUEST["tanggal"];      

$tanggal_awal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_awal"]))   
  $tanggal_awal=$_REQUEST["p_tanggal_awal"];      

$tanggal_akhir =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_akhir"]))   
  $tanggal_akhir=$_REQUEST["p_tanggal_akhir"];      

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

$varbaris=50;    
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
  $sql = "DELETE FROM rpt_rekap_penggunaan_v WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "cabang2";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "ASC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    

$p_bulan = date('m');      
if (isset($_REQUEST["p_bulan"]))    
  $p_bulan = $_REQUEST["p_bulan"];    

$p_tahun = date('Y');      
if (isset($_REQUEST["p_tahun"]))    
  $p_tahun = $_REQUEST["p_tahun"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> LAPORAN AMSET </title>    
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
    document.location.href = "reporting_cash_pooling_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "reporting_cash_pooling_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="reporting_cash_pooling_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("reporting_seal_add.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("reporting_seal_import.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("reporting_seal_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("reporting_seal_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_seal_report_cetak.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_seal_report_cetak_xls.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_cash_pooling_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_cash_pooling_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>     
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>LAPORAN AMSET</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="reporting_cash_pooling_report_view.php">   
          <table width="100%">	 
            <!-- <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang" onChange="this.form.submit()">
                <option value="">--All Cabang--</option>
                <?php 
                $q="select * from database_cabang_2021_v where db_cabang != '' order by nama_cabang asc";
                $sql=mysqli_query($koneksi,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data[db_cabang]?>" <?php if($data[db_cabang]==$cabang) echo 'selected'?>><?php echo $data[nama_cabang]?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr> -->
            <tr>
            <td width="30%" ><strong>Periode Tanggal Pengisian</strong></td>
            <td  width="70%" colspan="2">
                <input type="date" name="p_tanggal_awal" id="p_tanggal_awal" value="<?php echo $tanggal_awal?>"/> s/d <input type="date" name="p_tanggal_akhir" id="p_tanggal_akhir" value="<?php echo $tanggal_akhir?>"/>
            </td>
            </tr>
            <tr>
            <td width="30%" ></td>
            <td  width="70%" colspan="2">
                <input type="submit" name="p_submit" value="T A M P I L K A N"/>
            </td>
            </tr>
		  </table>           
		  </form>            
		  </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >NO</td>  		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang2','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang2',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom_100','<?php echo $urutan?>')">
		  100.000<?php echo change_urut_new('denom_100',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom_50','<?php echo $urutan?>')">
		  50.000<?php echo change_urut_new('denom_50',$urut,$urutan); ?></td>			
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom_20','<?php echo $urutan?>')">
		  20.000<?php echo change_urut_new('denom_20',$urut,$urutan); ?></td>			
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom_10','<?php echo $urutan?>')">
		  10.000<?php echo change_urut_new('denom_10',$urut,$urutan); ?></td>			
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('total','<?php echo $urutan?>')">
		  Total<?php echo change_urut_new('total',$urut,$urutan); ?></td>			

</tr>    
    <?php      

      $sum_request=0;
      $sum_pengisian=0;
      $sum_uang_sisa=0;
      $sum_selisih=0;

        $q="SELECT 
        vendor,
        SUM(nominal_request) nominal_request,
        SUM(isi_jumlah) isi_jumlah,
        SUM(return_jumlah) return_jumlah,
        ((SUM(nominal_request)+SUM(return_jumlah))+(SUM(isi_jumlah))) selisih
        FROM 
        (
          SELECT 
          'JATINEGARA' vendor,
          a.id_atm ,
          a.denom ,
          IFNULL(b.nominal_request,0) nominal_request,
          a.isi_jumlah ,
          (a.return_total_value*a.denom) return_jumlah ,
          a.realisasi_tanggal
          FROM 
          cmb_jatinegara.data_schedule_daily a
          LEFT JOIN cmb_jatinegara.data_request_ulang b ON (a.realisasi_tanggal = b.tanggal_pengisian 
          AND TRIM(a.id_atm) = TRIM(b.id_mesin) AND TRIM(a.denom) = TRIM(b.denom)) 
          WHERE a.realisasi_petugas is not null
          AND (a.realisasi_tanggal  BETWEEN  '$tanggal_awal' AND '$tanggal_akhir')
          UNION ALL
          SELECT 
          'JAKARTA SELATAN' vendor,
          a.id_atm ,
          a.denom ,
          IFNULL(b.nominal_request,0) nominal_request,
          a.isi_jumlah ,
          (a.return_total_value*a.denom) return_jumlah ,
          a.realisasi_tanggal
          FROM 
          cmb_jaksel.data_schedule_daily a
          LEFT JOIN cmb_jaksel.data_request_ulang b ON (a.realisasi_tanggal = b.tanggal_pengisian 
          AND TRIM(a.id_atm) = TRIM(b.id_mesin) AND TRIM(a.denom) = TRIM(b.denom)) 
          WHERE a.realisasi_petugas is not null
          AND (a.realisasi_tanggal  BETWEEN  '$tanggal_awal' AND '$tanggal_akhir')
          UNION ALL
          SELECT 
          'BANDUNG' vendor,
          a.id_atm ,
          a.denom ,
          IFNULL(b.nominal_request,0) nominal_request,
          a.isi_jumlah ,
          (a.return_total_value*a.denom) return_jumlah ,
          a.realisasi_tanggal
          FROM 
          cmb_bandung.data_schedule_daily a
          LEFT JOIN cmb_bandung.data_request_ulang b ON (a.realisasi_tanggal = b.tanggal_pengisian 
          AND TRIM(a.id_atm) = TRIM(b.id_mesin) AND TRIM(a.denom) = TRIM(b.denom)) 
          WHERE a.realisasi_petugas is not null
          AND (a.realisasi_tanggal  BETWEEN  '$tanggal_awal' AND '$tanggal_akhir')
          UNION ALL
          SELECT 
          'SURABAYA' vendor,
          a.id_atm ,
          a.denom ,
          IFNULL(b.nominal_request,0) nominal_request,
          a.isi_jumlah ,
          (a.return_total_value*a.denom) return_jumlah ,
          a.realisasi_tanggal
          FROM 
          cmb_surabaya.data_schedule_daily a
          LEFT JOIN cmb_surabaya.data_request_ulang b ON (a.realisasi_tanggal = b.tanggal_pengisian 
          AND TRIM(a.id_atm) = TRIM(b.id_mesin) AND TRIM(a.denom) = TRIM(b.denom)) 
          WHERE a.realisasi_petugas is not null
          AND (a.realisasi_tanggal  BETWEEN  '$tanggal_awal' AND '$tanggal_akhir')
        ) x
        GROUP BY
        vendor";
        $result=mysqli_query($koneksi,$q);    
        $result_tot = mysqli_query($koneksi,$q);    
        $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
        $jumlah = mysqli_num_rows($result_tot);    
                    
        $akhir = ceil($jumlah/5)*5;
        ?><input type="hidden" name="total" id="total" value="<?php echo $total?>"/> <?php 
        if ($page==0)    
          $cnt = 1;    
        else     
          $cnt = (int)$page*(int)$varbaris+1;    


        while ($row = mysqli_fetch_array($result)) { 
          $vendor_cabang=$row['vendor'];

          $request = $row['nominal_request'];
          $pengisian = $row['isi_jumlah'];
          $uang_sisa = $row['return_jumlah'];
          $selisih = $row['selisih'];

          $sum_request=$sum_request+$request;
          $sum_pengisian=$sum_pengisian+$pengisian;
          $sum_uang_sisa=$sum_uang_sisa+$uang_sisa;
          $sum_selisih=$sum_selisih+$selisih;

          ?>    
          <tr height="25">    
          <td width="20" align="center"><?php echo  $cnt ?></td>
          <td><?php echo $vendor_cabang?></td>
          <td align="right"><?php echo "Rp. ".number_format($request)?></td>
          <td align="right"><?php echo "Rp. ".number_format($pengisian)?></td>
          <td align="right"><?php echo "Rp. ".number_format($uang_sisa)?></td>
          <!-- <td align="right"><?php echo "Rp. ".number_format($selisih,2)?></td> -->
        </tr>    
        <?php    
          $cnt++; 
        }
    ?>
    <tr height="25">    
      <td colspan="2" align=center>TOTAL</td>
      <td align="right"><?php echo "Rp. ".number_format($sum_request)?></td>
      <td align="right"><?php echo "Rp. ".number_format($sum_pengisian)?></td>
      <td align="right"><?php echo "Rp. ".number_format($sum_uang_sisa)?></td>
      <!-- <td align="right"><?php echo "Rp. ".number_format($selisih,2)?></td> -->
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#id_mesin').select2();
});
</script>                            
</BODY>                                     
</HTML>                                        
